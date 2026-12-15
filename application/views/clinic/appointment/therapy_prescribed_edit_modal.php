<!-- Modal DELETE CONFIRM START -->
<div id="clickPrescribedEditModal" class="modal fade">
	<div class="modal-dialog modal-confirm">
		<div class="modal-content">
		<?php echo form_open_multipart('clinic/appointment/therapy_prescribed_edit/'.$prescribedArr['id'],array("class"=>"form-horizontal")); ?>
		   <input type="hidden" name="therapy_subscribe" id="therapy_subscribe" class="form-control" value="second">
			<div class="modal-header flex-column">
				<h4 class="modal-title w-100">Are you sure?</h4>
                 <p class="mt-20">Please fill given details to update therapy prescribe detail</p>				
                   <div class="form-group w-100 mt-20">
				   <div class="row">		
                       <div class="col-md-4"><label class="status" for="status">Therapy</label></div>
						<div class="col-md-8">  
						 <input type="text" name="therapy_start_date"  id="therapy_start_date"  value="<?php echo $prescribedArr['start_date']; ?>" class="form-control-static datepicker" readonly required>
                        </div>
					  </div>						  
					</div>
					 <div class="form-group w-100 mt-1"> 
					  <div class="row">	
					   <div class="col-md-4"><label for="total_therapy" class="control-label">No of Therapy</label> </div>
					   <div class="col-md-8"> 
					  <input type="number" name="prescribed_day"  id="prescribed_day"  value="<?php echo $prescribedArr['prescribed_days']; ?>" min="1" max="99" class="form-control" required> 
					</div>				   
				   </div>
				   </div>
				 </div>
			   <div class="modal-footer justify-content-center">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
				<a id="modal_shift" href=""><button type="submit" class="btn btn-danger">Update</button></a>
			</div>
			 <?php echo form_close(); ?>	
		</div>
	</div>
</div> 
<!-- Modal END -->