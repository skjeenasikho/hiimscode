<style>
	.multisteps-form__form .ui-datepicker-trigger {
		position: absolute;
		right: 8px;
		top: 50%;
		transform: translateY(-50%);
	}

	.w-max {
		width: max-content;
	}

	.otp-input-fields {
		display: flex;
		/* justify-content: center; */
		gap: 4px;
	}

	.otp-input-fields input {
		height: 35px;
		width: 35px;
		background-color: transparent;
		border-radius: 4px;
		border: 1px solid #2f8f1f;
		text-align: center;
		outline: none;
		font-size: 16px;
	}

	/* remove number arrows */
	.otp-input-fields input::-webkit-outer-spin-button,
	.otp-input-fields input::-webkit-inner-spin-button {
		-webkit-appearance: none;
		margin: 0;
	}

	.otp-input-fields input[type=number] {
		-moz-appearance: textfield;
	}

	/* focus */
	.otp-input-fields input:focus {
		border-width: 2px;
		border-color: #277a1a;
		/* darken(#2f8f1f, 5%) approx */
		font-size: 20px;
	}
</style>
<link rel="stylesheet" href="<?php echo base_url(); ?>public/css/multi_step_style.css">
<h5 class="font-20 mt-15 mb-1">IPD Shift Process</h5>
<!--Form to save data-->

