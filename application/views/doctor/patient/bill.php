<a href="<?php echo site_url('doctor/patient/details/'.$patient['id']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
<div class="clearfix"></div>
<div class="padding_10">
<?php
   $this->CI->load->model('Registration_model');
   $patientArr = $this->CI->Registration_model->get_patient_registration($patient['patient_id']);
   //echo $patientArr['branch_id'];
   ?>
<span><b>Patient:</b> <?php echo $patientArr['patient'].'('.$patientArr['uhid'].')'; ?>  <b>Registeration Date:</b> <?php echo date("d-m-Y h:i A", strtotime($patient['created_at'])); ?></span>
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
		<th>Transation ID</th>
		<th>Transation Date</th>	
		<th>Remark</th>
		<th>Created Date</th>
    </tr>
	<?php   
	 $this->CI->load->model('Payment_model');
	 $dataBill = $this->CI->Payment_model->get_patient_payment($patient['patient_id']); 
     $totalDepositPrice=0;
    if(!empty($dataBill)){	 
	foreach($dataBill as $c){ ?>
    <tr>
		<td><?php echo $c['title'] ? $c['title'] : ""; ?></td>
		<td><?php echo $depositTotal=$c['Price']; ?></td>
	    <td><?php echo $c['mode'] ? ucfirst($c['mode']) : "N\A"; ?></td>
		<td><?php echo $c['transaction_id'] ? $c['transaction_id'] : "N\A"; ?></td>
		<td><?php echo $c['transaction_date'] ? $c['transaction_date'] : "N\A"; ?></td>		
		<td><?php echo $c['remark']; ?></td>
		<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?> </td>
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
  <div class="col-md-12 mt-5">  
  <h5>Patient Care</h5>
  <table class="table table-striped table-bordered">
    <tr>
		<th>Services</th>
		<th>Total</th>	
		<th>Used</th>	
		<th>Total Amount</th>	
	    <th>Date</th>			
    </tr>
  <?php
	 $this->CI->load->model('Package_model');
	 $PatientPackage = $this->CI->Package_model->get_patient_package($patient['id']);
	 $this->CI->load->model('Therapy_model');
	 $PatientExtraTherapy = $this->CI->Therapy_model->get_patient_extra_therapy($patient['id']); 
	 //print_r($PatientExtraTherapy);
	 $pcareTotalPrice=0;
	  if(!empty($PatientPackage) || !empty($PatientExtraTherapy)){
	 foreach($PatientPackage as $package){ ?>
	  <?php 
	  $startDate = strtotime(date("Y-m-d", strtotime($package['start_date'])));
	  $endDate = strtotime(date("Y-m-d", strtotime($package['end_date'])));
      $todayDate = strtotime(date("Y-m-d"));
	  if($todayDate >= $startDate){ 
	  ?>
	<tr>
    <td> 	 
	<?php echo "Patient Care ".$package['package_name'].' (Rs.'.$package['package_price'].')'; ?>
	 </td>
	   <td><?php echo  $days = ceil(abs($endDate - $startDate) / 86400)+1; ?></td>
	 <td> <?php 	 
	 if($todayDate <= $endDate){ 
			$daysSpend = ceil(abs($todayDate - $startDate) / 86400)+1;
			$totalDays=$daysSpend;	 
			echo $package['package_price']." X ".$totalDays;
		 }else{
			$daysSpend = ceil(abs($endDate - $startDate) / 86400)+1;
			$totalDays=$daysSpend;	 
			echo $package['package_price']." X ".$totalDays;
		 }		 
     ?> 
	 </td>
	 <td> <?php echo $careTotal=$totalDays*$package['package_price']; ?> </td>
	 <td><?php echo date("d-m-Y h:i A", strtotime($package['created_at']));  ?> </td>	
	 </tr>
	 <?php 
	 $pcareTotalPrice = $pcareTotalPrice + $careTotal;
     }
	 }
	 $therapyTotalPrice=0;
	 foreach($PatientExtraTherapy as $extraTherapy){
    ?>
	<tr>
     <td><?php echo $extraTherapy['therapy_name'].' (Rs.'.$extraTherapy['therapy_price'].')'; ?></td>
	 <td> <?php echo $extraTherapy['total']; ?> </td>
	 <td> <?php echo $extraTherapy['therapy_price']." X ".$extraTherapy['total']; ?> </td>
	 <td> <?php echo $therapyTotal=$extraTherapy['total']*$extraTherapy['therapy_price']; ?> </td>
	 <td><?php echo date("d-m-Y h:i A", strtotime($extraTherapy['created_at']));  ?> </td>	
	 </tr>
	 <?php $therapyTotalPrice = $therapyTotalPrice + $therapyTotal;
	 }
	 ?>
	 <tr>
	 <th colspan="3" class="text-right"> Total Amount (₹)</th>
	 <td><?php echo $pcareTotalPrice + $therapyTotalPrice; ?> </td>
	 </tr>
	  <tr>
	 <th colspan="2" class="text-right"> 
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
	   } ?>
	  </th>
	 <th class="text-right"> 
	  Discount 	
	  </th>
	 <td><?php if(!empty($discount_ser_percentage)){ echo $discount_ser_percentage."%"; }else{ echo "Rs. ".$discount_ser_fixed; } ?>  </td>
	 </tr>
	  <tr>
	 <th colspan="3" class="text-right"> Payable Amount (₹)</th>
	 <td><?php   $totalPrice=$pcareTotalPrice + $therapyTotalPrice;
	             if($discount_ser_status=='approved') {
		         if($discount_ser_percentage!='') {  
				   echo $totalDiscount= $totalPrice - ($totalPrice * ($discount_ser_percentage / 100));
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
	 <?php }else{ ?>
	 <tr>
	 <th colspan="7" class="text-center">Service is not exists</th>
	</tr>
	<?php } ?>
	</table>	
  </div>
    <div class="col-md-12 mt-5"> 
	<h5>Product Bill Details</h5>	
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
	 $this->CI->load->model('Package_model');
	 $PatientMedicine = $this->CI->Medicine_model->get_patient_billing_medicine_list($patient['id']);
	 //echo "<pre>"; print_r($PatientMedicine);
	  $productTotalPrice=0;
	  if(!empty($PatientMedicine)){ 
	  foreach($PatientMedicine as $medicine){ ?>
	<tr>
       <td><?php echo $medicine['medicine_name']; ?></td>
	  <td> <?php echo $medicine['hsn_code']; ?> </td>
	  <td> <?php echo $medicine['gst_rate']; ?> </td>
	  <td> <?php echo $medicine['qty']; ?> </td>
	  <td> <?php echo $medicine['price_with_gst']; ?> </td>
	  <td> <?php echo $medicine['medicine_type']=='free' ? "100%" : "0%"; ?>  </td>
	  <td> <?php 
	     if($medicine['medicine_type']=='free'){
 			echo $productTotal=0;
		 }else{
	      echo $productTotal=$medicine['price_with_gst']*$medicine['qty'];
		 }	  
		 ?> 
	  </td>
	  <td><?php echo date("d-m-Y h:i A", strtotime($medicine['created_at']));  ?> </td>	
	 </tr>
	 <?php 
	  $productTotalPrice = $productTotalPrice + $productTotal;
     }
    ?>
	 <tr>
	 <th colspan="6" class="text-right"> Total Amount (₹)</th>
	 <td><?php echo $productTotalPrice; ?> </td>
	 </tr>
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
	   } ?>
	  </th>
	  <th colspan="3" class="text-right"> Discount</th>
	 <td>
	  <?php if(!empty($discount_percentage)){ echo $discount_percentage."%"; }else{ echo "Rs. ".$discount_fixed; } ?> 
	  </td>
	 </tr>
	  <tr>
	 <th colspan="6" class="text-right"> Payable Amount (₹)</th>
	 <td><?php if($discount_status=='approved') {
		         if($discount_percentage!='') {  
				   $totalDiscount= $productTotalPrice - ($productTotalPrice * ($discount_percentage / 100));
		 	       echo $totalPayable = $productTotalPrice - $totalDiscount ;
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
	  <?php }else{ ?>
	 <tr>
	 <th colspan="7" class="text-center">Medicine is not exists</th>
	</tr>
	<?php } ?>
</table>
<!--End of No data//-->
</div>
</div>
<!--End of Data display of Bill Details//--> 
		   
<?php include('confirm_discount_modal.php'); ?>
<!--JQuery-->
<script>
	$( ".datepicker" ).datepicker({
		dateFormat: "yy-mm-dd", 
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
	});
</script>