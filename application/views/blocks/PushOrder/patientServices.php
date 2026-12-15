<table class="table table-striped table-bordered">
			<tr>
				<th>Services</th>
				<th>Product Code</th>
				<th>HSN Code</th>
				<th>Qty</th>
				<th>Total Amount</th>
				<!-- <th>Created Date</th> -->
			</tr>
			<?php
		//print_r($PatientExtraTherapy);
				$pcareTotalPrice=0;
			if(!empty($PatientServiceList)){
					$therapyTotalPrice=0;
					foreach($PatientServiceList as $PatientService){ ?>
					<tr>
						<td><?php echo $PatientService['service_name'].' (Rs.'.$PatientService['service_price'].')'; ?></td>
						<td><?php echo $PatientService['prodcode']; ?></td>
						<td><?php echo $PatientService['hsn_code']; ?></td>
						<td> <?php echo $PatientService['service_price']." X ".$PatientService['total']; ?> </td>
						<td> <?php echo $therapyTotal=$PatientService['total']*$PatientService['service_price']; ?> </td>
						<!-- <td><?php echo date("d-m-Y h:i A", strtotime($PatientService['created_at']));  ?> </td> -->
						</tr>
					<?php $productP = $orignalAmount = $therapyTotalPrice = $therapyTotalPrice + $therapyTotal;
					} ?>
				<tr>
					<th colspan="4" class="text-right"> Total Amount (₹)</th>
					<td><span id="serviceTotal"><?php echo $pcareTotalPrice + $therapyTotalPrice; ?></span></td>
				</tr>
	<?php echo form_open_multipart('admin/appointment/print_opd_patient_care_bill/'.$appointment['id'] ,array("class"=>"form-horizontal","target"=>"_blank","id"=>"medicineForm")); ?>
				<tr>
				<th colspan="3" class="text-right">
					<?php
						$dissParams=array('patient_id'=>$appointment['id'],'discount_type'=>'service','patient_type'=>'opd');
						$PatientSerDiscount = $this->CI->Patient_model->get_patient_discount($dissParams);
						$discount_ser_percentage=$PatientSerDiscount['discount_percentage'];
						$discount_ser_fixed=$PatientSerDiscount['discount_fixed'];
						$discount_ser_status=$PatientSerDiscount['status'];
						if(!empty($discount_ser_status)) {
							if($discount_ser_status=='pending' || $discount_ser_status=='cancel'){
								echo '<span class="text-danger">Discount Approval '.ucfirst($discount_ser_status).'</span>';
								if($discount_ser_status == 'pending') {
									echo '<a href="javascript:;" data-url="Discount_approval/discount_approvers" data-id="' . $PatientSerDiscount['id'] . '" class="action-icon customPopup ml-1" title="View approver"> <i class="zmdi zmdi-eye"></i></a>';
								}
							}else{
								echo '<span class="text-success">Discount '.ucfirst($discount_ser_status).'</span>';
							}
						}else{ ?>
							<a href='javascript:;' class="btn btn-outline-info customPopup" data-url="admin/Discount_approval/discount_popup" data-id="<?=  htmlspecialchars(json_encode(['patient_discount_id' => $appointment['id'], 'patient_discount_type' => 'service', 'total_amount' => (($pcareTotalPrice ?? 0) + ($therapyTotalPrice ?? 0)),  'discount_from' => 'pharma', 'patient_type' => (segment(2) == 'appointment'?'opd': 'ipd'  )])) ?>" >Add Discount</a>
							<!-- <button type="button" class="btn btn-outline-info btn-sm servicePatientDiscount" id="<?= $appointment['id']?>" data-from="account" data-type="service" data-toggle="modal" data-target="#clickDiscountConfirmModal">Add Discount</button> -->
				<?php } ?>
					</th>
					<th class="text-right">
						<?php $productP = $orignalAmount = $totalPrice=$pcareTotalPrice + $therapyTotalPrice;
						echo "Discount";  if(!empty($discount_ser_percentage)) echo $discount_ser_percentage."%"; ?> (₹)
					</th>
					<td>
						<span class='discountApply'>
							<?php if(!empty($discount_ser_percentage)){ echo $_discount = $totalPrice * ($discount_ser_percentage / 100); }else{ echo $_discount = $discount_ser_fixed; } ?>  
						</span>
					</td>
				</tr>
				<tr>
				<th colspan="4" class="text-right"> Recieved Amount (₹)</th>
				<td>
			<?php  

				if($discount_ser_status=='approved') {
					if($discount_ser_percentage) {
						$_discount = $totalDiscount= $totalPrice * ($discount_ser_percentage / 100);
					}else{
						$_discount = $totalDiscount =  $discount_ser_fixed;
					}
				}else{
					$totalDiscount=0;
				}
					if($totalDiscount > 0){ $totalPayableAmt= $totalPrice - $totalDiscount; }else{ $totalPayableAmt=$totalPrice; } ?>
					<input type="hidden" name="payable_amount"  id="payable_amount_service"  value="<?=$totalPayableAmt;?>" class="form-control">
					<input type="text" name="recieved_amount"  id="recieved_amount_service" readonly value="<?=$totalPayableAmt;?>" class="form-control"></td>
			</tr>
			<?php include APPPATH."views/wallet/calculationForPurchase.php"; ?>
			<tr>
				<th colspan="4" class="text-right"> Payable Amount (₹)</th>
				<td><?php  echo $totalPayableAmt; ?> </td>
			</tr>
			<tr>
				<?php if(  !$walletPackage || ($outStanding > 0 && !$pendingAmount) ){
							if( (!isset($GET_Arogya['__arogya_apply']) || !$GET_Arogya['__arogya_apply']) || $outStanding > 0  ){

								if(isset($voucherDetails) && !empty($voucherDetails) && !$totalPayableAmt ){ ?>
									<td colspan="8" class="text-right">
										<input type="hidden" name="payment[payment_mode][]" value="voucher" />
										<input type="hidden" name="payment[payment_method][]" value="voucher" />
										<input type="hidden" name="payment[transaction_id][]" value="<?= 'voucher_'.time() ?>" />	
										<input type="hidden" name="payment[order_date][]" value="<?php echo date('Y-m-d'); ?>" />
										<input type="hidden" name="payment[transation_date][]" value="<?php echo date('Y-m-d'); ?>" />
										<input type="submit"  name="pushOrder" class="btn btn-info text-light" value="Print Inoice & Push Order" id="create_invoice_link">
									</td>
								<?php
								}else{
									$this->load->view('blocks/paymentTrRow', ['draftInvoice' => "admin/{$typeSegment}/draft_invoice_medicine/", 'data' => $appointment, 'discount' => $PatientDiscount,'layout'=>'patientServices']);
								}

							}else{ ?>
								<td colspan="8" class="text-right">
									<input type="hidden" name="payment[payment_mode][]" value="arogya_points" />
									<input type="hidden" name="payment[payment_method][]" value="arogya_points" />
									<input type="hidden" name="payment[transaction_id][]" value="<?= 'arogya_'.time() ?>" />	
									<input type="hidden" name="payment[order_date][]" value="<?php echo date('Y-m-d'); ?>" />
									<input type="hidden" name="payment[transation_date][]" value="<?php echo date('Y-m-d'); ?>" />
									<input type="submit"  name="pushOrder" class="btn btn-info text-light" value="Print Inoice & Push Order" id="create_invoice_link">
								</td>
							<?php }
						} else{ ?>
							<td  colspan="8" class="text-right">	 
								<input type="hidden" name="payment[payment_mode][]" value="wallet" />
								<input type="hidden" name="payment[payment_method][]" value="wallet" />
								<input type="hidden" name="payment[transaction_id][]" value="<?= 'wallet_'.time() ?>" />
								<input type="hidden" name="payment[order_date][]" value="<?php echo date('Y-m-d'); ?>" />
								<input type="hidden" name="payment[transation_date][]" value="<?php echo date('Y-m-d'); ?>" />
							<?php 
								$provide = pendingWalletCheck($walletPackage, $finalAmount, $outStanding);
								if( !$provide ){  ?>
									<input type='button' name='confirmOrder' data-layout="patientServices" class="btn btn-info text-light printWithConfirm" value='Confirm Order' /> 
									<input style="display: none" type="submit" name="pushOrder" class="btn btn-info text-light" data-layout="patientServices" value="Print Inoice & Push Order" id="create_invoice_link" onclick="return confirm('Are you sure?')">		
							<?php }else{
								noteForInstallment($provide);
							} ?>
							</td>
				<?php } ?>
			</tr>
<?php echo form_close();
	}else{ ?>
	<tr>
			<th colspan="7" class="text-center">Service is not exists</th>
	</tr>
	<?php } ?>
</table>