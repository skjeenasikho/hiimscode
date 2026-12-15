<a href="<?php echo site_url('admin/patient/inactive_details/'.$patient['id']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>

<div class="clearfix"></div>
<div class="padding_10">
<?php
   $this->CI->load->model('Registration_model');
   $patientArr = $this->CI->Registration_model->get_patient_registration($patient['patient_id']);
   //echo $patientArr['branch_id'];
   
   $this->CI->load->model('Configuration_model');
   $configArr = $this->CI->Configuration_model->get_configuration();
   ?>
<span><b>Patient:</b> <?php echo $patientArr['patient'].'('.$patientArr['uhid'].')'; ?>  <b>Registeration Date:</b> <?php echo date("d-m-Y h:i A", strtotime($patient['created_at'])); ?></span>
</div>
<!--Form to save data-->
<div class="hidden_form" style="display:none;">
<?php echo form_open_multipart('admin/patient/bill/'.$patient['id'],array("class"=>"form-horizontal")); ?>
<div class="card">
 <div class="card-body">  
 <div class="row">		
  <div class="col-md-6"> 
   <h5 class="font-20 mt-15 mb-1">Bill Details</h5>   
          <div class="form-group"> 
           <label for="payment_sub_category_id" class="col-md-8 control-label">Payment Type</label> 
          <div class="col-md-10"> 
            <select name="title"  id="title"  class="form-control" required> 
				<option value="">--Select--</option> 
				 <option value="Pre Booking Amount">Pre Booking Amount</option> 
				 <option value="Admission Amount">Admission Amount</option> 
				<option value="Add-on Amount">Add-on Amount</option> 
				<option value="Discharge Amount">Discharge Amount</option> 				 
			  </select>
         </div> 
           </div>
        <div class="form-group "> 
          <label for="price" class="col-md-8 control-label">Price</label> 
          <div class="col-md-10"> 
           <input type="text" name="price" value="" class="form-control" id="paymentCategoryPrice" required> 
          </div> 
           </div>
          <div class="form-group"> 
          <label for="remark" class="col-md-8 control-label">Remark</label> 
          <div class="col-md-10 mt-1"> 
           <textarea name="remark" class="form-control" id="remark" rows="5"></textarea> 
          </div> 
           </div>
		   
       </div>
       <div class="col-md-6"> 
	   <div id="online_payment_section">	   
	    <div class="form-group mt-20"> 
          <label for="payment_mode" class="col-md-8 control-label">Mode of Payment</label> 
          <div class="col-md-10"> 
			   <select name="payment_mode"  id="payment_mode"  class="form-control" required> 
				<option value="">--Select--</option> 
				 <option value="online">Online</option> 
				 <option value="offline">Offline</option> 			
			  </select>
          </div> 
           </div>
		   <div class="form-group" id="online_payment_method"> 
          <label for="payment_method" class="col-md-8 control-label">Payment Method</label> 
          <div class="col-md-10"> 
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
           </div>
	    <div class="form-group"> 
          <label for="transaction_date" class="col-md-8 control-label">Bill Date</label> 
          <div class="col-md-10"> 
           <input type="text" name="transaction_date"  id="transaction_date"  value="" class="form-control-static datepicker" required>
          </div> 
           </div>
		 <div class="form-group" id="online_trnsation_id"> 
          <label for="transaction_id" class="col-md-8 control-label">Transation/Reciept ID </label> 
          <div class="col-md-10"> 
           <input type="text" name="transaction_id"  id="transaction_id"  value="" class="form-control" required>
          </div> 
           </div>
	  </div> 	  		
	</div>
 </div>
 <div class="form-group">
    <div class="col-sm-offset-4 col-sm-8">
        <button type="submit" class="btn btn-success">Save</button>
    </div>
</div>
</div>
</div>
<?php echo form_close(); ?>
<!--End of Form to save data//-->	
</div>
<!--Data display of branch-->
	  
<div class="row">
    <div class="col-md-12">  
	<h5>Patient Deposit Details</h5>
