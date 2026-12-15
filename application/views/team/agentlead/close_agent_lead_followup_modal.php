<!-- Modal DELETE CONFIRM START -->
<div id="closeAgentFollowupLeadModal" class="modal fade">
	<div class="modal-dialog modal-confirm">
		<div class="modal-content">
			<?php echo form_open_multipart('team/agentlead/close_agent_followup',array("class"=>"form-horizontal")); ?>
		    <input type="hidden" name="followup_id" id="close_agent_followup_id" class="form-control" value="">
			<div class="modal-header flex-column">
				<h4 class="modal-title w-100">Are you sure?</h4>
                 <p class="mt-20">Please Fill given details as per patient discussion</p>				
             </div>
			 <div class="modal-body">
			 <div class="form-group"> 
			  <label for="lead_remark" class="col-md-12 control-label">Remark</label> 
			  <div class="col-md-12"> 
			  <textarea name="lead_remark" id="lead_remark" class="form-control" required></textarea> 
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