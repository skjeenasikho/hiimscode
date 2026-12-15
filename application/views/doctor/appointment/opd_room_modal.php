<!-- Modal DELETE CONFIRM START -->
<div id="confirmOPDRoomModal" class="modal fade">
	<div class="modal-dialog modal-confirm">
	<?php echo form_open_multipart('doctor/appointment/doctor_opd_assign',array("class"=>"form-horizontal")); ?>
		<div class="modal-content">
			<div class="modal-header flex-column">
				<div class="icon-box">
					<i class="material-icons"><i class="fa fa-user-md" aria-hidden="true"></i></i>
				</div>						
				<h4 class="modal-title w-100">Select OPD Room</h4>
				
				   <div class="form-group w-100 mt-20">
			       <div class="row">		
					  <div class="col-md-6">		
					  <label for="Doctor" class="control-label">OPD Room</label>
					 </div>		  
					  <div class="col-md-6"> 
					<?php 
						$dataArr = $this->CI->Appointment_model->get_branch_opd_rooms();
					  ?>
					  <select name="opd_id"  id="opd_id"  class="form-control" required> 
						<option value="">--Select--</option> 
						<?php 
						 for($i=0;$i<count($dataArr);$i++) 
						 {  
						?> 
						 <option value="<?=$dataArr[$i]['id']?>"><?=$dataArr[$i]['room_no']?></option> 
						<?php 
						 } 
						?> 
					  </select>
					</div> 
				   </div>
				  </div>
				 
          </div>
			<div class="modal-body">
				<p id="modal_text"></p>
			</div>
			<div class="modal-footer justify-content-center">
				<button type="submit" class="btn btn-danger">Confirm</button>
			</div>
		</div>
		<?php echo form_close(); ?>	
	</div>
</div> 
<!-- Modal END -->