<table class="table table-striped table-bordered">
    <tr>
		<th>Payment Title</th>
		<th>Price</th>
		<th>Mode</th>
		<th>Method</th>
		<th>Transation ID</th>
		<th>Transation Date</th>
        <th>Status</th>		
		<th>Remark</th>
		<th>Created Date</th>
		<th>Action</th>
    </tr>
	<?php   
	 $this->CI->load->model('Payment_model');
	 $dataBill = $this->CI->Payment_model->get_patient_payment($patient['id']); 
     $totalDepositPrice=0;
    if(!empty($dataBill)){	 
	foreach($dataBill as $c){ ?>
    <tr>
		<td><?php echo $c['title'] ? $c['title'] : ""; ?></td>
		<td><?php echo $depositTotal=$c['Price']; ?></td>
	    <td><?php echo $c['mode'] ? ucfirst($c['mode']) : "N\A"; ?></td>
		<td><?php echo $c['payment_method'] ? ucfirst($c['payment_method']) : "N\A"; ?></td>	
		<td><?php echo $c['transaction_id'] ? $c['transaction_id'] : "N\A"; ?></td>
		<td><?php echo $c['transaction_date'] ? $c['transaction_date'] : "N\A"; ?></td>	
        <td><?php if($c['status']=='unpaid'){ 
		    echo "<span class='text-danger'>".ucfirst($c['status'])."</span>"; 
			}else{ 
			echo "<span class='text-success'>".ucfirst($c['status'])."</span>"; 
			} ?>
		</td>			
		<td><?php echo $c['remark']; ?></td>
		<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?> </td>
        <td>
		<?php if(!empty($depositTotal)){ ?>
		<?php if($c['status']=='paid'){ ?>
		<a href="<?php echo site_url('admin/patient/print_patient_payment/'.$c['id']); ?>" id="patient_payment_print_btn" target="_blank" class="btn btn-info"><i class="fa fa-print"></i> Print</a>
		<?php } ?>
		<!--<a href="<?php echo site_url('admin/patient/edit_patient_payment/'.$patient['id'].'/'.$c['id']); ?>"  class="btn btn-info"><i class="fa fa-edit"></i></a>-->
		<?php } ?>   
		</td>		
    </tr>
	<?php  $totalDepositPrice = $totalDepositPrice + $depositTotal;
	 } 
	?>
	<tr>
	 <th class="text-right"> Total Amount (₹)</th>
	 <td><?php echo $totalDepositPrice; ?> </td>
	</tr>
	<?php }else{ ?>
	 <tr>
	 <th colspan="7" class="text-center"> No Deposit</th>
	</tr>
	<?php } ?>
</table>
</div>		
  <div class="col-md-12 mt-5 pt-1" style="border:2px solid; background:#f1f3fa;">
<?php 
     $this->CI->load->model('Therapy_model');
	 $PatientServiceList = $this->CI->Therapy_model->get_patient_service_list($patient['id']); 
	 $this->CI->load->model('Patient_invoices_model');
	 $serviceBill = $this->CI->Patient_invoices_model->get_patient_services_invoices($patient['id']); 
