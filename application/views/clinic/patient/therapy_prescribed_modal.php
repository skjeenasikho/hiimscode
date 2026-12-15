<!-- Modal DELETE CONFIRM START -->
<div id="clickPrescribedModal" class="modal fade">
	<div class="modal-dialog modal-confirm">
		<div class="modal-content">
		<?php echo form_open_multipart('clinic/patient/therapy_planner/'.$patient['id'],array("class"=>"form-horizontal")); ?>
		   <input type="hidden" name="therapy_subscribe" id="therapy_subscribe" class="form-control" value="second">
			<div class="modal-header flex-column">
				<h4 class="modal-title w-100">Are you sure?</h4>
                 <p class="mt-20">Please fill given details for therapy Planner</p>				
                   <div class="form-group w-100 mt-20">
				   <div class="row">		
                       <div class="col-md-3"><label class="status" for="status">Therapy</label></div>
						<div class="col-md-6">  
						   <?php 
								$this->CI->load->model('Therapy_model');
								$therapyArr = $this->CI->Therapy_model->get_all_branch_therapy($patient['branch_id']);
							  ?>
							  <select name="therapy_id"  id="therapy_id"  class="form-control select_search" required> 
								<option value="">--Select--</option> 
								<?php 
								 for($i=0;$i<count($therapyArr);$i++) 
								 {  
								?> 
								 <option value="<?=$therapyArr[$i]['id']?>"><?=$therapyArr[$i]['medicine_name']?></option> 
								<?php 
								 } 
								?> 
							  </select>
                        </div>
					  </div>						  
					</div>
					 <div class="form-group w-100 mt-1"> 
					  <div class="row">	
					   <div class="col-md-3"><label for="total_therapy" class="control-label">No of Therapy</label> </div>
					   <div class="col-md-6"> 
					   <input type="number" name="prescribed_day"  id="prescribed_day"  value="" min="1" max="99" class="form-control" required>
					</div>				   
				   </div>
				   </div>
				   	<div class="form-group  w-100 mt-1">
                       <div class="row">				
            		  <div class="col-md-3"><label for="prescribed_start_date" class="control-label">Start Date<span class="text-danger">*</span></label></div>
                      <div class="col-md-6"><input type="text" name="prescribed_start_date"  id="prescribed_start_date"  value="<?php echo date('Y-m-d'); ?>" class="form-control-static datepicker" readonly required>  </div>
            		</div>
                   </div> 
       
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