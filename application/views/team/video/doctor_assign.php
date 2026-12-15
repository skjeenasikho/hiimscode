<?php
// print('<pre>');
// echo "<pre>";
// print_r($patient);
// print('</pre>'); //die;
$c           = $patient;
$UserGroupID = $this->session->userdata('group_id');
$baseUrl     = $this->config->item('base_url');

if ($c['video_status'] == 'assigned') {
	$readOnly = '';
	$css = 'pointer-events:all';
} else if ($c['video_status'] == 'inprogress') {
	$readOnly = '';
	$css = 'pointer-events:all';
} else if ($c['video_status'] == 'closed') {
	$readOnly = 'readonly';
	$css = 'pointer-events:none';
} else {
	$readOnly = '';
	$css = 'pointer-events:all';
}
?>

<style media="screen">
.custom-pointer-events {
	background-color: #e9ecef;
	opacity: 1;
}
</style>

<div class="row mb-1">
	<div class="col-md-6">
		<h5 class="font-20 "><?php echo str_replace('_', ' ', 'Consultation Details'); ?></h5>
	</div>
	<div class="col-md-6">
		<a href="<?php echo site_url('team/vopd'); ?>" class="btn btn-success float-right"><i class="arrow_left"></i> Back</a>
		<?php
		if($patient['time_slot']) { ?>
			<a href="<?php echo site_url('team/vopd/reschedule/' . $patient['id']); ?>" class="btn btn-success float-right  mr-3">Reschedule</a>
		<?php
		}
		?>
	</div>
