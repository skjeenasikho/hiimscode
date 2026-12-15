<!-- Modal DELETE CONFIRM START -->
<div id="clickAddRemarksModal_<?php echo $c['id']; ?>" class="modal fade">
	<div class="modal-dialog modal-confirm">
		<div class="modal-content">
		<?php echo form_open_multipart('clinic/appointment/add_document_remark/'.$c['id'],array("class"=>"form-horizontal")); ?>
		   <input type="hidden" name="patient_id" id="patient_id" class="form-control" value="<?php echo $id; ?>">
			<div class="modal-header flex-column">
				<h4 class="modal-title w-100">Add Remark/Comment</h4>
                   <div class="form-group w-100 mt-20">
				  	  <div class="row">	
					   <div class="col-md-3"><label for="total_therapy" class="control-label">Remark</label> </div>
					   <div class="col-md-9"> 
					   <textarea name="document_remark"  id="document_remark"  rows="3" class="form-control" required></textarea>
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