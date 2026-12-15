<div class="col-md-12 mt-5 mb-5">
	<?php 
		$medicine_priduct_ids = [];
		$typeSegment = segment(2);
		$this->CI->load->model('Medicine_model');
		$PatientMedicine = $this->CI->Medicine_model->getPatientSelectedMedicine($appointment['id']);
		$productMedicines = $nonProductMedicine = [];
		if($PatientMedicine){
			$nonProductMedicine = array_values(array_filter($PatientMedicine, function($value) {
				return $value['isNonWallet'];
			}));
			$productMedicines = array_values(array_filter($PatientMedicine, function($value) {
				return !$value['isNonWallet'];
			}));
		}
		
		$this->CI->load->model('Patient_invoices_model');


		if($typeSegment == 'patient'){
			$productBill = $this->CI->Patient_invoices_model->get_patient_product_invoices($patient['id']); 
			$productOrder = $this->CI->Patient_model->get_patient_product_orders($patient['id']);	
		}else{
			$productBill = $this->CI->Patient_invoices_model->get_opd_patient_product_invoices($appointment['id']);
			$productOrder = $this->CI->Appointment_model->get_opd_patient_product_orders($appointment['id']);
		}
		$isServices = false;
		   
		if($nonProductMedicine){
		   include APPPATH . 'views/blocks/AddNonProduct.php';
		}
	?>
	
	<div class="row">
		<?php include APPPATH."views/wallet/packageListingOnMedicine.php";  ?>
		<div class="col-md-<?= ($walletPackage && count($walletPackage) > 0)?'8':'12' ?> p-0" style="background: #fff;" >
			<div class="m-1">
				<h5 class="d-inline">Product Bill Details</h5>
				<!-- <div class="w-100"></div>  --><br/>
				<div class="form-check form-check-inline mb-2 ml-2">
					<input class="form-check-input" type="checkbox" id="toggleMedicineInfo" onchange="toggleColumn(['expiry', 'batch'])">
					<label class="form-check-label" for="toggleMedicineInfo">Show Expiry Date & Batch No</label>
				</div>
				<?php if( segment(2) == 'patient' && !empty($productMedicines) ){ ?>
						<a href="<?php echo site_url("admin/{$typeSegment}/medicine/".$appointment['id']); ?>" class="btn btn-info float_right  mr-2 mb-1" target="_blank"><i class="fa fa-edit"></i>Medicine</a>
				<?php } ?>			
			</div>
			<div style="padding:10px">
				<table class="table table-striped table-bordered">
					<thead>
						<th>Medicine</th>
						<th class="d-none" id="expiryHead">Expiry Date</th>
  						<th class="d-none" id="batchHead">Batch No</th>
						<th>HSN</th>
						<th>GST</th>
						<th>Quantity</th>
						<th>Unit Price <small>Ind(All tax)</small></th>
						<th>Discount</th>
						<th>Amount</th>
					</thead>
				<?php
				$productTotalPrice=0;
				if(!empty($productMedicines)){
					$combinedMedicines = [];
					$combinedMedicines = [];

					foreach ($productMedicines as $medicine) {
						$medicineId = $medicine['medicine_id'];

						// Cast qty and total to numeric
						$qty = (int)$medicine['qty'];
						$totalWithGst = (float)$medicine['total_with_gst'];

						if (isset($combinedMedicines[$medicineId])) {
							$combinedMedicines[$medicineId]['qty'] += $qty;
							$combinedMedicines[$medicineId]['total_with_gst'] += $totalWithGst;
						} else {
							$medicine['qty'] = $qty;
							$medicine['total_with_gst'] = $totalWithGst;
							$combinedMedicines[$medicineId] = $medicine;
						}
					}

					foreach($combinedMedicines as $medicine){ 
						$medicine_priduct_ids[] = $medicine['product_id']; ?>
						<tr>
							<td> <?php echo $medicine['medicine_name']; ?></td>
							<td class="d-none expiryCol"><input style='width: 100px;' type="text" autocomplete="off" class="outsideInput form-control-static datepicker textbox-d" name="expiry_date[<?php echo $medicine['medicine_id']?>][]" data-id="expiry_<?= $medicine['medicine_id'] ?>_<?= uniqid() ?>" readonly /></td>
  							<td class="d-none batchCol"><input style='width: 150px;' type="text" class="outsideInput" name="batch_no[<?php echo $medicine['medicine_id']?>][]" data-id="batch_<?= $medicine['medicine_id'] ?>_<?= uniqid() ?>" /></td>
							<td> <?php echo $medicine['hsn_code']; ?> </td>
							<td> <?php echo $medicine['gst_rate']; ?> </td>
							<td> <?php echo $medicine['qty']; ?> </td>
							<td> <?php echo $medicine['price_with_gst']; ?> </td>
							<td> <?php echo $medicine['medicine_type']=='free' ? "100%" : "0%"; ?>  </td>
							<td> <?php
									if($medicine['medicine_type']=='free'){
										echo $withoutGSTotal=0;
									}else{
										echo $withoutGSTotal = $medicine['total_with_gst'];
									}
									$productP = $orignalAmount = $productTotalPrice = $productTotalPrice + $withoutGSTotal;
								?>
							</td>
						</tr>
					<?php
					} ?>
					<tr>
						<th colspan="6" class="text-right  add-colspan"> Total Amount (₹) </th>
						<td><span id="productTotal"><?php echo $productTotalPrice; ?></span></td>
					</tr>
					<tr>
						<th colspan="3" class="text-right  add-colspan">
							<?php
								$patientTypeDiscount  = ($typeSegment == 'appointment')?'opd':'ipd';
								$disParams=array('patient_id'=>$appointment['id'],'discount_type'=>'product','patient_type'=>$patientTypeDiscount);
								$this->CI->load->model('Patient_model');
								$PatientDiscount = $this->CI->Patient_model->get_patient_discount($disParams);
								$discount_percentage=$PatientDiscount['discount_percentage']??'';
								$discount_fixed=$PatientDiscount['discount_fixed']??'';
								$discount_status=$PatientDiscount['status']??'';
								$discount_remark=$PatientDiscount['discount_remark']??'';

								
								if (!empty($discount_percentage)) {
									// If a percentage is provided, calculate discount as a percentage of the total price
									$_discount = $productTotalPrice * ($discount_percentage / 100);
								} else {
									// Otherwise, use the fixed discount amount
									$_discount = $discount_fixed;
								}
								
								// Initialize the total payable amount as the full product price
								$totalPayableAmt = $productTotalPrice;
								
								// Step 2: Adjust the total payable amount if the discount has been approved
								if ($discount_status === 'approved') {
									if (!empty($discount_percentage)) {
										// If approved and discount is percentage-based, subtract the percentage discount
										$totalPayableAmt = $productTotalPrice - ($productTotalPrice * ($discount_percentage / 100));
									} elseif (!empty($discount_fixed)) {
										// If approved and a fixed discount is provided, subtract the fixed discount
										$totalPayableAmt = $productTotalPrice - $discount_fixed;
									}
								}
								
								// Step 3: Calculate a value difference (if needed for determining the discount type)
								// Here, $valuediscount represents the difference between the payable amount and the discount value.
								if($discount_remark === 'Discount via JS Wallet'){
									$discount_type = 'JSW';
								}elseif($_discount > 0){
									$valuediscount = $totalPayableAmt - $_discount;
									$discount_type = ($valuediscount > 0) ? 'Cash' : 'Trade';
								}else{
									$discount_type =  '';
								}
								if($productTotalPrice>0) {
									if(!empty($discount_status)) {
										if($discount_status=='pending' || $discount_status=='cancel'){
											echo '<span class="text-danger">'.ucfirst($discount_type). ' Discount Approval '.ucfirst($discount_status).'</span>';
											if($discount_status == 'pending') {
												echo '<a href="javascript:;" data-url="Discount_approval/discount_approvers" data-id="' . $PatientDiscount['id'] . '" class="action-icon customPopup ml-1" title="View approver"> <i class="zmdi zmdi-eye"></i></a>';
											}
										}else{
											echo '<span class="text-success">'.ucfirst($discount_type). ' Discount '.ucfirst($discount_status).'</span>';
										}
									}else{ 
										if( !$walletPackage || (isset($isAdvacneWalletExist) && count($isAdvacneWalletExist) > 0) ){ ?>
											<a href='javascript:;' class="btn btn-outline-info customPopup" data-url="admin/Discount_approval/discount_popup" data-id="<?=  htmlspecialchars(json_encode(['patient_discount_id' => $appointment['id'], 'patient_discount_type' => 'product', 'total_amount' => $totalPayableAmt??0 ,  'discount_from' => 'pharma', 'patient_type' => (segment(2) == 'appointment'?'opd': 'ipd'  )])) ?>" >Add Discount</a>
										<?php
											/* <button type="button" class="btn btn-outline-info btn-sm servicePatientDiscount" page-type="medicine" data-from="pharma" data-type="product" id="<?=$appointment['id']?>" data-toggle="modal" data-target="#clickDiscountConfirmModal">Add Discount</button> */
										} ?>
							<?php }
								}
							?>
						</th>
						<th colspan="3" class="text-right"><?php echo ucfirst($discount_type) ?> Discount Amount  <?php if(!empty($discount_percentage)) echo $discount_percentage."%"; ?> (₹)</th>
						<td> 
							<span class='discount<?= $discount_status=='approved'?'Apply': ''; ?>'><?php 
								if(!empty($discount_percentage)){  
									echo $_discount =  $totalPayable = $productTotalPrice * ($discount_percentage / 100); 
								}else{echo $_discount = $discount_fixed; } 
							?> 
							</span>
						</td>
					</tr>
					<tr>
						<th colspan="6" class="text-right   add-colspan"> Payable Amount (₹)</th>
						<td id="totalPayable">
							<?php 
								if($discount_status=='approved') {
									
									if($discount_percentage) {
										$totalPayableAmt = $totalPayable= $productTotalPrice - ($productTotalPrice * ($discount_percentage / 100));
										echo $totalPayable;
									}
									if(!$discount_percentage && $discount_fixed!='') {
										$totalPayableAmt = $totalPayable = $productTotalPrice - $discount_fixed;
										echo $totalPayable;
									}
								}else{
									$totalPayableAmt = $totalPayable = $productTotalPrice;
									echo $productTotalPrice;
								}
							?>
						</td>
					</tr>
					
						<?php 
							if($totalPayable>0 || $productTotalPrice>0) { 
								
								echo form_open_multipart("admin/{$typeSegment}/print_patient_product_bill/".$appointment['id'] ,array("class"=>"form-horizontal formMedicine","target"=>"_blank","id"=>"medicineForm")); 
							}else{ 
								echo form_open_multipart("admin/{$typeSegment}/print_patient_free_product_bill/".$appointment['id'] ,array("class"=>"form-horizontal formMedicine","target"=>"_blank"));
							} 
						?>
						<input type="hidden" name="patient_id" value="<?php echo $appointment['id']; ?>">
					<?php 
						if($totalPayable>0 || $productTotalPrice>0) { 
							//if($totalPayable>0){ $totalPayableAmt=$totalPayable; }else{ $totalPayableAmt = $productTotalPrice; } ?>
						<tr>
							<input type="hidden" name="payable_amount"  id="payable_amount"  value="<?=$totalPayableAmt;?>" class="form-control">

							<?php include APPPATH."views/wallet/calculationForPurchase.php"; ?>
						</tr>
						<tr>
							<?php if(  !$walletPackage || ($outStanding > 0 && !$pendingAmount ) ){
									if( (!isset($GET_Arogya['__arogya_apply']) || !$GET_Arogya['__arogya_apply']) || $outStanding > 0  ){
										$this->load->view('blocks/paymentTrRow', ['draftInvoice' => "admin/{$typeSegment}/draft_invoice_medicine/", 'data' => $appointment, 'discount' => $PatientDiscount,'layout'=>'product_medicine', 'medicine_priduct_ids' => $medicine_priduct_ids]);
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
								<input type="hidden" name="payment[payment_mode][]" value="wallet" />
								<input type="hidden" name="payment[payment_method][]" value="wallet" />
								<input type="hidden" name="payment[transaction_id][]" value="<?= 'wallet_'.time() ?>" />
								<input type="hidden" name="payment[order_date][]" value="<?php echo date('Y-m-d'); ?>" />
								<input type="hidden" name="payment[transation_date][]" value="<?php echo date('Y-m-d'); ?>" />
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
											</div>  -->
											 <input type='button' name='confirmOrder' data-layout="product_medicine" class="btn btn-info text-light printWithConfirm" value='Confirm Order' /> 
											<?php
											echo '<input style="display: none" type="submit"  name="pushOrder" class="btn btn-info text-light" value="Print Inoice & Push Order" id="create_invoice_link" data-layout="product_medicine">';
										}else{
											noteForInstallment($provide);
										} 
									?>
								</td>
			
						<?php }
						}else{ ?>
							<td  colspan="8" class="text-right">
								<input type='button' name='confirmOrder' data-layout="product_medicine" class="btn btn-info text-light printWithConfirm" value='Confirm Order' /> 
								<input style="display: none" type="submit" name="pushOrder" class="btn btn-info" id="create_invoice_link" value="Push Order" data-layout='product_medicine' >
							</td>
					<?php } 
						echo form_close(); ?>
					</tr>
				<?php }else{ ?>
					<tr>
						<th colspan="8" class="text-center">Medicine is not exists</th>
					</tr>
				<?php } ?>
				</table>
			</div>
		</div>
	</div>
	<?php
		if(!empty($productBill)){ ?>
	 		<h5>Product Invoice Details</h5>
      		<table class="table table-striped table-bordered">
				<tr>
					<th>UHID</th>
					<th>Order ID</th>
					<th>Invoice Id</th>
					<th>Amount</th>
					<th>Discount</th>
					<th>JS Points</th>
					<th>Payment Details</th>
					<th>Final Amount</th>
					<th>Date</th>
					<th>Actions</th>
				</tr>
				<?php
		 			foreach($productBill as $key=>$c){
						
						$razarpay_receipt = getOrderRazarpayReceipt($c['order_id']);

						if(!isset($c['finalPrice'])){
							$c['finalPrice'] = $c['order_price'];
						}

						if(!isset($c['orderDiscount'])){
							$c['orderDiscount'] = $c['discount'];
						}

						if($c['arogya_points'] > 0){
							$c['orderDiscount'] = 0;
						}
						

						?>
						<tr>
							<td><?php echo $c['uhid']; ?></td>
							<td><?php echo $c['order_id']; ?></td>
							<td><?php echo $c['company_initials']; ?>-<?php echo $c['year']; ?>-<?php echo $c['month']; ?>-<?php echo $c['serial_no']; ?></td>
							<td><?php echo $c['amount_with_tax']; ?></td>
							<td><?php echo (isset($c['orderDiscount']) && $c['orderDiscount'] > 0 )? round($c['orderDiscount'], 2): 0; ?></td>
							<td><?php echo $c['arogya_points'] > 0 ? $c['arogya_points']: 0; ?></td>
							<td>
								<?= payment_details_html(
									$c['payment'],
									$c['payment_method'],
									$c['transactionid'],
									$c['amount_with_tax']
								); ?>
							</td>
							<td><?php echo (isset($c['finalPrice']) && $c['finalPrice'] > 0 )? round($c['finalPrice'], 2): 0; ?></td>
							<td><?php echo $c['created']; ?></td>
							<td>
		 						<?php 
									if($c['order_status']=='cancelled'){ 
										echo '<span class="text-danger">'.ucfirst('cancelled').'</span>'; 
									}else{ ?>
		 								<!--a href="<?php echo site_url('admin/invoice/view_detail/'.$c['id']); ?>" target="_blank" class="action-icon" title="Print"> <i class="zmdi zmdi-eye"></i></a-->
		 								<a href="<?php echo site_url('admin/orders/invoice/'.$c['order_id']); ?>" target="_blank" class="action-icon"> <i class="zmdi zmdi-print"></i></a>
		 								<?php 
											$invoiceDate=date('Y-m-d', strtotime($c['created'].' + '.$configArr['invoice_locked_days'].' days'));
											if($invoiceDate>=date('Y-m-d')){ ?>
												<!--a href="<?php echo site_url('admin/orders/edit_order/'.$c['order_id']); ?>" target="_blank" class="action-icon"> <i class="zmdi zmdi-edit"></i></a-->
		   								<?php
		     								}else{ echo " Edit Locked"; }
		  							} 
									if($this->session->userdata('group_id')==5 && $typeSegment == 'appointment' ){ ?>
		 								<a href="<?php echo site_url("admin/{$typeSegment}/medicine_precription_pad/".$appointment['id']); ?>" id="patient_payment_print_btn" target="_blank" class="action-icon"><i class="fa fa-print"></i></a>
		 	 				  <?php } ?>

								<?php if($razarpay_receipt){  ?>
                                
								<a href="<?php echo $razarpay_receipt;?>" target="_blank" class="action-icon"> <i class="zmdi zmdi-collection-image"></i></a>
								<?php }?>
		 					</td>
		 				<tr>
		 	  <?php } ?>
    		</table>
  <?php } ?>
