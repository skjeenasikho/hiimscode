<table class="table table-striped table-bordered">
       <tr>
            <th>UHID</th>
            <th>Amount(₹)</th>
            <th>Discount(₹)</th>
            <th>Final Price(₹)</th>
            <th>GST Amount(₹)</th>
            <th>Order ID</th>
            <th>Invoice ID</th>
            <th>Payment Details</th>
            <th>Date</th>
            <th>Actions</th>
        </tr>
		<?php
            
		    foreach($serviceBill as $key=>$c){ 
                $invoiceUrl = !empty($c['order_id']) ? site_url('admin/orders/invoice/' . $c['order_id']) : site_url('clinic/invoice/service_export/' . $c['id']);
                ?>
		        <tr>
                    <td><?php echo $c['uhid']; ?></td>
                    <td><?php echo $c['amount_with_tax'] + $c['orderDiscount'] ; ?></td>
                    <td><?= _nf($c['orderDiscount']) ?></td>
                    <td><?= _nf($c['finalPrice']) ?></td>
                    <td><?php echo $c['gst_amount'] ? $c['gst_amount'] : 'N\A'; ?></td>
                    <td><?= $c['order_id'] ?></td>
                    <td><?php echo $c['company_initials']; ?>-<?php echo $c['year']; ?>-<?php echo $c['month']; ?>-<?php echo $c['serial_no']; ?></td>
                    <td>
                        <?= payment_details_html(
                            $c['payment'],
                            $c['payment_method'],
                            $c['transactionid'],
                            $c['amount_with_tax']
                        ); ?>
                    </td>
                    <td><?php echo date("d-m-Y h:i A", strtotime($c['created'])); ?></td>
                    <td>
                        <!--a href="<?= base_url("admin/invoice/view_detail/{$c['id']}") ?>" target="_blank" class="action-icon" title="Print"> <i class="zmdi zmdi-eye"></i></a-->
                        <?php if($c['order_status']=='cancelled'){ echo '<span class="text-danger">Cancelled</span>'; }else{ ?>
                        <a href="<?php echo $invoiceUrl; ?>" target="_blank" class="action-icon"> <i class="zmdi zmdi-print"></i></a>
                        <!-- <a href="<?php echo site_url('admin/orders/draftBill?order_id='.encrypt($c['order_id'])); ?>" target="_blank" class="action-icon" title='Draft Bill'> <i class="fa fa-file-text-o" aria-hidden="true"></i></a> -->
                        <?php } ?>
                    </td>
		        </tr>
		     <?php if($c['discount_amount']){  ?>
			        <tr><td colspan="5"><h5>Invoice Dicount Details</h5></tr>
                    <tr>
                        <th>Amount(₹)</th>
                        <th>approver_name</th>
                        <th>approver_mobile</th>
                        <th>approver_role</th>
                        <th colspan="2">Remark</th>
                    </tr>
                    <tr>
                        <td><?php echo $c['discount_amount']; ?></td>
                        <td><?php echo $c['approver_name']; ?></td>
                        <td><?php echo $c['approver_mobile']; ?></td>
                        <td><?php echo $c['approver_role']; ?></td>
                        <td colspan="2"><?php echo $c['remark']; ?></td>
                    </tr>
			 <?php } ?>
	  <?php } 
                  /* Draft Billing */
            if($draftBilling){
                echo "<tr><td colspan='9'><h6>Draft Billing Invoice</td></h6></tr>";
                foreach($draftBilling as $key => $value ){ 
                    $orderDetails = json_decode($value['order_details'], true);
                    $amount = array_sum(array_column($orderDetails, 'service_price')); 
                ?>
                <tr>
                    <td><?php echo $value['patient_uhid']; ?></td>
                    <td><?php echo $amount ?></td>
                    <td><?= _nf($value['discount']) ?></td>
                    <td><?= _nf($value['order_price']) ?></td>
                    <td><?= 'N/A' ?></td>
                    <td><?= 'N/A' ?></td>
                    <td><?php echo "JS" ?>-<?php echo date('Y', strtotime($value['created_at'])); ?>-<?php echo date('m', strtotime($value['created_at'])); ?>-<?php echo  str_pad($value['id'], 4, 0, STR_PAD_LEFT )  ; ?></td>
                    <td><?php echo date("d-m-Y h:i A", strtotime($value['created_at'])); ?></td>
                    <td>
                        <a href="<?php echo site_url('admin/orders/draftBill?draft_id='.encrypt($value['id'])); ?>" target="_blank" class="action-icon"> <i class="zmdi zmdi-print"></i></a>
                    </td>
                </tr>
    <?php     } 
        }?>
</table>