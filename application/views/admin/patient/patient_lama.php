<h5 class="font-20 mt-15 mb-1">Add patient lama report</h5>
<!--Form to save data-->
<div class="clearfix"></div>
<div class="padding_10">
<?php
   $this->CI->load->model('Registration_model');
   $patientArr = $this->CI->Registration_model->get_patient_registration($patient['patient_id']);
   //echo $patientArr['branch_id'];
   ?>
<span><b>Patient:</b> <?php echo $patientArr['patient'].'('.$patientArr['contact_number'].')'; ?>  <b>Registeration Date:</b> <?php echo date("d-m-Y h:i A", strtotime($patient['created_at'])); ?></span>
</div>
<div class="card">
   <div class="card-body">
  <?php echo form_open_multipart('admin/patient/lama/'.$patient['id'],array("class"=>"form-horizontal", "id"=>"lamaModal")); ?>
		<div class="form-group"> 
		  <label for="pkg_remark" class="col-md-4 control-label">Remark <span class="text-danger"></span></label> 
		  <div class="col-md-8"> 
		  <textarea name="remark" rows=12 class="form-control" id="remark" required></textarea>
		  </div> 
		 </div>
		  <div class="form-group"> 
			<button type="submit" class="btn btn-success">Submit</button>
		</div>
 <?php echo form_close(); ?>	
</div>
</div>
<!--End of Form to save data//-->
<!-- Modal DELETE CONFIRM START -->
<div id="lamaConfirmModal" class="modal fade">
	<div class="modal-dialog modal-confirm">
		<div class="modal-content">
			<div class="modal-header flex-column">
				<div class="icon-box">
					<i class="material-icons"><i class="fa fa-times" aria-hidden="true"></i></i>
				</div>						
				<h4 class="modal-title w-100">Are you sure?</h4>	
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
			</div>
			<div class="modal-body">
				<p>Do you really want to LAMA this Patient?</p>
			</div>
			<div class="modal-footer justify-content-center">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
				<button id="lamaConfirmOK" type="submit" class="btn btn-danger">Confirm</button>
			</div>
		</div>
	</div>
</div> 
<!-- Modal END -->
<script>
$('#lamaModal').on('submit', function(e) {
  e.preventDefault(); //stop submit
  $('#lamaConfirmModal').modal('show');  
});
$('#lamaConfirmOK').click(function() {
    // handle form processing here
  	$('#lamaModal').submit();
});

</script>

