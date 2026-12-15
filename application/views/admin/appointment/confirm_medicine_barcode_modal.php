<!-- Modal Medicine Barcode CONFIRM START -->
<div id="medicineBarcodeConfirmModal" class="modal fade">
	<div class="modal-dialog modal-confirm">
		<div class="modal-content">
			<?php echo form_open_multipart('admin/appointment/pharmacist_medicine_barcode_update',array("class"=>"form-horizontal")); ?>
		 	<input type="hidden" name="branch_id" id="branch_id" class="form-control" value="<?=$barArr['branch_id']??''?>">
			<input type="hidden" name="product_id" id="product_id" class="form-control" value="<?=$barArr['product_id']??''?>">
			<input type="hidden" name="qty" id="qty" class="form-control" value="<?=$barArr['qty']??''?>">
			<input type="hidden" name="patient_id" id="patient_id" class="form-control" value="<?=$barArr['patient_id']??''?>">
			<input type="hidden" name="patient_medicine_id" id="patient_medicine_id" class="form-control" value="<?=$barArr['patient_medicine_id']??''?>">
			<input type="hidden" name="medicine_id" id="medicine_id" class="form-control" value="<?=$barArr['medicine_id']??''?>">
			<div class="modal-header flex-column">
				<h4 class="modal-title w-100">Add Product Barcode</h4>
                 <div class="form-group w-100 mt-20">
				   <div class="row">		
				     <div class="custom-control w-100 text-center" id="product_barcode_modal">					   
					    <?php
						if($barArr['qty']){
							for($i=1; $i<=$barArr['qty'];$i++){ ?>
								<input type="text" id="barcode_<?=$i?>" name="barcode_<?=$i?>"  value="" class="form-control mb-1 product_barcode" placeholder="product barcode <?=$i?>" required style="text-transform:uppercase">
								<div id="status_barcode_<?=$i?>"></div>
							<?php } 
						} ?>
					 </div>
					  </div>						  
					</div>
					</div>
			<div class="modal-footer justify-content-center">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
				<a id="modal_shift" href=""><button type="submit" id="barcodeSubmit" class="btn btn-danger" disabled>Submit</button></a>
			</div>
			 <?php echo form_close(); ?>	
		</div>
	</div>
</div> 
<!-- Modal END -->