<div class="card">
	<div class="card-body">
		<div class="content">
			<!--content inner-->
			<div class="content__inner">
				<div class="container">
					<!--content title-->
					<?php echo form_open_multipart('admin/patient/ipd_Shift_process/' . $patient['id'], array("class" => "pick-animation my-4")); ?>

					</form>
					<!--content title-->

				</div>
				<div class="container overflow-hidden">
					<!--multisteps-form-->
					<div class="multisteps-form">
						<!--progress bar-->
						<div class="row">
							<div class="col-12">
								<div class="multisteps-form__progress mt-1">
									<button class="multisteps-form__progress-btn js-active" type="button" title="Package">Package</button>
									<button class="multisteps-form__progress-btn" type="button" title="Room" disabled>Room</button>
								</div>
							</div>
						</div>
						<!--form panels-->
						<div class="row">
							<div class="col-12">
								<?php echo form_open_multipart('admin/patient/ipd_Shift_process/' . $patient['id'], array("class" => "multisteps-form__form my-4")); ?>
								<!--single form panel-->
								<div class="multisteps-form__panel shadow p-4 rounded bg-white js-active" data-animation="scaleIn">
									<h4 class="multisteps-form__title">Add Package</h4>
									<div class="multisteps-form__content">
										<div class="row">
											<div class="form-group col-md-4">
												<label for="package_id" class="control-label">Package <span class="text-danger">*</span></label>
												<?php
												$branchID = $this->session->userdata('login_branch');
												$this->CI->load->model('Package_model');
												$pkgArr = $this->CI->Package_model->get_branch_package($branchID);
												?>
												<select name="package_id" id="package_id" class="form-control" required>
													<option value="">--Select--</option>
													<?php
													for ($i = 0; $i < count($pkgArr); $i++) {
													?>
														<option value="<?= $pkgArr[$i]['id'] ?>" <?php if ($pkgArr[$i]['id'] == $patientPkg[0]['package_id']) echo 'selected'; ?>><?= ucfirst($pkgArr[$i]['package']) ?></option>
													<?php
													}
													?>
												</select>
											</div>
											<div class="form-group col-md-4">
												<label for="package_price" class="control-label">Package Price (Per Day) <span class="text-danger">*</span></label>
												<input type="text" class="form-control" id="package_price" name="package_price">
											</div>
											<div class="form-group col-md-4">
												<label for="doctor_id" class="control-label">Doctor <span class="text-danger">*</span></label>
												<?php
												$this->CI->load->model('Doctor_model');
												$doctorArr = $this->CI->Doctor_model->get_branch_doctors($branchID);
												?>
												<select name="doctor_id" id="doctor_id" class="form-control" required>
													<option value="">--Select--</option>
													<?php
													for ($i = 0; $i < count($doctorArr); $i++) {
													?>
														<option value="<?= $doctorArr[$i]['id'] ?>" <?php if ($patient['doctor_id'] == $doctorArr[$i]['id']) echo 'selected'; ?>><?= $doctorArr[$i]['name'] ?></option>
													<?php
													}
													?>
												</select>
											</div>
										</div>
										<div class="row">
											<div class="form-group col-md-4">
												<label for="no_of_days">Number Of Days <span class="text-danger">*</span></label>
												<input type="number" class="form-control" min="1" step="1" name="no_of_days" id="no_of_days">
											</div>
											<!-- </div>
										<div class="row"> -->
											<!-- </div>
										<div class="row"> -->
											<div class="form-group col-md-4">
												<label for="start_date" class="control-label">Start Date <span class="text-danger">*</span></label>
												<div class="position-relative">
													<input type="hidden" name="start_date" id="start_date" value="<?php echo $patientPkg[0]['start_date'] ? $patientPkg[0]['start_date'] : date('Y-m-d'); ?>" autocomplete="off" readonly required>
													<input type="text" id="start_date_format" value="<?php echo $patientPkg[0]['start_date'] ? date('d M Y', strtotime($patientPkg[0]['start_date'])) : date('d M Y'); ?>" autocomplete="off" class="form-control-static w-100 datepicker" readonly>
												</div>
											</div>
											<div class="form-group col-md-4">
												<label for="end_date" class="control-label">End Date <span class="text-danger">*</span></label>
												<div class="position-relative">
													<input type="hidden" name="end_date" id="end_date" value="<?php echo $patientPkg[0]['end_date']; ?>" autocomplete="off" readonly required>
													<input type="text" id="end_date_format" value="<?php echo $patientPkg[0]['end_date']; ?>" autocomplete="off" class="form-control-static w-100 end_datepicker" readonly>
												</div>
											</div>
											<div class="form-group col-md-12">
												<label for="total_package_amount">Total Package Amount</label>
												<input type="text" class="form-control" id="total_package_amount" value="0" readonly disabled>
											</div>
										</div>
										<div class="row">
											<div class="form-group col-md-6">
												<label for="attendant_name">Attendant Name</label>
												<input type="text" class="form-control" id="attendant_name" name="attendant_name">
											</div>
											<div class="form-group col-md-6">
												<label for="attendant_contact">Attendant Contact</label>
												<input type="text" class="form-control" id="attendant_contact" name="attendant_contact">
											</div>
										</div>
										<div class="row">
											<div class="form-group col-md-12">
												<label for="pkg_remark" class="control-label">Remark <span class="text-danger"></span></label>
												<textarea name="pkg_remark" class="form-control" id="pkg_remark"></textarea>
											</div>
											<div class="form-group col-md-12	">
												<strong>Dr Remark: </strong> <?php echo $patient['remark'] ? $patient['remark'] : 'N\A'; ?>
											</div>
										</div>
										<div class="button-row d-flex mt-4">
											<button id="btn_next_first" class="btn btn-primary text-light ml-auto js-btn-next" type="button" title="Next">Next</button>
										</div>
									</div>
								</div>
								<!--single form panel-->
								<div class="multisteps-form__panel shadow p-4 rounded bg-white" data-animation="scaleIn">
									<h4 class="multisteps-form__title">Add Room & Bed</h4>
									<div class="multisteps-form__content">
										<input type="hidden" name="branch_id" id="branch_id" value="<?php echo $branchID; ?>">
										<input type="hidden" name="go_to_wallet" id="go_to_wallet" value="0">
										<input type="hidden" name="uhid" value="<?= $patient['uhid'] ?>">
										<input type="hidden" name="consent_datetime">
										<div class="form-group">
											<?php
											$this->CI->load->model('Room_model');
											$buildingArr = $this->CI->Room_model->get_branch_building();
											if (!empty($buildingArr)) {
											?>
												<label for="building_id" class="col-md-4 control-label">Select Building <span class="text-danger">*</span></label>
												<div class="col-md-8">
													<select name="building_id" id="building_id" class="form-control" required>
														<option value="">--Select--</option>
														<?php
														for ($i = 0; $i < count($buildingArr); $i++) {
														?>
															<option value="<?= $buildingArr[$i]['id'] ?>"><?= ucfirst($buildingArr[$i]['name']) ?></option>
														<?php } ?>
													</select>
												</div>
											<?php } else {
												echo '<input type="hidden" name="building_id"  id="building_id" value="0" >';
											} ?>
										</div>
										<div class="form-group">
											<label for="floor_id" class="col-md-4 control-label">Select Floor <span class="text-danger">*</span></label>
											<div class="col-md-8">
												<?php
												$this->CI->load->model('Room_model');
												$dataArr = $this->CI->Room_model->get_all_floor();
												?>
												<select name="floor_id" id="search_floor_id" class="form-control" required>
													<option value="">--Select--</option>
													<?php
													for ($i = 0; $i < count($dataArr); $i++) {
													?>
														<option value="<?= $dataArr[$i]['id'] ?>"><?= ucfirst($dataArr[$i]['floor']) ?></option>
													<?php } ?>
												</select>
											</div>
										</div>
										<div class="form-group">
											<label for="room_id" class="col-md-4 control-label">Select Room <span class="text-danger">*</span></label>
											<div class="col-md-8">
												<?php
												$this->CI->load->model('Room_model');
												$dataArr = $this->CI->Room_model->get_all_room();
												?>
												<select name="room_id" id="beds_room_id" class="form-control" required>
													<option value="">--Select--</option>
													<?php
													for ($i = 0; $i < count($dataArr); $i++) {
													?>
														<option value="<?= $dataArr[$i]['id'] ?>"><?= ucfirst($dataArr[$i]['room_type']) ?> (<?= $dataArr[$i]['room_number'] ?>)</option>
													<?php } ?>
												</select>
											</div>
										</div>

										<div class="form-group">
											<label for="bed_number" class="col-md-4 control-label">Select Bed <span class="text-danger">*</span></label>
											<div class="col-md-8">
												<select name="bed_number" id="bed_number" class="form-control" required>
													<option value="">--Select--</option>
												</select>
											</div>
										</div>
										<div class="form-group">
											<label for="room_attendant_id" class="col-md-4 control-label">Select Nurse</label>
											<div class="col-md-8">
												<?php
												$this->CI->load->model('Nurse_model');
												$dataArr = $this->CI->Nurse_model->get_branch_nurse($branchID);
												?>
												<select name="room_attendant_id" id="room_attendant_id" class="form-control">
													<option value="">--Select--</option>
													<?php
													for ($i = 0; $i < count($dataArr); $i++) {
													?>
														<option value="<?= $dataArr[$i]['id'] ?>"><?= $dataArr[$i]['name'] ?></option>
													<?php
													}
													?>
												</select>
											</div>
										</div>
										<div class="form-group">
											<label for="bed_number_attend" class="col-md-4 control-label">Select Attendant's Bed</label>
											<div class="col-md-8">
												<select name="bed_number_attend" id="bed_number_attend" class="form-control">
													<option value="">--Select--</option>
												</select>
											</div>
										</div>
										<div class="form-group">
											<label for="room_remark" class="col-md-4 control-label">Remark</label>
											<div class="col-md-8">
												<input type="text" name="room_remark" class="form-control" id="room_remark">
											</div>
										</div>
										<div class="button-row d-flex mt-4">
											<button class="btn btn-primary text-light js-btn-prev" type="button" title="Prev">Prev</button>
											<input id="ipd_send_otp" class="btn btn-primary text-light ml-auto d-none" type="button" title="Send OTP" value="Send OTP">
											<input id="btn_next_second" class="btn btn-primary text-light ml-auto" type="button" title="Preview" value="Preview">
										</div>
									</div>
								</div>
								<?php echo form_close(); ?>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<!--End of Form to save data//-->

