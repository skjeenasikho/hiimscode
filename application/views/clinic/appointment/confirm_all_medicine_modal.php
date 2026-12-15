<!-- Modal DELETE CONFIRM START -->
<div id="allMedicineConfirmModal" class="modal fade">
	<div class="modal-dialog modal-confirm">
		<div class="modal-content">
			<?php echo form_open_multipart('clinic/appointment/pharmacist_all_medicine_update',array("class"=>"form-horizontal")); ?>
		    <input type="hidden" name="patient_id" id="patient_id" class="form-control" value="<?php echo $appointment['id']; ?>">
			<input type="hidden" name="patient_all_medicine_id" id="patient_all_medicine_id" class="form-control" value="">
			<div class="modal-header flex-column">
				<h4 class="modal-title w-100">Are you sure?</h4>
                 <p class="mt-20">Please handover medicine to patient before completed medicine status</p>				
                 	</div>
			<div class="modal-footer justify-content-center">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
				<button type="submit" class="btn btn-danger">Submit</button>
			</div>
			 <?php echo form_close(); ?>	
		</div>
	</div>
</div> 
<!-- Modal END -->