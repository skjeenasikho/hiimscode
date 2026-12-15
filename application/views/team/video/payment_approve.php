<a href="<?php echo site_url('team/vopd'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<!--Data display of appointment with id-->
<?php
// print('<pre>');
// print_r($patient);
// print('</pre>'); die;
if($patient['payment_status'] == 'failed' || $patient['payment_status'] == 'unpaid') {
	// $this->session->set_flashdata('error', "Error! Consultation Payment Confirmed. You can noy Edit");
	// redirect('team/vopd/detail/' . $patient['id']);
} else {
	$this->session->set_flashdata('error', "Error! Consultation Payment Confirmed. You can noy Edit");
	redirect('team/vopd/detail/' . $patient['id']);
}
$c 			     = $patient;
$UserGroupID     = $this->session->userdata('group_id');
$paymentMethoods = ['Payumoney', 'Google Pay', 'Phone Pay', 'Paytm', 'Bank Transfer', 'Paypal'];
?>
<div class="clearfix"></div>
<div class="form-group">
	<?php echo form_open_multipart('team/vopd/approve_payment/' . $c['id'], array("class" => "form-horizontal")); ?>
	<input type="hidden" name="uhid" id="uhid" value="<?php echo $c['uhid']; ?>" class="form-control">
	<input type="hidden" name="video_id" id="uhid" value="<?php echo $c['video_id']; ?>" class="form-control">
	<div class="row">
		<div class="col-md-7">
			<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_', ' ', 'Consultation Details'); ?></h5>
			<table class="table table-striped table-bordered">
				<tr>
					<th>Name</th><?php echo $patient['payment_status']; ?>
					<td><?php echo $c['patient']; ?></td>
				</tr>
				<tr>
					<th>Blood Group</th>
					<td><?php echo $c['blood_group']; ?></td>
				</tr>
				<tr>
					<th>Age</th>
					<td><?php echo $c['age']; ?></td>
				</tr>
				<tr>
					<th>Gender</th>
					<td><?php echo $c['gender']; ?></td>
				</tr>
				<tr>
					<th>Country</th>
					<td><?php echo $c['country']; ?></td>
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
					<th>Email</th>
					<td><?php echo $c['email_address']; ?></td>
				</tr>
				<tr>
					<th>Marital Status</th>
					<td><?php echo $c['marital_status']; ?></td>
				</tr>
				<tr>
					<th>Created Date</th>
					<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?></td>
				</tr>
				<tr>
					<th>Modified Date</th>
					<td><?php echo date("d-m-Y h:i A", strtotime($c['updated_at']));  ?></td>
				</tr>

			</table>
		</div>
		<!--Patient payment details start here-->
		<div class="col-md-5">
			<h5 class="font-20 mt-15 mb-1">&nbsp;</h5>
			<?php
			$this->CI->load->model('Video_model');
			$dataPayment = $this->CI->Video_model->get_video_pre_booking_payment($c['video_id'], $c['uhid']);
			?>
			<input type="hidden" name="payment_id" id="payment_id" value="<?php echo $dataPayment['id']; ?>" class="form-control">
			<table class="table table-striped table-bordered">
				<tr>
					<th>Price</th>
					<td><?php echo $dataPayment['Price']; ?></td>
				</tr>
				<tr>
					<th>Status</th>
					<td>
						<input type="hidden" name="contact_number" value="<?php echo $patient['contact_number']; ?>">
						<input type="hidden" name="patient_url" value="<?php echo $patient['patient_url']; ?>">
						<select name="payment_status" id="payment_status" class="form-control">
							<option value="paid" <?php if ($dataPayment['status'] == 'paid') {
														echo "selected";
													} ?>>Paid</option>
							<option value="unpaid" <?php if ($dataPayment['status'] == 'unpaid') {
														echo "selected";
													} ?>>Unpaid</option>
						</select>
					</td>
				</tr>
				<tr>
					<th>Payment Method</th>
					<td>
						<select name="payment_method" id="payment_method" class="form-control" required>
							<option value="">--Select--</option>
							<?php
							for ($i = 0; $i < count($paymentMethoods); $i++) {
							?>
								<option value="<?= $paymentMethoods[$i] ?>" <?php if ($dataPayment['payment_method'] == $paymentMethoods[$i]) {
																				echo "selected";
																			} ?>><?= $paymentMethoods[$i] ?></option>
							<?php
							}
							?>
						</select>
					</td>
				</tr>
				<tr>
					<th>Transaction ID</th>
					<td>
						<?php
						if ($dataPayment['status'] == 'paid') {
								$transactionId = $dataPayment['transaction_id'];
						} else {
								$transactionId = "";
						} ?>
						<input type="text" name="transaction_id" id="transaction_id" value="<?php echo $transactionId; ?>" class="form-control" autocomplete="off">
					</td>
				</tr>
				<tr>
					<th>Remark</th>
					<td>
						<input type="text" name="remark" id="remark" value="<?php echo $dataPayment['remark']; ?>" class="form-control" autocomplete="off">
					</td>
				</tr>
				<tr>
					<th>Payment Front URL</th>
					<td>
						<input type="text" name="payment_url" id="payment_url" value="<?php echo $dataPayment['payment_url']; ?>" class="form-control" autocomplete="off">
					</td>
				</tr>
				<?php
				if (!empty($dataPayment['receipt_url'])) { ?>
					<tr>
						<th>Reciept</th>
						<td><a href="<?php echo base_url() . 'public/' . $dataPayment['receipt_url']; ?>" target="blank"><img src="<?php echo base_url() . 'public/' . $dataPayment['receipt_url']; ?>" width="150" height="120"></a></td>
					</tr>
				<?php } else { ?>
					<tr>
						<th>Upload Reciept<br><span class="small">(max file size 1mb)<br>jpg | jpeg | png | pdf</span></th>
						<td><input type="file" name="payment_reciept" id="payment_reciept" value="" class="form-control" accept="image/jpg,image/png,image/jpeg,application/pdf"></td>
					</tr>
				<?php } ?>
			</table>
			<input type="submit" name="preEditSubmit" value="Update" class="btn btn-sm btn-success float_left">
		</div>
		<?php echo form_close(); ?>
		<!--Patient payment details end here-->
	</div>
</div>
<?php include('response_data_modal.php'); ?>
<!--JQuery-->
<script>
	$(".datepicker").datepicker({
		dateFormat: "yy-mm-dd",
		changeYear: true,
		changeMonth: true,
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
</script>
