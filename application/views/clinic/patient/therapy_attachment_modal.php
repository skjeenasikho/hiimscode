<!-- Modal DELETE CONFIRM START -->
<div id="clickTherapyAttachmentModal" class="modal fade">
	<div class="modal-dialog modal-confirm">
		<div class="modal-content">
		<?php echo form_open_multipart('clinic/patient/therapy_attachment/'.$patient['id'],array("class"=>"form-horizontal")); ?>
		   <input type="hidden" name="uhid" id="uhid" class="form-control" value="<?php echo $patient['uhid']; ?>">
			<div class="modal-header flex-column">
				<h4 class="modal-title w-100">Are you sure?</h4>
                 <p class="mt-20">Please upload therapy attachment file</p>				
                  	 <div class="form-group w-100 mt-1"> 
					  <div class="row">	
					   <div class="col-md-12"><label for="total_therapy" class="control-label">Therapy Attachment</label> </div>
					   <div class="col-md-12"> 
					   <input type="file" name="therapy_attachment"  id="therapy_attachment"  value="" class="form-control" required>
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