<table class="table table-striped table-bordered">
    <tr>
		<th>Medicine</th>
		<th>HSN</th>
        <th>GST</th>
		<th>Quantity</th>
		<th>Unit Price <small>Ind(All tax)</small></th>
		<th>Discount</th>
        <th>Amount</th>
        <th>Date</th>
    </tr>
  <?php
	  	$productTotalPrice=0;
	    if(!empty($PatientMedicine)){
	  		foreach($PatientMedicine as $medicine){ 
				$medicineArr = $this->CI->Medicine_model->get_medicine($medicine['medicine_id']) ?>
				<tr>
      				<td>
	    				<?= $medicine['medicine_name']; ?>
	  				</td>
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
							//$taxSumArray[$medicine['gst_rate']]+=$medicine['price'];
							}
							?>
	  				</td>
	  				<td><?php echo date("d-m-Y h:i A", strtotime($medicine['created_at']));  ?> </td>
	 			</tr> 
				<?php $productTotalPrice = $productTotalPrice + $withoutGSTotal; 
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
				if($productTotalPrice>0) {
					if(!empty($discount_status)) {
						if($discount_status=='pending' || $discount_status=='cancel'){
								echo '<span class="text-danger">Discount Approval '.ucfirst($discount_status).'</span>';
						}else{
								echo '<span class="text-success">Discount '.ucfirst($discount_status).'</span>';
						}
					}else{ ?>
						<button type="button" class="btn btn-outline-info btn-sm servicePatientDiscount" page-type="medicine" data-from="pharma" data-type="product" id="<?=$appointment['id']?>" data-toggle="modal" data-target="#clickDiscountConfirmModal">Add Discount</button>
			<?php }
				}
			?>
		</th>
		<th colspan="3" class="text-right"> Discount Amount  <?php if(!empty($discount_percentage)) echo $discount_percentage."%"; ?> (₹)</th>
		<td>
		<?php if(!empty($discount_percentage)){  echo $totalPayable= $productTotalPrice * ($discount_percentage / 100); }else{ echo $discount_fixed; } ?>
		</td>
	</tr>
	<tr>
		<th colspan="6" class="text-right"> Payable Amount (₹)</th>
		<td>
		<?php 
			if($discount_status=='approved') {
				if($discount_percentage!='') {
					$totalPayable= $productTotalPrice - ($productTotalPrice * ($discount_percentage / 100));
					echo $totalPayable;
				}
				if($discount_percentage=='' && $discount_fixed!='') {
					$totalPayable = $productTotalPrice - $discount_fixed;
					echo $totalPayable;
				}
			}else{
				$totalPayable = $productTotalPrice;
				echo $productTotalPrice;
			}
		?>
		</td>
	</tr>
	<?php 
		if($totalPayable>0 || $productTotalPrice>0) {
			$url =  'admin/appointment/print_patient_product_bill/'.$appointment['id'];
		}else{ 
			$url =  'admin/appointment/print_patient_free_product_bill/'.$appointment['id'];
			$medicineArr = $this->CI->Medicine_model->get_medicine($medicine['medicine_id']);
		} 
		echo form_open_multipart( $url,array("class"=>"form-horizontal formMedicine","target"=>"_blank"));
		?>
		<input type="hidden" name="patient_id" value="<?php echo $appointment['id']; ?>">
		<?php 
			if($totalPayable>0 || $productTotalPrice>0) { ?>
	 			<tr>
				<?php 
					if( count($addedPackage) > 1 ){ ?>
						<th colspan='1' class="text-right">Packages</th>
						<td colspan='2'> 
							<select class="select_search" name="selectedPackage" id="selectPatientPackage" required>
									<option value=''> ---Select a Package--- </option>
									<?php 
										if($addedPackage){
											foreach($addedPackage as $value){
												$encId = encrypt($value->pwId);
												$decrptyValue = ( isset($_GET['selectedPack']) ) ? decrypt($_GET['selectedPack']): '';
												$selected = ($decrptyValue == $value->pwId )? 'selected': '';
												echo "<option {$selected} value='{$encId}'>#{$value->pwId} {$value->type}</option>";
											}
										}		
									?>
							</select>
						</td>
			<?php   } ?>
						<th colspan=" <?= (count($addedPackage) > 1)?3:6; ?> " class="text-right" <?= $walletPackage?'readonly':''; ?> >Received Amount (₹)</th>
	  					<td>
	  					<?php if($totalPayable>0){ $totalPayableAmt=$totalPayable; }else{ $totalPayableAmt=$productTotalPrice; } ?>
	  						  <input type="hidden" name="payable_amount"  id="payable_amount"  value="<?=$totalPayableAmt;?>" class="form-control">
	  						  <input type="text" name="recieved_amount"  id="recieved_amount"  value="<?=$totalPayableAmt;?>" class="form-control"></td>
	 			</tr>
	  			<tr>
	   <!-- wallet code -->
				<?php  
					$getDiscount = getDiscount($totalPayable, $productTotalPrice );
					$afterDiscount = ($discount_status == 'approved')? $totalPayable: $productTotalPrice; 
					$orignalPrice = $productTotalPrice;
					$this->load->view('wallet/calculationForPurchase', [ 'totalPayableAmt' => $orignalPrice,
										'orignalPrice' => $orignalPrice,  'walletPackage' => $walletPackage, 'getDiscount' => $getDiscount, 'afterDiscount' => $afterDiscount   ]); 
				?>
	      
	  			<th colspan="6" class="text-right"> Due Amount (₹)</th>
	 			<td><input type="text" name="due_amount"  id="due_amount"  value="0" class="form-control" readonly></td>
			</tr>
	 		<?php $this->load->view('blocks/mmbDoctorPitch', ['PatientMedicine' => $PatientMedicine]); ?>
			<tr>
    		<?php 
				if(  !$walletPackage || ( !changePwrm($walletPackage, $orignalPrice, 	$getDiscount) && pendingAmountCheck($walletPackage, $orignalPrice,$getDiscount) )  ){
	   				$this->load->view('blocks/paymentTrRow', ['previousEntryPermission'=>$userPreviousEntryPermission,'draftInvoice' => 'admin/appointment/draft_invoice_medicine/', 'data' => $appointment, 'discount' => $PatientDiscount  ]);
	   			} else{ ?>
					<input type="hidden" name="payment[payment_mode][]" value="wallet" />
					<input type="hidden" name="payment[payment_method][]" value="wallet" />
					<input type="hidden" name="payment[transaction_id][]" value="<?= 'wallet_'.time() ?>" />
					<input type="hidden" name="payment[order_date][]" value="<?php echo date('Y-m-d'); ?>" />
					<input type="hidden" name="payment[transation_date][]" value="<?php echo date('Y-m-d'); ?>" />
					<td  colspan="8" class="text-right">	 
						<?php 
							if( pendingAmountCheck($walletPackage, $orignalPrice,$getDiscount) ){ ?>
									<input type="submit"  name="pushOrder" class="btn btn-info text-light" value="Print Inoice & Push Order" id="create_invoice_link">		
							<?php }else{
								noteForInstallment($walletPackage);
							} 
						?>
					</td>

	 	  <?php } ?>
	   
	  <?php }else{ ?>
				<td  colspan="8" class="text-right">
					<input type="submit" name="pushOrder" class="btn btn-info" id="create_invoice_link" value="Push Order" >
				</td>
	  <?php } ?>
			</tr>
  <?php echo form_close(); ?>   		
	  <?php }else{ ?>
	 	<tr>
	 		<th colspan="8" class="text-center">Medicine is not exists</th>
		</tr>
	<?php } ?>

</table>