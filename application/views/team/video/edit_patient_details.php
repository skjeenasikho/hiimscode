<!-- <h5 class="font-20 mb-1">Edit Patient Details</h5> -->
<!-- history end -->
<!--Form to save data-->
<?php
// print('<pre>');
// print_r($prebooking);
// print('</pre>');
?>
<?php $branchId = $this->session->userdata('login_branch');  ?>
<div class="row mb-1">
	<div class="col-md-6">
		<h5 class="font-20 "><?php echo str_replace('_', ' ', 'Edit Patient Details'); ?></h5>
	</div>
	<div class="col-md-6 text-right">
		<a href="<?php echo site_url('team/vopd/create?no='.$prebooking['contact_number']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
	</div>
</div>
<?php echo form_open_multipart('team/vopd/update_patient_detail', array("class" => "form-horizontal")); ?>
<input type="hidden" name="patient_id" value="<?php echo $prebooking['id']; ?>">
<div class="card">
	<div class="card-body">
		<style>
			.clinic-list {

				margin-top: 40px;
				max-height: 300px;
				overflow: auto;
				display: none;
			}

			.history-list {
				max-height: 300px;
				overflow: auto;
			}

			.card-color {

				border: 2px solid #c7c7c7;
				border-radius: 10px;
				padding-bottom: 10px;
				margin-top: 5px;

			}

			table.table.table-striped.table-sm.table-bordered {
				min-height: 109px;
			}
		</style>

		<div class="row">
			<div class="col-lg-6 card-color">
				<div class="row">
					<div class="col-lg-6">
						<label for="contact_number" class="control-label">Contact Number <span class="text-danger">*</span></label>
						<input type="number" name="contact_number" value="<?php echo ($prebooking['contact_number'] ? $prebooking['contact_number'] : ''); ?>" class="form-control" id="contactNumber" data-type='booking' required>
						<span class="error_input" id="phone_error"></span>

					</div>

					<div class="col-lg-6">
						<label for="Patient" class="control-label">Patient Name <span class="text-danger">*</span></label>
						<div class="row">
							<div class="col-lg-4">
								<select name="prefix" id="prefix" class="form-control" required>
									<option value="Mr" <?php if($prebooking['prefix'] == 'Mr') { echo "selected"; } ?>>Mr</option>
									<option value="Mrs" <?php if($prebooking['prefix'] == 'Mrs') { echo "selected"; } ?>>Mrs</option>
									<option value="Ms" <?php if($prebooking['prefix'] == 'Ms') { echo "selected"; } ?>>Ms.</option>
									<option value="Master" <?php if($prebooking['prefix'] == 'Master') { echo "selected"; } ?>>Master</option>
									<option value="Baby" <?php if($prebooking['prefix'] == 'Baby') { echo "selected"; } ?>>Baby</option>
								</select>
							</div>
							<div class="col-lg-8">
								<input type="text" name="patient" value="<?php echo isset($prebooking['patient'])  ? str_replace(array('Mr', 'Mrs', 'Ms', 'Master', 'Baby', ' '), '', $prebooking['patient']) : ''; ?>" class="form-control" id="patient">
							</div>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-lg-6">
						Whatsapp No (Same As contact Number)
						<input name="same_as_contact" id="same_as_contact" class="same_as_contact" type="checkbox" value="same_as_contact" <?php echo isset($prebooking['whatsapp_no']) && !empty($prebooking['whatsapp_no']) ? 'checked' : ''; ?> />
						<input type="number" name="whatsapp_no" value="<?php echo isset($prebooking['whatsapp_no'])  ? $prebooking['whatsapp_no'] : ''; ?>" class="form-control" id="register_whatsapp_number">
					</div>

					<div class="col-lg-6">
						<label for="alternate_number" class="control-label">Alternate Number</label>
						<input type="number" name="alternate_number" value="<?php echo isset($prebooking['alternate_number']) ? $prebooking['alternate_number'] : ''; ?>" class="form-control" id="alternate_number">
						<span class="error_input" id="phone_error"></span>

					</div>
					<div class="col-lg-6">
						<label for="pin_code" class="control-label ">Pin Code <span class="text-danger">*</span></label>
						<input type="text" name="pin_code" value="<?php echo isset($prebooking['pin_code'])  ? $prebooking['pin_code'] : ''; ?>" class="form-control dy-pincode" id="pin_code" required>

					</div>
				</div>
				<div class="row">

					<div class="col-lg-6">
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
					<div class="col-lg-6">
						<label for="state" class="control-label">State <span class="text-danger">*</span></label>
						<?php
						$stateArr = $this->CI->Registration_model->get_all_india_states();
						?>
						<select name="state" id="patient_state" class="form-control" required>
							<option value="">--Select--</option>
							<?php
							for ($i = 0; $i < count($stateArr); $i++) {
							?>
								<option value="<?= $stateArr[$i]['name'] ?>" data-id="<?= $stateArr[$i]['id'] ?>" <?php echo isset($prebooking['state'])  && $prebooking['state'] == $stateArr[$i]['name'] ? 'selected' : ''; ?>><?= $stateArr[$i]['name'] ?></option>
							<?php
							}
							?>
						</select>

					</div>
				</div>
				<div class="row">

					<div class="col-lg-6">
						<label for="city" class="control-label">City <span class="text-danger">*</span></label>
						<select name="city" id="patient_city" class="form-control" required>

							<?php if (isset($prebooking['city']) &&  !empty($prebooking['city'])) { ?>
								<option value="<?= $prebooking['city'] ?>"><?= $prebooking['city'] ?></option>
							<?php } else { ?>
								<option value="">--Select--</option>
							<?php } ?>

						</select>
					</div>
					<div class="col-lg-6">
						<label for="tehsil" class="control-label">Tehsil <span class="text-danger">*</span></label>
						<select name="tehsil" id="patient_tehsil" class="form-control" required>
							<?php if (isset($prebooking['tehsil']) &&  !empty($prebooking['tehsil'])) { ?>
								<option value="<?= $prebooking['tehsil'] ?>"><?= $prebooking['tehsil'] ?></option>
							<?php } else { ?>
								<option value="">--Select--</option>
							<?php } ?>
						</select>

					</div>
				</div>
				<div class="row">

					<div class="col-lg-6">
						<label for="area" class="control-label">Area <span class="text-danger">*</span></label>
						<select name="area" id="patient_area" class="form-control" required>
							<?php if (isset($prebooking['area']) &&  !empty($prebooking['area'])) { ?>
								<option value="<?= $prebooking['area_id'] ?>"><?= $prebooking['area'] ?></option>
							<?php } else { ?>
								<option value="">--Select--</option>
							<?php } ?>
						</select>
					</div>
					<div class="col-lg-6">
						<label for="landmark" class="control-label">Landmark</label>
						<input type="text" name="landmark" value="<?php echo isset($prebooking) ? $prebooking['landmark'] : ''; ?>" class="form-control" id="landmark">
					</div>
				</div>
				<div class="row">
					<div class="col-lg-12">

						<div class="form-group">
							<label for="Remarks" class="control-label">Addiction</label>
							<div class="form_checkbox">
                <?php
                  $addiction=unserialize($prebooking['addiction']);
                  // print_r($prebooking);
                  if($prebooking['addiction'] != "" || $prebooking['addiction'] != "N;") {

                ?>
								<input name="addiction[]" id="ad_Checkbox1" class="ads_Checkbox" type="checkbox" value="Alcohol" <?php if(in_array("Alcohol" ,$addiction)){ echo "checked";} ?> /> Alcohol
								<input name="addiction[]" id="ad_Checkbox2" class="ads_Checkbox" type="checkbox" value="Smoking" <?php if(in_array("Smoking" ,$addiction)){ echo "checked";} ?> /> Smoking
								<input name="addiction[]" id="ad_Checkbox3" class="ads_Checkbox" type="checkbox" value="Tobacco" <?php if(in_array("Tobacco" ,$addiction)){ echo "checked";} ?> /> Tobacco
								<input name="addiction[]" id="ad_Checkbox4" class="ads_Checkbox" type="checkbox" value="Drugs" <?php if(in_array("Drugs" ,$addiction)){ echo "checked";} ?> /> Drugs
								<input name="addiction[]" id="ad_Checkbox5" class="ads_Checkbox" type="checkbox" value="Other" <?php if(in_array("Other" ,$addiction)){ echo "checked";} ?> /> Other
                <?php
              } else { ?>
                <input name="addiction[]" id="ad_Checkbox1" class="ads_Checkbox" type="checkbox" value="Alcohol" /> Alcohol
								<input name="addiction[]" id="ad_Checkbox2" class="ads_Checkbox" type="checkbox" value="Smoking" /> Smoking
								<input name="addiction[]" id="ad_Checkbox3" class="ads_Checkbox" type="checkbox" value="Tobacco" /> Tobacco
								<input name="addiction[]" id="ad_Checkbox4" class="ads_Checkbox" type="checkbox" value="Drugs" /> Drugs
								<input name="addiction[]" id="ad_Checkbox5" class="ads_Checkbox" type="checkbox" value="Other" /> Other
              <?php
              }
                ?>
							</div>
						</div>
					</div>

				</div>
				<div class="row">
					<div class="col-lg-12">

						<label for="Remarks" class="control-label">Remark</label>
						<textarea name="remark" class="form-control" id="remark"><?php echo ($prebooking['remark'] ? $prebooking['remark'] : ''); ?></textarea>
					</div>

				</div>
			</div>
			<div class="col-lg-6 card-color">
				<div class="row">
					<div class="col-lg-12">
						<label for="parent_name" class="control-label">Agent Name </label>
						<!-- <input type="text" name="current_user_id" value="<?php //echo $this->session->userdata('id');
																				?>"> -->
						<input type="text" name="" readonly value="<?php echo  $this->session->userdata('name') ?>" class="form-control" id="">
						<?php //echo $this->session->userdata('id');
						?>
					</div>

				</div>
				<div class="row">
					<div class="col-lg-6">
						<label for="blood_group" class="control-label">Blood Group <span class="text-danger"></span></label>
						<select name="blood_group" id="blood_group" class="form-control">
							<option value="">--Select--</option>
							<option value="A+" <?php echo isset($prebooking['blood_group'])  && $prebooking['blood_group'] == 'A+' ? 'selected' : ''; ?>>A+</option>
							<option value="A-" <?php echo isset($prebooking['blood_group'])  && $prebooking['blood_group'] == 'A-' ? 'selected' : ''; ?>>A-</option>
							<option value="B+" <?php echo isset($prebooking['blood_group'])  && $prebooking['blood_group'] == 'B+' ? 'selected' : ''; ?>>B+</option>
							<option value="B-" <?php echo isset($prebooking['blood_group'])  && $prebooking['blood_group'] == 'B-' ? 'selected' : ''; ?>>B-</option>
							<option value="O+" <?php echo isset($prebooking['blood_group'])  && $prebooking['blood_group'] == 'O+' ? 'selected' : ''; ?>>O+</option>
							<option value="O-" <?php echo isset($prebooking['blood_group'])  && $prebooking['blood_group'] == 'O-' ? 'selected' : ''; ?>>O-</option>
							<option value="AB+" <?php echo isset($prebooking['blood_group'])  && $prebooking['blood_group'] == 'AB+' ? 'selected' : ''; ?>>AB+</option>
							<option value="AB-" <?php echo isset($prebooking['blood_group'])  && $prebooking['blood_group'] == 'AB-' ? 'selected' : ''; ?>>AB-</option>
						</select>

					</div>
					<div class="col-lg-6">
						<label for="email_address" class="control-label">Email Address</label>
						<input type="email" name="email_address" value="<?php echo isset($prebooking) ? $prebooking['email_address'] : ''; ?>" class="form-control" id="email_address">
					</div>
				</div>
				<div class="row">
					<div class="col-lg-12">

						<label for="address" class="control-label">Address <span class="text-danger">*</span></label>

						<textarea name="address" class="form-control" id="address"><?php echo isset($prebooking['address'])  ? $prebooking['address'] : ''; ?></textarea>
					</div>

				</div>
				<div class="row">
					<div class="col-lg-6">
						<label for="gender" class="control-label">Gender <span class="text-danger">*</span></label>
						<select name="gender" id="gender" class="form-control" required>
							<option value="">--Select--</option>
							<option value="Male" <?php echo isset($prebooking['gender'])  && $prebooking['gender'] == 'Male' ? 'selected' : ''; ?>>Male</option>
							<option value="Female" <?php echo isset($prebooking['gender'])  && $prebooking['gender'] == 'Female' ? 'selected' : ''; ?>>Female</option>
						</select>

					</div>
					<div class="col-lg-6">
						<label for="patient_age" class="control-label">Age <span class="text-danger">*</span></label>
						<input type="text" name="patient_age" value="<?php echo isset($prebooking['age'])  ? $prebooking['age'] : ''; ?>" class="form-control" id="patient_age" required>
					</div>
				</div>
				<input name="referral" id="referral" type="radio" value="yes" checked style="visibility: hidden;" /> <!--Yes &nbsp; -->
				<input name="referral" id="referral" type="radio" value="no" style="visibility: hidden;" /> <!-- No -->
				<div class="row">
					<!-- <div class="col-lg-6"> -->
					<!-- <label for="referral" class="control-label">Referral &nbsp; &nbsp;</label> -->
					<!-- <label for="referral" class="control-label">Source &nbsp; &nbsp;</label> -->


					<!-- </div> -->
					<div class="col-lg-6">
						<label for="referral" class="control-label">Source &nbsp; &nbsp;</label>
						<div class="" id="source_section" style="display:none;">
							<div class="form-group">
								<select name="source" id="source" class="form-control">
									<option value="">--Select Source--</option>
									<option value="tv" <?php if($prebooking['source'] == 'tv') { echo "selected"; } ?>>TV</option>
									<option value="newspaper" <?php if($prebooking['source'] == 'newspaper') { echo "selected"; } ?>>Newspaper</option>
									<option value="Social_Media" <?php if($prebooking['source'] == 'Social_Media') { echo "selected"; } ?>>Social Media</option>
									<option value="doctor" <?php if($prebooking['source'] == 'doctor') { echo "selected"; } ?>>Doctor</option>
									<option value="other" <?php if($prebooking['source'] == 'other') { echo "selected"; } ?>>Other</option>
								</select>
							</div>
							<div class="" id="tv" style="display:none;">
								<div class="form-group">
									<select name="source_selected1" id="tv" class="form-control selectedSource">
										<option value="">--Select tv--</option>
										<option value="Sahara one" <?php if($preebooking['source_selected1'] == 'Sahara one') { echo "selected"; } ?>>Sahara one</option>
										<option value="Zee TV" <?php if($preebooking['source_selected1'] == 'Zee TV') { echo "selected"; } ?>>Zee TV</option>
										<option value="MAN TV" <?php if($preebooking['source_selected1'] == 'MAN TV') { echo "selected"; } ?>>MAN TV</option>
										<option value="9XM" <?php if($preebooking['source_selected1'] == '9XM') { echo "selected"; } ?>>9XM</option>
										<option value="9XM JALWA" <?php if($preebooking['source_selected1'] == '9XM JALWA') { echo "selected"; } ?>>9XM JALWA</option>
										<option value="9X JHAKAS" <?php if($preebooking['source_selected1'] == '9X JHAKAS') { echo "selected"; } ?>>9X JHAKAS</option>
										<option value="9X TASHAN" <?php if($preebooking['source_selected1'] == '9X TASHAN') { echo "selected"; } ?>>9X TASHAN</option>
										<option value="NEWS WORLD INDIA" <?php if($preebooking['source_selected1'] == 'NEWS WORLD INDIA') { echo "selected"; } ?>>NEWS WORLD INDIA</option>
										<option value="JANTA TV" <?php if($preebooking['source_selected1'] == 'JANTA TV') { echo "selected"; } ?>>JANTA TV</option>
										<option value="SHUBH TV" <?php if($preebooking['source_selected1'] == 'SHUBH TV') { echo "selected"; } ?>>SHUBH TV</option>
										<option value="INDIA NEWS RAJASTHAN" <?php if($preebooking['source_selected1'] == 'INDIA NEWS RAJASTHAN') { echo "selected"; } ?>>INDIA NEWS RAJASTHAN</option>
										<option value="KASHIS NEWS" <?php if($preebooking['source_selected1'] == 'KASHIS NEWS') { echo "selected"; } ?>>KASHIS NEWS</option>
										<option value="LAKSHYA TV" <?php if($preebooking['source_selected1'] == 'LAKSHYA TV') { echo "selected"; } ?>>LAKSHYA TV</option>
										<option value="INDIA NEWS MP" <?php if($preebooking['source_selected1'] == 'INDIA NEWS MP') { echo "selected"; } ?>>INDIA NEWS MP</option>
										<option value="INDIA NEWS UP" <?php if($preebooking['source_selected1'] == 'INDIA NEWS UP') { echo "selected"; } ?>>INDIA NEWS UP</option>
										<option value="INDIA NEWS HARIYAN" <?php if($preebooking['source_selected1'] == 'INDIA NEWS HARIYAN') { echo "selected"; } ?>>INDIA NEWS HARIYAN</option>
										<option value="NATION LIVE" <?php if($preebooking['source_selected1'] == 'NATION LIVE') { echo "selected"; } ?>>NATION LIVE</option>
										<option value="SHARTHI TV" <?php if($preebooking['source_selected1'] == 'SHARTHI TV') { echo "selected"; } ?>>SHARTHI TV</option>
										<option value="CHANNEL ONE" <?php if($preebooking['source_selected1'] == 'CHANNEL ONE') { echo "selected"; } ?>>CHANNEL ONE</option>
										<option value="INVENTARY" <?php if($preebooking['source_selected1'] == 'INVENTARY') { echo "selected"; } ?>>INVENTARY</option>
										<option value="ADHYATAM TV" <?php if($preebooking['source_selected1'] == 'ADHYATAM TV') { echo "selected"; } ?>>ADHYATAM TV</option>
										<option value="ALL CABLE" <?php if($preebooking['source_selected1'] == 'ALL CABLE') { echo "selected"; } ?>>ALL CABLE</option>
										<option value="CHARDI KALA TIME TV" <?php if($preebooking['source_selected1'] == 'CHARDI KALA TIME TV') { echo "selected"; } ?>>CHARDI KALA TIME TV</option>
										<option value="SARV DHARAM TV" <?php if($preebooking['source_selected1'] == 'SARV DHARAM TV') { echo "selected"; } ?>>SARV DHARAM TV</option>
										<option value="SADVIDYA TV" <?php if($preebooking['source_selected1'] == 'SADVIDYA TV') { echo "selected"; } ?>>SADVIDYA TV</option>
										<option value="SADHNA TV" <?php if($preebooking['source_selected1'] == 'SADHNA TV') { echo "selected"; } ?>>SADHNA TV</option>
										<option value="ISHWAR TV" <?php if($preebooking['source_selected1'] == 'ISHWAR TV') { echo "selected"; } ?>>ISHWAR TV</option>
										<option value="SADHNA MP" <?php if($preebooking['source_selected1'] == 'SADHNA MP') { echo "selected"; } ?>>SADHNA MP</option>
										<option value="SADHNA PLUS" <?php if($preebooking['source_selected1'] == 'SADHNA PLUS') { echo "selected"; } ?>>SADHNA PLUS</option>
										<option value="DARSHAN 24" <?php if($preebooking['source_selected1'] == 'DARSHAN 24') { echo "selected"; } ?>>DARSHAN 24</option>
										<option value="ANJAN TV" <?php if($preebooking['source_selected1'] == 'ANJAN TV') { echo "selected"; } ?>>ANJAN TV</option>
										<option value="CARE WORLD" <?php if($preebooking['source_selected1'] == 'CARE WORLD') { echo "selected"; } ?>>CARE WORLD</option>
										<option value="CHIRTPATH MARATHI" <?php if($preebooking['source_selected1'] == 'CHIRTPATH MARATHI') { echo "selected"; } ?>>CHIRTPATH MARATHI</option>
										<option value="MANORANJAN TV" <?php if($preebooking['source_selected1'] == 'MANORANJAN TV') { echo "selected"; } ?>>MANORANJAN TV</option>
										<option value="MANORANJAN MOVIE" <?php if($preebooking['source_selected1'] == 'MANORANJAN MOVIE') { echo "selected"; } ?>>MANORANJAN MOVIE</option>
										<option value="RT MOVIES" <?php if($preebooking['source_selected1'] == 'RT MOVIES') { echo "selected"; } ?>>RT MOVIES</option>
										<option value="VAA MOVIE" <?php if($preebooking['source_selected1'] == 'VAA MOVIE') { echo "selected"; } ?>>VAA MOVIE</option>
										<option value="ENTER 10" <?php if($preebooking['source_selected1'] == 'ENTER 10') { echo "selected"; } ?>>ENTER 10</option>
										<option value="B FLIX" <?php if($preebooking['source_selected1'] == 'B FLIX') { echo "selected"; } ?>>B FLIX</option>
										<option value="DHAMAL TV" <?php if($preebooking['source_selected1'] == 'DHAMAL TV') { echo "selected"; } ?>>DHAMAL TV</option>
										<option value="HOUSEFULL ACTION" <?php if($preebooking['source_selected1'] == 'HOUSEFULL ACTION') { echo "selected"; } ?>>HOUSEFULL ACTION</option>
										<option value="PTC TV" <?php if($preebooking['source_selected1'] == 'PTC TV') { echo "selected"; } ?>>PTC TV</option>
										<option value="MULTIPLEX" <?php if($preebooking['source_selected1'] == 'MULTIPLEX') { echo "selected"; } ?>>MULTIPLEX</option>
										<option value="PUNJAB PLUS" <?php if($preebooking['source_selected1'] == 'PUNJAB PLUS') { echo "selected"; } ?>>PUNJAB PLUS</option>
										<option value="DIGI CABLE" <?php if($preebooking['source_selected1'] == 'DIGI CABLE') { echo "selected"; } ?>>DIGI CABLE</option>
										<option value="INDIA TALKIES" <?php if($preebooking['source_selected1'] == 'INDIA TALKIES') { echo "selected"; } ?>>INDIA TALKIES</option>
										<option value="GARV PUNJAB" <?php if($preebooking['source_selected1'] == 'GARV PUNJAB') { echo "selected"; } ?>>GARV PUNJAB</option>
										<option value="FASTWAY CABLE" <?php if($preebooking['source_selected1'] == 'FASTWAY CABLE') { echo "selected"; } ?>>FASTWAY CABLE</option>
										<option value="SANSKRITY TV" <?php if($preebooking['source_selected1'] == 'SANSKRITY TV') { echo "selected"; } ?>>SANSKRITY TV</option>
										<option value="DHISHOOM TV" <?php if($preebooking['source_selected1'] == 'DHISHOOM TV') { echo "selected"; } ?>>DHISHOOM TV</option>
										<option value="ZEE SALAM" <?php if($preebooking['source_selected1'] == 'ZEE SALAM') { echo "selected"; } ?>>ZEE SALAM</option>
									</select>
								</div>
							</div>

							<div class="" id="newspaper" style="display:none;">
								<div class="form-group">
									<select name="source_selected2" id="newspaper" class="form-control newspaper">
										<option value="">--Select Newspaper--</option>
										<option value="Hindustan Times">Hindustan Times</option>
										<option value="Dainik Jagran">Dainik Jagran</option>
										<option value="Dainik Bhaskar">Dainik Bhaskar</option>
										<option value="Malayala Manorama">Malayala Manorama</option>
										<option value="Daily Thanthi">Daily Thanthi</option>
										<option value="Rajasthan Patrika">Rajasthan Patrika</option>
										<option value="Amar Ujala">Amar Ujala</option>
										<option value="The Times of India">The Times of India</option>
									</select>
								</div>
							</div>

							<div class="" id="social_Media" style="display:none;">
								<div class="form-group">
									<select name="source_selected3" id="social_Media" class="form-control social_Media">
										<option value="">--Select Social Media--</option>
										<option value="Facebook">Facebook</option>
										<option value="Instagram">Instagram</option>
										<option value="Youtube">Youtube</option>
										<option value="Whtsapp">Whtsapp</option>
										<option value="Twitter">Twitter</option>
										<option value="Linkedin">Linkedin</option>
										<option value="India Mart">INDIA MART</option>
										<option value="Just Dial">JUST DIAL</option>
										<option value="Website">WEBSITE</option>
									</select>
								</div>
							</div>

							<div class="" id="doctor" style="display:none;">
								<div class="form-group">
									<?php
									$this->CI->load->model('Doctor_model');
									$drDataArr = $this->CI->Doctor_model->get_all_doctor_list();
									?>
									<select name="referral_doctor_id" id="referral_doctor_id" class="form-control">
										<option value="">--Select Doctor--</option>
										<?php
										for ($i = 0; $i < count($drDataArr); $i++) {
										?>
											<option value="<?= $drDataArr[$i]['id'] ?>"><?= $drDataArr[$i]['name'] ?></option>
										<?php
										}
										?>
										<option value="other">Other</option>
									</select>
								</div>
							</div>
						</div>
						<div class="" id="referral_section_other" style="display:none;">
							<input type="text" name="referral_name" value="" class="form-control" id="referral_name" placeholder="Referral Name" />
						</div>
						<div class="" id="referral_section_other2" style="display:none;">
							<input type="text" name="referral_mobile" value="" class="form-control" id="referral_mobile" placeholder="Referral Mobile" />
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-lg-6">
						<label for="patient_diagnosis" class="control-label">Diagnosis <span class="text-danger">*</span></label>
						<?php
						$this->CI->load->model('Diagnosis_model');
						$diagnosisArr = $this->CI->Diagnosis_model->get_diagnosis_list();
						?>
						<select name="patient_diagnosis" id="patient_diagnosis" class="form-control select_search">
							<option value="">--Select--</option>
							<?php
							for ($i = 0; $i < count($diagnosisArr); $i++) {
							?>
								<option value="<?= $diagnosisArr[$i]['name'] ?>" <?php echo isset($prebooking['diagnosis'])  && $prebooking['diagnosis'] == $diagnosisArr[$i]['name'] ? 'selected' : ''; ?>><?= $diagnosisArr[$i]['name'] ?></option>
							<?php
							}
							?>
						</select>
						<input type="text" name="diagnosis_other" id="diagnosis_other" value="" class="form-control my-2" placeholder="Diagnosis" style="display:none;">

					</div>
					<div class="col-lg-6">
						<label for="marital_status" class="control-label">Marital Status <span class="text-danger">*</span></label>
						<select name="marital_status" id="marital_status" class="form-control">
							<option value="">--Select--</option>
							<option value="Single" <?php echo isset($prebooking['marital_status'])  && $prebooking['marital_status'] == 'Single' ? 'selected' : ''; ?>>Single</option>
							<option value="Married" <?php echo isset($prebooking['marital_status'])  && $prebooking['marital_status'] == 'Married' ? 'selected' : ''; ?>>Married</option>
							<option value="Other" <?php echo isset($prebooking['marital_status'])  && $prebooking['marital_status'] == 'Other' ? 'selected' : ''; ?>>Other</option>
						</select>
					</div>
				</div>
				<div class="row">
					<div class="col-lg-6">

						<label for="symptoms" class="control-label">Symptoms</label>
						<!-- <input type="text" name="symptoms" value="<?php //echo $prebooking['symptoms'] ? $prebooking['symptoms'] : $this->input->post('symptoms'); ?>" class="form-control" id="symptoms" /> -->
						<textarea name="symptoms" class="form-control count-numeric-value" id="symptoms"><?php echo isset($prebooking['symptoms'])  ? $prebooking['symptoms'] : ''; ?></textarea>
						<p class="show-numeric-error" style="display:none; color:red;"></p>
					</div>
					<div class="col-lg-6">
						<label for="problems" class="control-label">Problems</label>
						<!-- <input type="text" name="problems" value="<?php //echo $prebooking['problems'] ? $prebooking['problems'] : $this->input->post('problems'); ?>" class="form-control" id="problems" /> -->
						<textarea name="problems" class="form-control count-numeric-value" id="problems"><?php echo isset($prebooking['problems'])  ? $prebooking['problems'] : $this->input->post('problems'); ?></textarea>
						<p class="show-numeric-error" style="display:none; color:red;"></p>
					</div>
				</div>
				<div class="row">
					<div class="col-lg-6">
						<label for="allergies" class="control-label">Allergies</label>
						<!-- <input type="text" name="allergies" value="<?php //echo $prebooking['allergies'] ? $prebooking['allergies'] : $this->input->post('allergiess'); ?>" class="form-control" id="allergies" /> -->
						<textarea name="allergies" class="form-control count-numeric-value" id="allergies"><?php echo isset($prebooking['allergies'])  ? $prebooking['allergies'] : $this->input->post('allergies'); ?></textarea>
						<p class="show-numeric-error" style="display:none; color:red;"></p>
					</div>
					<div class="col-lg-6">
						<label for="surgeries" class="control-label">Any Surgeries</label>
						<!-- <input type="text" name="surgeries" value="<?php //echo $prebooking['surgeries'] ? $prebooking['surgeries'] : $this->input->post('surgeriess'); ?>" class="form-control" id="surgeries" /> -->
						<textarea name="surgeries" class="form-control count-numeric-value" id="surgeries"><?php echo isset($prebooking['surgeries'])  ? $prebooking['surgeries'] : $this->input->post('surgeries'); ?></textarea>
						<p class="show-numeric-error" style="display:none; color:red;"></p>
					</div>
				</div>
				<div class="row">
					<div class="col-lg-6">
						<label for="height" class="control-label">Height (in cms)</label>
						<input type="text" name="height" value="<?php echo $prebooking['height'] ? $prebooking['height'] : $this->input->post('height'); ?>" class="form-control" id="height" />
					</div>
					<div class="col-lg-6">
						<label for="weight" class="control-label">Weight</label>
						<input type="text" name="weight" value="<?php echo $prebooking['weight'] ? $prebooking['weight'] : $this->input->post('weights'); ?>" class="form-control" id="weight" />
					</div>
				</div>
			</div>
		</div>


		<div class="form-group">
			<div class="col-sm-offset-4 col-sm-8">
				<button type="submit" class="btn btn-success edit-patient-button" id="enableDesable">Update</button>
			</div>
		</div>
	</div>
