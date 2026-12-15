<!-- <a  href="<?php //echo site_url('admin/orders/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a> -->
<!--Data display of Order Details-->
<?php
$c = $order;
// print('<pre>');
// print_r($c);
// print('</pre>');
$groupId=$this->session->userdata('group_id');
//if($c['sell_type']=='service' && $groupId==1 && $c['delivery_status']!='cancelled'){
?>
<!-- <a  href="<?php //echo site_url('admin/orders/cancel/'.$c['id']); ?>" class="btn btn-info float-right" data-toggle="modal" data-target="#dataCancelConfirmModal"><i class="arrow_up"></i> Order Cancel</a> -->
<?php //}
// if($c['status']==1){
// if($c['delivery_status']!='cancelled'){
// if($c['sell_type']=='product'){
?>
<!-- <a  href="<?php //echo site_url('admin/orders/cancel/'.$c['id']); ?>" class="btn btn-info float-right" data-toggle="modal" data-target="#dataCancelConfirmModal"><i class="arrow_up"></i> Order Cancel</a> -->
<?php //} } }elseif($c['status']==0 && $c['delivery_status']=='pending'){ ?>
<!-- <a  href="<?php //echo site_url('admin/orders/push_order/'.$c['id']); ?>" class="btn btn-info float-right"><i class="arrow_up"></i> Try Push Order</a> -->
<?php //} ?>
  <div class="row mt-15 mb-1">
    <div class="col-md-6">
	<h5>Customer Details</h5>
	<table class="table table-striped table-bordered">
			<tr><td>Order ID</td><td><?php echo $c['id']; ?></td></tr>
			<tr><td>Branch</td><td><?php
			   $this->CI->load->model('Branch_model');
			   $dataArr = $this->CI->Branch_model->get_branch($c['branch_id']);
			   echo $dataArr['name'];?>
			</td></tr>
			<?php if($c['franchise_id']>0){ ?>
			 <tr><td>Franchise Branch</td><td><?php 
			   $dataArr = $this->CI->Branch_model->get_branch($c['franchise_id']);
			   echo $dataArr['name'];?>
			</td></tr>
			<?php } ?>
			<tr><td>Customer Name</td><td><?php echo $c['customer_name']; ?></td></tr>
			<tr><td>UHID</td><td><?php echo $c['patient_uhid']; ?></td></tr>
			<?php
			if($c['patient_uhid']){
			$this->CI->load->model('Registration_model');
			$regData=$this->CI->Registration_model->get_patient_registration_by_uhid($c['patient_uhid']);
			?>
			<tr><td>Email</td><td><?php echo $regData['email_address']; ?></td></tr>
			<tr><td>Contact No</td><td><?php echo $regData['contact_number']; ?></td></tr>
			<tr><td>Address</td><td><?php echo $regData['address']; ?></td></tr>
			<?php }else{ ?>
			<tr><td>Email</td><td><?php echo $c['email_address']; ?></td></tr>
			<tr><td>Contact No</td><td><?php echo $c['contact_no']; ?></td></tr>
			<tr><td>Address</td><td><?php echo $c['address']; ?></td></tr>
			<?php } ?>
			<tr><td>Gender</td><td><?php echo $c['gender']; ?></td></tr>
			<tr><td>Age</td><td><?php echo $c['age']; ?></td></tr>
			<tr><td>DOB</td><td><?php echo $c['dob']; ?></td></tr>
		    <tr><td>Problem</td><td><?php echo $c['problem']; ?></td></tr>
            <tr><td>Symptoms</td><td><?php echo $c['symptoms']; ?></td></tr>
            <tr><td>Remark</td><td><?php echo $c['remark']; ?></td></tr>
		<?php  $this->CI->load->model('Order_model');
		       $addressDetail=$this->CI->Order_model->get_address_detail_by_areaid($c['area_id']);
		       if($addressDetail){
				echo '<tr><td>Area</td><td>'.$addressDetail["name"].'</td></tr>';
				echo '<tr><td>Tehsil</td><td>'.$addressDetail["tehsil_name"].'</td></tr>';
				echo '<tr><td>District</td><td>'.$addressDetail["districts_name"].'</td></tr>';
				echo '<tr><td>State</td><td>'.$addressDetail["state_name"].'</td></tr>';
			   }
		?>
		    <tr><td>Created At</td><td><?php echo date("d-m-Y h:i A", strtotime($c['created_at'])); ?></td></tr>

	</table>
	</div>
    <div class="col-md-6">
	<h5>Order Details</h5>
	<table class="table table-striped table-bordered">
		<tr><td>Quantity</td><td><?php echo $c['quantity']; ?></td></tr>
		<tr><td>Order Price</td><td><?php echo $c['order_price']; ?></td></tr>
		<tr><td>Discount</td><td><?php echo $c['discount']; ?></td></tr>
		<tr><td>Advance Amount</td><td><?php echo $c['advance_amount']; ?></td></tr>
		<tr><td>Recieved Amount</td><td><?php echo $c['recieved_amount']; ?></td></tr>
		<tr><td>Due Amount</td><td><?php echo $c['due_amount']; ?></td></tr>
		<tr><td>Delivery Charges</td><td><?php echo $c['delivery_charges']; ?></td></tr>
		<tr><td>Transaction ID</td><td><?php echo $c['transactionid']; ?></td></tr>
		<tr><td>Payment Mode</td><td><?php echo $c['payment_mode']; ?></td></tr>
		<tr><td>Payment Method</td><td><?php echo $c['payment_method']; ?></td></tr>
		<tr><td>Payment Date</td><td><?php echo $c['payment_date']; ?></td></tr>
		<tr><td>Delivery Boy ID</td><td><?php echo $c['delivery_boy_id']; ?></td></tr>
		<tr><td>Disposition Remark</td><td><?php echo $c['disposition_remark']; ?></td></tr>
		<tr><td>Warehouse ID</td><td><?php echo $c['warehouse_id']; ?></td></tr>
		<tr>
      <td>Patient Type</td>
      <td>
        <?php
        if(empty($c['patient_type']) && !empty($c['order_type'])) {
          $patientType = str_replace('_', ' ', ucfirst($c['order_type']));
        } else {
          $patientType = $c['patient_type'];
        }
        echo $patientType;
        ?>
      </td>
    </tr>
		<tr><td>Response ID</td><td><?php echo $c['response_id']; ?></td></tr>
		<tr><td>Reponse Message</td><td><?php echo $c['reponse_message']; ?></td></tr>
		<tr><td>Status</td><td><?php echo $c['status']==1 ? 'Success' : 'Pending'; ?></td></tr>
		<tr><td>Delivery Status</td><td><?php echo $c['delivery_status']; ?></td></tr>
		<tr><td>Delivery Remark</td><td><?php echo $c['delivery_remark']; ?></td></tr>
	</table>
	</div>
	</div>
	<?php
	    $this->CI->load->model('Order_model');
        $productUpdateArr = $this->CI->Order_model->get_update_order_detail($c['id']);
		if(!empty($productUpdateArr)){
	   ?>
	<div class="row mb-10">
	<div class="col-md-12">
	<h5>Order Update Detail</h5>
	<table class="table table-striped table-bordered">
	  <tr style="font-size:10px !important;"><th>Order ID</th><th>Recieved Amount</th><th>Refunded Amount</th><th>discount</th><th>Recieved Quantity</th><th>Added Quantity</th><th>Transaction ID</th><th>Payment Mode</th><th>Payment Method</th><th>Payment Date</th><th>API Status</th><th>Created at</th></tr>
	   <?php foreach($productUpdateArr as $product){ ?>
	   <tr>
	   <td><?php echo $product['order_id']; ?></td>
	   <td><?php echo $product['recieved_amount']; ?></td>
	   <td><?php echo $product['refunded_amount']; ?></td>
	   <td><?php echo round($product['discount'],2); ?></td>
	   <td><?php echo $product['recieved_quantity']; ?></td>
	   <td><?php echo $product['new_quantity']; ?></td>
	   <td><?php echo $product['transactionid']; ?></td>
	   <td><?php echo $product['payment_mode']; ?></td>
	   <td><?php echo $product['payment_method']; ?></td>
	   <td><?php echo $product['payment_date']; ?></td>
	   <td><?php if($product['status']==1){ echo "Success"; }else{ echo 'Failed'; } ?></td>
	   <td><?php echo date("d-m-Y h:i A", strtotime($product['created_at'])); ?></td>
	   </tr>
	   <?php } ?>
	</table>
	</div>
	</div>
		<?php } ?>

	<div class="row mb-10">
	<div class="col-md-12">
	<h5>Order Product Detail</h5>
	<table class="table table-striped table-bordered">
	  <tr><th>Order ID</th><th>Name</th><th>Product ID</th><th>Price</th><th>Quantity</th><th>Discount</th><th>Final Price</th><th>Barcode</th></tr>
	  <?php
	    $this->CI->load->model('Order_model');
        $productArr = $this->CI->Order_model->get_order_product_detail($c['id']);
	    foreach($productArr as $product){
		 if($product['status']=='returned' || $product['status']=='refunded'){
		  $returnColor='color:#bbb';
		 }else{
		  $returnColor='';
		 }
	   ?>
	    <tr style="<?=$returnColor?>">
	   <td><?php echo $product['order_id']; ?></td>
	   <td><?php echo $product['medicine_name']; ?></td>
	   <td><?php echo $product['product_id']; ?></td>
	   <td><?php echo $product['price']; ?></td>
	   <td><?php echo $product['quantity']; ?></td>
	   <td><?php echo round($product['discount'],2); ?></td>
	   <td><?php echo round($product['final_price'],2); ?></td>
	   <td><?php echo $product['barcode']; ?></td>
	   <td>
	    <?php if($product['status']=='returned' || $product['status']=='refunded'){
		     echo "<span class='text-danger'>".ucfirst($product['status'])."</span>";
		    } ?>
		   </td>
	   </tr>
	   <?php } ?>
	</table>
	</div>
	</div>
<!--End of Data display of Order edtails//-->
<?php include('confirm_cancel_modal.php'); ?>
