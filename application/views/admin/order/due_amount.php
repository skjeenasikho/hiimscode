<?php
$branchId=$this->session->userdata('login_branch');
?>
<?php /*
<div class="row" style="padding-bottom:20px;">
	 <div class="col align-self-end">
	 	<a href="<?php echo site_url('admin/orders/due_amount'); ?>" class="btn btn-success float_right ml-5">Refresh</a>	
	 </div>
</div>
<div class="row">	
	<div class="col-md-2">
	<h5 class="font-20 mb-1"><?php echo str_replace('_',' ','Orders Due Amount'); ?></h5>
    </div>
	<div class="col-md-10">
	<p class="search-error mb-2" id="searchError" style="margin:0px; color:#fb434a;"></p>
	<?php echo form_open_multipart('admin/orders/due_amount_search/',array("class"=>"form-horizontal","id"=>"due_amount_search")); ?>
	<div class="float_left">
			<div class="row">	
	         <div class="col-md-3">             
				   UHID<br> <input name="uhid" id="dueUHID" type="text" value="<?php echo $this->input->post('uhid'); ?>" autocomplete="off" class="form-control-static input-d">
			   </div>
			<div class="col-md-3"> 
                 Contact Number <input name="contact_number" id="contact_number" class="input-d" type="text" value="<?php echo $this->input->post('contact_number'); ?>">
			</div>
			<div class="col-md-3"> 
                 Order Number <input name="order_number" id="order_number" class="input-d" type="text" value="<?php echo $this->input->post('order_number'); ?>">
			</div>
			<div class="col-md-3 mt-2"> 
                 <button type="submit" id="btnDueSearch" class="mr-0 btn btn-sm btn-success float_left mt-3">
					Search
				</button>  
			</div>
		  </div>	
	    </div>
 <?php echo form_close(); ?>
</div>
</div> */ ?>

<div class="row">
	<div class="col-12">
		<h5 class="font-20 mb-1"><?php echo str_replace('_',' ','Orders Due Amount'); ?></h5>
	</div>
</div>
<!--- Filter---->
<div class="custom_filter">
   <a href="javascript:;" id="due-order-amount-toggle-form">Filter</a>
</div>
<div id="form-container">
   <div class="filter">
      <div class="row">
         <div class="col-md-12 date_range" id="date_range_sec">
            <div class="form-group">
               <label for="date_range">Date Range</label>
               <input name="date_range" id="date_range" type="text" value="" autocomplete="off" class="form-control" placeholder="Date Range" />
            </div>
         </div>
         <div class="col-md-5 d-none clear-filter" id="clear_filter">
            <div class="form-group">
               <a class="btn btn-danger clear-filter-btn" href="javascript:;"> Clear Filter</a>
            </div>
         </div>
      </div>
	  <?php if($branchId == 0){ ?>
		<div class="row">
			<div class="col-12">
					<select name="branch" id="filter_branch" class="form-control">
						<option value="">Select Branch</option>
						<?php 
							if($branchs){ 
								foreach($branchs as $branch){
							?>
								<option value="<?php echo $branch['id']; ?>"><?php echo $branch['name']; ?></option>
							<?php
								}
							} 
					?>
					</select>
			</div>
		</div>

	  <?php } ?>
	  <div class="row">
         <div class="col-md-6">
            <div class="form-group">
               <input name="uhid" id="filter_uhid"  type="text" value="" autocomplete="off" class="form-control" placeholder="Uhid" />
            </div>
         </div>
         <div class="col-md-6">
            <div class="form-group">
               <input name="customer_name" id ="filter_customer_name" type="text" value="" autocomplete="off" class="form-control" placeholder="Customer Name" />
            </div>
         </div>
      </div>

	  <div class="row">
         <div class="col-md-6">
            <div class="form-group">
			<input name="contact_no" id ="filter_contact_no" type="text" value="" autocomplete="off" class="form-control" placeholder="Contact No." maxlength="10" onkeypress="return event.charCode >= 8 && event.charCode <= 57" />
            </div>
         </div>
         <div class="col-md-6">
            <div class="form-group">
                <input name="order_id" id ="filter_order_id" type="text" value="" autocomplete="off" class="form-control" placeholder="Order ID" onkeypress="return event.charCode >= 8 && event.charCode <= 57" />
             </div>
         </div>
      </div>
      <div class="row">
         <div class="col-md-6">
            <div class="form-group">
			   <select class='form-control' name='status'>
				   <option value=''>All</option>
				   <option value='pending'>Pending</option>
				   <option value='completed'>Completed</option>
			   </select>
            </div>
         </div>
         <div class="col-md-6">
            <div class="form-group">
				<input name="order_amount" id="filter_order_amount" type="text" value="" autocomplete="off" class="form-control" placeholder="Order Amount" onkeypress="return event.charCode >= 8 && event.charCode <= 57" />
            </div>
         </div>
		 <div class="col-md-6">
            <div class="form-group">
               <input name="patient_panel" id="patient_panel"  type="text" value="" autocomplete="off" class="form-control" placeholder="Patient Panel" />
            </div>
         </div>
      </div>

	  
   </div>
