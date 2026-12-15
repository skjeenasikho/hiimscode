<!-- Modal DELETE CONFIRM START -->
<div id="clickDiscountConfirmModal" class="modal fade">
	<div class="modal-dialog modal-confirm">      
		<div class="modal-content">
		<?php  $branchId=$this->session->userdata('login_branch');

			  $branchId = $patient['branch_id'];
			  $this->CI->load->model('Configuration_model');
			  $discountDoctorArr = $this->CI->Configuration_model->get_branch_configuration_approval($branchId); 
		     if(empty($discountDoctorArr)){ 
			  echo "<h5>No User Add for Approval. Please Contact Admin</h5>";
			 }else{ 			 
		   ?>
			<?php echo form_open_multipart('clinic/patient/add_patient_tpa_discount',array("class"=>"form-horizontal","id"=>"form_discount")); ?>
		 	<input type="hidden" name="patient_discount_id" id="patient_discount_id" class="form-control" value="">
			<input type="hidden" name="patient_discount_type" id="patient_discount_type" class="form-control" value="">
			<input type="hidden" name="total_amount" id="total_amount" class="form-control" value="">
			<input type="hidden" name="discount_from" id="discount_from" class="form-control" value="">
			<input type="hidden" name="patient_branch" id="patient_branch" class="form-control" value="<?php echo $branchId; ?>">
			<div class="modal-header flex-column">
				<h4 class="modal-title w-100">Are you sure? </h4>
                 <p class="mt-20 text-center">Please Add Discount here and wait for Approval</p>				
                    <div class="form-group w-100">
				   <div class="row">
                     <div class="custom-control custom-radio w-100 text-center mt-5">
						<select name="discount_percentage"  id="discount_percentage"  class="form-control"> 
							<option value="">--Select Discount--</option> 
							<option value="5">5% </option> 
							<option value="10">10% </option> 
							<option value="15">15% </option> 
						  </select>
			  	     </div>
					 <div class="custom-control custom-radio w-100 text-center"><br>OR<br><br> 
					    
						<input name="discount_fixed" oninput='numberWithPoint(this)' id="discount_fixed" type="text" value="" placeholder="Add Fix Amount" class="form-control">
						<span class="text-danger mt-2" id="discount_add_error"></span>
			  	     </div>
			  	     <div class="custom-control custom-radio w-100 text-center mt-5">
							<select name="discount_remark"  id="discount_remark"  class="form-control" required>  
								<option value="">--Select Discount Type--</option> 
								<option value="Discount via Normal Day">Discount via Normal Day</option> 
								<option value="Discount via Insurance Company">Discount via Insurance Company</option>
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
           <?php } ?>			 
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