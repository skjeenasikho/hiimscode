<h5 class="font-20 mb-1">Book Video Consultation</h5>

<div class="form-group">
	<div class="panel-group mb-50" id="accordion" role="tablist" aria-multiselectable="true">
		<div class="panel panel-default">
			<div class="panel-heading" role="tab" id="headingOne">
				<h4 class="panel-title">
					<a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
						<i class="more-less fa fa-plus"></i>Last Visit Details
					</a>
				</h4>
			</div>
			<div id="collapseOne" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
				<div class="panel-body">
					<div class="form-group">
						<?php
						$this->CI->load->model('Video_model');
						$revPatientArr = $this->CI->Video_model->get_agent_prebooking_video(['phone' => $leadData['contact_number']]);
						if (!empty($revPatientArr)) {
						?>
							<table class="table table-striped table-bordered">
								<tr>
									<th>Doctor</th>
									<th>Appointment Date</th>
									<th>Time</th>
									<th>Diagnosis</th>
									<th>Status</th>
								</tr>
								<?php
								foreach ($revPatientArr as $c) {
									// echo "<PRE>"; print_r($c);
								?>
									<tr>
										<td><?php
											$this->CI->load->model('Doctor_model');
											$dataArr = $this->CI->Doctor_model->get_doctor($c['doctor_id']);
											echo $dataArr['name']; ?>
										</td>
										<td><?php echo (isset($c['date_app']) && !empty($c['date_app'])) ?  date("d-m-Y", strtotime($c['date_app'])) : ''; ?></td>
										<td><?php echo $c['time_slot']; ?></td>
										<td><?php echo $c['diagnosis']; ?></td>
										<td>
											<?php if ($c['video_status'] == 'assigned') {
												echo 'Assigned';
											} else if ($c['video_status'] == 'inprogress') {
												echo "In-progress";
											} else if ($c['video_status'] == 'closed') {
												echo "Closed";
											} else {
												echo "Open";
											}  ?>
										</td>
									</tr>
								<?php } ?>
							</table>
						<?php } else {
							echo "No record found";
						} ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<?php if (in_array($leadData['video_status'], ['open', 'inprogress'])) {
	echo "Patient has one open Video Consutation" ?>
	<a href="<?php echo site_url('team/vopd/detail/' . $leadData['id']); ?>" id="revisit_patient" target="_blank" class="btn btn-info mb-3">CLICK HERE</a>

<?php
}
if (in_array($leadData['video_status'], ['open', 'inprogress', 'assigned', 'closed'])) {
?>
	<!--Form to save data-->
	<?php $branchId = $this->session->userdata('login_branch');
	?>
	<?php echo form_open_multipart('team/vopd/store', array("class" => "form-horizontal")); ?>
	<input type="hidden" name="patient_id" value="<?php echo $leadData['id']; ?>" class="form-control" id="patient_id">
	<input type="hidden" name="uhid" value="<?php echo $leadData['uhid']; ?>" class="form-control" id="uhi">
	<div class="card">
		<div class="card-body">
			<div class="form-group">
				<div class="row mb-2">
					<div class="col-md-3">
						<label for="contact_number" class="control-label">Contact Number <span class="text-danger">*</span></label>
						<input type="number" name="contact_number" value="<?php echo ($this->input->post('contact_number') ? $this->input->post('contact_number')  : $leadData['contact_number']); ?>" class="form-control" id="register_contact_numbers" data-type='booking' required>
						<span class="error_input" id="phone_error"></span>
					</div>
					<div class="col-md-3">
						<label for="email_address" class="control-label">Email Address</label>
						<input type="email" name="email_address" value="<?php echo ($this->input->post('email_address') ? $this->input->post('email_address') : $leadData['email_address']); ?>" class="form-control" id="email_address">
					</div>
					<div class="col-md-6">
						<label for="whatsapp_number" class="control-label d-block text-center">Whatsapp No</label>
						<div class="row">
							<div class="col-md-5">
								<input name="same_as_contact" id="same_as_contact" class="same_as_contact" type="checkbox" value="same_as_contact" /> Same As contact Number
							</div>
							<div class="col-md-7">
								<input type="number" name="whatsapp_no" value="<?php echo ($this->input->post('whatsapp_no') ? $this->input->post('whatsapp_no') : $leadData['whatsapp_no']); ?>" class="form-control" id="register_whatsapp_number">
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="form-group">
				<div class="row">
					<div class="col-md-6">
						<label for="Patient" class="control-label">Patient Name <span class="text-danger">*</span></label>
						<div class="row">
							<div class="col-md-9">
								<input type="text" name="patient" value="<?php echo ($this->input->post('patient') ? $this->input->post('patient') : $leadData['patient']); ?>" class="form-control" id="patient" required>
							</div>
						</div>
					</div>
					<div class="col-md-3">
						<label for="parent_name" class="control-label">Father's/Husband's Name <span class="text-danger">*</span></label>
						<input type="text" name="parent_name" value="<?php echo ($this->input->post('parent_name') ? $this->input->post('parent_name') : $leadData['parent_name']); ?>" class="form-control" id="parent_name" required>
					</div>
					<div class="col-md-3">Blood Group
						<label for="blood_group" class="control-label">Blood Group <span class="text-danger"></span></label>
						<select name="blood_group" id="blood_group" class="form-control">
							<option value="">--Select--</option>
							<option value="A+">A+</option>
							<option value="A-">A-</option>
							<option value="B+">B+</option>
							<option value="B-">B-</option>
							<option value="O+">O+</option>
							<option value="O-">O-</option>
							<option value="AB+">AB+</option>
							<option value="AB-">AB-</option>
						</select>
					</div>
				</div>
			</div>

			<div class="form-group">
				<div class="row">
					<div class="col-md-3">
						<label for="gender" class="control-label">Gender <span class="text-danger">*</span></label>
						<select name="gender" id="gender" class="form-control" required>
							<option value="">--Select--</option>
							<option value="Male" <?php if ($leadData['gender'] == 'Male') echo "selected"; ?>>Male</option>
							<option value="Female" <?php if ($leadData['gender'] == 'Female') echo "selected"; ?>>Female</option>
						</select>
					</div>
					<div class="col-md-3">
						<label for="patient_age" class="control-label">Age <span class="text-danger">*</span></label>
						<input type="text" name="patient_age" value="<?php echo ($this->input->post('patient_age') ? $this->input->post('patient_age') : $leadData['age']); ?>" class="form-control" id="patient_age" required>
					</div>
					<div class="col-md-3">
						<label for="pin_code" class="control-label">Pin Code <span class="text-danger">*</span></label>
						<input type="text" name="pin_code" value="<?php echo ($this->input->post('pin_code') ? $this->input->post('pin_code') : $leadData['pin_code']); ?>" class="form-control" id="pin_code" required>
					</div>
					<div class="col-md-3">
						<label for="country" class="control-label">Country <span class="text-danger">*</span></label>
						<?php
						$this->CI->load->model('Registration_model');
						$countryArr = $this->CI->Registration_model->get_all_country();
						?>
						<select name="country" id="patient_country" class="form-control" required>
							<option value="">--Select--</option>
							<?php
							for ($i = 0; $i < count($countryArr); $i++) {
							?>
								<option value="<?= $countryArr[$i]['country'] ?>" data-id="<?= $countryArr[$i]['id'] ?>" <?php if ($countryArr[$i]['country'] == 'India') {
																																echo "selected";
																															} ?>><?= $countryArr[$i]['country'] ?></option>
							<?php
							}
							?>
						</select>
					</div>
				</div>
			</div>

			<div class="form-group">
				<div class="row">
					<div class="col-md-3" id="patient_state_section">
						<label for="state" class="control-label">State <span class="text-danger">*</span></label>
						<?php
						$stateArr = $this->CI->Registration_model->get_all_india_states();
						?>
						<select name="state" id="patient_state" class="form-control" required>
							<option value="">--Select--</option>
							<?php
							for ($i = 0; $i < count($stateArr); $i++) {
							?>
								<option value="<?= $stateArr[$i]['name'] ?>" data-id="<?= $stateArr[$i]['id'] ?>" <?php if ($stateArr[$i]['name'] == $leadData['state']) echo "selected"; ?>><?= $stateArr[$i]['name'] ?></option>
							<?php
							}
							?>
						</select>
					</div>
					<div class="col-md-3">
						<label for="city" class="control-label">City <span class="text-danger">*</span></label>
						<select name="city" id="patient_city" class="form-control" required>
							<option value="<?= $leadData['city'] ?>"><?= $leadData['city'] ?></option>
						</select>
					</div>
					<div class="col-md-3">
						<label for="tehsil" class="control-label">Tehsil <span class="text-danger">*</span></label>
						<select name="tehsil" id="patient_tehsil" class="form-control" required>
							<option value="<?= $leadData['tehsil'] ?>"><?= $leadData['tehsil'] ?></option>
						</select>
					</div>
					<div class="col-md-3">
						<label for="area" class="control-label">Area <span class="text-danger">*</span></label>
						<select name="area" id="patient_area" class="form-control" required>
							<?php $areaArr = $this->CI->Registration_model->get_area_by_pincode($leadData['pin_code']); ?>
							<option value="">--Select--</option>
							<?php for ($i = 0; $i < count($areaArr); $i++) {
							?>
								<option value="<?= $areaArr[$i]['id'] ?>" data-id="<?= $areaArr[$i]['name'] ?>" <?php if ($leadData['area_id'] == $areaArr[$i]['id']) echo "selected"; ?>><?= $areaArr[$i]['name'] ?></option>
							<?php } ?>
						</select>
					</div>
				</div>
			</div>

			<div class="form-group">
				<div class="row">
					<div class="col-md-3">
						<label for="address" class="control-label">Address <span class="text-danger">*</span></label>
						<input type="text" name="address" value="<?php echo ($this->input->post('address') ? $this->input->post('address') : $leadData['address']); ?>" class="form-control" id="address" required>
					</div>
					<div class="col-md-3">
						<label for="marital_status" class="control-label">Marital Status <span class="text-danger">*</span></label>
						<select name="marital_status" id="marital_status" class="form-control" required>
							<option value="">--Select--</option>
							<option value="Single" <?php if ($leadData['marital_status'] == 'Single') echo "selected";  ?>>Single</option>
							<option value="Married" <?php if ($leadData['marital_status'] == 'Married') echo "selected";  ?>>Married</option>
							<option value="Other" <?php if ($leadData['marital_status'] == 'Other') echo "selected";  ?>>Other</option>
						</select>
					</div>
					<div class="col-md-6">
						<div class="form-group">
							<label for="Remarks" class="control-label">Addiction</label>
							<div class="form_checkbox"> <?php $addiction = []; //unserialize($leadData['addiction']); 
														?>
								<input name="addiction[]" id="ad_Checkbox1" class="ads_Checkbox" type="checkbox" value="Alcohol" <?php if (in_array('Alcohol', $addiction)) echo 'checked'; ?>> Alcohol
								<input name="addiction[]" id="ad_Checkbox2" class="ads_Checkbox" type="checkbox" value="Smoking" <?php if (in_array('Smoking', $addiction)) echo 'checked'; ?>> Smoking
								<input name="addiction[]" id="ad_Checkbox3" class="ads_Checkbox" type="checkbox" value="Tobacco" <?php if (in_array('Tobacco', $addiction)) echo 'checked'; ?>> Tobacco
								<input name="addiction[]" id="ad_Checkbox4" class="ads_Checkbox" type="checkbox" value="Drugs" <?php if (in_array('Drugs', $addiction)) echo 'checked'; ?>> Drugs
								<input name="addiction[]" id="ad_Checkbox5" class="ads_Checkbox" type="checkbox" value="Other" <?php if (in_array('Other', $addiction)) echo 'checked'; ?>> Other
							</div>
						</div>
					</div>

				</div>
			</div>

			<div class="form-group mt-3">
				<div class="form-group">
					<div class="row">
						<div class="col-md-3">
							<label for="patient_diagnosis" class="control-label">Diagnosis <span class="text-danger">*</span></label>
							<?php
							$this->CI->load->model('Diagnosis_model');
							$diagnosisArr = $this->CI->Diagnosis_model->get_diagnosis_list();
							?>
							<select name="patient_diagnosis" id="patient_diagnosis" class="form-control" required>
								<option value="">--Select--</option>
								<?php
								for ($i = 0; $i < count($diagnosisArr); $i++) {
								?>
									<option value="<?= $diagnosisArr[$i]['name'] ?>"><?= $diagnosisArr[$i]['name'] ?></option>
								<?php
								}
								?>
							</select>
							<input type="text" name="diagnosis_other" id="diagnosis_other" value="" class="form-control my-2" placeholder="Diagnosis" style="display:none;">
						</div>
						<div class="col-md-9">
							<label for="Remarks" class="control-label">Remarks</label>
							<textarea name="remarks" class="form-control" id="remarks"><?php echo ($this->input->post('remarks') ? $this->input->post('remarks') : ''); ?></textarea>
						</div>
					</div>
				</div>
			</div>

			<div class="form-group" id="preBookingAmount">
				<div class="row mt-5">
					<div class="col-md-3">
						<table class="table table-striped table-sm table-bordered">
							<thead>
								<tr>
									<th>Standard Rates</th>
								</tr>
							</thead>
							<tbody id="expertsectioninfo">
								<tr>
									<td class="pt-3">
										<small><b>INDIA</b> (Doctor: ₹<?php echo ($fees['indian_doctor'] ? $fees['indian_doctor'] : ''); ?>, Guru Manish ji : ₹<?php echo ($fees['indian_guru'] ? $fees['indian_guru'] : ''); ?>)</small><br>
										<small><b>Out Of INDIA</b> (Doctor: $<?php echo ($fees['forner_doctor'] ? $fees['forner_doctor'] : ''); ?>, Guru Manish ji : $<?php echo ($fees['forner_guru'] ? $fees['forner_guru'] : ''); ?>)</small><br>
									</td>
								</tr>
							</tbody>
						</table>
					</div>
					<div class="col-md-3">
						<table class="table table-striped table-sm table-bordered">
							<thead>
								<tr>
									<th>Choose Expert</th>
								</tr>
							</thead>
							<tbody id="expertsection">
								<tr>
									<td>
										<div class="input required">
											<select name="expert" class="form-control" id="expert" required="required">
												<option value="">--SELECT--</option>
												<option value="<?php echo $fees['indian_guru'] ?? ''; ?>">Guru Manish Ji</option>
												<option value="<?php echo $fees['indian_doctor'] ?? ''; ?>">Senior Doctor</option>
											</select>
										</div>
									</td>
								</tr>
							</tbody>
						</table>
					</div>
					<div class="col-md-3">
						<table class="table table-striped table-sm table-bordered">
							<thead>
								<tr>
									<th>Amount Type</th>
								</tr>
							</thead>
							<tbody id="amountsection">
								<tr>
									<td class="pt-3">
										<div class="required">
											<input type="hidden" name="amountselection" value="">
											<label for="amountselection-standard">
												<input type="radio" name="amountselection" value="standard" id="amountselection-standard" checked="checked" required="required" class="">Standard
											</label>
											<label for="amountselection-custom">
												<input type="radio" name="amountselection" value="custom" id="amountselection-custom" required="required" class="">Custom
											</label>
										</div>
									</td>
								</tr>
							</tbody>
						</table>
					</div>
					<div class="col-md-3">
						<table class="table table-striped table-sm table-bordered" id="amountsectiontable" style="display:none">
							<thead>
								<tr>
									<th>Amount in <span id="currencyselection">₹</span> </th>
								</tr>
							</thead>
							<tbody id="amountfield">
								<tr>
									<td>
										<div class="input text"><input type="text" name="amount" class="form-control" id="amount"></div>
									</td>
								</tr>
							</tbody>
						</table>
					</div>
				</div>
			</div>

			<div class="form-group">
				<div class="col-sm-offset-4 col-sm-8">
					<button type="submit" class="btn btn-success">Save</button>
				</div>
			</div>
		</div>
	</div>
	<?php echo form_close(); ?>
<?php } ?>
<!--End of Form to save data//-->
<!--JQuery-->
<script>
	$('input[type=radio][name=amountselection]').change(function(e) {

		var valueSelected = this.value;

		if (valueSelected == 'custom') {
			$("#amountsectiontable").show();
			$("#amount").attr('required', true);
		} else {
			$("#amountsectiontable").hide();
			$("#amount").attr('required', false);

		}
	});
	$('#same_as_contact').change(function(e) {
		if (e.target.checked) {
			$('#register_whatsapp_number').val('');
			$('#register_whatsapp_number').val($('#register_contact_number').val());
			$('#register_whatsapp_number').attr('disabled', true);
		} else {
			$('#register_whatsapp_number').attr('disabled', false);
		}
	});
</script>