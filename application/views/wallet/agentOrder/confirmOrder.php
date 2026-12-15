<style>
    table.table-bordered tr td:nth-child(1),
    table.table-bordered tr td:nth-child(3),
    table.table-bordered tr td:nth-child(5){
        font-weight: bold;
    }
</style>
<div class="container">
    <h5>Confirm Order</h5>
    <div class="card">
       <div class="card-body"> 
            <h6>Medicine</h6>
            <table class="table table-striped">
                <thead>
                    <th>Medicine</th>
                    <th>Quantity</th>
                    <th>Per/Item</th>
                    <th>Total Price</th>
                </thead>
                <tbody>
                    <?php 
                        if( $medicine ){
                            $sum = 0;
                            foreach($medicine as $key => $value){
                                $sum += $value['totalPrice'];
                                echo "<tr>
                                        <td>{$value['name']}</td>
                                        <td>{$value['qty']}</td>
                                        <td>{$value['perItem']}</td>
                                        <td>{$value['totalPrice']}</td>
                                </tr>";
                            }
                        }
                    ?>
                    <tr><td colspan="4"></td></tr>
                    <tr>
                       <td colspan="3" class="text-right"><strong class="mr-3">Amount :</strong></td> 
                       <td > <?= india_money_format($sum) ?></td> 
                    </tr>
                    <tr>
                       <td colspan="3" class="text-right"><strong class="mr-3">Discount :</strong></td> 
                       <td> <?= india_money_format($cart->discount) ?></td> 
                    </tr>
                    <tr>
                       <td colspan="3" class="text-right"><strong class="mr-3">Delivery Charges :</strong></td> 
                       <td> <?= india_money_format($cart->delivery_charges) ?></td> 
                    </tr>
                    <tr>
                    <td colspan="3" class="text-right"><strong class="mr-3">Total Amount :</strong></td> 
                       <td> <?= india_money_format($cart->recieve_amount) ?></td> 
                    </tr>
                </tbody>
            </table>
       </div>
       <div class="card-body"> 
            <h6>Details</h6>
            <table class="table table-striped table-bordered">
                <tbody>
                    <tr>
                        <td>First Name </td>
                        <td><?= $cart->customer_fname; ?></td>
                        
                        <td>Last Name </td>
                        <td><?= ($cart->customer_lname)?$cart->customer_lname:'N/A'; ?></td>
                        
                        <td>Uhid</td>
                        <td><?= $cart->patient_uhid; ?></td>
                    </tr>

                    <tr>
                        <td>Email </td>
                        <td><?= $cart->email_address??'N/A'; ?></td>
                        
                        <td>Phone </td>
                        <td><?= $cart->contact_no; ?></td>
                        
                        <td>Patient Type </td>
                        <td><?= $cart->patient_admit_type; ?></td>
                    </tr>

                    <tr>
                        <td>Doctor Name </td>
                        <td><?= $cart->doctor_name??'N/A'; ?></td>
                        
                        <td>Alternate Phone </td>
                        <td><?= ($cart->alternate_no)?$cart->alternate_no:'N/A'; ?></td>
                        
                        <td>Gender </td>
                        <td><?= $cart->gender; ?></td>
                    </tr>

                    <tr>
                        <td>Country </td>
                        <td><?= 'INDIA'; ?></td>
                        
                        <td>State </td>
                        <td><?= $cart->state; ?></td>
                        
                        <td>City </td>
                        <td><?= $cart->district; ?></td>
                    </tr>

                    <tr>
                        <td>Tehsil </td>
                        <td><?= $cart->tehsil??'N/A'; ?></td>
                        
                        <td>Area </td>
                        <td><?= $cart->area; ?></td>
                        
                        <td>Address </td>
                        <td><?= $cart->address; ?></td>
                    </tr>

                    <tr>
                        <td>Landmark </td>
                        <td><?= ($cart->landmark)?$cart->landmark:'N/A'; ?></td>
                        
                        <td>Disposition Remark </td>
                        <td><?= ($cart->disposition_remark)?$cart->disposition_remark:'N/A'; ?></td>
                        
                        <td>Symptoms </td>
                        <td><?= ($cart->symptoms)?$cart->symptoms:'N/A'; ?></td>
                    </tr>

                    <tr>
                        <td>Problems </td>
                        <td><?= ($cart->problem)?$cart->problem:'N/A'; ?></td>
                        
                        <td>Discount Approved By </td>
                        <td><?= $cart->discount_approved_by; ?></td>

                        <td>Delivery Charge </td>
                        <td><?= india_money_format($cart->delivery_charges); ?></td>
                    </tr>

                    <tr>
                        
                        <td>Transaction ID </td>
                        <td><?= $cart->transactionid; ?></td>
                        
                        <td>Payment Mode </td>
                        <td><?= $cart->payment_mode; ?></td>
                        
                        <td>Payment Date </td>
                        <td><?= $cart->payment_date; ?></td>
                    </tr>
                </tbody>
            </table>
       </div>
       <div class="card-body"> 
            <?php $back = urlencode($_GET['back']); ?>
            <a href="javascript:;" class="btn btn-danger text-light">Cancel</a>
            <a class="btn btn-success float-right text-light" href="<?= base_url("wallet/orderSubmitedByAgent?latestInsertId={$_GET['lastInserted']}&backToWallet={$back}") ?>" >Submit</a>
       </div>
    </div>
</div>