<div class="modal fade bs-example-modal-sm" tabindex="-1" role="dialog" id="bootstrapPopup_consent" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered">
		<div class="modal-content">
			<form action="<?= base_url('admin/patient/ipd_verify') ?>" id="ipd_otp_form" method="POST">
				<?= crsfToken(); ?>
				<div class="modal-body">
					<div class="d-flex">
						<div style="width: 100%;border-left: 5px solid #1ea97c;color: #1ea97c;background: rgba(228, 248, 240, 0.7);padding: 10px;">
							<p class="text-success" style="font-size: 12px; margin: 0; margin-left: 5px;">OTP has been sent to patient registered mobile no.</p>
						</div>
					</div>
					<div class="form-group">
						<input type='hidden' name='otp_data' id="otp_data" />
					</div>
					<div style="margin-top:10px; margin-bottom:10px; padding:10px; font-size:14px; background:rgba(255, 242, 226, 0.7); border-left:5px solid #cc8925; color:#cc8925;">
						<strong>Important:</strong>
						OTP verification and patient admission consent are mandatory before shifting the patient to IPD.
					</div>
					<div class='row'>
						<div class="form-group col-md-12">
							<label>Please enter OTP to verify</label>
							<div class="otp-input-fields">
								<input type="number" name="otp[]" oninput="onlyNumber(this, 1)" class="otp__digit otp__field__1">
								<input type="number" name="otp[]" oninput="onlyNumber(this, 1)" class="otp__digit otp__field__2">
								<input type="number" name="otp[]" oninput="onlyNumber(this, 1)" class="otp__digit otp__field__3">
								<input type="number" name="otp[]" oninput="onlyNumber(this, 1)" class="otp__digit otp__field__4">
								<input type="number" name="otp[]" oninput="onlyNumber(this, 1)" class="otp__digit otp__field__5 ">
								<input type="number" name="otp[]" oninput="onlyNumber(this, 1)" class="otp__digit otp__field__6 ">
							</div>
							<span class="otp-error d-none mt-1" style="color: red;font-size: 13px;">Enter complete OTP</span>
						</div>
					</div>
					<div class='error'></div>
				</div>
				<div class="modal-footer" style="padding: 4px;">
					<button type="button" class="btn btn-secondary text-light cancel-confirm" data-dismiss="modal">
						<i class="fa fa-times" aria-hidden="true"></i>
					</button>
					<button type="submit" class="btn btn-primary text-light checkOtpAndSubmit">
						<i class="fa fa-check" aria-hidden="true"></i>
					</button>
				</div>
			</form>
		</div>
	</div>
