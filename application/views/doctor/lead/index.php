<style>
	.paymentForm .picture {
		width: 310px;
		aspect-ratio: 23 / 7;
		background: #ddd;
		display: flex;
		align-items: center;
		justify-content: center;
		color: #aaa;
		border: 2px dashed currentcolor;
		cursor: pointer;
		font-family: sans-serif;
		transition: color 300ms ease-in-out, background 300ms ease-in-out;
		outline: none;
		overflow: hidden;
	}
</style>

<h5 class="font-20 mb-1">Add New Request</h5>
<!--Form to save data-->
<?php echo form_open_multipart('doctor/lead/index', array("class" => "form-horizontal paymentForm")); ?>
<!-- Main Content Area -->
<div class="main-content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12 col-lg-6">
				<div class="card">
					<div class="card-body">
						<div class="rating-header">
							<h5>Personal Details</h5>
						</div>
						<div class="row mt-3">
							<div class="col-md-12">
								<label for="contact_number" class="control-label">Contact Number<span class="text-danger">*</span></label>
								<input type="number" name="contact_number" value="<?php echo ($this->input->post('contact_number') ? $this->input->post('contact_number') : ''); ?>" class="form-control" id="lead_contact_number" autocomplete="off" maxlength="10" oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" required>
								<span class="error_input" id="phone_error"></span>
							</div>
							<div class="col-md-12 mt-3">
								<label for="alternate_number" class="control-label">Alternate Number</label>
								<input type="number" name="alternate_number" value="<?php echo ($this->input->post('alternate_number') ? $this->input->post('alternate_number') : ''); ?>" class="form-control" id="alternate_contact_number" oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" maxlength="10">
							</div>
						</div>
						<div class="row mt-3">
							<div class="col-md-12">
								<label for="full_name" class="control-label">Full Name <span class="text-danger">*</span></label>
								<input type="text" name="full_name" value="<?php echo ($this->input->post('full_name') ? $this->input->post('full_name') : ''); ?>" class="form-control" id="full_name" required>
							</div>
						</div>
						<div class="row mt-3">
							<div class="col-md-4">
								<label for="gender" class="control-label">Prents</label>
								<select class="form-control" id="parent_prefix" name="parent_prefix">
									<option value="S/O">S/O</option>
									<option value="D/O">D/O</option>
									<option value="W/O">W/O</option>
									<option value="C/O">C/O</option>
									<option value="F/O">F/O</option>
								</select>
							</div>
							<div class="col-md-8">
								<label for="parent_name" class="control-label"></label>
								<input type="text" name="parent_name" value="<?php echo ($this->input->post('parent_name') ? $this->input->post('parent_name') : ''); ?>" class="form-control mt-2" id="parent_name" placeholder="Parent Name">
							</div>
						</div>
						<div class="row mt-3">
							<div class="col-md-6">
								<label for="gender" class="control-label">Gender <span class="text-danger">*</span></label>
								<select name="gender" id="gender" class="form-control" required>
									<option value="">--Select--</option>
									<option value="male">Male</option>
									<option value="female">Female</option>
								</select>
							</div>
							<div class="col-md-6">
								<label for="patient_age" class="control-label">Age</label>
								<input type="text" name="patient_age" value="<?php echo ($this->input->post('patient_age') ? $this->input->post('patient_age') : ''); ?>" class="form-control" id="patient_age">
							</div>
						</div>

						<div class="row mt-3">
							<div class="col-md-12">
								<label for="address" class="control-label">Address</label>
								<input type="text" name="address" rows="2" value="<?php echo ($this->input->post('address') ? $this->input->post('address') : ''); ?>" class="form-control" id="address">
							</div>
						</div>

						<?php /*
						<div class="row mt-3">
							<div class="col-md-12">
								<label for="days" class="control-label">Approximate Stay Days</label>
								<input type="number" name="no_of_days" class="form-control" id="days">
							</div>
						</div>

						<div class="row mt-3">
							<div class="col-md-12">
								<label for="payment_amount" class="control-label">Approximate Payment Amount</label>
								<input type="number" name="payment_amount" class="form-control" id="payment_amount">
							</div>
						</div>

						<div class="row mt-3">
							<div class="col-md-12">
								<label for="price" class="control-label">Payment Image</label>
								<label class="picture control-label" for="picture__input" tabindex="0">
									<span class="picture__image">Choose Payment Image If Any</span>
								</label>
								<input type="file" name="payment_image" accept="image/*" style="display: none;" id="picture__input">
							</div>
						</div> */ ?>

					</div>
				</div>
			</div>
			<div class="col-12 col-lg-6">
				<div class="card">
					<div class="card-body">
						<div class="rating-header">
							<h5>Appointment Details</h5>
						</div>
						<div class="row">
							<div class="col-md-12 mt-3">
								<label for="appointment_state" class="control-label">State <span class="text-danger">*</span></label>
								<?php
								$stateArr = $this->CI->Registration_model->get_all_india_states();
								?>
								<select name="appointment_state" id="appointment_state_name" class="form-control select_search" required>
									<option value="">--Select--</option>
									<?php
									for ($i = 0; $i < count($stateArr); $i++) {
									?>
										<option value="<?= $stateArr[$i]['name'] ?>" data-id="<?= $stateArr[$i]['id'] ?>"><?= $stateArr[$i]['name'] ?></option>
									<?php
									}
									?>
								</select>
							</div>
							<div class="col-md-12 mt-3">
								<label for="branch_id" class="control-label">Clinic <span class="text-danger">*</span></label>
								<?php
								$this->CI->load->model('Branch_model');
								$clinicBranchArr = $this->CI->Branch_model->get_all_clinic_branch();
								?>
								<select name="branch_id" id="clinic_branch_id" class="form-control select_search" required>
									<option value="">--Select--</option>
									<?php
									for ($i = 0; $i < count($clinicBranchArr); $i++) {
									?>
										<option value="<?= $clinicBranchArr[$i]['id'] ?>"><?= $clinicBranchArr[$i]['name'] ?></option>
									<?php
									}
									?>
								</select>
							</div>
							<div class="col-md-12 mt-3">
								<label for="health_card_type" class="control-label">Health Card Type</label>
								<select class="form-control" id="health_card_type" name="health_card_type">
									<option value="">Select</option>
									<option value="NORMAL">Normal OPD</option>
									<option value="CGHS">CGHS</option>
									<option value="CAPF">CAPF</option>
									<option value="DGHS">DGHS</option>
									<option value="NDMC">NDMC</option>
									<option value="RGHS">RGHS</option>
									<option value="DDA">DDA</option>
									<option value="CBSE">CBSE</option>
									<option value="ECHS">ECHS</option>
									<option value="DJB">DJB</option>
								</select>
							</div>
						</div>
						<div class="row">
							<div class="col-md-12 mt-3" id="health_card_subtype" style="display:none">
								<label for="health_card_subtype" class="control-label">Card Sub Type </label>
								<select class="form-control" id="health_card_subtype" name="health_card_subtype">
									<option value="IN-Service">In-Service</option>
									<option value="Pensioner">Pensioner</option>
									<option value="Autonomous">Autonomous</option>
								</select>
							</div>
							<div class="col-md-12  mt-3" id="health_card_number" style="display:none">
								<label for="health_card_number" class="control-label">Health Card Number</label>
								<input type="text" name="health_card_number" value="" class="form-control" autocomplete="off" id="health_card_number">
							</div>
						</div>
						<div class="row">
							<div class="col-md-12  mt-3">
								<label for="appointment_date" class="control-label">Approximate Visit Date <span class="text-danger">*</span></label>
								<input type="text" name="appointment_date" value="" class="form-control-static datepicker" autocomplete="off" id="appointment_date" readonly required>
							</div>
						</div>
						<div class="row mt-3">
							<div class="col-md-12">
								<label for="remark" class="control-label">Source of Reference <span class="text-danger">*</span></label>
								<select class="form-control" id="source_of_reference" name="source_of_reference" required>
									<option value="">-- Select --</option>
									<option value="Referred by OPD Clinic">Referred by OPD Clinic</option>
									<option value="Referred by Camp (Shuddhi-Yatra)">Referred by Camp (Shuddhi-Yatra)</option>
								</select>
							</div>

							<div class="col-md-12 mt-3">
								<label for="remark" class="control-label">Description</label>
								<!-- <input type="text" name="remark" rows="2" value="<?php //echo ($this->input->post('remark') ? $this->input->post('remark') : ''); 
																						?>" class="form-control" id="remark"> </div> -->
								<textarea name="remark" rows="4" cols="40" class="form-control" id="remark"><?php echo ($this->input->post('remark') ? $this->input->post('remark') : ''); ?></textarea>
							</div>
							<div class="col-md-8 mt-3">
								<button type="submit" id="leadSubmit" class="btn btn-success text-light">Save</button>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<?php echo form_close(); ?>
	<!--End of Form to save data//-->
	<!--JQuery-->
	<script>
		$('.select_search').select2();

		$(".datepicker").datepicker({
			dateFormat: 'dd-mm-yy',
			changeYear: true,
			//changeMonth: true,
			minDate: 0,
			showOn: 'button',
			buttonText: 'Show Date',
			buttonImageOnly: true,
			buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
		});

		$("#appointment_state_name").change(function() {
			var valueSelected = this.value;
			$.ajax({
				url: "<?php echo base_url('doctor/ajaxdata/get_state_clinic_branch') ?>",
				type: "get",
				dataType: "json",
				data: {
					state_name: valueSelected,
					"<?php echo $this->security->get_csrf_token_name(); ?>": "<?php echo $this->security->get_csrf_hash(); ?>"
				},
				success: function(response) {
					if (response) {
						$("#clinic_branch_id").html("<option value=''>--Select--</option>");
						var arraylen = response.length;
						for (var i = 0; i < arraylen; i++) {
							var id = response[i]['id'];
							var name = response[i]['name'];
							$("#clinic_branch_id").append("<option value='" + id + "'>" + name + "</option>");
						}
					} else {
						$("#clinic_branch_id").html("<option value=''>--Select--</option>");
					}

				},
				error: function(jqXHR, textStatus, errorThrown) {
					console.log(textStatus, errorThrown);
				}
			});
		});

		$('#leadSubmit').click(function(e) {
			const value = $.trim($('#lead_contact_number').val()); // get value from input
			const mobileRegex = /^[6-9][0-9]{9}$/; // 10 digits + start 6-9
			// Check length first
			if (value.length < 10) {
				e.preventDefault();
				$('#phone_error').text('Number must be 10 digits');
				return false;
			}
			// Check format
			if (!mobileRegex.test(value)) {
				e.preventDefault();
				$('#phone_error').text('Invalid mobile number');
				return false;
			}
			// If everything is OK
			$('#phone_error').text('');
			return true;
		});

		$('#picture__input').on('change', function() {
			const fileName = this.files.length ? this.files[0].name : 'Choose Payment Image If Any';

			$('.picture__image').text(fileName);
		});
	</script>