</div>

    <div style="clear:both;"></div>   
<!--Data display of doctor-->       
<input type="hidden" name="branch_id" id="branch_id" value="<?php echo $branchId; ?>" />
<table id="due-amount-datatable" class="table activate-select dt-responsive nowrap" >
<thead>
    <tr>
	<th>#</th>
    <?php  if($branchId==0){ ?>	
	<th>Branch</th>
	<?php } ?>
	<th>UHID</th>	
	<th>Customer Name</th>
	<th>Patient Panel</th>	
	<th>Contact Number</th>
	<th>Order ID</th>
	<th>Invoice ID</th>
	<th>Order Amount</th>
	<th>Recieved Amount</th>
	<th>Due Amt</th>
	<th>Paid Amt</th>
	<th>Balance Amt</th>
	<td>Remark</td>
	<th>Created At</th>
	<th>Added By</th>
	<th>Actions</th>
    </tr>
</thead>
</table>
<!--End of Data display of order//--> 
<?php include('due_amount_payment_modal.php'); ?>
<!--JQuery-->
<script>
	$("#btnDueSearch").click(function () { 
	var getuhid = $('#dueUHID').val();
	var getContactNumber = $('#contact_number').val();
	var getOrderNumber = $('#order_number').val();
	if(getuhid == '' && getContactNumber == '' && getOrderNumber == ''){
	  $('#searchError').html("Please enter at least one search value"); 
      return false;	  
	}
});

function dueAmountPaymentConfirm(element){
	let patient_panel = element.getAttribute('patient_panel');
	console.log(patient_panel);
	var dueAmount = $('#due_amount_'+element.id).val(); 
	$('#due_amount_id').val(element.id);
    $('#balance_amount').val(dueAmount);	
	$('#balanceAmount').val(dueAmount);	
	if(['TPA', 'TPA (Private Insurance)'].includes(patient_panel)){
		let html = `<div class='col-6 text-left'>
						<label>Transaction</label>
						<input class="form-control" name="transaction" required>
					</div>
					<div class='col-6 text-left'>
						<label>Transaction Date</label>
						<input class="form-control globalDatePick" name="transaction_date" required>
					</div>
					<div class='col-12 text-left'>
						<label>Remarks</label>
						<textarea class="form-control" name="remark"></textarea>
					</div>
					`;
		$('.appendTrans').html(html);
		appendDatePick();
	}
	console.log(patient_panel);
}

$('#dueAmountConfirmBtn').click(function(){
	var dueAmount=$('#due_amount').val(); 
	var balAmount=$('#balance_amount').val();
	if(dueAmount > balAmount){
		alert('Amount should be less then due amount and greate then 0');
		return false;
	  }
});
$("#due-order-amount-toggle-form").click(function () {
	$("#form-container").toggleClass("form-visible");
});
</script> 

