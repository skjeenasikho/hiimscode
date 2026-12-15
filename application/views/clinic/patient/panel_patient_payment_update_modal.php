<!-- Modal DELETE CONFIRM START -->
<div id="PanelPatientPaymentModal" class="modal fade">
	<div class="modal-dialog">
		<div class="modal-content">
		<?php echo form_open_multipart('clinic/patient/panel_payment/'.$patient['patient_id'],array("class"=>"form-horizontal")); ?>
		    <input type="hidden" name="patient_id" id="hidden_patient_id" class="form-control" value="<?php echo $patient['patient_id']; ?>">
		    <input type="hidden" name="patient_uhid" id="hidden_patient_uhid" class="form-control" value="<?php echo $patient['uhid']; ?>">
		 	<div class="modal-header flex-column">
				<h4 class="modal-title w-100">Patient Payment Details</h4>
				 <p id="patient_name"></p>
        	</div>
			<div class="modal-body">
			 <div class="row mb-4"> 
              <label for="upload_date" class="col-md-4 control-label">Upload Date</label> 
              <div class="col-md-8"> 
                 <input type="text" name="upload_date"  id="upload_date"  value="<?php echo $patient['upload_date']; ?>" class="form-control-static datepicker" readonly required>
              </div> 
              </div>
              <div class="row mb-4"> 
              <label for="upload_amount" class="col-md-4 control-label">Upload Amount</label> 
              <div class="col-md-8"> 
                 <input type="number" name="upload_amount"  id="upload_amount"  value=<?php echo $patient['upload_amount']; ?>"" class="form-control-static" required>
              </div> 
              </div>
              <div class="row mb-4"> 
              <label for="recieve_date" class="col-md-4 control-label">Recieve Date</label> 
              <div class="col-md-8"> 
                 <input type="text" name="recieve_date"  id="recieve_date"  value="<?php echo $patient['recieve_date']; ?>" class="form-control-static datepicker" readonly>
              </div> 
              </div>
              <div class="row mb-4"> 
              <label for="recieve_amount" class="col-md-4 control-label">Recieve Amount</label> 
              <div class="col-md-8"> 
                 <input type="number" name="recieve_amount"  id="recieve_amount"  value="<?php echo $patient['recieve_amount']; ?>" class="form-control-static">
              </div> 
              </div>
           
				<p id="modal_text">
				     <div class="row mb-4"> 
              <label for="tds_amount" class="col-md-4 control-label">TDS Amount</label> 
              <div class="col-md-8"> 
                 <input type="number" name="tds_amount"  id="tds_amount"  value="<?php echo $patient['tds_amount']; ?>" class="form-control-static">
              </div> 
              </div>
               <div class="row mb-4"> 
              <label for="utr_number" class="col-md-4 control-label">UTR Number</label> 
              <div class="col-md-8"> 
                 <input type="text" name="utr_number"  id="utr_number"  value="<?php echo $patient['utr_number']; ?>" class="form-control-static">
              </div> 
              </div>
               <div class="row mb-4"> 
              <label for="remark" class="col-md-4 control-label">Remark</label> 
              <div class="col-md-8"> 
                 <textarea name="remark"  id="remark" row="3" class="form-control"><?php echo $patient['remark']; ?></textarea>
              </div> 
              </div>
				</p>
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