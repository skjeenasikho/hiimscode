<!-- Modal DELETE CONFIRM START -->
<div id="clickPatientShiftedModal" class="modal fade">
	<div class="modal-dialog modal-confirm">      
		<div class="modal-content">		
			<?php echo form_open_multipart('doctor/appointment/patient_shifted',array("class"=>"form-horizontal","id"=>"form_discount")); ?>
		 	<input type="hidden" name="patient_shift_id" id="patient_shift_id" class="form-control" value="">
			<input type="hidden" name="patient_shifted_to" id="patient_shifted_to" class="form-control" value="">
			<div class="modal-header flex-column">
				<h4 class="modal-title w-100">Are you sure?</h4>
                 <p class="mt-20 text-center">Please Enter Remark and shift this patient</p>
				  <div class="form-group w-100">
				   <input type="hidden" name="shift_doctor_id" value="<?php echo $appointment['doctor_id']; ?>">
				  </div>
				   <div class="form-group mt-20">
						<label class="float-center" for="shifted_remark">Enter Remark</label>
						<textarea class="form-control" name="shifted_remark" id="shifted_remark" cols="42" rows="4"></textarea>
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
