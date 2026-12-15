<!-- Modal DELETE CONFIRM START -->
<div id="clickDiscountConfirmModal" class="modal fade">
	<div class="modal-dialog modal-confirm">      
		<div class="modal-content">
		<?php  $branchId=$this->session->userdata('login_branch');

			  $branchId = $patient_invoice['branch_id'];
			  $this->CI->load->model('Configuration_model');
			  $discountDoctorArr = $this->CI->Configuration_model->get_branch_configuration_approval($branchId); 
		    // if(empty($discountDoctorArr)){ 
			//  echo "<h5>No User Add for Approval. Please Contact Admin</h5>";
			// }else{ 	
				
				
$PatientSerDiscountService = $this->CI->Patient_model->get_patient_invoice_service_discount($patient_invoice['id']);

// ensure $pd is array (avoid warnings)
$pd = is_array($PatientSerDiscountService) ? $PatientSerDiscountService : [];

// helpers to safely echo values
function val($arr, $key) {
    return isset($arr[$key]) ? htmlspecialchars($arr[$key], ENT_QUOTES, 'UTF-8') : '';
}
?>
<?php echo form_open_multipart('clinic/patient/edit_patient_tpa_discount/'.$patient_invoice['id'], array("class"=>"form-horizontal","id"=>"form_discount")); ?>

    <!-- Hidden values filled from $pd -->
    <input type="hidden" name="patient_discount_id" id="patient_discount_id" value="<?php echo $patient_invoice['patient_id']; ?>">
    <input type="hidden" name="patient_discount_type" id="patient_discount_type" value="service">
    <input type="hidden" name="total_amount" id="total_amount" value="<?php echo val($pd, 'total_amount'); ?>">
    <input type="hidden" name="discount_from" id="discount_from" value="<?php echo val($pd, 'added_by'); ?>">
    <input type="hidden" name="patient_branch" id="patient_branch" value="<?php echo htmlspecialchars($branchId, ENT_QUOTES, 'UTF-8'); ?>">

    <div class="modal-header flex-column">
        <h4 class="modal-title w-100">Are you sure? </h4>
        <p class="mt-20 text-center">Please Add Discount here and wait for Approval</p>

        <div class="form-group w-100">
            <div class="row">
                <div class="custom-control custom-radio w-100 text-center mt-5">
                    <select name="discount_percentage" id="discount_percentage" class="form-control">
                        <option value="">--Select Discount--</option>
                        <option value="5" <?php echo (val($pd, 'discount_percentage') === '5') ? 'selected' : ''; ?>>5%</option>
                        <option value="10" <?php echo (val($pd, 'discount_percentage') === '10') ? 'selected' : ''; ?>>10%</option>
                        <option value="15" <?php echo (val($pd, 'discount_percentage') === '15') ? 'selected' : ''; ?>>15%</option>
                    </select>
                </div>
				<div class="custom-control custom-radio w-100 text-center"><br>OR<br><br>
                    <input name="discount_fixed" oninput='numberWithPoint(this)' id="discount_fixed" type="text"
                           value="<?php echo val($pd, 'discount_fixed'); ?>" placeholder="Add Fix Amount" class="form-control">
                    <span class="text-danger mt-2" id="discount_add_error"></span>
                </div>
				<div class="custom-control custom-radio w-100 text-center mt-5">
                    <select name="discount_remark" id="discount_remark" class="form-control" required>
                        <option value="">--Select Discount Remark--</option>
                        <option value="Discount via Camp" <?php echo (val($pd, 'discount_remark') === 'Discount via Camp') ? 'selected' : ''; ?>>Discount via Camp</option>
                        <option value="Discount via Normal Day" <?php echo (val($pd, 'discount_remark') === 'Discount via Normal Day') ? 'selected' : ''; ?>>Discount via Normal Day</option>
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
           <?php //} ?>			 
		</div>
			
	</div>
</div> 
<!-- Modal END -->
<script>
	function numberWithPoint(input) {
  		let value = input.value.replace(/[^0-9.]/g, '');
  		let parts = value.split('.');
		if (parts.length > 3) {
			value = parts[0] + '.' + parts[1];
		}
		if (parts[1]) {
			value = parts[0] + '.' + parts[1].slice(0, 3);
		}
  		input.value = value;
	}
	 $("#discountSubmit").click(function(){
		var totalAmount=$("#total_amount").val();
		var discountFixed=$("#discount_fixed").val();
		if (Math.round(totalAmount * 100) < Math.round(discountFixed * 100)){
		  alert("You have enter discount amount greater then order amount"); 
          return false; 		  
		}		 
	 });
</script>