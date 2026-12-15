<!-- Modal DELETE CONFIRM START -->
<div id="clickDiscountConfirmModal" class="modal fade">
	<div class="modal-dialog modal-confirm">      
		<div class="modal-content">
		<?php  $branchId=$this->session->userdata('login_branch');
		      $this->CI->load->model('Configuration_model');
			  $discountDoctorArr = $this->CI->Configuration_model->get_branch_configuration_approval($branchId); 
		     if(empty($discountDoctorArr)){ 
			  echo "<h5>No User Add for Approval. Please Contact Admin</h5>";
			 }else{ 			 
		   ?>
			<?php echo form_open_multipart('admin/discount_approval/save_approval',array("class"=>"form-horizontal","id"=>"form_discount")); ?>
		 	<input type="hidden" name="app_discount_id" id="app_discount_id" class="form-control" value="">
			
			<div class="modal-header flex-column">
				<h4 class="modal-title w-100">Are you sure?</h4>
                 <p class="mt-20 text-center">Discount wait for Approval. please approve it</p>				
                    <div class="form-group w-100">
				   <div class="row">
                     <div class="custom-control custom-radio w-100 text-center mt-5">
                        <label style="display:flex;">Discount% <span class="text-danger">*</span></label>
						<select name="app_discount_percentage"  id="app_discount_percentage"  class="form-control"> 
							<option value="">--- Select ---</option>
							<option value="5">5% </option> 
							<option value="10">10% </option> 
							<option value="15">15% </option> 
						  </select>
			  	     </div>
					 <div class="custom-control custom-radio w-100 text-center"> 
					  <input name="app_discount_fixed" id="app_discount_fixed" type="text" value="" class="form-control">
						<span class="text-danger mt-2" id="discount_add_error"></span>
			  	     </div>
					  <div class="custom-control custom-radio w-100 text-center">
					    <label style="display:flex;">Status <span class="text-danger">*</span></label>
						<select name="discount_status"  id="discount_status"  class="form-control"> 
							<option value="approved">Approved </option> 
							<option value="cancel">Cancel</option> 
						  </select>
			  	     </div>
			  	     <div class="custom-control custom-radio w-100 text-center"> 
						</div>
						<div class="custom-control custom-radio w-100 text-center"> 
							<label style="display:flex;">Remark <span class="text-danger">*</span></label>
							<textarea class="form-control" name="remark" required></textarea>
						</div>
					  </div>						  
					</div>
					</div>
			<div class="modal-footer justify-content-center">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
				<button type="submit" id="discountSubmit" class="btn btn-danger">Confirm</button>
			</div>
			 <?php echo form_close(); ?>
           <?php } ?>			 
		</div>
			
	</div>
</div> 
<!-- Modal END -->