?>	
<?php if ($group_id != 15) { ?>
	<?php if ($group_id != 17) { ?>
	<!--<a href="<?php echo site_url('admin/patient/service_list/'.$patient['id']); ?>" class="btn btn-info btn-sm float_right mr-2"><i class="fa fa-list"></i> Add/Edit Service</a>-->
<?php } } ?>
  <h5>Patient Care</h5>
  <table class="table table-striped table-bordered">
    <tr>
		<th>Services</th>
		<th>Product Code</th>
		<th>HSN Code</th>
		<th>Qty</th>	
		<th>Total Amount</th>	
	    <th>Created Date</th>		
    </tr>
  <?php
	 //print_r($PatientServiceList);
	 $pcareTotalPrice=0;
	  if(!empty($PatientServiceList)){  
	 $therapyTotalPrice=0;  
	 foreach($PatientServiceList as $PatientService){
    ?>
	<tr>
     <td><?php echo $PatientService['service_name'].' (Rs.'.$PatientService['service_price'].')'; ?></td>
	 <td><?php echo $PatientService['prodcode']; ?></td>
	 <td><?php echo $PatientService['hsn_code']; ?></td>
	 <td> <?php echo $PatientService['service_price']." X ".$PatientService['total']; ?> </td>
	 <td> <?php echo $therapyTotal=$PatientService['total']*$PatientService['service_price']; ?> </td>
	 <td><?php echo date("d-m-Y h:i A", strtotime($PatientService['created_at']));  ?> </td>	
	 </tr>
	 <?php  $therapyTotalPrice = $therapyTotalPrice + $therapyTotal;
	 }
	 ?>
	 <tr>
	 <th colspan="4" class="text-right"> Total Amount (₹)</th>
	 <td><span id="serviceTotal"><?php echo $pcareTotalPrice + $therapyTotalPrice; ?></span></td>
	 </tr>
	  <tr>
	 <th colspan="3" class="text-right"> 
	  <?php 
	    $dissParams=array('patient_id'=>$patient['id'],'discount_type'=>'service','patient_type'=>'ipd');
	    $PatientSerDiscount = $this->CI->Patient_model->get_patient_discount($dissParams);  
		$discount_ser_percentage=$PatientSerDiscount['discount_percentage'];
		$discount_ser_fixed=$PatientSerDiscount['discount_fixed'];
		$discount_ser_status=$PatientSerDiscount['status'];
	  ?>
	  <?php if(!empty($discount_ser_status)) { 
	        if($discount_ser_status=='pending' || $discount_ser_status=='cancel'){ 
			echo '<span class="text-danger">Discount Approval '.ucfirst($discount_ser_status).'</span>';
			}else{
            echo '<span class="text-success">Discount '.ucfirst($discount_ser_status).'</span>';
			} 
	   }else{ 
	   ?>
	  <!--<button type="button" class="btn btn-outline-info btn-sm servicePatientDiscount" id="<?= $patient['id']?>" data-from="account" data-type="service" data-toggle="modal" data-target="#clickDiscountConfirmModal">Add Discount</button>-->
	   <?php } ?>
	  </th>
	 <th class="text-right">
      <?php $totalPrice=$pcareTotalPrice + $therapyTotalPrice; ?> 	 
	  Discount 	<?php if(!empty($discount_ser_percentage)) echo $discount_ser_percentage."%"; ?> (₹)
	  </th>
	 <td><?php if(!empty($discount_ser_percentage)){ echo $totalPrice * ($discount_ser_percentage / 100); }else{ echo $discount_ser_fixed; } ?>  </td>
	 </tr>
	  <tr>
	 <th colspan="4" class="text-right"> Payable Amount (₹)</th>
	 <td><?php  if($discount_ser_status=='approved') {
		         if($discount_ser_percentage!=''){ 
                   echo $totalPayable= $totalPrice - ($totalPrice * ($discount_ser_percentage / 100));
		 	       //echo $totalPayable = $totalPrice - $totalDiscount ;
	             }
				 if($discount_ser_fixed!='') {  
		 	      $totalPayable = $totalPrice - $discount_ser_fixed;
		          echo $totalPayable;
	             }
			    }else{
				 echo $totalPrice;
			    }
	 ?> </td>
	 </tr>
	  <?php echo form_open_multipart('admin/patient/print_patient_care_bill/'.$patient['id'] ,array("class"=>"form-horizontal","target"=>"_blank")); ?>
	 <tr>	
	 <td> <label for="payment_mode" class="control-label">Payment Mode</label><br>       
		  <select name="payment_mode"  id="order_payment_mode"  class="form-control" required> 
			<option value="">--Select--</option> 
			 <option value="online">Online</option> 
			 <option value="offline">Offline(Cash)</option> 			
		  </select>
		  <label for="transation_date" class="control-label">Payment Remark</label> <br>      
		  <input type="text" name="payment_remark" value="" class="form-control" id="payment_remark"> 
		  	<!--<a href="<?php echo site_url('admin/patient/draft_invoice/'.$patient['id']); ?>" id="patient_payment_print_btn" target="_blank" class="btn btn-info"><i class="fa fa-print"></i> Drafted Invoice</a>-->
	 </td>
	 <td colspan="2"> <label for="payment_method" class="control-label">Payment Method</label><br>       
		  <select name="payment_method"  id="payment_method"  class="form-control" required> 
			<option value="">--Select--</option> 
			<option value="Paytm">Paytm</option> 
			<option value="Google Pay">Google Pay</option>
			<option value="Phone Pay">Phone Pay</option>
			<option value="Netbanking">Netbanking </option>
			<option value="Bank Transfer">Bank Transfer</option>
			<option value="Debit cards">Debit cards</option>
			<option value="Credit Cards">Credit Cards</option>
			<option value="Other">Other/Cash</option>				
		  </select>
	 </td>
	 <td><label for="transaction_id" class="control-label">Transation ID</label><br>                
         <input type="text" name="transaction_id"  id="transaction_id"  value="" class="form-control">
	 </td>
	 <td><label for="transation_date" class="control-label">Transation Date<span class="text-danger">*</span></label> <br>      
        <input type="text" name="transation_date" value="<?php echo date('Y-m-d'); ?>" class="form-control-static datepicker" id="transation_date" readonly required> 
     </td>
	 <td>
	    <label for="transation_date" class="control-label">Order Date<span class="text-danger">*</span></label> <br>      
		<input type="text" name="order_date" value="<?php echo date('Y-m-d'); ?>" class="form-control-static datepicker mb-3" id="order_date" readonly required> 
		<!--<input type="submit" name="pushOrder" class="btn btn-info" value="Print Inoice & Push Order" id="create_invoice_link" onclick="return confirm('Are you sure?')">-->
	</td>
    </tr>	
	 <?php echo form_close(); ?>
	 <?php }else{ ?>
	 <tr>
	 <th colspan="7" class="text-center">Service is not exists</th>
	</tr>
	<?php } ?>
	</table>
