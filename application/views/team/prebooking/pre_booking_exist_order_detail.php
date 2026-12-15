<!-- Modal DELETE CONFIRM START -->
<div id="preBookingPatientOrderConfirmModal" class="modal fade" data-keyboard="false" data-backdrop="static">
    <div class="modal-dialog modal-lg">
        <div class="modal-content p-3"><span class="text-right" style="margin-top:-32px;"><a data-dismiss="modal"><i class="zmdi zmdi-close"></i></a></span>
			<div class="modal-header flex-column">
				<h5 class="modal-title w-100 pb-1 text-center">Patient History</h5>
				</div>
				<div class="modal-body">
                  <div class="form-group w-100 mt-1"> 
				  <div class="row" id="existOrderDetail">
				    <div class="table-responsive" style="overflow-x:auto; height:470px;">
				    <table class="table" style="font-size:11px;">
				    <tr>
					<th>Enq NO</th>
					<th>Order NO</th>
					<th>Disposition</th>
					<th>CC Name</th>
					<th>Agent Remark</th>
					<th>AV Remark</th>
					<th>Customer Name</th>
					<th>District</th>
					<th>Pincode</th>
					<th>Price</th>
					<th>Scheme Name</th>
					<th>Dealer Code</th>
					<th>Scheme Code</th>
					<th>Status</th>
					<th>Order Date</th>
					</tr>
				   </table>
				   </div>
				   </div>
				 </div>			
                 </div>
                 <button type="button" class="btn btn-danger w-10" style="width:120px; color:#fff;" data-dismiss="modal">Close</button>
    	</div>
	</div>
</div> 
<script>
    $(document).ready(function(){
  $('.table-responsive').doubleScroll();
});
</script>
<!-- Modal END -->