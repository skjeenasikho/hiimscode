<a href="<?php echo site_url('admin/vopd/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<?php if( !in_array($userGroup, [VIEWGROUP])){ ?>
<div class="padding_10 float_right">
	<?php if ($prebooking['status'] != 'confirmed') { ?>
		<a href="#" class="btn btn-info" data-toggle="modal" data-target="#clickPreBookingConfirmModal">Confirm Pre Booking</a>
	<?php } else {
		echo "<span class='btn-success px-2'>Booking Confirmed</span>";
	} ?>
</div>
<?php } ?>

<!--Data display of appointment with id-->
<?php
// print('<pre>');
// print_r($prebooking);
// print('</pre>');
$c = $prebooking;
?>
<div class="clearfix"></div>
<div class="form-group">
	<div class="row">
		<div class="col-md-4">
			<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_', ' ', 'Pre Booking Patient Detail'); ?></h5>
			<table class="table table-striped table-bordered">
				<tr>
					<th>Pre Booking ID</th>
					<td><?php echo $c['id'];  ?></td>
				</tr>
				<tr>
					<th width="220">Branch</th>
					<td><?php echo $c['branch_name']; ?></td>
				</tr>
				<tr>
					<th width="220">Booking Type</th>
					<td><?php echo ucfirst($c['booking_type']); ?></td>
				</tr>
				<tr>
					<th>Doctor</td>
					<th><?php echo $c['doctor_name']; ?></td>
				</tr>
				<tr>
					<th>Area</th>
					<td><?php if (!empty($c['area_id'])) {
							echo $c['area'] . '(' . $c['area_id'] . ')';
						} ?></td>
				</tr>
				<tr>
					<th>Tehsil</th>
					<td><?php echo $c['tehsil']; ?></td>
				</tr>
				<tr>
					<th>City</th>
					<td><?php echo $c['city']; ?></td>
				</tr>
				<tr>
					<th>State</th>
					<td><?php echo $c['state']; ?></td>
				</tr>
				<tr>
					<th>Pin Code</th>
					<td><?php echo $c['pin_code']; ?></td>
				</tr>
				<tr>
					<th>Address</th>
					<td><?php echo $c['address']; ?></td>
				</tr>
			</table>
		</div>
		<div class="col-md-4">
			<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_', ' ', 'Patient Details'); ?></h5>
			<table class="table table-striped table-bordered">
				<tr>
					<th>Patient</th>
					<td><?php echo $c['patient']; ?></td>
				</tr>
				<tr>
					<th>Father/Husband's Name</th>
					<td><?php echo $c['parent_name']; ?></td>
				</tr>
				<tr>
					<th>Gender</th>
					<td><?php echo $c['gender']; ?></td>
				</tr>
				<tr>
					<th>Age</th>
					<td><?php echo $c['age']; ?></td>
				</tr>
				<tr>
					<th>Contact Number</th>
					<td><?php echo $c['contact_number']; ?></td>
				</tr>
				<tr>
					<th>Whatsapp Number</th>
					<td><?php echo $c['whatsapp_no']; ?></td>
				</tr>
				<tr>
					<th>Alternate Number</th>
					<td><?php echo $c['alternate_number']; ?></td>
				</tr>
				<tr>
					<th>Marital Status</th>
					<td><?php echo $c['marital_status']; ?></td>
				</tr>
				<tr>
					<th>Patient Type</th>
					<td><?php echo $c['patient_type'] ? $c['patient_type'] : 'N\A'; //lead_type ?></td>
				</tr>
				<tr>
					<th>Patient Sub Type</th>
					<td><?php echo $c['patient_sub_type'] ? $c['patient_sub_type'] : 'N\A'; ?></td>
				</tr>
				<tr>
					<th>Benificiary ID</th>
					<td><?php echo $c['benificiary_id'] ? $c['benificiary_id'] : 'N\A'; ?></td>
				</tr>
				<tr>
					<th>Insurance Company</th>
					<td><?php echo $c['insurance_company'] ? $c['insurance_company'] : 'N\A'; ?></td>
				</tr>
				<tr>
					<th>Ayush Covered</th>
					<td><?php echo $c['ayush_covered'] ? $c['ayush_covered'] : 'N\A'; ?></td>
				</tr>
				<tr>
					<th>Created Date</th>
					<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?></td>
				</tr>
			</table>
		</div>
		<!--Patient Pre Booking payment details start here-->
		<div class="col-md-4">
			<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_', ' ', 'Payment Detail'); ?></h5>
			<table class="table table-striped table-bordered">
				<tr>
					<th>Booking Price</th>
					<td><?php echo $c['Price'] ? $c['Price'] : 'N\A'; ?></td>
				</tr>
				<tr>
					<th>Status</th>
					<td><?php echo $c['payment_status'] ? $c['payment_status'] : 'N\A'; ?></td>
				</tr>
				<tr>
					<th>Mode</th>
					<td><?php echo $c['mode'] ? $c['mode'] : 'N\A'; ?></td>
				</tr>
				<tr>
					<th>Payment Method</th>
					<td><?php echo $c['payment_method'] ? $c['payment_method'] : 'N\A'; ?></td>
				</tr>
				<tr>
					<th>Payment Url</th>
					<td><?php echo $c['payment_url'] ? "<a href='".$c['payment_url']."' target='blank'>".$c['payment_url']."</a>" : 'N\A'; ?></td>
				</tr>
				<tr>
					<th>Transaction ID</th>
					<?php
						if($c['lead_type'] == "himms") {
							 // $getTransactionId = $c['transaction_id'];
							 $getTransactionId = 'N\A';
						} else if($c['lead_type'] == "clinic") {
							$getTransactionId = 'N\A';
						} else {
							$getTransactionId = 'N\A';
						}
					?>
					<td><?php echo $getTransactionId; ?></td>
				</tr>
				<tr>
					<th>Transaction Date</th>
					<td><?php echo $c['transaction_date'] ? $c['transaction_date'] : 'N\A'; ?></td>
				</tr>


			</table>
		</div>
		<!--Patient Pre Booking payment details end here-->
	</div>
</div>
<?php include('pre_booking_confirm_modal.php'); ?>
<script>
$('.time_slot').timepicker({
	timeFormat: 'h:mm p',
	interval: 15,
	dropdown: true,
	scrollbar: true,
	onSelect: function(startDate, inst) {
		var endDate = $(".time_slot").val();
		if (new Date(startDate) > new Date(endDate)) {
			alert("Start Date must be less then end date");
			$(".datepicker").val('');
		}
	}
});
</script>
