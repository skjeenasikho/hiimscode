<?php

$c       = $patient;
$dateTo  =  strtotime('+15 minutes', strtotime($c['time_slot']));
$dateTo  =  date('H:i:A', $dateTo);
$baseUrl = $this->config->item('base_url');
// print('<pre>');
// print_r($patient);
// print('</pre>');
// echo "<br><hr><br>";
$this->CI->load->model('Video_model');
$dataPayment = $this->CI->Video_model->get_video_pre_booking_payment($patient['video_id'], $uhid=null);
// print_r($dataPayment);
?>
<div class="row mb-1">
	<div class="col-md-4">
		<h5 class="font-20 "><?php echo str_replace('_', ' ', 'Consultation Details'); ?></h5>
	</div>
	<div class="col-md-8">
		<a href="<?php echo site_url('doctor/vopd'); ?>" class="btn btn-warning float-right"><i class="arrow_left"></i> Back</a>
		<a href="<?php echo site_url('doctor/patient/investigation_required/' . $patient['id']); ?>" class="btn btn-secondary float-right mr-3">Investigation Required</a>
		<a href="<?php echo site_url('doctor/vopd/create_order/' . $patient['id']); ?>" class="btn btn-success float-right  mr-3">Create Order and Reffer</a>
		<a href="<?php echo site_url('doctor/vopd/edit/' . $patient['id']); ?>" class="btn btn-success float-right  mr-3">Edit</a>
		<?php
		if($patient['doctor_reschdule'] <= 3) {
			if($patient['doctor_reschdule'] > 0 || ($patient['date_app'] != "" ||  $patient['time_slot'] != "")) { ?>
				<a href="<?php echo site_url('doctor/vopd/reschedule/' . $patient['id']); ?>" class="btn btn-success float-right  mr-3">Reschedule</a>
		<?php
			}
		}
		?>

	</div>
