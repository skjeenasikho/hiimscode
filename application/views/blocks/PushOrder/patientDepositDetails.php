<div class="col-md-12">
		<h5>Patient Deposit Details</h5>
		<table	table class="table table-striped table-bordered">
			<tr>
				<th>Payment Title</th>
				<th>Price</th>
				<th>Payment Details</th>
				<th>Transaction Date</th>
				<th>Remark</th>
				<th>Date</th>
				<th>Action</th>
			</tr>
			<?php
				$this->CI->load->model('Payment_model');
				$dataBill = $this->CI->Payment_model->get_opd_patient_payment($appointment['id']);
				$totalDepositPrice=0;
				if(!empty($dataBill)){
					//pre($dataBill);
					foreach($dataBill as $c){ 
						// payment json 
						$paymentHtml = '';
						$payment_json = json_decode($c['payment'], true);
						
						if(!empty($payment_json)){
							$methods        = $payment_json['payment_method'] ?? [];
							$transactions   = $payment_json['transaction_id'] ?? [];
							$rrNumbers      = $payment_json['rrNumber'] ?? [];
							$otherMethods   = $payment_json['other_method'] ?? [];

							$details = [];
						}
						?>
						<tr>
							<td><?php echo $c['title']; ?></td>
							<td><?php echo $depositTotal=$c['Price']; ?></td>
							<td>
								<?= payment_details_html(
									$c['payment'],
									$c['payment_method'],
									$c['transaction_id'],
									$c['Price']
								); ?>
							</td>
							<td><?php echo $c['transaction_date']!='0000-00-00' ? $c['transaction_date'] : "N\A"; ?></td>
							<td><?php echo $c['remark']; ?></td>
							<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?> </td>
							<td><?php if(!empty($depositTotal) && $c['delivery_status'] != 'cancelled' ){ ?>
									<a href="<?php echo site_url('admin/appointment/print_patient_payment/'.$c['id']); ?>" id="patient_payment_print_btn" target="_blank" class="btn btn-info"><i class="fa fa-print"></i> Print</a>
								<?php } ?>
							</td>
						</tr>
					<?php $totalDepositPrice = $totalDepositPrice + $depositTotal;
					} ?>
			<tr>
				<th class="text-right"> Total Amount (₹)</th>
				<td><?php echo $totalDepositPrice; ?> </td>
			</tr>
		<?php }else{ ?>
			<tr>
				<th colspan="9" class="text-center"> No Deposit</th>
			</tr>
		<?php } ?>
	</table>
</div>