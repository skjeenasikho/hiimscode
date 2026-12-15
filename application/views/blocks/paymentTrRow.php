<?php $branch_id = isset($appointment['branch_id']) && $appointment['branch_id'] ? $appointment['branch_id'] : $patient['branch_id']; ?>
<td colspan="8" class="add-colspan paymentTrRow">
    <?php 
    if($layout=='patientServices' && $patient['patient_panel']=='NORMAL' && $patient['type']=='ipd' && $patient['status']=='active' && empty($data['discharge'])){
        echo "<span style='color:red'>After patient discharge, service billing will be enabled.</span>"; }else{
       
    ?>
        <!-- Payment Split Row  -->
        <div class="card border-0 shadow-none mb-0">
            <div class="card-header bg-white d-flex justify-content-between align-items-center px-1">
                <h6 class="mb-0">
                    <i class="fa fa-credit-card text-success"></i>
                    Split Payment Information 
                </h6>
            </div>

            <div class="card-body px-1 pb-0">
                <!-- Payment Block 1 -->
                <div class="border rounded p-3 mb-3 position-relative">
                    <span class="badge badge-success mb-3" style="font-size: 13px;">
                        Payment Method #1
                    </span>

                    <div class="row">
                        <div class="col-md-3" id="mode_div_<?php echo $layout; ?>">
                            <label>Mode <span class='text-danger'>*</span></label>
                            <select name="payment[payment_mode][]"  id="order_payment_mode_<?php echo $layout; ?>"  class="form-control required order_payment_mode payment__mode" data-parent="#mode_div_<?php echo $layout; ?>" data-method="#payment_method_<?php echo $layout; ?>" data-button="#generate_transaction_id_<?php echo $layout; ?>" data-method_div="#payment_method_div_<?php echo $layout; ?>" data-next_method="#other_method_div_<?php echo $layout; ?>" data-target="#transaction_id_<?php echo $layout; ?>">
                                <option value="">--Select--</option>
                                <option value="online">Online</option>
                                <option value="offline">Offline(Cash)</option>
                            </select>
                        </div>

                        <div class="col-md-3" id="payment_method_div_<?php echo $layout; ?>">
                            <label class="w-100">Method <span class='text-danger'>*</span></label>
                            <select name="payment[payment_method][]"  id="payment_method_<?php echo $layout; ?>"  data-layout="<?php echo $layout; ?>" data-mode="#order_payment_mode_<?php echo $layout; ?>" data-method="#payment_method_<?php echo $layout; ?>" data-target="#transaction_id_<?php echo $layout; ?>" data-amount="#amount_<?php echo $layout; ?>" data-delButton="" data-button="#generate_transaction_id_<?php echo $layout; ?>" data-next_method="#other_method_div_<?php echo $layout; ?>" data-parent="#payment_method_div_<?php echo $layout; ?>" data-mode_parent="#mode_div_<?php echo $layout; ?>" class="form-control payment_method required order_payment_method">
                                <option value="">--Select--</option>
                                <?php if($machine_count > 0) { ?>
                                    <option value="razarpay_pos_mancine">Razorpay Pos Machine</option> 
                                <?php } if($ic_machine_count > 0) { ?>
                                <option value="icici_pos_machine">ICICI Pos Machine</option>
                                <?php } if(is_franchise($branch_id)) { ?>
                                    <option value="PayU">PayU</option>
                                <?php } ?>
                                <option value="Cash">Cash</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>

                        <div class="col-md-2 d-none" id="other_method_div_<?php echo $layout; ?>">
                            <label class="w-100">Other Method</label>
                            <select name="payment[other_method][]" class="form-control">
                                <option value="Netbanking">Netbanking </option>
                                <option value="Bank Transfer">Bank Transfer</option>
                                <option value="Credit Card">Credit Card</option>
                                <option value="Debit Card">Debit Card</option>
                                <option value="UPI">UPI</option>
                                <option value="Save In">Savein</option>
                                <option value="CarePay">CarePay</option>
                                <!-- <option value="ZeroPe">ZeroPe</option> -->
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label>Amount <span class='text-danger'>*</span></label>
                            <input type="text" name="payment[amount][]"  id="amount_<?php echo $layout; ?>"  value="" class="form-control required amountFirstHalf">
                        </div>

                        <div class="col-md-3">
                            <label>Transaction ID</label>
                            <input type="text" name="payment[transaction_id][]"  id="transaction_id_<?php echo $layout; ?>"  value="" class="form-control transaxtion_id_payu">
                            <input type="hidden" name="payment[rrNumber][]" id="rrNumber_<?php echo $layout; ?>">
                            <input type="hidden" name="payment[paymentCardBrand][]" id="paymentCardBrand_<?php echo $layout; ?>">
                            <input type="hidden" name="payment[paymentCardType][]" id="paymentCardType_<?php echo $layout; ?>">
                            <input type="hidden" name="payment[paymentMode][]" id="paymentMode_<?php echo $layout; ?>">
                        </div>

                    </div>

                    <!-- Show only for Razorpay -->
                    <button class="btn text-light btn-success pushOrder position-absolute d-none" 
                        type="button" id="generate_transaction_id_<?php echo $layout; ?>"
                        data-target="#transaction_id_<?php echo $layout; ?>"
                        data-amount="#amount_<?php echo $layout; ?>"
                        data-layout="<?php echo $layout; ?>"
                        data-mode="#order_payment_mode_<?php echo $layout; ?>"
                        data-method="#payment_method_<?php echo $layout; ?>"
                        data-button=""
                        data-rrn="#rrNumber_<?php echo $layout; ?>"
                        data-paymentCardBrand="#paymentCardBrand_<?php echo $layout; ?>"
                        data-paymentCardType="#paymentCardType_<?php echo $layout; ?>"
                        data-paymentMode="#paymentMode_<?php echo $layout; ?>"
                        style="padding: 3px 6px; top:14px; right:11px;"><i class="fa fa-qrcode"></i> Collect Payment</button>

                </div>
                <!-- Payment Block 2 -->
                <div class="border rounded p-3 mb-3 position-relative d-none addMorePaymentTr" id="addMorePaymentTr_<?php echo $layout; ?>">
                    <span class="badge badge-primary mb-3" style="font-size: 13px;">
                        Payment Method #2
                    </span>

                    <div class="row">
                        <div class="col-md-3" id="mode_div_1_<?php echo $layout; ?>">
                            <label>Mode <span class='text-danger'>*</span></label>
                            <select name="payment[payment_mode][]"  id="order_payment_mode_1_<?php echo $layout; ?>"  class="form-control payment__mode" data-parent="#mode_div_1_<?php echo $layout; ?>" data-method="#payment_method_1_<?php echo $layout; ?>" data-button="#generate_transaction_id_1_<?php echo $layout; ?>" data-method_div="#payment_method_div_1_<?php echo $layout; ?>" data-next_method="#other_method_div_1_<?php echo $layout; ?>" data-target="#transaction_id_1_<?php echo $layout; ?>">
                                <option value="">--Select--</option>
                                <option value="online">Online</option>
                                <option value="offline">Offline(Cash)</option>
                            </select>
                        </div>

                        <div class="col-md-3" id="payment_method_div_1_<?php echo $layout; ?>">
                            <label class="w-100">Method <span class='text-danger'>*</span></label>
                            <select name="payment[payment_method][]"  id="payment_method_1_<?php echo $layout; ?>" data-mode="#order_payment_mode_1_<?php echo $layout; ?>" data-method="#payment_method_1_<?php echo $layout; ?>" data-target="#transaction_id_1_<?php echo $layout; ?>" data-amount="#amount_1_<?php echo $layout; ?>" data-delButton=".deleteAddRow" data-button="#generate_transaction_id_1_<?php echo $layout; ?>" data-next_method="#other_method_div_1_<?php echo $layout; ?>" data-parent="#payment_method_div_1_<?php echo $layout; ?>" data-mode_parent="#mode_div_1_<?php echo $layout; ?>" class="form-control payment_method">
                                <option value="">--Select--</option>
                                <?php if($machine_count > 0) { ?>
                                    <option value="razarpay_pos_mancine">Razorpay Pos Machine</option> 
                                <?php } if($ic_machine_count > 0) { ?>
                                    <option value="icici_pos_machine">ICICI Pos Machine</option>
                                <?php } if(is_franchise($branch_id)) { ?>
                                    <option value="PayU">PayU</option>
                                <?php } ?>
                                <option value="Cash">Cash</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>

                        <div class="col-md-2 d-none" id="other_method_div_1_<?php echo $layout; ?>">
                            <label class="w-100">Other Method</label>
                            <select name="payment[other_method][]" class="form-control">
                                <option value="Netbanking">Netbanking </option>
                                <option value="Bank Transfer">Bank Transfer</option>
                                <option value="Credit Card">Credit Card</option>
                                <option value="Debit Card">Debit Card</option>
                                <option value="UPI">UPI</option>
                                <option value="Save In">Savein</option>
                                <option value="CarePay">CarePay</option>
                                <!-- <option value="ZeroPe">ZeroPe</option> -->
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label>Amount <span class='text-danger'>*</span></label>
                            <input type="text" name="payment[amount][]"  id="amount_1_<?php echo $layout; ?>"  value="" class="form-control amountSecondHalf">
                        </div>

                        <div class="col-md-3">
                            <label>Transaction ID</label>
                            <input type="text" name="payment[transaction_id][]"  id="transaction_id_1_<?php echo $layout; ?>"  value="" class="form-control transaxtion_id_1_payu">
                            <input type="hidden" name="payment[rrNumber][]" id="rrNumber_1_<?php echo $layout; ?>">
                            <input type="hidden" name="payment[paymentCardBrand][]" id="paymentCardBrand_1_<?php echo $layout; ?>">
                            <input type="hidden" name="payment[paymentCardType][]" id="paymentCardType_1_<?php echo $layout; ?>">
                            <input type="hidden" name="payment[paymentMode][]" id="paymentMode_1_<?php echo $layout; ?>">
                        </div>

                    </div>

                    <div class="position-absolute" style="top:14px; right:11px;">
                        <!-- Show only for Razorpay -->
                        <button class="btn text-light btn-success pushOrder d-none" 
                            type="button" id="generate_transaction_id_1_<?php echo $layout; ?>"
                            data-target="#transaction_id_1_<?php echo $layout; ?>"
                            data-amount="#amount_1_<?php echo $layout; ?>"
                            data-layout="<?php echo $layout; ?>"
                            data-mode="#order_payment_mode_1_<?php echo $layout; ?>"
                            data-method="#payment_method_1_<?php echo $layout; ?>"
                            data-button=".deleteAddRow"
                            data-rrn="#rrNumber_1_<?php echo $layout; ?>"
                            data-paymentCardBrand="#paymentCardBrand_1_<?php echo $layout; ?>"
                            data-paymentCardType="#paymentCardType_1_<?php echo $layout; ?>"
                            data-paymentMode="#paymentMode_1_<?php echo $layout; ?>"
                            style="padding: 3px 6px;"><i class="fa fa-qrcode"></i> Collect Payment</button>

                        <button class="btn btn-danger deleteAddRow text-light" 
                            data-parent="#addMorePaymentTr_<?php echo $layout; ?>" 
                            data-layout="<?php echo $layout; ?>" 
                            type="button" style="padding: 3px 6px;"><i class="fa fa-trash"></i></button>
                    </div>

                </div>
                <!-- Payment Block 3 -->
                <div class="border rounded p-3 mb-3 position-relative d-none addMorePaymentTr" id="addMorePaymentTr_1_<?php echo $layout; ?>">
                    <span class="badge badge-info mb-3" style="font-size: 13px;">
                        Payment Method #3
                    </span>

                    <div class="row">
                        <div class="col-md-3" id="mode_div_2_<?php echo $layout; ?>">
                            <label>Mode <span class='text-danger'>*</span></label>
                            <select name="payment[payment_mode][]"  id="order_payment_mode_2_<?php echo $layout; ?>"  class="form-control payment__mode" data-parent="#mode_div_2_<?php echo $layout; ?>" data-method="#payment_method_2_<?php echo $layout; ?>" data-button="#generate_transaction_id_2_<?php echo $layout; ?>" data-method_div="#payment_method_div_2_<?php echo $layout; ?>" data-next_method="#other_method_div_2_<?php echo $layout; ?>" data-target="#transaction_id_2_<?php echo $layout; ?>">
                                <option value="">--Select--</option>
                                <option value="online">Online</option>
                                <option value="offline">Offline(Cash)</option>
                            </select>
                        </div>

                        <div class="col-md-3" id="payment_method_div_2_<?php echo $layout; ?>">
                            <label class="w-100">Method <span class='text-danger'>*</span></label>
                            <select name="payment[payment_method][]"  id="payment_method_2_<?php echo $layout; ?>" data-mode="#order_payment_mode_2_<?php echo $layout; ?>" data-method="#payment_method_2_<?php echo $layout; ?>" data-target="#transaction_id_2_<?php echo $layout; ?>" data-amount="#amount_2_<?php echo $layout; ?>" data-delButton=".deleteAddRow1" data-button="#generate_transaction_id_2_<?php echo $layout; ?>" data-next_method="#other_method_div_2_<?php echo $layout; ?>" data-parent="#payment_method_div_2_<?php echo $layout; ?>" data-mode_parent="#mode_div_2_<?php echo $layout; ?>" class="form-control payment_method">
                                <option value="">--Select--</option>
                                <?php if($machine_count > 0) { ?>
                                    <option value="razarpay_pos_mancine">Razorpay Pos Machine</option> 
                                <?php } if($ic_machine_count > 0) { ?>
                                    <option value="icici_pos_machine">ICICI Pos Machine</option>
                                <?php } if(is_franchise($branch_id)) { ?>
                                    <option value="PayU">PayU</option>
                                <?php } ?>
                                <option value="Cash">Cash</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>

                        <div class="col-md-2 d-none" id="other_method_div_2_<?php echo $layout; ?>">
                            <label class="w-100">Other Method</label>
                            <select name="payment[other_method][]" class="form-control">
                                <option value="Netbanking">Netbanking </option>
                                <option value="Bank Transfer">Bank Transfer</option>
                                <option value="Credit Card">Credit Card</option>
                                <option value="Debit Card">Debit Card</option>
                                <option value="UPI">UPI</option>
                                <option value="Save In">Savein</option>
                                <option value="CarePay">CarePay</option>
                                <!-- <option value="ZeroPe">ZeroPe</option> -->
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label>Amount <span class='text-danger'>*</span></label>
                            <input type="text" name="payment[amount][]"  id="amount_2_<?php echo $layout; ?>"  value="" class="form-control amountThirdHalf">
                        </div>

                        <div class="col-md-3">
                            <label>Transaction ID</label>
                            <input type="text" name="payment[transaction_id][]"  id="transaction_id_2_<?php echo $layout; ?>"  value="" class="form-control transaxtion_id_2_payu">
                            <input type="hidden" name="payment[rrNumber][]" id="rrNumber_2_<?php echo $layout; ?>">
                            <input type="hidden" name="payment[paymentCardBrand][]" id="paymentCardBrand_2_<?php echo $layout; ?>">
                            <input type="hidden" name="payment[paymentCardType][]" id="paymentCardType_2_<?php echo $layout; ?>">
                            <input type="hidden" name="payment[paymentMode][]" id="paymentMode_2_<?php echo $layout; ?>">
                        </div>

                    </div>

                    <div class="position-absolute" style="top:14px; right:11px;">
                        <!-- Show only for Razorpay -->
                        <button class="btn text-light btn-success pushOrder d-none" 
                            type="button" id="generate_transaction_id_2_<?php echo $layout; ?>"
                            data-target="#transaction_id_2_<?php echo $layout; ?>"
                            data-amount="#amount_2_<?php echo $layout; ?>"
                            data-layout="<?php echo $layout; ?>"
                            data-mode="#order_payment_mode_2_<?php echo $layout; ?>"
                            data-method="#payment_method_2_<?php echo $layout; ?>"
                            data-button=".deleteAddRow1"
                            data-rrn="#rrNumber_2_<?php echo $layout; ?>"
                            data-paymentCardBrand="#paymentCardBrand_2_<?php echo $layout; ?>"
                            data-paymentCardType="#paymentCardType_2_<?php echo $layout; ?>"
                            data-paymentMode="#paymentMode_2_<?php echo $layout; ?>"
                            style="padding: 3px 6px;"><i class="fa fa-qrcode"></i> Collect Payment</button>

                        <button class="btn btn-danger deleteAddRow1 text-light" 
                            data-parent="#addMorePaymentTr_1_<?php echo $layout; ?>" 
                            data-layout="<?php echo $layout; ?>" 
                            type="button" style="padding: 3px 6px;"><i class="fa fa-trash"></i></button>
                    </div>
                </div>

                <button class="btn btn-info btn-sm addMorePaymentMedicine mt-0 mb-2 text-light" type="button" data-layout="<?php echo $layout; ?>">
                    <i class="fa fa-plus"></i> Add More Payment Method
                </button>
            </div>
        </div>

        <!-- Transaction Details -->
        <div class="card border-0 shadow-none mt-0 mb-2">
            <div class="card-header bg-white px-1">
                <h6 class="mb-0">
                    <i class="fa fa-calendar text-primary"></i>
                    Transaction Details
                </h6>
            </div>

            <div class="card-body">

                <div class="row">

                    <div class="col-md-3">
                        <label>Transaction Date <span class="text-danger">*</span></label>
                        <div class="d-flex orderCalanderIcon position-relative">
                            <?php $orderPermissionDate = orderDateChangePermission()['date']??''; ?>
                            <input type="text" name="payment[transaction_date][]" value="<?= date('d-m-Y')  ?>"
                                class="form-control <?= orderDateChangePermission()['status']??'' == 'true' ?'datepickersPermissionMedicine': ''  ?>  required"
                                id="transation_date_<?php echo $layout; ?>" readonly>
                            <i class="fa fa-calendar" style="position: absolute; right: 8px; font-size: 16px; top: 6px;"></i>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <label>Order Date <span class="text-danger">*</span></label>
                        <div class="d-flex orderCalanderIcon position-relative">
                            <input type="text" name="payment[order_date][]" value="<?= date('d-m-Y')  ?>"
                                class="form-control <?= orderDateChangePermission()['status']??'' == 'true' ?'datepickersPermissionMedicine': ''  ?>  required"
                                id="order_date_<?php echo $layout; ?>" readonly>
                            <i class="fa fa-calendar" style="position: absolute; right: 8px; font-size: 16px; top: 6px;"></i>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label>Remarks <?php ($discount['status']??'' == 'approved') && print("<span class='text-danger'>*</span>") ?></label>
                        <input type="text" name="payment[payment_remark][]" 
                            value="<?= $discount['remark'] ?? '' ?>" 
                            class="form-control <?php ($discount['status']??'' == 'approved') && print("required") ?>"
                            id="payment_remark_<?php echo $layout; ?>" placeholder="Enter remarks">
                    </div>

                    
                    <div class="col-md-12 mt-4" style="background:#fff3cd; border-left:4px solid #ffc107; padding:12px 15px; border-radius:4px;">
                        <div style="display:flex;align-items:flex-start;color: #000;">
                            <i class="fa fa-exclamation-circle text-warning mr-2 mt-1"></i>
                            <div>
                                <strong class="d-block">Important Note</strong>
                                <small>
                                    Verify all payment methods, collected amounts, and transaction IDs before confirming
                                    the order.
                                </small>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Receipt Upload -->
                <div class="row mt-3 d-none" id="upload_receipt_<?php echo $layout; ?>">
                    <div class="col-md-6">
                        <label>
                            Upload Payment Receipt
                            <small class="text-muted">(Optional)</small>
                        </label>
                        <input type="file" name="upload_receipt" class="form-control">
                    </div>
                </div>

            </div>
        </div>

        <!-- Action Buttons -->
        <div class="card border-0 shadow-none mt-0 mb-3">
            <div class="card-body pt-0 px-1">
                <div class="row">

                    <div class="col-md-12" id="orderbtn_<?php echo $layout; ?>" class="orderbtn">
                        <div class="grid">
                            <input type='button' name='confirmOrder' data-layout="<?php echo $layout; ?>" id="confirm_order_popup_<?php echo $layout; ?>" class="btn btn-info text-light printWithConfirm cf_btn" value='Confirm Order' /> 
                            <input style='display: none' type="submit" name="pushOrder" data-layout="<?php echo $layout; ?>" class="btn btn-info text-light printWithConfirm" value="Print Invoice & Push Order" id="create_invoice_link_<?php echo $layout; ?>">
                        </div>
                    </div>
    
                    <div class="col-md-12" id="Razarpaybtn_<?php echo $layout; ?>" class="Razarpaybtn">
                        <div class="float-left">
                            <input type='button' name='confirmOrder' data-layout="<?php echo $layout; ?>" id="confirm_order_popup_1_<?php echo $layout; ?>" class="btn btn-info text-light printWithConfirm cf_btn" value='Confirm Order' /> 
                            <input style='display: none' type='submit' name="pushOrder" id="pushOrder_<?php echo $layout; ?>" data-layout="<?php echo $layout; ?>" class="btn btn-info text-light printWithConfirm razorpayAncher" value='Print Invoice & Push Order' />
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>


    

    <?php 
    if (isset($payment_receipt) && $payment_receipt) { 
        $payment = json_decode($payment_receipt,true);
        if($payment && $payment['payment_type'] == 'non_medicine_order_fee' && $layout == 'non_product_medicine' && $payment['payment_status'] != 'complete'){
        ?>
        <div class="row mt-3">
            <div class="col-md-12">
                <h6 class="mt-2">Failed Payment</h6>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Patient Uhid</th>
                            <th>Amount</th>
                            <th>Patient Type</th>
                            <th>Payment Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>

                    <?php 
                        $p2pRequestId   = $payment['payload']['p2pRequestId'];
                        $this->CI->load->model('Razarpay_pos_machine_model');
                        $paymentHistory = $this->CI->Razarpay_pos_machine_model->get_payment($p2pRequestId);
                        $payment_status = $payment['payload']['abstractPaymentStatus'];

                    ?>

                    <tr>
                        <td><?php echo htmlspecialchars($paymentHistory->patient_uhid); ?></td>
                        <td><?php echo htmlspecialchars($paymentHistory->amount); ?></td>
                        <td><?php echo isset($paymentHistory->patient_type) ? strtoupper(htmlspecialchars($paymentHistory->patient_type)) : 'N/A'; ?></td>
                        <td><?php echo htmlspecialchars($payment_status ? $payment_status : $paymentHistory->payment_status); ?></td>
                        <td>
                            <?php 
                              if($payment_status == 'SUCCESS'){
                                ?>
                                    <a href="javascript:;" class="btn btn-warning addpaymenttoorder-btn" data-razarpay_receipt="<?php echo htmlspecialchars(json_encode($payment['payload']), ENT_QUOTES, 'UTF-8'); ?>"  data-transaction_id="<?php echo $payment['payload']['txnId']?>" data-amount="<?php echo htmlspecialchars($paymentHistory->amount); ?>" data-layout="<?php echo $layout; ?>">Add payment to order</a>
                                    <?php
                              }else{

                                if($paymentHistory->payment_status == 'FAILED' || $paymentHistory->payment_status == 'PROCESSING'){?>
                                    <a href="javascript:;" class="btn btn-warning retry-button" data-amount="<?php echo htmlspecialchars($paymentHistory->amount); ?>" data-layout="<?php echo $layout; ?>">Retry Payment</a>
                                    <?php
                                }
                              }
                           
                            ?>
                        </td>
                    </tr>
                       
                    </tbody>
                </table>
            </div>
        </div>
    <?php } else if($payment &&  $payment['payment_type'] == 'medicine_order_fee' && $layout == 'product_medicine' && $payment['payment_status'] != 'complete'){
        ?>
        <div class="row mt-3">
            <div class="col-md-12">
                <h6 class="mt-2">Failed Payment</h6>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Patient Uhid</th>
                            <th>Amount</th>
                            <th>Patient Type</th>
                            <th>Payment Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>

                    <?php 
                        $p2pRequestId   = $payment['payload']['p2pRequestId'];
                        $this->CI->load->model('Razarpay_pos_machine_model');
                        $paymentHistory = $this->CI->Razarpay_pos_machine_model->get_payment($p2pRequestId);
                        $payment_status = $payment['payload']['abstractPaymentStatus'];

                    ?>

                    <tr>
                        <td><?php echo htmlspecialchars($paymentHistory->patient_uhid); ?></td>
                        <td><?php echo htmlspecialchars($paymentHistory->amount); ?></td>
                        <td><?php echo isset($paymentHistory->patient_type) ? strtoupper(htmlspecialchars($paymentHistory->patient_type)) : 'N/A'; ?></td>
                        <td><?php echo htmlspecialchars($payment_status ? $payment_status : $paymentHistory->payment_status); ?></td>
                        <td>
                            <?php 
                              if($payment_status == 'SUCCESS'){
                                ?>
                                    <a href="javascript:;" class="btn btn-warning addpaymenttoorder-btn" data-razarpay_receipt="<?php echo htmlspecialchars(json_encode($payment['payload']), ENT_QUOTES, 'UTF-8'); ?>"  data-transaction_id="<?php echo $payment['payload']['txnId']?>" data-amount="<?php echo htmlspecialchars($paymentHistory->amount); ?>" data-layout="<?php echo $layout; ?>">Add payment to order</a>
                                    <?php
                              }else{

                                if($paymentHistory->payment_status == 'FAILED' || $paymentHistory->payment_status == 'PROCESSING'){?>
                                    <a href="javascript:;" class="btn btn-warning retry-button" data-amount="<?php echo htmlspecialchars($paymentHistory->amount); ?>" data-layout="<?php echo $layout; ?>">Retry Payment</a>
                                    <?php
                                }
                              }
                           
                            ?>
                        </td>
                    </tr>
                       
                    </tbody>
                </table>
            </div>
        </div>
    <?php } else if($payment && $payment['payment_type'] == 'service_order_fee' && $layout == 'patientServices' && $payment['payment_status'] != 'complete'){
        ?>
        <div class="row mt-3">
            <div class="col-md-12">
                <h6 class="mt-2">Failed Payment</h6>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Patient Uhid</th>
                            <th>Amount</th>
                            <th>Patient Type</th>
                            <th>Payment Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>

                    <?php 
                        $p2pRequestId   = $payment['payload']['p2pRequestId'];
                        $this->CI->load->model('Razarpay_pos_machine_model');
                        $paymentHistory = $this->CI->Razarpay_pos_machine_model->get_payment($p2pRequestId);
                        $payment_status = $payment['payload']['abstractPaymentStatus'];

                    ?>

                    <tr>
                        <td><?php echo htmlspecialchars($paymentHistory->patient_uhid); ?></td>
                        <td><?php echo htmlspecialchars($paymentHistory->amount); ?></td>
                        <td><?php echo isset($paymentHistory->patient_type) ? strtoupper(htmlspecialchars($paymentHistory->patient_type)) : 'N/A'; ?></td>
                        <td><?php echo htmlspecialchars($payment_status ? $payment_status : $paymentHistory->payment_status); ?></td>
                        <td>
                            <?php 
                              if($payment_status == 'SUCCESS'){
                                ?>
                                    <a href="javascript:;" class="btn btn-warning addpaymenttoorder-btn" data-razarpay_receipt="<?php echo htmlspecialchars(json_encode($payment['payload']), ENT_QUOTES, 'UTF-8'); ?>"  data-transaction_id="<?php echo $payment['payload']['txnId']?>" data-amount="<?php echo htmlspecialchars($paymentHistory->amount); ?>" data-layout="<?php echo $layout; ?>">Add payment to order</a>
                                    <?php
                              }else{

                                if($paymentHistory->payment_status == 'FAILED' || $paymentHistory->payment_status == 'PROCESSING'){?>
                                    <a href="javascript:;" class="btn btn-warning retry-button" data-amount="<?php echo htmlspecialchars($paymentHistory->amount); ?>" data-layout="<?php echo $layout; ?>">Retry Payment</a>
                                    <?php
                                }
                              }
                           
                            ?>
                        </td>
                    </tr>
                       
                    </tbody>
                </table>
            </div>
        </div>
    <?php } } ?>

    <input type="hidden" id="payment_payload_<?php echo $layout; ?>" name="payment_payload" value=""  />
    <input type="hidden" id="icici_payment_payload_<?php echo $layout; ?>" name="icici_payment_payload" value=""  />
    <input type="hidden" name="layout" value="<?php echo $layout; ?>" />

    <input type="hidden" name="reference_id" value="<?= $appointment['id'] ?>">
    <?php 
        if(($layout == 'patientServices') || ($layout == 'serviceFormClinic')){
            $reference_type = 'service_order_fee';
        }else if($layout == 'non_product_medicine'){
            $reference_type = 'non_medicine_order_fee';
        }
        else if($layout == 'product_medicine'){
            $reference_type = 'medicine_order_fee';
        }  else {
            $reference_type = $layout;
        }
    ?>
    <input type="hidden" name="reference_type" value="<?= $reference_type ?>">


    <div id="countdownModal_<?php echo $layout; ?>" class="modal fade countdownModal" tabindex="-1" role="dialog" aria-labelledby="countdownModal" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Payment Status</h4>
                </div>
                <div class="modal-body">
                    <p>Payment is in process. Following is the time <span id="countdownTimer_<?php echo $layout; ?>" class="countdownTimer" >2:50 min</span>   remaining to complete.</p>
                    <div class="progress">
                    <div
                        id="progressBar_<?php echo $layout; ?>"
                        class="progress-bar progress-bar-success progressBar"
                        role="progressbar"
                        style="width: 0%;">
                    </div>
                    </div>
                </div>
                <div class="modal-footer" id="cancel-payment-div" style="display: none;">
                    <button class="float-right btn btn-danger text-light" type="button" id="cancel-payment">Cancel Payment</button>
                </div>
            </div>
        </div>
    </div>
    <style>
        #Razarpaybtn_<?php echo $layout; ?>{display:none}
    </style>
    <div id="payu-loader" style="
        display:none;
        position:fixed;
        top:0;
        left:0;
        width:100%;
        height:100%;
        background:rgba(0,0,0,0.4);
        z-index:1040;
        text-align:center;
        pointer-events:none;
    ">
        <div style="
            margin-top:20%;
            color:#fff;
            font-size:15px;
        ">
            Payment is in progress. Please wait—do not refresh the page...
        </div>
    </div>
    <!--JQuery-->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        let globalPayuAmount = 0;
        $(document).ready(function(){
            let amount = $('.col-md-12').find('input[name=recieved_amount]').val();
            // console.log('Initial Amount:', amount);
            let outStanding = $('.col-md-12').find('.outStanding').last().text()
            if(outStanding !== 'undefined' && outStanding !== '' ){
                amount = parseFloat(outStanding);
            }
            if(typeof amount == 'undefined' || amount == null){
                amount = 0;
            }
            globalPayuAmount = amount;
            $('.amountFirstHalf').val(amount);
        })
        
        $(document).on('click', '.addMorePaymentMedicine', function() {
            let recieved_amount = globalPayuAmount;
            var firstAmt = $('.amountFirstHalf').val();
            var layout_id = $(this).attr('data-layout');

            let firstMode   = $('#order_payment_mode_' + layout_id);
            let firstMethod = $('#payment_method_' + layout_id);
            let firstTxn    = $('#transaction_id_' + layout_id);
            let firstAmount = $('#amount_' + layout_id);

            // ---------- FIRST ROW VALIDATION ----------

            if(firstMethod.val() == '') {
                Swal.fire('Info', `Please select payment method for first half.`, 'info');
                firstMethod.focus();
                return false;
            }

            if(Number(firstAmt) > Number(recieved_amount) ){
                Swal.fire('Info', `Amount must be less than or equal to ${recieved_amount}.`, 'info');
                return false;
            } else if(firstAmt <= 0 ){
                Swal.fire('Info', `Amount must be greater than 0.`, 'info');
                return false;
            }

            if (Number(firstAmt) >= Number(recieved_amount)) {

                Swal.fire(
                    'Info',
                    `Split payment cannot be added. First payment already equals/exceeds ${recieved_amount}.`,
                    'info'
                );

                return false;
            }

            // ---------- ADD SECOND ROW ----------

            let selector = $("#addMorePaymentTr_" + layout_id); 
            let selector2 = $("#addMorePaymentTr_1_" + layout_id);
            let html = '<option value="">--Select--</option>';
            if($(selector).hasClass('d-none')) {
                // $(selector).removeClass('d-none').addClass('d-flex');
                $(selector).removeClass('d-none');
                $(selector)
                    .find(`
                        select:not([name="payment[other_method][]"]),
                        input:not(
                            [name="payment[rrNumber][]"],
                            [name="payment[paymentCardBrand][]"],
                            [name="payment[paymentCardType][]"],
                            [name="payment[paymentMode][]"]
                        )
                    `).addClass('required');

                $(selector).find('select[name="payment[payment_mode][]"]').val('').trigger('change');
                $(selector).find('select[name="payment[payment_method][]"]').val('').html(html); //.trigger('change')
                $(selector).find('.pushOrder').addClass('d-none');

                $(selector).find('#mode_div_1_' + layout_id).addClass('col-md-3').removeClass('col-md-2');
                $(selector).find('#payment_method_div_1_' + layout_id).addClass('col-md-3').removeClass('col-md-2');
                $(selector).find('#other_method_div_1_' + layout_id).addClass('d-none');

                // lock first row
                firstAmount.attr('readonly', true);
                // if(firstMode.val() == 'offline'){
                    firstMode.css({
                        'pointer-events': 'none',
                        'background-color': '#e9ecef'
                    });
                    firstMethod.css({
                        'pointer-events': 'none',
                        'background-color': '#e9ecef'
                    });
                // }


                if(firstAmt == 0) {
                    $(selector).find('.amountSecondHalf').val(recieved_amount);
                }
                else if(Number(firstAmt) > 0 && Number(firstAmt) < Number(recieved_amount)) {
                    $(selector).find('.amountSecondHalf').val(Number(recieved_amount) - Number(firstAmt));
                }
                else {
                    $(selector).find('.amountSecondHalf').val(0);
                }

            } else if($(selector2).hasClass('d-none')) {
                // ---------- SECOND + FIRST VALIDATION ----------
                var secondAmt = $('.amountSecondHalf').val();
                if(secondAmt <= 0 ){
                    Swal.fire('Info', `Amount must be greater than 0.`, 'info');
                    return false;
                }
                let usedAmount = Number(firstAmt) + Number(secondAmt);

                if($('#payment_method_1_' + layout_id).val() == '') {
                    Swal.fire('Info', `Please select payment method for second half.`, 'info');
                    $('#payment_method_1_' + layout_id).focus();
                    return false;
                }
                else if (usedAmount >= recieved_amount) {

                    Swal.fire(
                        'Info',
                        `First + Second payment already equals/exceeds ${recieved_amount}.`,
                        'info'
                    );

                    return false;
                }
                
                $('#order_payment_mode_1_' + layout_id).css({
                    'pointer-events': 'none',
                    'background-color': '#e9ecef'
                });
                $('#payment_method_1_' + layout_id).css({
                    'pointer-events': 'none',
                    'background-color': '#e9ecef'
                });
                $('.amountSecondHalf').attr('readonly', true);
                $('.deleteAddRow').prop('disabled', true);
                
                // $(selector2).removeClass('d-none').addClass('d-flex');
                $(selector2).removeClass('d-none');
                $(selector2)
                    .find(`
                        select:not([name="payment[other_method][]"]),
                        input:not(
                            [name="payment[rrNumber][]"],
                            [name="payment[paymentCardBrand][]"],
                            [name="payment[paymentCardType][]"],
                            [name="payment[paymentMode][]"]
                        )
                    `).addClass('required');

                $(selector2).find('select[name="payment[payment_mode][]"]').val('').trigger('change');
                $(selector2).find('select[name="payment[payment_method][]"]').val('').html(html); // .trigger('change')
                $(selector2).find('.pushOrder').addClass('d-none');

                $(selector2).find('#mode_div_2_' + layout_id).addClass('col-md-3').removeClass('col-md-2');
                $(selector2).find('#payment_method_div_2_' + layout_id).addClass('col-md-3').removeClass('col-md-2');
                $(selector2).find('#other_method_div_2_' + layout_id).addClass('d-none');


                $(selector2).find('.amountThirdHalf').val(Number(recieved_amount) - Number(firstAmt) - Number(secondAmt)).attr('readonly', true);

                $(this).hide();
                
            }
        });

        $(document).on('click', '.deleteAddRow', function() { 
            let layout_id = $(this).attr('data-layout');
            var prevTrans = $('#transaction_id_' + layout_id).val();
            var prevMethod = $('#payment_method_' + layout_id).val();
            let html = '<option value="">--Select--</option>';

            if((prevMethod == 'razarpay_pos_mancine' || prevMethod == 'PayU' || prevMethod == 'icici_pos_machine') && prevTrans != '') {
            } else {
                $('#order_payment_mode_' + layout_id).css({
                    'pointer-events': 'auto',
                    'background-color': '#fff'
                });
                $('#payment_method_' + layout_id).css({
                    'pointer-events': 'auto',
                    'background-color': '#fff'
                });
                $('.amountFirstHalf').removeAttr('readonly');
            }

            var parent = $(this).attr('data-parent'); 
            let selector = $(parent); 
            // $(selector).addClass('d-none').removeClass('d-flex');
            $(selector).addClass('d-none');
            $(selector).find('select, input').removeClass('required');
            $(selector).find('select, input').css({ border: '1px solid #ced4da' });

            $(selector).find('select[name="payment[payment_mode][]"]').val('').trigger('change');
            $(selector).find('select[name="payment[payment_method][]"]').val('').html(html); //.trigger('change')
            $(selector).find('.pushOrder').addClass('d-none');

            $(selector).find('#mode_div_1_' + layout_id).addClass('col-md-3').removeClass('col-md-2');
            $(selector).find('#payment_method_div_1_' + layout_id).addClass('col-md-3').removeClass('col-md-2');
            $(selector).find('#other_method_div_1_' + layout_id).addClass('d-none');

            $('.paymentTrRow').find('input[name="confirmOrder"]').show();
            $('.paymentTrRow').find('input[name="pushOrder"]').hide();
        });
        $(document).on('click', '.deleteAddRow1', function() { 
            let layout_id = $(this).attr('data-layout');
            var prevTrans = $('#transaction_id_1_' + layout_id).val();
            var prevMethod = $('#payment_method_1_' + layout_id).val();
            let html = '<option value="">--Select--</option>';

            if((prevMethod == 'razarpay_pos_mancine' || prevMethod == 'PayU' || prevMethod == 'icici_pos_machine') && prevTrans != '') {
            } else {
                $('.deleteAddRow').removeAttr('disabled');
                $('#order_payment_mode_1_' + layout_id).css({
                    'pointer-events': 'auto',
                    'background-color': '#fff'
                });
                $('#payment_method_1_' + layout_id).css({
                    'pointer-events': 'auto',
                    'background-color': '#fff'
                });
                $('.amountSecondHalf').removeAttr('readonly');
            }

            var parent = $(this).attr('data-parent'); 
            let selector = $(parent); 
            // $(selector).addClass('d-none').removeClass('d-flex');
            $(selector).addClass('d-none');
            $(selector).find('select, input').removeClass('required');
            $(selector).find('select, input').css({ border: '1px solid #ced4da' });

            $(selector).find('select[name="payment[payment_mode][]"]').val('').trigger('change');
            $(selector).find('select[name="payment[payment_method][]"]').val('').html(html); // .trigger('change')
            $(selector).find('.pushOrder').addClass('d-none');

            $(selector).find('#mode_div_2_' + layout_id).addClass('col-md-3').removeClass('col-md-2');
            $(selector).find('#payment_method_div_2_' + layout_id).addClass('col-md-3').removeClass('col-md-2');
            $(selector).find('#other_method_div_2_' + layout_id).addClass('d-none');
            
            $('.addMorePaymentMedicine').show();

            $('.paymentTrRow').find('input[name="confirmOrder"]').show();
            $('.paymentTrRow').find('input[name="pushOrder"]').hide();
        });

        // // ## Payment Split Logic -- INPUT ##
        // function calculateSplitAmount() {

        //     // let totalAmount = parseInt($('input[name="recieved_amount"]').val()) || 0;
        //     let totalAmount = globalPayuAmount || 0;

        //     let totalEntered = 0;

        //     $('input[name="payment[amount][]"].required').each(function () {

        //         totalEntered += parseInt($(this).val()) || 0;

        //     });

        //     // Disable button if exceeded
        //     if (totalEntered > totalAmount) {

        //         $('.cf_btn').prop('disabled', true);

        //     } else {

        //         $('.cf_btn').prop('disabled', false);
        //     }
        // }

        // ## Payment Split Logic ##
        function calculateSplitAmount(changedInput) {

            let totalAmount = parseInt(globalPayuAmount) || 0;

            let inputs = $('input[name="payment[amount][]"].required:visible');

            let currentIndex = inputs.index(changedInput);

            let currentValue = parseInt($(changedInput).val()) || 0;

            // Total used before current input
            let usedAmount = 0;

            inputs.each(function(index) {

                if(index < currentIndex) {

                    usedAmount += parseInt($(this).val()) || 0;

                }

            });

            // Remaining amount after current input
            let remainingAmount = totalAmount - (usedAmount + currentValue);

            if(remainingAmount < 0) {

                remainingAmount = 0;

            }

            // Set next input amount automatically
            let nextInput = inputs.eq(currentIndex + 1);

            if(nextInput.length) {

                nextInput.val(remainingAmount);

            }

            // Final total check
            let totalEntered = 0;

            inputs.each(function () {

                totalEntered += parseInt($(this).val()) || 0;

            });

            $('.cf_btn').prop('disabled', totalEntered > totalAmount);
        }

        $(document).on(
            'input keyup',
            'input[name="payment[amount][]"]',
            function () {

                let value = this.value;

                // Allow only digits and dot
                value = value.replace(/[^0-9.]/g, '');

                // Allow only one dot
                value = value.replace(/(\..*)\./g, '$1');

                this.value = value;

                calculateSplitAmount(this);

            }
        );

        $('input[name="confirmOrder"]').click(function(e) {
            e.preventDefault(); 

            // ## Finish Online Payment First Logic ##
            let invalidPayment = false;
            $(this).closest('.paymentTrRow').find('select[name="payment[payment_method][]"].required:visible').each(function () {

                let method = $(this).val();

                // Check only selected required methods
                if (
                    method == 'razarpay_pos_mancine' ||
                    method == 'PayU' ||
                    method == 'icici_pos_machine'
                ) {

                    let transactionId = $(this)
                        .closest('.row')
                        .find('input[name="payment[transaction_id][]"]');

                    if (
                        $.trim(transactionId.val()) == '' ||
                        !transactionId.prop('readonly')
                    ) {

                        invalidPayment = true;

                        return false; // break loop
                    }
                }
            });

            if (invalidPayment) {

                Swal.fire(
                    'Info',
                    'Complete all selected payments first.',
                    'warning'
                );

                return false;
            }

            let isRequired = false;
            $('.required').each(function(index, value) {
                let tagName = $(value).prop('tagName').toLowerCase();
                $(value).css({ border: '1px solid #ced4da' });
                if (tagName === 'input') {
                    if ($(value).val().trim() === '') {
                        isRequired = true;
                        $(value).css({ border: '1px solid red' });
                    }
                } else if (tagName === 'select') {
                    if ($(value).find('option:selected').val() === '') {
                        isRequired = true;
                        $(value).css({ border: '1px solid red' });
                    }
                }
            });

            if(isRequired){
                Swal.fire(
                    'Info',
                    'Fill all required fields.',
                    'warning'
                );

                return false;
            }

            // ## Pay Complete Amount ##
            let paymentTotal = 0;

            $('input[name="payment[amount][]"].required:visible').each(function () {

                paymentTotal += parseFloat($(this).val()) || 0;

            });

            if (Number(paymentTotal) !== Number(globalPayuAmount)) {

                Swal.fire(
                    'Info',
                    'Complete full payment amount to proceed.',
                    'warning'
                );

                return false;
            }

            

        });

        $('input[name="pushOrder"]').click(function(e) {
            e.preventDefault(); 
            let isRequired = false;
            $('.required').each(function(index, value) {
                let tagName = $(value).prop('tagName').toLowerCase();
                $(value).css({ border: '1px solid #ced4da' });
                if (tagName === 'input') {
                    if ($(value).val().trim() === '') {
                        isRequired = true;
                        $(value).css({ border: '1px solid red' });
                    }
                } else if (tagName === 'select') {
                    if ($(value).find('option:selected').val() === '') {
                        isRequired = true;
                        $(value).css({ border: '1px solid red' });
                    }
                }
            });
            if(isRequired){
                Swal.fire(
                    'Info',
                    'Fill all required fields.',
                    'warning'
                );

                return false;
            }
            
            // ALLOW PAGE REFRESH/NAVIGATION NOW
            window.paymentConfirmed = false;

            $('input, select').css({ border: '1px solid #ced4da' });
            var layout_id = $(this).attr('data-layout');
            // if(layout_id == 'product_medicine'){
            //     $("#medicineForm").trigger('submit');
            // }else if(layout_id == 'non_product_medicine'){
            //     $("#nonmedicineForm").trigger('submit');  
            // }else if(layout_id == 'patientServices'){
            //     $("#medicineForm").trigger('submit');
            // }else if(layout_id == 'serviceFormClinic'){
            //     $("#serviceFormClinic").trigger('submit');
            // }

            if (layout_id == 'product_medicine') {

                document.getElementById('medicineForm').submit();

            } else if (layout_id == 'non_product_medicine') {

                document.getElementById('nonmedicineForm').submit();

            } else if (layout_id == 'patientServices') {

                document.getElementById('medicineForm').submit();

            } else if (layout_id == 'serviceFormClinic') {

                document.getElementById('serviceFormClinic').submit();

            }

            setTimeout(function() {
                location.reload(); 
            }, 2000);
        });
    </script>
    <div class="modal fade" id="payuModal" tabindex="-1">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">PayU Payment</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body text-center">
                <div id="payuStatusMessage" class="alert alert-success d-none" role="alert">
                    <span class="success-icon">✅</span>
                    <span class="success-text">Payment Successful</span>
                </div>
            
                <div id="payuOptions">
                <button type="button" class="btn btn-primary mb-2" id="payuQrBtn">
                Pay via QR
                </button>
                <button type="button" class="btn btn-success mb-2" id="payuPhoneBtn">
                Pay via Phone Number
                </button> 
                <button type="button" class="btn btn-secondary mb-2" id="payuCancel" data-dismiss="modal" onclick="resetField(this)">Cancel</button>
                </div>
                <!-- QR Section -->
                <div id="payuQrSection" style="display:none;">
                    <div id="qrLoadingIndicator" style="display: none; text-align: center; padding: 20px;">
                        <div class="spinner-border text-primary" role="status">
                            <span class="sr-only">Loading...</span>
                        </div>
                        <p class="mt-2">Generating QR Code...</p>
                    </div> 
                <div class="scan-pay d-none"> 
                        <h6>Scan QR to Pay</h6>
                    </div>
                    <div>Payment in Progress <span id="countdown">180</span> seconds...</div>
                <!-- <img src="PAYU_QR_IMAGE_URL" width="200"> -->
                <img id="qrImage" width="220">
                <input type="hidden" id="transaction_id" name="transaction_id">
                </div>
                <!-- Phone Section -->
                <div id="payuPhoneSection" style="display:none;">
                <h6>Enter Phone Number</h6>
                <input type="text" id="payuPhone" class="form-control mb-2" placeholder="Enter Mobile Number"  oninput="this.value=this.value.replace(/[^0-9]/g,'');" maxlength="10">
                <button type="button" class="btn btn-success" id="sendPayuLink">
                Send Payment Link
                </button>
                </div>
            </div>
        </div>
    </div>
    </div>
    <script>
        $('#payuModal').on('keydown', function(e) {
            if (e.key === 'Enter' || e.keyCode === 13) {
                e.preventDefault();
                return false;
            }
        });
        $(document).on('change', '.payment_method', function () {
            let mode = $(this).attr('data-mode');
            let next_method = $(this).attr('data-next_method');
            let parent = $(this).attr('data-parent');
            let mode_parent = $(this).attr('data-mode_parent');
            
            if ($(this).val() === 'PayU') {
                var data_amount = $(this).attr('data-amount');
                amount = $(data_amount).val();

                if(amount <= 0){
                    Swal.fire("Warning", "Please enter valid amount", "warning");
                    return false;
                }

                $('#payuModal').modal({
                    backdrop: 'static',
                    keyboard: false
                });
                $('#payuModal').modal('show');
                resetPayUModal();

                // update data-* UI update
                let method = $(this).attr('data-method');
                let target = $(this).attr('data-target');
                let delButton = $(this).attr('data-delButton');

                // console.log('--------', 'mode:', mode, 'method:', method, 'target:', target, 'amount:', amount, 'delButton:', delButton);
                // $(mode).val('online').change();
                $(target).val('').attr('readonly', true);

                // pass to modal buttons
                $('#payuQrBtn').attr('data-mode', mode).attr('data-method', method).attr('data-target', target).attr('data-amount', data_amount).attr('data-delButton', delButton);
                $('#payuPhoneBtn').attr('data-mode', mode).attr('data-method', method).attr('data-target', target).attr('data-amount', data_amount).attr('data-delButton', delButton);
                $('#payuCancel').attr('data-method', method);
            }

            if($(this).val() === 'Cash') {
                $(parent).addClass('col-md-3').removeClass('col-md-2');
                $(mode_parent).addClass('col-md-3').removeClass('col-md-2');
                $(next_method).addClass('d-none');
                $(mode).val('offline').change();
                $(this).closest('.row').find('input[name="payment[transaction_id][]"]').removeClass('required');
            } else if($(this).val() === 'Other') {
                $(parent).removeClass('col-md-3').addClass('col-md-2');
                $(mode_parent).removeClass('col-md-3').addClass('col-md-2');
                $(next_method).removeClass('d-none');
                // $(mode).val('online').change();
                <?php if(is_franchise($branch_id)) { ?>
                $(this).closest('.row').find('input[name="payment[transaction_id][]"]').addClass('required');
                <?php } else { ?>
                $(this).closest('.row').find('input[name="payment[transaction_id][]"]').removeClass('required');
                <?php } ?>
            } else {
                $(parent).addClass('col-md-3').removeClass('col-md-2');
                $(mode_parent).addClass('col-md-3').removeClass('col-md-2');
                $(next_method).addClass('d-none');
                $(this).closest('.row').find('input[name="payment[transaction_id][]"]').addClass('required');
            }
        });
        // $('#payuModal').on('show.bs.modal', function () {
        //     $('#payuOptions').show();
        //     $('#payuQrSection, #payuPhoneSection').hide();
        // });
        function resetPayUModal() {
            $('#payuModal .btn-close, #payuModal .close').remove();
            $('#payuStatusMessage').addClass('d-none').text('');
            $('#payuOptions').show();
            $('#payuQrSection, #payuPhoneSection').hide();
        }
        function resetField(button) {

            let method = $(button).attr('data-method');

            // console.log('Cancel clicked, resetting method:', method);

            $(method).val('').trigger('change');

        }

        $('#payuQrBtn').on('click', function (e) {
            e.preventDefault();

            let totalAmount = parseInt(globalPayuAmount) || 0;
            // ## Pay Complete Amount ##
            let paymentTotal = 0;

            $('input[name="payment[amount][]"].required:visible').each(function () {

                paymentTotal += parseInt($(this).val()) || 0;

            });

            if(paymentTotal > totalAmount){
                Swal.fire("Warning", "Please enter amount equal to total payable amount", "warning");
                return false;
            }

            // UI changes
            $('#payuOptions').hide();
            $('#payuQrSection').show();

            // Disable button to avoid duplicate clicks
            $('#payuQrBtn').prop('disabled', true);

            // Show loading indicator
            $('#qrLoadingIndicator').show();
            $('#qrImage').hide(); // Hide QR image initially

            // get data-* values
            let mode = $(this).attr('data-mode');
            let method = $(this).attr('data-method');
            let target = $(this).attr('data-target');
            let data_amount = $(this).attr('data-amount');
            let delButton = $(this).attr('data-delButton');

            amount_to_pay = $(data_amount).val();

            if((payment_layout_id == 'patientServices') || (payment_layout_id == 'serviceFormClinic')){
                reference_type = 'service_order_fee';
            }else if(payment_layout_id == 'non_product_medicine'){
                reference_type = 'non_medicine_order_fee';
            }
            else if(payment_layout_id == 'product_medicine'){
                reference_type = 'medicine_order_fee';
            }

            $.ajax({
                url: "<?php echo base_url('V1/createdbqrpayupayment'); ?>",
                type: 'POST',
                contentType: 'application/json',
                // dataType: 'json',// Test -- Bypassed
                data: JSON.stringify({
                    uuid: UHID,
                // amount:1,
                    amount: amount_to_pay, // test amount
                // amount: payableAmount,
                    name: patientName,
                    phone: patientPhone,
                    branch: branch,
                    payment: paymentType,
                    referenceId: reference_id,
                    referenceType: reference_type
                }),
                success: function (res) {

                // console.log('QR Generation Response:', res);return;
                    // Hide loading indicator
                    $('#qrLoadingIndicator').hide();

                    if (res.status) {
                        $('.scan-pay').removeClass('d-none');
                        // Set QR Image and show it
                        $('#qrImage').attr('src', res.url).show();

                        // Store transaction ID
                        $('#transaction_id').val(res.transaction_id);
                        $('#payuModal .btn-close, #payuModal .close').remove();
                        $('#payu-loader').show();

                        // Prevent accidental refresh/close
                        window.paymentConfirmed = true;

                        // Let browser render loader before heavy work
                        setTimeout(function () {
                            // Start polling
                            startPayUPolling(res.transaction_id, mode, method, target, data_amount, delButton);
                        }, 50);

                        let timeLeft = 180;
                        const countdownEl = document.getElementById("countdown");
                        const timer = setInterval(() => {
                            timeLeft--;
                            countdownEl.textContent = timeLeft;
                            if (timeLeft <= 0) {
                                clearInterval(timer);
                                // optional action
                                // window.location.href = "success-page.php";
                            }
                        }, 1000);

                    } else {
                        alert(res.message || 'QR generation failed');
                        $('#payuQrBtn').prop('disabled', false);
                        $('#payuOptions').show();
                        $('#payuQrSection').hide();
                    }
                },
                error: function () {
                    // Hide loading indicator on error
                    $('#qrLoadingIndicator').hide();
                    
                    alert('Server error. Please try again.');
                    $('#payuQrBtn').prop('disabled', false);
                    $('#payuOptions').show();
                    $('#payuQrSection').hide();
                }
            });
        });


        $('#payuPhoneBtn').on('click', function (e) {
            e.preventDefault();

            let totalAmount = parseInt(globalPayuAmount) || 0;
            // ## Pay Complete Amount ##
            let paymentTotal = 0;

            $('input[name="payment[amount][]"].required:visible').each(function () {

                paymentTotal += parseInt($(this).val()) || 0;

            });

            if(paymentTotal > totalAmount){
                Swal.fire("Warning", "Please enter amount equal to total payable amount", "warning");
                return false;
            }

            //$('#payuPhoneBtn').on('click', function () {
            $('#payuOptions').hide();
            $('#payuPhoneSection').show();

            // get data-* values
            let mode = $(this).attr('data-mode');
            let method = $(this).attr('data-method');
            let target = $(this).attr('data-target');
            let data_amount = $(this).attr('data-amount');
            let delButton = $(this).attr('data-delButton');

            // pass to send buttons
            $('#sendPayuLink').attr('data-mode', mode).attr('data-method', method).attr('data-target', target).attr('data-amount', data_amount).attr('data-delButton', delButton);
        });
        /*
        $('#sendPayuLink').on('click', function () {
            let phone = $('#payuPhone').val();
            if (phone === '' || phone.length !== 10) {
                alert('Please enter a valid phone number');
                return;
            }

            // AJAX call to send PayU payment link
            $.ajax({
                url: 'send_payu_payment_link',
                type: 'POST',
                data: { phone: phone },
                success: function (response) {
                    alert('Payment link sent successfully');
                    $('#payuModal').modal('hide');
                }
            });
        });*/
        $('#sendPayuLink').on('click', function (e) {
            e.preventDefault();
            
            let phone = $('#payuPhone').val().trim();
            
            // Validate phone number (assuming Indian format)
            /* if (phone === '' || phone.length !== 10 || !/^\d{10}$/.test(phone)) {
                alert('Please enter a valid 10-digit phone number');
                return;
            }*/

            // get data-* values
            let mode = $(this).attr('data-mode');
            let method = $(this).attr('data-method');
            let target = $(this).attr('data-target');
            let data_amount = $(this).attr('data-amount');
            let delButton = $(this).attr('data-delButton');

            amount_to_pay = $(data_amount).val();

            if((payment_layout_id == 'patientServices') || (payment_layout_id == 'serviceFormClinic')){
                reference_type = 'service_order_fee';
            }else if(payment_layout_id == 'non_product_medicine'){
                reference_type = 'non_medicine_order_fee';
            }
            else if(payment_layout_id == 'product_medicine'){
                reference_type = 'medicine_order_fee';
            }
            
            // Disable button to prevent multiple clicks
            $(this).prop('disabled', true).text('Sending...');
            // Send payment link via WhatsApp
            $.ajax({
                url: "<?php echo base_url('V1/send_payu_whatsapp_link'); ?>",
                type: 'POST',
                contentType: 'application/json',
                // dataType: 'json',// Test -- Bypassed
                data: JSON.stringify({
                    phone: phone,
                    uuid: UHID,
                    amount: amount_to_pay,
                    name: patientName,
                    branch: branch,
                    payment: paymentType,
                    referenceId: reference_id,
                    referenceType: reference_type
                }),
                success: function (response) {
                    if (response.status) {
                        alert('Payment link sent successfully to ' + phone);
                        $('#payuModal').modal('hide');
                        
                        // Store transaction ID for polling
                        if (response.transaction_id) {
                            $('#transaction_id').val(response.transaction_id);
                            // Start polling for payment status
                            $('#payu-loader').show();
                            
                            // Prevent accidental refresh/close
                            window.paymentConfirmed = true;

                            // Let browser render loader before heavy work
                            setTimeout(function () {
                                startPayUPolling(response.transaction_id, mode, method, target, data_amount, delButton);
                            }, 50);
                        }
                    } else {
                        alert(response.message || 'Failed to send payment link');
                    }
                },
                error: function () {
                    alert('Server error. Please try again.');
                },
                complete: function () {
                    // Re-enable button
                    $('#sendPayuLink').prop('disabled', false).text('Send Payment Link');
                }
            });
        });
        $('#payuModal').on('click', function (e) {
            e.stopPropagation();
        });
    </script>
    <script>
        function showPayuSuccessMessage() {
            // Hide all sections
            $('#payuOptions, #payuQrSection, #payuPhoneSection').hide();

            // Show success message
            $('#payuStatusMessage')
                .removeClass('d-none alert-danger')
                .addClass('alert-success')
                .text('✅ Payment Successful')
                .fadeIn();

            // Auto close modal after 3 seconds (optional)
            setTimeout(function () {
            //    $('#payuModal').modal('hide');
            }, 3000);
        }

        function showPayuErrorMessage(msg = 'Payment Failed') {
            $('#payuOptions, #payuQrSection, #payuPhoneSection').hide();

            $('#payuStatusMessage')
                .removeClass('d-none alert-success')
                .addClass('alert-danger')
                .text('❌ ' + msg)
                .fadeIn();
        }

        function startPayUPolling(txnId, mode, method, target, data_amount, delButton) {
            let attempts = 0;
            let maxAttempts = 18; // 3 minutes
            let poll = setInterval(function () {
                attempts++;

                $.ajax({
                    url: "<?php echo base_url('V1/payu_qr_payment_status'); ?>",
                    type: "POST",
                    contentType: "application/json",
                    // dataType: 'json',// Test -- Bypassed
                    data: JSON.stringify({ transactionId: txnId  ,uuid: UHID,referenceId: reference_id,referenceType: reference_type}),
                    success: function (res) {

                        if (res.payment_status === 'SUCCESS') {
                            clearInterval(poll);

                            // input
                            $(target).val(txnId).prop('readonly', true);
                            $(data_amount).prop('readonly', true);
                            // select
                            $(mode).css({
                                'pointer-events': 'none',
                                'background-color': '#e9ecef'
                            });
                            $(method).css({
                                'pointer-events': 'none',
                                'background-color': '#e9ecef'
                            });
                            // button
                            $(delButton).prop('disabled', true);

                            // Prevent accidental refresh/close
                            window.paymentConfirmed = true;

                                //$('.transaxtion_id_payu').val(txnId);
                            //  $('.transaxtion_id_payu').val(res.bank_ref_num).prop('readonly', true);
                            // Hide all PayU related sections at once
                            //$('#payuOptions, #payuQrSection, #payuPhoneSection').addClass('d-none');
                            // Close modal safely
                            // $('#payuModal').modal('hide'); 
                            //alert('Payment Successful');
                            showPayuSuccessMessage();
                            $('#payu-loader').hide();
                            setTimeout(() => {
                                $('#payuModal').modal('hide');
                            }, 5000);
                            if ($("#check_payu_transaction").hasClass("d-block")) {
                                $("#check_payu_transaction")
                                    .removeClass("d-block")
                                    .addClass("d-none");
                            }
                        }
                        //FAILED
                        if (res.payment_status === 'FAILED') {
                            clearInterval(poll);
                            showPayuErrorMessage(msg = 'Payment Failed')
                        }
                        if (attempts >= maxAttempts) {
                            clearInterval(poll);
                            $('.order_payment_mode').each(function () {
                                const $mode   = $(this);
                                const $row    = $mode.closest('.row');
                                const $method = $row.find('.order_payment_method');
                                const $txn    = $row.find('.transaxtion_id_payu');
                            // lockAndSubmit($mode, 'online');
                        //      $mode.val('');    
                            // lockAndSubmit($method, 'PayU');
                            //    $method.val('');
                                
                            });
                            $('#payuModal').modal('hide');
                            $('#payu-loader').hide();
                            $("#check_payu_transaction").removeClass("d-none").addClass("d-block");
                            alert('Payment verification timeout.');
                        }
                    }
                });
            }, 10000);
        }
        function startPayUPollingchecktrans(txnId) {
            let attempts = 0;
            let maxAttempts = 1; 
            let poll = setInterval(function () {
                attempts++;
        
                $.ajax({
                    url: "<?php echo base_url('V1/payu_qr_payment_status'); ?>",
                    type: "POST",
                    contentType: "application/json",
                    data: JSON.stringify({ transactionId: txnId  ,uuid: UHID,referenceId: reference_id,referenceType: reference_type}),
                    success: function (res) {
        
                        if (res.payment_status === 'SUCCESS') {
                            clearInterval(poll);
                            //$('.transaxtion_id_payu').val(txnId);
                            $('.transaxtion_id_payu').val(res.bank_ref_num).prop('readonly', true);
                            // Hide all PayU related sections at once
                            //$('#payuOptions, #payuQrSection, #payuPhoneSection').addClass('d-none');
                            // Close modal safely
                            // $('#payuModal').modal('hide'); 
                            //alert('Payment Successful');
                            showPayuSuccessMessage();
                            $('#payu-loader').hide();
                            setTimeout(() => {
                                $('#payuModal').modal('hide');
                            }, 5000);
                            if ($("#check_payu_transaction").hasClass("d-block")) {
                                $("#check_payu_transaction")
                                    .removeClass("d-block")
                                    .addClass("d-none");
                            }
                        }
                        //FAILED
                        if (res.payment_status === 'FAILED') {
                            clearInterval(poll);
                            showPayuErrorMessage(msg = 'Payment Failed')
                        }
                        if (attempts >= maxAttempts) {
                            clearInterval(poll);
                            $('.order_payment_mode').each(function () {
                                const $mode   = $(this);
                                const $row    = $mode.closest('.row');
                                const $method = $row.find('.order_payment_method');
                                const $txn    = $row.find('.transaxtion_id_payu');
                            
                            });
                            $('#payuModal').modal('hide');
                            $('#payu-loader').hide();
                            $("#check_payu_transaction").removeClass("d-none").addClass("d-block");
                            //alert('Payment verification timeout. Please refresh.');
                        }
                    }
                });
            }, 100);
        }
        $(window).on('beforeunload', function () {
            clearInterval(poll);
        });
        function payuTransactionId(){
            
            const transactionId = $('#transaction_id').val();
            $('#payu-loader').show();
            if (transactionId) {
                // Let browser render loader before heavy work
                setTimeout(function () {
                        startPayUPolling(transactionId);
                }, 50);
                return
            }else{
                payuTransactionId123(); 
            }
            
        }
        function payuTransactionId123(){
                const refId   = window.reference_id ?? '';
                const refType = window.reference_type ?? '';
                const uhid    = window.UHID ?? '';
            
                if (!refId || !refType) return;
            
                $.ajax({
                    url: "<?php echo base_url('V1/checkPayuPayment'); ?>",
                    type: "POST",
                    dataType: "json",
                    data: {
                        reference_id: refId,
                        reference_type: refType,
                        uhid: uhid
                    }
                })
                .done(function (res) {
                    if (!(res.status && res.payment_status === 'success')) return;
                    // Loop through all payment rows
                    $('.order_payment_mode').each(function () {
            
                        const $mode   = $(this);
                        const $row    = $mode.closest('.row');
                        const $method = $row.find('.order_payment_method');
                        const $txn    = $row.find('.transaxtion_id_payu');
                        $mode.val('online').trigger('change');    
                        $method.val('PayU').trigger('change');
                        $('#payu-loader').show();
                            // Let browser render loader before heavy work
                        setTimeout(function () {
                                startPayUPollingchecktrans(res.transaction_id);
                        }, 50); 
                        
                    });
                })
                .fail(function () {
                    console.error('PayU payment check failed');
                });
        }
        <?php /*
        onload check PayU
        $(function () {

            const refId   = window.reference_id ?? '';
            const refType = window.reference_type ?? '';
            const uhid    = window.UHID ?? '';

            if (!refId || !refType) return;
            $.ajax({
                url: "<?php echo base_url('V1/checkPayuPayment'); ?>",
                type: "POST",
                dataType: "json",
                data: {
                    reference_id: refId,
                    reference_type: refType,
                    uhid: uhid
                }
            })
            .done(function (res) {

                if (!(res.status && res.payment_status === 'success')) return;

                // Loop through all payment rows
                $('.order_payment_mode').each(function () {

                    const $mode   = $(this);
                    const $row    = $mode.closest('.row');
                    const $method = $row.find('.order_payment_method');
                    const $txn    = $row.find('.transaxtion_id_payu');
                // lockAndSubmit($mode, 'online');
                    $mode.val('online').trigger('change');    
                // lockAndSubmit($method, 'PayU');
                    $method.val('PayU').trigger('change');
                    $("#check_payu_transaction").removeClass("d-none").addClass("d-block");
                    // $('#payu-loader').show();
                    // Let browser render loader before heavy work
                    // setTimeout(function () {
                    //       startPayUPolling(res.transaction_id);
                    // }, 50); 
                    
                });
            })
            .fail(function () {
                console.error('PayU payment check failed');
            });
        });
        //$(document).ready(function () {
        $(function () {

            const refId   = window.reference_id ?? '';
            const refType = window.reference_type ?? '';
            const uhid    = window.UHID ?? '';

            if (!refId || !refType) return;

            
            $.ajax({
                url: "<?php echo base_url('V1/checkPayuPayment'); ?>",
                type: "POST",
                dataType: "json",
                data: {
                    reference_id: refId,
                    reference_type: refType,
                    uhid: uhid
                }
            })
            .done(function (res) {

                if (!(res.status && res.payment_status === 'success')) return;

                // Loop through all payment rows
                $('.order_payment_mode').each(function () {

                    const $mode   = $(this);
                    const $row    = $mode.closest('.row');
                    const $method = $row.find('.order_payment_method');
                    const $txn    = $row.find('.transaxtion_id_payu');

                    
                // lockAndSubmit($mode, 'online');
                    $mode.val('online').trigger('change');    
                    
                // lockAndSubmit($method, 'PayU');
                    $method.val('PayU').trigger('change');
                    
                    $('#payu-loader').show();

                        // Let browser render loader before heavy work
                        setTimeout(function () {
                            startPayUPollingchecktrans(res.transaction_id);
                        }, 50);       
                    //$txn
                    //   .val(res.transaction_id)
                    //    .prop('readonly', true);
                    //   }, 50);    
                });
            })
            .fail(function () {
                console.error('PayU payment check failed');
            });

        

        });

        */ ?>

        <?php if(is_franchise($branch_id)) { ?>

        // ========================== SUCCESS payments auto show ===========================
        var razorpayPayments = [];

        var payuPayments = [];

        var iciciPayments = [];

        var payment_layout_id = "<?php echo $layout; ?>";

        function lockPaymentRow(
            modeSelector,
            methodSelector,
            txnSelector,
            rrSelector,
            paymentCardBrandSelector,
            paymentCardTypeSelector,
            paymentModeSelector,
            amountSelector,
            method,
            txnId,
            rrNumber,
            paymentCardBrand,
            paymentCardType,
            paymentMode,
            amount,
            deleteBtn
        ){

            $(modeSelector)
                .val('online')
                .css({
                    'pointer-events':'none',
                    'background-color':'#e9ecef'
                });

            let $method = $(methodSelector);

            /*
                add paid option if select was emptied
            */
            if(
                method
                &&
                $method.find(
                    'option[value="'+method+'"]'
                ).length === 0
            ){
                if(method == 'razarpay_pos_mancine'){
                    method_ = 'Razorpay Pos Machine';
                } else if(method == 'icici_pos_machine'){
                    method_ = 'ICICI Pos Machine';
                } else {
                    method_ = method;
                }
                $method.append(
                    '<option value="'+method+'">'
                        + method_ +
                    '</option>'
                );
            }

            $method
                .val(method)
                .css({
                    'pointer-events':'none',
                    'background-color':'#e9ecef'
                });

            $(txnSelector)
                .val(txnId)
                .prop('readonly',true);

            if(rrSelector){

                $(rrSelector)
                    .val(rrNumber || '');

            }
            if(paymentCardBrandSelector){

                $(paymentCardBrandSelector)
                    .val(paymentCardBrand || '');

            }
            if(paymentCardTypeSelector){

                $(paymentCardTypeSelector)
                    .val(paymentCardType || '');

            }
            if(paymentModeSelector){

                $(paymentModeSelector)
                    .val(paymentMode || '');

            }

            $(amountSelector)
                .val(amount)
                .prop('readonly',true);

            if(deleteBtn){

                $(deleteBtn)
                    .prop('disabled',true);

            }

        }

        $(document).ready(function(){

            var id= "<?php echo isset($appointment['id']) && $appointment['id'] ? $appointment['id'] : $patient['id']; ?>";

            if((payment_layout_id == 'patientServices') || (payment_layout_id == 'serviceFormClinic')){
                payment_type = 'service_order_fee';
            }else if(payment_layout_id == 'non_product_medicine'){
                payment_type = 'non_medicine_order_fee';
            }
            else if(payment_layout_id == 'product_medicine'){
                payment_type = 'medicine_order_fee';
            }

            var branch_id= "<?php echo isset($appointment['branch_id']) && $appointment['branch_id'] ? $appointment['branch_id'] : $patient['branch_id']; ?>";

            $.ajax({
                url: "<?php echo base_url('admin/ajaxdata/getDonePaymentStatus') ?>",
                type:'POST',
                dataType:'json',
                data:{
                    id: id,
                    payment_type: payment_type,
                    branch_id: branch_id
                },
                success:function(res){

                    if(!res.status){
                        return;
                    }

                    razorpayPayments =
                        res.razorpay || [];

                    payuPayments =
                        res.payu || [];

                    iciciPayments =
                        res.icici || [];

                    buildPaymentRows();

                }
            });
        });

        function buildPaymentRows(){

            var layout='<?= $layout ?>';

            let payloads=[];
            
            let icici_payloads=[];

            let allPayments=[];

            /*
                Normalize Razorpay
            */

            razorpayPayments.forEach(function(p){

                allPayments.push({

                    provider:'razorpay',

                    method:'razarpay_pos_mancine',

                    txnId:p.txnId,

                    rrNumber:p.rrNumber || '',

                    paymentCardBrand:p.paymentCardBrand || '',
                    
                    paymentCardType:p.paymentCardType || '',
                    
                    paymentMode:p.paymentMode || '',

                    amount:p.amount,

                    payload:p.payload

                });

            });

            /*
                Normalize PayU
            */

            payuPayments.forEach(function(p){

                allPayments.push({

                    provider:'payu',

                    method:'PayU',

                    txnId:p.transaction_id,

                    rrNumber:p.rrNumber || '',

                    paymentCardBrand:p.paymentCardBrand || '',
                    
                    paymentCardType:p.paymentCardType || '',
                    
                    paymentMode:p.paymentMode || '',

                    amount:p.amount,

                    payload:p.payu_payload

                });

            });

            /*
                Normalize ICICI
            */
            iciciPayments.forEach(function(p){

                allPayments.push({

                    provider: 'icici',

                    method: 'icici_pos_machine',

                    txnId: p.txnId,

                    requestId: p.requestId,

                    rrNumber: p.rrNumber || '',

                    paymentCardBrand: p.paymentCardBrand || '',

                    paymentCardType: '',

                    paymentMode: p.paymentMode || '',

                    amount: p.amount,

                    payload: p.payload

                });

            });

            if(!allPayments.length){

                return;

            }

            var rowMap=[

                {

                    mode:'#order_payment_mode_'+layout,
                    method:'#payment_method_'+layout,
                    txn:'#transaction_id_'+layout,
                    rr:'#rrNumber_'+layout,
                    paymentCardBrand:'#paymentCardBrand_'+layout,
                    paymentCardType:'#paymentCardType_'+layout,
                    paymentMode:'#paymentMode_'+layout,
                    amount:'#amount_'+layout,
                    deleteBtn:''

                },

                {

                    mode:'#order_payment_mode_1_'+layout,
                    method:'#payment_method_1_'+layout,
                    txn:'#transaction_id_1_'+layout,
                    rr:'#rrNumber_1_'+layout,
                    paymentCardBrand:'#paymentCardBrand_1_'+layout,
                    paymentCardType:'#paymentCardType_1_'+layout,
                    paymentMode:'#paymentMode_1_'+layout,
                    amount:'#amount_1_'+layout,
                    deleteBtn:'.deleteAddRow'

                },

                {

                    mode:'#order_payment_mode_2_'+layout,
                    method:'#payment_method_2_'+layout,
                    txn:'#transaction_id_2_'+layout,
                    rr:'#rrNumber_2_'+layout,
                    paymentCardBrand:'#paymentCardBrand_2_'+layout,
                    paymentCardType:'#paymentCardType_2_'+layout,
                    paymentMode:'#paymentMode_2_'+layout,
                    amount:'#amount_2_'+layout,
                    deleteBtn:'.deleteAddRow1'

                }

            ];

            allPayments.forEach(function(payment,index){

                if(index>2){

                    return;

                }

                if(index==1){

                    enableSplitRow('#addMorePaymentTr_'+layout);

                }

                if(index==2){

                    enableSplitRow('#addMorePaymentTr_'+layout);

                    enableSplitRow('#addMorePaymentTr_1_'+layout);

                }

                let row=rowMap[index];

                lockPaymentRow(

                    row.mode,
                    row.method,
                    row.txn,
                    row.rr,

                    row.paymentCardBrand,
                    row.paymentCardType,
                    row.paymentMode,

                    row.amount,

                    payment.method,
                    payment.txnId,
                    payment.rrNumber,

                    payment.paymentCardBrand,
                    payment.paymentCardType,
                    payment.paymentMode,

                    payment.amount,

                    row.deleteBtn
                );


                /*
                    payload rebuild -- razorpay payload
                */

                if(
                    payment.provider === 'razorpay'
                    &&
                    payment.payload
                ){

                    try{

                        payloads.push(

                            typeof payment.payload==='string'
                                ? JSON.parse(payment.payload)
                                : payment.payload

                        );

                    }
                    catch(e){

                        console.log(
                            'payload parse failed'
                        );

                    }

                }

                /*
                    payload rebuild -- icici payload
                */

                if(
                    payment.provider === 'icici'
                    &&
                    payment.payload
                ){

                    try{

                        icici_payloads.push(

                            typeof payment.payload==='string'
                                ? JSON.parse(payment.payload)
                                : payment.payload

                        );

                    }
                    catch(e){

                        console.log(
                            'icici payload parse failed'
                        );

                    }

                }

            });

            $("#payment_payload_"+layout)
                .val(
                    JSON.stringify(payloads)
                );

            $("#icici_payment_payload_"+layout)
                .val(
                    JSON.stringify(icici_payloads)
                );

        }

        function enableSplitRow(selector) {

            $(selector)
                .removeClass('d-none');
                // .addClass('d-flex');

            $(selector)
                .find(`
                    select:not([name="payment[other_method][]"]),
                    input:not(
                        [name="payment[rrNumber][]"],
                        [name="payment[paymentCardBrand][]"],
                        [name="payment[paymentCardType][]"],
                        [name="payment[paymentMode][]"]
                    )
                `).addClass('required');

            if(selector == '#addMorePaymentTr_1_'+'<?= $layout ?>') {

                $('.addMorePaymentMedicine').hide();

            }

        }

        <?php } ?>

        $(document).ready(function() {
            $('.payment_method').html('<option value="">--Select--</option>');

            $('#cancel-payment').on('click', function() {
                if(paymentCheckInterval) {
                    clearInterval(paymentCheckInterval);
                    paymentCheckInterval = null;
                }
                $('.countdownModal').modal('hide');
                $('#' + button).prop('disabled', false).html(`<i class="fa fa-qrcode"></i> Collect Payment`);
                if (!wasDelButtonDisabled) {
                    $(delButton).prop('disabled', false);
                }
            });
        });

        $(document).on('change', '.payment__mode', async function () {

            let layout_id = "<?= $layout ?>";
            if (layout_id == 'product_medicine' || layout_id == 'non_product_medicine') {

                console.log('awaiting...');
                const stockOk = await checkMedicine();
                console.log('await completed');

                if (!stockOk) {
                    $(this).val("");
                    return;
                }
            } 


            // This code will execute ONLY after the above
            // WebSocket/API + AJAX + Swal processing is finished.

            let mode = $(this).val();

            let parent      = $(this).attr('data-parent');
            let method      = $(this).attr('data-method');
            let button      = $(this).attr('data-button');
            let method_div  = $(this).attr('data-method_div');
            let next_method = $(this).attr('data-next_method');
            let target      = $(this).attr('data-target');

            let html = '<option value="">--Select--</option>';

            if (mode == 'offline') {

                html += '<option value="Cash">Cash</option>';

                $(parent).addClass('col-md-3').removeClass('col-md-2');
                $(method_div).addClass('col-md-3').removeClass('col-md-2');
                $(next_method).addClass('d-none');
                $(button).addClass('d-none');

                // NO trigger here
                $(method).html(html).val('Cash');

                $(target)
                    .val('')
                    .prop('readonly', true)
                    .removeClass('required');

            }
            else if (mode == 'online') {

                html += `
                    <?php if($machine_count > 0){ ?>
                    <option value="razarpay_pos_mancine">
                        Razorpay Pos Machine
                    </option>
                    <?php } if($ic_machine_count > 0){ ?>
                    <option value="icici_pos_machine">
                        ICICI Pos Machine
                    </option>
                    <?php } if(is_franchise($branch_id)) { ?>

                    <option value="PayU">PayU</option>
                    <?php } ?>
                    <option value="Other">Other</option>
                `;

                $(method).html(html);

                $(target)
                    .val('')
                    .removeAttr('readonly');
            }

        });

    </script>

    <?php }  ?>
</td>
