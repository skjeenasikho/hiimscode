<!-- Modal DELETE CONFIRM START -->
<div id="clickShiftedConfirmModal" class="modal fade">
	<div class="modal-dialog modal-confirm">      
		<div class="modal-content">		
			<?php echo form_open_multipart('clinic/patient/patient_shifted',array("class"=>"form-horizontal","id"=>"form_discount")); ?>
		 	<input type="hidden" name="patient_shift_id" id="patient_shift_id" class="form-control" value="">
			<input type="hidden" name="patient_shift_uhid" id="patient_shift_uhid" class="form-control" value="">
			<input type="hidden" name="patient_shifted_to" id="patient_shifted_to" class="form-control" value="">
			<div class="modal-header flex-column">
				<h4 class="modal-title w-100">Are you sure?</h4>
                 <p class="mt-20 text-center">Please enter remark, Why you want to shift this patient</p>	
				   <div class="form-group mt-20">
						<label class="float-center" for="shifted_remark">Enter Remark</label>
						<textarea class="form-control" name="shifted_remark" id="shifted_remark" cols="42" rows="4"></textarea>
					</div>
					  <div class="form-group mt-20">
						<label class="float-center" for="shifted_date">Shifted Date</label>
						<input name="shifted_date" type="text" value="<?php echo $this->input->post('shifted_date') ? $this->input->post('shifted_date') : date('Y-m-d');?>" class="form-control-static shift_datepicker" required>
					</div>
					</div>
			<div class="modal-footer justify-content-center">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
				<button type="submit" id="discountSubmit" class="btn btn-danger">Submit</button>
			</div>
			 <?php echo form_close(); ?>       		 
		</div>
			
	</div>
</div> 
<!-- Modal END -->
<script>
	$( ".shift_datepicker" ).datepicker({
		dateFormat: "yy-mm-dd", 
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		 minDate: 0,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',		
	});
	</script>