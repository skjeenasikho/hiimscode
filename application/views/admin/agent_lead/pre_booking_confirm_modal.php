<!-- Modal DELETE CONFIRM START -->
<?php
// print('<pre>');
// print_r($c);
// print('</pre>');
// echo "id is: ".$c['id']."<br>";
// echo "price is: ".$c['Price']."<br>";
// echo "advance date: ".$c['appointment_date']."<br>";
// echo "advance time: ".$c['appointment_time']."<br>";
?>
<style media="screen">
.ui-timepicker-container.ui-timepicker-standard {
	z-index: 9999 !important;
}

.form-control-static:disabled, .form-control-static[readonly] {
	background-color: #e9ecef;
    opacity: 1;
}

input#appointment_date, input#transation_date  {
    border: 1px solid #dbdbdb;
    height: 34px;
    border-radius: 4px;
    padding: 10px;
		width: 94%;
	}
	.modal-confirm .close {
    position: absolute;
    top: 13px;
    right: 14px;
}
</style>
<div id="clickPreBookingConfirmModal" class="modal fade">
	<div class="modal-dialog modal-confirm">
		<div class="modal-content">
			<button type="button" class="close" data-dismiss="modal" aria-label="Close">
           <span aria-hidden="true">&times;</span>
         </button>
			<?php echo form_open_multipart('admin/vopd/pre_booking_confirm/' . $c['id'], array("class" => "form-horizontal", "id" => "form_discount")); ?>
			<input type="hidden" name="booking_id" id="booking_id" class="form-control" value="<?php echo $c['id'];  ?>">
			<input type="hidden" name="patient_uhid" id="patient_uhid" class="form-control" value="<?php echo $c['uhid'];  ?>">
			<div class="modal-header flex-column">
				<h4 class="modal-title w-100">Are you sure?</h4>
				<p class="mt-20 text-center w-100">Please Check and Confirm Booking Details</p>
				<?php
				if($c['payment_status'] == 'paid') {
					$readonly = 'readonly';
					$disablesEnabled = 'disabled';
					$required = 'required';
				} else {
					$readonly = '';
					$disablesEnabled = '';
					$required = '';
				}
				if($c['lead_type'] == "himms") {
					// ipd, Daycare, cure@72
					// echo "<h1>ipd, Daycare, cure@72</h1>";
					?>
					<div class="form-group w-100">
						<div class="row">

            <div class="col-md-12">
							<div class="custom-control  text-center mt-3">
								Appointment Date<br>
								<input name="appointment_date" id="appointment_date" type="text" value="<?php echo $c['appointment_date']; ?>" class="form-control-static datepicker">
							</div>
						</div>

						  <div class="col-md-12">
								<div class="custom-control  text-center mt-3">
									Appointment Time<br>
									<input name="appointment_time" id="appointment_time" type="text" value="<?php echo $c['appointment_time']; ?>" class="form-control time_slot">
								</div>
							</div>

							<div class="col-md-12">
								<div class="custom-control  text-center mt-3">
									Advance Price at the time of Booking<br>
									<input type="text" name="appointment_price" value="<?php echo $c['Price']; ?>" class="form-control" id="appointment_price" <?php echo $disablesEnabled; ?>>

								</div>
						 </div>

						 <div class="col-md-6">
							 <div class="custom-control  text-center mt-3 ">Payment Mode<span class="text-danger">*</span><br>
								 <select name="payment_mode" id="order_payment_mode" class="form-control" <?php echo $disablesEnabled; ?> <?php echo $required; ?>>
									 <option value="">--Select--</option>
									 <option value="online" <?php if ($c['mode'] == 'online') echo 'selected'; ?>>Online</option>
									 <option value="offline" <?php if ($c['mode'] == 'offline') echo 'selected'; ?>>Offline(Cash)</option>
								 </select>
							 </div>
						 </div>

						 <div class="col-md-6">
							 <div class="custom-control  text-center mt-3 pl-0 ofline-payment-mode">Payment Method<span class="text-danger">*</span><br>
								 <select name="payment_method" id="payment_method" class="form-control" <?php echo $disablesEnabled; ?> <?php echo $required; ?>>
									 <option value="">--Select--</option>
									 <option value="Paytm" <?php if ($c['payment_method'] == 'Paytm') echo 'selected'; ?>>Paytm</option>
									 <option value="Payumoney" <?php if ($c['payment_method'] == 'Payumoney') echo 'selected'; ?>>Payumoney</option>
									 <option value="Google Pay" <?php if ($c['payment_method'] == 'Google') echo 'selected'; ?>>Google Pay</option>
									 <option value="Phone Pay" <?php if ($c['payment_method'] == 'Phone Pay') echo 'selected'; ?>>Phone Pay</option>
									 <option value="Netbanking" <?php if ($c['payment_method'] == 'Netbanking') echo 'selected'; ?>>Netbanking </option>
									 <option value="Bank Transfer" <?php if ($c['payment_method'] == 'Bank Transfer') echo 'selected'; ?>>Bank Transfer</option>
									 <option value="Debit cards" <?php if ($c['payment_method'] == 'Debit cards') echo 'selected'; ?>>Debit cards</option>
									 <option value="Credit Cards" <?php if ($c['payment_method'] == 'Credit Cards') echo 'selected'; ?>>Credit Cards</option>
									 <option value="Other" <?php if ($c['payment_method'] == 'Other') echo 'selected'; ?>>Other/Cash</option>
								 </select>
							 </div>
						 </div>

						 <div class="col-md-12">
							 <div class="custom-control  text-center mt-3 ofline-payment-mode">Transation ID</label><br>
 								<input type="text" name="transaction_id" id="transaction_id" value="<?php echo isset($c['transaction_id']) ?  $c['transaction_id'] : '' ?>" class="form-control" <?php echo $disablesEnabled; ?>>
 							</div>
						 </div>

						 <div class="col-md-12">
							 <div class="custom-control  text-center mt-3 ofline-payment-mode">Transation Date<span class="text-danger">*</span><br>
								 <input type="text" name="transation_date" value="<?php echo date('Y-m-d'); ?>" class="form-control-static datepicker" id="transation_date" required <?php echo $disablesEnabled; ?>>
							 </div>
						 </div>

						 <div class="col-md-12">
							 <div class="custom-control text-center mt-3 ">Payment Status<span class="text-danger">*</span><br>
								 <select name="payment_status" id="payment_status" class="form-control" <?php echo $disablesEnabled; ?> <?php echo $required; ?>>
									 <option value="">--Select--</option>
									 <option value="paid" <?php if ($c['payment_status'] == 'paid') echo 'selected'; ?>>Paid</option>
									 <option value="unpaid" <?php if ($c['payment_status'] == 'unpaid') echo 'selected'; ?>>Unpaid</option>
								 </select>
							 </div>
						</div>

						<div class="col-md-12">
							<div class="custom-control text-center mt-3 ">Payment Remark<br>
						 		<input type="text" name="payment_remark" value="" class="form-control" id="payment_remark" <?php echo $disablesEnabled; ?>>
				      </div>
						</div>
           	</div>
					</div>

					<?php
				} else if($c['lead_type'] == "clinic") {
					// echo "<h1>OPD</h1>";
					$disableSelect = "pointer-events: none;";
					$readOnly = "readonly";
					?>
					<div class="form-group w-100">
						<div class="row">
							<div class="col-md-12">
								<div class="custom-control text-center mt-3">Lead Type<span class="text-danger">*</span><br>
									<select name="lead_type" class="form-control disposition_1" id="leadType" style="<?php echo $disableSelect; ?>" <?php echo $readOnly; ?> <?php echo $required; ?>>
										<option value="">-- Select --</option>
										<option value="himms" <?php if($c['lead_type'] == "himms") { echo "selected"; } ?>>Hiims Booking</option>
										<option value="clinic" <?php if($c['lead_type'] == "clinic") { echo "selected"; } ?>>Reffer to OPD</option>
									</select>
								</div>
							</div>

							<!-- <div class="custom-control w-80 text-center mt-3 mx-5">Reffer to OPD Type<span class="text-danger">*</span><br>
								<select name="reffer_to_opd_type" class="form-control" <?php //echo $required; ?>>
								<option value="">-- Select OPD Type --</option>
								<option value="Hiims OPD" <?php //if($c['reffer_to_opd_type'] == "Hiims OPD") { echo "selected"; } ?>>Hiims OPD</option>
								<option value="Government OPD" <?php //if($c['reffer_to_opd_type'] == "Government OPD") { echo "selected"; } ?>>Government OPD</option>
								<option value="Clinic OPD" <?php //if($c['reffer_to_opd_type'] == "Clinic OPD") { echo "selected"; } ?>>Clinic OPD</option>
								<option value="clinic_address_given" <?php //if($c['reffer_to_opd_type'] == "clinic_address_given") { echo "selected"; } ?>>Clinic Address Given</option>
							</select>
							</div>
							<div class="custom-control w-80 text-center mt-3 mx-5">
								Appointment Date<br>
								<input name="appointment_date" id="appointment_date" type="text" value="<?php //echo $c['appointment_date']; ?>" class="form-control-static datepicker" <?php echo $disablesEnabled; ?> <?php echo $required; ?>>
							</div>
							<div class="custom-control w-80 text-center mt-3 mx-5">
								Appointment Time<br>
								<input name="appointment_time" id="appointment_time" type="text" value="<?php //echo $c['appointment_time']; ?>" class="form-control time_slot" <?php echo $disablesEnabled; ?> <?php echo $required; ?>>
							</div>
							<div class="custom-control w-80 text-center mt-3 mx-5">Payment Statu<span class="text-danger">*</span><br>
								<select name="payment_status" id="payment_status" class="form-control" <?php //echo $disablesEnabled; ?> <?php //echo $required; ?>>
									<option value="">--Select--</option>
									<option value="paid" <?php //if ($c['payment_status'] == 'paid') echo 'selected'; ?>>Paid</option>
									<option value="unpaid" <?php //if ($c['payment_status'] == 'unpaid') echo 'selected'; ?>>Unpaid</option>
								</select>
							</div>
							<div class="custom-control w-80 text-center mt-3 mx-5">Payment Mode<span class="text-danger">*</span><br>
								<select name="payment_mode" id="order_payment_mode" class="form-control" <?php //echo $disablesEnabled; ?> <?php //echo $required; ?>>
									<option value="">--Select--</option>
									<option value="online" <?php //if ($c['mode'] == 'online') echo 'selected'; ?>>Online</option>
									<option value="offline" <?php //if ($c['mode'] == 'offline') echo 'selected'; ?>>Offline(Cash)</option>
								</select>
							</div>
							<div class="custom-control w-80 text-center mt-3 mx-5">Payment Method<span class="text-danger">*</span><br>
								<select name="payment_method" id="payment_method" class="form-control" <?php //echo $disablesEnabled; ?> <?php //echo $required; ?>>
									<option value="">--Select--</option>
									<option value="Paytm" <?php //if ($c['payment_method'] == 'Paytm') echo 'selected'; ?>>Paytm</option>
									<option value="Payumoney" <?php //if ($c['payment_method'] == 'Payumoney') echo 'selected'; ?>>Payumoney</option>
									<option value="Google Pay" <?php //if ($c['payment_method'] == 'Google') echo 'selected'; ?>>Google Pay</option>
									<option value="Phone Pay" <?php //if ($c['payment_method'] == 'Phone Pay') echo 'selected'; ?>>Phone Pay</option>
									<option value="Netbanking" <?php //if ($c['payment_method'] == 'Netbanking') echo 'selected'; ?>>Netbanking </option>
									<option value="Bank Transfer" <?php //if ($c['payment_method'] == 'Bank Transfer') echo 'selected'; ?>>Bank Transfer</option>
									<option value="Debit cards" <?php //if ($c['payment_method'] == 'Debit cards') echo 'selected'; ?>>Debit cards</option>
									<option value="Credit Cards" <?php //if ($c['payment_method'] == 'Credit Cards') echo 'selected'; ?>>Credit Cards</option>
									<option value="Other" <?php //if ($c['payment_method'] == 'Other') echo 'selected'; ?>>Other/Cash</option>
								</select>
							</div>
							<div class="custom-control w-80 text-center mt-3 mx-5">
								Advance Price at the time of Booking<br>
								<input type="text" name="appointment_price" value="<?php //echo $c['Price']; ?>" class="form-control" id="appointment_price" <?php //echo $disablesEnabled; ?>>

							</div>
							<div class="custom-control w-80 text-center mt-3 mx-5">Transation ID</label><br>
								<input type="text" name="transaction_id" id="transaction_id" value="<?php //echo isset($c['transaction_id']) ?  $c['transaction_id'] : '' ?>" class="form-control" <?php echo $disablesEnabled; ?>>
							</div>
							<div class="custom-control w-80 text-center mt-3 mx-5">Transation Date<span class="text-danger">*</span><br>
								<input type="text" name="transation_date" value="<?php //echo date('Y-m-d'); ?>" class="form-control-static datepicker" id="transation_date" required <?php echo $disablesEnabled; ?>>
							</div> -->
							<div class="col-md-12">
								<div class="custom-control text-center mt-3">Payment Remark<br>
							 		<input type="text" name="payment_remark" value="" class="form-control" id="payment_remark" <?php echo $disablesEnabled; ?>>
					      </div>
							</div>

						</div>
					</div>
					<?php
				} else {
					// echo "<h1>None</h1>";
				}
				?>
				<?php //if (isset($c['lead_type']) && !in_array($c['lead_type'], ['Government OPD', 'Clinic OPD', 'Hiims OPD'])) { ?>
					<!-- <div class="form-group w-100"> -->
						<?php //if ($c['payment_status'] == 'unpaid') { ?>
							<!-- <div class="row">
								<div class="custom-control w-80 text-center mt-3 mx-5">Payment Statu<span class="text-danger">*</span><br>
									<select name="payment_status" id="payment_status" class="form-control" required>
										<option value="">-Select-</option>
										<option value="paid" <?php //if ($c['payment_status'] == 'paid') echo 'selected'; ?>>Paid</option>
										<option value="unpaid" <?php //if ($c['payment_status'] == 'unpaid') echo 'selected'; ?>>Unpaid</option>
									</select>
								</div>
								<div class="custom-control w-80 text-center mt-3 mx-5">Payment Mode<span class="text-danger">*</span><br>
									<select name="payment_mode" id="order_payment_mode" class="form-control" required>
										<option value="">-Select-</option>
										<option value="online" <?php //if ($c['mode'] == 'online') echo 'selected'; ?>>Online</option>
										<option value="offline" <?php //if ($c['mode'] == 'offline') echo 'selected'; ?>>Offline(Cash)</option>
									</select>
								</div>
								<div class="custom-control w-80 text-center mt-3 mx-5">Payment Method<span class="text-danger">*</span><br>
									<select name="payment_method" id="payment_method" class="form-control" required>
										<option value="">-Select-</option>
										<option value="Paytm" <?php //if ($c['payment_method'] == 'Paytm') echo 'selected'; ?>>Paytm</option>
										<option value="Payumoney" <?php //if ($c['payment_method'] == 'Payumoney') echo 'selected'; ?>>Payumoney</option>
										<option value="Google Pay" <?php //if ($c['payment_method'] == 'Google') echo 'selected'; ?>>Google Pay</option>
										<option value="Phone Pay" <?php //if ($c['payment_method'] == 'Phone Pay') echo 'selected'; ?>>Phone Pay</option>
										<option value="Netbanking" <?php //if ($c['payment_method'] == 'Netbanking') echo 'selected'; ?>>Netbanking </option>
										<option value="Bank Transfer" <?php //if ($c['payment_method'] == 'Bank Transfer') echo 'selected'; ?>>Bank Transfer</option>
										<option value="Debit cards" <?php //if ($c['payment_method'] == 'Debit cards') echo 'selected'; ?>>Debit cards</option>
										<option value="Credit Cards" <?php //if ($c['payment_method'] == 'Credit Cards') echo 'selected'; ?>>Credit Cards</option>
										<option value="Other" <?php //if ($c['payment_method'] == 'Other') echo 'selected'; ?>>Other/Cash</option>
									</select>
								</div>
								<div class="custom-control w-80 text-center mt-3 mx-5">
									Price at the time of Booking<br>
									<?php
										// if($c['payment_status'] == 'paid') {
										// 	$disablesEnabled = 'disabled';
										// } else {
										// 	$disablesEnabled = '';
										// }
									?>
									<input type="text" name="appointment_price" value="<?php //echo $c['Price']; ?>" class="form-control" id="appointment_price" <?php //echo $disablesEnabled; ?>>

								</div>
								<div class="custom-control w-80 text-center mt-3 mx-5">Transation ID</label><br>
									<input type="text" name="transaction_id" id="transaction_id" value="<?php //echo isset($c['transaction_id']) ?  $c['transaction_id'] : '' ?>" class="form-control" <?php //echo $disablesEnabled; ?>>
								</div>
								<div class="custom-control w-80 text-center mt-3 mx-5">Transation Date<span class="text-danger">*</span><br>
									<input type="text" name="transation_date" value="<?php //echo date('Y-m-d'); ?>" class="form-control-static datepicker" id="transation_date" required <?php //echo $disablesEnabled; ?>>
								</div>

							</div> -->
						<?php //} ?>

					<!-- </div> -->
				<?php		//} else {
					//echo "I AM Working";
				//}	?>
			</div>
			<div class="modal-footer justify-content-center">
				<input type="hidden" name="confirm_status" value="pending">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
				<button type="submit" id="discountSubmit" class="btn btn-danger">Confirm</button>
			</div>
			<?php echo form_close(); ?>
		</div>

	</div>
