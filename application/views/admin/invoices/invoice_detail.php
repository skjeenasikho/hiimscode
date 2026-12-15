
<div class="row">
	<div class="col-md-6">
		<?php  
			$details = reset($invoice);
			echo "<b>Patient: </b>".$details['patient_name']. " (". $details['uhid'] .")"; 
		?>
	</div>
	<div class="col-md-6">
		<div style="display: flex;justify-content: end;">
			<table>
				<tr><td><b class="mx-1">Invoice No: </b></td><td><?= "JS/{$details['year']}/{$details['month']}/{$details['serial_no']}"; ?></td></tr>
				<tr><td><b class="mx-1">Invoice Date: </b></td><td><?= date("d-m-Y", strtotime($details['created'])) ?></td></tr>
			</table>
		</div>
	</div>
</div>
<div class="col-md-12 mt-2 mb-5" style="border:2px solid; background:#f1f3fa;"> 
	<div style="display: block ruby;" class="my-3">
		<h5>Product Bill Details</h5>
		<a target="_blank" href='<?= base_url("admin/orders/invoice/{$details['order_id']}"); ?>' class="btn btn-success text-light" style="float: right;">Print</a>	
	</div>
  <table class="table table-striped table-bordered">
    <tr>
		<th>Medicine</th>
		<th>HSN</th>
        <th>GST</th>		
		<th>Quantity</th>	
		<th>Rate</th>	
		<th>Discount</th>	
        <th>Amount</th>
        <th>Date</th>		
    </tr>
  <?php
      $patient_id=$invoice[0]['patient_id'];
	  $patientName=$invoice[0]['patient_name'];
	  $discount_percentage=$invoice[0]['discount_percentage'];
	  $discount_fixed=$invoice[0]['discount_fixed'];
	  $discount_status=$invoice[0]['status'];	  
	  $productTotalPrice=0;
	  if(!empty($invoice)){ 
	  foreach($invoice as $c){ ?>
	<tr>
      <td> <?php echo $c['medicine_name']; ?> </td>
	  <td> <?php echo $c['hsn_code']; ?> </td>
	  <td> <?php echo $c['gst_rate']; ?> </td>
	  <td> <?php echo $c['qty']; ?> </td>
	  <td> <?php echo $c['price_with_gst']; ?> </td>
	  <td> <?php echo $c['medicine_type']=='free' ? "100%" : "0%"; ?>  </td>
	  <td> <?php 
	     if($c['medicine_type']=='free'){
 			echo $withoutGSTotal=0;
		 }else{
	       echo $withoutGSTotal=$c['total_with_gst'];
		   $taxSumArray[$c['gst_rate']]+=$withoutGSTotal;
		 }	  
		 ?> 
	  </td>
	  <td><?php echo date("d-m-Y h:i A", strtotime($c['created']));  ?> </td>	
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
			 <?php } ?>
		<tr>
	  <th colspan="3" class="text-right"> 
	   <?php 
	    if($productTotalPrice>0) {
		  if(!empty($discount_status)) { 
	        if($discount_status=='pending' || $discount_status=='cancel'){ 
			echo '<span class="text-danger">Discount Approval '.ucfirst($discount_status).'</span>';
			}else{
            echo '<span class="text-success">Discount '.ucfirst($discount_status).'</span>';
			} 
	     }
	    } 
	   ?>
	  </th>
	  <th colspan="3" class="text-right"> Discount Amount  <?php if(!empty($discount_percentage)) echo $discount_percentage."%"; ?> (₹)</th>
	 <td>
	  <?php if(!empty($discount_percentage)){ echo $totalPayable= $productTotalPrice * ($discount_percentage / 100); }else{ echo $discount_fixed; } ?> 
	  </td>
	 </tr>
	  <tr>
	 <th colspan="6" class="text-right"> Payable Amount (₹)</th>
	 <td><?php if($discount_status=='approved') {
		         if($discount_percentage!='') {  
				    $totalPayable= $productTotalPrice - ($productTotalPrice * ($discount_percentage / 100));
		 	        echo $totalPayable;
				   //echo $totalPayable = $productTotalPrice - $totalDiscount ;
				 }
				 if($discount_fixed!='') {  
		 	      $totalPayable = $productTotalPrice - $discount_fixed;
		          echo $totalPayable;
	             }
			    }else{
				 echo $productTotalPrice;
			    }
	 ?> 
	 </td>
	 </tr>	 
	  <?php  } ?>
</table>
</div>
<!--End of No data//-->