</div>

<div class="modal fade bs-example-modal-sm" tabindex="-1" role="dialog" id="bootstrapPopup_preview" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered modal-xl" role="document">
		<div class="modal-content">
			<div class="modal-body">

				<!-- Patient + Attendant Information -->
				<div class="row mb-3">

					<!-- Patient Information -->
					<div class="col-md-6">
						<div class="card mb-3 h-100">
							<div class="card-header bg-light">
								<strong>Patient Information</strong>
							</div>
							<div class="card-body">
								<div class="row">
									<div class="col-md-6 mb-2">
										<small class="text-muted d-block">Patient Name</small>
										<strong><?= $patient['patient'] ?></strong>
									</div>
									<div class="col-md-6 mb-2">
										<small class="text-muted d-block">UHID</small>
										<strong><?= $patient['uhid'] ?></strong>
									</div>
									<div class="col-md-6 mb-2">
										<small class="text-muted d-block">Department</small>
										<strong>IPD</strong>
									</div>
									<div class="col-md-6 mb-2">
										<small class="text-muted d-block">Doctor</small>
										<strong id="preview_doctor"></strong>
									</div>
								</div>
							</div>
						</div>
					</div>

					<!-- Attendant Information -->
					<div class="col-md-6">
						<div class="card mb-3 h-100">
							<div class="card-header bg-light">
								<strong>Attendant Information</strong>
							</div>
							<div class="card-body">
								<div class="row">
									<div class="col-md-6 mb-2">
										<small class="text-muted d-block">Name</small>
										<strong id="preview_name"></strong>
									</div>
									<div class="col-md-6 mb-2">
										<small class="text-muted d-block">Contact</small>
										<strong id="preview_contact"></strong>
									</div>
									<div class="col-md-6 mb-2">
										<small class="text-muted d-block">Consent Date & Time</small>
										<strong id="preview_datetime"></strong>
									</div>
									<div class="col-md-6 mb-2">
										<small class="text-muted d-block">Nurse</small>
										<strong id="preview_nurse"></strong>
									</div>
								</div>
							</div>
						</div>
					</div>

				</div>

				<!-- Patient Information -->
				<?php /* <div class="card mb-3">
					<div class="card-header bg-light">
						<strong>Patient Information</strong>
					</div>
					<div class="card-body">
						<div class="row">
							<div class="col-md-4 mb-2">
								<small class="text-muted d-block">Patient Name</small>
								<strong><?= $patient['patient'] ?></strong>
							</div>
							<div class="col-md-4 mb-2">
								<small class="text-muted d-block">UHID</small>
								<strong><?= $patient['uhid'] ?></strong>
							</div>
							<div class="col-md-4 mb-2">
								<small class="text-muted d-block">Department</small>
								<strong>IPD</strong>
							</div>
						</div>
					</div>
				</div> */ ?>

				<!-- Package Details -->
				<div class="card mb-3">
					<div class="card-header bg-light">
						<strong>Package Details</strong>
					</div>
					<div class="card-body">
						<div class="row">
							<div class="col-md-4 mb-2">
								<small class="text-muted d-block">Package</small>
								<strong id="preview_package"></strong>
							</div>
							<div class="col-md-4 mb-2">
								<small class="text-muted d-block">Days Admitted</small>
								<strong id="preview_days"></strong>
							</div>
							<div class="col-md-4 mb-2">
								<small class="text-muted d-block">Total Amount</small>
								<strong class="text-success">₹ <span id="preview_amount"></span></strong>
							</div>
							<div class="col-md-4 mb-2">
								<small class="text-muted d-block">Admission Date</small>
								<strong id="preview_start"></strong>
							</div>
							<div class="col-md-4 mb-2">
								<small class="text-muted d-block">Tentative Discharge Date</small>
								<strong id="preview_end"></strong>
							</div>
						</div>
					</div>
				</div>

				<!-- Room Details -->
				<div class="card mb-3">
					<div class="card-header bg-light">
						<strong>Room Allocation</strong>
					</div>
					<div class="card-body">
						<div class="row">
							<div class="col-md-3 mb-2">
								<small class="text-muted d-block">Floor</small>
								<strong id="preview_floor"></strong>
							</div>
							<div class="col-md-3 mb-2">
								<small class="text-muted d-block">Room</small>
								<strong id="preview_room"></strong>
							</div>
							<div class="col-md-3 mb-2">
								<small class="text-muted d-block">Bed</small>
								<strong id="preview_bed"></strong>
							</div>
							<div class="col-md-3 mb-2">
								<small class="text-muted d-block">Attendant Bed</small>
								<strong id="preview_a_bed"></strong>
							</div>
						</div>
					</div>
				</div>

				<!-- Attendant Details -->
				<?php /*<div class="card mb-3">
					<div class="card-header bg-light">
						<strong>Attendant Information</strong>
					</div>
					<div class="card-body">
						<div class="row">
							<div class="col-md-4 mb-2">
								<small class="text-muted d-block">Name</small>
								<strong id="preview_name"></strong>
							</div>
							<div class="col-md-4 mb-2">
								<small class="text-muted d-block">Contact</small>
								<strong id="preview_contact"></strong>
							</div>
							<div class="col-md-4 mb-2">
								<small class="text-muted d-block">Consent Date & Time</small>
								<strong id="preview_datetime"></strong>
							</div>
						</div>
					</div>
				</div> */ ?>

				<!-- Remarks -->
				<div class="card mb-3">
					<div class="card-header bg-light">
						<strong>Additional Remarks</strong>
					</div>
					<div class="card-body">
						<p class="mb-2">
							<strong>Package Remarks:</strong>
							<span id="preview_p_remarks"></span>
						</p>

						<p class="mb-0">
							<strong>Room Remarks:</strong>
							<span id="preview_r_remarks"></span>
						</p>
					</div>
				</div>

				<div class="alert alert-warning mb-0">
					<strong>Note:</strong>
					Kindly discuss the bill details with the patient before proceeding with the final print to avoid order cancellation.
				</div>

			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary text-light" data-dismiss="modal">Close</button>
				<button type="button" class="btn btn-primary text-light" id="confirm">Confirm</button>
			</div>
		</div>
	</div>
