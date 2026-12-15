<!-- Modal DELETE CONFIRM START -->
<div id="clickAddDietModal" class="modal fade">
	<div class="modal-dialog modal-confirm">
		<div class="modal-content">
			<?php echo form_open_multipart('doctor/patient/diet_save/'.$patient['id'].'-'.$patient['diagnosis'],array("class"=>"form-horizontal")); ?>
			 <input type="hidden" id="patient_extra_diet" name="patient_extra_diet"  value="yes">
			 <input type="hidden" id="patient_id" name="patient_id"  value="<?=$patient['id']?>">
			 <input type="hidden" name="diagnosis" id="diagnosis" value="<?=$patient['diagnosis']?>">
		 	<div class="modal-header flex-column">
				<h4 class="modal-title w-100">Are you sure?</h4>
                 <p class="mt-20">want to add patient extra day diet</p>				
                    <div class="form-group w-100 mt-20">
				   <div class="row">		
				     <div class="custom-control w-100 text-center">
					 <label class="label-5 w-100 text-center">Select Date</label>
					 <input name="new_diet_date" type="text" value="" autocomplete="off" class="form-control-static datepicker input-d" required>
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