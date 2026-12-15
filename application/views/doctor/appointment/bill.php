<a  href="<?php echo site_url('doctor/appointment/details/'.$appointment['id']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
<div class="clearfix"></div>
<div class="padding_10">
<?php  
   $this->CI->load->model('Registration_model');
   $patientArr = $this->CI->Registration_model->get_patient_registration($appointment['patient_id']);
   ?>
<span><b>Patient:</b> <?php echo $patientArr['patient'].'('.$patientArr['uhid'].')'; ?>  <b>Admit Date:</b> <?php echo date("d-m-Y h:i A", strtotime($appointment['created_at'])); ?></span>
</div>
<div class="row">
    <div class="col-md-12">  
	<h5>Patient Deposit Details</h5>
<!--Data display payment deposit-->       
<table class="table table-striped table-bordered">
    <tr>
		<th>Payment Title</th>
		<th>Price</th>
		<th>Mode</th>	
		<th>Payment Method</th>
		<th>Transation ID</th>
		<th>transation Date</th>	
	 	<th>remark</th>
		<th>Date</th>
    </tr>
	<?php  
	 $this->CI->load->model('Payment_model');
	 $dataBill = $this->CI->Payment_model->get_opd_patient_payment($appointment['id']); 
     $totalDepositPrice=0;
    if(!empty($dataBill)){		 
	foreach($dataBill as $c){ ?>
    <tr>
		 <td><?php echo $c['title']; ?></td>
		 <td><?php echo $depositTotal=$c['Price']; ?></td>
		 <td><?php echo $c['mode'] ? ucfirst($c['mode']) : "N\A"; ?></td>
		 <td><?php echo $c['payment_method'] ? $c['payment_method'] : "N\A"; ?></td>
		 <td><?php echo $c['transaction_id'] ? $c['transaction_id'] : "N\A"; ?></td>
		 <td><?php echo $c['transaction_date']!='0000-00-00' ? $c['transaction_date'] : "N\A"; ?></td>		
		 <td><?php echo $c['remark']; ?></td>
		 <td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?> </td>	
    </tr>
	<?php $totalDepositPrice = $totalDepositPrice + $depositTotal;
	} ?>
	<tr>
	 <th class="text-right"> Total Amount (₹)</th>
	 <td><?php echo $totalDepositPrice; ?> </td>
	</tr>
	<?php }else{ ?>
	 <tr>
	 <th colspan="9" class="text-center"> No Deposit</th>
	</tr>
	<?php } ?>
</table>
<!--End of Data display deposit//--> 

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
	  $this->CI->load->model('Medicine_model');
	  $PatientMedicine = $this->CI->Medicine_model->get_patient_billing_medicine_list($appointment['id']);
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
	   
     } ?>
	  <tr>
	 <th colspan="6" class="text-right"> Total Amount (₹)</th>
	 <td><span id="productTotal"><?php echo $productTotalPrice; ?></span></td>
	 </tr>
	  <tr>
	  <th colspan="3" class="text-right"> 
	  <?php 
	    $disParams=array('patient_id'=>$appointment['id'],'discount_type'=>'product','patient_type'=>'opd');
		$this->CI->load->model('Patient_model');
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
	  <th colspan="3" class="text-right"> Discount Amount (₹)</th>
	 <td>
	  <?php if(!empty($discount_percentage)){ echo $discount_percentage."%"; }else{ echo $discount_fixed; } ?> 
	  </td>
	 </tr>
	<tr>
	 <th colspan="6" class="text-right"> Payable Amount (₹)</th>
	 <td><?php if($discount_status=='approved') {
		         if($discount_percentage!='') {  
				    $totalDiscount= $productTotalPrice - ($productTotalPrice * ($discount_percentage / 100));
		 	        echo $totalDiscount + $totalTax;
				   //echo $totalPayable = $productTotalPrice - $totalDiscount ;
				 }
				 if($discount_fixed!='') {  
		 	      $totalPayable = $productTotalPrice - $discount_fixed;
		          echo $totalPayable + $totalTax;
	             }
			    }else{
				 echo $productTotalPrice + $totalTax;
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

<!--No data-->
<?php
	if(count($dataBill)==0){
?>
 <div align="center"><h3>Data is not exists</h3></div>
<?php
	}
?>
<!--End of No data//-->
 
<?php include('confirm_invoice_modal.php'); ?>	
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