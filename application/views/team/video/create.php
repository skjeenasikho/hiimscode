<style media="screen">
.create-vopd .control-label {
	margin-top: 0.5rem;
}

.ml-10 {
	margin-left: 10px;
}

.table-striped tbody tr.custom-bg {
	background-color: #1983bda8;
color: #fff;
}

#loading {
	background: url(https://admin.hiims.in/public/loader_png.gif) no-repeat center center rgb(32 29 29 / 60%);
	position: fixed;
	top: 0;
	left: 0;
	height: 100%;
	width: 100%;
	z-index: 9999999;
	background-size: 50px 50px;
}

.body-shudhi-app-btn {
	background: #f9f9f9;
  color: #fff !important;
  border: none;
  cursor: default !important;
}
</style>
<div id="loading" style="display:none"></div>
<h5 class="font-20 mb-1">Lead management & Video Consultation</h5>
<?php
$HIIMS_A = "2129";
$CLINIC_A = "2130";
$CureAt72Hrs = "2177";
$Govt_Panel_Patient = "2122";

if (isset($_GET['no'])) {
	$setLeadType = array('Enquiry','Followup','himms','himmsHome','clinic','order');
	$this->CI->load->model('Video_model');
	$revPatientArr = $this->CI->Video_model->get_agent_prebooking_video(['phone_no' => $_GET['no'], 'lead_type' => $setLeadType]);
	$patientDetails = $this->CI->Video_model->get_pre_single_registration(['contact_number' => $_GET['no']]);
	$patientHistory = $this->CI->Video_model->get_pre_registration_number(['contact_number' => $_GET['no']]);
	// $referVisitArr = $this->CI->Video_model->get_last_refer_to_appointment(['phone' => $_GET['no']]);
	$branchId               = $this->session->userdata('login_branch');
	$orderDetail            = $this->CI->Video_model->get_order_history_by_contact($_GET['no']);
	// $patientDetails = $this->CI->Video_model->get_agent_single_registration($_GET['no']);
// print('<pre>');
// print_r($revPatientArr);
// print('</pre>');
// echo "<br><hr><br>";
// print('<pre>');
// print_r($revPatientArr);
// print('</pre>');
// echo "<br><hr><br>";
// print('<pre>');
// print_r($orderDetail);
// print('</pre>');
// echo "<br><hr><br>";
// echo "get id: ".$patientDetails['id'];
$activePatientDetails = $this->CI->Video_model->check_all_pre_register_patient_exist_without_followup($patientDetails['contact_number']);
// print('<pre>');
// print_r($activePatientDetails);
// print('</pre>');
// echo "<br><hr><br>";
$i=0;
foreach($activePatientDetails as $key => $val) {
	$getMobile = $activePatientDetails[$i]['contact_number'];
	$preRegId = $activePatientDetails[$i]['pid'];
	$activePatient = $this->CI->Video_model->get_exist_lead_patient_registration($getMobile,$preRegId);
	$i++;
}
// print('<pre>');
// print_r($activePatient);
// print('</pre>');

if($activePatient['pre_reg_status'] == "confirmed") {
	if($activePatient['patient_admit_type'] == "ipd") {
		 $getBookingType = "Ipd";
	} else if($activePatient['patient_admit_type'] == "day_care") {
		 $getBookingType = "Day Care";
	} else {
		 $getBookingType = $activePatient['patient_admit_type'];
	}
	?>
	<div class="row">
		<div class="col-lg-12 text-right" style="margin-bottom:10px;">
			<span style="position: relative; left: -10px;">Patient Already Active in <?php echo $getBookingType; ?></span>
			<a href="<?php echo site_url(); ?>team/vopd/confirmed/<?php echo $preRegId; ?>" class="btn btn-info">View Detail</a>
		</div>
	</div>
<?php
}
?>
	<div class="form-group">
		<div class="panel-group mb-30" id="accordion" role="tablist" aria-multiselectable="true">
			<div class="panel panel-default">
				<div class="panel-heading" role="tab" id="headingOne">
					<h4 class="panel-title">
						<a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
							<i class="more-less fa fa-plus"></i>History detail
						</a>
					</h4>
				</div>
				<div id="collapseOne" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
					<div class="panel-body">
						<div class="form-group history-list">

							<table class="table table-striped table-bordered history-table">
								<thead>
									<tr>
										<th>Id</th>
										<th>Doctor</th>
										<th>Appointment Date</th>
										<th>Time</th>
										<th>Diagnosis</th>
										<th>Type</th>
										<th>Status</th>
										<th>Agent Name</th>
										<th>Pateint name</th>
										<!-- <th>Contact number</th> -->
										<th>Pincode</th>
										<!-- <th>Address</th> -->
										<th>Payment Status</th>
										<th>Order Price </th>
										<th>Order Type</th>
										<th>Order Status</th>
										<th>Payment Url</th>
										<th>Created At</th>

									</tr>
								</thead>
								<tbody>


									<?php
									// print('<pre>');
									// print_r($revPatientArr);
									// print('</pre>');
									if (!empty($revPatientArr)) {

										foreach ($revPatientArr as $c) {
											if($c[''])
									?>
											<tr>
												<td><?php

													echo $c['id']; ?>
												</td>
												<td><?php
													if(!empty($c['doctor_id']) && $c['source'] != "doctor") {
														$this->CI->load->model('Doctor_model');
														$dataArr = $this->CI->Doctor_model->get_doctor($c['doctor_id']);
														echo $dataArr['name'];
													}

													// if(!empty($c['doctor_name'])) {
													// 	$this->db->select('doctor.id, doctor.name as doctor_name');
													// 	$this->db->where('doctor.id',$c['added_by']);
													// 	$result = $this->db->get('doctor')->row_array();
													// 	$addedByUsers = $result['doctor_name'];
													// } else {
														$this->db->select('users.id, users.name as agent_name');
														$this->db->where('users.id',$c['added_by']);
														$result = $this->db->get('users')->row_array();
														$addedByUsers = $result['agent_name'];
													// }
													 ?>
												</td>
												<td><?php echo (isset($c['date_app']) && !empty($c['date_app'])) ?  date("d-m-Y", strtotime($c['date_app'])) : ''; ?></td>
												<td><?php echo (!empty($c['time_slot'])) ? $c['time_slot'] : ''; //echo $c['time_slot']; ?></td>
												<td><?php echo $c['diagnosis']; ?></td>
												<td><?php echo $c['lead_type'] ?></td>
												<td>
													<?php
													if(empty($c['video_status']) && $c['himms_booking_followup_checked'] == 'followup') {
														echo 'followup';
													} else if ($c['video_status'] == 'assigned') {
														echo 'Assigned';
													} else if ($c['video_status'] == 'inprogress') {
														echo "In-progress";
													} else if ($c['video_status'] == 'closed') {
														echo "Closed";
													} else if($c['video_status'] == 'open'){
														echo "Open";
													}  ?>
												</td>
												<td><?php echo $addedByUsers; ?></td>
												<td><?php echo $c['patient']; ?></td>
												<!-- <td><?php //echo $c['contact_number']; ?></td> -->
												<td><?php echo $c['pin_code']; ?></td>
												<td><?php echo $c['payment_status']; ?></td>
												<td></td>
												<td></td>
												<td></td>
												<td><?php echo $c['payment_url']; ?></td>
												<td><?php echo $c['created_at']; ?></td>
											</tr>
									<?php }
									}   ?>
									<?php
									if (!empty($patientHistory)) {
										foreach ($patientHistory as $c1) {
											// print('<pre>');
											// print_r($patientHistory);
											// print('</pre>');
											// if(!empty($c1['added_by_doctor'])) {
											// 		$getAddedBy = $c1['added_by_doctor'];
											// } else {
											// 		$getAddedBy = $c1['added_by_user'];
											// }
											$getAddedBy = $c1['added_by_user'];
									?>
											<tr>
												<td><?php

													echo $c1['id']; ?>
												</td>
												<td><?php
												if(!empty($c1['doctor_id']) && $c1['source'] != "doctor") {
													$this->CI->load->model('Doctor_model');
													$dataArr = $this->CI->Doctor_model->get_doctor($c1['doctor_id']);
													echo $dataArr['name'];
												}
													 ?>
												</td>
												<td>
													<?php
													if(isset($c1['appointment_date']) && ($c1['appointment_date'] != "0000-00-00")) {
												        echo date("d-m-Y", strtotime($c1['appointment_date']));
												    } else if(isset($c1['package_start_date']) && !empty($c1['package_start_date'])) {
												        echo date("d-m-Y", strtotime($c1['package_start_date']));
												    } else if($c1['lead_type'] == "Followup" && !empty($c1['call_back_date'])) {
												        echo date("d-m-Y", strtotime($c1['call_back_date']));
												    } else if($c1['lead_type'] == "Followup" && !empty($c1['decide_later_date'])) {
												        echo date("d-m-Y", strtotime($c1['decide_later_date']));
												    } else if($c1['lead_type'] == "Enquiry" && !empty($c1['created_at'])) {
												        echo date("d-m-Y", strtotime($c1['created_at']));
												    } else if($c1['lead_type'] == "clinic" && $c1['himms_booking_followup_checked'] == "followup") {
																echo date("d-m-Y", strtotime($c1['himms_booking_followup_date']));
														} else if($c1['lead_type'] == "himms" && $c1['himms_booking_followup_checked'] == "followup") {
																echo date("d-m-Y", strtotime($c1['himms_booking_followup_date']));
														} else {
												        // if($c1['lead_type'] == "Followup" && $c1['call_back_date'] != "") {
												        //     echo date("d-m-Y", strtotime($c1['call_back_date']));
												        // }
												        //echo "kkkk";
																echo (isset($c1['appointment_date']) && !empty($c1['appointment_date'])) ?  date("d-m-Y", strtotime($c1['appointment_date'])) : '';
												    }
													//echo (isset($c1['appointment_date']) && !empty($c1['appointment_date'])) ?  date("d-m-Y", strtotime($c1['appointment_date'])) : '';
													?>
												</td>
												<td><?php echo (!empty($c1['appointment_time'])) ? $c1['appointment_time'] : ''; ?></td>
												<td><?php echo $c1['diagnosis']; ?></td>
												<td><?php echo $c1['lead_type'] ?></td>
												<td>
													<?php //echo !empty($c1['booking_type']) ? $c1['booking_type']  : $c1['enquiry_type']
													// if($c1['himms_booking_followup_checked'] == 'followup' && empty($c1['booking_type'])) {
													//
													// }
													if($c1['lead_type'] == "clinic" && !empty($c1['booking_type']) && $c1['himms_booking_followup_checked'] == "followup") {
															echo $c1['booking_type']." (Followup)";
													} else if($c1['lead_type'] == "clinic" && $c1['himms_booking_followup_checked'] == "followup") {
															echo "Followup";
													} else if($c1['lead_type'] == "himms" && empty($c1['booking_type']) && $c1['himms_booking_followup_checked'] == "followup") {
															echo "Followup";
													} else if(!empty($c1['booking_type']) && empty($c1['himms_booking_followup_checked'])) {
															echo $c1['booking_type'];
													} else {
															echo $c1['enquiry_type'];
													}

													// if(!empty($c1['booking_type'])) {
													// 		echo "aa: ".$c1['booking_type'];
													// } else {
													// 		echo "bb: ".$c1['enquiry_type'];
													// }
													 ?>
												</td>
												<td><?php echo $getAddedBy; ?></td>
												<td><?php echo $c1['patient']; ?></td>
												<!-- <td><?php //echo $c1['contact_number']; ?></td> -->
												<td><?php echo $c1['pin_code']; ?></td>
												<td>
												<?php
												// if($c1['himms_booking_followup_checked'] == 'followup' && empty($c1['payment_status'])) {
													// echo $c1['himms_booking_followup_checked'];
												// } else {
													echo $c1['payment_status'];
												//} ?>
												<?php //echo $c1['payment_status']; ?>
											</td>
												<td></td>
												<td></td>
												<td></td>
												<td><?php echo $c1['payment_url']; ?></td>
												<td><?php echo $c1['created_at']; ?></td>

											</tr>
										<?php
										}
									}
									if (!empty($orderDetail)) {
										// print('<pre>');
										// print_r($orderDetail);
										// print('</pre>');
										foreach ($orderDetail as $c4) {
											if(!empty($c4['added_by_doctor'])) {
													$getAddedByDoc = $c4['added_by_doctor'];
											} else {
													$getAddedByDoc = $c4['added_by_user'];
											}
										?>
											<tr>
												<td>
													<a href="#" class="showOrderMedicine" data-orderid="<?php echo $c4['id']; ?>"><?php echo $c4['id']; ?></a>
												</td>
												<td><?php
													if(!empty($c4['doctor_id']) && $c4['source'] != "doctor") {
														echo $c4['doctor_name'];
													}
													 ?>
												</td>
												<td><?php echo (isset($c4['created_at']) && !empty($c4['created_at'])) ?  date("d-m-Y", strtotime($c4['created_at'])) : ''; ?></td>
												<td><?php echo (!empty($c4['time_slot'])) ? $c4['time_slot'] : ''; ?></td>
												<td><?php echo $c4['diagnosis']; ?></td>
												<td><?php echo  'Sales Order'; ?></td>
												<td>
													<?php echo $c4['enquiry_type']; ?>
												</td>
												<td><?php echo $getAddedByDoc; ?></td>
												<td><?php echo $c4['customer_name']; ?></td>
												<!-- <td><?php //echo $c4['contact_no']; ?></td> -->
												<td><?php echo $c4['pin_code']; ?></td>
												<td><?php echo $c4['payment_status']; ?></td>
												<td><?php echo $c4['order_price'] ?></td>
												<td><?php echo ucfirst($c4['order_type']) ?></td>
												<td><?php echo ucfirst($c4['delivery_status']) ?></td>
												<td></td>
												<td><?php echo $c4['updated']; ?></td>

											</tr>
									<?php }
									}   ?>
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
		<?php
		//echo "id is: ".$patientDetails['id'];
		if(isset($patientDetails['id'])) { ?>
			<a href="<?php echo site_url('team/vopd/edit_patient_detail/'.$patientDetails['id']); ?>" class="btn btn-success edit-patient-link">Edit Patient Details</a>
			<?php if(isset($_GET['no']) && ($_GET['no'] == $patientDetails['contact_number']  || $patientDetails['alternate_number'])) {
						//echo "url no: ".$_GET['no']." patient no: ".$patientDetails['contact_number']; ?>
						<a href="#" data-contactno="<?php echo $patientDetails['contact_number']; ?>" id="addMember" class="btn btn-success edit-patient-link ml-10">Add New Member</a>
			<?php
			}
			?>
			<!-- <a href="#" class="btn btn-success edit-patient-link ml-10">Revisit</a> -->
		<?php
		}
		?>

	</div>
<?php  } ?>
<!-- history end -->
<!--Form to save data-->
<?php $branchId = $this->session->userdata('login_branch');  ?>
<?php echo form_open_multipart('team/vopd/store', array("class" => "form-horizontal")); ?>
<div class="card create-vopd">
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
						<input type="number" name="contact_number" value="<?php echo ($_GET['no'] ? $_GET['no'] : ''); ?>" class="form-control" id="pre_register_contact_number" data-type='booking' required>
						<span class="error_input" id="phone_error"></span>

					</div>
					<?php
