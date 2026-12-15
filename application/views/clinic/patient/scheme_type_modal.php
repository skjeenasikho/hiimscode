<!-- Modal DELETE CONFIRM START -->
<div id="clickSchemeTypeModal" class="modal fade">
	<div class="modal-dialog modal-confirm">      
		<div class="modal-content">
		<?php echo form_open_multipart('clinic/patient/schemeUpdate/'.$patient['id'],array("class"=>"form-horizontal")); ?>
		<input type="hidden" name="uhid" value="<?php echo $patient['uhid']; ?>"> 
			<div class="card">
			 <div class="card-body">  
			 <div class="row">		
			  <div class="col-md-12"> 
			   <h5 class="font-20 mt-15 mb-1">Patient Scheme Details</h5>   
					<div class="form-group">
					  <label for="scheme_type" class="col-md-8 control-label">Scheme Type</label> 
					  <div class="col-md-10"> 
						   <select name="scheme_type"  id="scheme_type"  class="form-control" required> 
							<option value="">--Select--</option> 
							 <option value="Reimbursement" <?php echo ($patientArr['scheme_type'] == 'Reimbursement') ? 'selected' : ''; ?>>Reimbursement</option> 			
							 <option value="Cashless" <?php echo ($patientArr['scheme_type'] == 'Cashless') ? 'selected' : ''; ?>>Cashless</option> 
						  </select>
					  </div> 
					   </div>
				   		
				</div>
			 </div>
			 <div class="form-group">
				<div class="col-sm-offset-4 col-sm-8">
					<button type="submit" class="btn btn-success">Save</button>
				</div>
			</div>
			</div>
			</div>
			<?php echo form_close(); ?>
			<!--End of Form to save data//-->


					 
		</div>
			
	</div>
</div> 
<!-- Modal END -->