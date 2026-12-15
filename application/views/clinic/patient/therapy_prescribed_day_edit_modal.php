<!-- Modal DELETE CONFIRM START -->
<div id="clickPrescribedDayEditModal" class="modal fade">
	<div class="modal-dialog modal-confirm">
		<div class="modal-content">
		<?php echo form_open_multipart('clinic/patient/therapy_prescribed_day_edit',array("class"=>"form-horizontal")); ?>
			<div class="modal-header flex-column">
				<input type="hidden" name="id" />
				<h4 class="modal-title w-100">Are you sure?</h4>
                 <p class="mt-20">Please fill given details to update therapy prescribe detail</p>				
                   <div class="form-group w-100 mt-20">
				   <div class="row">		
                       <div class="col-md-4"><label class="status" for="status">Therapy</label></div>
						<div class="col-md-8"> 
							<h6 class='name'></h6>
						 </div>
					  </div>						  
					</div>
					 <div class="form-group w-100 mt-1"> 
					  <div class="row">	
					   <div class="col-md-4"><label for="total_therapy" class="control-label">No of Day</label> </div>
					   <div class="col-md-8"> 
					  <input type="number" name="qty"  id="qty" min="1" max="99" class="form-control" required> 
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