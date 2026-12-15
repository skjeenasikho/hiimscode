<div class="clearfix"></div>
<div class="padding_10">
<?php
   $this->session->set_userdata('previous_url', current_url());
   $this->CI->load->model('Registration_model');
   $patientArr = $this->CI->Registration_model->get_patient_registration($patient['patient_id']);
   $userPreviousEntryPermission = $this->CI->Configuration_model->get_user_previous_entry_permission();
   //echo $patientArr['branch_id'];
   ?>
<span><b>Patient:</b> <?php echo $patientArr['patient'].'('.$patientArr['contact_number'].')'; ?>  <b>Registeration Date:</b> <?php echo date("d-m-Y h:i A", strtotime($patient['created_at'])); ?></span>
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
	 $dataBill = $this->Payment_model->get_patient_payment($patient['id']); 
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
     $this->CI->load->model('Therapy_model');
	 $PatientServiceList = $this->CI->Therapy_model->get_patient_service_list($patient['id']); 
	 $this->CI->load->model('Patient_invoices_model');
	 $serviceBill = $this->CI->Patient_invoices_model->get_patient_services_invoices($patient['id']);  
?>	
<?php if($patient['meta_value'] == date('Y-m-d') || $patient['type'] == 'day_care' ){ ?>
	<a href="<?php echo site_url('admin/patient/service_list/'.$patient['id']); ?>" class="btn btn-info btn-sm float_right mr-2"><i class="fa fa-list"></i> Add/Edit Service</a>
<?php } ?> 

<!--Paid  product invoice listing start//-->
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
	  <button type="button" class="btn btn-outline-info btn-sm servicePatientDiscount" id="<?= $patient['id']?>" data-from="account" data-type="service" data-toggle="modal" data-target="#clickDiscountConfirmModal">Add Discount</button>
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
	  <?php echo form_open_multipart('admin/patient/print_patient_care_bill/'.$patient['id'] ,array("class"=>"form-horizontal","target"=>"_blank", 'id' => 'medicineForm')); ?>
	 <tr>	
	    <?php $this->load->view('blocks/paymentTrRow', ['previousEntryPermission'=>$userPreviousEntryPermission, 'draftInvoice' => 'javascript:;', 'data' => $patient, 'layout' => 'patientServices' ]); ?>
    </tr>	
	 <?php echo form_close(); ?>
	 <?php }else{ ?>
	 <tr>
	 <th colspan="7" class="text-center">Service is not exists</th>
	</tr>
	<?php } ?>
	</table>
<?php 
	 if(!empty($serviceBill)){ ?>
	 <h5>Patient Service Invoice List</h5>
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
		 foreach($serviceBill as $key=>$c){ ?>
		 <tr>
		 <td><?php echo $c['uhid']; ?></td>
		 <td><?php echo $c['amount_with_tax']; ?></td>
		 <td><?php echo $c['gst_amount'] ? $c['gst_amount'] : 'N\A'; ?></td>
		 <td><?php echo $c['company_initials']; ?>-<?php echo $c['year']; ?>-<?php echo $c['month']; ?>-<?php echo $c['serial_no']; ?></td>
		 <td><?php echo date("d-m-Y h:i A", strtotime($c['created'])); ?></td>
		 <td>
		  <?php if($c['order_status']=='cancelled'){ echo '<span class="text-danger">Cancelled</span>'; }else{
		  
		  if($patient['patient_panel'] == 'TPA' && empty($c['order_id'])){
		  ?>
		  <a target= '_blank' href="<?php echo site_url('clinic/invoice/tpa_service_export/'.$c['id']); ?>" target="_blank" class="action-icon"> <i class="zmdi zmdi-print"></i></a>
		  <?php }else{?>
		  <a href="<?php echo site_url('admin/orders/invoice/'.$c['order_id']); ?>" target="_blank" class="action-icon"> <i class="zmdi zmdi-print"></i></a>
		  <?php } } ?>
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
		 <a href="<?php echo site_url('admin/invoice/export/'.$c['id']); ?>" class="action-icon"> <i class="zmdi zmdi-print"></i></a>
		 <!--a href="<?php echo site_url('admin/invoice/discharge_edit/'.$c['id']); ?>" class="action-icon"> <i class="zmdi zmdi-edit"></i></a-->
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
<?php include('confirm_discharge_patient_discount_modal.php'); ?>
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