// 					$date_app = '2023-05-06';
// 					$time = '02:50 PM';
// 					$new_time = DateTime::createFromFormat('h:i A', $time);
// 					$time_24 = $new_time->format('H:i:s');
// 					// echo $time_24;
// 					$dateTime = $date_app." ".$time_24;
// 					$date = date('Y-m-d H:i');
// 					// echo $date;
// $firstDate = new \DateTime($date);
// $firstDate->format('h:i A');
// $secondDate = new \DateTime($dateTime);
// $secondDate->format('h:i A');
// // echo $firstDate->format('h:i A'); //" second: ".$secondDate."<br>";
//
// $diff = $firstDate->diff($secondDate);
// $diffHours = $diff->h;
//
// // diff in hours (don't worry about different years, it's taken into account)
// $diffInHours = $diffHours + ($diff->days * 24);
// echo $diffInHours;
// // more than 1 hour diff
// if($diffInHours >= 1) {
// 	echo 'after';
// } else {
// 	echo "before";
// }

					?>
					<div class="col-lg-6">
						<label for="Patient" class="control-label">Patient Name <span class="text-danger">*</span></label>
						<div class="row">
							<div class="col-lg-4">
								<select name="prefix" id="prefix" class="form-control" required>
									<option value="Mr">Mr</option>
									<option value="Mrs">Mrs</option>
									<option value="Ms">Ms.</option>
									<option value="Master">Master</option>
									<option value="Baby">Baby</option>
								</select>
							</div>
							<div class="col-lg-8">
								<input type="text" name="patient" required value="<?php echo isset($patientDetails['patient'])  ? str_replace(array('Mr', 'Mrs', 'Ms', 'Master', 'Baby', ' '), '', $patientDetails['patient']) : ''; ?>" class="form-control" id="patient">
							</div>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-lg-6">

						<label for="register_whatsapp_number" class="control-label ">Whatsapp No (Same As contact Number)</label>
						<input name="same_as_contact" id="same_as_contact" class="same_as_contact" type="checkbox" value="same_as_contact" <?php echo isset($patientDetails['whatsapp_no']) && !empty($patientDetails['whatsapp_no']) ? 'checked' : ''; ?> />
						<input type="number" name="whatsapp_no" value="<?php echo isset($patientDetails['whatsapp_no'])  ? $patientDetails['whatsapp_no'] : ''; ?>" class="form-control" id="register_whatsapp_number">
					</div>
					<div class="col-lg-6">
						<label for="alternate_number" class="control-label">Alternate Number</label>
						<input type="number" name="alternate_number" value="<?php echo isset($patientDetails['alternate_number']) ? $patientDetails['alternate_number'] : ''; ?>" class="form-control" id="alternate_number">
						<span class="error_input" id="alternate_number_error"></span>

					</div>

				</div>
				<div class="row">
					<div class="col-lg-6">
						<label for="pin_code" class="control-label ">Pin Code <span class="text-danger">*</span></label>
						<input type="text" name="pin_code" value="<?php echo isset($patientDetails['pin_code'])  ? $patientDetails['pin_code'] : ''; ?>" class="form-control dy-pincode" id="pin_code" required>

					</div>
					<div class="col-lg-6">
						<label for="country" class="control-label" style="margin-top: 0px;">Country <span class="text-danger">*</span></label>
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
				<div class="row">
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
								<option value="<?= $stateArr[$i]['name'] ?>" data-id="<?= $stateArr[$i]['id'] ?>" <?php echo isset($patientDetails['state'])  && $patientDetails['state'] == $stateArr[$i]['name'] ? 'selected' : ''; ?>><?= $stateArr[$i]['name'] ?></option>
							<?php
							}
							?>
						</select>

					</div>

					<div class="col-lg-6">
						<label for="city" class="control-label">City <span class="text-danger">*</span></label>
						<select name="city" id="patient_city" class="form-control" required>

							<?php if (isset($patientDetails['city']) &&  !empty($patientDetails['city'])) { ?>
								<option value="<?= $patientDetails['city'] ?>"><?= $patientDetails['city'] ?></option>
							<?php } else { ?>
								<option value="">--Select--</option>
							<?php } ?>

						</select>
					</div>

				</div>
				<div class="row">
					<div class="col-lg-6">
						<label for="tehsil" class="control-label">Tehsil <span class="text-danger">*</span></label>
						<select name="tehsil" id="patient_tehsil" class="form-control" required>
							<?php if (isset($patientDetails['tehsil']) &&  !empty($patientDetails['tehsil'])) { ?>
								<option value="<?= $patientDetails['tehsil'] ?>"><?= $patientDetails['tehsil'] ?></option>
							<?php } else { ?>
								<option value="">--Select--</option>
							<?php } ?>
						</select>

					</div>

					<div class="col-lg-6">
						<label for="area" class="control-label">Area <span class="text-danger">*</span></label>
						<select name="area" id="patient_area" class="form-control" required>
							<?php if (isset($patientDetails['area']) &&  !empty($patientDetails['area'])) { ?>
								<option value="<?= $patientDetails['area_id'] ?>"><?= $patientDetails['area'] ?></option>
							<?php } else { ?>
								<option value="">--Select--</option>
							<?php } ?>
						</select>
					</div>

				</div>
				<div class="row">
					<div class="col-lg-6">
						<label for="landmark" class="control-label">Landmark</label>
						<input type="text" name="landmark" value="<?php echo isset($patientDetails) ? $patientDetails['landmark'] : ''; ?>" class="form-control" id="landmark">
					</div>
					<div class="col-lg-6">

						<label for="address" class="control-label">Address <span class="text-danger">*</span></label>

						<textarea name="address" class="form-control" id="address"><?php echo isset($patientDetails['address'])  ? $patientDetails['address'] : ''; ?></textarea>
					</div>

				</div>
				<div class="row">
					<div class="col-lg-12">

						<div class="form-group">
							<label for="Remarks" class="control-label">Addiction</label>
							<div class="form_checkbox">
								<?php
                  $addiction=unserialize($patientDetails['addiction']);
                  // print_r($prebooking);
                  if($patientDetails['addiction'] != "" || $patientDetails['addiction'] != "N;") {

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
								<!-- <input name="addiction[]" id="ad_Checkbox1" class="ads_Checkbox" type="checkbox" value="Alcohol" /> Alcohol
								<input name="addiction[]" id="ad_Checkbox2" class="ads_Checkbox" type="checkbox" value="Smoking" /> Smoking
								<input name="addiction[]" id="ad_Checkbox3" class="ads_Checkbox" type="checkbox" value="Tobacco" /> Tobacco
								<input name="addiction[]" id="ad_Checkbox4" class="ads_Checkbox" type="checkbox" value="Drugs" /> Drugs
								<input name="addiction[]" id="ad_Checkbox5" class="ads_Checkbox" type="checkbox" value="Other" /> Other -->
							</div>
						</div>
					</div>

				</div>
				<div class="row">
					<div class="col-lg-12">

						<label for="Remarks" class="control-label">Remark</label>
						<textarea name="remark" class="form-control" id="remark"><?php echo ($patientDetails['remark'] ? $patientDetails['remark'] : ''); ?></textarea>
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
							<option value="A+" <?php echo isset($patientDetails['blood_group'])  && $patientDetails['blood_group'] == 'A+' ? 'selected' : ''; ?>>A+</option>
							<option value="A-" <?php echo isset($patientDetails['blood_group'])  && $patientDetails['blood_group'] == 'A-' ? 'selected' : ''; ?>>A-</option>
							<option value="B+" <?php echo isset($patientDetails['blood_group'])  && $patientDetails['blood_group'] == 'B+' ? 'selected' : ''; ?>>B+</option>
							<option value="B-" <?php echo isset($patientDetails['blood_group'])  && $patientDetails['blood_group'] == 'B-' ? 'selected' : ''; ?>>B-</option>
							<option value="O+" <?php echo isset($patientDetails['blood_group'])  && $patientDetails['blood_group'] == 'O+' ? 'selected' : ''; ?>>O+</option>
							<option value="O-" <?php echo isset($patientDetails['blood_group'])  && $patientDetails['blood_group'] == 'O-' ? 'selected' : ''; ?>>O-</option>
							<option value="AB+" <?php echo isset($patientDetails['blood_group'])  && $patientDetails['blood_group'] == 'AB+' ? 'selected' : ''; ?>>AB+</option>
							<option value="AB-" <?php echo isset($patientDetails['blood_group'])  && $patientDetails['blood_group'] == 'AB-' ? 'selected' : ''; ?>>AB-</option>
						</select>

					</div>
					<div class="col-lg-6">
						<label for="email_address" class="control-label">Email Address</label>
						<input type="email" name="email_address" value="<?php echo isset($patientDetails) ? $patientDetails['email_address'] : ''; ?>" class="form-control" id="email_address">
					</div>
				</div>

				<div class="row">
					<div class="col-lg-6">
						<label for="gender" class="control-label">Gender <span class="text-danger">*</span></label>
						<select name="gender" id="gender" class="form-control" required>
							<option value="">--Select--</option>
							<option value="Male" <?php echo isset($patientDetails['gender'])  && $patientDetails['gender'] == 'Male' ? 'selected' : ''; ?>>Male</option>
							<option value="Female" <?php echo isset($patientDetails['gender'])  && $patientDetails['gender'] == 'Female' ? 'selected' : ''; ?>>Female</option>
						</select>

					</div>
					<div class="col-lg-6">
						<label for="patient_age" class="control-label">Age <!--<span class="text-danger">*</span>--></label>
						<input type="text" name="patient_age" value="<?php echo isset($patientDetails['age'])  ? $patientDetails['age'] : ''; ?>" class="form-control" id="patient_age">
					</div>
				</div>
				<div class="row">
					<div class="col-lg-6">
						<label for="height" class="control-label">Height (in cms)</label>
						<input type="text" name="height" value="<?php echo $patientDetails['height'] ? $patientDetails['height'] : $this->input->post('height'); ?>" class="form-control" id="height" />
					</div>
					<div class="col-lg-6">
						<label for="weight" class="control-label">Weight</label>
						<input type="text" name="weight" value="<?php echo $patientDetails['weight'] ? $patientDetails['weight'] : $this->input->post('weights'); ?>" class="form-control" id="weight" />
					</div>
				</div>
				<input name="referral" id="referral" type="radio" value="yes" checked style="visibility: hidden;" /> <!--Yes &nbsp; -->
				<input name="referral" id="referral" type="radio" value="no" style="visibility: hidden;" /> <!-- No -->
				<div class="row">
					<div class="col-lg-6">
					<label for="referral" class="control-label">Patient Type &nbsp; &nbsp;</label>
					<select name="patient_type" id="patient_type" class="form-control">
						<option value="NORMAL" <?php if($patientDetails['patient_type'] == "NORMAL") { echo "selected"; } ?>>NORMAL</option>
						<option value="CGHS" <?php if($patientDetails['patient_type'] == "CGHS") { echo "selected"; } ?>>CGHS</option>
						<option value="DGHS" <?php if($patientDetails['patient_type'] == "DGHS") { echo "selected"; } ?>>DGHS</option>
						<option value="CAPF" <?php if($patientDetails['patient_type'] == "CAPF") { echo "selected"; } ?>>CAPF</option>
						<option value="RGHS" <?php if($patientDetails['patient_type'] == "RGHS") { echo "selected"; } ?>>RGHS</option>
						<option value="NDMC" <?php if($patientDetails['patient_type'] == "NDMC") { echo "selected"; } ?>>NDMC</option>
            <option value="DDA" <?php if($patientDetails['patient_type'] == "DDA") { echo "selected"; } ?>>DDA</option>
            <option value="CBSE" <?php if($patientDetails['patient_type'] == "CBSE") { echo "selected"; } ?>>CBSE</option>
            <option value="ECHS" <?php if($patientDetails['patient_type'] == "ECHS") { echo "selected"; } ?>>ECHS</option>
            <option value="DJB" <?php if($patientDetails['patient_type'] == "DJB") { echo "selected"; } ?>>DJB</option>
						<option value="Punjab Govt Employees" <?php if($patientDetails['patient_type'] == "Punjab Govt Employees") { echo "selected"; } ?>>Punjab Govt Employees</option>
						<option value="Himachal Govt Employees" <?php if($patientDetails['patient_type'] == "Himachal Govt Employees") { echo "selected"; } ?>>Himachal Govt Employees</option>
						<option value="TPA" <?php if($patientDetails['patient_type'] == "TPA") { echo "selected"; } ?>>TPA</option>
				  </select>
					</div>
					<div class="col-lg-6">
						<label for="referral" class="control-label" style="margin-top: 0px;">Source &nbsp; &nbsp;</label>
						<div class="" id="source_section" style="display:none;">
							<div class="form-group">
								<select name="source" id="source" class="form-control">
									<option value="">--Select Source--</option>
									<option value="tv">TV</option>
									<option value="newspaper">Newspaper</option>
									<option value="Social_Media">Social Media</option>
									<option value="doctor">Doctor</option>
									<option value="other">Other</option>
								</select>
							</div>
							<div class="" id="tv" style="display:none;">
								<div class="form-group">
									<select name="source_selected1" id="tv" class="form-control">
										<option value="">--Select tv--</option>
										<option value="Sahara one">Sahara one</option>
										<option value="Zee TV">Zee TV</option>
										<option value="MAN TV">MAN TV</option>
										<option value="9XM">9XM</option>
										<option value="9XM">9XM JALWA</option>
										<option value="9X JHAKAS">9X JHAKAS</option>
										<option value="9X TASHAN">9X TASHAN</option>
										<option value="NEWS WORLD INDIA">NEWS WORLD INDIA</option>
										<option value="JANTA TV">JANTA TV</option>
										<option value="SHUBH TV">SHUBH TV</option>
										<option value="INDIA NEWS RAJASTHAN">INDIA NEWS RAJASTHAN</option>
										<option value="KASHIS NEWS">KASHIS NEWS</option>
										<option value="LAKSHYA TV">LAKSHYA TV</option>
										<option value="INDIA NEWS MP">INDIA NEWS MP</option>
										<option value="INDIA NEWS UP">INDIA NEWS UP</option>
										<option value="INDIA NEWS HARIYAN">INDIA NEWS HARIYAN</option>
										<option value="NATION LIVE">NATION LIVE</option>
										<option value="SHARTHI TV">SHARTHI TV</option>
										<option value="CHANNEL ONE">CHANNEL ONE</option>
										<option value="INVENTARY">INVENTARY</option>
										<option value="ADHYATAM TV">ADHYATAM TV</option>
										<option value="ALL CABLE">ALL CABLE</option>
										<option value="CHARDI KALA TIME TV">CHARDI KALA TIME TV</option>
										<option value="SARV DHARAM TV">SARV DHARAM TV</option>
										<option value="SADVIDYA TV">SADVIDYA TV</option>
										<option value="SADHNA TV">SADHNA TV</option>
										<option value="ISHWAR TV">ISHWAR TV</option>
										<option value="SADHNA MP">SADHNA MP</option>
										<option value="SADHNA PLUS">SADHNA PLUS</option>
										<option value="DARSHAN 24">DARSHAN 24</option>
										<option value="ANJAN TV">ANJAN TV</option>
										<option value="CARE WORLD">CARE WORLD</option>
										<option value="CHIRTPATH MARATHI">CHIRTPATH MARATHI</option>
										<option value="MANORANJAN TV">MANORANJAN TV</option>
										<option value="MANORANJAN MOVIE">MANORANJAN MOVIE</option>
										<option value="RT MOVIES">RT MOVIES</option>
										<option value="VAA MOVIE">VAA MOVIE</option>
										<option value="ENTER 10">ENTER 10</option>
										<option value="B FLIX">B FLIX</option>
										<option value="DHAMAL TV">DHAMAL TV</option>
										<option value="HOUSEFULL ACTION">HOUSEFULL ACTION</option>
										<option value="PTC TV">PTC TV</option>
										<option value="MULTIPLEX">MULTIPLEX</option>
										<option value="PUNJAB PLUS">PUNJAB PLUS</option>
										<option value="DIGI CABLE">DIGI CABLE</option>
										<option value="INDIA TALKIES">INDIA TALKIES</option>
										<option value="GARV PUNJAB">GARV PUNJAB</option>
										<option value="FASTWAY CABLE">FASTWAY CABLE</option>
										<option value="SANSKRITY TV">SANSKRITY TV</option>
										<option value="DHISHOOM TV">DHISHOOM TV</option>
										<option value="ZEE SALAM">ZEE SALAM</option>
									</select>
								</div>
							</div>

							<div class="" id="newspaper" style="display:none;">
								<div class="form-group">
									<select name="source_selected2" id="newspaper" class="form-control">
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
									<select name="source_selected3" id="social_Media" class="form-control">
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
								<option value="<?= $diagnosisArr[$i]['name'] ?>" <?php echo isset($patientDetails['diagnosis'])  && $patientDetails['diagnosis'] == $diagnosisArr[$i]['name'] ? 'selected' : ''; ?>><?= $diagnosisArr[$i]['name'] ?></option>
							<?php
							}
							?>
						</select>
						<input type="text" name="diagnosis_other" id="diagnosis_other" value="" class="form-control my-2" placeholder="Diagnosis" style="display:none;">

					</div>
					<div class="col-lg-6">
						<label for="marital_status" class="control-label">Marital Status <!--<span class="text-danger">*</span>--></label>
						<select name="marital_status" id="marital_status" class="form-control">
							<option value="">--Select--</option>
							<option value="Single" <?php echo isset($patientDetails['marital_status'])  && $patientDetails['marital_status'] == 'Single' ? 'selected' : ''; ?>>Single</option>
							<option value="Married" <?php echo isset($patientDetails['marital_status'])  && $patientDetails['marital_status'] == 'Married' ? 'selected' : ''; ?>>Married</option>
							<option value="Other" <?php echo isset($patientDetails['marital_status'])  && $patientDetails['marital_status'] == 'Other' ? 'selected' : ''; ?>>Other</option>
						</select>
					</div>
				</div>
				<div class="row">
					<div class="col-lg-6">

						<label for="symptoms" class="control-label">Symptoms</label>
						<!-- <input type="text" name="symptoms" value="<?php //echo $patientDetails['symptoms'] ? $patientDetails['symptoms'] : $this->input->post('symptoms'); ?>" class="form-control" id="symptoms" /> -->
						<textarea name="symptoms" class="form-control count-numeric-value" id="symptoms"><?php echo isset($patientDetails['symptoms'])  ? $patientDetails['symptoms'] : ''; ?></textarea>
						<p class="show-numeric-error" style="display:none; color:red;"></p>
					</div>
					<div class="col-lg-6">
						<label for="problems" class="control-label">Problems</label>
						<!-- <input type="text" name="problems" value="<?php //echo $patientDetails['problems'] ? $patientDetails['problems'] : $this->input->post('problems'); ?>" class="form-control" id="problems" /> -->
						<textarea name="problems" class="form-control count-numeric-value" id="problems"><?php echo isset($patientDetails['problems'])  ? $patientDetails['problems'] : $this->input->post('problems'); ?></textarea>
						<p class="show-numeric-error" style="display:none; color:red;"></p>
					</div>
				</div>
				<div class="row">
					<div class="col-lg-6">
						<label for="allergies" class="control-label">Allergies</label>
						<!-- <input type="text" name="allergies" value="<?php //echo $patientDetails['allergies'] ? $patientDetails['allergies'] : $this->input->post('allergiess'); ?>" class="form-control" id="allergies" /> -->
						<textarea name="allergies" class="form-control count-numeric-value" id="allergies"><?php echo isset($patientDetails['allergies'])  ? $patientDetails['allergies'] : $this->input->post('allergies'); ?></textarea>
						<p class="show-numeric-error" style="display:none; color:red;"></p>
					</div>
					<div class="col-lg-6">
						<label for="surgeries" class="control-label">Any Surgeries</label>
						<!-- <input type="text" name="surgeries" value="<?php //echo $patientDetails['surgeries'] ? $patientDetails['surgeries'] : $this->input->post('surgeriess'); ?>" class="form-control" id="surgeries" /> -->
						<textarea name="surgeries" class="form-control count-numeric-value" id="surgeries"><?php echo isset($patientDetails['surgeries'])  ? $patientDetails['surgeries'] : $this->input->post('surgeries'); ?></textarea>
						<p class="show-numeric-error" style="display:none; color:red;"></p>
					</div>
				</div>

			</div>
		</div>


		<div class="row">
			<div class="col-lg-12 card-color">
				<div class="form-group">
					<div class="row">
						<div class="col-md-3">
							<label for="vopd">Disposition</label>
							<select name="lead_type" class="form-control disposition_1" id="leadType" required>
								<option value="">Select </option>
								<option value="vopd">Vopd</option>
								<option value="Enquiry">Enquiry</option>
								<option value="Followup">Followup</option>
								<option value="himms">Hiims Booking</option>
								<option value="himmsHome">Refer to himms@home</option>
								<option value="clinic">Reffer to OPD</option>
								<option value="order">Create Order</option>
							</select>
						</div>

						<div class="col-md-3 disposition_2">
							<label for="vopd">Disposition 1</label>
							<select name="enquiry_type" class="form-control">
								<option value="Order Status">Order Status</option>
								<option value="About Hiims">About Hiims</option>
								<option value="About Clinic">About Clinic</option>
								<option value="About Camp">About Camp</option>
								<option value="About Online Order">About Online Order</option>
							</select>
						</div>
						<div class="col-md-3 disposition_3">
							<label for="vopd">Disposition 1</label>
							<select name="followup_type" class="form-control disposition_3" id="followType">
								<option value="Decide Later">Decide Later</option>
								<option value="Switch off">Switch off</option>
								<option value="Out of Station">Out of Station</option>
								<option value="Cut the call">Cut the call</option>
								<option value="Not Picked">Not Picked</option>
								<option value="Not Reachable">Not Reachable</option>
								<option value="Call Back">Call Back</option>
								<!-- <option value="Clinic Visit Followup">Clinic Visit Followup</option>
								<option value="Hiims Visit Followup">Hiims Visit Followup</option> -->
							</select>
						</div>
						<div class="col-md-3 disposition_3" id="followTypeDate">
							<label for="vopd">Date</label>
							<input type="date" name="decide_later_date" class="form-control disposition_3">
						</div>
						<div class="col-md-3 disposition_3" id="followTypeTime">
							<label for="vopd">Time</label>
							<input type="time" name="decide_later_time" class="form-control disposition_3">
						</div>

						<div class="col-md-3" id="callBackDate" style="display:none;">
							<label for="vopd">Callback Date</label>
							<input type="date" name="call_back_date" class="form-control">
						</div>
						<div class="col-md-3" id="callBackTime" style="display:none;">
							<label for="vopd">Callback Time</label>
							<input type="time" name="call_back_time" class="form-control">
						</div>

						<div class="col-md-3 disposition_2" id="refferToOpdType">
							<label for="vopd">Disposition 1</label>
							<select name="reffer_to_opd_type" class="form-control" id="refferToOpdTypeForClinic">
								<option value="">-- Select OPD Type --</option>
								<option value="Hiims OPD" data-kensoftid="<?php echo $HIIMS_A; ?>">Hiims OPD</option>
								<option value="Government OPD" data-kensoftid="<?php echo $Govt_Panel_Patient; ?>">Government OPD</option>
								<option value="Clinic OPD" data-kensoftid="<?php echo $CLINIC_A; ?>">Clinic OPD</option>
								<option value="clinic_address_given" data-kensoftid="<?php echo $CLINIC_A; ?>">Clinic Address Given</option>
							</select>
							<input type="hidden" name="get_clinic_branch_or_hospital_branch" id="getClinicBranchOrHospitalBranch" value="">
						</div>
						<input type="hidden" class="form-control" name="branch_clinic_disposition_2" id="clinicDisposition" value="" style="width:16%; display: none;">
						<div class="col-md-3 disposition_2 hide-div" id="clinicAddressGiven">
							<label for="vopd">Disposition 2</label>
							<select name="clinic_address_given" class="form-control">
								<option value="">- Select Address Given -</option>
								<option value="clinic_address">Clinic Address Given</option>
							</select>
						</div>

						<div class="col-md-3 medicine-order">
							<label for="order_type" class="control-label">Order Type <span class="text-danger">*</span></label>
							<select name="order_type" class="form-control" id="cust_order_type">
								<option value="">--- Select Order Type ---</option>
								<!-- <option value="retail">Retail</option> -->
								<option value="cod">COD</option>
								<option value="prepaid">Prepaid</option>
								<option value="advance_amount">Advance Amount</option>
							</select>
						</div>

						<div class="col-md-3 order-advanced-payment" style="display:none;">
							<label for="order_type" class="control-label">Advanced Payment <span class="text-danger">*</span></label>
							<input type="text" name="order_advance_payment" class="form-control" id="order_advance_payment">
						</div>

						<div class="col-md-3 hide-div" id="refferToHiimsType22" style="display: none;">
							<label for="vopd">Disposition 1</label>
							<select name="type" class="form-control" id="refferToHiimsType">
								<option value="">--- Select Type ---</option>
								<option value="ipd" data-kensoftid="<?php echo $HIIMS_A; ?>">IPD</option>
								<option value="day_care" data-kensoftid="<?php echo $HIIMS_A; ?>">DayCare</option>
								<option value="cure@72_hrs" data-kensoftid="<?php echo $CureAt72Hrs; ?>">Cure@72 HRS</option>
							</select>
						</div>

						<div class="col-md-3" id="showFollowUp" style="display:none;">
							<label for="vopd" id="followupDispositionText">Disposition 3</label>
							<select name="followup_checked" class="form-control" id="FollowupRadio">
								<option value="">-- Select --</option>
								<option value="followup" data-kensoftid="<?php echo $HIIMS_A; ?>">Followup</option>
							</select>
						</div>

						<!-- <div class="col-md-2 hide-div">
							<label for="vopd">Disposition 2</label>
							<div class="form-group">-->
								<!-- <input type="checkbox" class="" id="FollowupRadio" data-kensoftid="<?php //echo $HIIMS_A; ?>" name="followup_checked" value="followup">
								<label for="FollowupRadio">Followup</label> -->
								<!--<select name="followup_checked" class="form-control" id="FollowupRadio">
									<option value="">-- Select --</option>
									<option value="followup" data-kensoftid="<?php //echo $HIIMS_A; ?>">Followup</option>
								</select>
							</div>
						</div> -->

						<div class="col-md-2" id="followUpDate" style="display:none;">
							<label for="vopd">Followup Date</label>
							<input type="date" name="followup_date" class="form-control">
						</div>
						<div class="col-md-2" id="followUpTime" style="display:none;">
							<label for="vopd">Followup Time</label>
							<input type="time" name="followup_time" class="form-control">
						</div>

					</div>
				</div>

				<div class="form-group refer-type">
					<div class="row">
						<!-- <div class="col-md-3">
							<select name="type" class="form-control" id="">
								<option value="">- Select Type -</option>
								<option value="ipd">IPD</option>
								<option value="day_care">DayCare</option>
								<option value="accure@72 hrs">Accure@72 HRS</option>
							</select>
						</div> -->
						<!-- <div class="col-md-2">
							<input type="radio" id="type" name="type" value="opd" checked="">
							<label for="opd">OPD</label>
						</div> -->
						<!-- <div class="col-md-2">
							<input type="radio" id="type" name="type" value="ipd">
							<label for="ipd">IPD</label>
						</div>
						<div class="col-md-2">
							<input type="radio" id="type" name="type" value="day_care">
							<label for="day_care">DayCare</label>
						</div>
						<div class="col-md-2">
							<input type="radio" id="type" name="type" value="camp">
							<label for="camp">Camp</label>
						</div> -->
					</div>
				</div>
				<div class="non-order">



					<div class="form-group" id="preBookingAmount">
						<div class="row mt-5">
							<div class="col-md-3 display-none">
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
												<div class="input ">
													<select name="expert" class="form-control" id="expert">
														<option value="">--SELECT--</option>
														<!-- <option value="<?php //echo $fees['indian_guru'] ?? '';
																			?>">Guru Manish Ji</option> -->
														<option value="<?php echo $fees['indian_doctor'] ?? ''; ?>" selected>Senior Doctor</option>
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
												<div class="">
													<input type="hidden" name="amountselection" value="">
													<label for="amountselection-standard">
														<input type="radio" name="amountselection" value="standard" id="amountselection-standard" checked="checked" class="">Standard
													</label>
													<label for="amountselection-custom">
														<input type="radio" name="amountselection" value="custom" id="amountselection-custom" class="">Custom
													</label>
												</div>
											</td>
										</tr>
									</tbody>
								</table>
							</div>

							<!-- <div class="col-md-3">
								<div class="row">
									<div class="col-md-12">
										<label for="date_app" class="control-label">Appointment Date--> <!--<span class="text-danger">*</span>--><!--</label>
									</div>
									<div class="col-md-12">
										<input type="text" name="vopd_date_app" id="" value="<?php //echo ($this->input->post('date_app') ? $this->input->post('date_app') : ''); ?>" class="form-control-static clinic-datepicker" autocomplete="off">
									</div>
								</div>
							</div>

							<div class="col-md-2">
								<label for="time_slot" class="control-label">Time Slot --><!--<span class="text-danger">*</span>--><!--</label>
								<input type="text" name="vopd_time_slot" value="<?php //echo ($this->input->post('time_slot') ? $this->input->post('time_slot') : ''); ?>" class="form-control time_slot" id="time_slot">
							</div> -->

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
					<div class="form-group" id="himmsBox">
						<div class="row">
							<div class="col-md-3">
								<label for="Branch" class="control-label">Branch<span class="text-danger">*</span></label>
								<?php
								$this->CI->load->model('Branch_model');
								$dataArr = $this->CI->Branch_model->get_all_branch();
								?>
								<select name="branch_id" id="branch_id" class="form-control select_search">
									<option value="">--Select--</option>
									<?php
									for ($i = 0; $i < count($dataArr); $i++) {
									?>
										<option value="<?= $dataArr[$i]['id'] ?>" <?php if ($nurse['branch_id'] == $dataArr[$i]['id']) {
																						echo "selected";
																					} ?>><?= $dataArr[$i]['name'] ?></option>
									<?php
									}
									?>
								</select>
							</div>
							<div class="col-md-2" id="availableBeds" style="display:none">
								<!-- <label for="advance_payment" class="control-label">Beds Available</label> -->
								<!-- <input type="text" name="beds_available" value="<?php //echo ($this->input->post('beds_available') ? $this->input->post('beds_available') : ''); ?>" class="form-control"> -->
								<div id="setBedsAvailable" class="beds-available"></div>
							</div>
							<div class="col-md-2">
								<label for="advance_payment" class="control-label">Advance Payment <!--<span class="text-danger">*</span>--></label>
								<input type="number" name="advance_payment" value="<?php echo ($this->input->post('advance_payment') ? $this->input->post('advance_payment') : ''); ?>" class="form-control">
							</div>

							<div class="col-md-3">
								<div class="row">
									<div class="col-md-12">
										<label for="date_app" class="control-label">Appointment Date <!--<span class="text-danger">*</span>--></label>
									</div>
									<div class="col-md-12">
										<input type="text" name="date_app" id="date_app" value="<?php echo ($this->input->post('date_app') ? $this->input->post('date_app') : ''); ?>" class="form-control-static datepicker" autocomplete="off">
									</div>
								</div>
							</div>

							<div class="col-md-2">
								<label for="time_slot" class="control-label">Time Slot <!--<span class="text-danger">*</span>--></label>
								<input type="text" name="time_slot" value="<?php echo ($this->input->post('time_slot') ? $this->input->post('time_slot') : ''); ?>" class="form-control time_slot" id="time_slot">
							</div>




							<div class="col-md-2 display-none">
								<label for="Doctor" class="control-label">Doctor <span class="text-danger">*</span></label>
								<?php
								$this->CI->load->model('Doctor_model');
								if ($branchId == 0) {
									$dataArr = $this->CI->Doctor_model->get_active_doctor_list();
								} else {
									$dataArr = $this->CI->Doctor_model->get_branch_doctors($branchId);
								}
								?>
								<select name="doctor_id" id="doctor_id" class="form-control">
									<option value="">--Select--</option>
									<?php
									for ($i = 0; $i < count($dataArr); $i++) {
									?>
										<option value="<?= $dataArr[$i]['id'] ?>" <?php if ($this->input->post('doctor_id') == $dataArr[$i]['id']) {
																						echo "selected";
																					} ?>><?= $dataArr[$i]['name'] ?></option>
									<?php
									}
									?>
								</select>
							</div>
						</div>
					</div>
					<div class="form-group" id="preBookingPackage">
						<div class="row">
							<div class="col-md-3">
								<div class="row">
									<div class="col-md-12">
										<label for="date_app" class="control-label">Select Package<span class="text-danger">*</span></label>
									</div>
									<div class="col-md-12">
									<?php //echo "branch ID: ".$branchId;
									$ci =& get_instance();
									$ci->load->database();
									$ci->load->model('HiimsPackage_model');
									$branchPkgArr = $ci->HiimsPackage_model->get_hiims_branch_package($branchId);

									 ?>
										<select name="package_id" id="pre_booking_himms_home_package_id" class="form-control">
											<option value="">--Select--</option>
											<?php
											if ($branchId > 0) {
												foreach($branchPkgArr as $key => $hiimsBranch) {
													//echo ucfirst($hiimsBranch['package'])."<br>"; ?>
													<option value="<?php echo $hiimsBranch['id']; ?>"><?php echo ucfirst($hiimsBranch['package']); ?></option>
													<?php
												}
											}
											?>
										</select>
									</div>
								</div>
							</div>
							<div class="col-md-2">
								<label for="start_date" class="control-label">Start Date</label>
								<input type="text" name="start_date" value="" class="form-control-static pre_datepicker" autocomplete="off" id="start_date" style="padding: 0.375rem 0;">
							</div>
							<div class="col-md-2">
								<label for="end_date" class="control-label">End Date</label>
								<input type="text" name="end_date" value="" class="form-control-static pre_end_datepicker" autocomplete="off" id="end_date" style="">
							</div>
							<div class="col-md-2 mt-3">
								<div class="per_day_amount" id="pre_package_perday_amount" data="Per Day Amount Rs.0000"></div>
							</div>
							<div class="col-md-2">
								<label for="advance_payment_himms" class="control-label">Advance Payment <span class="text-danger">*</span></label>
								<input type="number" name="advance_payment_himms" value="<?php echo ($this->input->post('advance_payment_himms') ? $this->input->post('advance_payment_himms') : ''); ?>" class="form-control">
							</div>
						</div>
					</div>



				</div>

				<div class="form-group clinic-box">
					<div class="row">
						<div class="col-md-3">
							<div class="row">
								<div class="col-md-12">
									<label for="date_app" class="control-label">Search by pincode<span class="text-danger">*</span></label>
								</div>
								<div class="col-md-12">
									<input type="text" name="clinic_pincode" class="form-control clinic_pincode">
								</div>
							</div>
						</div>
						<div class="col-md-3 clinic_branch_hide" id="referToOPDForClinic">
							<div class="row">
								<div class="col-md-12">
									<label for="date_app" class="control-label"> Clinic<span class="text-danger">*</span></label>
								</div>
								<div class="col-md-12">
									<select name="clinic_branch"  class="form-control clinic_branch select_search custom_hospital_clinic_pincode_search">
										<option value="">Select</option>
										<?php
										if ($branchId > 0) {
											// $this->CI->load->model('Package_model');
											$branchArr = $this->CI->Video_model->get_branch_list();
											for ($i = 0; $i < count($branchArr); $i++) {
										?>
												<option value="<?= $branchArr[$i]['id'] ?>" data-pincode=<?php echo $branchArr[$i]['pin_code']; ?>><?= ucfirst($branchArr[$i]['name']) ?></option>
										<?php
											}
										}
										?>
									</select>
								</div>
							</div>
						</div>
						<!-- Branch -->
						<div class="col-md-3" id="hospitalsForHimmsOpd" style="display:none;">
							<div class="row">
								<div class="col-md-12">
									<label for="date_app" class="control-label"> Branch<span class="text-danger">*</span></label>
								</div>
								<div class="col-md-12">
									<?php
									$this->CI->load->model('Branch_model');
									$dataArr1 = $this->CI->Branch_model->get_all_branch();
									?>
									<select name="branch_id" id="branch_id22" class="form-control select_search custom-branch-himms-opd custom_hospital_clinic_pincode_search">
										<option value="">Select</option>
										<?php
										if ($dataArr1 > 0) {
											// $this->CI->load->model('Package_model');
											for ($i = 0; $i < count($dataArr1); $i++) {
											?>
												<option value="<?= $dataArr1[$i]['id'] ?>" <?php if ($nurse['branch_id'] == $dataArr1[$i]['id']) {
																								echo "selected";
																							} ?>><?= $dataArr1[$i]['name'] ?></option>
											<?php
											}
										}
										?>
									</select>
								</div>
							</div>
						</div>
						<!-- Branch Ends -->
						<div class="col-md-3">
							<div class="row">
								<div class="col-md-12">
									<label for="date_app" class="control-label">Appointment Date <!--<span class="text-danger">*</span>--></label>
								</div>
								<div class="col-md-12">
									<input type="text" name="date_app" id="" value="<?php echo ($this->input->post('date_app') ? $this->input->post('date_app') : ''); ?>" class="form-control-static clinic-datepicker custom_clinic_appointment" autocomplete="off">
								</div>
							</div>
						</div>

						<div class="col-md-2">
							<label for="time_slot" class="control-label">Time Slot <!--<span class="text-danger">*</span>--></label>
							<input type="text" name="time_slot" value="<?php echo ($this->input->post('time_slot') ? $this->input->post('time_slot') : ''); ?>" class="form-control time_slot custom_clinic_timeslot" id="time_slot">
						</div>
						<input type="hidden" name="put_pincode" id="putPincode" value="" style="width: 24%; margin-right: 10px;">
						<input type="hidden" name="clinicid" id="clinicid" value="" style="width: 24%; margin-right: 10px;">
						<input type="hidden" name="districtid" id="districtid" value="" style="margin-right: 10px;">
						<input type="hidden" name="stateid" id="stateid" value="" style="margin-right: 10px;">
						<input type="hidden" name="put_search_by_pincode" id="putSearchByPincode" value="" style="width: 10%; margin-right: 10px;">

					</div>

					<div class="clinic-list">

					</div>
				</div>
				<div class="medicine-order">


					<table class="table table-striped table-bordered">
						<tr>
							<th>Add Medicine</th>
							<th>QTY</th>
							<th></th>
						</tr>
						<tr class="hidden_form">
							<td width="30%">
								<?php
								$this->CI->load->model('Medicine_model');
								$dataArr = $this->CI->Medicine_model->get_all_active_medicine_for_agents();
								// print_r($dataArr);
								?>
								<select name="medicine_id" id="order_medicine_id" class="form-control select_search">
									<option value="">---- Select ----</option>
									<?php
									for ($i = 0; $i < count($dataArr); $i++) {
									?>
										<!-- <option value="<?php //echo $dataArr[$i]['id']; ?>"><?php //echo ucfirst($dataArr[$i]['name']); ?> (<?php //echo $dataArr[$i]['remaining_quantity']; ?>)</option> -->
										<option value="<?= $dataArr[$i]['id'] ?>"><?= ucfirst($dataArr[$i]['name']) ?></option>
									<?php
									}
									?>
								</select>
							</td>
							<td>
								<select name="qty" id="order_qty" class="form-control" style="width:60px;">
									<?php
									for ($i = 1; $i < 11; $i++) {
									?>
										<option value="<?= $i ?>"><?= $i ?></option>
									<?php } ?>
								</select>

							</td>
							<td><a href="#" class="btn btn-success" id="add_order_mdicine">Add</a></td>
						</tr>
					</table>
					<div class="container-fluid mt-3 bg-light" id="order_medicine"></div>
					<input name="order_total" type="hidden" class="form-control" id="order_total" value="">
					<div class="row mt-3">
						<div class="col-md-4  offset-md-4">
							<div class="mt-3" id="orderGrandTotal" style="font-weight:bold;"></div>
						</div>
						<!-- <div class="col-md-4 offset-md-4 mt-3">
					<label for="discount" class="control-label">Discount</label>
					<input type="text" name="discount" value="<?php echo $this->input->post('discount'); ?>" class="form-control" id="discount" />
				</div>

				<div class="col-md-4 mt-3">
					<label for="discount" class="control-label">Discount Approved By</label>
					<input type="text" name="discount_approved_by" value="<?php echo $this->input->post('discount_approved_by'); ?>" class="form-control" id="discount_approved_by" />
				</div> -->

					</div>
				</div>
			</div>
		</div>



		<div class="form-group">
			<div class="col-sm-offset-4 col-sm-8">
				<button type="submit" class="btn btn-success" id="enableDesable">Save</button>
				<?php
				// $to_date = strtotime(date('Y-m-d')); //time(); // Input your date here e.g. strtotime("2014-01-02")
				// $from_date = strtotime("2023-05-25");
				// $day_diff = $to_date - $from_date;
				// echo floor($day_diff/(60*60*24))."\n";
				?>
			</div>
		</div>
	</div>
