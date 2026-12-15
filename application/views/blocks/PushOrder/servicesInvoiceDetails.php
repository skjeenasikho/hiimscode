<table class="table table-striped table-bordered">
    <tr>
        <th>UHID</th>
        <th>Amount(₹)</th>
        <th>GST Amount(₹)</th>
        <th>Invoice Id</th>
        <th>Payment Details</th>
        <th>Date</th>
        <th>Actions</th>
    </tr>
<?php
    foreach($serviceBill as $key=>$c){ ?>
        <tr>
            <td><?php echo $c['uhid']; ?></td>
            <td><?php echo $c['amount_with_tax']; ?></td>
            <td><?php echo $c['gst_amount'] ? $c['gst_amount'] : 'N\A'; ?></td>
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
            <?php if($c['order_status']=='cancelled'){ echo '<span class="text-danger">Cancelled</span>'; }else{ ?>
            <a href="<?php echo site_url('admin/orders/invoice/'.$c['order_id']); ?>" target="_blank" class="action-icon"> <i class="zmdi zmdi-print"></i></a>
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
    <?php } 
    }  ?>
</table>