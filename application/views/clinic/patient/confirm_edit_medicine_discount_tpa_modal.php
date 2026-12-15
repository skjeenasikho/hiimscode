<!-- Modal DELETE CONFIRM START -->
<div id="clickDiscountMedicineConfirmModal" class="modal fade">
	<div class="modal-dialog modal-confirm">      
		<div class="modal-content">
		<?php
			  $branchId = $patient_invoice['branch_id'] ?? '';
			  $this->CI->load->model('Configuration_model');
			  $discountDoctorArr = $this->CI->Configuration_model->get_branch_configuration_approval($branchId);
              $PatientDiscountMedicine = $this->CI->Patient_model->get_patient_invoice_product_discount($patient_invoice['id']);
              // dd($PatientDiscountMedicine);
              // ensure array to avoid illegal string offset warnings
			  $pde = is_array($PatientDiscountMedicine) ? $PatientDiscountMedicine : [];

			  // safe getter
			  function _val($arr, $key) {
			      return isset($arr[$key]) ? htmlspecialchars($arr[$key], ENT_QUOTES, 'UTF-8') : '';
			  }
		?>
		<?php echo form_open_multipart('clinic/patient/edit_patient_tpa_medicine_discount/'.$patient_invoice['id'], array("class"=>"form-horizontal","id"=>"form_discount")); ?>

		    <!-- Hidden values filled from $pd -->
		    <!-- patient_discount_id should be the id of discount record if exists, otherwise empty -->
		    <input type="hidden" name="patient_discount_id" id="patient_medicine_discount_id" value="<?php echo $patient_invoice['patient_id']; ?>">
		    <input type="hidden" name="patient_discount_type" id="patient_medicine_discount_type" value="product">
		    <input type="hidden" name="total_amount" id="medicine_total_amount" value="<?php echo _val($pde, 'total_amount'); ?>">
		    <input type="hidden" name="discount_from" id="medicine_discount_from" value="<?php echo _val($pde, 'added_by'); ?>">
		    <input type="hidden" name="patient_branch" id="medicine_patient_branch" value="<?php echo htmlspecialchars($branchId, ENT_QUOTES, 'UTF-8'); ?>">

		    <div class="modal-header flex-column">
		        <h4 class="modal-title w-100">Are you sure? </h4>
		        <p class="mt-20 text-center">Please Add Discount here and wait for Approval</p>

		        <div class="form-group w-100">
		            <div class="row">
		                <div class="custom-control custom-radio w-100 text-center mt-5">
		                    <select name="discount_percentage" id="discount_percentage" class="form-control">
		                        <option value="">--Select Discount--</option>
		                        <option value="5" <?php echo (_val($pde, 'discount_percentage') === '5') ? 'selected' : ''; ?>>5%</option>
		                        <option value="10" <?php echo (_val($pde, 'discount_percentage') === '10') ? 'selected' : ''; ?>>10%</option>
		                        <option value="15" <?php echo (_val($pde, 'discount_percentage') === '15') ? 'selected' : ''; ?>>15%</option>
		                    </select>
		                </div>

						<div class="custom-control custom-radio w-100 text-center"><br>OR<br><br>
		                    <input name="discount_fixed" oninput='numberWithPoint(this)' id="discount_fixed" type="text"
		                           value="<?php echo _val($pde, 'discount_fixed'); ?>" placeholder="Add Fix Amount" class="form-control">
		                    <span class="text-danger mt-2" id="discount_add_error"></span>
		                </div>

						<div class="custom-control custom-radio w-100 text-center mt-5">
		                    <select name="discount_remark" id="discount_remark" class="form-control" required>
		                        <option value="">--Select Discount Remark--</option>
		                        <option value="Discount via Camp" <?php echo (_val($pde, 'discount_remark') === 'Discount via Camp') ? 'selected' : ''; ?>>Discount via Camp</option>
		                        <option value="Discount via Normal Day" <?php echo (_val($pde, 'discount_remark') === 'Discount via Normal Day') ? 'selected' : ''; ?>>Discount via Normal Day</option>
		                    </select>
		                </div>
		            </div>
		        </div>
		    </div>

		    <div class="modal-footer justify-content-center">
		        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
		        <button type="submit" id="discountSubmit" class="btn btn-danger">Submit</button>
		    </div>

		<?php echo form_close(); ?>
		</div>
	</div>
</div>
<!-- Modal END -->

<script>
	function numberWithPoint(input) {
  		let value = input.value.replace(/[^0-9.]/g, '');
  		let parts = value.split('.');
		if (parts.length > 2) {
			// keep first two parts only (integer + fractional)
			value = parts[0] + '.' + parts[1];
		}
		if (parts[1]) {
			// limit fractional to 3 digits
			parts[1] = parts[1].slice(0, 3);
			value = parts[0] + '.' + parts[1];
		}
  		input.value = value;
	}

	// Improved submit check: numeric-safe and handles NaN
	$("#form_discount").on('submit', function(e){
		var totalAmount = parseFloat($("#total_amount").val());
		var discountFixed = parseFloat($("#discount_fixed").val());

		// If totalAmount is not numeric, don't block (server side will validate). But if discountFixed exists, compare.
		if (!isNaN(discountFixed) && !isNaN(totalAmount)) {
			// compare with two decimal precision
			if (Math.round(totalAmount * 100) < Math.round(discountFixed * 100)){
			  alert("You have entered discount amount greater than order amount");
			  e.preventDefault();
			  return false;
			}
		}
		// otherwise allow submit and rely on server validation
	});
</script>