</div>
<?php echo form_close(); ?>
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
			$('#register_whatsapp_number').val($('#contactNumber').val());
			$('#register_whatsapp_number').attr('disabled', true);
		} else {
			$('#register_whatsapp_number').attr('disabled', false);
		}
	});


	$(".datepicker").datepicker({
		dateFormat: "yy-mm-dd",
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		minDate: 0,
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
	});
	$(".pre_datepicker").datepicker({
		dateFormat: "yy-mm-dd",
		changeYear: true,
		changeMonth: true,
		minDate: 0,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
		onSelect: function(startDate, inst) {
			var endDate = $(".pre_end_datepicker").val();
			if (new Date(startDate) > new Date(endDate)) {
				alert("Start Date must be less then end date");
				$(".pre_datepicker").val('');
			}
		}
	});

	$(".pre_end_datepicker").datepicker({
		dateFormat: "yy-mm-dd",
		changeYear: true,
		changeMonth: true,
		minDate: 0,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
		onSelect: function(endDate, inst) {
			var startDate = $(".pre_datepicker").val();
			if (new Date(endDate) < new Date(startDate)) {
				alert("End Date must be greater then start date");
				$(".pre_end_datepicker").val('');
			}
		}
	});

	$('.time_slot').timepicker({
		timeFormat: 'h:mm p',
		minTime: '08:00',
		maxTime: '08:00 p',
		interval: 15,
		dropdown: true,
		scrollbar: true,
		onSelect: function(startDate, inst) {
			var endDate = $(".time_slot").val();
			if (new Date(startDate) > new Date(endDate)) {
				alert("Start Date must be less then end date");
				$(".datepicker").val('');
			}
		}
	});
	$('input[name=referral]').click(function() {
		//check to see if this is the yes option
		if ($(this).val() == 'yes') {
			// alert('gvf');
			$('#source_section').show();
		} else {
			$('#source_section').hide();
		}
	});

	if ($('input[name=referral]').is(":checked")) {
		// alert('checked');
		$('#source_section').show();
	}


	$("#source").change(function() {
		var referralValue = $('#source').val();
		if (referralValue == 'tv') {
			$('#tv').show();
			$('#newspaper').hide();
			$('#social_Media').hide();
			$('#doctor').hide();
			$('#referral_section_other').hide();
			$('#referral_section_other2').hide();
		} else if (referralValue == 'newspaper') {
			$('#newspaper').show();
			$('#tv').hide();
			$('#social_Media').hide();
			$('#doctor').hide();
			$('#referral_section_other').hide();
			$('#referral_section_other2').hide();

		} else if (referralValue == 'Social_Media') {
			$('#social_Media').show();
			$('#newspaper').hide();
			$('#tv').hide();
			$('#doctor').hide();
			$('#referral_section_other').hide();
			$('#referral_section_other2').hide();

		} else if (referralValue == 'doctor') {
			$('#doctor').show();
			$('#social_Media').hide();
			$('#newspaper').hide();
			$('#tv').hide();
			$('#referral_section_other').hide();
			$('#referral_section_other2').hide();

		} else {
			$('#referral_section_other').show();
			$('#referral_section_other2').show();
			$('#doctor').hide();
			$('#social_Media').hide();
			$('#newspaper').hide();
			$('#tv').hide();
		}
	});
	$(".clinic_pincode").on("keyup change", function(e) {

		if ($(this).val().length == 6) {

			$.ajax({
				url: "<?php echo base_url('team/vopd/get_clinic_pincode') ?>",
				type: "get",
				dataType: "json",
				data: {
					pincode: $(this).val(),
				},
				beforeSend: function() {
					$('.clinic_branch').find('option').remove();

				},
				success: function(response) {

					var $mySelect = $('.clinic_branch');
					$mySelect.append("<option value=''>Select below</option>")
					$.each(response, function(key, value) {
						var $option = $("<option/>", {
							value: value.id,
							text: value.name
						});
						$mySelect.append($option);
					});

				},
				error: function(jqXHR, textStatus, errorThrown) {
					console.log(textStatus, errorThrown);
				}
			});
		}
	})
	$(".clinic_branch").on("change", function(e) {

		let branch_id = $(this).val();
		$.ajax({
			url: "<?php echo base_url('team/vopd/get_clinic_pincode') ?>",
			type: "get",
			dataType: "json",
			data: {
				branch_id: branch_id,
			},
			beforeSend: function() {
				// $('.clinic_state').find('option').remove();
			},
			success: function(response) {

				var html = `<table class="table table-striped table-bordered">
								<tr>
									<th>Name</th>
									<td>Address</td>
									<td>Phone no</td>
									<td>Services</td>
								</tr>
								<tr>
									<th>${response.branch.name} </th>
									<td>${response.branch.address} ${response.branch.district} ${response.branch.state} </td>
									<td>${response.branch.phone_number}</td>
									<td>${response.services ? response.services.toString() : ''}</td>
								</tr>
							</table>
							<button class="btn w-100" type="button" data-toggle="collapse" data-target="#tag" aria-expanded="true" aria-controls="tag"><span> View Time<i class="fa fa-angle-down"></i></span>
							</button>

							<div class="accordion mb-2" id="accordionExample">
								<div id="tag" class="collapse" aria-labelledby="headingOne" data-parent="#accordionExample">
									<table class=" table table-striped table-bordered">
										<thead>
											<th>Opening hours</th>
											<th></th>
											<th></th>
										</thead>
										<tbody>`;
				$.each(response.branchTiming, function(key, value) {
					html += `

<tr>
	<td>${value.days}</td>
	<td>${value.status}</td>
	<td>${value.opening_time} - ${value.clossing_time}</td>
</tr>`;
				});


				html += `</tbody>

									</table>
								</div>
							</div>`;
				$('.branch-details').html(html)


			},
			error: function(jqXHR, textStatus, errorThrown) {
				console.log(textStatus, errorThrown);
			}
		});

	})
	$(".clinic_state").on("change", function(e) {

		let state_ids = $(this).val();
		let district_ids = $('.clinic_district').val();
		$.ajax({
			url: "<?php echo base_url('team/vopd/get_clinic_pincode') ?>",
			type: "get",
			dataType: "json",
			data: {
				state_ids: state_ids,
				district_ids: district_ids
			},
			beforeSend: function() {
				$("#preloader").show();
				$('.old-tab').remove()
				$('.clinic-list').hide()


			},
			success: function(response) {
				console.log(response, 'response');
				$('.old-tab').remove()

				var table = `<table class="table activate-select dt-responsive nowrap old-tab">
				<thead>
					<th>Clinic Name</th>
					<th>Doctor</th>
					<th>Address</th>
					<th>Landmark</th><th>Distance</th>
				</thead>
				<tbody>`;

				if (response.length == 0 || response == null) {
					table += `<tr>
						<td>No Record found</td>
						<td></td>
						<td></td>
						<td></td>
						<td></td>

					</tr>`;
					$('.clinic-list').css('height', '100px')
				} else {
					$.each(response, function(index, value) {
						table += `<tr>
						<td>${value.name}</td>
						<td>${value.dr_name}</td>
						<td>${value.address}</td>
						<td>${value.landmark}</td>
						<td>${value.distance}Km</td>

					</tr>`;

					});
					$('.clinic-list').css('height', '300px')

				}

				table += `</tbody>
			</table>`;
				$('.clinic-list').show()

				$('.clinic-list').append(table)

			},
			error: function(jqXHR, textStatus, errorThrown) {
				console.log(textStatus, errorThrown);
			}
		});

	})
