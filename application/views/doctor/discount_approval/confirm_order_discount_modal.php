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
			<?php echo form_open_multipart('doctor/discount_approval/save_order_approval',array("class"=>"form-horizontal","id"=>"form_discount")); ?>
		 	<input type="hidden" name="app_discount_id" id="app_discount_id" class="form-control" value="">
			
			<div class="modal-header flex-column">
				<h4 class="modal-title w-100">Are you sure?</h4>
                 <p class="mt-20 text-center">Discount waiting for Approval. please approve it</p>				
                    <div class="form-group w-100">
				   <div class="row">
                    <div class="custom-control custom-radio w-100 text-center"> 
					  <input name="app_discount_fixed" id="app_discount_fixed" type="text" value="" class="form-control text-center" readonly>
						<span class="text-danger mt-2" id="discount_add_error"></span>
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