</div>
<?php echo form_close(); ?>
<button type="button" id="bookBodyShudiAppointment" class="body-shudhi-app-btn">Book Bodushudhi Appointment</button>
<button class="btn btn-success body-shudhi-app-btn" id="pushApi" style="">Api</button>
<div id="showOrderMedicineHistoryModal" class="modal fade">
	<div class="modal-dialog modal-lg">
		<div class="modal-content p-5">
			<div class="modal-header flex-column">
				<h5 class="modal-title w-100 pb-1 text-center">Order Medicine History</h5>
				</div>
				<div class="modal-body">
          <div class="form-group w-100 mt-1">
				  <div class="row" id="medicineHistory">
				    <table class="table table-striped table-bordered">
					<tr>
						<thead>
							<th>Name</th>
							<!-- <th>Branch</th> -->
							<th>Price</th>
							<th>Quantity</th>
							<th>total</th>
							<th>Created At</th>
						</thead>
					</tr>
					</table>
				  </div>
				 </div>
        </div>
		</div>
	</div>
</div>

<div id="existPatientConfirmModal" class="modal fade">
	<div class="modal-dialog modal-lg">
		<div class="modal-content p-5">
			<div class="modal-header flex-column">
				<h5 class="modal-title w-100 pb-1 text-center">Patient Already Exist</h5>
				</div>
				<div class="modal-body">
                  <div class="form-group w-100 mt-1">
				  <div class="row" id="existRegistration"><a class="w-100 text-right p-1" id="linkAddMember">Add New Member</a>
				    <table class="table table-striped table-bordered">
					<tr>
						<thead>
							<th>Name</th>
							<th>Type</th>
							<th>Branch</th>
							<th>Action</th>
						</thead>
					</tr>
					</table>
				  </div>
				 </div>
                 </div>
		</div>
	</div>