</div>
<script>
	 $( ".datepicker" ).datepicker({
		dateFormat: "yy-mm-dd",
		changeYear: true,
		changeMonth: true,
		minDate: 0,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
	});
// function toggleColumn(type) {
//   const show = document.getElementById('toggle' + type.charAt(0).toUpperCase() + type.slice(1)).checked;
//   document.getElementById(type + 'Head').classList.toggle('d-none', !show);

//   const cells = document.querySelectorAll('.' + type + 'Col');
//   cells.forEach(cell => {
//     cell.classList.toggle('d-none', !show);
//   });
//    const colspanThs = document.querySelectorAll('.add-colspan');
//   colspanThs.forEach(th => {
//     let currentColspan = parseInt(th.getAttribute('colspan')) || 0;
//     th.setAttribute('colspan', show ? currentColspan + 1 : currentColspan - 1);
//   });
// }
function toggleColumn(types) {
  // Allow passing a single string or an array of types
  if (!Array.isArray(types)) {
    types = [types];
  }

  const show = document.getElementById('toggleMedicineInfo').checked;

  types.forEach(type => {
    // Toggle the header visibility
    const head = document.getElementById(type + 'Head');
    if (head) {
      head.classList.toggle('d-none', !show);
    }

    // Toggle each column cell
    const cells = document.querySelectorAll('.' + type + 'Col');
    cells.forEach(cell => {
      cell.classList.toggle('d-none', !show);
    });

    // Adjust colspan for each .add-colspan th
    const colspanThs = document.querySelectorAll('.add-colspan');
    colspanThs.forEach(th => {
      let currentColspan = parseInt(th.getAttribute('colspan')) || 0;
      th.setAttribute('colspan', show ? currentColspan + 1 : currentColspan - 1);
    });
  });
}


