<?php
$branchId=$this->session->userdata('login_branch');

$this->CI->load->model('Configuration_model');
$configArr = $this->CI->Configuration_model->get_configuration();
?>
<div class="padding_10">
		   <a href="<?php echo site_url('clinic/orders/index'); ?>" class="btn btn-success float_right ml-5">Refresh</a>
		   <a href="<?php echo site_url('clinic/orders/create_order'); ?>" class="btn btn-success float_right">Create New Order</a>
	</div>
<div class="row">
	<div class="col-md-2">
	<h5 class="font-20 mb-1"><?php echo str_replace('_',' ','All Orders'); ?></h5>
    </div>
	<div class="col-md-10">
	<?php echo form_open_multipart('clinic/orders/search/',array("class"=>"form-horizontal","id"=>"orderSearch")); ?>
	<div class="float_left">
		<p class="search-error" id="searchError" style="margin:0px;">Please Select at least one input field.</p>
			<div class="row">
	         <div class="col-md-6">
				   Date From<br> <input name="from_date" type="text" value="<?php echo $this->input->post('from_date'); ?>" autocomplete="off" class="form-control-static datepicker">
				   <?php if($this->input->post('from_date')){
					    $from_date=$this->input->post('from_date');
					    $listLimit=date('Y-m-d', strtotime($from_date." -1 month"));
						echo '<div id="toDateMain1">to '.$listLimit.'</div>';
				        } ?>
				      <div id="toDateMain" style="display:none;">to <span id="to_date"></span></div>
				   </div>
				<div class="col-md-6">
                 Order Number <input name="order_number" type="text" value="<?php echo $this->input->post('order_number'); ?>">
				</div>
			  </div>
	    </div>
	<div  class="float_left padding_10">
	<button type="submit" class="mr-0 btn btn-sm btn-success float_left" id="orderSearchForm">
					Search
				</button>
</div>
 <?php echo form_close(); ?>
</div>
</div>
    <div style="clear:both;"></div>
<!--Data display of doctor-->
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
	<th>#</th>
    <?php  if($branchId==0){ ?>
	<th>Branch</th>
	<?php } ?>
	<th>Order No</th>
	<th>Patient UHID</th>
	<th>Customer Name</th>
	<th>Gender</th>
	<th>Type</th>
	<th>Sell Type</th>
	<th>Payment Mode</th>
	<th>Order Price</th>
	<th>Discount</th>
	<th>KS Order ID</th>
	<th>Status</th>
	<th>Delivery Status</th>
	<th>Created At</th>
	<th>Actions</th>
    </tr>
</thead>
<tbody>
	<?php $sr= 1;
	  foreach($order as $c){ ?>
    <tr>
    <td><?php echo $sr; ?>
	<?php  if($branchId==0){ ?>
	<td><?php echo $c['branch_name']; ?></td>
	<?php } ?>
    <td><?php echo $c['id']; ?></td>
	<td><?php echo $c['patient_uhid']; ?></td>
	<td><?php echo $c['customer_name']; ?></td>
	<td><?php if(!empty($c['gender'])){ if($c['gender']=='M' || $c['gender']=='Male') echo "Male"; else echo "Female"; }?></td>
	<td><?php echo ucfirst($c['order_type']); ?></td>
	<td><?php echo ucfirst($c['sell_type']); ?></td>
	<td><?php echo ucfirst($c['payment_mode']); ?></td>
	<td><?php echo ucfirst($c['order_price']); ?></td>
	<td><?php echo ucfirst($c['discount']); ?></td>
	<td><?php echo $c['response_id']; ?></td>
    <td><span class="btn <?php if($c['status']=='1') echo 'btn-success'; else echo 'btn-warning'; ?>"><?php echo $c['status']==1 ? 'Success' : 'Pending'; ?></span>
	 <?php if($c['status']!='1') echo '<br><a href="'.site_url('clinic/orders/push_order/'.$c['id']).'">Push Again</a>'; ?>
	</td>
	<td> <span class="<?php if($c['delivery_status']=='RTO' || $c['delivery_status']=='cancelled') echo 'text-danger'; ?>"><?php echo ucwords($c['delivery_status']); ?></span>  </td>
	<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at'])); ?></td>
		<td>
         	<a href="<?php echo site_url('clinic/orders/details/'.$c['id']); ?>"  class="action-icon" title="View"> <i class="zmdi zmdi-eye"></i></a>
			<?php  if($c['delivery_status']!='cancelled'){  ?>
			<a href="<?php echo site_url('clinic/orders/invoice/'.$c['id']); ?>" target="blank" class="action-icon" title="Print Invoice"> <i class="zmdi zmdi-print"></i></a>
			<?php } ?>
			 <?php
			  if($c['sell_type']=='product'){
			  $invoiceDate=date('Y-m-d', strtotime($c['created_at'].' + '.$configArr['invoice_locked_days'].' days'));
		     if($c['order_type']=='retail' && $invoiceDate>=date('Y-m-d')){
			  if($c['status']==1){
			  if($c['delivery_status']!='RTO'){
			   if($c['delivery_status']!='cancelled'){
			    if($c['open']=='no'){
			   ?>
			   <!--a href="<?php echo site_url('clinic/orders/edit_order/'.$c['id']); ?>" target="blank" class="action-icon" title="Edit"> <i class="zmdi zmdi-edit"></i></a-->
			 <?php } } } }
			 }else{ echo " Edit Locked"; } ?>
			 <?php
			    if($c['status']==1){
				 if($c['delivery_status']!='RTO'){
				 if($c['delivery_status']!='cancelled'){ ?>
			 <a href="<?php echo site_url('clinic/orders/refund_order/'.$c['id']); ?>" target="blank" class="action-icon" title="Refund Product"> <i class="zmdi zmdi-long-arrow-up"></i></a>
			 <?php } } } ?>
			 <?php } ?>
	   </td>
    </tr>
	<?php $sr++; } ?>
</table>
<!--End of Data display of order//-->
<!--JQuery-->
<script>
$('#orderSearchForm').click(function() {
	var els = $('#orderSearch :input').filter(function() {
	    return this.value !== "" && this.value !== "0";
	});
	if(els.length <= 0) {
		// alert("please select one");
		$('#searchError').show();
		return false;
	} else {
		$('#searchError').hide('');
		return true;
	}
});

	$( ".datepicker" ).datepicker({
		dateFormat: "yy-mm-dd",
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
		onSelect: function(startDate, inst)
		 {
		 $("#toDateMain").show();
		 $('#toDateMain1').hide();
		 var newDate = new Date(startDate);
		 //newDate.setMonth(newDate.getMonth() - 1);
		 var formattedDate =  newDate.getFullYear()+ "-" + newDate.getMonth() + "-" + newDate.getDate();
		 $("#to_date").html(formattedDate);
	    }
	});
</script>
