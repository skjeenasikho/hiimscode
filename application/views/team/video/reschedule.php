<!--Data display of appointment with id-->
<?php
$c 			 = $patient;
$UserGroupID = $this->session->userdata('group_id');
$baseUrl     = $this->config->item('base_url');
// print('<pre>');
// print_r($patient);
// print('</pre>'); die;
?>
<div class="row mb-1">
	<div class="col-md-6">
		<h5 class="font-20 "><?php echo str_replace('_', ' ', 'Consultation Details'); ?></h5>
	</div>
	<div class="col-md-6">
		<a href="<?php echo site_url('team/vopd/video_detail/' . $patient['id']); ?>" class="btn btn-success float-right"><i class="arrow_left"></i> Back</a>
	</div>
</div>
<div class="clearfix"></div>
<style>
	.col-md-4 {
		margin-right: -12px;
		margin-left: -5px;
	}
</style>
<div class="form-group">
	<?php echo form_open_multipart('team/vopd/reschedule_appointment/' . $c['id'], array("class" => "form-horizontal")); ?>
	<input type="hidden" name="uhid" id="uhid" value="<?php echo $c['uhid']; ?>">
	<input type="hidden" name="doctor_id" id="doctor_id" value="<?php echo $c['doctor_id']; ?>">
	<input type="hidden" name="patient" value="<?php echo $c['video_id']; ?>">

	<div class="row">
		<div class="col-md-4">
      <table class="table table-striped table-bordered">
				<tr>
					<th width="40%">Consultation Id</th>
					<td><?php echo $c['video_id'];  ?></td>
				</tr>
				<tr>
					<th>Name</th>
					<td><?php echo $c['patient']; ?></td>
				</tr>
				<tr>
					<th>Gender</th>
					<td><?php echo $c['gender']; ?></td>
				</tr>
				<tr>
					<th>Status </th>
					<td>
						<?php if ($c['video_status'] == 'assigned') {
							echo 'Assigned';
						} else if ($c['video_status'] == 'inprogress') {
							echo "In-progress";
						} else if ($c['video_status'] == 'closed') {
							echo "closed";
						} else {
							echo "Open";
						}  ?>
					</td>
				</tr>
				<tr>
					<th>Blood Group</th>
					<td><?php echo $c['blood_group']; ?></td>
				</tr>
				<tr>
					<th>Email</th>
					<td><?php echo $c['email_address']; ?></td>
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
					<th>Country</th>
					<td><?php echo $c['country']; ?></td>
				</tr>
				<tr>
					<th>Payment Status</th>
					<td><?php echo $c['payment_status']; ?></td>
				</tr>
				<tr>
					<th>Total Amount</th>
					<td><?php echo $c['Price']; ?></td>
				</tr>

			</table>
		</div>
		<div class="col-md-4">
      <table class="table table-striped table-bordered">
				<tr>
					<th>Father's/Husband's Name</th>
					<td><?php echo $c['parent_name']; ?></td>
				</tr>


				<tr>
					<th>Pin Code</th>
					<td><?php echo $c['pin_code']; ?></td>
				</tr>
				<tr>
					<th>Address</th>
					<td><?php echo $c['address']; ?></td>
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
					<th>Marital Status</th>
					<td><?php echo $c['marital_status']; ?></td>
				</tr>
				<?php
				if (!empty($c['receipt_url'])) { ?>
					<tr>
						<th>Reciept</th>
						<td><a href="<?php echo base_url() . 'public/' . $c['receipt_url']; ?>" target="blank">File</a></td>
					</tr>
				<?php } ?>
				<tr>
					<th>Created Date</th>
					<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?></td>
				</tr>
			</table>
		</div>
		<div class="col-md-4">
			<?php
			$branchId =  $c['branch_id'];
			$doctorId =  $c['doctor_id'];
			?>
			<input type="hidden" name="patient_id" id="patient_id" value="<?php echo $c['id']; ?>" class="form-control">
			<table class="table table-striped table-bordered">


				<!-- <tr>
					<th>Diet Chart
					<td>
						<input type="hidden" name="contact_number" value="<?php //echo $patient['contact_number']; ?>">
						<input type="hidden" name="patient_url" value="<?php //echo $patient['patient_url']; ?>">
						<input type="file" name="diet_chart[]" multiple id="diet_chart" value="" class="form-control" accept="image/jpg,image/png,image/jpeg,application/pdf">
						<span class="small">(max file size 1mb) | jpg | jpeg | png | pdf</span></th>
					</td>
				</tr> -->



				<!-- <tr>
					<th>Patient Report</th>

					<td>
						<input type="file" name="patient_report[]" multiple id="patient_report" class="form-control" accept="image/jpg,image/png,image/jpeg,application/pdf">
						<span class="small">(max file size 1mb) | jpg | jpeg | png | pdf</span>
					</td>
				</tr> -->
				<tr>
					<th>Reschedule only 3 times</th>

					<td>
						Your time : <?= $c['doctor_reschdule'] ?>
					</td>
				</tr>
				<?php if ($c['doctor_reschdule']  < 3) { ?>


					<tr>
						<th>Consultation Date </th>
						<td>
              <input type="hidden" name="contact_number" value="<?php echo $patient['contact_number']; ?>">
  						<input type="hidden" name="patient_url" value="<?php echo $patient['patient_url']; ?>">
							<input type="text" name="date_app" id="date_app" value="<?php echo $c['date_app']; ?>" class="form-control-static datepicker" autocomplete="off" required>
						</td>
					</tr>
					<tr>
						<th>Time Slot</th>
						<td>
							<input type="text" name="time_slot" value="<?php echo $c['time_slot']; ?>" class="form-control" id="time_slot" autocomplete="off" required>
						</td>
					</tr>

				<?php } else { ?>
					<tr>
						<th>Consultation Date </th>
						<td>

							<?php echo $c['date_app']; ?>
						</td>
					</tr>
					<tr>
						<th>Time Slot</th>
						<td>
							<?php echo $c['time_slot']; ?>
						</td>
					</tr>

				<?php	} ?>
				<!-- <tr>
					<th>Status</th>
					<td>
						<select name="video_status" id="video_status" class="form-control">
							<option value="">Select Below</option>
							<?php //if ($c['video_status'] == 'closed') { ?>
								<option value="reopen">Reopen</option>

							<?php 	//} else { ?>
								<option value="closed">Closed</option>

							<?php //} ?>
						</select>
					</td>
				</tr> -->
				<tr>
					<th>Remark</th>
					<td>
						<!-- <textarea name="remark" cols="35" rows="5"><?php //echo $c['doctor_remark']; ?></textarea> -->
            <textarea name="remark" cols="35" rows="5"></textarea>
					</td>
				</tr>


			</table>
			<input type="submit" name="preEditSubmit" value="Update" class="btn btn-sm btn-success float_left">
		</div>
	</div>
		<?php echo form_close(); ?>
		<!--Patient payment details end here-->
	</div>

<?php include('response_data_modal.php'); ?>
<!--JQuery-->
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.18.1/moment.min.js"></script>

<script>
	$(".datepicker").datepicker({
		dateFormat: "yy-mm-dd",
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		minDate: new Date(),
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
	});
	let today = moment().format('Y-MM-D');
	let dateTime;
	$(document).on('change', '#date_app', function(e) {
		var changecurrentDate = $(this).val();
		if (today != changecurrentDate) {

		}
	})


	var currentDate = "<?= !empty($c['date_app']) ? $c['date_app'] : '' ?>";
	if (today == currentDate) {
		dateTime = "<?= !empty($c['time_slot']) ? $c['time_slot'] : '' ?>";
	}
	var TimePicker = function() {
		if ($("#time_slot").length === 0) {
			return;
		}
		$("#time_slot").timepicker({
			timeFormat: 'h:mm p',
			minTime: '08:00',
			maxTime: '08:00 p',
			// minTime: dateTime ?? '9:00am',
			// maxTime: '5:45pm',
			dropdown: true,
			scrollbar: true,
		});

	};
	TimePicker();
</script>
