<!-- Modal DELETE CONFIRM START -->
<div id="clickPaymentEditModal" class="modal fade">
	<div class="modal-dialog modal-confirm">      
		<div class="modal-content">
		<?php echo form_open_multipart('clinic/patient/bill/'.$patient['id'],array("class"=>"form-horizontal")); ?>
			<div class="card">
			 <div class="card-body">  
			 <div class="row">		
			  <div class="col-md-12"> 
			   <h5 class="font-20 mt-15 mb-1">Payment Details</h5>   
					<div class="form-group"> 
					  <label for="price" class="col-md-8 control-label">Pirce</label> 
					  <div class="col-md-12"> 
					   <input type="text" name="price" value="" class="form-control" id="paymentCategoryPrice" required> 
					  </div> 
					   </div>
					  
					<div class="form-group"> 
					  <label for="payment_mode" class="col-md-8 control-label">Mode of Payment</label> 
					  <div class="col-md-10"> 
						   <select name="payment_mode"  id="payment_mode"  class="form-control" required> 
							<option value="">--Select--</option> 
							 <option value="online">Online</option> 
							 <option value="offline">Offline</option> 			
						  </select>
					  </div> 
					   </div>
					   <div class="form-group" id="online_payment_method"> 
					  <label for="payment_method" class="col-md-8 control-label">Payment Method</label> 
					  <div class="col-md-10"> 
						<select name="payment_method"  id="payment_method"  class="form-control" required> 
							<option value="">--Select--</option> 
							<option value="Paytm">Paytm</option> 
							<option value="Google Pay">Google Pay</option>
							<option value="Phone Pay">Phone Pay</option>
							<option value="Netbanking">Netbanking </option>
							<option value="Bank Transfer">Bank Transfer</option>
							<option value="Debit cards">Debit cards</option>
							<option value="Credit Cards">Credit Cards</option>
							<option value="Other">Other</option>				
						  </select>
					  </div> 
					   </div>
					
					 <div class="form-group" id="online_trnsation_id"> 
					  <label for="transaction_id" class="col-md-8 control-label">Transation/Reciept ID </label> 
					  <div class="col-md-10"> 
					   <input type="text" name="transaction_id"  id="transaction_id"  value="" class="form-control" required>
					  </div> 
					   </div>
					    <div class="form-group"> 
					  <label for="remark" class="col-md-8 control-label">Remark</label> 
					  <div class="col-md-10 mt-1"> 
					   <textarea name="remark" class="form-control" id="remark" rows="5"></textarea> 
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