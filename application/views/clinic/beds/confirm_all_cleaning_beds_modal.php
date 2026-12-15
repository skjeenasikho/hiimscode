<!-- Modal DELETE CONFIRM START -->
<div id="AllCleaningBedsConfirm" class="modal fade">
	<div class="modal-dialog modal-confirm">
		<div class="modal-content">
			<?php echo form_open_multipart('clinic/beds/cleaning_beds_update',array("class"=>"form-horizontal")); ?>
			<input type="hidden" name="bed_cleaning_id" id="bed_cleaning_id" class="form-control" value="">
			<div class="modal-header flex-column">
				<h4 class="modal-title w-100">Are you sure?</h4>
                 <p class="mt-20">Please Confirm rooms and beds before completed change status</p>				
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