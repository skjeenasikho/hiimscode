<div class="padding_10 float_right">
	<?php if ($patient['pre_booking_status'] != 'confirm') { ?>
		<a href="<?php echo site_url('team/vopd/edit/' . $patient['id']); ?>" class="btn btn-success  mr-3">Edit</a>
	<?php } else {
		echo "<span class='btn-success px-2'>Booking Confirmed</span>";
	} ?>
</div>
<a href="<?php echo site_url('team/vopd'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<!--Data display of appointment with id-->
<?php
$c = $patient;
?>
<div class="clearfix"></div>
<div class="form-group">
	<div class="row">
		<div class="col-md-4 d-none">
			<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_', ' ', 'Consultation Details'); ?></h5>
			<table class="table table-striped table-bordered">
				<tr>
					<th>Consultancy Id</th>
					<td><?php echo $c['uhid'];  ?></td>
				</tr>
				<tr>
					<th width="220">Branch</th>
					<td><?php
						$this->CI->load->model('Doctor_model');
						$this->CI->load->model('Branch_model');

						$dataArr = $this->CI->Doctor_model->get_doctor($c['doctor_id']);
						$branchArr = $this->CI->Branch_model->get_branch($c['branch_id']);

						if ($dataArr['name']) {
							echo $branchArr['name'];
						} ?>
					</td>
				</tr>
				<tr>
					<th>Doctor</td>
					<th><?php
						echo $dataArr['name']; ?>
						</td>
				</tr>
				<tr>
					<th>Package Name</th>
					<td><?php echo $c['package_name'];  ?></td>
				</tr>
				<tr>
					<th>Package Price</th>
					<td><?php echo $c['package_price']; ?></td>
				</tr>
				<tr>
					<th>Package Start Date</th>
					<td><?php echo $c['start_date'];  ?></td>
				</tr>
				<tr>
					<th>Package End Date</th>
					<td><?php echo $c['end_date']; ?></td>
				</tr>
				<tr>
					<th>Package Days</th>
					<td><?php echo $c['total_days']; ?></td>
				</tr>
				<tr>
					<th>Remark</th>
					<td><?php echo $c['remark']; ?></td>
				</tr>
				<tr>
					<th>Created Date</th>
					<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?></td>
				</tr>
			</table>
		</div>
		<div class="col-md-12">
			<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_', ' ', 'Consultation Details'); ?></h5>
			<table class="table table-striped table-bordered">
				<tr>
					<th>Name</th>
					<td><?php echo $c['patient']; ?></td>
				</tr>
				<!-- <tr>
					<th>Father's/Husband's Name</th>
					<td><?php // echo $c['parent_name']; 
						?></td>
				</tr> -->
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
				<!-- <tr>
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
				</tr> -->
				<tr>
					<th>Created Date</th>
					<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?></td>
				</tr>

			</table>
		</div>
		<!--Patient payment details start here-->
		<div class="col-md-5 d-none">
			<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_', ' ', 'Consultation Payment Detail '); ?></h5>
			<?php
			$this->CI->load->model('Video_model');
			$dataPayment = $this->CI->Video_model->get_video_pre_booking_payment($c['video_id'], $c['uhid']);
			?>
			<table class="table table-striped table-bordered">
				<tr>
					<th>Title</th>
					<td><?php echo $dataPayment['title']; ?></td>
				</tr>
				<tr>
					<th>Price</th>
					<td><?php echo $dataPayment['Price']; ?></td>
				</tr>
				<tr>
					<th>Status</th>
					<td><?php echo ucfirst($dataPayment['status']); ?></td>
				</tr>
				<tr>
					<th>Mode</th>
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
					<th>Response Data</th>
					<td><?php echo $dataPayment['ayush_covered']; ?></td>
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
					<td><?php echo $dataPayment['payment_url']; ?></td>
				</tr>
				<?php
				if (!empty($dataPayment['receipt_url'])) { ?>
					<tr>
						<th>Reciept</th>
						<td><a href="<?php echo base_url() . 'public/' . $dataPayment['receipt_url']; ?>" target="blank"><img src="<?php echo base_url() . 'public/' . $dataPayment['receipt_url']; ?>" width="150" height="120"></a></td>
					</tr>
				<?php } ?>
			</table>
			<?php if ($dataPayment['status'] == 'unpaid') { ?>
				<a href="<?php echo site_url('team/vopd/send_payment_link/' . $dataPayment['id']); ?>" onclick="return confirm('Are you sure you want resend link?');" class="btn btn-success float_right">Send Payment Link</a>
			<?php } ?>
		</div>
		<!--Patient payment details end here-->
	</div>
</div>