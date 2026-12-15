<a  href="<?= urldecode($_GET['back']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
<?php
    if( !$order->status && $order->delivery_status ){
        echo "<a href='' class='btn btn-info float-right'><i class='arrow_up'></i> Try Push Order</a>";
    }
?>
<div class="row mt-15 mb-1">
    <div class="col-md-6">
        <h5>Customer Details</h5>
            <table class="table table-striped table-bordered">
                <tr> <td>Order ID </td> <td><?= $order->id; ?> </td> </tr>
                <tr> <td>Branch </td> <td><?= $order->branchName ?> </td> </tr>
                <tr> <td>Customer Name </td> <td><?= $order->customer_name; ?> </td> </tr>
                <tr> <td>UHID </td> <td><?= $order->patient_uhid; ?> </td> </tr>
        
                <tr> <td>Email </td> <td><?= $order->email_address; ?> </td> </tr>
                <tr> <td>Contact No </td> <td><?= $order->contact_number; ?> </td> </tr>
                <tr> <td>Address </td> <td><?= $order->address; ?> </td> </tr>
                <tr> <td>Gender </td> <td><?= $order->gender; ?> </td> </tr>
                <tr> <td>Age </td> <td><?= $order->age; ?> </td> </tr>
                <tr> <td>DOB </td> <td><?= $order->dob; ?> </td> </tr>
                <tr> <td>Problem </td> <td><?= $order->problem; ?> </td> </tr>
                <tr> <td>Symptoms </td> <td><?= $order->symptoms; ?> </td> </tr>
                <tr> <td>Remark </td> <td><?= $order->remark; ?> </td> </tr>

                <tr> <td>Area </td> <td><?= $order->area; ?> </td> </tr>
                <tr> <td>Tehsil </td> <td><?= $order->tehsil; ?> </td> </tr>
                <tr> <td>District </td> <td><?= $order->district; ?> </td> </tr>
                <tr> <td>State </td> <td><?= $order->state; ?> </td> </tr>
                <tr> <td>Created At </td> <td><?= date("d-m-Y h:i A", strtotime($order->created_at)); ?> </td> </tr>
            </table>
    </div>
    <div class="col-md-6">
        <h5>Order Details</h5>
            <table class="table table-striped table-bordered">
                <tr> <td> Quantity </td> <td> <?= $order->quantity; ?> </td> </tr>
                <tr> <td> Order Price </td> <td> <?= number_format($order->order_price,2,'.',''); ?> </td> </tr>
                <tr> <td> Discount </td> <td> <?= number_format($order->discount,2,'.',''); ?> </td> </tr>
                <tr> <td> Advance Amount </td> <td> <?= number_format($order->advance_amount, 2, '.', ''); ?> </td> </tr>
                <tr> <td> Recieved Amount </td> <td> <?= number_format($order->recieved_amount,2,'.',''); ?> </td> </tr>
                <tr> <td> Delivery Charges </td> <td> <?= $order->delivery_charges; ?> </td> </tr>
                <tr> <td> Transaction ID </td> <td> <?= $order->transactionid; ?> </td> </tr>
                <tr> <td> Payment Mode </td> <td> <?= $order->payment_mode; ?> </td> </tr>
                <tr> <td> Payment Method </td> <td> <?= $order->payment_method; ?> </td> </tr>
                <tr> <td> Payment Date </td> <td> <?= $order->payment_date; ?> </td> </tr>
                <tr> <td> Delivery Boy ID </td> <td> <?= $order->delivery_boy_id; ?> </td> </tr>
                <tr> <td> Disposition Remark </td> <td> <?= $order->disposition_remark; ?> </td> </tr>
                <tr> <td> Warehouse ID </td> <td> <?= $order->warehouse_id; ?> </td> </tr>
                <tr> <td> Patient Type </td> <td> <?= $order->patient_admit_type ?> </td> </tr>
                <tr> <td> Response ID </td> <td> <?php echo $order->response_id; ?> </td> </tr>
                <tr> <td> Reponse Message </td> <td> <?php echo $order->reponse_message; ?> </td> </tr>
                <tr> <td> Status </td> <td> <?php echo $order->status==1 ? 'Success' : 'Pending'; ?> </td> </tr>
                <tr> <td> Delivery Status </td> <td> <?php echo $order->delivery_status; ?> </td> </tr>
                <tr> <td> Delivery Remark </td> <td> <?php echo $order->delivery_remark; ?> </td> </tr>
            </table>
    </div>
</div>

<?php if($order->payment){ ?>
    <div class="row mb-10">
        <div class="col-md-12">
            <h5>Payment Infomation</h5>
            <table class="table table-striped table-bordered">
                <thead>
                    <th>Payment Type</th>
                    <th>Payment Mode</th>
                    <th>Transaction id</th>
                    <th>Amount</th>
                    <th>Transaction Date</th>
                    <th>Remark</th>
                </thead>
                <tbody>
                    <?php 
                        $payment = json_decode($order->payment);
                        if( $payment ){
                            foreach($payment as $key => $value){ ?>
                                <tr>
                                    <td><?= $value->payment_mode; ?></td>
                                    <td><?= $value->payment_method; ?></td>
                                    <td><?= $value->transaction_id; ?></td>
                                    <td><?= number_format($value->amount,2,'.',''); ?></td>
                                    <td><?= date('Y-m-d', strtotime($value->transaction_date)); ?></td>
                                    <td><?= $value->payment_remark; ?></td>
                                </tr>
                    <?php }
                        }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
<?php } ?>
<div class="row mb-10">
    <div class="col-md-12">
        <h5>Order Product Detail</h5>
        <table class="table table-striped table-bordered">
            <thead>
                <th>Order ID</th>
                <th>Name</th>
                <th>Product ID</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Discount</th>
                <th>Final Price</th>
            </thead>
            <tbody>
                <?php 
                    $final_price = $discount = $price = 0;
                    if( $orderProduct ){
                        foreach($orderProduct as $key => $value){ 
                            $price += number_format($value->price,2,'.','');
                            $discount += number_format($value->discount,2,'.','');
                            $final_price += number_format($value->final_price,2,'.','');
                            ?>
                            <tr>
                                <td><?php echo $value->order_id; ?></td>
                                <td><?php echo $value->medicine_name; ?></td>
                                <td><?php echo $value->product_id; ?></td>
                                <td><?php echo number_format($value->price,2,'.',''); ?></td>
                                <td><?php echo $value->quantity; ?></td>
                                <td><?php echo number_format($value->discount,2,'.',''); ?></td>
                                <td><?php echo number_format($value->final_price,2,'.',''); ?></td>
                                <td>
                                    <?= ($value->status=='returned' || $value->status=='refunded')?"<span class='text-danger'>".ucfirst($value->status)."</span>":''; ?>
                                </td>
                            </tr>
                  <?php }
                    ?>
                        <tr>
                            
                            <td></td>
                            <td></td>
                            <td></td>
                            <td><?= $price ?></td>
                            <td></td>
                            <td><?= $discount ?></td>
                            <td><?= $final_price ?></td>
                        </tr>
                   <?php
                    }
                ?>
            </tbody>
        </table>
    </div>
</div>
