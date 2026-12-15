<!-- Modal DELETE CONFIRM START -->
<div id="medicineConfirmModal" class="modal fade">
	<div class="modal-dialog modal-confirm">
		<div class="modal-content">
			<?php echo form_open_multipart('clinic/appointment/pharmacist_medicine_update',array("class"=>"form-horizontal")); ?>
		   <input type="hidden" name="patient_medicine_id" id="patient_medicine_id" class="form-control" value="">
			<div class="modal-header flex-column">
				<h4 class="modal-title w-100">Are you sure?</h4>
                 <p class="mt-20">Please handover medicine to patient before completed medicine status</p>				
                   <div class="form-group w-100 mt-20">
				   <div class="row">		
				     <div class="custom-control custom-radio w-100 text-center">
						<input type="radio" id="customRadio1" name="status"  value="completed" class="custom-control-input" required>
						<label class="custom-control-label" for="customRadio1">Confirm</label>
					 </div>
					  </div>						  
					</div>
					</div>
			<div class="modal-footer justify-content-center">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
				<a id="modal_shift" href=""><button type="submit" class="btn btn-danger">Submit</button></a>
			</div>
			 <?php echo form_close(); ?>	
		</div>
	</div>
</div> 
<!-- Modal END -->