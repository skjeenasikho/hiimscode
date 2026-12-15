<?php
$c = $patient;
$UserGroupID = $this->session->userdata('group_id');
?>
<div class="row mb-1">
	<div class="col-md-6">
		<h5 class="font-20 "><?php echo str_replace('_', ' ', 'Consultation Details'); ?></h5>
	</div>
	<div class="col-md-6 text-right">
		<a href="<?php echo site_url('team/vopd/detail/'.$c['id']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
	</div>
</div>
<div class="form-group">
	<?php echo form_open_multipart('team/vopd/update/' . $c['id'], array("class" => "form-horizontal")); ?>
	<input type="hidden" name="uhid" id="uhid" value="<?php echo $c['uhid']; ?>" class="form-control">
	<input type="hidden" name="contact_number" id="contact_number" value="<?php echo $c['contact_number']; ?>" class="form-control">
	<input type="hidden" name="package_id" id="package_id" value="<?php echo $c['package_id']; ?>" class="form-control">
	<div class="row">
		<div class="col-md-4">
			<table class="table table-striped table-bordered">
				<tr>
					<th width="40%">Consultation Id</th>
					<td><?php echo $c['video_id'];  ?></td>
				</tr>
				<tr>
					<th width="220">Branch</th>
					<td><?php
						$this->CI->load->model('Branch_model');
						$this->CI->load->model('Doctor_model');

						$dataArr   = $this->CI->Doctor_model->get_doctor($c['doctor_id']);
						$branchArr = $this->CI->Branch_model->get_branch($c['branch_id']);
						if ($dataArr['name']) {
							echo $branchArr['name'];
						}
						?>
					</td>
				</tr>
				<tr>
					<th>Doctor</th>
					<td><?php echo $dataArr['name']; ?></td>
				</tr>
				<tr>
					<th>Address</th>
					<td><?php echo $c['address']; ?></td>
				</tr>
				<tr>
					<th>Pin Code</th>
					<td><?php echo $c['pin_code']; ?></td>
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
					<th>Marital Status</th>
					<td><?php echo $c['marital_status']; ?></td>
				</tr>
				<tr>
					<th>Remark</th>
					<td><?php echo $c['remark']; ?></td>
				</tr>
				<tr>
					<th>Created Date</th>
					<td>
						<?php $createdDate = date("d-m-Y", strtotime($c['video_created_at']));  ?>
						<input type="text" name="update_created_date" class="form-control-static datepicker" value="<?php echo $createdDate; ?>">
					</td>
				</tr>

			</table>
		</div>
		<div class="col-md-4">
			<!-- <h5 class="font-20 mt-15 mb-1">&nbsp;</h5> -->
			<table class="table table-striped table-bordered">
				<tr>
					<th>Name</th>
					<td><?php echo $c['patient']; ?></td>
				</tr>
				<tr>
					<th>Email</th>
					<td><?php echo $c['email_address']; ?></td>
				</tr>
				<tr>
					<th>Gender</th>
					<td><?php echo $c['gender']; ?></td>
				</tr>
				<tr>
					<th>Blood Group</th>
					<td><?php echo $c['blood_group']; ?></td>
				</tr>
				<tr>
					<th>Country</th>
					<td><?php echo $c['country']; ?></td>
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
					<th>Modified Date</th>
					<td><?php echo date("d-m-Y h:i A", strtotime($c['video_created_at']));  ?></td>
				</tr>
			</table>
		</div>
		<!--Patient payment details start here-->
		<div class="col-md-4">
			<!-- <h5 class="font-20 mt-15 mb-1">&nbsp;</h5> -->
			<?php
			$this->CI->load->model('Video_model');
			$dataPayment = $this->CI->Video_model->get_video_pre_booking_payment($c['video_id'], $c['uhid']);
			?>
			<input type="hidden" name="payment_id" id="payment_id" value="<?php echo $dataPayment['id']; ?>" class="form-control">
			<input type="hidden" name="payment_url" id="payment_url" value="<?php echo $dataPayment['payment_url']; ?>" class="form-control">
			<input type="hidden" name="video_id" id="video_id" value="<?php echo $dataPayment['video_id']; ?>" class="form-control">
			<input type="hidden" name="price" id="price" value="<?php echo $dataPayment['Price']; ?>">
			<table class="table table-striped table-bordered">
				<tr>
					<th>Price</th>
					<td>
						<?php echo $dataPayment['Price']; ?>
					</td>
				</tr>
				<?php
				if ($UserGroupID == 11 || $UserGroupID == 12) {
					if ($dataPayment['status'] == 'unpaid') { ?>
						<tr>
							<th>Payment Status</th>
							<td>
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
					<?php }
				} else { ?>
					<tr>
						<th>Payment Status</th>
						<td><?php echo ucfirst($dataPayment['status']); ?></td>
					</tr>
				<?php } ?>
				<tr>
					<th>Payment Mode</th>
					<td><?php echo ucfirst($dataPayment['mode']); ?></td>
				</tr>
				<tr>
					<th>Payment Method</th>
					<td><?php echo $dataPayment['payment_method']; ?></td>
				</tr>
				<tr>
					<th>Transaction ID</th>
					<td><?php echo $dataPayment['transaction_id']; ?></td>
				</tr>
				<tr>
					<th>Payment Front URL</th>
					<td><?php echo $c['patient_url']; ?></td>
				</tr>
				<?php if (empty($dataPayment['receipt_url'])) { ?>
					<tr>
						<th>Upload Reciept<br><span class="small">(max file size 2mb)<br>jpg | jpeg | png | pdf</span></th>
						<td><input type="file" name="payment_reciept" id="payment_reciept" value="" class="form-control" accept="image/jpg,image/png,image/jpeg,application/pdf"></td>
					</tr>
				<?php }
				if (!empty($dataPayment['receipt_url'])) { ?>
					<tr>
						<th>Reciept</th>
						<td><a href="<?php echo base_url() . 'public/' . $dataPayment['receipt_url']; ?>" target="blank">File 1</a></td>
					</tr>
				<?php } ?>

					<tr>
						<th>Add Patient Report<br><span class="small">(max file size 1mb)<br>jpg | jpeg | png | pdf</span></th>
						<td><input type="file" name="patient_report[]" multiple id="patient_report" value="" class="form-control" accept="image/jpg,image/png,image/jpeg,application/pdf"></td>
					</tr>
				<?php
				if (!empty(json_decode($c['patient_report']))) { ?>
					<tr>
						<th>Patient Report</th>
						<td><?php foreach (json_decode($c['patient_report']) as $key => $value) { ?>
								<a href="<?php echo base_url() . 'public/' . $value; ?>" target="blank"> File<?= ++$key ?>&nbsp;&nbsp;</a>
							<?php } ?>
						</td>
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