</div>

<!--JQuery-->
<script src="<?php echo base_url(); ?>public/js/multi_step_script.js"></script>
<script>
	$(".datepicker").datepicker({
		dateFormat: "dd M yy",
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
		minDate: 0,
		onSelect: function(startDate, inst) {
			var endDate = $(".end_datepicker").val();
			if (new Date(startDate) > new Date(endDate)) {
				alert("Start Date must be less then end date");
				$(".datepicker").val(endDate);
				$("#no_of_days").val(1);
				setTimeout(() => {
					updateAmount();
				}, 500);
				return;
			}

			// convert to DB format using moment (NO jquery ui needed)
		    let dbDate = moment(startDate, 'DD MMM YYYY').format('YYYY-MM-DD');
			$('#start_date').val(dbDate);

			let days = moment($('#end_date').val(), 'YYYY-MM-DD')
    			.diff(moment($('#start_date').val(), 'YYYY-MM-DD'), 'days') + 1;

			$("#no_of_days").val(days);

			setTimeout(() => {
				updateAmount();
			}, 500);
		}
	});

	$(".end_datepicker").datepicker({
		dateFormat: "dd M yy",
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
		minDate: 0,
		onSelect: function(endDate, inst) {
			var startDate = $(".datepicker").val();
			if (new Date(endDate) < new Date(startDate)) {
				alert("End Date must be greater then start date");
				$(".end_datepicker").val('');
			}

			// convert to DB format using moment (NO jquery ui needed)
		    let dbDate = moment(endDate, 'DD MMM YYYY').format('YYYY-MM-DD');
			$('#end_date').val(dbDate);

			let days = moment($('#end_date').val(), 'YYYY-MM-DD')
    			.diff(moment($('#start_date').val(), 'YYYY-MM-DD'), 'days') + 1;

			$("#no_of_days").val(days);

			setTimeout(() => {
				updateAmount();
			}, 500);
		}
	});

	$(document).ready(function() {
		$("#bed_number").change(function() {
			var selectedValue = $(this).val();
			if (selectedValue !== "") {
				$("#bed_number_attend option").show();
				$("#bed_number_attend option[value='" + selectedValue + "']").hide();
			} else {
				$("#bed_number_attend option").show();
			}
		});

		$("#bed_number_attend").change(function() {
			var selectedValue = $(this).val();
			if (selectedValue !== "") {
				$("#bed_number option").show();
				$("#bed_number option[value='" + selectedValue + "']").hide();
			} else {
				$("#bed_number option").show();
			}
		});
	});

	$("#btn_next_first").on('click', function() {

		let package_id = $('#package_id').val();
		let package_price = $('#package_price').val();
		let doctor_id = $('#doctor_id').val();
		let no_of_days = $('#no_of_days').val();
		let start_date = $('#start_date').val();
		let end_date = $('#end_date').val();
		let attendant_name = $.trim($('#attendant_name').val());
		let attendant_contact = $.trim($('#attendant_contact').val());

		if (!package_id) {
			showError('Please select a package');
			return false;
		}

		if (!package_price || package_price <= 0) {
			showError('Please enter per day package price');
			return false;
		}

		if (!no_of_days || no_of_days <= 0) {
			showError('Please enter number of days');
			return false;
		}

		if (!doctor_id) {
			showError('Please select a doctor');
			return false;
		}

		if (!start_date) {
			showError('Please select start date');
			return false;
		}

		if (!end_date) {
			showError('Please select end date');
			return false;
		}

		if (new Date(end_date) < new Date(start_date)) {
			showError('End date cannot be before start date');
			return false;
		}

		if (attendant_name.trim() !== '') {
			if (attendant_name.trim().length < 3) {
				showError('Please enter a valid attendant name');
				return false;
			}
		}

		if (attendant_contact.trim() !== '') {
			if (!/^[6-9]\d{9}$/.test(attendant_contact.trim())) {
				showError('Please enter a valid 10 digit mobile number');
				return false;
			}
		}

		return true;
	});

	$('#attendant_name').on('input keyup', function() {
		let value = $(this).val();

		// Remove everything except letters, spaces and dots
		value = value.replace(/[^a-zA-Z.\s]/g, '');

		// Allow only one dot
		let parts = value.split('.');
		if (parts.length > 2) {
			value = parts.shift() + '.' + parts.join('').replace(/\./g, '');
		}

		$(this).val(value);
	});

	$('#attendant_contact').on('input', function() {

		let value = $(this).val();

		// allow only numbers + decimal
		value = value.replace(/[^0-9]/g, '');

		$(this).val(value);
	});

	$("#btn_next_second").on('click', function(e) {
		e.preventDefault();

		let floor_id = $('#search_floor_id').val();
		let beds_room_id = $('#beds_room_id').val();
		let bed_number = $('#bed_number').val();
		let room_attendant_id = $('#room_attendant_id').val();

		if (!floor_id) {
			return showError('Please select a floor');
		}

		if (!beds_room_id) {
			return showError('Please select a room');
		}

		if (!bed_number) {
			return showError('Please select a bed number');
		}

		showPreviewPopUp();

		return false;

	});

	function showError(message, selector) {
		Swal.fire({
			icon: 'error',
			title: message,
			timer: 2000
		});

		return false;
	}

	function showPreviewPopUp() {
		const prefix = '#preview_';

		// doctor
		let doctor = $('#doctor_id option:selected').text();
		$(`${prefix}doctor`).text(doctor);

		// package
		let package = $('#package_id option:selected').text();
		let package_price = $('#package_price').val();
		let pack = package + ' (₹' + package_price + ')';
		$(`${prefix}package`).text(pack);

		// no of days
		let no_of_days = $('#no_of_days').val();
		$(`${prefix}days`).text(`${no_of_days} Days`);

		// total amount
		let amount = $('#total_package_amount').val();
		$(`${prefix}amount`).text(amount);

		// start date
		let start_date = $('#start_date_format').val();
		$(`${prefix}start`).text(start_date);

		// end date
		let end_date = $('#end_date_format').val();
		$(`${prefix}end`).text(end_date);

		// attendent name
		let attendant_name = $('#attendant_name').val();
		$(`${prefix}name`).text(attendant_name ? attendant_name : 'N/A');

		// attendent contact
		let attendant_contact = $('#attendant_contact').val();
		$(`${prefix}contact`).text(attendant_contact);

		// consent date time
		const now = new Date();

		const datetime =
			now.getFullYear() + '-' +
			String(now.getMonth() + 1).padStart(2, '0') + '-' +
			String(now.getDate()).padStart(2, '0') + ' ' +
			String(now.getHours()).padStart(2, '0') + ':' +
			String(now.getMinutes()).padStart(2, '0') + ':' +
			String(now.getSeconds()).padStart(2, '0');

		$(`${prefix}datetime`).text(moment(datetime, 'YYYY-MM-DD HH:mm:ss').format('DD MMM YYYY, hh:mm A'));
		$("input[name='consent_datetime']").val(datetime);

		// floor
		let floor = $('#search_floor_id option:selected').text();
		$(`${prefix}floor`).text(floor);

		// room
		let room = $('#beds_room_id option:selected').text();
		// Remove "(Available beds x)" part
		room = room.replace(/\s*\(.*?\)\s*$/, '');
		$(`${prefix}room`).text(room);

		// bed
		let bed = $('#bed_number option:selected').text();
		$(`${prefix}bed`).text(bed);

		// nurse
		let nurse = $('#room_attendant_id option:selected').text();
		if (nurse == '--Select--') {
			nurse = '';
		}
		$(`${prefix}nurse`).text(nurse);

		// attendent bed
		let a_bed = $('#bed_number_attend option:selected').text();
		if (a_bed == '--Select--') {
			a_bed = '';
		}
		$(`${prefix}a_bed`).text(a_bed);

		// package remarks
		let pkg_remark = $('#pkg_remark').val();
		$(`${prefix}p_remarks`).text(pkg_remark);

		// package remarks
		let room_remark = $('#room_remark').val();
		$(`${prefix}r_remarks`).text(room_remark);

		$('#bootstrapPopup_preview').modal({
			backdrop: 'static',
			keyboard: false
		});
	}

	//get bed number by room id
	$("#beds_room_id").change(function() {
		var roomValue = $('#beds_room_id').val();
		//    alert(roomValue);
		if (roomValue > 0) {
			$.ajax({
				url: "<?php echo base_url('admin/ajaxdata/get_available_beds_by_room') ?>",
				type: "get",
				dataType: "json",
				data: {
					room_id: roomValue,
					"<?php echo $this->security->get_csrf_token_name(); ?>": "<?php echo $this->security->get_csrf_hash(); ?>"
				},
				success: function(response) {
					if (response) {
						//console.log(response);
						$("#bed_number").html("<option value=''>--Select--</option>");
						$("#bed_number_attend").html("<option value=''>--Select--</option>");
						var arraylen = response.length;
						for (var i = 0; i < arraylen; i++) {
							var id = response[i]['id'];
							var bed_number = response[i]['bed_number'];
							$("#bed_number").append("<option value='" + id + "'>" + bed_number + "</option>");
							$("#bed_number_attend").append("<option value='" + id + "'>" + bed_number + "</option>");
						}
					} else {
						$("#bed_number").html("<option value=''>--Select--</option>");
						$("#bed_number_attend").html("<option value=''>--Select--</option>");
					}

				},
				error: function(jqXHR, textStatus, errorThrown) {
					console.log(textStatus, errorThrown);
				}
			});
		}
	});

	//get bed number by room id
	$("#search_floor_id").change(function() {
		var floorValue = $('#search_floor_id').val();
		var branchValue = $('#branch_id').val();
		// alert(floorValue);
		if (floorValue > 0) {
			$.ajax({
				url: "<?php echo base_url('admin/ajaxdata/get_rooms_with_bedsCount') ?>",
				type: "get",
				dataType: "json",
				data: {
					floor_id: floorValue,
					branch_id: branchValue,
					"<?php echo $this->security->get_csrf_token_name(); ?>": "<?php echo $this->security->get_csrf_hash(); ?>"
				},
				success: function(response) {
					if (response) {
						console.log(response);
						$("#beds_room_id").html("<option value=''>--Select--</option>");
						var arraylen = response.length;
						for (var i = 0; i < arraylen; i++) {
							var id = response[i]['id'];
							var room_type = response[i]['room_type'];
							var room_number = response[i]['room_number'];
							var total_beds = response[i]['total_beds'];
							$("#beds_room_id").append("<option value='" + id + "'>" + room_type + '-' + room_number + ' (Available beds' + total_beds + ")</option>");
						}
					} else {
						$("#beds_room_id").html("<option value=''>--Select--</option>");
					}

				},
				error: function(jqXHR, textStatus, errorThrown) {
					console.log(textStatus, errorThrown);
				}
			});
		}

	});

	$("#no_of_days").on('change input', function () {

		let startDate = $('#start_date').val();
		let days = parseInt($(this).val()) || 0;

		if (!startDate || days <= 0) {
			return;
		}

		// calculate end date (DB format)
		let endDate = moment(startDate, 'YYYY-MM-DD')
			.add(days - 1, 'days')
			.format('YYYY-MM-DD');

		$('#end_date').val(endDate);

		// ALSO update visible field (dd MMM yyyy)
		$('#end_date_format').val(
			moment(endDate, 'YYYY-MM-DD').format('DD MMM YYYY')
		);

		// keep start visible synced too (safe)
		$('#start_date_format').val(
			moment(startDate, 'YYYY-MM-DD').format('DD MMM YYYY')
		);

		setTimeout(() => {
			updateAmount();
		}, 500);
	});

	$("#package_price").on('keyup input', function() {

		// Remove everything except digits
		this.value = this.value.replace(/[^0-9]/g, '');

		setTimeout(() => {
			updateAmount();
		}, 500);
	});

	function updateAmount() {
		var package = $('#package_price').val() || 0;
		var no_of_days = $('#no_of_days').val() || 0;
		var total_amount = 0;

		if (Number(package) > 0 && Number(no_of_days) > 0) {
			total_amount = Number(package) * Number(no_of_days);
		}

		$('#total_package_amount').val(total_amount);
	}

	var otp_inputs = document.querySelectorAll(".otp__digit")
	var mykey = "0123456789".split("")

	otp_inputs.forEach((_) => {
		_.addEventListener("keyup", handle_next_input)
	});

	function handle_next_input(event) {
		let current = event.target
		let index = parseInt(current.classList[1].split("__")[2])
		current.value = event.key

		if (event.keyCode == 8 && index > 1) {
			current.previousElementSibling.focus()
		}

		if (index < 6 && mykey.indexOf("" + event.key + "") != -1) {
			var next = current.nextElementSibling;
			next.focus()
		}
	}

	$('#ipd_send_otp').on('click', function(e) {

		$.ajax({
			url: "<?= base_url('admin/patient/ipd_send_otp') ?>",
			type: "POST",
			dataType: "JSON",
			data: {
				id: "<?= $patient['patient_id'] ?>"
			},
			success: function(res) {
				if (res.status === true) {
					$('#otp_data').val(res.data);

					$('#bootstrapPopup_consent').modal({
						backdrop: 'static',
						keyboard: false
					});
					setTimeout(() => {
						$('.otp__field__1').focus();
					}, 600);
				} else {
					showError(res.message);
				}
			},
			error: function(xhr, status, error) {
				console.error('Request failed:', error);
				showError('Something Went Wrong!');
			}
		});
	});

	$('#ipd_otp_form').on('submit', function(e) {
		e.preventDefault();

		let isValid = true;
		let otp = "";
		$("input[name='otp[]']").each(function() {
			if ($(this).val() == "") {
				isValid = false;
			} else {
				otp += $(this).val();
			}
		});

		if (!isValid) {
			$('.otp-error').removeClass('d-none').addClass('d-block');
			return false;
		} else {
			$('.otp-error').addClass('d-none').removeClass('d-block');
		}

		$.ajax({
			url: $(this).attr('action'),
			type: "POST",
			dataType: "JSON",
			data: {
				otp: otp,
				otp_data: $('#otp_data').val()
			},
			success: function(res) {
				if (res.status === true) {
					Swal.fire({
						icon: 'success',
						title: 'OTP verified successfully',
						text: 'Do you want to recharge the wallet?',
						showCancelButton: true,
						confirmButtonText: 'Yes',
						cancelButtonText: 'No'
					}).then((result) => {

						$('#go_to_wallet').val(result.isConfirmed ? 1 : 0);

						setTimeout(() => {
							$('.multisteps-form__form').submit();
						}, 600);
					});

				} else {
					showError(res.message);
				}
			},
			error: function(xhr, status, error) {
				showError('Something Went Wrong!');
			}
		});

	});

	$('#confirm').on('click', function() {

		// $('#btn_next_second').addClass('d-none');
		// $('#ipd_send_otp').removeClass('d-none');

		// $('#bootstrapPopup_preview').modal('hide');

		// $('#ipd_send_otp').trigger('click');
		// return false; // uncomment for OTP verification


		// bypassed
		Swal.fire({
			icon: 'info',
			title: 'Do you want to recharge the wallet?',
			showCancelButton: true,
			confirmButtonText: 'Yes',
			cancelButtonText: 'No'
		}).then(function(result) {

			$('#go_to_wallet').val(result.isConfirmed ? 1 : 0);
			$(this).prop('disabled', true);
			$('.cancel-confirm').prop('disabled', true);

			setTimeout(() => {
				$('.multisteps-form__form').submit();
			}, 600);

			// $('#btn_next_second').addClass('d-none');
			// $('#ipd_send_otp').removeClass('d-none');
		});

	});

	$('.cancel-confirm').on('click', function() {
		$('#btn_next_second').removeClass('d-none');
		$('#ipd_send_otp').addClass('d-none');
	});
</script>