</div>
<div class="clearfix"></div>
<div class="form-group">
	<?php echo form_open_multipart('team/vopd/create_appointment/' . $c['id'], array("class" => "form-horizontal")); ?>
	<input type="hidden" name="uhid" id="uhid" value="<?php echo $c['uhid']; ?>" class="form-control">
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
					<th>Alternate Number</th>
					<td><?php echo $c['alternate_number']; ?></td>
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

				<tr>
					<th>Last Call Status</th>
					<td><?php echo ucfirst(str_replace('_',' ',$c['call_status']));  ?></td>
				</tr>
			</table>
		</div>
		<!--Patient payment details start here-->
		<div class="col-md-4">
			<!-- <h5 class="font-20 mt-15 mb-1">&nbsp;</h5> -->
			<?php
			$this->CI->load->model('Video_model');
			$this->CI->load->model('Doctor_model');
			$this->CI->load->model('Branch_model');

			$dataPayment = $this->CI->Video_model->get_video_pre_booking_payment($c['video_id'], $c['uhid']);
			$branchArr   = $this->CI->Branch_model->get_all_branch();
			$branchId    =  $c['branch_id'];
			$doctorId    =  $c['doctor_id'];

			if ($branchId) {
				$dataArr     = $this->CI->Doctor_model->get_branch_doctors($branchId);
			} else {
				$dataArr     = $this->CI->Doctor_model->get_active_doctor_list();
			}
			?>

			<input type="hidden" name="patient_id" id="patient_id" value="<?php echo $c['id']; ?>" class="form-control">
			<input type="hidden" name="video_id" id="video_id" value="<?php echo $c['video_id']; ?>" class="form-control">

			<table class="table table-striped table-bordered">
				<tr>
					<th>Call Status</th>
					<th>
						<select name="call_status" id="video_call_status" class="form-control">
							<option value="">-- Select --</option>
							<option value="call_not_pick">Call not Pick</option>
							<option value="out_of_reach">Out of Reach</option>
							<option value="switched_off">Switched off</option>
							<option value="no_response">No Response</option>
						</select>
					</th>
				</tr>
				<tr>
					<th>Select Branch</th>
					<td>
						<!-- <select name="branch_id" id="branch_id" class="form-control select_search" required style="<?php //echo $css; ?>" <?php //echo $readOnly; ?>> -->
						<select name="branch_id" id="branch_id" class="form-control" style="<?php echo $css; ?>" <?php echo $readOnly; ?>>
							<option value="">--Select--</option>
							<?php
							for ($i = 0; $i < count($branchArr); $i++) {
							?>
								<option value="<?= $branchArr[$i]['id'] ?>" <?php if ($branchId == $branchArr[$i]['id']) {
																				echo "selected";
																			} ?>><?= $branchArr[$i]['name'] ?></option>
							<?php
							}
							?>
						</select>
					</td>
				</tr>
				<tr>
					<th>Reports</th>
					<?php if ($c['patient_report']) { ?>
						<td><?php foreach (json_decode($c['patient_report']) as $key => $value) { ?>
								<a href="<?php echo base_url() . 'public/' . $value; ?>" target="blank">File<?= ++$key ?></a>
							<?php } ?>
						</td>
					<?php } else { ?>
						<td>N\A</td>
					<?php } ?>
				</tr>

				<tr>
					<th>Expert Name</th>
					<td>
						<!-- <select name="doctor_id" id="doctor_id" class="form-control select_search" required style="<?php //echo $css; ?>" <?php //echo $readOnly; ?>> -->
						<select name="doctor_id" id="doctor_id" class="form-control" style="<?php echo $css; ?>" <?php echo $readOnly; ?>>
							<option value="">--Select--</option>
							<?php
							for ($i = 0; $i < count($dataArr); $i++) {
							?>
								<option value="<?= $dataArr[$i]['id'] ?>" <?php if ($doctorId == $dataArr[$i]['id']) {
																				echo "selected";
																			} ?>><?= $dataArr[$i]['name'] ?></option>
							<?php
							}
							?>
						</select>
					</td>
				</tr>

				<tr>
					<th>Reschedule only 3 times</th>

					<td>
						Your time : <?= $c['doctor_reschdule'] ?>
					</td>
				</tr>
				<?php if ($c['doctor_reschdule']  < 3) {
						if($c['date_app'] == "" || $c['time_slot'] == "") {
							$readOnlyM = "";
							$style = "";
							$displayClass = "";
							$datepickerClass = 'datepicker';
						} else {
							$readOnlyM = 'readonly';
							$style = "pointer-events: none; background-color: #e9ecef; opacity: 1;";
							$displayClass = "display-none";
							$datepickerClass = '';
						}
					?>
					<tr>
						<th>Consultation Date </th>
						<td>

							<input type="text" name="date_app" id="date_app" value="<?php echo $c['date_app']; ?>" class="form-control-static <?php echo $datepickerClass; ?>" autocomplete="off" style="<?php echo $style; ?>" <?php echo $readOnlyM; ?>>
						</td>
					</tr>
					<tr>
						<th>Time Slot</th>
						<td>
							<input type="text" name="time_slot" value="<?php echo $c['time_slot']; ?>" class="form-control" id="time_slot" autocomplete="off" style="<?php echo $style; ?>" <?php echo $readOnlyM; ?>>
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
					<th>Diet Chart</th>
					<td><?php if (!empty($c['diet_chart'])) {
							foreach (json_decode($c['diet_chart']) as $key => $value) {
						?>
								<a href="<?php echo base_url() . 'public/' . $value; ?>" target="blank">File<?= ++$key ?></a>
							<?php
							}
						} else { ?>
							N\A
						<?php }  ?>
					</td>
				</tr>
				<tr>
					<th>Patient Report's</th>
					<?php if (!empty($c['patient_report'])) { ?>
						<td><?php foreach (json_decode($c['patient_report']) as $key => $value) { ?>
								<a href="<?php echo base_url() . 'public/' . $value; ?>" target="blank" width="70" height="50">File<?= ++$key ?></a>
							<?php } ?>
						</td>
					<?php } else { ?>
						<td>N\A</td>
					<?php }  ?>
				</tr>
			</table>
			<?php
			if($c['video_status'] != 'closed') { ?>
				<input type="submit" name="preEditSubmit" value="Update" class="btn btn-sm btn-success float_left">
			<?php
			}
			?>

		</div>
		<?php echo form_close(); ?>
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
<?php include('response_data_modal.php'); ?>
<!--JQuery-->
<script type="text/javascript">
	videoStatus = '<?php echo $patient['video_status']; ?>';
	if(videoStatus != 'closed') {
		$('.select_search').select2();
	}

</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.18.1/moment.min.js"></script>

<script>
$('#video_call_status').change(function() {
	getCallStatusVal = $(this).val();
	if(getCallStatusVal != "") {
		$('#branch_id').addClass('custom-pointer-events').css('pointer-events','none');
		// $('#branch_id');
		$('#doctor_id').addClass('custom-pointer-events').css('pointer-events','none');
		$('.ui-datepicker-trigger').hide();
		$('#date_app').addClass('custom-pointer-events').css('pointer-events','none');
		$('#time_slot').css('pointer-events','none');
		$('#time_slot').prop('readonly',true);
		$('#branch_id').val("");
		$("#doctor_id").val("");
		$('#date_app').val("");
		$('#time_slot').val("");
	} else {
		$('#branch_id').removeClass('custom-pointer-events').css('pointer-events','all');
		$('#doctor_id').removeClass('custom-pointer-events').css('pointer-events','all');
		$('.ui-datepicker-trigger').show();
		$('#date_app').removeClass('custom-pointer-events').css('pointer-events','all');
		$('#time_slot').css('pointer-events','all');
		$('#time_slot').prop('readonly',false);
	}
});


$('#branch_id').change(function() {
	getBranchVal = $(this).val();
	if(getBranchVal != "") {
			$(this).prop('required',true);
			$('#doctor_id').prop('required',true);
			// $('#date_app').prop('required',true);
			// $('#time_slot').prop('required',true);
	} else {
			$(this).prop('required',false);
			$('#doctor_id').prop('required',false);
			// $('#date_app').prop('required',false);
			// $('#time_slot').prop('required',false);
	}

});
// var getDateApp = '<?php //echo $c['date_app']; ?>';
// var getTimeSlot = '<?php //echo $c['time_slot']; ?>';
// if(getDateApp == "" || getTimeSlot == "") {
// 	imageUrl = '<?php //echo base_url(); ?>public/datepicker/images/calendar.gif';
// } else {
// 	imageUrl = '';
// }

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

	// var getDateApp = '<?php //echo $c['date_app']; ?>';
	// var getTimeSlot = '<?php //echo $c['time_slot']; ?>';
	// if(getDateApp != "" || getTimeSlot != "") {
	// 	$(".ui-datepicker-trigger").hide();
	// } else {
	// 	$(".ui-datepicker-trigger").show();
	// }

	// $(document).ajaxComplete(function(event, request, settings){
  //  $("#stage2").html("<h1>Request Complete.</h1>");
	// });
</script>
