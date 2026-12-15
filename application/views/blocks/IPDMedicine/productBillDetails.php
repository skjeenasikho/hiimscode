<table class="table table-striped table-bordered">
    <tr>
        <th>Medicine</th>
        <th>HSN</th>
        <th>GST</th>		
        <th>Quantity</th>	
        <th>Rate</th>	
        <th>Discount</th>	
        <th>Amount</th>
        <!-- <th>Date</th>		 -->
    </tr>
<?php
	$totalPayable = $productTotalPrice=0;
    $isServices = false;
    $taxSumArray = [];
    $medicine_priduct_ids = [];
	if(!empty($productMedicines)){ 
	  	foreach($productMedicines as $medicine){ 
            $medicine_priduct_ids[] = $medicine['product_id']; ?>
			<tr>
                <td> <?php echo $medicine['medicine_name'] ? $medicine['medicine_name'] : $medicine['outside_medicine_name']; ?> </td>
                <td> <?php echo $medicine['hsn_code']; ?> </td>
                <td> <?php echo $medicine['gst_rate']; ?> </td>
                <td> <?php echo $medicine['qty']; ?> </td>
                <td> <?php echo $medicine['price_with_gst']; ?> </td>
                <td> <?php echo $medicine['medicine_type']=='free' ? "100%" : "0%"; ?>  </td>
	  			<td> 
				<?php 
                    if($medicine['medicine_type']=='free'){
                        echo $withoutGSTotal=0;
                    }else{
                        echo $withoutGSTotal=$medicine['total_with_gst'];
                        if(isset($taxSumArray[$medicine['gst_rate']])){
                            $taxSumArray[$medicine['gst_rate']]+=$withoutGSTotal;
                        }
                    }	  
				?> 
				</td>
	  			<!-- <td><?php echo date("d-m-Y h:i A", strtotime($medicine['created_at']));  ?> </td>	 -->
	 		</tr>
	 	    <tr>
                <?php 
                    $productP = $productTotalPrice = $productTotalPrice + $withoutGSTotal;	   
                }
                ?>
                <th colspan="6" class="text-right"> Total Amount (₹)</th>
                <td><span id="productTotal"><?php echo $productTotalPrice; ?></span></td>
            </tr>
            <?php 
                $totalTax=0;  
                foreach($taxSumArray as $gst=>$taxSum){ 
                    $totalGST= $taxSum * ($gst / 100);
                    $totalTax+=$totalGST; ?> 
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
                    $disParams=array('patient_id'=>$patient['id'],'discount_type'=>'product','patient_type'=>'ipd');
                    $PatientDiscount = $this->CI->Patient_model->get_patient_discount($disParams); 
                    $discount_percentage=$PatientDiscount['discount_percentage']??'';
                    $discount_fixed=$PatientDiscount['discount_fixed']??'';
                    $discount_status=$PatientDiscount['status']??'';
                
                    if($productTotalPrice>0) {
                        if(!empty($discount_status)) { 
                            if($discount_status=='pending' || $discount_status=='cancel'){ 
                                echo '<span class="text-danger">Discount Approval '.ucfirst($discount_status).'</span>';
                                if($discount_status == 'pending') {
									echo '<a href="javascript:;" data-url="Discount_approval/discount_approvers" data-id="' . $PatientDiscount['id'] . '" class="action-icon customPopup ml-1" title="View approver"> <i class="zmdi zmdi-eye"></i></a>';
								}
                            }else{
                                echo '<span class="text-success">Discount '.ucfirst($discount_status).'</span>';
                            } 
                        }else{ ?>  
                        <a href='javascript:;' class="btn btn-outline-info customPopup" data-url="admin/Discount_approval/discount_popup" data-id="<?=  htmlspecialchars(json_encode(['patient_discount_id' => $patient['id'], 'patient_discount_type' => 'product', 'total_amount' => $totalPayableAmt??0 ,  'discount_from' => 'pharma', 'patient_type' => (segment(2) == 'appointment'?'opd': 'ipd'  )])) ?>" >Add Discount</a>
                            <!-- <button type="button" class="btn btn-outline-info btn-sm servicePatientDiscount"  data-from="pharma" data-type="product" id="<?= $patient['id']?>" data-toggle="modal" data-target="#clickDiscountConfirmModal">Add Discount</button> -->
                    <?php }
                    } 
                ?>
                </th>
                <th colspan="3" class="text-right"> Discount Amount  <?php if(!empty($discount_percentage)) echo $discount_percentage."%"; ?> (₹)</th>
                <td class='discountApply'>
                    <?php if(!empty($discount_percentage)){ echo $totalPayable= $productTotalPrice * ($discount_percentage / 100); }else{ echo $discount_fixed; } ?> 
                </td>
            </tr>
            <tr>
                <th colspan="6" class="text-right"> Payable Amount (₹)</th>
                <td><?php 
                    if($discount_status=='approved') {
                        if($discount_percentage) {  
                            $totalPayableAmt = $totalPayable= $productTotalPrice - ($productTotalPrice * ($discount_percentage / 100));
                            echo $totalPayable;
                            //echo $totalPayable = $productTotalPrice - $totalDiscount ;
                        }else{
                            $totalPayableAmt = $totalPayable = $productTotalPrice - $discount_fixed;
                            echo $totalPayable;
                        }
                    }else{
                        $totalPayableAmt = $productTotalPrice;
                        echo $productTotalPrice;
                    }
                ?> 
                </td>
            </tr> 
			<?php 
                if(  $totalPayable>0 || $productTotalPrice>0) {
                    echo form_open_multipart('admin/patient/print_patient_product_bill/'.$patient['id'] ,array("class"=>"form-horizontal","target"=>"_blank","id" => "medicineForm"
                ));


                    include APPPATH."views/wallet/calculationForPurchase.php"; 
        
                }  
			  	if($totalPayable>0 || $productTotalPrice>0) {}else{ 
					echo form_open_multipart('admin/patient/print_patient_free_product_bill/'.$patient['id'] ,array("class"=>"form-horizontal","target"=>"_blank")); ?>
	  	  <?php } ?>
	            <input type="hidden" name="patient_id" value="<?php echo $patient['id']; ?>">
	            <?php $this->load->view('blocks/mmbDoctorPitch', ['PatientMedicine' => $PatientMedicine]); ?>
	        <tr>
	        <?php 
                if($totalPayable>0 || $productTotalPrice>0) { 
	                if( !$walletPackage || ($outStanding > 0 && !$pendingAmount ) ){
                        if( (!isset($GET_Arogya['__arogya_apply']) || !$GET_Arogya['__arogya_apply']) || $outStanding > 0  ){
                            $this->load->view('blocks/paymentTrRow', ['draftInvoice' => "admin/{$typeSegment}/draft_invoice_medicine/", 'data' => $patient, 'discount' => $PatientDiscount,'layout'=>'product_medicine', 'medicine_priduct_ids' => $medicine_priduct_ids]);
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
        	        }else{ ?>
                        <input type="hidden" name="patient_wallet_id" value="<?= $walletPackage->pwid??''  ?>" >
                        <input type="hidden" name="package_id" value="<?= $walletPackage->pwp_id??''  ?>" >
                        <input type="hidden" name="payment[payment_mode][]" value="wallet" />
                        <input type="hidden" name="payment[payment_method][]" value="wallet" />
                        <input type="hidden" name="payment[transaction_id][]" value="<?= 'wallet_'.time() ?>" />
                        <!-- <input type="hidden" name="payment[order_date][]" value="<?php echo date('Y-m-d'); ?>" />
                        <input type="hidden" name="payment[transation_date][]" value="<?php echo date('Y-m-d'); ?>" /> -->
    		            <td  colspan="8" class="text-right">	 
    			        <?php
    			            $provide = pendingWalletCheck($walletPackage, $finalAmount, $outStanding);
                            if(!$provide){ ?>
                                <!-- <div class="d-flex">
                                    <div>
                                        <label>Transaction Date <span class='text-danger'>*</span></label>
                                        <div class="d-flex orderCalanderIcon position-relative">
                                            <input type="text" name="payment[transaction_date][]" value="" class="form-control datepickersMedicine dateRange required" id="transation_date_<?php echo $layout; ?>" readonly>
                                            <i class="fa fa-calendar" style="position: absolute; right: 8px; font-size: 16px; top: 6px;"></i>
                                        </div>
                                    </div>
                                    <div class="ml-2">
                                        <label>Order Date <span class='text-danger'>*</span></label>
                                        <div class="d-flex orderCalanderIcon position-relative">
                                            <input type="text" name="payment[order_date][]" value="" class="form-control datepickersMedicine dateRange required" id="order_date_<?php echo $layout; ?>" readonly >
                                            <i class="fa fa-calendar" style="position: absolute; right: 8px; font-size: 16px; top: 6px;"></i>
                                        </div>
                                    </div>
                                </div> -->
                                <input type='button' name='confirmOrder' data-layout="product_medicine" class="btn btn-info text-light printWithConfirm" value='Confirm Order' /> 
    					        <input style="display: none" type="submit" name="pushOrder" class="btn btn-info text-light" value="Print Inoice & Push Order" id="create_invoice_link" onclick="return confirm('Are you sure?')">		
    			            <?php }else{
    				            noteForInstallment($provide);
    			            } ?>
    		            </td>
	          <?php }
	        }else{ ?>
                <td  colspan="8" class="text-right">	
                    <input type='button' name='confirmOrder' data-layout="product_medicine" class="btn btn-info text-light printWithConfirm" value='Confirm Order' />  
	                <input style="display: none" type="submit" name="pushOrder" class="btn btn-info" id="create_invoice_link" value="Push Order"  onclick="return confirm('Are you sure?')">
	 <?php } 
            echo form_close(); ?>
	        </td>
	    </tr>
  <?php }else{ ?>
	        <tr>
	            <th colspan="7" class="text-center">Medicine Bill is not exists</th>
	        </tr>
  <?php } ?>
</table>

<script>
    async function checkMedicine() {

		var branchID = $("#medBranchId").val();
		var productIds = <?= json_encode($medicine_priduct_ids) ?>;
		var appointment = <?= $appointment['id'] ?>;

		// console.log("Checking medicine stock:", branchID, productIds);

		// Get realtime stock
		const response = await getProductQuantityMultiple(
			productIds,
			branchID
		);

		// console.log("Final Multiple Quantity Response:", response);

		if (!response || !response.data) {
			return false;
		}

		// Check cart quantity against realtime quantity
		const result = await $.ajax({
			url: "<?= base_url('admin/Ajaxdata/checkMedicineStock') ?>",
			type: "POST",
			dataType: "json",
			data: {
				appointment_id: appointment,
				stock_data: JSON.stringify(response.data)
			}
		});

		// console.log("Stock Check:", result);

		if (result.status && result.items.length > 0) {

			var unavailableItems = result.items;

			let html = `
				<div style="text-align:left; font-size:13px;
					color:#555; max-height:300px; overflow-y:auto;
				">
			`;

			$.each(unavailableItems, function(index, item) {

				let isOutOfStock = parseInt(item.available_qty) <= 0;

				html += `
					<div style="padding:10px 12px; margin-bottom:8px;
						border:1px solid #e5e5e5; border-radius:6px; background:#fafafa;
					">
						<div style="font-size:13px; font-weight:600;
							color:#333; margin-bottom:5px;
						">
							${item.product_name}
						</div>

						<div style="display:flex; gap:18px;
							font-size:12px; color:#666;
						">
							<span>
								Required:
								<strong style="color:#333;">${item.added_qty}</strong>
							</span>

							<span>
								Available:
								<strong style="color:${isOutOfStock ? '#dc3545' : '#d97706'};">
									${item.available_qty}
								</strong>
							</span>
						</div>

						<div style="margin-top:5px; font-size:12px;
							color:#dc3545;
						">
							${item.message}
						</div>
					</div>
				`;

			});

			html += `
				</div>

				<div style="margin-top:8px; padding:7px 10px; background:#fff8e1;
					border-radius:5px; font-size:14px; color:#795548; text-align:left;
				">
					Please update the medicine quantity before continuing.
				</div>
			`;

			await Swal.fire({
				title: 'Medicine Stock Changed',
				html: html,
				confirmButtonText: 'OK',
				allowOutsideClick: false
			});

			return false;
		}

		// Stock is OK
		return true;
	}
</script>