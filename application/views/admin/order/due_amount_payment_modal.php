<!-- Modal DELETE CONFIRM START -->
<div id="dueAmountPaymentModal" class="modal fade">
	<div class="modal-dialog modal-confirm" style="width: 550px;">
		<div class="modal-content">
		   <?php echo form_open_multipart('admin/orders/due_amount_payment_deposit',array("class"=>"form-horizontal")); ?>
		    <input type="hidden" name="due_amount_id" id="due_amount_id" value="">
			<input type="hidden" name="balance_amount" id="balance_amount" value="">
			<div class="modal-header flex-column">
				<h4 class="modal-title w-100">Are you sure?</h4>	
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
			</div>
			<div class="modal-body">
				<p>Do you really want to paid due amount of this Order?</p>
				<div class="row" id="dueContainer">
					<div class="col-12 text-left">
						<label for="payment_mode" class="control-label ">Due Amount</label>
						<div class="input-group mb-3">
							<div class="input-group-prepend">
								<span class="input-group-text" id="basic-addon1">₹</span>
							</div>
							<input readonly  id="balanceAmount" class='form-control' style="height: 34px;" onclick="this.blur()">
						</div>
					</div>
					<div class="col-12 text-left">
						<label for="payment_mode" class="control-label ">Paid Amount</label>
						<div class="input-group mb-3">
							<div class="input-group-prepend">
								<span class="input-group-text" id="basic-addon1">₹</span>
							</div>
							<input type="text" name="due_amount" id="due_amount" oninput='onlyNumberWithPoint(this, document.querySelector(`#balanceAmount`).value)' class='form-control' required style="height: 34px;">
						</div>
					</div>					  
				</div>
				<div class="appendTrans row">
				    
				</div>
			</div>
			<div class="modal-footer justify-content-center">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
				<button type="submit" id="dueAmountConfirmBtn" class="btn btn-danger">Confirm</button>
			</div>
			 <?php echo form_close(); ?>	
		</div>
	</div>
</div> 
<!-- Modal END -->