</div>
<!-- Modal END -->
<!--JQuery-->
<script>
	$(".datepicker").datepicker({
		dateFormat: "yy-mm-dd",
		changeYear: true,
		changeMonth: true,
		minDate: 0,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
		onSelect: function(startDate, inst) {
			var endDate = $(".to_datepicker").val();
			if (new Date(startDate) > new Date(endDate)) {
				alert("Start Date must be less then end date");
				$(".datepicker").val('');
			}
		}
	});
	$(".to_datepicker").datepicker({
		dateFormat: "yy-mm-dd",
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
		onSelect: function(endDate, inst) {
			var startDate = $(".datepicker").val();
			if (new Date(endDate) < new Date(startDate)) {
				alert("End Date must be greater then start date");
				$(".to_datepicker").val('');
			}
		}
	});

	var selectedPaymentMode = $('#order_payment_mode option:selected').val();
	if(selectedPaymentMode == "online") {
			$('.ofline-payment-mode').show();
	} else {
			$('.ofline-payment-mode').hide();
	}

	$('#order_payment_mode').change(function() {
		$this = $(this);
		getSelectedVal = $this.val();
		if(getSelectedVal == "offline") {
				$('.ofline-payment-mode').hide();
		} else {
				$('.ofline-payment-mode').show();
		}
		//online
	});

	$('#payment_status').change(function() {
		$this = $(this);
		getPaymentStatus = $this.val();
		// alert(getPaymentStatus);
		if(getPaymentStatus == 'paid') {
			$('#appointment_date').attr('readonly',true);
			$('#appointment_time').attr('readonly',true);
			$('.ui-timepicker-container').css('display','none');
			$('#order_payment_mode').attr('readonly',true).css('pointer-events', 'none');
			$('#payment_method').attr('readonly',true).css('pointer-events', 'none');
			$('#appointment_price').attr('readonly',true);
			$('#transaction_id').attr('readonly',true);
			$('#transation_date').attr('readonly',true);
			$('.ui-datepicker-trigger').hide();
			// $('#payment_remark').attr('readonly',true);
		} else {
			$('#appointment_date').attr('readonly',false);
			$('#appointment_time').attr('readonly',false);
			$('.ui-timepicker-container').css('display','block');
			$('#order_payment_mode').attr('readonly',false).css('pointer-events', 'all');
			$('#payment_method').attr('readonly',false).css('pointer-events', 'all');
			$('#appointment_price').attr('readonly',false);
			$('#transaction_id').attr('readonly',false);
			$('#transation_date').attr('readonly',false);
			$('.ui-datepicker-trigger').show();
			// $('#payment_remark').attr('readonly',false);
		}
	});
</script>