<!--Paid  product invoice listing start//-->
<?php 
	 if(!empty($serviceBill)){ ?>
	 <h5>Service Invoice Details</h5>
      <table class="table table-striped table-bordered">
       <tr>
		<th>UHID</th>
		<th>Amount(₹)</th>
		<th>GST Amount(₹)</th>
		<th>Invoice Id</th>
		<th>Date</th>
		<th>Actions</th>
      </tr>
		<?php 
		 foreach($serviceBill as $key=>$c){ 
		  $invoiceUrl = !empty($c['order_id']) ? site_url('admin/orders/invoice/' . $c['order_id']) : site_url('clinic/invoice/service_export/' . $c['id']);
         ?>
		 <tr>
		 <td><?php echo $c['uhid']; ?></td>
		 <td><?php echo $c['amount_with_tax']; ?></td>
		 <td><?php echo $c['gst_amount'] ? $c['gst_amount'] : 'N\A'; ?></td>
		 <td><?php echo $c['company_initials']; ?>-<?php echo $c['year']; ?>-<?php echo $c['month']; ?>-<?php echo $c['serial_no']; ?></td>
		 <td><?php echo date("d-m-Y h:i A", strtotime($c['created'])); ?></td>
		 <td>
		  <?php if($c['order_status']=='cancelled'){ echo '<span class="text-danger">Cancelled</span>'; }else{ ?>
		  <a href="<?php echo $invoiceUrl; ?>" target="_blank" class="action-icon"> <i class="zmdi zmdi-print"></i></a>
		  <?php } ?>
		 </td>
		 </tr>
		     <?php if($c['discount_amount']){  ?>
			 <tr><td colspan="5"><h5>Invoice Dicount Details</h5></tr>
			 <tr>
			 <th>Amount(₹)</th>
			 <th>approver_name</th>
			 <th>approver_mobile</th>
			 <th>approver_role</th>
			 <th colspan="2">Remark</th>		
		     </tr>
			 <tr>
			 <td><?php echo $c['discount_amount']; ?></td>
			 <td><?php echo $c['approver_name']; ?></td>
			 <td><?php echo $c['approver_mobile']; ?></td>
			 <td><?php echo $c['approver_role']; ?></td>
			 <td colspan="2"><?php echo $c['remark']; ?></td>
			 </tr>
			 <?php } ?>
		 <?php } ?>
    </table>
	 <?php } ?>
