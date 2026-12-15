<!-- Modal DELETE CONFIRM START -->
<div id="clickTherapyModal" class="modal fade">
	<div class="modal-dialog modal-confirm">
		<div class="modal-content">
		<?php echo form_open_multipart('clinic/appointment/service_therapy_update',array("class"=>"form-horizontal")); ?>
		    <input type="hidden" name="patient_id" class="form-control" value="<?php echo $patient['id']; ?>">
			<input type="hidden" name="cpmpleted_therapy_id" id="cpmpleted_therapy_id" class="form-control" value="">
			<div class="modal-header flex-column">
				<h4 class="modal-title w-100">Are you sure?</h4>
                 <p class="mt-20">Please fill given details before completed patient therapy</p>				
                   <div class="form-group w-100 mt-20">
				   <div class="row">		
                       <div class="col-md-4"><label class="status" for="emailaddress">Status</label></div>
						<div class="col-md-6">  
						 <select name="status"  id="status"  class="form-control" required> 
							<option value="">--Select--</option> 						 
							<option value="completed">Completed</option>
							<option value="pending">Pending</option> 
                         </select>
                        </div>
					  </div>						  
					</div>
					 <div class="form-group w-100 mt-1"> 
					  <div class="row">	
				   <div class="col-md-4"><label for="total_therapy" class="control-label">Therapy Date</label> </div>
				   <div class="col-md-8"> <input name="therapy_date" id="therapy_date" class="form-control-static datepicker" value="<?=date('Y-m-d')?>" required> </div>
				   </div>
				   </div>
					<div class="form-group mt-20">
						<label class="therapist_remark" for="emailaddress">Enter Remark</label>
						<textarea class="form-control" name="therapist_remark" id="therapist_remark" cols="42" rows="4"></textarea>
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