 <style>
     .dataTables_filter {
    display: none;
}
#filter-outer {
  float: right;
  margin-bottom:-20px;
}
 </style>
 <!--- Filter---->
<div id="filter-outer">
    <?php echo form_open_multipart('clinic/orders/otherBranchRefundOrder/',array("class"=>"form-horizontal","id"=>"orderSearch")); ?>
	  <div class="row">
	       <div class="col-md-3">
            <div class="form-group">
                <input name="order_id" id ="filter_order_id" type="text" value="<?php echo ($this->input->post('order_id') ? $this->input->post('order_id') : ''); ?>" autocomplete="off" class="form-control" placeholder="Order No." onkeypress="return event.charCode >= 8 && event.charCode <= 57" />
             </div>
         </div>
         <div class="col-md-3">
            <div class="form-group">
               <input name="uhid" id="filter_uhid"  type="text" value="<?php echo ($this->input->post('uhid') ? $this->input->post('uhid') : ''); ?>" autocomplete="off" class="form-control" placeholder="Patient Uhid" />
            </div>
         </div>
         <div class="col-md-3">
            <div class="form-group">
			<input name="contact_no" id ="filter_contact_no" type="text" value="<?php echo ($this->input->post('contact_no') ? $this->input->post('contact_no') : ''); ?>" autocomplete="off" class="form-control" placeholder="Contact No." maxlength="10" onkeypress="return event.charCode >= 8 && event.charCode <= 57" />
            </div>
         </div>
         <div class="col-md-2">
            <div class="form-group">
			<input name="orderSearch" id ="filter_contact_no" type="submit" value="Search" autocomplete="off" class="form-control btn btn-success" />
            </div>
         </div>
      </div>
       <?php echo form_close(); ?>
</div>

<!--- Filter---->
<div style="clear:both;"></div>
<!--Data display of doctor-->       
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
    <thead>
        <tr>
        <th>#</th>
        <th>Order No</th>
        <th>Branch</th>
        <th>Customer Name</th>	
        <th>Gender</th>
        <th>Order Price</th>
        <th>Qty</th>
        <th>Address</th>
        <th>Status</th>
        <th>Date</th>
        <th>Action</th>
        
        </tr>
    </thead>
<tbody>		
	<?php $sr= 1;
	  foreach($order as $c){  	 
	?>
        <tr>
            <td><?php echo $sr; ?>
            <td><?php echo $c['id']; ?></td>
            <td><?php echo $c['branch_name']; ?></td>
            <td><?php echo $c['customer_name']; ?></td>
            <td><?php echo $c['gender'] ?></td>
            <td><?php echo $c['order_price']; ?></td>
            <td><?php echo $c['quantity']; ?></td>
            <td><?php echo $c['address']; ?></td>
            <td><?php echo $c['delivery_status']; ?></td>
            <td><?php echo date("d-m-Y", strtotime($c['created_at']));  ?></td>
            <td>
              <a href="<?php echo site_url('clinic/orders/refund_order/'.$c['id']); ?>"  class="action-icon"> <i class="zmdi zmdi-long-arrow-up"></i></a>
            </td>
        </tr>
    
	<?php $sr++; } ?>
</thead>	
</table>
<!--End of Data display of order//--> 
<script>
    $('.dataTables_filter').hide();
</script>