</div>
<!--End of Form to save data//-->
<!--JQuery-->
<script>
$(document).ready(function() {
	$("#addMember").on('click', function(e) {
		e.preventDefault();
 		var contactValue = $(this).data('contactno');
		// alert(contactValue);
	// alert(contactValue.length);
 	// if(contactValue.length > 9 && contactValue.length < 11){

	 $.ajax({
		 url: "<?php echo base_url('admin/ajaxdata/check_pre_register_patient_exist_without_followup') ?>",
		 type: "get",
		 dataType: "json",
		 data: {contact_number:contactValue, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
		 success: function (response) {
				 if(response.length>0){
					//existRegistration
					 $("#existRegistration table tr:nth-child(2)").remove();
					 var arraylen = response.length;
						for( var i = 0; i<arraylen; i++){
						var pid = response[i]['pid'];
						var uhid = response[i]['uhid'];
						var leadType = response[i]['lead_type'];
						if(leadType == "vopd") {
							setBookingType = "vopd";
						} else {
							setBookingType = response[i]['booking_type'];
						}
						var bookingType = setBookingType;
						var name = response[i]['patient'];
						var branch_name = response[i]['branch_name'];
						if(branch_name == null) {
							setBranch = "N/A";
						} else {
							setBranch = branch_name;
						}
						var created_at = response[i]['created_at'];
						$("#existRegistration table").append("<tbody><tr><td>"+name+"</td><td>"+bookingType+"</td><td>"+setBranch+"</td><td><a href='revisit/"+pid+"'>revisit</a></td></tr></tbody>");
						}
					$('#existPatientConfirmModal').modal('show');
					$('#linkAddMember').attr("href", "add_member/"+pid);
					$('#regSubmit').attr('disabled','disabled');
					 //var base_url = '<?php //echo base_url();?>';
					//location.href = base_url+'admin/registration/patient/'+contactValue;
				 }
				 if(response['id']>0){
					var base_url = '<?php //echo base_url();?>';
					location.href = base_url+'admin/lead/registration/'+response['id'];
				 }

			 },
		 error: function(jqXHR, textStatus, errorThrown) {
				console.log(textStatus, errorThrown);
		 }
	 });
	 // $("#register_contact_number").css('border', '1px solid #dbdbdb');
	 // $("#phone_error").html("");
	// 	}
	// else{
	// 	 // $("#register_contact_number").css('border', '1px solid red');
	// 	 // $("#phone_error").html("Phone number must be 10 digits");
	// 	 return false;
	// 	}
		$('#existPatientConfirmModal').on('hidden.bs.modal', function (e) {
	  	// alert('hide');
			$("#existRegistration table tbody").detach();
		});
	 });
});

$('.showOrderMedicine').on('click', function(env) {
		env.preventDefault();
		getOrderID = $(this).data('orderid');
		// alert(getOrderID);
		$.ajax({
 		 url: "<?php echo base_url('team/ajaxdata/get_medicines_by_order_id') ?>",
 		 type: "get",
 		 dataType: "json",
 		 data: {order_id:getOrderID, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
 		 success: function (response) {
 				 if(response.length>0){
 					//existRegistration
 					//  $("#existRegistration table tr:nth-child(2)").remove();
 					 var arraylen = response.length;
					 // alert(arraylen);
					 var array_sum = 0;
 						for( var i = 0; i<arraylen; i++){
 						var name = response[i]['name'];
 						var branch_name = response[i]['branch_id'];
 						if(branch_name == null) {
 							setBranch = "N/A";
 						} else {
 							setBranch = branch_name;
 						}
						var getPrice = response[i]['price'];
						var getQuantity = response[i]['get_p_qty'];
						var totalPrice = getPrice*getQuantity;
						array_sum += totalPrice;
 						var created_at = response[i]['set_created_at'];
						var d = new Date(created_at);
						var options = { year: 'numeric', month: 'short', day: 'numeric' };
						var setDateFormat = d.toLocaleDateString('en-US', options);
 						$("#medicineHistory table").append("<tbody><tr><td>"+name+"</td><td>"+getPrice+"</td><td>"+getQuantity+"</td><td>"+totalPrice+"</td><td>"+setDateFormat+"</td></tr></tbody>");
 						}
						$("#medicineHistory table").append("<tbody><tr class='custom-bg'><td>Total Price</td><td></td><td></td><td>"+array_sum+"</td><td></td></tr></tbody>");
 					$('#showOrderMedicineHistoryModal').modal('show');
 					// $('#linkAddMember').attr("href", "add_member/"+pid);
 					$('#regSubmit').attr('disabled','disabled');
 					 // var base_url = '<?php //echo base_url();?>';
 					// location.href = base_url+'admin/registration/patient/'+contactValue;
 				 }
 				 if(response['id']>0){
 					// var base_url = '<?php //echo base_url();?>';
 					// location.href = base_url+'admin/lead/registration/'+response['id'];
 				 }

 			 },
 		 error: function(jqXHR, textStatus, errorThrown) {
 				console.log(textStatus, errorThrown);
 		 }
 	 });
	 $('#showOrderMedicineHistoryModal').on('hidden.bs.modal', function (e) {
		 // alert('hide');
		 $("#medicineHistory table tbody").detach();
	 });
		// $('#showOrderMedicineHistoryModal').modal('show');
});
// $(window).load(function() {
//   // executes when complete page is fully loaded, including all frames, objects and images
//   alert("window is loaded");
// });

	var getNumberFromUrl = "<?php echo $_GET['no'] ?>";
	// alert(getNumberFromUrl);
	if(getNumberFromUrl == "") {
		// alert("exists");
		// $('#enableDesable').attr("disabled", false);
	} else {
		// $('#enableDesable').attr("disabled", true);
	}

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
			$('#register_whatsapp_number').val($('#pre_register_contact_number').val());
			$('#register_whatsapp_number').attr('disabled', true);
		} else {
			$('#register_whatsapp_number').attr('disabled', false);
		}
	});
	$('#himmsBox').hide();
	$('.medicine-order').hide();
	$('.disposition_2').hide();
	$('.disposition_3').hide();
	$('.refer-type').hide();
	$('#preBookingPackage').hide();
	$('.clinic-box').hide();

	$('#preBookingAmount').hide();

	$(".disposition_1").change(function() {
		var valueSelected = this.value;
		if (valueSelected == 'vopd') {
			$('#preBookingAmount').show();
			$('#himmsBox').hide();
			$('.medicine-order').hide();
			$('.non-order').show();
			$('.disposition_2').hide();
			$('.refer-type').hide();
			$('#preBookingPackage').hide();
			$('.disposition_3').hide();

			$('.clinic-box').hide();


		} else if (valueSelected == 'himms') {

			$('.disposition_3').hide();

			$('#preBookingAmount').hide();
			$('#himmsBox').show();
			$('.medicine-order').hide();
			$('.non-order').show();
			$('.disposition_2').hide();
			$('.refer-type').show();
			$('#preBookingPackage').hide();
			$('.clinic-box').hide();



		} else if (valueSelected == 'himmsHome') {

			$('.disposition_3').hide();

			$('#preBookingAmount').hide();
			$('#himmsBox').hide();
			$('#preBookingPackage').show();
			$('.medicine-order').hide();
			$('.non-order').show();
			$('.disposition_2').hide();
			$('.refer-type').hide();
			$('.clinic-box').hide();


		} else if (valueSelected == 'clinic') {
			$('#preBookingAmount').hide();
			$('#himmsBox').hide();
			$('.medicine-order').hide();
			$('.non-order').hide();
			$('.disposition_2').hide();
			$('.disposition_3').hide();

			$('.refer-type').hide();
			$('.clinic-box').show();
			$('#preBookingPackage').hide();
			$.ajax({
				url: "<?php echo base_url('team/vopd/get_clinic_pincode') ?>",
				type: "get",
				dataType: "json",
				data: {
					district: 'district',
				},
				beforeSend: function() {
					$('.clinic_district').find('option').remove();
				},
				success: function(response) {
					var $mySelect = $('.clinic_district');
					$mySelect.append("<option value=''>Select below</option>")
					$.each(response, function(key, value) {
						var $option = $("<option/>", {
							value: key,
							text: value
						});
						$mySelect.append($option);
					});

				},
				error: function(jqXHR, textStatus, errorThrown) {
					console.log(textStatus, errorThrown);
				}
			});

		} else if (valueSelected == 'order') {
			$('#preBookingAmount').hide();
			$('#himmsBox').hide();
			$('.medicine-order').show();
			$('.non-order').hide();
			$('.disposition_3').hide();

			$('.disposition_2').hide();
			$('.refer-type').hide();
			$('.clinic-box').hide();

			$('#preBookingPackage').hide();


		} else if (valueSelected == 'Enquiry') {
			$('.refer-type').hide();
			$('.disposition_2').show();
			$('.disposition_3').hide();

			$('#preBookingPackage').hide();
			$('#preBookingAmount').hide();
			$('#himmsBox').hide();
			$('.medicine-order').hide();
			$('.non-order').hide();
			$('.clinic-box').hide();

		} else if (valueSelected == 'Followup') {
			$('.refer-type').hide();
			$('.disposition_2').hide();
			$('.disposition_3').show();

			$('#preBookingPackage').hide();
			$('#preBookingAmount').hide();
			$('#himmsBox').hide();
			$('.medicine-order').hide();
			$('.non-order').hide();
			$('.clinic-box').hide();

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


	$(".clinic-datepicker").datepicker({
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



	$(".clinic_pincode").on("keyup", function() {
		// alert("yepp");
		if ($(this).val().length == 6) {
			$('#loading').show();
			var getClinicOrHospitalBranch = $('#getClinicBranchOrHospitalBranch').val();
			var getPincode = $(this).val();
			putSearchByPincode = 'push_search_by_pincode';
			$('#putSearchByPincode').val(putSearchByPincode);
			getClinicsDataSearchByPincode(getPincode, getClinicOrHospitalBranch);
		} else {
			// alert("hi");
			// $('#loading').show();
			var refferToOpdTypeForClinic = $('#refferToOpdTypeForClinic').val();

			if(refferToOpdTypeForClinic == "Hiims OPD") {
					var leatTypeValue = 'himms';
					var himmsHospitalType = 'Hospital';
					gethiimsOPDBranch(leatTypeValue, himmsHospitalType);

			} else if(refferToOpdTypeForClinic == "clinic_address_given") {
					// alert("address given");
					var leatTypeValue = 'himms';
					var himmsHospitalType = 'both';

					gethiimsOPDBranch(leatTypeValue, himmsHospitalType);
			} else {
				var leatTypeValue = 'clinic';
				var himmsHospitalType = 'clinic';

				gethiimsOPDBranch(leatTypeValue, himmsHospitalType);
			}
		}
	});

	$('#pushApi').click(function(e) {
			e.preventDefault();
			var getPincode = $('#putPincode').val();
			// alert(getPincode);
			$('.clinic_pincode').val(getPincode);
			var getClinicOrHospitalBranch = $('#getClinicBranchOrHospitalBranch').val();
			SearchByClinicOrHospitalBranch(getPincode, getClinicOrHospitalBranch);
			$('.clinic_pincode').trigger('keyup');
	});

	$('.custom_hospital_clinic_pincode_search').on('change',function() {
			var getPushSearchByPincode = $('#putSearchByPincode').val();
			if(getPushSearchByPincode == "push_search_by_pincode") {
				// Do Nothins! Search branchs By Pincode
			} else {
				// Select Branch By Dropdoen Select Option
				var getValue = $(this).val();
				var getPincode = $(this).find('option:selected').data('pincode');
				$('#putPincode').val(getPincode);
				// // $('#loading').show();
				var getClinicOrHospitalBranch = $('#getClinicBranchOrHospitalBranch').val();
				$('#pushApi').click();
			}


	});



	function getClinicsDataSearchByPincode(getPincode, getClinicOrHospitalBranch) {
		$.ajax({
			// url: "<?php //echo base_url('team/vopd/get_clinic_pincode') ?>",
			url: "<?php echo base_url('team/vopd/get_pincode_from_bodyshudhi_2') ?>",
			type: "get",
			dataType: "json",
			data: {
				pincode: getPincode,
			},
			beforeSend: function() {
				if(getClinicOrHospitalBranch == "hospital_branch") {
						$('.custom-branch-himms-opd').find('option').remove();
					} else {
						$('.clinic_branch').find('option').remove();
					}
					$(".custom-branch-himms-opd").removeClass("custom_hospital_clinic_pincode_search");
					$(".clinic_branch").removeClass("custom_hospital_clinic_pincode_search");
			},
			success: function(response) {

				$('#loading').hide();
				if(getClinicOrHospitalBranch == "hospital_branch") {
						// $(".custom-branch-himms-opd").removeClass("custom_hospital_clinic_pincode_search");
						var $mySelect = $('.custom-branch-himms-opd');
						$mySelect.append("<option value=''>Select below</option>")
						$.each(response, function(key, value) {
							// alert(value.clinicid);
							var $option = $("<option/>", {
								value: value.id,
								text: value.area+'( '+value.name+' )'
							});
							$mySelect.append($option);
							$('#clinicid').val(value.clinicid);
							$('#districtid').val(value.district_id);
							$('#stateid').val(value.state_id);
						});
				} else {
						// $(".clinic_branch").removeClass("custom_hospital_clinic_pincode_search");
						var $mySelect = $('.clinic_branch');
						$mySelect.append("<option value=''>Select below</option>")
						$.each(response, function(key, value) {
							// alert(value.clinicid);
							var $option = $("<option/>", {
								value: value.id,
								text: value.area+'( '+value.name+' )'
							});
							$mySelect.append($option);
							$('#clinicid').val(value.clinicid);
							$('#districtid').val(value.district_id);
							$('#stateid').val(value.state_id);
						});
				}

			},
			error: function(jqXHR, textStatus, errorThrown) {
				$('#loading').hide();
				console.log(textStatus, errorThrown);
			}
		});
	}


	function SearchByClinicOrHospitalBranch(getPincode, getClinicOrHospitalBranch) {
		$('#loading').show();
		$.ajax({
			// url: "<?php //echo base_url('team/vopd/get_clinic_pincode') ?>",
			url: "<?php echo base_url('team/vopd/get_pincode_from_bodyshudhi_2') ?>",
			type: "get",
			dataType: "json",
			data: {
				pincode: getPincode,
			},
			beforeSend: function() {
				// if(getClinicOrHospitalBranch == "hospital_branch") {
				// 		$('.custom-branch-himms-opd').find('option').remove();
				// 	} else {
				// 		$('.clinic_branch').find('option').remove();
				// 	}
					$(".custom-branch-himms-opd").removeClass("custom_hospital_clinic_pincode_search");
					$(".clinic_branch").removeClass("custom_hospital_clinic_pincode_search");
			},
			success: function(response) {

				$('#loading').hide();
				if(getClinicOrHospitalBranch == "hospital_branch") {
						// $(".custom-branch-himms-opd").removeClass("custom_hospital_clinic_pincode_search");
						// var $mySelect = $('.custom-branch-himms-opd');
						// $mySelect.append("<option value=''>Select below</option>")
						$.each(response, function(key, value) {
							// alert(value.clinicid);
							// var $option = $("<option/>", {
							// 	value: value.id,
							// 	text: value.area+'( '+value.name+' )'
							// });
							// $mySelect.append($option);
							$('#clinicid').val(value.clinicid);
							$('#districtid').val(value.district_id);
							$('#stateid').val(value.state_id);
						});
				} else {
						// $(".clinic_branch").removeClass("custom_hospital_clinic_pincode_search");
						// var $mySelect = $('.clinic_branch');
						// $mySelect.append("<option value=''>Select below</option>")
						$.each(response, function(key, value) {
							// alert(value.clinicid);
							// var $option = $("<option/>", {
							// 	value: value.id,
							// 	text: value.area+'( '+value.name+' )'
							// });
							// $mySelect.append($option);
							$('#clinicid').val(value.clinicid);
							$('#districtid').val(value.district_id);
							$('#stateid').val(value.state_id);
						});
				}

			},
			error: function(jqXHR, textStatus, errorThrown) {
				$('#loading').hide();
				console.log(textStatus, errorThrown);
			}
		});
	}


	$(".clinic_branch88").on("change", function(e) {
		// alert("yep");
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
	$('.select_search').select2(
		// {
		//  maximumSelectionLength: 15,
		//  minimumInputLength: 1,
		//  tags: true,
		//  tokenSeparators: [',', ' '],
 		// },
	);

	$('#order_medicine').on('click', '#cust_order_remove', function() {
		var removeID = $(this).prop('class');
		var medPrice = $("#med_price_" + removeID).val();
		var order_total = $("#order_total").val();
		var orderTotal = Number(order_total) - Number(medPrice);
		$("#order_total").val(orderTotal);
		$("#orderGrandTotal").html('Total Rs. ' + orderTotal);
		$("#open_free_inner-" + removeID).remove();

	});


	$("#leadType").change(function() {
		getVal = $(this).val();
		if(getVal == "order") {
			$('#order_medicine_id').attr('required', true);
			$('#cust_order_type').attr('required', true);
		} else {
			$('#order_medicine_id').attr('required', false);
			$('#cust_order_type').attr('required', false);
		}
	});


	$("#cust_order_type").change(function() {
		if ($('#cust_order_type').val() == 'advance_amount') {
			$('.order-advanced-payment').show();
			$('#order_advance_payment').attr('required', true);
			$('#input_advance_amount').show();
			$('#orderBookingAmount').show();
			$("#order_payment_mode").attr('required', true);
			$("#advance_amount").attr('required', true);
		} else if ($('#cust_order_type').val() == 'cod') {
			$('.order-advanced-payment').hide();
			$('#order_advance_payment').attr('required', false);
			$('#orderBookingAmount').hide();
			$('#input_advance_amount').hide();
			$("#order_payment_mode").attr('required', false);
			$("#advance_amount").attr('required', false);
		} else {
			$('.order-advanced-payment').hide();
			$('#order_advance_payment').attr('required', false);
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

	$('#enableDesable').click(function() {
		var getLeatType2 = $('#leadType').val();
  	 var getFollowUp = $('#FollowupRadio').val();
		 var getOrderType = $('#cust_order_type').val();

		 if(getLeatType2 == "order" && getOrderType == "advance_amount") {
			 var getOrderAmount = $('#order_total').val();
			 var getAdvancePayment = $('#order_advance_payment').val();
			 if(getAdvancePayment > getOrderAmount) {
				 alert("Advance Payment Greater than order Amount");
				 return false;
			 }
			 return true;
		 }

		 if(getLeatType2 == "clinic" && getFollowUp != "followup") {
		 			$('#bookBodyShudiAppointment').trigger('click');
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
		$('#FollowupRadio').val("");
		$('#followUpDate').hide();
		$('#followUpTime').hide();
		$('#clinicDisposition').val("");
		$('#refferToHiimsType').val("");
		$('#refferToOpdTypeForClinic').val("");
		$('#getClinicBranchOrHospitalBranch').val("");
		$('#clinicid').val("");
		$('#districtid').val("");
		$('#stateid').val("");
		$('.clinic_pincode').val("");
		$('.branch_id22').val("");
		$('.clinic_branch').val("");
		if (getLeadType === "himms") {
			$('.hide-div').show();
			$('#followupDispositionText').text('Disposition 2');
			$('#clinicDisposition').show();
			$('#showFollowUp').show();
			$('#callBackDate').hide();
			$('#callBackTime').hide();
			$('#refferToOpdType').hide();
			$('#clinicAddressGiven').hide();
			$(".custom-branch-himms-opd").prop("disabled", true);
			$('.clinic-datepicker').prop("disabled", true);
			$('.clinic-box #time_slot').prop("disabled", true);

			$('#himmsBox #date_app').prop("disabled", false);
			$('#himmsBox #time_slot').prop("disabled", false);
			// checkIsChecked = $('#FollowupRadio').is(":checked");
			$('#FollowupRadio').change(function() {

				// if ($(this).is(":checked")) {
				if ($(this).val() == "followup") {
					// alert("kkkk");
					var getKensoftId = $(this).find('option:selected').data('kensoftid');
					// alert(getKensoftId);
					$('#clinicDisposition').val(getKensoftId);
					$('#followUpDate').show();
					$('#followUpTime').show();
					$('#himmsBox').hide();
					$('#refferToHiimsType22').hide();
					$('#followupDispositionText').text('Disposition 1');
					$('#refferToHiimsType').val("");
					$('#refferToOpdTypeForClinic').val("");
				} else {
					// alert("ssss");
					// $('#show-me').hide();
					var empty = "";
					$("#clinicDisposition").val(empty);
					$('#followUpDate').hide();
					$('#followUpTime').hide();
					$('#himmsBox').show();
					$('#preBookingAmount').hide();
					$('.clinic-box').hide();
					$('#refferToHiimsType22').show();
					$('#refferToHiimsType').val("");
					$('#followupDispositionText').text('Disposition 2');
				}
			});
		} else if (getLeadType === "clinic") {
			// alert(getLeadType);
			$('#refferToOpdType').show();
			$('#clinicAddressGiven').show();
			$('#clinicDisposition').show();
			$('#showFollowUp').show();
			$('.hide-div').hide();
			$('#followupDispositionText').text('Disposition 2');
			$('.clinic-datepicker').prop("disabled", false);
			$('.clinic-box #time_slot').prop("disabled", false);

			$('#himmsBox #date_app').prop("disabled", true);
			$('#himmsBox #time_slot').prop("disabled", true);

			$('#FollowupRadio').change(function() {

				// if ($(this).is(":checked")) {
				if ($(this).val() == "followup") {
					// alert("kkkk");
					var getKensoftId = $(this).find('option:selected').data('kensoftid');
					// alert(getKensoftId);
					$('#clinicDisposition').val(getKensoftId);
					$('#followUpDate').show();
					$('#followUpTime').show();
					$('#himmsBox').hide();
					$('#preBookingAmount').hide();
					$('.clinic-box').hide();
					$('#refferToOpdType').hide();
					$('#followupDispositionText').text('Disposition 1');
					$('#refferToHiimsType').val("");
					$('#refferToOpdTypeForClinic').val("");
				} else {
					// alert("ssss");
					// $('#show-me').hide();
					var empty = "";
					$("#clinicDisposition").val(empty);
					$('#followUpDate').hide();
					$('#followUpTime').hide();
					$('#himmsBox').hide();
					$('#preBookingAmount').hide();
					$('.clinic-box').show();
					$('#refferToOpdTypeForClinic').val("");
					$('#refferToHiimsType22').hide();
					$('#refferToOpdType').show();
					$('#followupDispositionText').text('Disposition 2');
				}
			});
		} else if(getLeadType === "vopd") {
			$('#showFollowUp').show();
			$('.hide-div').hide();
			$('#clinicDisposition').show();
			$('#followupDispositionText').text('Disposition 1');
			var clinicVisitWant = 1357;
			$('#clinicDisposition').val(clinicVisitWant);
			$('#FollowupRadio').change(function() {

				// if ($(this).is(":checked")) {
				if ($(this).val() == "followup") {
					// alert("kkkk");
					var getKensoftId = $(this).find('option:selected').data('kensoftid');
					// alert(getKensoftId);
					$('#clinicDisposition').val(getKensoftId);
					$('#followUpDate').show();
					$('#followUpTime').show();
					$('#himmsBox').hide();
					$('#preBookingAmount').hide();
					$('#refferToHiimsType').val("");
					$('#refferToOpdTypeForClinic').val("");
				} else {
					// alert("ssss");
					// $('#show-me').hide();
					var empty = "";
					$("#clinicDisposition").val(clinicVisitWant);
					$('#followUpDate').hide();
					$('#followUpTime').hide();
					$('#himmsBox').hide();
					$('.clinic-box').hide();
					$('.hide-div').hide();
					$('#preBookingAmount').show();
				}
			});
		} else {
			$('.hide-div').hide();
			$('#followUpDate').hide();
			$('#followUpTime').hide();
			$('#refferToHiimsType').val("");
			$('#refferToOpdType').hide();
			$('#clinicDisposition').val("");
			$('#clinicDisposition').hide();
			$('#showFollowUp').hide();
			$('.clinic-box').hide();
		}
	});

	// $('#FollowupRadio').change(function() {
	//
	// 	// if ($(this).is(":checked")) {
	// 	if ($(this).val() == "followup") {
	// 		// alert("kkkk");
	// 		var getKensoftId = $(this).find('option:selected').data('kensoftid');
	// 		// alert(getKensoftId);
	// 		$('#clinicDisposition').val(getKensoftId);
	// 		$('#followUpDate').show();
	// 		$('#followUpTime').show();
	// 		$('#himmsBox').hide();
	// 	} else {
	// 		// alert("ssss");
	// 		// $('#show-me').hide();
	// 		var empty = "";
	// 		$("#clinicDisposition").val(empty);
	// 		$('#followUpDate').hide();
	// 		$('#followUpTime').hide();
	// 		$('#himmsBox').show();
	// 	}
	// });

	$("#leadType").change(function() {
		var leatTypeValue = this.value;
		if (leatTypeValue == 'himms') {
			// alert(leatTypeValue);
			himmsHospitalType = 'Hospital';
			$.ajax({
				url: "<?php echo base_url('team/ajaxdata/get_himms_hospital_show_to_agents') ?>",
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
			// alert("jjjj");
			$.ajax({
				url: "<?php echo base_url('team/ajaxdata/reffer_to_himms_home_package') ?>",
				type: "get",
				dataType: "json",
				data: {
					lead_by: leatTypeValue,
					"<?php echo $this->security->get_csrf_token_name(); ?>": "<?php echo $this->security->get_csrf_hash(); ?>"
				},
				success: function(response) {
					if (response) {
						$("#pre_booking_himms_home_package_id").html("<option value=''>--Select--</option>");
						var arraylen = response.length;
						for (var i = 0; i < arraylen; i++) {
							var id = response[i]['id'];
							var name = response[i]['package'];
							$("#pre_booking_himms_home_package_id").append("<option value='" + id + "'>" + name + "</option>");
							// get_branch_packages(valueSelected);
						}
					} else {
						$("#pre_booking_himms_home_package_id").html("<option value=''>--Select--</option>");
					}

				},
				error: function(jqXHR, textStatus, errorThrown) {
					console.log(textStatus, errorThrown);
				}
			});
		}
	});


	$("#pre_booking_himms_home_package_id").change(function() {
		var valueSelected = this.value;
		$.ajax({
			url: "<?php echo base_url('team/ajaxdata/get_hiims_home_package_details') ?>",
			type: "get",
			dataType: "json",
			data: {
				package_id: valueSelected,
				"<?php echo $this->security->get_csrf_token_name(); ?>": "<?php echo $this->security->get_csrf_hash(); ?>"
			},
			success: function(response) {
				if (response) {
					$("#pre_package_perday_amount").html('Per Day Amount Rs.' + response['price']);

				} else {
					$("#pre_package_perday_amount").html("");
				}

			},
			error: function(jqXHR, textStatus, errorThrown) {
				console.log(textStatus, errorThrown);
			}
		});

	});


	$('#refferToHiimsType').change(function() {
		var getPatientType = $(this).val();
		var getBranchId = $('#branch_id :selected').val();
		var getKensoftId = $(this).find('option:selected').data('kensoftid');
		// alert(getKensoftId);
		$('#clinicDisposition').val(getKensoftId);

		if(getPatientType == 'day_care' || getPatientType == 'cure@72_hrs') {
			$('#setBedsAvailable').hide();
		} else if(getPatientType == 'ipd' && getBranchId != "") {
			// alert(getBranchId);
			var availableStatus = 'yes';
			getBedsAvailability(getBranchId,availableStatus);
		}

	});


	$('#refferToOpdTypeForClinic').change(function() {
		var getPatientType = $(this).val();
		var getKensoftId = $(this).find('option:selected').data('kensoftid');
		// alert("type: "+getPatientType);
		$('#clinicDisposition').val(getKensoftId);

		if(getPatientType == "Hiims OPD") {
			var leatTypeValue = 'himms';
			var himmsHospitalType = 'Hospital';
			$('#getClinicBranchOrHospitalBranch').val("hospital_branch");

			gethiimsOPDBranch(leatTypeValue, himmsHospitalType);

			$('#hospitalsForHimmsOpd').show();
			$(".custom-branch-himms-opd").prop("disabled", false);
			$('#referToOPDForClinic').hide();
		} else if(getPatientType == "clinic_address_given") {
			// alert("address given");
			var leatTypeValue = 'himms';
			var himmsHospitalType = 'both';

			gethiimsOPDBranch(leatTypeValue, himmsHospitalType);

			$('#hospitalsForHimmsOpd').hide();
			$(".custom-branch-himms-opd").prop("disabled", true);
			$('#referToOPDForClinic').show();
		} else {
			var leatTypeValue = 'clinic';
			var himmsHospitalType = 'clinic';
			$('#getClinicBranchOrHospitalBranch').val("clinic_branch");

			gethiimsOPDBranch(leatTypeValue, himmsHospitalType);

			$('#hospitalsForHimmsOpd').hide();
			$(".custom-branch-himms-opd").prop("disabled", true);
			$('#referToOPDForClinic').show();
		}
	});


	function gethiimsOPDBranch(leatTypeValue, himmsHospitalType) {
	  $.ajax({
	    url: "<?php echo base_url('team/ajaxdata/get_himms_hospital_show_to_agents') ?>",
	    type: "get",
	    dataType: "json",
	    data: {
	      lead_by: leatTypeValue,
	      himms_type: himmsHospitalType,
	      "<?php echo $this->security->get_csrf_token_name(); ?>": "<?php echo $this->security->get_csrf_hash(); ?>"
	    },
	    success: function(response) {
				// alert(himmsHospitalType);
				if(himmsHospitalType == "Hospital") {
					if (response) {
						$("#branch_id22").html("<option value=''>--Select--</option>");
						var arraylen = response.length;
						for (var i = 0; i < arraylen; i++) {
							var id = response[i]['id'];
							var name = response[i]['name'];
							var getPincode = response[i]['pin_code'];
							$("#branch_id22").append("<option value='" + id + "' data-pincode='"+getPincode+"'>" + name + "</option>");
							// get_branch_packages(valueSelected);
						}
					} else {
						$("#branch_id22").html("<option value=''>--Select--</option>");
					}
				} else if(himmsHospitalType == "clinic") {
					if (response) {
		        $(".clinic_branch").html("<option value=''>--Select--</option>");
		        var arraylen = response.length;
		        for (var i = 0; i < arraylen; i++) {
		          var id = response[i]['id'];
		          var name = response[i]['name'];
							var getPincode = response[i]['pin_code'];
		          $(".clinic_branch").append("<option value='" + id + "' data-pincode='"+getPincode+"'>" + name + "</option>");
		          // get_branch_packages(valueSelected);
		        }
		      } else {
		        $(".clinic_branch").html("<option value=''>--Select--</option>");
		      }
				} else if(himmsHospitalType == "both") {
					if (response) {
						$(".clinic_branch").html("<option value=''>--Select--</option>");
						var arraylen = response.length;
						for (var i = 0; i < arraylen; i++) {
							var id = response[i]['id'];
							var name = response[i]['name'];
							var getPincode = response[i]['pin_code'];
							$(".clinic_branch").append("<option value='" + id + "' data-pincode='"+getPincode+"'>" + name + "</option>");
							// get_branch_packages(valueSelected);
						}
					} else {
						$(".clinic_branch").html("<option value=''>--Select--</option>");
					}
				}

	    },
	    error: function(jqXHR, textStatus, errorThrown) {
	      console.log(textStatus, errorThrown);
	    }
	  });
	}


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


	$("#alternate_number").on('keyup', function() {
		var getContactNo = $('#pre_register_contact_number').val();
		var alternateNo = $(this).val();
		if (alternateNo.length > 9 && alternateNo.length < 11) {

			$.ajax({
				url: "<?php echo base_url('team/ajaxdata/check_alternate_number_already_exist') ?>",
				type: "get",
				dataType: "json",
				data: {
					contact_number: getContactNo,
					alternate_no: alternateNo,
					"<?php echo $this->security->get_csrf_token_name(); ?>": "<?php echo $this->security->get_csrf_hash(); ?>"
				},
				success: function(response) {
					if(response != null) {
						// alert(response['alternate_number']);
						$(this).css('border', '1px solid red');
						$("#alternate_number_error").html('Alternate Number Already Exists.');
						$('#enableDesable').attr('disabled',true);
					} else {
						// alert("null");
						$(this).css('border', '1px solid #dbdbdb');
						$("#alternate_number_error").html("");
						$('#enableDesable').attr('disabled',false);
					}
				},
				error: function(jqXHR, textStatus, errorThrown) {
					console.log(textStatus, errorThrown);
				}
			});


		} else {
			$(this).css('border', '1px solid red');
			$("#alternate_number_error").html("Phone number must be 10 digits");
			$('#enableDesable').attr('disabled',true);
			return false;
		}
});


$('#bookBodyShudiAppointment').on('click', function(e) {
	//e.preventDefault();
	var getcontactNumber = $('#pre_register_contact_number').val();
	var pName = $('#patient').val();
	var comments = $('#remark').val();
	var appointmentDate = $('.custom_clinic_appointment').val();
	var appointmetTime = $('.custom_clinic_timeslot').val();
	var clinicId = $('#clinicid').val();
	var districtId = $('#districtid').val();
	var stateId = $('#stateid').val();
	// return true;
	// alert("mobile: "+getcontactNumber+" pname: "+pName+" remark: "+comments+" app date: "+appointmentDate+" time: "+appointmetTime+" c id: "+clinicId+" distinct: "+districtId+" state: "+stateId);
	$.ajax({
		url: "<?php echo base_url('team/ajaxdata/book_clinic_appointment_to_bodyshudhi') ?>",
		type: "get",
		dataType: "json",
		data: {
			clinic: clinicId,
			cname: pName,
			phoneno: getcontactNumber,
			comments: comments,
			date: appointmentDate,
			time: appointmetTime,
			district: districtId,
			state: stateId,
			"<?php echo $this->security->get_csrf_token_name(); ?>": "<?php echo $this->security->get_csrf_hash(); ?>"
		},
		success: function(response) {
			if(response) {
					console.log(response);
					// alert(response);
			} else {
					// alert("error");
			}

		},
		error: function(jqXHR, textStatus, errorThrown) {
			console.log(textStatus, errorThrown);
		}
	});
	//return false;
});
</script>
