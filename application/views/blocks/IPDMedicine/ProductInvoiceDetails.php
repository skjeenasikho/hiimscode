<table class="table table-striped table-bordered">
    <tr>
        <th>UHID</th>
        <th>Order ID</th>
        <th>Invoice Id</th>
        <th>Date</th>
        <th>Actions</th>
    </tr>
    <?php
        foreach($productBill as $key=>$c){ ?>
        <tr>
            <td><?php echo $c['uhid']; ?></td>
            <td><?php echo $c['order_id']; ?></td>
            <td><?php echo $c['company_initials']; ?>-<?php echo $c['year']; ?>-<?php echo $c['month']; ?>-<?php echo $c['serial_no']; ?></td>
            <td><?php echo date("d-m-Y h:i A", strtotime($c['created'])); ?></td>
            <td>
                <!--a href="<?php echo site_url('admin/invoice/view_detail/'.($c['invoice_id']??'')); ?>" target="_blank" class="action-icon" title="Print"> <i class="zmdi zmdi-eye"></i></a-->
                <?php $orderDetail=$this->CI->Order_model->get_order($c['order_id']);
                    if($orderDetail['delivery_status']=='cancelled'){ echo '<span class="text-danger">'.ucfirst('cancelled').'</span>'; }else{ ?>
                        <a href="<?php echo site_url('admin/orders/invoice/'.$c['order_id']); ?>" target="_blank" class="action-icon" title="Print"> <i class="zmdi zmdi-print"></i></a>
                        <?php 
                        $invoiceDate=date('Y-m-d', strtotime($c['created'].' + '.$configArr['invoice_locked_days'].' days'));
                        if($invoiceDate>=date('Y-m-d') && $orderDetail['delivery_status']=='delivered'){ ?>
                            <a href="<?php echo site_url('admin/orders/edit_order/'.$c['order_id']); ?>" target="_blank" class="action-icon" title="Edit"> <i class="zmdi zmdi-edit"></i></a>
               <?php }else{ echo " Edit Locked"; }
                    } ?>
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
        <?php } ?>
</table>