</script>

<script>

  // 1️⃣ Grab references once
  const form           = document.getElementById('medicineForm');
  const toggleCheckbox = document.getElementById('toggleMedicineInfo');

  // 2️⃣ Helper: clone or update one visible <input> into a hidden field
  function syncHiddenField(visible) {
    // Only run if the “toggleMedicineInfo” checkbox is checked:
    if (!toggleCheckbox.checked) return;

    const sourceId = visible.getAttribute('data-id');
    if (!sourceId) return;

    // Find any existing hidden <input class="clonedInput" data-source-id="…">
    const existing = form.querySelector(
      `input.clonedInput[data-source-id="${sourceId}"]`
    );

    if (existing) {
      existing.value = visible.value;
    } else {
      // Create a brand‐new hidden input with the same name (e.g. “expiry_date[171837][]”)
      const hidden = document.createElement('input');
      hidden.type = 'hidden';
      hidden.name = visible.name;
      hidden.value = visible.value;
      hidden.classList.add('clonedInput');
      hidden.setAttribute('data-source-id', sourceId);
      form.appendChild(hidden);
    }
  }

  // 3️⃣ Attach “change” listener to any non‐datepicker .outsideInput
  document.querySelectorAll('.outsideInput:not(.datepicker)').forEach(input => {
    input.addEventListener('input', function () {
      syncHiddenField(this);
    });
    input.addEventListener('change', function () {
      syncHiddenField(this);
    });
  });

  // 4️⃣ For datepicker fields, hook into onSelect so picking a date also syncs
  document.querySelectorAll('.outsideInput.datepicker').forEach(input => {
    // If you are already initializing datepicker elsewhere, just set onSelect now:
    if ($(input).data('datepicker')) {
      // jQuery UI already initialized: attach onSelect
      $(input).datepicker('option', 'onSelect', function(dateText) {
        // When a date is chosen, update the visible value then clone
        input.value = dateText;
        syncHiddenField(input);
      });
    } else {
      // If you need to initialize datepicker yourself here, do it this way:
      $(input).datepicker({
        dateFormat: 'dd-mm-yy', // (or whatever format you use)
        onSelect: function(dateText) {
          // dateText is the new value
          input.value = dateText;
          syncHiddenField(input);
        }
      });
    }

    // In case something else calls change() on the datepicker input:
    input.addEventListener('change', function() {
      syncHiddenField(this);
    });
  });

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