<div class="clearfix"></div>
<div class="padding_10">
<?php
   $this->session->set_userdata('previous_url', current_url());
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
		<th>Method</th>
		<th>Transation ID</th>
		<th>Transation Date</th>	
		<th>Remark</th>
		<th>Created Date</th>
    </tr>
	<?php   
	 $this->load->model('Payment_model');
	 $dataBill = $this->Payment_model->get_patient_payment($patient['patient_id']); 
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
  <div class="col-md-12 mt-5 pt-1" style="border:2px solid; background:#f1f3fa;">
<?php 
     $this->CI->load->model('Package_model');
	 $PatientPackage = $this->CI->Package_model->get_patient_package($patient['id']);
	 $this->CI->load->model('Therapy_model');
	 $PatientExtraTherapy = $this->CI->Therapy_model->get_patient_extra_therapy($patient['id']); 
	 $this->CI->load->model('Patient_invoices_model');
	 $serviceBill = $this->CI->Patient_invoices_model->get_patient_services_invoices($patient['id']); 
?>	
<?php if(empty($serviceBill)){ ?> 
  <a href="<?php echo site_url('admin/patient/print_patient_care_bill/'.$patient['id']); ?>" onclick="return confirm('Are you sure?')" class="btn btn-info float_right" target="_blank"><i class="fa fa-print"></i> Create & Print Inoice</a> 
<?php } ?>
  <h5>Patient Care</h5>
  <table class="table table-striped table-bordered">
    <tr>
		<th>Services</th>
		<th>Total</th>	
		<th>Used</th>	
		<th>Total Amount</th>	
	    <th>Created Date</th>			
    </tr>
  <?php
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
	 <?php $packageArr = $this->CI->Package_model->get_package($package['package_id']);
	 echo "Patient Care ".$packageArr['package'].' (Rs.'.$packageArr['price'].')'; 
	 ?>
	 </td>
	 <td><?php echo  $days = ceil(abs($endDate - $startDate) / 86400)+1; ?></td>
	 <td> <?php 	
    	 if($todayDate <= $endDate){ 
			$daysSpend = ceil(abs($todayDate - $startDate) / 86400)+1;
			$totalDays=$daysSpend;	 
			echo $packageArr['price']." X ".$totalDays;
		 }else{
			$daysSpend = ceil(abs($endDate - $startDate) / 86400)+1;
			$totalDays=$daysSpend;	 
			echo $packageArr['price']." X ".$totalDays;
		 }	
	 ?> 
	 </td>
	 <td> <?php echo $careTotal=$totalDays*$packageArr['price']; ?> </td>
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
    <td> 	 
	<?php $therapyArr = $this->CI->Therapy_model->get_therapy($extraTherapy['therapy_id']);
	  echo $therapyArr['medicine_name'].' (Rs.'.$therapyArr['price'].')'; 
	 ?>
	 </td>
	  <td> <?php echo $extraTherapy['total']; ?> </td>
	 <td> <?php echo $therapyArr['price']." X ".$extraTherapy['total']; ?> </td>
	 <td> <?php echo $therapyTotal=$extraTherapy['total']*$therapyArr['price']; ?> </td>
	 <td><?php echo date("d-m-Y h:i A", strtotime($extraTherapy['created_at']));  ?> </td>	
	 </tr>
	 <?php $therapyTotalPrice = $therapyTotalPrice + $therapyTotal;
	 }
	 ?>
	 <tr>
	 <th colspan="3" class="text-right"> Total Amount (₹)</th>
	 <td><span id="serviceTotal"><?php echo $pcareTotalPrice + $therapyTotalPrice; ?></span></td>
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
	 <td><?php if(!empty($discount_ser_percentage)){ echo $discount_ser_percentage."%"; }else{ echo $discount_ser_fixed; } ?>  </td>
	 </tr>
	  <tr>
	 <th colspan="3" class="text-right"> Payable Amount (₹)</th>
	 <td><?php $totalPrice=$pcareTotalPrice + $therapyTotalPrice;
	            if($discount_ser_status=='approved') {
		         if($discount_ser_percentage!='') { 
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
        <th align="left" width="8%"><input type="checkbox" id="chkAll" /></th>
		<th>UHID</th>
		<th>Amount(₹)</th>
		<th>GST Amount(₹)</th>
		<th>Invoice Id</th>
		<th>Date</th>
		<th>Actions</th>
      </tr>
        <?php echo form_open_multipart('clinic/patient/print_all_service_bill/'.$patient['id'] ,array("class"=>"form-horizontal","target"=>"_blank")); ?>
		<?php 
		 foreach($serviceBill as $key=>$c){ ?>
		 <tr>
		 <td class="printInvoiceMain">
		   <?php if($c['status']!='cancelled'){ ?>
		     <input type="checkbox" name="printInvoiceID[]" id="printInvoiceID" value="<?php echo $c['id']; ?>" />
		   <?php } ?>
		 </td>    
		 <td><?php echo $c['uhid']; ?></td>
		 <td><?php echo $c['amount_with_tax']; ?></td>
		 <td><?php echo $c['gst_amount'] ? $c['gst_amount'] : 'N\A'; ?></td>
		 <td><?php echo $c['company_initials']; ?>-<?php echo $c['year']; ?>-<?php echo $c['month']; ?>-<?php echo $c['serial_no']; ?></td>
		 <td><?php echo $c['created']; ?></td>
		 <td>
		  <?php if($c['status']!='cancelled'){ ?>
		 <a href="<?php echo site_url('clinic/invoice/service_export/'.$c['id']); ?>" target="_blank" class="action-icon"> <i class="zmdi zmdi-print"></i></a>
		 <!--a href="<?php echo site_url('clinic/invoice/discharge_edit/'.$c['id']); ?>" class="action-icon"> <i class="zmdi zmdi-edit"></i></a-->
		  <?php }else{ ?>
		  <span class="text-danger">Cancelled</span>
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
		  <tr><td><input type="submit" class="btn btn-info" value="Print All" onClick="return patientAllInvoiceConfirm()"></td></tr>
		  <?php echo form_close(); ?>
    </table>
	 <?php } ?>
<!--  product invoice listing end//-->	
  </div>
    <div class="col-md-12 mt-5 pt-1" style="border:2px solid; background:#f1f3fa;"> 
	<?php 
	 $this->CI->load->model('Package_model');
	 $PatientMedicine = $this->CI->Medicine_model->get_patient_billing_medicine_list($patient['id']);
	 $this->CI->load->model('Patient_invoices_model');
	 $productBill = $this->CI->Patient_invoices_model->get_patient_product_invoices($patient['id']); 
	 ?>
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
	  $productTotalPrice=0;
	  if(!empty($PatientMedicine)){
	  foreach($PatientMedicine as $medicine){ ?>
	<tr>
      <td> 	 
	    <?php $medicineArr = $this->CI->Medicine_model->get_medicine($medicine['medicine_id']);
	     echo $medicineArr['name']; 
	    ?>
	  </td>
	  <td> <?php echo $medicineArr['hsn_code']; ?> </td>
	  <td> <?php echo $medicineArr['gst_rate']; ?> </td>
	  <td> <?php echo $medicine['qty']; ?> </td>
	  <td> <?php echo $medicineArr['price']; ?> </td>
	  <td> <?php echo $medicine['medicine_type']=='free' ? "100%" : "0%"; ?>  </td>
	  <td> <?php 
	     if($medicine['medicine_type']=='free'){
 			echo $productTotal=0;
		 }else{
	       $productTotal=$medicineArr['price']*$medicine['qty'];
		  echo $GSTproductTotal=$productTotal - ($productTotal * ($medicineArr['gst_rate'] / 100));
		  $taxSumArray[$medicineArr['gst_rate']]+=$medicineArr['price'];
		 }	  
		 ?> 
	  </td>
	  <td><?php echo date("d-m-Y h:i A", strtotime($medicineArr['created_at']));  ?> </td>	
	 </tr>
	 <?php 
	  $productTotalPrice = $productTotalPrice + $GSTproductTotal;
	   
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
	   } ?>
	  </th>
	  <th colspan="3" class="text-right"> Discount </th>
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
	 <th colspan="7" class="text-center">Medicine Bill is not exists</th>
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
		<th>Amount(₹)</th>
		<th>GST Amount(₹)</th>
		<th>Invoice Id</th>
		<th>Date</th>
		<th>Actions</th>
      </tr>
		<?php 
		 foreach($productBill as $key=>$c){ ?>
		 <tr>
		 <td><?php echo $c['uhid']; ?></td>
		 <td><?php echo $c['amount_with_tax']; ?></td>
		 <td><?php echo $c['gst_amount'] ? $c['gst_amount'] : 'N\A'; ?></td>
		 <td><?php echo $c['company_initials']; ?>-<?php echo $c['year']; ?>-<?php echo $c['month']; ?>-<?php echo $c['serial_no']; ?></td>
		 <td><?php echo $c['created']; ?></td>
		 <td>
		  <?php if(empty($c['discount_amount'])){  ?>
		 <a href="<?php echo site_url('clinic/invoice/export/'.$c['id']); ?>" class="action-icon"> <i class="zmdi zmdi-print"></i></a>
		 <a href="<?php echo site_url('clinic/invoice/discharge_edit/'.$c['id']); ?>" class="action-icon"> <i class="zmdi zmdi-edit"></i></a>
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
</div>
<!--End of Data display of Bill Details//--> 

		   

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
	
	$("#chkAll").click(function () { 
	  $(".printInvoiceMain input[type=checkbox]").prop("checked", this.checked);     	 
   });

	function patientAllInvoiceConfirm()
	{ 	
	   if (!$('.printInvoiceMain input[type=checkbox]:checked').length > 0) {
        alert("Please Check atleast one Invoice");
	    return false;
       }else{
		alert("Are you sure want to print all Invoice?"); 
		 return true;
	   }
	   
	}
</script>