<!--  product invoice listing end//-->	
  </div>
    <div class="col-md-12 mt-5 pt-1" style="border:2px solid; background:#f1f3fa;"> 
	<?php 
	 $this->CI->load->model('Package_model');
	 $PatientMedicine = $this->CI->Medicine_model->get_patient_billing_medicine_list($patient['id']);
	 //print_r($PatientMedicine);
	 $this->CI->load->model('Patient_invoices_model');
	 $productBill = $this->CI->Patient_invoices_model->get_patient_product_invoices($patient['id']); 
	 ?>
	 <?php if(!empty($PatientMedicine) && empty($productBill)){ ?>
	 <!--<a href="<?php echo site_url('admin/patient/medicine/'.$patient['id']); ?>" class="btn btn-info float_right  mr-2" target="_blank"><i class="fa fa-edit"></i> Medicine</a>-->
	 <?php } ?>
	<h5>Product List for Billing</h5>	
  <table class="table table-striped table-bordered">
    <tr>
		<th>Medicine</small></th>
		<th>HSN</th>
        <th>GST</th>		
		<th>Quantity</th>	
		<th>Rate</th>	
		<th>Discount</th>	
        <th>Amount</th>
        <th>Date</th>		
    </tr>
  <?php
	  $productTotalPrice=0;
	  //print_r($PatientMedicine); 
	  if(!empty($PatientMedicine)){
	  foreach($PatientMedicine as $medicine){  
	  ?>
	<tr>
      <td><?php echo $medicine['medicine_name']; ?></td>
	  <td> <?php echo $medicine['hsn_code']; ?> </td>
	  <td> <?php echo $medicine['gst_rate']; ?> </td>
	  <td> <?php echo $medicine['qty']; ?> </td>
	  <td> <?php echo $medicine['price_with_gst']; ?> </td>
	  <td> <?php echo $medicine['medicine_type']=='free' ? "100%" : "0%"; ?>  </td>
	  <td> <?php 
	     if($medicine['medicine_type']=='free'){
 			echo $withoutGSTotal=0;
		 }else{
	       echo $withoutGSTotal=$medicine['total_with_gst'];
		   $taxSumArray[$medicine['gst_rate']]+=$withoutGSTotal;
		 }	  
		 ?> 
	  </td>
	  <td><?php echo date("d-m-Y h:i A", strtotime($medicine['created_at']));  ?> </td>	
	 </tr>
	 <?php 
	  $productTotalPrice = $productTotalPrice + $withoutGSTotal;	 
     }
    ?>
	 <tr>
	 <th colspan="6" class="text-right"> Total Amount (₹)</th>
	 <td><span id="productTotal"><?php echo $productTotalPrice; ?></span></td>
	 </tr>
	  <?php $totalTax=0;  
			  foreach($taxSumArray as $gst=>$taxSum){ 
			  if($taxSum>0){
			    $totalGST= $taxSum * ($gst / 100);
				$totalTax+=$totalGST;
			 ?> 
		    <tr>
                <td  colspan="6" class="text-center"><strong>Output CGST @<?php echo $gst/2; ?>%</strong></td>
    	        <td>
				<?php  $totalCgst=$totalGST/2; 
				       echo round($totalCgst, 2);
				?>
				</td>
            </tr>
			 <tr>
			    <td  colspan="6" class="text-center"><strong>Output SGST @<?php echo $gst/2; ?>%</strong></td>
    	        <td>
				<?php  $totalSgst=$totalGST/2; 
				      echo round($totalSgst, 2);
				?>
				</td>
            </tr>
			 <?php 
			  }
			  } 
			  ?>
	  <tr>
	  <th colspan="3" class="text-right"> 
	  <?php 
	    $disParams=array('patient_id'=>$patient['id'],'discount_type'=>'product','patient_type'=>'ipd');
	    $PatientDiscount = $this->CI->Patient_model->get_patient_discount($disParams); 
		$discount_percentage=$PatientDiscount['discount_percentage'];
	    $discount_fixed=$PatientDiscount['discount_fixed'];
		$discount_status=$PatientDiscount['status'];
	  ?>
	   <?php if(!empty($discount_status)) { 
	        if($discount_status=='pending' || $discount_status=='cancel'){ 
			echo '<span class="text-danger">Discount Approval '.ucfirst($discount_status).'</span>';
			}else{
            echo '<span class="text-success">Discount '.ucfirst($discount_status).'</span>';
			} 
	   }else{ ?>
	   <?php if(empty($productBill)){ ?>
	  <!--<button type="button" class="btn btn-outline-info btn-sm servicePatientDiscount" data-from="account" data-type="product" id="<?= $patient['id']?>" data-toggle="modal" data-target="#clickDiscountConfirmModal">Add Discount</button>-->
	   <?php }
	   } 
	   ?>
	  </th>
	  <th colspan="3" class="text-right"> Discount  <?php if(!empty($discount_percentage)) echo $discount_percentage."%"; ?>  (₹)</th>
	 <td>
	  <?php if(!empty($discount_percentage)){ 
		    echo $totalPayable= $productTotalPrice * ($discount_percentage / 100);
		    }else{ echo $discount_fixed; } 
		 ?> 
	  </td>
	 </tr>
	  <tr>
	 <th colspan="6" class="text-right"> Payable Amount (₹)</th>
	 <!--<a href="<?php echo site_url('admin/patient/draft_invoice_medicine/'.$patient['id']); ?>" style="float: left;" id="patient_payment_print_btn" target="_blank" class="btn btn-info"><i class="fa fa-print"></i> Drafted Invoice</a>-->
	 <td><?php if($discount_status=='approved') {
		         if($discount_percentage!='') {  
				    echo $totalPayable=  $productTotalPrice - ($productTotalPrice * ($discount_percentage / 100));
				   //echo $totalPayable = $productTotalPrice - $totalDiscount ;
				 }
				 if($discount_fixed!='') {  
		 	      echo $totalPayable= $productTotalPrice - $discount_fixed; 
	             }
			    }else{
				 echo $productTotalPrice;
			    }
	 ?> 
	 </td>
	 <td>
	  <?php if($totalPayable>0 || $productTotalPrice>0){ ?>
	   <!--<a href="<?php echo site_url('admin/patient/print_patient_product_bill/'.$patient['id']); ?>" onclick="return confirm('Are you sure?')" class="btn btn-info float_right" id="create_invoice_link" target="_blank"><i class="fa fa-print"></i> Print Inoice & Push Order</a>-->
	  <?php } ?>
	  </td>
	 </tr>
	  <?php }else{ ?>
	 <tr>
	 <th colspan="7" class="text-center">Medicine not available for Billing</th>
	</tr>
	<?php } ?>