</script>
<!-- order js -->

<script>
	$('.select_search').select2();
	$('#order_medicine').on('click', '#cust_order_remove', function() {
		var removeID = $(this).prop('class');
		var medPrice = $("#med_price_" + removeID).val();
		var order_total = $("#order_total").val();
		var orderTotal = Number(order_total) - Number(medPrice);
		$("#order_total").val(orderTotal);
		$("#orderGrandTotal").html('Total Rs. ' + orderTotal);
		$("#open_free_inner-" + removeID).remove();

	});



	$("#cust_order_type").change(function() {
		if ($('#cust_order_type').val() == 'advance_amount') {
			$('#input_advance_amount').show();
			$('#orderBookingAmount').show();
			$("#order_payment_mode").attr('required', true);
			$("#advance_amount").attr('required', true);
		} else if ($('#cust_order_type').val() == 'cod') {
			$('#orderBookingAmount').hide();
			$('#input_advance_amount').hide();
			$("#order_payment_mode").attr('required', false);
			$("#advance_amount").attr('required', false);
		} else {
			$('#orderBookingAmount').show();
			$('#input_advance_amount').hide();
			$("#order_payment_mode").attr('required', true);
			$("#advance_amount").attr('required', false);
		}

	});
	$("#add_order_mdicine").click(function() {
		var qty = $("#order_qty").val();
		var valueMedicine = $("#order_medicine_id").val();
		var addedmedid = $('#added_medicine_id').val();
		if (addedmedid != valueMedicine) {
			if (valueMedicine > 0 && qty > 0) {
				$.ajax({
					url: "<?php echo base_url('admin/ajaxdata/get_medicine_byid') ?>",
					type: "get",
					dataType: "json",
					data: {
						medicine_id: valueMedicine,
						"ci_csrf_token": ""
					},
					beforeSend: function() {
						$("#preloader").show();
					},
					success: function(response) {
						if (response) {
							var medid = response['id'];
							var medName = response['name'];
							var medPrice = response['price'];
							var NewTotal = medPrice * qty;
							var NewContent = '<div class="row mt-3 bg-light" id="open_free_inner-' + medid + '"><div class="col-md-4 mt-2"><input name="selected_medicine_id[]" type="hidden" id="added_medicine_id" value="' + valueMedicine + '" /><input name="medicine_name[]" type="text" class="form-control" id="medicine_id" value="' + medName + '" disabled></div><div class="col-md-3 mt-2"><input name="selected_qty[]" type="text" class="form-control" id="qty" value="' + qty + '"  /></div><div class="col-md-3 mt-2"><input name="price[]" type="text" class="form-control" id="price" value="Rs. ' + medPrice + ' /item" disabled></div><div class="col-md-2 mt-2"><input name="med_price" type="hidden" class="form-control" id="med_price_' + medid + '" value="' + NewTotal + '"><button type="button" title="Remove" id="cust_order_remove" class="' + medid + '"> <i class="fa fa-trash m-1"></i></button></div></div>';
							$("#order_medicine").append(NewContent);
							var last_total = $("#order_total").val();
							var order_total = Number(last_total) + Number(NewTotal);
							$("#order_total").val(order_total);
							$("#orderGrandTotal").html('Total Rs. ' + order_total);
							$('#retail_sale_rewiew').show();
						}
					},
					error: function(jqXHR, textStatus, errorThrown) {
						console.log(textStatus, errorThrown);
					}
				});
			} else {
				if (valueMedicine == '') {
					$("#order_medicine_id").focus();
				}
				if (qty == '') {
					$("#order_qty").focus();
				}
			}
		} else {
			alert('already added');
		}
	});

	followTypeSelectedVal = $('#followType option:selected').val();
	// alert(followTypeSelectedVal);
	if (followTypeSelectedVal == "Decide Later") {
		$('#callBackDate').hide();
		$('#callBackTime').hide();
	}

	$('#followType').change(function() {
		getFollowType = $(this).val();
		if (getFollowType === "Decide Later") {
			$('#followTypeDate').show();
			$('#followTypeTime').show();
			$('#callBackDate').hide();
			$('#callBackTime').hide();
		} else if (getFollowType === "Call Back") {
			$('#callBackDate').show();
			$('#callBackTime').show();
			$('#followTypeDate').hide();
			$('#followTypeTime').hide();
		} else {
			$('#followTypeDate').hide();
			$('#followTypeTime').hide();
			$('#callBackDate').hide();
			$('#callBackTime').hide();
		}
	});

	$('#leadType').change(function() {
		getLeadType = $(this).val();
		if (getLeadType === "himms") {
			$('.hide-div').show();
			$('#callBackDate').hide();
			$('#callBackTime').hide();
			$('#refferToOpdType').hide();
			$('#clinicAddressGiven').hide();
			// checkIsChecked = $('#FollowupRadio').is(":checked");
			if ($('#FollowupRadio').is(":checked")) {
				// alert("checked");
				$('#followUpDate').show();
				$('#followUpTime').show();
				$('#himmsBox').hide();
				$('#refferToOpdType').hide();
				$('#clinicAddressGiven').hide();
			} else {
				// alert("unchecked");
				$('#followUpDate').hide();
				$('#followUpTime').hide();
				$('#himmsBox').show();
				$('#refferToOpdType').hide();
				$('#clinicAddressGiven').hide();
			}
		} else if (getLeadType === "clinic") {
			// alert(getLeadType);
			$('#refferToOpdType').show();
			$('#clinicAddressGiven').show();
			$('.hide-div').hide();
		} else {
			$('.hide-div').hide();
			$('#followUpDate').hide();
			$('#followUpTime').hide();
			$('#refferToOpdType').hide();
		}
	});

	$('#FollowupRadio').change(function() {
		// if($(this):checked) == 'watch-me') {
		if ($(this).is(":checked")) {
			// alert("kkkk");
			$('#followUpDate').show();
			$('#followUpTime').show();
			$('#himmsBox').hide();
		} else {
			// alert("ssss");
			// $('#show-me').hide();
			$('#followUpDate').hide();
			$('#followUpTime').hide();
			$('#himmsBox').show();
		}
	});

	$("#leadType").change(function() {
		var leatTypeValue = this.value;
		if (leatTypeValue == 'himms') {
			// alert(leatTypeValue);
			himmsHospitalType = 'Hospital';
			$.ajax({
				url: "<?php echo base_url('team/ajaxdata/get_himms_hospital') ?>",
				type: "get",
				dataType: "json",
				data: {
					lead_by: leatTypeValue,
					himms_type: himmsHospitalType,
					"<?php echo $this->security->get_csrf_token_name(); ?>": "<?php echo $this->security->get_csrf_hash(); ?>"
				},
				success: function(response) {
					if (response) {
						$("#branch_id").html("<option value=''>--Select--</option>");
						var arraylen = response.length;
						for (var i = 0; i < arraylen; i++) {
							var id = response[i]['id'];
							var name = response[i]['name'];
							$("#branch_id").append("<option value='" + id + "'>" + name + "</option>");
							// get_branch_packages(valueSelected);
						}
					} else {
						$("#branch_id").html("<option value=''>--Select--</option>");
					}

				},
				error: function(jqXHR, textStatus, errorThrown) {
					console.log(textStatus, errorThrown);
				}
			});
		} else if (leatTypeValue == 'himmsHome') {
			$.ajax({
				url: "<?php echo base_url('team/ajaxdata/reffer_to_himms_home') ?>",
				type: "get",
				dataType: "json",
				data: {
					lead_by: leatTypeValue,
					"<?php echo $this->security->get_csrf_token_name(); ?>": "<?php echo $this->security->get_csrf_hash(); ?>"
				},
				success: function(response) {
					if (response) {
						$("#pre_booking_package_id").html("<option value=''>--Select--</option>");
						var arraylen = response.length;
						for (var i = 0; i < arraylen; i++) {
							var id = response[i]['id'];
							var name = response[i]['package'];
							$("#pre_booking_package_id").append("<option value='" + id + "'>" + name + "</option>");
							// get_branch_packages(valueSelected);
						}
					} else {
						$("#pre_booking_package_id").html("<option value=''>--Select--</option>");
					}

				},
				error: function(jqXHR, textStatus, errorThrown) {
					console.log(textStatus, errorThrown);
				}
			});
		}
	});

	$('#refferToHiimsType').change(function() {
		var getPatientType = $(this).val();
		var getBranchId = $('#branch_id :selected').val();
		if(getPatientType == 'day_care' || getPatientType == 'cure@72_hrs') {
			$('#setBedsAvailable').hide();
		} else if(getPatientType == 'ipd' && getBranchId != "") {
			// alert(getBranchId);
			var availableStatus = 'yes';
			getBedsAvailability(getBranchId,availableStatus);
		}
	});


	$("#branch_id").change(function() {
		var valueSelected = this.value;
		var availableStatus = 'yes';

		var patientType = $('#refferToHiimsType :selected').val();
		// alert(valueSelected);
		if(patientType == 'ipd' && valueSelected != "") {
			getBedsAvailability(valueSelected,availableStatus);
		} else {
			$('#setBedsAvailable').hide();

		}
	});

	function getBedsAvailability(valueSelected,availableStatus) {
		$.ajax({
			url: "<?php echo base_url('admin/ajaxdata/get_beds_details'); ?>",
			type: "get",
			dataType: "json",
			data: {
				branch_id: valueSelected,available_status:availableStatus,"<?php echo $this->security->get_csrf_token_name(); ?>": "<?php echo $this->security->get_csrf_hash(); ?>"
			},
			success: function(response) {
				if (response) {
					// alert(response['total_beds']);
					$('#setBedsAvailable').show();
					$('#availableBeds').show();
					$("#setBedsAvailable").html('Total Available Beds: ' + response['total_beds']);
					if(response['total_beds']==0) {
						$('#enableDesable').attr('disabled',true);
					} else {
						$('#enableDesable').attr('disabled',false);
					}
				} else {
					// $("#pre_package_perday_amount").html("");
				}

			},
			error: function(jqXHR, textStatus, errorThrown) {
				console.log(textStatus, errorThrown);
			}
		});
	}

	$('.count-numeric-value').keyup(function(){
  	// var suffix = this.id.match(/\d+/); // 123456
		// alert(suffix);
		var suffix = $(this).val();
		// alert($.isNumeric(suffix));
		var replace = suffix.replace(/[^0-9]/g,'');
		if(replace.length >= 15) {
			// $(this).siblings().css('color','red');
			$(this).siblings('p.show-numeric-error').css('display','block').text('Only 15 numeric values allowed');
			$("#enableDesable").attr('disabled',true);
		} else {
			$(this).siblings('p.show-numeric-error').css('display','none');
			$("#enableDesable").attr('disabled',false);
		}
	});


	var getReferralValue = $('#source').find(":selected").val();
	if (getReferralValue == 'tv') {
		var getSelectedSource = '<?php echo $prebooking['source_selected']; ?>';
		$('#tv').show();
		$('.selectedSource').val(getSelectedSource);
		$('#newspaper').hide();
		$('#social_Media').hide();
		$('#doctor').hide();
		$('#referral_section_other').hide();
		$('#referral_section_other2').hide();
	} else if (getReferralValue == 'newspaper') {
		var getSelectedNewspaper = '<?php echo $prebooking['source_selected']; ?>';
		$('#newspaper').show();
		$('.newspaper').val(getSelectedNewspaper);
		$('#tv').hide();
		$('#social_Media').hide();
		$('#doctor').hide();
		$('#referral_section_other').hide();
		$('#referral_section_other2').hide();

	} else if (getReferralValue == 'Social_Media') {
		var getSelectedSocialMedia = '<?php echo $prebooking['source_selected']; ?>';
		$('#social_Media').show();
		$('.social_Media').val(getSelectedSocialMedia);
		$('#newspaper').hide();
		$('#tv').hide();
		$('#doctor').hide();
		$('#referral_section_other').hide();
		$('#referral_section_other2').hide();

	} else if (getReferralValue == 'doctor') {
		var getDoctorId = '<?php echo $prebooking['doctor_id']; ?>';
		$('#doctor').show();
		$('#referral_doctor_id').show().val(getDoctorId);
		$('#social_Media').hide();
		$('#newspaper').hide();
		$('#tv').hide();
		$('#referral_section_other').hide();
		$('#referral_section_other2').hide();

	} else  if (getReferralValue == 'other') {
		var getReferralName = '<?php echo $prebooking['referral_name']; ?>';
		var getReferralMobile = '<?php echo $prebooking['referral_mobile']; ?>';
		$('#referral_section_other').show();
		$('#referral_name').val(getReferralName);
		$('#referral_mobile').val(getReferralMobile);
		$('#referral_section_other2').show();
		$('#doctor').hide();
		$('#social_Media').hide();
		$('#newspaper').hide();
		$('#tv').hide();
	}
</script>
