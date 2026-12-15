<!-- Modal DELETE CONFIRM START -->
<div id="dataCancelConfirmModal" class="modal fade">
	<div class="modal-dialog modal-confirm">
		<div class="modal-content">
		   <?php echo form_open_multipart('clinic/orders/cancel/'.$c['id'],array("class"=>"form-horizontal")); ?>
			<div class="modal-header flex-column">
				<div class="icon-box">
					<i class="material-icons"><i class="fa fa-times" aria-hidden="true"></i></i>
				</div>						
				<h4 class="modal-title w-100">Are you sure?</h4>	
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
			</div>
			<div class="modal-body">
				<p>Do you really want to Cancel this Order?</p>
				 <div class="form-group w-100 mt-20">
				   <div class="row">		
				     <div class="custom-control w-100 text-center">
						<textarea id="cancel_remark" name="cancel_remark" rows='4' cols='32' placeholder="Enter Cancel Remark" required></textarea>
					 </div>
					  </div>						  
					</div>
			</div>
			<div class="modal-footer justify-content-center">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
				<button type="submit" class="btn btn-danger">Confirm</button>
			</div>
			 <?php echo form_close(); ?>	
		</div>
	</div>
</div> 
<!-- Modal END -->