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
		<a href="<?php echo site_url('doctor/vopd/video_detail/' . $patient['id']); ?>" class="btn btn-success float-right"><i class="arrow_left"></i> Back</a>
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
	<?php echo form_open_multipart('doctor/vopd/add_appointment/' . $c['id'], array("class" => "form-horizontal")); ?>
	<input type="hidden" name="uhid" id="uhid" value="<?php echo $c['uhid']; ?>">
	<input type="hidden" name="doctor_id" id="doctor_id" value="<?php echo $c['doctor_id']; ?>">
	<input type="hidden" name="patient" value="<?php echo $c['video_id']; ?>">

	<div class="row">
		<div class="col-md-4">
			<table class="table table-striped table-bordered">
				<tr>
					<th>Name</th>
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
					<th>Transaction Id</th>
					<td><?php echo $c['transaction_id']; ?></td>
				</tr>
				<tr>
					<th>Payment Status</th>
					<td><?php if ($c['payment_status'] == 'paid') {
							echo "Success";
						} else {
							echo "Pending";
						} ?></td>
				</tr>
				<tr>
					<th>Total Amount</th>
					<td><?php echo $c['Price']; ?> INR</td>
				</tr>


			</table>
		</div>
		<div class="col-md-4">
			<table class="table table-striped table-bordered">
				<tr>
					<th>Meeting Details </br></th>
					<td>

						<?php
						if ($c['meeting_id']) {
							$meetingLink = $c['meeting_id'] ? $baseUrl . '/meeting/meet?meeting_id=' . $c['meeting_id'] : '';
						?>
							<a href="<?php echo $meetingLink; ?>" target="_blank"><?php echo $meetingLink; ?></a>

						<?php } ?>
					</td>
				</tr>

				<tr>
					<th> Host Video Link </th>
					<td>
						<?php
						if ($c['meeting_id']) {
							$meetingLink = $c['meeting_id'] ? $baseUrl . '/meeting/hostVideoMeeting?meeting_id=' . $c['meeting_id'] : '';
						?>
							<a href="<?= $meetingLink ?>" class="" target="_blank"> Host Video Link</a>
						<?php } ?>
					</td>
				</tr>
				<?php
				if (!empty(json_decode($c['diet_chart']))) { ?>
					<tr>
						<th>Diet Chart</th>
						<td>
							<?php foreach (json_decode($c['diet_chart']) as $key => $value) { ?>
								<a href="<?php echo base_url() . 'public/' . $value; ?>" target="blank"> File<?= ++$key ?>&nbsp;&nbsp;</a>
							<?php } ?>
						</td>
					</tr>
				<?php } ?>
				<?php
				if (!empty(json_decode($c['patient_report']))) { ?>
					<tr>
						<th>Patient Report</th>
						<td><?php foreach (json_decode($c['patient_report']) as $key => $value) { ?>
								<a href="<?php echo base_url() . 'public/' . $value; ?>" target="blank"> File<?= ++$key ?>&nbsp; </a>
							<?php } ?>
						</td>
					</tr>
				<?php } ?>
				<tr>
					<th>Address</th>
					<td><?php echo $c['address']; ?></td>
				</tr>
				<tr>
					<th>Marital Status</th>
					<td><?php echo $c['marital_status']; ?></td>
				</tr>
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


				<tr>
					<th>Diet Chart
					<td>
						<input type="hidden" name="contact_number" value="<?php echo $patient['contact_number']; ?>">
						<input type="hidden" name="patient_url" value="<?php echo $patient['patient_url']; ?>">
						<input type="file" name="diet_chart[]" multiple id="diet_chart" value="" class="form-control" accept="image/jpg,image/png,image/jpeg,application/pdf">
						<span class="small">(max file size 1mb) | jpg | jpeg | png | pdf</span></th>
					</td>
				</tr>



				<tr>
					<th>Patient Report</th>

					<td>
						<input type="file" name="patient_report[]" multiple id="patient_report" class="form-control" accept="image/jpg,image/png,image/jpeg,application/pdf">
						<span class="small">(max file size 1mb) | jpg | jpeg | png | pdf</span>
					</td>
				</tr>
				<tr>
					<th>Reschedule only 3 times</th>

					<td>
						Your time : <?= $c['doctor_reschdule'] ?>
					</td>
				</tr>
				<?php
				$getMeetingId = $c['meeting_id'];
				if(empty($getMeetingId)) {
					$readonly = '';
					$style = "";
					$displayClass = "";
					$datepickerClass = 'datepicker';
				} else {
					$readonly = 'readonly';
					$style = "pointer-events: none; background-color: #e9ecef; opacity: 1;";
					$displayClass = "display-none";
					$datepickerClass = '';
				}

				if ($c['doctor_reschdule']  < 3) { ?>
					<tr>
						<th>Consultation Date </th>
						<td>

							<input type="text" name="date_app" id="date_app" value="<?php echo $c['date_app']; ?>" class="form-control-static <?php echo $datepickerClass; ?>" style="<?php echo $style; ?>" autocomplete="off" <?php echo $readonly; ?> required>
						</td>
					</tr>
					<tr>
						<th>Time Slot</th>
						<td>
							<input type="text" name="time_slot" value="<?php echo $c['time_slot']; ?>" class="form-control" id="time_slot" style="<?php echo $style; ?>" autocomplete="off" <?php echo $readonly; ?> required>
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
				<tr>
					<th>Status</th>
					<td>
						<select name="video_status" id="video_status" class="form-control">
							<option value="">Select Below</option>
							<?php if ($c['video_status'] == 'closed') { ?>
								<option value="reopen">Reopen</option>

							<?php 	} else { ?>
								<option value="closed">Closed</option>

							<?php } ?>
						</select>
					</td>
				</tr>

				<tr id="videoSubStatus" style="display: none;">
					<th>Sub Status</th>
					<td>
						<select name="video_sub_status" id="video_sub_status" class="form-control">
							<option value="">Select Below</option>
							<option value="hiims_booking">Hiims Booking</option>
							<option value="refer_to_himms">Refer to Himms</option>
							<option value="refer_to_himms_home">Refer to himms@home</option>
							<option value="followup">Followup</option>
							<option value="medicine">Medicine</option>
							<option value="diet">Diet</option>
							<option value="no_response">No Response</option>
						</select>
					</td>
				</tr>

				<tr>
					<th>Prescription / Remark</th>
					<td>
						<textarea name="remark" cols="35" rows="5" class="form-control"></textarea>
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
	$('#video_status').change(function() {
		var getVal = $(this).val();
		if(getVal == "closed") {
			$('#videoSubStatus').show();
			$('#video_sub_status').prop('required', true);
		} else {
			$('#videoSubStatus').hide();
			$('#video_sub_status').prop('required', false);
		}
	})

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
