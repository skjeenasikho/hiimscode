<div class="padding_10">
<a href="<?php echo site_url('doctor/orders/discount'); ?>" class="btn btn-success float_right">Refresh</a>
</div>
<div class="row">
	<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Discount List'); ?></h5>
	<p class="search-error" id="searchError">Please Select Start date and End date.</p>
</div>
<!--Data display of company-->
<!--Action-->
<div>
	<?php echo form_open_multipart('doctor/orders/discount/',array("class"=>"form-horizontal","id"=>"discountForm")); ?>
		 <div  class="float_left padding_10">
		  <ul class="left-side-navbar d-flex align-items-center">
			<li class="mr-15">
			   Date From <input name="from_date" type="text" value="<?php echo $this->input->post('from_date');?>" class="form-control-static datepicker">
			</li>
			<li class="mr-15">
			   to <input name="to_date" type="text" value="<?php echo $this->input->post('to_date');?>" class="form-control-static to_datepicker">
			</li>
			</ul>
	    </div>
	  <div  class="float_left padding_10">
	    <button type="submit" class="mr-0 btn btn-success float_left">Search</button>
       </div>
	 <?php echo form_close(); ?>
</div>
<!--End of Action//-->
   <div style="clear:both;"></div>
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
		<th>#</th>
		<th>UHID</th>
		<th>Name</th>
		<th>Branch</th>
		<th>Order Type</th>
		<th>Amount</th>
		<th>Discount</th>
		<th>Added By</th>
		<th>Approved By</th>
		<th>Doctor</th>
		<th>Discount Remark</th>
		<th>Order Status</th>
        <th>Date</th>
    </tr>
</thead>
<tbody>
	<?php $sr=1;
	 foreach($discount as $c){	 ?>
    <tr>
	    <td><?php echo $sr; ?></td>
		<td><?php echo $c['uhid']; ?></td>
	    <td><?php echo $c['patient_name'];?> </td>
		<td><?php echo $c['branch_name']; ?></td>
		<td><?php echo $c['discount_type']; ?></td>
	    <td><?php echo $c['total_amount'];?> </td>
		<td><?php if(!empty($c['discount_percentage'])){ echo $c['discount_percentage']."%"; }else{ echo $c['discount_fixed']; } ?></td>
		<td><?php echo ucfirst($c['added_users']); ?></td>
		<td><?php echo ucfirst($c['aprov_user']); ?></td>
		<td><?php echo $c['doctor_name'] ? ucfirst($c['doctor_name']) : ucfirst($c['order_doctor_name']); ?></td>
		<td><?= $c['discount_remark']??'N/A'; ?></td>
		<td><?php echo $c['order_status']=='cancelled' ? 'Cancelled' : 'Success'; ?></td>
		<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at'])); ?>
     </tr>
	<?php $sr++; } ?>
</tbody>
</table>
<!--End of Data display of discount_data//-->

<?php include('confirm_discount_modal.php'); ?>
<!--JQuery-->
<script>
$('#discountForm').click(function() {
	// $this = $(this);
	var els = $('input[type=text]').filter(function() {
			// alert("fffff");
	    return this.value !== "" && this.value !== "0";
			// return false;
	});
	// alert(els.length);
	if(els.length <= 0) {
		// alert("please select one");
		$('#searchError').show();
		return false;
	} else {
		$('#searchError').hide();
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
	});

	$( ".to_datepicker" ).datepicker({
	dateFormat: "yy-mm-dd",
	changeYear: true,
	changeMonth: true,
	showOn: 'button',
	buttonText: 'Show Date',
	buttonImageOnly: true,
	buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
    onSelect: function(endDate, inst)
	 {
	 var startDate=$(".datepicker").val();
	  if(new Date(endDate) <= new Date(startDate))
		{
	     alert("End Date must be greater then start date");
		 $(".to_datepicker").val('');
		}
		var dtrange=new Date(startDate);
         dtrange.setMonth(dtrange.getMonth() + 1);
        //dtrange.setDate(dtrange.getDate() + 9);
        if(new Date(dtrange) < new Date(endDate))
        {
          alert("You can select maximum 1 month date range");
          $('.to_datepicker').val('');
        }
	 } 
});
</script>
