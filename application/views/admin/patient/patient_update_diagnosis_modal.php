<!-- Modal DELETE CONFIRM START -->
<div id="clickUpdateDiagnosisModal" class="modal fade">
	<div class="modal-dialog modal-confirm">
		<div class="modal-content">
			<?php echo form_open_multipart('admin/patient/diagnosis_update/'.$patient['id'],array("class"=>"form-horizontal")); ?>
			 <input type="hidden" id="patient_id" name="patient_id"  value="<?=$patient['id']?>">
			 <input type="hidden" id="patient_uhid" name="patient_uhid"  value="<?=$patient['uhid']?>">
		 	 <div class="modal-header flex-column">
				<h4 class="modal-title w-100">Are you sure?</h4>
                 <p class="mt-20">Select Diagnosis</p>
               <?php 
                $this->CI->load->model('Diagnosis_model'); 
                $diagnosisArr = $this->CI->Diagnosis_model->get_diagnosis_list();
              ?>	
               <select name="patient_diagnosis"  id="diagnose_category"  class="form-control diagnosis_select_search" required> 
				<option value="">--Select--</option> 
				<?php 
				 for($i=0;$i<count($diagnosisArr);$i++) 
				 {  
				?> 
				 <option value="<?=$diagnosisArr[$i]['id']?>"><?=$diagnosisArr[$i]['name']?></option> 
				<?php 
				 } 
				?> 
			  </select> 
			       <p class="mt-20">Sub Diagnosis</p>
                   <!-- <div class="col-md-6"> -->
                     <select name="sub_diagnosis"  id="sub_diagnosis"  class="form-control select_search">
                  <option value="">--Select--</option>
                 </select>
            <!-- </div> -->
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

