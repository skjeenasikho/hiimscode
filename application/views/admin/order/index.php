<?php
$branchId = $this->session->userdata('login_branch');
$groupId = $this->session->userdata('group_id');
$this->CI->load->model('Configuration_model');
$configArr = $this->CI->Configuration_model->get_configuration();
?>

<div class="row" style="padding-bottom:20px;">
	<div class="col align-self-end">
		<a href="<?php echo site_url('admin/orders/index'); ?>" class="btn btn-success float_right ml-5">Refresh</a>
		<a href="<?php echo site_url('admin/orders/create_order'); ?>" class="btn btn-success float_right">Create New Order</a>
	</div>
</div>
<div class="row">
	<div class="col-12">
		<h5 class="font-20 mb-1"><?php echo str_replace('_', ' ', 'All Orders'); ?></h5>
	</div>
</div>

<!--- Filter---->
<div class="custom_filter">
	<a href="javascript:;" id="all-order-toggle-form">Filter</a>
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
		<?php if ($branchId == 0) { ?>
			<div class="row">
				<div class="col-12">
					<select name="branch" id="filter_branch" class="form-control">
						<option value="">Select Branch</option>
						<?php
						if ($branchs) {
							foreach ($branchs as $branch) {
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
					<input name="uhid" id="filter_uhid" type="text" value="" autocomplete="off" class="form-control" placeholder="Patient Uhid" />
				</div>
			</div>
			<div class="col-md-6">
				<div class="form-group">
					<input name="customer_name" id="filter_customer_name" type="text" value="" autocomplete="off" class="form-control" placeholder="Customer Name" />
				</div>
			</div>
		</div>

		<div class="row">
			<div class="col-md-6">
				<div class="form-group">
					<input name="contact_no" id="filter_contact_no" type="text" value="" autocomplete="off" class="form-control" placeholder="Contact No." maxlength="10" onkeypress="return event.charCode >= 8 && event.charCode <= 57" />
				</div>
			</div>
			<div class="col-md-6">
				<div class="form-group">
					<input name="order_id" id="filter_order_id" type="text" value="" autocomplete="off" class="form-control" placeholder="Order No." onkeypress="return event.charCode >= 8 && event.charCode <= 57" />
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-md-6">
				<div class="form-group">
					<input name="ks_order_id" id="filter_ks_order_id" type="text" value="" autocomplete="off" class="form-control" placeholder="KS Order ID" onkeypress="return event.charCode >= 8 && event.charCode <= 57" />
				</div>
			</div>
			<div class="col-md-6">
				<div class="form-group">
					<select name="status" id="filter_status" class="form-control">
						<option value="">--Status--</option>
						<option value="1">Success</option>
						<option value="2">Pending</option>
					</select>
				</div>
			</div>


		</div>
		<div class="row">
			<div class="col-md-6">
				<div class="form-group">
					<input name="delivery_status" id="filter_delivery_status" type="text" value="" autocomplete="off" class="form-control" placeholder="Delivery Status" />
				</div>
			</div>
		</div>


	</div>
</div>

<!--- Filter---->

<?php /*
<div class="row">
	<div class="col-md-2">
	<h5 class="font-20 mb-1"><?php echo str_replace('_',' ','All Orders'); ?></h5>
    </div>
    <p class="search-error" id="searchError" style="margin:0px;">please select/enter atleast one value</p>
	<div class="col-md-10">
	<?php echo form_open_multipart('admin/orders/search/',array("class"=>"form-horizontal","id"=>"orderSearch")); ?>
	<?php
	    $branchId=$this->session->userdata('login_branch');
		if($branchId==0){
	   ?>
	<div class="float_left padding_10 mr-5 mt-3">
	   <?php
		   $this->CI->load->model('Branch_model');
		   $dataArrBracnh = $this->CI->Branch_model->get_all_branch();
		   //print_r($dataArrBracnh);
		?>
		 <select name="branch_id"  id="search_branch_id"  class="form-control select_search">
				<option value="">--Select Branch--</option>
				<?php
				 for($i=0;$i<count($dataArrBracnh);$i++)
				 {
				?>
				 <option value="<?=$dataArrBracnh[$i]['id']?>" <?php if($branch_id==$dataArrBracnh[$i]['id']){ echo "selected";} ?>><?=$dataArrBracnh[$i]['name']?></option>
				<?php
				 }
				?>
			  </select>
	  </div>
	   <?php }else{ ?>
	       <input name="branch_id" type="hidden" value="<?php echo $branchId;?>">
	   <?php } ?>
	<div class="float_left">
			<div class="row">
	         <div class="col-md-3">
				   Date From<br> <input name="from_date" type="text" value="<?php echo $this->input->post('from_date'); ?>" autocomplete="off" class="form-control-static datepicker input-d">
				   </div>
				<div class="col-md-3">
				  To<br><input name="to_date" type="text" value="<?php echo $this->input->post('to_date'); ?>" autocomplete="off" class="form-control-static to_datepicker textbox-d">
				  </div> 
				<div class="col-md-3">
                 Order Number <input  class="input-d" name="order_number" type="text" value="<?php echo $this->input->post('order_number'); ?>">
				</div>
				<div class="col-md-3">
                 Contact Number <input  class="input-d" name="contact_number" type="text" value="<?php echo $this->input->post('contact_number'); ?>">
				</div>
			  </div>
	    </div>
	<div  class="float_left padding_10">
	<button type="submit" class="mr-0 btn btn-sm btn-success float_left mt-2" id="orderSearchForm">
					Search
				</button>
</div>
 <?php echo form_close(); ?>
</div>
</div> */ ?>
<div style="clear:both;"></div>
<!--Data display of doctor-->
<input type="hidden" name="branch_id" id="branch_id" value="<?php echo $branchId; ?>" />
<table id="all-order-datatable" class="table activate-select dt-responsive nowrap">
	<thead>
		<tr>
			<th>#</th>
			<?php if ($branchId == 0) { ?>
				<th>Branch</th>
			<?php } ?>
			<th>Order No</th>
			<th>Patient UHID</th>
			<th>Customer Name</th>
			<th>Type</th>
			<th>Sell Type</th>
			<th>Payment Mode</th>
			<th>Order Price</th>
			<th>Discount</th>
			<th>JS Points</th>
			<th>KS Order ID</th>
			<th>Status</th>
			<th>Delivery Status</th>
			<th>Created At</th>
			<th>Actions</th>
		</tr>
	</thead>
	<?php /*
<tbody>
	<?php $sr= 1;
	  foreach($order as $c){
			$getBranchID = $c['branch_id'];
		 	$getBranchName = $this->Branch_model->get_branch($getBranchID);
			 ?>
    <tr>
    <td><?php echo $sr; ?>
	<?php  if($branchId==0){ ?>
	<td><?php echo $getBranchName['name']; ?></td>
	<?php } ?>
    <td><?php echo $c['id']; ?></td>
	<td><?php echo $c['patient_uhid']; ?></td>
	<td><?php echo $c['customer_name']; ?></td>
	<td><?php echo ucfirst($c['order_type']); ?></td>
	<td><?php echo ucfirst($c['sell_type']); ?></td>
	<td><?php echo ucfirst($c['payment_mode']); ?></td>
	<td><?php echo ucfirst($c['order_price']); ?></td>
	<td><?php echo ucfirst($c['discount']); ?></td>
	<td><?php echo $c['response_id']; ?></td>
    <td><span class="btn 'btn-success'>">Success</span> 
    <!--span class="btn <!--?php if($c['status']=='1') echo 'btn-success'; else echo 'btn-warning'; ?>"><!--?php echo $c['status']==1 ? 'Success' : 'Pending'; ?></span-->
	<?php 
	$orderDate=date('Y-m-d', strtotime($c['created_at']));
	if($c['delivery_status']!='RTO' && $orderDate!=date('Y-m-d')){
		   if($c['delivery_status']!='cancelled'){
	         if($c['status']!='1') { echo '<br><a href="'.site_url('admin/orders/push_order/'.$c['id']).'">Push Again</a>'; }
		    }
	      }
		  ?>
	</td>
	<td> <span class="<?php if($c['delivery_status']=='RTO' || $c['delivery_status']=='cancelled') echo 'text-danger'; ?>"><?php echo ucwords($c['delivery_status']); ?></span>  </td>
	<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at'])); ?></td>
		<td>
         	<a href="<?php echo site_url('admin/orders/details/'.$c['id']); ?>"  class="action-icon" title="View"> <i class="zmdi zmdi-eye"></i></a>
			<?php  if($c['delivery_status']!='cancelled'){  ?>
			<a href="<?php echo site_url('admin/orders/invoice/'.$c['id']); ?>" target="blank" class="action-icon" title="Print Invoice"> <i class="zmdi zmdi-print"></i></a>
			<?php } ?>
			 <?php
			 if($c['sell_type']=='product'){
			 $invoiceDate=date('Y-m-d', strtotime($c['created_at'].' + '.$configArr['invoice_locked_days'].' days'));
		     if($c['order_type']=='retail' && $invoiceDate>=date('Y-m-d')){
			  if($c['status']==1){
			   if($c['delivery_status']=='delivered'){
			    if($c['open']=='no'){
			   ?>
			   <!--a href="<?php echo site_url('admin/orders/edit_order/'.$c['id']); ?>" target="blank" class="action-icon" title="Edit"> <i class="zmdi zmdi-edit"></i></a-->
			 <?php } } }
			 }else{ echo " Edit Locked"; } ?>
			 <?php
			    if($c['status']==1){
				 if($c['delivery_status']!='RTO'){
				 if($c['delivery_status']!='cancelled'){ ?>
			 <a href="<?php echo site_url('admin/orders/refund_order/'.$c['id']); ?>" target="blank" class="action-icon" title="Refund Product"> <i class="zmdi zmdi-long-arrow-up"></i></a>
			 <?php } } }
			 }
			 ?>
	   </td>
    </tr>
	<?php $sr++; } ?>
	</tbody> */ ?>
</table>
<!--End of Data display of order//-->
<!--JQuery-->

<div class="modal fade bs-example-modal-sm" tabindex="-1" role="dialog" id="bootstrapPopup_detailed" aria-hidden="true" data-backdrop="static" data-keyboard="false">
	<div class="modal-dialog modal-dialog-centered">
		<div class="modal-content">
			<form action="<?= base_url('admin/orders/get_detailed_bill') ?>" method="POST" target="_blank" onsubmit="return closeModal_detailed(this);">
				<?= crsfToken(); ?>
				<div class="modal-body">
					<input type="hidden" name="id" id="bootstrapPopup_detailed_id" required>
					<h6>Enter Remarks</h6>
					<div class="alert alert-warning mb-1 py-1">Enter why you need detaild invoice.</div>
					<div class="form-group">
						<textarea name="remarks" class="form-control" id="bootstrapPopup_detailed_text" rows="5" minlength="10" maxlength="255" required></textarea>
					</div>
					<div class="text-right">
						<button type="button" class="btn btn-secondary text-light" data-dismiss="modal">Close</button>
						<button type="submit" class="btn btn-info text-light">Submit</button>
					</div>
				</div>
			</form>
		</div>
	</div>
</div>

<script>
	$('#orderSearchForm').click(function() {
		var els = $('#orderSearch :input').filter(function() {
			return this.value !== "" && this.value !== "0";
		});
		if (els.length <= 0) {
			// alert("please select one");
			$('#searchError').show();
			return false;
		} else {
			$('#searchError').hide('');
			return true;
		}
	});

	$(".datepicker").datepicker({
		dateFormat: "yy-mm-dd",
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
		onSelect: function(startDate, inst) {
			$(".to_datepicker").prop("required", true);
			var endDate = $(".to_datepicker").val();
			if (new Date(startDate) > new Date(endDate)) {
				alert("Start Date must be less then end date");
				$(".datepicker").val('');
			}
		}
	});

	$(".to_datepicker").datepicker({
		dateFormat: "yy-mm-dd",
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
		onSelect: function(endDate, inst) {
			var startDate = $(".datepicker").val();
			if (new Date(endDate) < new Date(startDate)) {
				alert("End Date must be greater then start date");
				$(".to_datepicker").val('');
			}
			var dtrange = new Date(startDate);
			dtrange.setMonth(dtrange.getMonth() + 1);
			if (new Date(dtrange) < new Date(endDate)) {
				alert("You can select maximun 1 month date range");
				$('.to_datepicker').val('');
			}
		}
	});

	$('.datepicker').change(function() {
		var startDate = $('.datepicker').val();
		if (startDate.length == 0) {
			$(".to_datepicker").prop("required", false);
		}
	});

	$('.select_search').select2();
	$("#all-order-toggle-form").click(function() {
		$("#form-container").toggleClass("form-visible");
	});

	function detailed_popup(id = 0) {
		if(id <= 0) {
			alert('Bill not found');
			return;
		}

		$('#bootstrapPopup_detailed_id').val(id);
		$('#bootstrapPopup_detailed_text').val("");
		$('#bootstrapPopup_detailed').modal('show');
	}

	function closeModal_detailed(form) {

		const remarks = form.querySelector('#bootstrapPopup_detailed_text');

		remarks.value = remarks.value.trim().replace(/\s+/g, ' ');

		if (remarks.value.length < 10) {
			alert('Remarks must be at least 10 characters.');
			remarks.focus();
			return false;
		}

		if (remarks.value.length > 255) {
			alert('Remarks cannot exceed 255 characters.');
			remarks.focus();
			return false;
		}

		$('#bootstrapPopup_detailed').modal('hide');

		return true;
	}
</script>