</div>
<div class="clearfix"></div>
<div class="form-group">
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
					<th>Alternate Number</th>
					<td><?php echo $c['alternate_number']; ?></td>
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
					<th>Father's/Husband's Name</th>
					<td><?php echo $c['parent_name']; ?></td>
				</tr>
				<tr>
					<th>Gender</th>
					<td><?php echo $c['gender']; ?></td>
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
				<tr>
					<th>Created Date</th>
					<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?></td>
				</tr>
			</table>
		</div>
		<div class="col-md-4">
			<table class="table table-striped table-bordered">
				<tr>
					<th>VOPD Date</th>
					<td><?php echo $c['date_app'];  ?></td>
				</tr>
				<tr>
					<th>VOPD Time </th>
					<td><?php if ($c['time_slot']) {
							echo $c['time_slot'] . ' - ' . $dateTo;
						} ?></td>
				</tr>
				<tr>
					<th>Meeting Details </br></th>
					<td>
						<?php
						if ($c['meeting_id']) { ?><a href='<?php echo site_url("doctor/vopd/send_video_link_to_customer?video_id=" . $c['id']); ?>' class="btn btn-warning"> Send video link to customer</a>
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
							<a href="<?= $meetingLink ?>" class="btn btn-warning" target="_blank"> Host Video Link</a>
						<?php } ?>
					</td>
				</tr>
				<tr>
					<th> Patient Video Link </th>
					<td>
						<?php
						if ($c['meeting_id']) {
							$meetingLink = $c['meeting_id'] ? $baseUrl . '/meeting/meet?meeting_id=' . $c['meeting_id'] : '';
						?>
							<a href="<?= $meetingLink ?>" class="btn btn-warning" target="_blank"> Patient Video Link</a>
						<?php } ?>
					</td>
				</tr>

				<tr>
					<th>Diet Chart</th>
					<?php if ($patient['diet_chart']) {

					?>

						<td>
							<?php foreach (json_decode($patient['diet_chart']) as $key => $value) {
							?>
								<a href="<?= base_url()  . 'public/' . $value ?>" target="_blank">File<?= ++$key ?>
								</a><?php      } ?>
						<?php } else { ?>
						<td>N\A</td>
					<?php }  ?>
				</tr>
				<tr>
					<th>Patient Report's</th>
					<?php if (!empty(json_decode($patient['patient_report']))) { ?>
						<td><?php foreach (json_decode($patient['patient_report']) as $key => $value) { ?>
								<a href="<?php echo base_url() . 'public/' . $value; ?>" target="blank" width="70" height="50">File<?= ++$key ?></a>
							<?php } ?>
						</td>
					<?php } else { ?>
						<td>N\A</td>
					<?php }  ?>
				</tr>

				<tr>
					<th>Payment Front URL</th>
					<td><a href="<?php echo $patient['patient_url'];  ?>" target="blank"><?= $patient['patient_url'] ?></a></td>
				</tr>

				<tr>
					<th>Patient Report Required</th>
					<td>
						<?php
						// $date = date('Y-m-d H:i:s');
						// $expityDate = date("Y-m-d", strtotime($date. ' + 4 days'));
						// echo $expityDate;
						?>
						<?php echo form_open('doctor/vopd/patient_report_required/'.$patient['id'],array("class"=>"form-horizontal","id"=>"patientReportRequired")); ?>
							<input type="hidden" name="contact_number" value="<?php echo $patient['contact_number']; ?>">
							<input type="hidden" name="video_id" value="<?php echo $patient['video_id']; ?>">
							<input type="checkbox" name="patient_report_required" class="" value="required" id="reportRequired" <?php if($patient['patient_report_required'] == 'required') { echo "checked"; } ?>>
							<input type="hidden" name="patient_url" value="<?php echo $patient['patient_url']; ?>">
							<!-- <select name="patient_report_required" class="form-control" id="reportRequired">
								<option value="">-Select-</option>
								<option value="required" <?php //if($patient['patient_report_required'] == 'required') { echo "selected"; } ?>>Required</option>
								<option value="remove_from_required" <?php //if($patient['patient_report_required'] == 'remove_from_required') { echo "selected"; } ?>>Remove from Required</option>
							</slect> -->
						<?php echo form_close(); ?>
						<!-- <input name="patient_report_required" id="" class="" type="checkbox" value="patient_report_required" /> -->
					</td>
				</tr>
			</table>
			<?php if ($patient['status'] == 'unpaid') { ?>
				<a href="<?php echo site_url('doctor/vopd/send_payment_link/' . $dataPayment['id']); ?>" onclick="return confirm('Are you sure you want resend link?');" class="btn btn-success float_right">Send Payment Link</a>
			<?php } ?>

			<?php if ($patient['patient_report_required'] == 'required') { ?>
				<a href="<?php echo site_url('doctor/vopd/send_payment_link/' . $dataPayment['id']); ?>" onclick="return confirm('Are you sure you want resend link?');" class="btn btn-success float_right">Send Report Request Link to Patient</a>
			<?php } ?>

		</div>

		<div class="col-lg-12">
			<div class="row mb-2">
				<div class="col-lg-6">
					<!-- <h6>Remark</h6> -->
				</div>
				<div class="col-lg-6">
					<div class="cards">
						<div class="border card-header p-0 w-25" id="headingOne">
							<button class="btn w-100" type="button" data-toggle="collapse" data-target="#tag" aria-expanded="true" aria-controls="tag"><span> Doctor remarks<i class="fa fa-angle-down"></i></span>
							</button>
						</div>
					</div>
				</div>

			</div>

			<div class="accordion mb-2" id="accordionExample">

				<div id="tag" class="collapse" aria-labelledby="headingOne" data-parent="#accordionExample">

					<table class=" table table-striped table-bordered">
						<thead>
							<!-- <th>Edited By</th> -->
							<th>Remarks</th>
							<th>Date</th>

						</thead>
						<tbody>
							<?php
							foreach ($remark as $c) {
								// print('<pre>');
								// print_r($remark);
								// print('</pre>');
								$getDoctorRemarks = $c['doctor_id'];
								if(!empty($getDoctorRemarks)) {
							?>
								<tr>
									<!-- <td><?php echo $c['name'] ?? '' ?></td> -->
									<td><?php echo $c['text'] ?? '' ?></td>
									<td><?php echo !empty($c['created_at']) ? date("d-m-Y H:m a", strtotime($c['created_at'])) : ''  ?></td>
								</tr>
							<?php }
							}  ?>
						</tbody>

					</table>
				</div>
			</div>
		</div>

	</div>
</div>
<script>
$('#reportRequired').change(function(eve) {
	eve.preventDefault();
	getVal = $(this).val();
	if(getVal != "") {
			$('#patientReportRequired').submit();
	}
});
</script>
