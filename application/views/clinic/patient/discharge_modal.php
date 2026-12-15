<!-- Modal DELETE CONFIRM START -->
<div id="clickConfirmModal" class="modal fade">
	<div class="modal-dialog modal-confirm">
		<div class="modal-content">
		<?php echo form_open_multipart('clinic/patient/discharge',array("class"=>"form-horizontal")); ?>
		    <input type="hidden" name="patient_id" class="form-control" value="<?php echo $patient['id']; ?>">
			<div class="modal-header flex-column">
				<h4 class="modal-title w-100">Are you sure?</h4>
                 <p class="mt-20">Are you sure you want to discharge this patient? This action cannot be rolled back.</p>				
                   <div class="form-group mt-20">
						<label class="float-center" for="emailaddress">Enter Remark</label>
						<textarea class="form-control" name="discharge_remark" id="discharge_remark" cols="42" rows="4"></textarea>
					</div>
					<div class="form-group mt-20">
						<label class="float-center" for="discharge_date">Discharge Date</label>
						 <input type="text" value="<?php echo ($this->input->post('discharge_date') ? $this->input->post('discharge_date') : date('Y-m-d')); ?>" id="discharge_date" name="discharge_date" class="form-control-static" required readonly>
						 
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
<script>
	$( ".datepicker" ).datepicker({
		dateFormat: "yy-mm-dd", 
		changeYear: true,
		changeMonth: true,
		maxDate: 0,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
	});
	$( ".reg_datepicker" ).datepicker({
		dateFormat: "yy-mm-dd", 
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
		onSelect: function(registration_date, inst) 
		 { 
		  var appt_date=$(".datepicker").val();
		  if(new Date(appt_date) < new Date(registration_date))
			{ 
	        alert("Registration Date must be less or equal then appontment date"); 
		    $(".reg_datepicker").val('');
		   }
	    }
	});
</script>
<!-- Modal END -->