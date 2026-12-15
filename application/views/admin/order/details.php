<a  href="<?php echo site_url('admin/orders/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<!--Data display of Order Details-->
<?php

$c = $order;
$array = [];
if($payment = json_decode($c['payment']) ){	
	foreach($payment as $key => $value){
		foreach($value as $childKey => $childValue){
			$array[$childKey][$key] = 	$childValue;
		}
	}
}

$groupId=$this->session->userdata('group_id');
$UserId=$this->session->userdata('id');



if( $c['order_type'] == 'prepaid' && $c['response_id'] > 0 && ($c['delivery_status'] !== 'cancelled' && $c['delivery_status'] !== 'pending' )  ){ ?>
	<a href="javascript:;" orderid="<?= $c['response_id'] ?>" 
   class="btn btn-info float-right ml-2 rtoOrder"><i class="arrow_up"></i> RTO </a>
<?php }

if($c['sell_type']=='service' && $groupId==17 && $c['delivery_status']!='cancelled' && $UserId != 1093){
?><a  href="<?php echo site_url('admin/orders/cancel/'.$c['id']); ?>" class="btn btn-info float-right" data-toggle="modal" data-target="#dataCancelConfirmModal"><i class="arrow_up"></i> Order Cancel</a>
<?php }
if($c['sell_type']=='service' && $groupId==1 && $c['delivery_status']!='cancelled'){
?><a  href="<?php echo site_url('admin/orders/cancel/'.$c['id']); ?>" class="btn btn-info float-right" data-toggle="modal" data-target="#dataCancelConfirmModal"><i class="arrow_up"></i> Order Cancel</a>
<?php if($UserId==509 || $UserId==111){ ?>
<!--a href="<?php //echo site_url('admin/orders/sale_repunch/'.$c['id']); ?>" class="btn btn-info float-right mr-2"><i class="arrow_up"></i> Sales Re-Punch</a-->
<?php } }
$orderDate = date("Y-m-d", strtotime($c['created_at']));
if($c['status'] == 1) {
	if($c['delivery_status'] != 'cancelled') {
		if($c['sell_type'] == 'product') {
      		$expireDate = date('Y-m-d H:m:s', strtotime('+24 hours', strtotime($c['created_at'])));
    		$dateNow = strtotime(date('Y-m-d H:m:s')); //current timestamp
    		$dateExpire = strtotime($expireDate);
    		
			if (($dateNow < $dateExpire || in_array($groupId, [1, 17]))) { ?>
		        <a href="<?php echo site_url('admin/orders/cancel/'.$c['id']); ?>" class="btn btn-info float-right" data-toggle="modal" data-target="#dataCancelConfirmModal"><i class="arrow_up"></i> Order Cancel</a>
      		<?php } else {
        		echo '<p class="text-danger float-right">Order Cancellation Limit: 24 hours</p>';
      		}
		}
	} if($c['sell_type'] == 'product') {
		if(!empty($order['response_id']) && ($order['response_id'] > 80000000)) { ?>
			<a href="javascript:;" data-url="admin/Orders/stockDetails" data-id="<?= $order['response_id'] ?>" class="btn btn-info customPopup float-right mx-1">Inventory Logs</a>
		<?php }
	}
} elseif ($c['status'] == 0 && $c['delivery_status'] == 'pending' && $orderDate != date('Y-m-d') || $groupId == 1) {
	if( !in_array($userGroup, [VIEWGROUP])) {
	?>
	<a  href="<?php echo site_url('admin/orders/push_order/'.$c['id']); ?>" class="btn btn-info float-right"><i class="arrow_up"></i> Try Push Order</a>
<?php }
} ?>
  <div class="row mt-15 mb-1">
    <div class="col-md-6">
	<h5>Customer Details</h5>
	<table class="table table-striped table-bordered">
			<tr><td>Order ID</td><td><?php echo $c['id']; ?> &nbsp; &nbsp;<?php if($c['resale_id']){ echo "Re-Sale ID: ".$c['resale_id']; }?></td></tr>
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
			<tr><td>Contact No</td><td><?php echo  "XXXXX".substr($regData['contact_number'], 5, 12); ?></td></tr>
			<tr><td>Address</td><td><?php echo $regData['address']; ?></td></tr>
			<?php }else{ ?>
			<tr><td>Email</td><td><?php echo $c['email_address']; ?></td></tr>
			<tr><td>Contact No</td><td><?php echo  "XXXXX".substr($c['contact_number'], 5, 12); ?></td></tr>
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
		<tr><td>Order Price</td><td><?php echo number_format($c['order_price'],2,'.',''); ?></td></tr>
		<tr>
			<td>Discount</td>
			<td><?php echo ($c['arogya_points'] > 0)? 0 : number_format($c['discount'],2,'.',''); ?> <?php if($c['discount']>0 && $c['discount_approved_by']=='' && $c['order_type']!='retail') echo "<span class='text-danger text-center'>Pending</span>"; ?></td>
		</tr>
		<tr>
			<td>JS Points</td>
			<td><?php echo ($c['arogya_points'] > 0)? $c['arogya_points'] : 0; ?></td>
		</tr>
		<tr><td>Advance Amount</td><td><?php echo $c['advance_amount']; ?></td></tr>
		<tr><td>Recieved Amount</td><td><?php echo number_format($c['recieved_amount'],2,'.',''); ?></td></tr>
		<tr><td>Due Amount</td><td><?php echo $c['due_amount']; ?></td></tr>
		<tr><td>Delivery Charges</td><td><?php echo $c['delivery_charges']; ?></td></tr>
		<?php /* <tr><td>Transaction ID</td><td><?php echo $c['transactionid']; ?></td></tr>
		<tr><td>Payment Mode</td><td><?php $paymentMode = json_decode($c['payment'], true); echo (empty($c['payment_mode']) && $paymentMode && isset($paymentMode['payment_mode'][0])) ? $paymentMode['payment_mode'][0] : $c['payment_mode']; ?></td></tr>
		<tr><td>Payment Method</td><td><?php echo $c['payment_method']; ?></td></tr> */ ?>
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
<?php }
		
	$array = [];
	if (!empty($c['payment'])) {

		$payment = is_array($c['payment']) ? $c['payment'] : json_decode($c['payment'], true);

		if (!empty($payment)) {

			$methods      = $payment['payment_method'] ?? [];
			$transactions = $payment['transaction_id'] ?? [];
			$rrNumbers    = $payment['rrNumber'] ?? [];
			$otherMethods = $payment['other_method'] ?? [];
			$amounts      = $payment['amount'] ?? [];

			$cashTotal = 0;
			$cashDate  = '';

			foreach ($methods as $i => $m) {

				$m = trim($m);

				if ($m == '') {
					continue;
				}

				$txn        = trim($transactions[$i] ?? '');
				$rrn        = trim($rrNumbers[$i] ?? '');
				$other      = trim($otherMethods[$i] ?? '');
				$lineAmount = (float)($amounts[$i] ?? 0);

				$transactionDate = $payment['transaction_date'][$i] ?? '';

				/*
				* Merge Cash / Offline payments
				*/
				if (strtolower($m) == 'cash' || strtolower($m) == 'offline') {

					$cashTotal += $lineAmount;
					if (empty($cashDate)) {
						$cashDate = $transactionDate;
					}
					continue;
				}

				$paymentMode = 'online';

				/*
				* Payment display name
				*/
				$displayMethod = $m;

				if ($m == 'razarpay_pos_mancine') {
					$displayMethod = 'Razorpay POS';
				}
				elseif ($m == 'icici_pos_machine') {
					$displayMethod = 'ICICI POS';
				}

				/*
				* Other payment method
				*/
				if ($m == 'Other' && !empty($other)) {
					$displayMethod = 'Other - ' . $other;
				}

				$array[] = [
					'payment_mode'     => $paymentMode,
					'payment_method'   => $displayMethod,
					'transaction_id'   => $txn,
					'rrNumber'         => $rrn,
					'amount'           => $lineAmount,
					'transaction_date' => $transactionDate
				];
			}

			/*
			* Add merged Cash row once
			*/
			if ($cashTotal > 0) {

				$array[] = [
					'payment_mode'     => 'offline',
					'payment_method'   => 'Cash',
					'transaction_id'   => '',
					'rrNumber'         => '',
					'amount'           => $cashTotal,
					'transaction_date' => $cashDate
				];
			}
		}
	}

	/*
	* Wallet payment
	*/
	if (isset($c['after_discount_amount']) && !empty($c['after_discount_amount'])) {

		$array[] = [
			'payment_mode'     => 'Wallet',
			'payment_method'   => 'Wallet',
			'transaction_id'   => 'wallet_' . strtotime($c['created_at']),
			'rrNumber'         => '',
			'amount'           => $c['after_discount_amount'],
			'transaction_date' => date(
				'd-m-Y',
				strtotime($c['created_at'])
			)
		];
	}

	if (!empty($array)) { ?>
		<div class="cardBody">
			<h5>Payment Method</h5>
			<table class="table table-striped table-bordered">
				<thead>
					<tr>
						<th>Payment Mode</th>
						<th>Payment Method</th>
						<th>Transaction ID</th>
						<th>Amount</th>
						<th>Transaction Date</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ($array as $value) { ?>
						<tr>
							<td><?= htmlspecialchars($value['payment_mode'] ?? '') ?></td>
							<td><?= $value['payment_method'] ?? '' ?></td>
							<td>
								<?php
									$transaction = $value['transaction_id'] ?? '';
									$rrn = $value['rrNumber'] ?? '';

									if ($transaction) {
										echo htmlspecialchars($transaction);
									}

									if ($rrn) {
										echo ($transaction ? ' - ' : '');
										echo '<strong>RRN:</strong> ' . htmlspecialchars($rrn);
									}

									if (!$transaction && !$rrn) {
										echo '-';
									}
								?>
							</td>
							<td>₹<?= number_format((float)($value['amount'] ?? 0), 2) ?></td>
							<td><?= htmlspecialchars($array[0]['transaction_date'] ?? '') ?></td>
						</tr>
					<?php } ?>
				</tbody>
			</table>
		</div>
	<?php } ?>

	<div class="row mb-10">
	<div class="col-md-12">
	<h5>Order Product Detail</h5>
	<?php
	$patientTPA = false;
	 $this->CI->load->model('Order_model'); 
	 $productArr = $this->CI->Order_model->get_order_product_detail($c['id']);
	foreach($productArr as $product){
		if (!empty($product['expiry_date']) || !empty($product['batch_no'])) {
							$patientTPA = true; // Set if any medicine has both values
						}
	}		
	?>
	<table class="table table-striped table-bordered">
	  <tr><th>Order ID</th><th>Name</th><?php if($patientTPA){ ?>
                        <th>Expiry Date</th>
                        <th>Batch No.</th>
                    <?php  } ?><th>Product ID</th><th>Price</th><th>Quantity</th><th>Discount</th><th>Final Price</th><th>Barcode</th></tr>
	  <?php
	    //$this->CI->load->model('Order_model');
        //$productArr = $this->CI->Order_model->get_order_product_detail($c['id']);
		$qty = $finalAmount = $totalDiscount = $totalPrice = 0;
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
	    <?php if($patientTPA){ ?>
			<td><?php if(!empty($product['expiry_date'])){ echo date('d-m-Y', strtotime($product['expiry_date']));}  ?></td>
			<td><?php echo $product['batch_no']; ?></td>
       <?php  } ?>
	   <td><?php echo $product['product_id']; ?></td>
	   <td><?php $totalPrice += number_format($product['price'],2,'.',''); echo number_format($product['price'],2,'.',''); ?></td>
	   <td><?php $qty += $product['quantity']; echo  $product['quantity']; ?></td>
	   <td><?php $totalDiscount += number_format($product['discount'],2,'.',''); echo number_format($product['discount'],2,'.',''); ?></td>
	   <td><?php $finalAmount += number_format($product['final_price'],2,'.','');  echo number_format($product['final_price'],2,'.',''); ?></td>
	   <td><?php echo $product['barcode']; ?></td>
	   <td>
	    <?php if($product['status']=='returned' || $product['status']=='refunded'){
		     echo "<span class='text-danger'>".ucfirst($product['status'])."</span>";
		    } ?>
		   </td>
	   </tr>
	   <?php } 
			if( $finalAmount > 0  && $totalPrice > 0 ){
				echo "<tr>
						<td></td>
						<td></td>
						<td></td>
						<td><b>{$totalPrice}</b></td>
						<td><b>{$qty}</b></td>
						<td><b>{$totalDiscount}</b></td>
						<td><b>{$finalAmount}</b></td>
					</tr>";

			}
		?>
	   
	</table>
	</div>
	</div>
<!--End of Data display of Order edtails//-->
<?php include('confirm_cancel_modal.php'); ?>
