<?php
$UserGroupID     = $this->session->userdata('group_id');
$currentUserID = $this->session->userdata('id');
$c = $patient;
// echo "<PRE>"; print_r($c);die;
// print('<pre>');
// print_r($patient);
// print('</pre>');
$ci =& get_instance();
$ci->load->database();
$ci->load->model('AgentDialerAccess_model');
$dialerAccess = $ci->AgentDialerAccess_model->get_users($currentUserID);
// print('<pre>');
// print_r($dialerAccess);
// print('</pre>');
$getServerLocalIPAddress = $dialerAccess['server_local_ip_address'];
$serverIPAddress = $dialerAccess['server_ip_address'];
$serverUsername = $dialerAccess['server_username'];
?>
<div class="row mb-1">
	<div class="col-md-6">
		<h5 class="font-20 "><?php echo str_replace('_', ' ', 'Consultation Details'); ?></h5>
	</div>
	<div class="col-md-6 text-right">
		<?php if (($patient['payment_status'] == 'unpaid' || $patient['payment_status'] == 'failed')) { ?>
			<a href="<?php echo site_url('team/vopd/edit/' . $patient['id']); ?>" class="btn btn-success  mr-3">Edit</a>
		<?php } ?>
		<a href="<?php echo site_url('team/vopd'); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
	</div>
</div>
<div class="clearfix"></div>
<div class="form-group">
	<div class="row">
		<div class="col-md-4">

			<table class="table table-striped table-bordered">
				<tr>
					<th>Consultation Id</th>
					<td><?php echo $c['video_id'];  ?></td>
				</tr>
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
					<td>
						<span class="custom-margin"><?php echo "XXXXX" . substr($c['contact_number'], 5, 12); ?></span>
						<?php
						if(!empty($getServerLocalIPAddress) && !empty($serverIPAddress) && !empty($serverUsername)) {
								echo form_open_multipart('team/vopd/dialer_call_api', array("class" => "form-horizontal api-form", "target" => "")); ?>
									<input type="hidden" name="agent_id" value="<?php echo $currentUserID; ?>">
									<input type="hidden" name="patient_contact_number" value="<?php echo $c['contact_number']; ?>">
									<input type="hidden" name="redirect_url" value="team/vopd/detail/<?php echo $c['id']; ?>">
									<!-- <img class="img img-responsive custom-call" src="<?php //echo site_url(); ?>/public/uploads/phone-call-icon.png" /> -->
									<button type="submit" class="dialer-button" title="Call using Dialer">
										<!-- <img class="img img-responsive custom-call" src="<?php //echo site_url(); ?>/public/uploads/phone-call-icon.png" /> -->
										<!-- <span>Submit</span> -->
									</button>
						<?php
								echo form_close();
						}
						 ?>
					</td>
				</tr>
				<tr>
					<th>Whatsapp Number</th>
					<td><?php echo "XXXXX" . substr($c['whatsapp_no'], 5, 12); ?></td>
				</tr>
				<tr>
					<th>Alternate Number</th>
					<td><?php echo $c['alternate_number']; ?></td>
				</tr>
				<tr>
					<th>Modified Date</th>
					<td><?php echo date("d-m-Y h:i A", strtotime($c['updated_at']));  ?></td>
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

			</table>
		</div>
		<!--Patient payment details start here-->
		<div class="col-md-4">
			<!-- <h5 class="font-20 mt-15 mb-1">&nbsp;</h5> -->
			<?php
			$this->CI->load->model('Video_model');
			$dataPayment = $this->CI->Video_model->get_video_pre_booking_payment($c['video_id'], $c['uhid']);
			?>
			<table class="table table-striped table-bordered">
				<tr>
					<th>Price</th>
					<td><?php echo $dataPayment['Price']; ?></td>
				</tr>
				<tr>
					<th>Status</th>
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
					<th>Payment Status</th>
					<td><?php echo ucfirst($dataPayment['status']); ?></td>
				</tr>
				<!-- <tr>
					<th>Payment Mode</th>
					<td><?php echo ucfirst($dataPayment['mode']); ?></td>
				</tr> -->
				<tr>
					<th>Payment Method</th>
					<td><?php echo $dataPayment['payment_method']; ?></td>
				</tr>
				<tr>
					<th>Transaction ID</th>
					<?php
						if($dataPayment['status'] == 'failed' || $dataPayment['status'] == 'unpaid') {
								$transactionID = "";
						} else {
								$transactionID = $dataPayment['transaction_id'];
						}
					?>
					<td><?php echo $transactionID; ?></td>
				</tr>
				<tr>
					<th>Transaction Date</th>
					<td><?php echo $dataPayment['transaction_date']; ?></td>
				</tr>
				<tr>
					<th>Expired Date</th>
					<td><?php echo $dataPayment['expire_date']; ?></td>
				</tr>
				<tr>
					<th>Payment Front URL</th>
					<td><a href="<?php echo $c['patient_url'];  ?>" target="blank"><?= $c['patient_url'] ?></a></td>
				</tr>
				<?php
				if (!empty($dataPayment['receipt_url'])) { ?>
					<tr>
						<th>Reciept</th>
						<td><a href="<?php echo base_url() . 'public/' . $dataPayment['receipt_url']; ?>" target="blank">File</a></td>
					</tr>
				<?php } ?>
				<?php if (!empty($c['patient_report'])) { ?>
					<tr>
						<th>Patient Report</th>
						<td>
							<?php foreach (json_decode($c['patient_report']) as $key => $value) { ?>
								<a href="<?php echo base_url() . 'public/' . $value; ?>" target="blank">File<?= ++$key ?></a>
							<?php } ?>

						</td>
					</tr>
				<?php } ?>
				<tr>
					<th>Created Date</th>
					<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?></td>
				</tr>
			</table>
			<?php if ($dataPayment['status'] == 'unpaid') { ?>
				<a href="<?php echo site_url('team/vopd/send_payment_link/' . $dataPayment['id']); ?>" onclick="return confirm('Are you sure you want resend link?');" class="btn btn-success float_right">Send Payment Link</a>
			<?php } ?>
		</div>
		<!--Patient payment details end here-->
		<!-- Remark Start Here -->
		<div class="col-lg-12">
			<div class="row mb-2">
				<div class="col-lg-6">
					<h6>Remark</h6>
				</div>
				<div class="col-lg-6">
					<div class="cards">
						<div class="border card-header p-0 w-25" id="headingOne">
							<button class="btn w-100" type="button" data-toggle="collapse" data-target="#tag" aria-expanded="true" aria-controls="tag"><span> View remarks<i class="fa fa-angle-down"></i></span>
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
							// print('<pre>');
							// print_r($remark);
							// print('</pre>');
							foreach ($remark as $c) {
								$getDoctorRemarks = $c['doctor_id'];
								if(!empty($getDoctorRemarks)) {
							?>
								<tr>
									<!-- <td><?php echo $c['name'] ?? '' ?></td> -->
									<td><?php echo $c['text'] ?? '' ?></td>
									<td><?php echo !empty($c['created_at']) ? date("d-m-Y H:m a", strtotime($c['created_at'])) : ''  ?></td>
								</tr>
							<?php  }
							 }  ?>
						</tbody>

					</table>
				</div>
			</div>
		</div>
		<!-- Remark Ends Here -->
	</div>
</div>
