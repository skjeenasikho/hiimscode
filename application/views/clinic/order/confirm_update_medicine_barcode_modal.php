<!-- Modal Medicine Barcode CONFIRM START -->
<div id="customerMedicineBarcodeConfirmModal" class="modal fade">
	<div class="modal-dialog modal-confirm">
		<div class="modal-content">
			<?php echo form_open_multipart('clinic/orders/customer_update_order_medicine_barcode',array("class"=>"form-horizontal")); ?>
			<input type="hidden" name="cart_order_id" id="cart_order_id" class="form-control" value="<?=$barArr['cart_order_id']?>">
		 	<input type="hidden" name="branch_id" id="branch_id" class="form-control" value="<?=$barArr['branch_id']?>">
			<input type="hidden" name="sales_id" id="sales_id" class="form-control" value="<?=$barArr['sales_id']?>">
			<input type="hidden" name="product_id" id="product_id" class="form-control" value="<?=$barArr['product_id']?>">
			<input type="hidden" name="medicine_id" id="medicine_id" class="form-control" value="<?=$barArr['medicine_id']?>">
			<input type="hidden" name="loopid" id="loopid" class="form-control" value="<?=$barArr['loopid']?>">
			
			<div class="modal-header flex-column">
				<h4 class="modal-title w-100">Add Product Barcode</h4>
                 <div class="form-group w-100 mt-20">
				   <div class="row">		
				     <div class="custom-control w-100 text-center" id="product_update_barcode_modal">					   
					  <input type="text" id="barcode" name="barcode"  value="" class="form-control mb-1 product_update_barcode" placeholder="product barcode" required style="text-transform:uppercase">
						<div id="status_barcode"></div>
					 </div>
					  </div>						  
					</div>
					</div>
			<div class="modal-footer justify-content-center">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
				<a id="modal_shift" href=""><button type="submit" id="updBarcodeSubmit" class="btn btn-danger" disabled>Submit</button></a>
			</div>
			 <?php echo form_close(); ?>	
		</div>
	</div>
</div> 
<!-- Modal END -->