<!-- Modal DELETE CONFIRM START -->
<div id="clickConfirmInvoiceModal" class="modal fade">
	<div class="modal-dialog modal-confirm">
		<div class="modal-content">
			<div class="modal-header flex-column">
				<div class="icon-box">
					<i class="material-icons"><i class="fa fa-times" aria-hidden="true"></i></i>
				</div>						
				<h4 class="modal-title w-100">Are you sure?</h4>
                <p class="mt-20 text-center">Please Check Amount before create payment invoice</p>				
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
			</div>
			<div class="modal-body">
				<p id="modal_text"></p>
			</div>
			<div class="modal-footer justify-content-center">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
				<a id="modal_shift" href="" target="_blank"><button type="button" class="btn btn-danger">Confirm</button></a>
			</div>
		</div>
	</div>
</div> 
<!-- Modal END -->