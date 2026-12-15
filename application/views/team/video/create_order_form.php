<!-- <a  href="<?php echo site_url('team/orders/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a> -->
<h5 class="font-20 mt-15 mb-1">Create Order</h5>
<!--Form to save data-->
<?php
$branchId = $this->session->userdata('login_branch');
if (!empty($orderDetail)) { ?>
	<div id="customer_order_history_list">
		<div class="panel-group mb-10" id="accordion" role="tablist" aria-multiselectable="true">
			<div class="panel panel-default">
				<div class="panel-heading" role="tab" id="headingOne">
					<h4 class="panel-title">
						<a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseEight" aria-expanded="true" aria-controls="collapseSeven">
							<i class="more-less fa fa-plus"></i> Order History
						</a>
					</h4>
				</div>
				<div id="collapseEight" class="panel-collapse collapse show" role="tabpanel" aria-labelledby="headingOne">
					<div class="panel-body">
						<div class="form-group">
							<div class="row">
								<div class="col-md-12">
									<table class="table table-striped table-bordered">
										<tr>
											<th>Cuntomer Name</th>
											<th>Order Price</th>
											<th>Order Type</th>
											<th>Address</th>
											<th>State</th>
											<th>Address</th>
											<th>Tehsil</th>
											<th>Area</th>
											<th>Status</th>
											<th>Date</th>
											<th>Action</th>
										</tr>
										<?php $this->CI->load->model('Order_model');
										foreach ($orderDetail as  $order) {
											$customerAdd = $this->Order_model->get_address_detail_by_areaid($order['area_id']);
											$ksStatus = $order["status"] == 1 ? "Success" : "Pending";
											echo '<tr>';
											echo '<td>' . $order['customer_name'] . '</td>';
											echo '<td>' . $order['order_price'] . '</td>';
											echo '<td>' . ucfirst($order['order_type']) . '</td>';
											echo '<td>' . $order['address'] . '</td>';
											echo '<td>' . $customerAdd['state_name'] . '</td>';
											echo '<td>' . $customerAdd['districts_name'] . '</td>';
											echo '<td>' . $customerAdd['tehsil_name'] . '</td>';
											echo '<td>' . $customerAdd['name'] . '</td>';
											echo '<td>' . $ksStatus . '</td>';
											echo '<td>' . date("d-m-Y h:i A", strtotime($order['created_at'])) . '</td>';
											echo '<td><a href="' . site_url('admin/orders/details/' . $order['id']) . '" class="action-icon" target="_blank"> <i class="zmdi zmdi-eye"></i></a></td>';
											echo '</tr>';
										} ?>
									</table>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
<?php } ?>
<?php if (!empty($orderDetail)) {
	$customerDetail = $orderDetail[0];
} else {
	$customerDetail == array();
} ?>
<?php echo form_open_multipart('team/vopd/create_order/', array("class" => "form-horizontal")); ?>
<div class="card">
	<div class="card-body">
		<div class="form-group mt-3">
			<div class="row mt-3">
				<?php
				if ($branchId == 0) {
				?>
					<div class="col-md-4">
						<label for="Branch" class="control-label">Branch</label>
						<?php
						$this->CI->load->model('Branch_model');
						$dataArr = $this->CI->Branch_model->get_all_branch();
						?>
						<select name="branch_id" id="branch_id" class="form-control" />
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
				<?php } else { ?>
					<input name="branch_id" type="hidden" value="<?php echo $branchId; ?>">
				<?php } ?>

				<div class="col-md-4">
					<label for="Phone" class="control-label">Phone <span class="text-danger">*</span></label>
					<input type="text" name="phone" value="<?php echo $contact_number ? $contact_number : $this->input->post('phone'); ?>" class="form-control" id="create_order_phone" required>
					<span class="error_input" id="phone_error"></span>
				</div>

				<div class="col-md-4">
					<label for="order_type" class="control-label">Order Type <span class="text-danger">*</span></label>
					<select name="order_type" class="form-control" id="cust_order_type" required>
						<option value="">--- Select Order Type ---</option>
						<option value="retail">Retail</option>
						<option value="cod">COD</option>
						<option value="prepaid">Prepaid</option>
						<option value="advance_amount">Advance Amount</option>
					</select>
				</div>
				<div class="col-md-4">
					<label for="patient_type" class="control-label">Patient Type <span class="text-danger">*</span></label>
					<select name="patient_admit_type" class="form-control" id="patient_admit_type" required>
						<option value="">--- Select Patient Type ---</option>
						<option value="opd" <?php if ($customerDetail['patient_admit_type'] == 'opd') {
												echo "selected";
											} ?>>OPD</option>
						<option value="ipd" <?php if ($customerDetail['patient_admit_type'] == 'ipd') {
												echo "selected";
											} ?>>IPD</option>
						<option value="day_care" <?php if ($customerDetail['patient_admit_type'] == 'day_care') {
														echo "selected";
													} ?>>Day Care</option>
						<option value="other" <?php if ($customerDetail['patient_admit_type'] == 'other') {
													echo "selected";
												} ?>>Other</option>
					</select>
				</div>
				<div class="col-md-4">
					<label for="order_type" class="control-label">Doctor<span class="text-danger">*</span></label>
					<?php
					if ($branchId > 0) {
						$this->CI->load->model('Doctor_model');
						$dataArr = $this->CI->Doctor_model->get_branch_doctors($branchId);
					?>
						<select name="doctor_name" id="doctor_name" class="form-control" required>
							<option value="">--Select--</option>
							<?php
							for ($i = 0; $i < count($dataArr); $i++) {
							?>
								<option value="<?= $dataArr[$i]['name'] ?>" <?php if ($customerDetail['doctor_name'] == $dataArr[$i]['name']) {
																				echo "selected";
																			} ?>><?= $dataArr[$i]['name'] ?></option>
							<?php
							}
							?>
							<option value="other">Other</option>
						</select>
					<?php } else { ?>
						<input type="text" name="doctor_name" value="<?php echo $this->input->post('doctor_name'); ?>" class="form-control" id="doctor_name" />
					<?php } ?>

				</div>

				<div class="col-md-4">
					<label for="Phone" class="control-label">Alternate Phone</label>
					<input type="text" name="alternate_phone" value="<?php echo $customerDetail['alternate_no'] ? $customerDetail['alternate_no'] : $this->input->post('alternate_phone'); ?>" class="form-control" id="alternate_phone" />
				</div>
			</div>
			<div class="row  mt-3">
				<div class="col-md-4">
					<label for="first_name" class="control-label">Customer First Name <span class="text-danger">*</span></label>
					<input type="text" name="first_name" value="<?php echo $customerDetail['customer_name'] ? $customerDetail['customer_name'] : $this->input->post('first_name'); ?>" class="form-control" id="first_name" required>
				</div>
				<div class="col-md-4">
					<label for="last_name" class="control-label">Customer Last Name</label>
					<input type="text" name="last_name" value="<?php echo $this->input->post('last_name'); ?>" class="form-control" id="last_name" />
				</div>

				<div class="col-md-4">
					<label for="Email" class="control-label">Email</label>
					<input type="text" name="email" value="<?php echo $customerDetail['email_address'] ? $customerDetail['email_address'] : $this->input->post('email'); ?>" class="form-control" id="email" />
				</div>

			</div>
			<div class="row  mt-3">
				<div class="col-md-4">
					<label for="gender" class="control-label">Gender <span class="text-danger">*</span></label>
					<select name="gender" class="form-control" id="gender" required>
						<option value="">--- Select Gender ---</option>
						<option value="M" <?php if ($customerDetail['gender'] == 'M') echo 'selected'; ?>>Male</option>
						<option value="F" <?php if ($customerDetail['gender'] == 'F') echo 'selected'; ?>>Female</option>
					</select>
				</div>
				<div class="col-md-4 mt-3">
					<label for="dob" class="control-label  mt-3">DOB</label>
					<input type="text" name="dob" value="<?php echo $customerDetail['dob'] ? $customerDetail['dob'] : $this->input->post('dob'); ?>" class="form-control-static datepicker" autocomplete="off" id="dob" />
				</div>
				<div class="col-md-4">
					<label for="age" class="control-label">Age</label>
					<input type="text" name="age" value="<?php echo $customerDetail['age'] ? $customerDetail['age'] : $this->input->post('age'); ?>" class="form-control" autocomplete="off" id="age" />
				</div>
			</div>
			<div class="row  mt-3">
				<div class="col-md-4">
					<label for="pin_code" class="control-label">Pin Code <span class="text-danger">*</span></label>
					<input type="text" name="pin_code" value="<?php echo $customerDetail['pin_code'] ? $customerDetail['pin_code'] : $this->input->post('pin_code'); ?>" class="form-control" id="pin_code" required>
				</div>
				<div class="col-md-4">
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
				<div class="col-md-4">
					<label for="state" class="control-label">State <span class="text-danger">*</span></label>
					<?php
					$stateArr = $this->CI->Registration_model->get_all_india_states();
					?>
					<select name="state" id="patient_state" class="form-control" required>
						<option value="">--Select--</option>
						<?php
						for ($i = 0; $i < count($stateArr); $i++) {
						?>
							<option value="<?= $stateArr[$i]['name'] ?>" data-id="<?= $stateArr[$i]['id'] ?>" <?php if ($stateArr[$i]['name'] == $customerDetail['state']) echo 'selected'; ?>><?= $stateArr[$i]['name'] ?></option>
						<?php
						}
						?>
					</select>
				</div>
			</div>
			<div class="row  mt-3">
				<div class="col-md-4">
					<label for="district" class="control-label">City <span class="text-danger">*</span></label>
					<select name="district" id="patient_city" class="form-control" required>
						<option value="">--Select--</option>
						<option value="<?= $customerDetail['district'] ?>" selected><?= $customerDetail['district'] ?></option>
					</select>
				</div>
				<div class="col-md-4">
					<label for="tehsil" class="control-label">Tehsil <span class="text-danger">*</span></label>
					<select name="tehsil" id="patient_tehsil" class="form-control" required>
						<option value="">--Select--</option>
						<option value="<?= $customerDetail['tehsil'] ?>" selected><?= $customerDetail['tehsil'] ?></option>
					</select>
				</div>
				<div class="col-md-4">
					<label for="area" class="control-label">Area <span class="text-danger">*</span></label>
					<select name="area_id" id="patient_area" class="form-control" required>
						<option value="">--Select--</option>
						<option value="<?= $customerDetail['area_id'] ?>" data-id="<?= $customerDetail['area'] ?>" selected><?= $customerDetail['area'] ?></option>
					</select>
				</div>
			</div>
			<div class="row mt-3">
				<div class="col-md-12">
					<label for="Address" class="control-label">Address <span class="text-danger">*</span></label>
					<input type="text" name="address" value="<?php echo $customerDetail['address'] ? $customerDetail['area'] : $this->input->post('address'); ?>" class="form-control" id="address" required>
				</div>
			</div>
			<div class="row mt-3">
				<div class="col-md-4">
					<label for="landmark" class="control-label">Landmark</label>
					<input type="text" name="landmark" value="<?php echo $customerDetail['landmark'] ? $customerDetail['landmark'] : $this->input->post('landmark'); ?>" class="form-control" id="landmark" />
				</div>
				<div class="col-md-4">
					<label for="disposition_remark" class="control-label">Disposition Remark</label>
					<input type="text" name="disposition_remark" value="<?php echo $customerDetail['disposition_remark'] ? $customerDetail['disposition_remark'] : $this->input->post('disposition_remark'); ?>" class="form-control" id="disposition_remark" />
				</div>
				<div class="col-md-4">
					<label for="symptoms" class="control-label">Symptoms</label>
					<input type="text" name="symptoms" value="<?php echo $customerDetail['symptoms'] ? $customerDetail['symptoms'] : $this->input->post('symptoms'); ?>" class="form-control" id="symptoms" />
				</div>
			</div>
			<div class="row mt-3">
				<div class="col-md-4">
					<label for="problems" class="control-label">Problems</label>
					<input type="text" name="problems" value="<?php echo $customerDetail['problem'] ? $customerDetail['problem'] : $this->input->post('problems'); ?>" class="form-control" id="problems" />
				</div>
				<div class="col-md-4">
					<label for="remark" class="control-label">General Remark</label>
					<input type="text" name="remark" value="<?php echo $this->input->post('remark'); ?>" class="form-control" id="remark" />
				</div>
			</div>

			<div class="row mt-3">
				<div class="col-md-4" id="input_advance_amount" style="display:none;">
					<label for="advance_amount" class="control-label">Advance Amount</label>
					<input type="text" name="advance_amount" value="<?php echo $this->input->post('advance_amount'); ?>" class="form-control" id="advance_amount" />
				</div>
				<div class="col-md-4">
					<label for="delivery_charge" class="control-label">Delivery Charge</label>
					<input type="text" name="delivery_charge" value="<?php echo $this->input->post('delivery_charge'); ?>" class="form-control" id="delivery_charge" />
				</div>
			</div>
			<div class="form-group" id="orderBookingAmount">
				<div class="row mt-3">
					<div class="col-md-3">
						<label for="payment_mode" class="control-label">Payment Mode</label>
						<select name="payment_mode" id="order_payment_mode" class="form-control" required>
							<option value="">--Select--</option>
							<option value="online">Online</option>
							<option value="offline">Offline(Cash)</option>
						</select>
					</div>
					<div class="col-md-3">
						<label for="payment_method" class="control-label">Payment Method</label>
						<select name="payment_method" id="payment_method" class="form-control">
							<option value="">--Select--</option>
							<option value="Paytm">Paytm</option>
							<option value="Google Pay">Google Pay</option>
							<option value="Phone Pay">Phone Pay</option>
							<option value="Netbanking">Netbanking </option>
							<option value="Bank Transfer">Bank Transfer</option>
							<option value="Debit cards">Debit cards</option>
							<option value="Credit Cards">Credit Cards</option>
							<option value="Other">Other/Cash</option>
						</select>
					</div>
					<div class="col-md-3">
						<label for="transaction_id" class="control-label">Transation ID</label>
						<input type="text" name="transaction_id" id="transaction_id" value="" class="form-control">
					</div>
					<div class="col-md-3">
						<label for="transation_date" class="control-label">Transation Date<span class="text-danger">*</span></label> <br>
						<input type="text" name="transation_date" value="<?php echo date('Y-m-d'); ?>" class="form-control-static datepicker" id="transation_date" required>
					</div>
				</div>
			</div>
			<div class="form-group" id="orderBookingAmount">
				<div class="row mt-3">
					<div class="col-md-3">
						<label for="order_date" class="control-label">Order Date<span class="text-danger">*</span></label> <br>
						<input type="text" name="order_date" value="<?php echo date('Y-m-d'); ?>" class="form-control-static datepicker" id="order_date" required>
					</div>
					<div class="col-md-3">
						<label for="order_time" class="control-label">Order Time<span class="text-danger">* (FORMAT: 23:59:59)</span></label> <br>
						<input type="text" name="order_time" value="<?php echo date('H:i:s'); ?>" class="form-control-static" id="order_time" required>
					</div>
				</div>
			</div>
		</div>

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
					$dataArr = $this->CI->Medicine_model->get_branch_medicine($branchId);
					?>
					<select name="medicine_id" id="order_medicine_id" class="form-control select_search">
						<option value="">---- Select ----</option>
						<?php
						for ($i = 0; $i < count($dataArr); $i++) {
						?>
							<option value="<?= $dataArr[$i]['id'] ?>"><?= ucfirst($dataArr[$i]['name']) ?> (<?= $dataArr[$i]['remaining_quantity'] ?>)</option>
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
			<div class="col-md-4 offset-md-4 mt-3">
				<label for="discount" class="control-label">Discount</label>
				<input type="text" name="discount" value="<?php echo $this->input->post('discount'); ?>" class="form-control" id="discount" />
			</div>

			<div class="col-md-4 mt-3">
				<label for="discount" class="control-label">Discount Approved By</label>
				<input type="text" name="discount_approved_by" value="<?php echo $this->input->post('discount_approved_by'); ?>" class="form-control" id="discount_approved_by" />
			</div>

		</div>
		<div class="form-group mt-3">
			<div class="col-sm-offset-4 col-sm-8">
				<button type="submit" class="btn btn-success" id="btn_review_order">Review Order</button>
			</div>
		</div>

		<?php echo form_close(); ?>
		<!--End of Form to save data//-->
		<!--JQuery-->
		<script>
			$('.select_search').select2();
		</script>
		<script>
			$(".datepicker").datepicker({
				dateFormat: "yy-mm-dd",
				changeYear: true,
				yearRange: "-80:+0",
				changeMonth: true,
				maxDate: '0',
				showOn: 'button',
				buttonText: 'Show Date',
				buttonImageOnly: true,
				buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
			});

			$('#order_medicine').on('click', '#cust_order_remove', function() {
				var removeID = $(this).prop('class');
				var medPrice = $("#med_price_" + removeID).val();
				var order_total = $("#order_total").val();
				var orderTotal = Number(order_total) - Number(medPrice);
				$("#order_total").val(orderTotal);
				$("#orderGrandTotal").html('Total Rs. ' + orderTotal);
				$("#open_free_inner-" + removeID).remove();

			});

			$('#btn_review_order').click(function() {
				if ($('#added_medicine_id').val() > 0) {
					return true;
				} else {
					alert('Please add medicine and other validation to proceed order');
					return false;
				}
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
		</script>