</table>
<!--End of No data//-->
<!--Paid  product invoice listing start//-->
<?php  
	 if(!empty($productBill)){ ?>
	 <h5>Product Invoice Details</h5>
      <table class="table table-striped table-bordered">
       <tr>
		<th>UHID</th>
		<th>Order ID</th>
		<th>Invoice Id</th>
		<th>Date</th>
		<th>Actions</th>
      </tr>
		<?php 
		 foreach($productBill as $key=>$c){ ?>
		 <tr>
		 <td><?php echo $c['uhid']; ?></td>
		 <td><?php echo $c['order_id']; ?></td>
		 <td><?php echo $c['company_initials']; ?>-<?php echo $c['year']; ?>-<?php echo $c['month']; ?>-<?php echo $c['serial_no']; ?></td>
		 <td><?php echo date("d-m-Y h:i A", strtotime($c['created'])); ?></td>
		 <td>
		 
		 <!--<a href="<?php echo site_url('admin/invoice/view_detail/'.$c['invoice_id']); ?>" target="_blank" class="action-icon" title="Print"> <i class="zmdi zmdi-eye"></i></a>-->
		  <?php $orderDetail=$this->CI->Order_model->get_order($c['order_id']); 
		    if($orderDetail['delivery_status']=='cancelled'){ echo '<span class="text-danger">'.ucfirst('cancelled').'</span>'; }else{ 
		 ?>
		 <a href="<?php echo site_url('admin/orders/invoice/'.$c['order_id']); ?>" target="_blank" class="action-icon" title="Print"> <i class="zmdi zmdi-print"></i></a>
		 <?php $invoiceDate=date('Y-m-d', strtotime($c['created'].' + '.$configArr['invoice_locked_days'].' days'));  
		   if($invoiceDate>=date('Y-m-d') && $orderDetail['delivery_status']=='delivered'){ ?>
		    <!--<a href="<?php echo site_url('admin/orders/edit_order/'.$c['order_id']); ?>" target="_blank" class="action-icon" title="Edit"> <i class="zmdi zmdi-edit"></i></a>-->
		   <?php 
		     }else{ echo " Edit Locked"; }
			} 
		   ?>
		 </td>
		 </tr>
		  <?php if($c['discount_amount']){  ?>
			 <tr><td colspan="5"><h5>Invoice Dicount Details</h5></tr>
			 <tr>
			 <th>Amount(₹)</th>
			 <th>approver_name</th>
			 <th>approver_mobile</th>
			 <th>approver_role</th>
			 <th colspan="2">Remark</th>		
		     </tr>
			 <tr>
			 <td><?php echo $c['discount_amount']; ?></td>
			 <td><?php echo $c['approver_name']; ?></td>
			 <td><?php echo $c['approver_mobile']; ?></td>
			 <td><?php echo $c['approver_role']; ?></td>
			 <td colspan="2"><?php echo $c['remark']; ?></td>
			 </tr>
			 <?php } ?>
		 <?php } ?>
    </table>
	 <?php } ?>
<!--  product invoice listing end//-->

</div>
</div>
<!--End of Data display of Bill Details//--> 

<?php include('confirm_invoice_modal.php'); ?>	
<?php include('confirm_discount_modal.php'); ?>
<!--JQuery-->
<script>
	$( ".datepicker" ).datepicker({
		dateFormat: "yy-mm-dd", 
		maxDate: '0', 
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
	});
$('#discount_percentage').on('change', function() {
  if(this.value>0){
	  $("#discount_fixed").val('');	
	  $("#discount_fixed").attr('disabled','disabled');
  }else{
	$("#discount_fixed").removeAttr('disabled');
    
  }
});	
</script>