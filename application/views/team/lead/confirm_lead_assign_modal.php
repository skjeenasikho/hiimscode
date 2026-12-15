<!-- Modal DELETE CONFIRM START -->
<div id="allLeadAssignConfirmModal" class="modal fade">
	<div class="modal-dialog modal-confirm">
		<div class="modal-content">
			<?php echo form_open_multipart('team/appointment/lead_assign_to_agent',array("class"=>"form-horizontal")); ?>
		    <input type="hidden" name="patient_type" id="patient_type" class="form-control" value="opd">
			<input type="hidden" name="sel_patient_uhid" id="select_patient_uhid" class="form-control" value="">
			<div class="modal-header flex-column">
				<h4 class="modal-title w-100">Are you sure?</h4>
                 <p class="mt-20">Please Check before assign lead to Agent</p>				
             </div>
			 <div class="modal-body">
			 <?php $userId=$this->session->userdata('id');  ?>
			 <?php
			   $this->CI->load->model('Followup_model');
			   $dataArrAgent = $this->CI->Followup_model->get_agent_by_managerid($userId);
			   ?>
			    <div class="form-group"> 
		     <select name="agent_id"  id="search_agent_id"  class="form-control" required> 
				<option value="">--Select Agent--</option> 
				<?php 
				 for($i=0;$i<count($dataArrAgent);$i++) 
				 {  
				?> 
				 <option value="<?=$dataArrAgent[$i]['agent_id']?>"><?=$dataArrAgent[$i]['name']?></option> 
				<?php 
				 } 
				?> 
			  </select>
			  </div>
			  	  <div class="form-group">
      			  <label for="followup_remark" class="col-md-12 control-label">Reason</lable>
      			   <div class="col-md-12"> 
                        <textarea class="form-control" name="reason" id="reason" required></textarea>
                    </div> 
			  </div>
			    <div class="form-group"> 
			  <label for="followup_remark" class="col-md-12 control-label">Followup date</label> 
			  <div class="col-md-12"> 
			   <input name="next_followup_date" type="text" value="<?php echo date('Y-m-d');?>" class="form-control-static followup_datepicker">
			  </div> 
           </div> 
			</div>
			<div class="modal-footer justify-content-center">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
				<button type="submit" class="btn btn-danger">Submit</button>
			</div>
			 <?php echo form_close(); ?>	
		</div>
	</div>
</div> 
<!-- Modal END -->