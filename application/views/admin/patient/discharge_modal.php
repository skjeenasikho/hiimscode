<!-- Modal DELETE CONFIRM START -->
<div id="clickConfirmModal" class="modal fade">
	<div class="modal-dialog modal-confirm">
		<div class="modal-content">
		<?php echo form_open_multipart('admin/patient/discharge',array("class"=>"form-horizontal")); ?>
		    <input type="hidden" name="patient_id" class="form-control" value="<?php echo $patient['id']; ?>">
			<div class="modal-header flex-column">
				<h4 class="modal-title w-100">Are you sure?</h4>
                 <p class="mt-20">Are you sure you want to discharge this patient? This action cannot be rolled back.</p>				
                  <div class="form-group mt-20">
						<label class="float-center" for="emailaddress">Enter Remark</label>
						<textarea class="form-control" name="discharge_remark" id="discharge_remark" cols="42" rows="4"></textarea>
					</div>
					</div>
			<div class="modal-body">
				<p id="modal_text"></p>
			</div>
			<div class="modal-footer justify-content-center">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
				<a id="modal_shift" href=""><button type="submit" class="btn btn-danger">Confirm</button></a>
			</div>
			 <?php echo form_close(); ?>	
		</div>
	</div>
</div> 
<!-- Modal END -->