<!-- Modal DELETE CONFIRM START -->
<div id="clickDoctorChangeModal" class="modal fade">
	<div class="modal-dialog modal-confirm">
		<div class="modal-content">
		<?php echo form_open_multipart('admin/patient/doctor_change',array("class"=>"form-horizontal")); ?>
		    <input type="hidden" name="patient_id" class="form-control" value="<?php echo $c['patient_id']; ?>">
		    <input type="hidden" name="doctor_id" class="form-control" value="<?php echo $docDataArr['id']; ?>">
		    <input type="hidden" name="branch_id" class="form-control" value="<?php echo $branchArr['id']; ?>">
			<div class="modal-header flex-column">
				<h4 class="modal-title w-100">Are you sure?</h4>
                 <p class="float-center mt-20">You want to change doctor?</p>				
                  <div class="form-group mt-10">
						<label class="float-center" for="present_doctor">Present Doctor: </lable> &nbsp; </label><b><?php echo $docDataArr['name']; ?></b>
					</div>
					<div class="form-group mt-10">
						<label for="Doctor" class="control-label">Select New Doctor</label>
        			  <?php
        				 $this->CI->load->model('Doctor_model');
                         $doctorArr = $this->CI->Doctor_model->get_active_doctor_list();
                      ?>
        			  <select name="new_doctor_id"  id="new_doctor_id"  class="form-control select_search" required>
        				<option value="">--Select--</option>
        				<?php
        				 for($i=0;$i<count($doctorArr);$i++){
        				?>
        				<option value="<?=$doctorArr[$i]['id']?>" <?php if($this->input->post('doctor_id')==$doctorArr[$i]['id']){ echo "selected";} ?>><?=$doctorArr[$i]['name'].' ('.$doctorArr[$i]['emp_id']?>)</option>
        				<?php } ?>
        			  </select>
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
