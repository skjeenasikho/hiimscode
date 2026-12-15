<div class="hidden_form">
    <style>
        .progress-bar {
            transition: width 1s linear;
        }

        .modal-backdrop {
            pointer-events: none !important;
            /* Prevents any interaction with the backdrop */
        }
    </style>
    <div class="card">
        <div class="card-body">
            <h5 class="font-20 mt-15 mb-1">Appointment Receipt Details</h5>
            <?php
            if ($machine_history) {
                $is_picture = json_decode($payment_receipt, true);
                if (isset($is_picture['data']) && is_array($is_picture['data'])) {
                    if (isset($is_picture['data']['razarpay_receipt']) && !empty($is_picture['data']['razarpay_receipt'])) {
                        $razarpay_receipt = base_url('/') . 'public/uploads/razarpay_receipt/' . $is_picture['data']['razarpay_receipt'];
                    } else {
                        $razarpay_receipt = '';
                    }

                    $order_id         = 'yes';
                } else {
                    $order_id         = 'no';
                }
            ?>
                <div class="float-right">
                    <a href="javascript:;" class="btn btn-info get_payment_history" data-orderid="<?php echo $order_id; ?>" data-razarpay_receipt="<?php echo $razarpay_receipt; ?>" data-amount="<?php echo $machine_history->amount; ?>" data-branch_id="<?php echo $appointment['branch_id']; ?>" data-p2pRequestId="<?php echo $machine_history->p2pRequestId; ?>"> Razapay Payment History</a>
                </div>
            <?php } ?>
            <?php

            $this->CI->load->model('Doctor_model');
            $DoctorArr = $this->CI->Doctor_model->get_doctor($appointment['doctor_id']);
            echo "<br>";
            echo $DoctorArr['name'] . " Fee ₹" . $appointment['doctor_fee'];
            echo "<br>";
            if (isset($_GET['fileCharges'])) {
                echo "File Charges Fee ₹" . PANELFILECHARGES;
                echo '<br>';
                echo "Total Fee ₹" . ($appointment['doctor_fee'] + PANELFILECHARGES);
            }
            echo "<br>";
            echo " Token Number: " . $appointment['token'];
            echo applyAndDiscountOnConsultant(['appointment' => $appointment]);
            $this->CI->load->model('Payment_model');
            $appPaymentArr = $this->CI->Payment_model->get_today_appointment_payment($appointment['id']);
            if ((!empty($appPaymentArr) || $appointment['doctor_fee'] == 0) && !isset($_GET['fileCharges'])) {
                $this->CI->load->model('Registration_model');
                //$appPatientArr = $this->CI->Registration_model->get_patient_registration($appointment['patient_id']); 
                $appPatientArr = $this->CI->Registration_model->getPatientPrescriptionPad($appointment['patient_id']);
                $this->CI->load->model('Branch_model');
                //$getBranchData = $this->CI->Branch_model->get_branch($appPatientArr['branch_id']);
                $getBranchData = $this->CI->Branch_model->get_branch($appointment['branch_id']);
                if ($getBranchData['is_franchise'] == 'yes') {
                    $branchArr = $this->Branch_model->get_branch(FRANCHISE_CONSULTATION_BRANCH);
                } else {
                    $branchArr = $getBranchData;
                }
            ?>
                <br><br>
                <?php

                    $payment_json = json_decode($appPaymentArr['payment'], true);

                    if(!empty($payment_json) && isset($payment_json['payment_method'])){

                        $output = [];

                        foreach($payment_json['payment_method'] as $i => $method){

                            if(empty($method)){
                                continue;
                            }

                            $txnId    = $payment_json['transaction_id'][$i] ?? '';
                            $rrNumber = $payment_json['rrNumber'][$i] ?? '';
                            $other    = $payment_json['other_method'][$i] ?? '';
                            $amount   = $payment_json['amount'][$i] ?? '';

                            $line = "<strong>{$method}</strong>";

                            // Other
                            if($method == 'Other'){

                                if(!empty($other)){
                                    $line .= ' - '.$other;
                                }

                                if(!empty($txnId)){
                                    $line .= ' - '.$txnId;
                                }
                            }

                            // Razorpay POS
                            elseif($method == 'razarpay_pos_mancine'){

                                $line = "<strong>Razorpay POS</strong>";

                                if(!empty($txnId)){
                                    $line .= ' - '.$txnId;
                                }

                                if(!empty($rrNumber)){
                                    $line .= ' - RRN: '.$rrNumber;
                                }
                            }

                            // ICICI POS
                            elseif($method == 'icici_pos_machine'){

                                $line = "<strong>ICICI POS</strong>";

                                if(!empty($txnId)){
                                    $line .= ' - '.$txnId;
                                }

                                if(!empty($rrNumber)){
                                    $line .= ' - RRN: '.$rrNumber;
                                }
                            }

                            // PayU
                            elseif($method == 'PayU'){

                                if(!empty($txnId)){
                                    $line .= ' - '.$txnId;
                                }
                            }

                            // Cash / Card / Offline
                            else{

                                if(!empty($txnId)){
                                    $line .= ' - '.$txnId;
                                }
                            }

                            // Amount
                            if($amount !== ''){
                                $line .= ' - <strong>₹'.$amount.'</strong>';
                            }

                            $output[] = $line;
                        }

                        echo !empty($output)
                            ? implode('<br>', $output)
                            : 'Transaction ID: N/A';
                    }
                    else{

                        echo !empty($appPaymentArr['transaction_id'])
                            ? 'Transaction ID: '.$appPaymentArr['transaction_id']
                            : 'Transaction ID: N/A';
                    }
                ?>
                <br><br>
                Transaction Date: <?php echo $appPaymentArr['transaction_date']; ?>
                <br><br>
                <div id="printAppInvoice" style="display:none;">
                    <?php include('appointment_invoice.php'); ?>
                </div>
                <div id="printPrescriptionPads" style="display:none;">
                    <?php include('prescription_pad.php'); ?>
                </div>
                <?php if ($appointment['doctor_fee'] > 0) { ?>
                    <button onclick="printDiv('printAppInvoice')" id="app_print_btn" class="btn btn-info"><i class="fa fa-print"></i> Print Invoice</button>
                <?php } ?>
                <button onclick="printDiv('printPrescriptionPads')" id="app_print_btn" class="btn btn-info"><i class="fa fa-print"></i> Print Prescription Pads</button>
                <a href="<?php echo site_url('clinic/registration'); ?>" class="btn btn-info"><i class="fa fa-user"></i> New Registration</a>
            <?php } else { ?>
                <?php echo form_open_multipart('clinic/registration/add_reciept_detail/' . $appointment['id'], array("class" => "form-horizontal", "id" => "add_reciept_detail"));

                if (
                    isset(_allSession('voucherDetails')['type'])
                    && in_array(_allSession('voucherDetails')['type'], ['opd_consultation'])
                ) {
                    include APPPATH . 'views/voucher/applyVoucher.php';
                } else {

                    if (isset($_GET['fileCharges'])) {
                        echo "<input type='hidden' name='fileCharge' value='{$_GET['fileCharges']}' />";
                    }

                    $layout = 'consultancy_fee';

                ?>

                    <!-- Payment Split Row  -->
                    <div class="card border-0 shadow-none mb-0">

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
                                                <option value="razarpay_pos_mancine">Razarpay Pos Machine</option> 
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
                                        </select>
                                    </div>

                                    <div class="col-md-3">
                                        <label>Amount <span class='text-danger'>*</span></label>
                                        <input type="text" name="payment[amount][]"  id="amount_<?php echo $layout; ?>"  value="<?= $appointment['doctor_fee'] ?>" class="form-control required amountFirstHalf">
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
                                                <option value="razarpay_pos_mancine">Razarpay Pos Machine</option> 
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
                                                <option value="razarpay_pos_mancine">Razarpay Pos Machine</option> 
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

                    <div class="row my-3">

                        <input type="hidden" name="reference_id" value="<?= $appointment['id'] ?>">
                        <input type="hidden" name="reference_type" value="<?= $layout ?>">

                        <div class="col-md-6">
                            <label>Remark</label>
                            <input type="text" name="remark"  id="remark"  value="" class="form-control">
                            <input type="hidden" id="payment_payload" name="payment_payload" value=""  />
                            <input type="hidden" id="icici_payment_payload" name="icici_payment_payload" value=""  />
                            <?php crsfToken(); ?>
                        </div>
                        <div class="col-md-6 d-flex flex-column" style="gap: 8px;">
                            <?php 
                                if(!in_array(_allSession('voucherDetails')['type'], ['opd_consultation'] ) )
                                {
                                    include APPPATH . 'views/voucher/applyVoucher.php';
                                }
                            ?>
                        </div>

                        <?php /*
                        <div class="col-md-6  mt-20">
                            <div class="form-group mt-20">
                                <label for="payment_mode" class="col-md-8 control-label">Mode of Payment</label>
                                <div class="col-md-10">
                                    <select name="payment_mode" id="appointment_payment_mode" class="form-control" required>
                                        <option value="">--Select--</option>
                                        <option value="online">Online</option>
                                        <option value="offline">Offline(Cash)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group" id="appointment_transaction_id">
                                <label for="transaction_id" class="col-md-8 control-label">Transation ID </label>
                                <div class="col-md-10">
                                    <input type="text" name="transaction_id" id="transaction_id" value="" class="form-control" required>
                                </div>
                            </div>
                            <div class="form-group" id="online_payment_method">
                                <label for="payment_method" class="col-md-8 control-label">Payment Method</label>
                                <div class="col-md-10">
                                    <select name="payment_method" id="payment_method" class="form-control" required>
                                        <option value="">--Select--</option>
                                        <?php if ($machine_count > 0) { ?>
                                            <option value="razarpay_pos_mancine">Razarpay Pos Machine</option>
                                        <?php } ?>
                                        <option value="Paytm">Paytm</option>
                                        <option value="Google Pay">Google Pay</option>
                                        <option value="PayU">PayU</option>
                                        <option value="Phone Pay">Phone Pay</option>
                                        <option value="Netbanking">Netbanking </option>
                                        <option value="Bank Transfer">Bank Transfer</option>
                                        <option value="Debit cards">Debit cards</option>
                                        <option value="Credit Cards">Credit Cards</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6  mt-20">
                            <div class="form-group">
                                <label for="remark" class="col-md-8 control-label mt-20">Remark</label>
                                <div class="col-md-10 mt-1">
                                    <textarea name="remark" class="form-control" id="remark" rows="5"></textarea>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="col-md-10 mt-1">
                                    <?php
                                    if (!in_array(_allSession('voucherDetails')['type'], ['opd_consultation'])) {
                                        include APPPATH . 'views/voucher/applyVoucher.php';
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                    <?php */ } ?>
                    </div>
                    <div class="form-group" id="save-btn">
                        <button type="submit" class="btn btn-success cf_btn" id="save">Save</button>
                    </div>
                    <?php echo form_close(); ?>
                    <!--End of Form to save data//-->
                <?php } ?>
        </div>
    </div>

    <?php
    $this->CI->load->model('Registration_model');
    $patient = $this->CI->Registration_model->get_patient_registration($appointment['patient_id']);
    $payableAmount = $appointment['doctor_fee'];
    ?>
    <div id="countdownModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="countdownModal" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Payment Status</h4>
                </div>
                <div class="modal-body">
                    <p>Payment is in process. Following is the time <span id="countdownTimer">2:50 min</span> remaining to complete.</p>
                    <div class="progress">
                        <div
                            id="progressBar"
                            class="progress-bar progress-bar-success"
                            role="progressbar"
                            style="width: 0%;">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--JQuery-->
    <div class="modal fade" id="paymentHistoryModal" tabindex="-1" role="dialog" aria-labelledby="paymentHistoryModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Payment History</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="payment_response">
                    <div class="d-flex justify-content-center align-items-center flex-column">
                        <div class="spinner-border" role="status">
                            <span class="visually-hidden"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> -->
    <?php
    $CI = &get_instance();
    $CI->load->model('Branch_model');

    $branchName = '';
    if (!empty($patient['branch_id'])) {
        $branch = $CI->Branch_model->get_branch($patient['branch_id']);
        if (!empty($branch)) {
            $branchName = $branch['name'];
        }
    }
    $CI = &get_instance();
    $group_id = $CI->session->userdata('group_id');
    $paymentTypeMap = [
        5 => 'medicine_order_fee',
        7 => 'service_order_fee',
        8 => 'consultancy_fee',
    ];
    $paymentType = isset($paymentTypeMap[$group_id]) ? $paymentTypeMap[$group_id] : '';
    ?>
    <script>
        var UHID = "<?php echo $patient['uhid']; ?>";
        var patientName = "<?php echo addslashes($patient['patient']); ?>";
        var patientPhone = "<?php echo $patient['contact_number']; ?>";
        var payableAmount = "<?php echo $payableAmount; ?>";
        var branch = "<?php echo $branchName; ?>";
        var paymentType = "<?php echo $paymentType; ?>";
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
                        <input type="hidden" id="qr_transaction_id" name="transaction_id">
                    </div>
                    <!-- Phone Section -->
                    <div id="payuPhoneSection" style="display:none;">
                        <h6>Enter Phone Number</h6>
                        <input type="text" id="payuPhone" class="form-control mb-2" oninput="this.value=this.value.replace(/[^0-9]/g,'');" maxlength="10" placeholder="Enter Mobile Number">
                        <button type="button" class="btn btn-success" id="sendPayuLink">
                            Send Payment Link
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--<div id="payu-loader" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(255,255,255,0.8); z-index:9999; text-align:center;">-->
    <!--    <div style="margin-top:20%;">-->
    <!--        Processing , please wait...-->
    <!--    </div>-->
    <!--</div>-->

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
        font-size:14px;
    ">
            Payment is in progress. Please wait—do not refresh the page...
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
            }
            else if($(this).val() === 'Other') {
                $(parent).removeClass('col-md-3').addClass('col-md-2');
                $(mode_parent).removeClass('col-md-3').addClass('col-md-2');
                $(next_method).removeClass('d-none');
                // $(mode).val('online').change();
                $(this).closest('.row').find('input[name="payment[transaction_id][]"]').addClass('required');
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
        $('#payuQrBtn').on('click', function(e) {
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

            var reference_id          	= "<?php echo $appointment['id']; ?>";
            var reference_type          = "consultancy_fee";
            // amount: globalPayuAmount, // test amount
            $.ajax({
                url: "<?php echo base_url('V1/createdbqrpayupayment'); ?>",
                type: 'POST',
                contentType: 'application/json',
                // dataType: 'json',// Test -- Bypassed
                data: JSON.stringify({
                    uuid: UHID,
                    // amount: payableAmount,
                    amount: amount_to_pay,
                    //amount: 2,
                    name: patientName,
                    phone: patientPhone,
                    branch: branch,
                    payment: paymentType,
                    referenceId: reference_id,
                    referenceType: reference_type
                }),
                success: function(res) {
                    // Hide loading indicator
                    $('#qrLoadingIndicator').hide();

                    if (res.status) {
                        $('.scan-pay').removeClass('d-none');
                        // Set QR Image and show it
                        $('#qrImage').attr('src', res.url).show();

                        // Store transaction ID
                        $('#qr_transaction_id').val(res.transaction_id);
                        $('#payuModal .btn-close, #payuModal .close').remove();
                        $('#payu-loader').show();

                        // Prevent accidental refresh/close
                        window.paymentConfirmed = true;

                        // Let browser render loader before heavy work
                        setTimeout(function() {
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
                error: function() {
                    // Hide loading indicator on error
                    $('#qrLoadingIndicator').hide();

                    alert('Server error. Please try again.');
                    $('#payuQrBtn').prop('disabled', false);
                    $('#payuOptions').show();
                    $('#payuQrSection').hide();
                }
            });
        });

        $('#payuPhoneBtn').on('click', function(e) {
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
        $('#sendPayuLink').on('click', function(e) {
            e.preventDefault();

            let phone = $('#payuPhone').val().trim();
            var reference_id = "<?php echo $appointment['id']; ?>";
            var reference_type = "registration";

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

            var reference_type          = "consultancy_fee";

            // Disable button to prevent multiple clicks
            $(this).prop('disabled', true).text('Sending...');
            // Send payment link via WhatsApp
            //amount: globalPayuAmount,
            $.ajax({
                url: "<?php echo base_url('V1/send_payu_whatsapp_link'); ?>",
                type: 'POST',
                contentType: 'application/json',
                // dataType: 'json',// Test -- Bypassed
                data: JSON.stringify({
                    phone: phone,
                    uuid: UHID,
                    // amount: payableAmount,
                    amount: amount_to_pay,
                    //amount: 2,
                    name: patientName,
                    branch: branch,
                    payment: paymentType,
                    referenceId: reference_id,
                    referenceType: reference_type
                }),
                success: function(response) {
                    if (response.status) {
                        alert('Payment link sent successfully to ' + phone);
                        $('#payuModal').modal('hide');
                        $('#payuModal').modal({
                            backdrop: true, // allow outside click
                            keyboard: true // allow ESC key
                        });
                        // Store transaction ID for polling
                        if (response.transaction_id) {
                            $('#qr_transaction_id').val(response.transaction_id);
                            // Start polling for payment status
                            // Show loader FIRST
                            $('#payu-loader').show();

                            // Prevent accidental refresh/close
                            window.paymentConfirmed = true;

                            // Let browser render loader before heavy work
                            setTimeout(function() {
                                startPayUPolling(response.transaction_id, mode, method, target, data_amount, delButton);
                            }, 50);
                        }
                    } else {
                        alert(response.message || 'Failed to send payment link');
                    }
                },
                error: function() {
                    alert('Server error. Please try again.');
                },
                complete: function() {
                    // Re-enable button
                    $('#sendPayuLink').prop('disabled', false).text('Send Payment Link');
                }
            });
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
            setTimeout(function() {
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
            let poll = setInterval(function() {
                attempts++;
                var reference_id = "<?php echo $appointment['id']; ?>";
                var reference_type = "registration";

                $.ajax({
                    url: "<?php echo base_url('V1/payu_qr_payment_status'); ?>",
                    type: "POST",
                    contentType: "application/json",
                    // dataType: 'json',// Test -- Bypassed
                    data: JSON.stringify({
                        transactionId: txnId,
                        uuid: UHID,
                        referenceId: reference_id,
                        referenceType: reference_type
                    }),
                    success: function(res) {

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

                            // $('#appointment_payment_mode')
                            //     .val('online')
                            //     .trigger('change')
                            //     .prop('disabled', true);

                            // Hidden field to submit value
                            // if (!$('#appointment_payment_mode_hidden').length) {
                            //     $('<input>', {
                            //         type: 'hidden',
                            //         id: 'appointment_payment_mode_hidden',
                            //         name: 'appointment_payment_mode',
                            //         value: 'online'
                            //     }).appendTo('form');
                            // }

                            // Payment Method → PayU
                            // $('#payment_method')
                            //     .val('PayU')
                            //     .trigger('change')
                            //     .prop('disabled', true);

                            // Hidden field to submit value
                            // if (!$('#payment_method_hidden').length) {
                            //     $('<input>', {
                            //         type: 'hidden',
                            //         id: 'payment_method_hidden',
                            //         name: 'payment_method',
                            //         value: 'PayU'
                            //     }).appendTo('form');
                            // }
                            // $('.transaxtion_id_payu').val(res.bank_ref_num).prop('readonly', true);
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
                            $('#payuModal').modal('hide');
                            $('#payu-loader').hide();
                            // $('#payment_method').val('');
                            //$('#appointment_payment_mode').val('');
                            $("#check_payu_transaction").removeClass("d-none").addClass("d-block");
                            alert('Payment verification timeout. Please refresh.');
                        }
                    }
                });
            }, 10000);
        }

        function startPayUPollingchecktrans(txnId) {
            let attempts = 0;
            let maxAttempts = 1; // 3 minutes
            let poll = setInterval(function() {
                attempts++;
                var reference_id = "<?php echo $appointment['id']; ?>";
                var reference_type = "registration";

                $.ajax({
                    url: "<?php echo base_url('V1/payu_qr_payment_status'); ?>",
                    type: "POST",
                    contentType: "application/json",
                    data: JSON.stringify({
                        transactionId: txnId,
                        uuid: UHID,
                        referenceId: reference_id,
                        referenceType: reference_type
                    }),
                    success: function(res) {

                        if (res.payment_status === 'SUCCESS') {
                            clearInterval(poll);


                            $('#appointment_payment_mode')
                                .val('online')
                                .trigger('change')
                                .prop('disabled', true);

                            // Hidden field to submit value
                            if (!$('#appointment_payment_mode_hidden').length) {
                                $('<input>', {
                                    type: 'hidden',
                                    id: 'appointment_payment_mode_hidden',
                                    name: 'appointment_payment_mode',
                                    value: 'online'
                                }).appendTo('form');
                            }

                            // Payment Method → PayU
                            $('#payment_method')
                                .val('PayU')
                                .trigger('change')
                                .prop('disabled', true);

                            // Hidden field to submit value
                            if (!$('#payment_method_hidden').length) {
                                $('<input>', {
                                    type: 'hidden',
                                    id: 'payment_method_hidden',
                                    name: 'payment_method',
                                    value: 'PayU'
                                }).appendTo('form');
                            }
                            $('.transaxtion_id_payu').val(res.bank_ref_num).prop('readonly', true);
                            // Hide all PayU related sections at once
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
                            $('#payuModal').modal('hide');
                            $('#payu-loader').hide();
                            $("#check_payu_transaction").removeClass("d-none").addClass("d-block");
                            // alert('Payment verification timeout. Please refresh.');
                        }
                    }
                });
            }, 100);
        }
        $(window).on('beforeunload', function() {
            clearInterval(poll);
        });

        function payuTransactionId() {
            const transactionId = $('#qr_transaction_id').val();
            $('#payu-loader').show();
            // Let browser render loader before heavy work
            if (transactionId) {
                setTimeout(function() {
                    startPayUPolling(transactionId);
                }, 50);
                return;
            } else {
                payuTransactionId123(); // ✅ call the second function
            }

        }

        function payuTransactionId123() {
            const refId = "<?php echo $appointment['id']; ?>";
            const refType = "registration";
            const uhid = UHID;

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
                .done(function(res) {
                    if (!(res.status && res.payment_status === 'success')) return;
                    // Loop through all payment rows
                    $('#payu-loader').show();
                    // Let browser render loader before heavy work
                    setTimeout(function() {
                        startPayUPollingchecktrans(res.transaction_id);
                    }, 50);
                })
                .fail(function() {
                    console.error('PayU payment check failed');
                });
        }
        <?php /* if (empty($appPaymentArr['transaction_id'])) { ?>
            $(document).ready(function() {

                const reference_id = "<?php echo $appointment['id']; ?>";
                const reference_type = "registration";
                const uhid = UHID;

                $.ajax({
                    url: "<?php echo base_url('V1/checkPayuPayment'); ?>",
                    type: "POST",
                    dataType: "json",
                    data: {
                        reference_id: reference_id,
                        reference_type: reference_type,
                        uhid: uhid
                    },
                    success: function(res) {
                        if (res.status === true && res.payment_status === 'success') {

                            // Mode of Payment → Online
                            $('#appointment_payment_mode')
                                .val('online')
                                .trigger('change')
                                .prop('disabled', true);

                            // Hidden field to submit value
                            if (!$('#appointment_payment_mode_hidden').length) {
                                $('<input>', {
                                    type: 'hidden',
                                    id: 'appointment_payment_mode_hidden',
                                    name: 'appointment_payment_mode',
                                    value: 'online'
                                }).appendTo('form');
                            }

                            // Payment Method → PayU
                            $('#payment_method')
                                .val('PayU')
                                .trigger('change')
                                .prop('disabled', true);

                            // Hidden field to submit value
                            if (!$('#payment_method_hidden').length) {
                                $('<input>', {
                                    type: 'hidden',
                                    id: 'payment_method_hidden',
                                    name: 'payment_method',
                                    value: 'PayU'
                                }).appendTo('form');
                            }
                            $('#payu-loader').show();

                            // Let browser render loader before heavy work
                            setTimeout(function() {
                                startPayUPollingchecktrans(res.transaction_id);
                            }, 50);
                        }
                    }
                });

            });
        <?php } */ ?>
    </script>
    <!--JQuery-->
    <script type="text/javascript">
        function printDiv(appInvoice) {
            var printContents = document.getElementById(appInvoice).innerHTML;
            var originalContents = document.body.innerHTML;
            document.body.innerHTML = printContents;
            window.print();
            document.body.innerHTML = originalContents;
        }

        $(document).delegate('.get_payment_history', "click", function() {
            $('#paymentHistoryModal').modal({
                backdrop: 'static',
                keyboard: false
            });
        });

        $(document).on('click', '.retry-button', function() {
            $("#appointment_payment_mode").val('online').change();
            $("#payment_method").val('razarpay_pos_mancine').change();
            $('#paymentHistoryModal').modal('hide');
            var val = 'razarpay_pos_mancine';
            $("#appointment_payment_mode").val('online').change();
            $("#save").hide();
            var amount = "<?php echo $appointment['doctor_fee']; ?>";
            var branch_id = "<?php echo $appointment['branch_id']; ?>";
            var uhid = "<?php echo $appointment['uhid']; ?>";
            var contact_number = "<?php echo $patient['contact_number']; ?>";
            var appointment_id = "<?php echo $appointment['id']; ?>";
            var payment_type = "consultancy_fee";
            $.ajax({
                url: "<?php echo base_url('admin/ajaxdata/generate_pos_manchine_service_request') ?>",
                type: "post",
                //dataType: "json",
                data: {
                    'payment_method': val,
                    "ci_csrf_token": "",
                    "amount": amount,
                    "branch_id": branch_id,
                    "uhid": uhid,
                    "contact_number": contact_number,
                    "appointment_id": appointment_id,
                    'payment_type': payment_type
                },
                success: function(response) {

                    //console.log('response',response);
                    if (response.error) {
                        Swal.fire({
                            title: "Payment Request Failed",
                            text: response.error,
                            icon: "error"
                        })
                    } else if (response.success) {

                        let p2pRequestId = response.p2pRequestId;

                        let paymentCheckInterval = setInterval(function() {
                            // Use the promise and handle success and failure
                            check_pos_manchine_payment_status(p2pRequestId, val, amount, branch_id, appointment_id, payment_type)
                                .then(function(responsedata) {

                                    if (typeof responsedata === 'string') {
                                        var jsonResponse = JSON.parse(responsedata);
                                        if (jsonResponse) {
                                            let resultInfo = jsonResponse.status;
                                            let txnId = jsonResponse.txnId;
                                            let abstractPaymentStatus = jsonResponse.abstractPaymentStatus;

                                            if (abstractPaymentStatus === 'SUCCESS') {
                                                // Cancel the interval when payment is successful
                                                clearInterval(paymentCheckInterval);

                                                $('#countdownModal').modal('hide');
                                                $("#transaction_id").val(txnId);
                                                $("#payment_payload").val(responsedata);
                                                Swal.fire({
                                                    title: "Payment successfully captured.",
                                                    text: '',
                                                    icon: "success",
                                                    timer: 5000, // 5 seconds
                                                    timerProgressBar: true, // Show progress bar for the timer
                                                    willClose: () => {
                                                        // Automatically submit the form when the alert closes
                                                        $("#add_reciept_detail").submit();
                                                    }
                                                });
                                            } else if (abstractPaymentStatus == 'FAILED') {
                                                // Cancel the interval when payment fails
                                                clearInterval(paymentCheckInterval);
                                                Swal.fire({
                                                    title: "Payment Failed",
                                                    text: responsedata.errorMessage,
                                                    icon: "error",
                                                    timer: 3000, // 5 seconds
                                                    timerProgressBar: true, // Show progress bar for the timer
                                                    willClose: () => {
                                                        window.location.reload();
                                                    }
                                                }).then((result) => {
                                                    if (result.isConfirmed) {
                                                        window.location.reload();
                                                    }
                                                });
                                                $('#countdownModal').modal('hide');
                                            }
                                        }
                                    }
                                })
                                .catch(function(error) {
                                    console.log('Error:', error);
                                    // Handle the error here
                                });
                        }, 10000); // 10000 milliseconds = 10 seconds


                        if (response.success && p2pRequestId != '') {
                            Swal.fire({
                                title: "Payment has been initiated",
                                text: " Kindly complete the process at your earliest convenience.",
                                icon: "success",
                                timer: 2000, // 5 seconds
                                timerProgressBar: true, // Show progress bar for the timer
                                willClose: () => {
                                    showCountdownModal();
                                }
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    showCountdownModal();
                                }
                            });

                        } else {
                            Swal.fire({
                                title: "Payment Request Failed",
                                text: resultInfo.resultMsg,
                                icon: "error"
                            })
                        }
                    } else {
                        Swal.fire({
                            title: "Payment Request Failed",
                            text: response.message,
                            icon: "error"
                        })
                    }
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    alert("AJAX Error: " + textStatus + ": " + errorThrown);
                }
            });


        });


        $(document).delegate('.payment_method', "change", function() {    
            var val 		= $(this).val();
            var mode        = $(this).attr('data-mode');
            var button      = $(this).attr('data-button');
            let target      = $(this).attr('data-target');
            var formid 		= $(this).parent().parent().parent().parent().parent().find('form').attr('id');

            // console.log('formid',formid, 'mode', mode, 'val', val, 'button', button);

            if((val == 'razarpay_pos_mancine') || (val == 'icici_pos_machine')){
                $(button).removeClass('d-none');
                // $(mode).val('online').change();
                $(target).val('').attr('readonly', true);
            } else {
                $(button).addClass('d-none');
                $(target).removeAttr('readonly');
            }
        });

        let paymentCheckInterval;
        let delButton;
        let button;
        let wasDelButtonDisabled;
        $(document).delegate('.pushOrder', "click", function() {  
            var method = $(this).attr('data-method');
            var payment_method = $(method).val();
            if((payment_method != 'razarpay_pos_mancine') && (payment_method != 'icici_pos_machine')){
                // console.log('false');
                return false;
            }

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
                
            var data_amount = $(this).attr('data-amount');
            amount = $(data_amount).val();

            if(amount <= 0){
                Swal.fire("Warning", "Please enter valid amount", "warning");
                return false;
            }
            
            button              = $(this).attr('id');
            delButton           = $(this).attr('data-button');
            var target              = $(this).attr('data-target');
            var mode                = $(this).attr('data-mode');
            var rrn                 = $(this).attr('data-rrn');
            var paymentCardBrand    = $(this).attr('data-paymentCardBrand');
            var paymentCardType     = $(this).attr('data-paymentCardType');
            var paymentMode         = $(this).attr('data-paymentMode');

            Swal.fire({
                title: "Are you sure?",
                text: "You are about to initiate the payment process.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, proceed!",
                cancelButtonText: "No, cancel!"
            }).then((result) => {
                if (result.isConfirmed) {
                // if (confirm("Are you sure?")) {
                    // Add your action logic here
                    var payment_type;
                    
                    // console.log('payment_method', payment_method);
                    // return;

                    if(payment_method == 'razarpay_pos_mancine'){
                        
                        var branch_id       	= "<?php echo $appointment['branch_id']; ?>";
                        var uhid       			= "<?php echo $appointment['uhid']; ?>";
                        var contact_number      = "<?php echo $patient['contact_number']; ?>";
                        var appointment_id      = "<?php echo $appointment['id']; ?>";
                        var payment_type      	= "consultancy_fee";

                        val = payment_method;

                        $('#' + button).prop('disabled', true)
                            .html(`
                                <i class="spinner-border spinner-border-sm"></i>
                                Processing...
                            `);
                        let wasDelButtonDisabled = $(delButton).prop('disabled');
                        $(delButton).prop('disabled', true);


                        $.ajax({
                            url: "<?php echo base_url('admin/ajaxdata/generate_pos_manchine_service_request') ?>",
                            type: "post",
                            // dataType: "json", //Test -- Bypassed
                            data: {'payment_method':val, "ci_csrf_token" : "","amount":amount,"branch_id":branch_id,"uhid":uhid,"contact_number":contact_number,"appointment_id":appointment_id,'payment_type':payment_type},
                            success: function(response) {
        
                                    //console.log('response',response);
                                    if (response.error) {
                                        $('#' + button).prop('disabled', false).html(`<i class="fa fa-qrcode"></i> Collect Payment`);
                                        if (!wasDelButtonDisabled) {
                                            $(delButton).prop('disabled', false);
                                        }

                                        Swal.fire({
                                            title: "Payment Request Failed",
                                            text:  'Failed to Initiate payment',
                                            icon: "error"
                                        });
                                        console.log(response.error);
                                    } else if (response.success) {
                
                                        let p2pRequestId 	= response.p2pRequestId;
                                        
                                        if (p2pRequestId) {
                                            
                                            paymentCheckInterval = setInterval(function() {
                                                // Use the promise and handle success and failure
                                                check_pos_manchine_payment_status(p2pRequestId, val, amount, branch_id, appointment_id, payment_type, target, mode, method, data_amount, button, delButton, rrn, paymentCardBrand, paymentCardType, paymentMode)
                                                    .then(function(responsedata) {
                                                                    
                                                        if (typeof responsedata === 'string') {
                                                            var jsonResponse = JSON.parse(responsedata); 
                                                            if (jsonResponse) {
                                                                let resultInfo 					= jsonResponse.status;
                                                                let txnId 						= jsonResponse.txnId;
                                                                let rrnId                       = jsonResponse?.rrNumber;
                                                                let paymentCardBrandId          = jsonResponse?.paymentCardBrand;
                                                                let paymentCardTypeId           = jsonResponse?.paymentCardType;
                                                                let paymentModeId               = jsonResponse?.paymentMode;
                                                                let abstractPaymentStatus 		= jsonResponse.abstractPaymentStatus;
                        
                                                                if (abstractPaymentStatus === 'SUCCESS') {
                                                                    // Cancel the interval when payment is successful
                                                                    clearInterval(paymentCheckInterval);
                        
                                                                    $('#countdownModal').modal('hide');
                                                                    // input
                                                                    $(target).val(txnId).prop('readonly', true);
                                                                    $(data_amount).prop('readonly', true);
                                                                    $(rrn).val(rrnId);
                                                                    $(paymentCardBrand).val(paymentCardBrandId);
                                                                    $(paymentCardType).val(paymentCardTypeId);
                                                                    $(paymentMode).val(paymentModeId);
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
                                                                    $('#' + button).prop('disabled', true).addClass('d-none');
                                                                    // $("#payment_payload_"+layout_id).val(responsedata);
                                                                    
                                                                    let payloadField = $("#payment_payload");
                                                                    // Existing value
                                                                    let existingPayload = payloadField.val();
                                                                    existingPayload = existingPayload ? JSON.parse(existingPayload) : [];
                                                                    // Push new response
                                                                    existingPayload.push(responsedata);
                                                                    // Save back
                                                                    payloadField.val(JSON.stringify(existingPayload));
        
                                                                    // Prevent accidental refresh/close
                                                                    window.paymentConfirmed = true;
                                                                    
                                                                    Swal.fire({
                                                                        title: "Payment successfully captured.",
                                                                        text: '',
                                                                        icon: "success",
                                                                        timer: 5000, // 5 seconds
                                                                        timerProgressBar: true, // Show progress bar for the timer
                                                                        // willClose: () => {
                                                                        //     // Automatically submit the form when the alert closes
                                                                        //     $("#add_reciept_detail").submit();
                                                                        // }
                                                                    });
                                                                }else if (abstractPaymentStatus == 'FAILED') {
                                                                    // Cancel the interval when payment fails
                                                                    clearInterval(paymentCheckInterval);
                                                                    Swal.fire({
                                                                        title: "Payment Failed",
                                                                        text: jsonResponse.errorMessage || 'Payment failed.',
                                                                        icon: "error",
                                                                        timer: 3000, // 5 seconds
                                                                        timerProgressBar: true, // Show progress bar for the timer
                                                                        // willClose: () => {
                                                                        //     window.location.reload();
                                                                        // }
                                                                    });
                                                                    // .then((result) => {
                                                                    //     if (result.isConfirmed) {
                                                                    //         window.location.reload();
                                                                    //     }
                                                                    // });
                                                                    $('#countdownModal').modal('hide');
                                                                    $('#' + button).prop('disabled', false).html(`<i class="fa fa-qrcode"></i> Collect Payment`);
                                                                    if (!wasDelButtonDisabled) {
                                                                        $(delButton).prop('disabled', false);
                                                                    }
                                                                } 
                                                            }
                                                        }
                                                    })
                                                    .catch(function(error) {
                                                        clearInterval(paymentCheckInterval);
                                                        $('#' + button).prop('disabled', false).html(`<i class="fa fa-qrcode"></i> Collect Payment`);
                                                        if (!wasDelButtonDisabled) {
                                                            $(delButton).prop('disabled', false);
                                                        }
                                                        $('#countdownModal').modal('hide');
                                                        Swal.fire(
                                                            'Payment Status Error',
                                                            'Could not verify payment status. Please try again.',
                                                            'error'
                                                        );
                                                        
                                                        console.log('Error:', error);
                                                        // Handle the error here
                                                    });
                                            }, 10000); // 10000 milliseconds = 10 seconds

                                            // Prevent accidental refresh/close
                                            window.paymentConfirmed = true;
                                            Swal.fire({
                                                title: "Payment has been initiated",
                                                text: " Kindly complete the process at your earliest convenience.",
                                                icon: "success",
                                                timer: 2000, // 5 seconds
                                                timerProgressBar: true, // Show progress bar for the timer
                                            }).then(() => {
                                                showCountdownModal();
                                                $('#cancel-payment-div').hide();
                                            });
                
                                        } else {
                                            $('#' + button).prop('disabled', false).html(`<i class="fa fa-qrcode"></i> Collect Payment`);
                                            if (!wasDelButtonDisabled) {
                                                $(delButton).prop('disabled', false);
                                            }
                                            
                                            Swal.fire({
                                                title: "Payment Request Failed",
                                                text: 'Request ID not received.',
                                                icon: "error"
                                            });
                                        }
                                    } else {
                                        $('#' + button).prop('disabled', false).html(`<i class="fa fa-qrcode"></i> Collect Payment`);
                                        if (!wasDelButtonDisabled) {
                                            $(delButton).prop('disabled', false);
                                        }

                                        Swal.fire({
                                            title: "Payment Request Failed",
                                            text: 'Failed to Initiate payment',
                                            icon: "error"
                                        });
                                        console.log(response.error);
                                    }
                            },
                            error: function(jqXHR, textStatus, errorThrown) {
                                $('#' + button).prop('disabled', false).html(`<i class="fa fa-qrcode"></i> Collect Payment`);
                                if (!wasDelButtonDisabled) {
                                    $(delButton).prop('disabled', false);
                                }

                                Swal.fire({
                                    title: "Request Failed",
                                    text: textStatus === 'timeout'
                                        ? 'Server timeout. Please try again.'
                                        : 'Server error. Please try again.',
                                    icon: "error"
                                });

                                console.log("AJAX Error: " + textStatus + ": " + errorThrown);
                            }
                        });
                    } else if(payment_method == 'icici_pos_machine') {

                        var branch_id       	= "<?php echo $appointment['branch_id']; ?>";
                        var uhid       			= "<?php echo $appointment['uhid']; ?>";
                        var contact_number      = "<?php echo $patient['contact_number']; ?>";
                        var appointment_id      = "<?php echo $appointment['id']; ?>";
                        var payment_type      	= "consultancy_fee";

                        $('#' + button).prop('disabled', true)
                            .html(`
                                <i class="spinner-border spinner-border-sm"></i>
                                Processing...
                            `);
                        wasDelButtonDisabled = $(delButton).prop('disabled');
                        $(delButton).prop('disabled', true);

                        $.ajax({
                            url: "<?php echo base_url('admin/ajaxdata/generate_pos_manchine_service_request') ?>",
                            type: "post",
                            // dataType: "json", //Test -- Bypassed
                            data: {
                                'payment_method':payment_method,
                                "ci_csrf_token" : "",
                                "amount":amount,
                                "branch_id":branch_id,
                                "uhid":uhid,
                                "contact_number":contact_number,
                                "appointment_id":appointment_id,
                                'payment_type':payment_type
                            },
                            success: function(response) {

                                if (response.error) {
                                    $('#' + button).prop('disabled', false).html(`<i class="fa fa-qrcode"></i> Collect Payment`);
                                    if (!wasDelButtonDisabled) {
                                        $(delButton).prop('disabled', false);
                                    }

                                    Swal.fire({
                                        title: "Payment Request Failed",
                                        text:  response.error,
                                        icon: "error"
                                    })
                                } else if (response.success) {

                                    console.log('icici');
                                    let p2pRequestId 	= response.p2pRequestId;
                                    let billNo          = response.billNo;
                                    
                                    if (p2pRequestId) {
                                        
                                        paymentCheckInterval = setInterval(function() {
                                            // Use the promise and handle success and failure
                                            check_icici_pos_manchine_payment_status(p2pRequestId, payment_method, amount, branch_id, appointment_id, payment_type, billNo, target, mode, method, data_amount, button, delButton, rrn, paymentCardBrand, paymentMode)
                                                .then(function(responsedata) {
                                                                
                                                    if (typeof responsedata === 'string') {
                                                        var jsonResponse = JSON.parse(responsedata); 
                                                        if (jsonResponse) {
                                                            // handle icici response
                                                            let txnId 						= jsonResponse.txnId ?? jsonResponse.Tran_Id;
                                                            let rrnId                       = jsonResponse?.rrNumber ?? jsonResponse?.RRN;
                                                            let paymentCardBrandId          = jsonResponse?.paymentCardBrand;
                                                            let paymentModeId               = jsonResponse?.paymentMode;
                                                            let abstractPaymentStatus 		= jsonResponse.abstractPaymentStatus;
                
                                                            if (abstractPaymentStatus === 'SUCCESS') {
                                                                // Cancel the interval when payment is successful
                                                                clearInterval(paymentCheckInterval);
                
                                                                $('#countdownModal').modal('hide');
                                                                // input
                                                                $(target).val(txnId).prop('readonly', true);
                                                                $(data_amount).prop('readonly', true);
                                                                $(rrn).val(rrnId);
                                                                $(paymentCardBrand).val(paymentCardBrandId);
                                                                $(paymentMode).val(paymentModeId);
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
                                                                $('#' + button).prop('disabled', true).addClass('d-none');
                                                                // $("#payment_payload_"+layout_id).val(responsedata);
                                                                
                                                                let payloadField = $("#icici_payment_payload");
                                                                // Existing value
                                                                let existingPayload = payloadField.val();
                                                                existingPayload = existingPayload ? JSON.parse(existingPayload) : [];
                                                                // Push new response
                                                                existingPayload.push(responsedata);
                                                                // Save back
                                                                payloadField.val(JSON.stringify(existingPayload));
                
                                                                // Prevent accidental refresh/close
                                                                window.paymentConfirmed = true;
                
                                                                Swal.fire({
                                                                    title: "Payment successfully captured.",
                                                                    text: '',
                                                                    icon: "success",
                                                                    timer: 5000, // 5 seconds
                                                                    timerProgressBar: true
                                                                });
                                                            }else if (abstractPaymentStatus == 'FAILED') {
                                                                // Cancel the interval when payment fails
                                                                clearInterval(paymentCheckInterval);
                                                                Swal.fire({
                                                                    title: "Payment Failed",
                                                                    text: jsonResponse.error || 'Payment failed.',
                                                                    icon: "error",
                                                                    timer: 3000, // 5 seconds
                                                                    timerProgressBar: true
                                                                });

                                                                $('#countdownModal').modal('hide');
                                                                $('#' + button).prop('disabled', false).html(`<i class="fa fa-qrcode"></i> Collect Payment`);
                                                                if (!wasDelButtonDisabled) {
                                                                    $(delButton).prop('disabled', false);
                                                                }
                                                            } 
                                                        }
                                                    }
                                                })
                                                .catch(function(error) {
                                                    clearInterval(paymentCheckInterval);
                                                    $('#' + button).prop('disabled', false).html(`<i class="fa fa-qrcode"></i> Collect Payment`);
                                                    if (!wasDelButtonDisabled) {
                                                        $(delButton).prop('disabled', false);
                                                    }
                                                    $('#countdownModal').modal('hide');
                                                    Swal.fire(
                                                        'Payment Status Error',
                                                        'Could not verify payment status. Please try again.',
                                                        'error'
                                                    );
                                                    
                                                    console.log('Error:', error);
                                                    // Handle the error here
                                                });
                                        }, 10000); // 10000 milliseconds = 10 seconds
                                        
                                        // Prevent accidental refresh/close
                                        window.paymentConfirmed = true;
                                        Swal.fire({
                                            title: "Payment has been initiated",
                                            text: " Kindly complete the process at your earliest convenience.",
                                            icon: "success",
                                            timer: 2000, // 5 seconds
                                            timerProgressBar: true, // Show progress bar for the timer
                                        }).then(() => {
                                            showCountdownModal();
                                            $('#cancel-payment-div').show();
                                        });

                                    } else {
                                        $('#' + button).prop('disabled', false).html(`<i class="fa fa-qrcode"></i> Collect Payment`);
                                        if (!wasDelButtonDisabled) {
                                            $(delButton).prop('disabled', false);
                                        }

                                        Swal.fire({
                                            title: "Payment Request Failed",
                                            text: 'Request ID not received.',
                                            icon: "error"
                                        });
                                    }
                                } else {
                                    $('#' + button).prop('disabled', false).html(`<i class="fa fa-qrcode"></i> Collect Payment`);
                                    if (!wasDelButtonDisabled) {
                                        $(delButton).prop('disabled', false);
                                    }

                                    Swal.fire({
                                        title: "Payment Request Failed",
                                        text: 'Failed to Initiate payment',
                                        icon: "error"
                                    });
                                    console.log(response);
                                }
                            },
                            error: function(jqXHR, textStatus, errorThrown) {
                                $('#' + button).prop('disabled', false).html(`<i class="fa fa-qrcode"></i> Collect Payment`);
                                if (!wasDelButtonDisabled) {
                                    $(delButton).prop('disabled', false);
                                }

                                Swal.fire({
                                    title: "Request Failed",
                                    text: textStatus === 'timeout'
                                        ? 'Server timeout. Please try again.'
                                        : 'Server error. Please try again.',
                                    icon: "error"
                                });

                                console.log("AJAX Error: " + textStatus + ": " + errorThrown);
                            }
                        });
                        
                    }
                }
            });
        });
    
        function check_pos_manchine_payment_status(origP2pRequestId, val, amount, branch_id,appointment_id,payment_type) {
            return new Promise(function(resolve, reject) {
                $.ajax({
                    url: "<?php echo base_url('admin/ajaxdata/generate_pos_manchine_payment_status') ?>",
                    type: "post",
                    data: {
                        'payment_method': val,
                        "ci_csrf_token": "",
                        "amount": amount,
                        "branch_id": branch_id,
                        "origP2pRequestId": origP2pRequestId,
                        "appointment_id": appointment_id,
                        "payment_type": payment_type
                    },
                    success: function(response) {
                        resolve(response); // Resolve the promise with the response
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        reject("AJAX Error: " + textStatus + ": " + errorThrown); // Reject the promise if there's an error
                    }
                });
            });
        }

        function check_icici_pos_manchine_payment_status(requestId, val, amount, branch_id, appointment_id, payment_type, billNo) {
            return new Promise(function(resolve, reject) {
                $.ajax({
                    url: "<?php echo base_url('admin/ajaxdata/check_icic_payment_status') ?>",
                    type: "post",
                    data: {
                        "branch_id": branch_id,
                        "requestId": requestId,
                        "appointment_id": appointment_id,
                        "payment_type": payment_type,
                        "billNo": billNo,
                    },
                    success: function(response) {
                        resolve(response); // Resolve the promise with the response
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        reject("AJAX Error: " + textStatus + ": " + errorThrown); // Reject the promise if there's an error
                    }
                });
            });
        }

        let countdownInterval;

        function showCountdownModal() {
            const countdownTime = 170; // 10 minutes in seconds
            let timeLeft = countdownTime;

            $('#countdownModal').modal({
                backdrop: 'static',
                keyboard: false
            });

            clearInterval(countdownInterval);

            countdownInterval = setInterval(() => {
                if (timeLeft <= 0) {
                    clearInterval(countdownInterval);
                    $('#countdownModal').modal('hide');
                } else {
                    timeLeft--;
                    updateCountdown(timeLeft, countdownTime);
                }
            }, 1000);
        }

        function updateCountdown(timeLeft, countdownTime) {
            const minutes = Math.floor(timeLeft / 60);
            const seconds = timeLeft % 60;
            $('#countdownTimer').text(
                `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`
            );

            // Progress percentage increases from 0% to 100%
            const progressPercentage = ((countdownTime - timeLeft) / countdownTime) * 100;
            $('#progressBar').css('width', `${progressPercentage}%`);
        }

        $(document).delegate('.get_payment_history', 'click', function() {
            var branch_id = $(this).attr('data-branch_id');
            var p2prequestid = $(this).attr('data-p2prequestid');
            var amount = $(this).attr('data-amount');
            var razarpay_receipt = $(this).attr('data-razarpay_receipt');
            var orderid = $(this).attr('data-orderid');

            if (branch_id && branch_id.trim() !== '' && p2prequestid && p2prequestid.trim() !== '') {

                $.ajax({
                    url: "<?php echo base_url('admin/ajaxdata/getPaymentHistory') ?>",
                    type: "post",
                    data: {
                        "ci_csrf_token": "",
                        "branch_id": branch_id,
                        "origP2pRequestId": p2prequestid,
                        "amount": amount,
                    },
                    success: function(response) {
                        var jsonResponse = JSON.parse(response);

                        if (jsonResponse) {
                            $("#payment_response").empty();

                            var tableHtml = `
   							<table class="table table-bordered">
   								<tbody>
   									<tr>
   										<td>Amount</td>
   										<td> ₹ ${amount}</td>
   									</tr>
   									<tr>
   										<td>Payment Status</td>
   										<td>${jsonResponse.abstractPaymentStatus}</td>
   									</tr>
   									<tr>
   										<td>P2P Request ID</td>
   										<td>${jsonResponse.p2pRequestId}</td>
   									</tr>`;

                            // Fixing the assignment of tableHtml when txnId exists
                            if (jsonResponse.txnId) {
                                tableHtml += `
   										<tr>
   											<td>txnId</td>
   											<td>${jsonResponse.txnId}</td>
   										</tr>`;
                            }

                            tableHtml += `
   									<tr>
   										<td>Message</td>
   										<td>${jsonResponse.message}</td>
   									</tr>
   								</tbody>
   						</table>`;

                            $("#payment_response").append(tableHtml);

                            // Display retry button if payment status is failed or processing
                            if (jsonResponse.abstractPaymentStatus === "FAILED" || jsonResponse.abstractPaymentStatus === "PROCESSING") {
                                var retryButtonHtml = `
   								<div class="text-center mt-3">
   									<button class="btn btn-warning retry-button">Retry Again</button>
   								</div>
   							`;
                                $("#payment_response").append(retryButtonHtml);
                            }

                            if (jsonResponse.abstractPaymentStatus === 'SUCCESS') {

                                if (razarpay_receipt != '' && orderid == 'yes') {
                                    var uploadButtonHtml = `<div class="col-md-12 mt-20 mb-3">Payment Receipt : <br/><img src="${razarpay_receipt}" style="width:200px;height:200px;"/></div>`;
                                } else if (orderid == 'no') {
                                    var uploadButtonHtml = `
   									<div class="text-center mt-3">
   										<button for="upload_receipt" id="save_upload_data" class="btn btn-primary">
   											Save Payment Data
   										</button>
   									</div>
   								`;
                                }


                                $("#appointment_payment_mode").val('online');
                                $("#payment_method").val('razarpay_pos_mancine');
                                $("#transaction_id").val(jsonResponse.txnId);
                                $("#payment_payload").val(response);
                                $("#payment_response").append(uploadButtonHtml);
                                $("#upload_receipt").remove();
                                if (razarpay_receipt = '') {
                                    $("#save-btn").prepend('<div class="col-md-6  mt-20 mb-3"><label for="upload_receipt">Upload Payment Receipt</label><input type="file" name="upload_receipt" id="upload_receipt" class="form-control" /></div>');
                                }


                            }
                        }
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        reject("AJAX Error: " + textStatus + ": " + errorThrown); // Reject the promise if there's an error
                    }
                });

            }
        });

        $(document).on('click', '#save_upload_data', function() {
            $('#paymentHistoryModal').modal('hide');
        });

        // ## Payment Split Logic -- UI ##
        let globalPayuAmount = parseInt(<?= $appointment['doctor_fee'] ?>);
    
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
        });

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

            if(nextInput.length && !nextInput.prop('readonly')) {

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

                // Only digits
                this.value = this.value.replace(/\D/g, '');
                calculateSplitAmount(this);

            }
        );

        <?php if(!isset(_allSession('voucherDetails')['type']) 
                || !in_array(_allSession('voucherDetails')['type'], ['opd_consultation'] ) )
            { ?>
        $('#save').click(function(e) {
            e.preventDefault(); 

            // ## Finish Online Payment First Logic ##
            let invalidPayment = false;
            $('select[name="payment[payment_method][].required:visible"]').each(function () {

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

            $(this).prop('disabled', true);

            window.paymentConfirmed = false;

            $("#add_reciept_detail").submit();

        });
    <?php } ?>

    window.paymentConfirmed = false;

    window.onbeforeunload = function () {
        if (window.paymentConfirmed) {
            return "Payment already captured. Please complete invoice process.";
        }
    };

    // ========================== SUCCESS payments auto show ===========================
    var razorpayPayments = [];

    var payuPayments = [];

    var iciciPayments = [];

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

        var id= "<?php echo $appointment['id']; ?>";

        var payment_type = '<?php echo $layout ?? 'consultancy_fee' ?>';

        var branch_id= "<?php echo $appointment['branch_id']; ?>";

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

        var layout='<?= $layout ?? 'consultancy_fee' ?>';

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

        $("#payment_payload")
            .val(
                JSON.stringify(payloads)
            );

        $("#icici_payment_payload")
            .val(
                JSON.stringify(icici_payloads)
            );

    }

    function enableSplitRow(selector){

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

    $(document).ready(function() {
        $('.payment_method').html('<option value="">--Select--</option>');

        $('#cancel-payment').on('click', function() {
            if(paymentCheckInterval) {
                clearInterval(paymentCheckInterval);
                paymentCheckInterval = null;
            }
            $('#countdownModal').modal('hide');
            $('#' + button).prop('disabled', false).html(`<i class="fa fa-qrcode"></i> Collect Payment`);
            if (!wasDelButtonDisabled) {
                $(delButton).prop('disabled', false);
            }
        });
    });

    $(document).on('change', '.payment__mode', function () {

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
                    Razarpay Pos Machine
                </option>
                <?php } if($ic_machine_count > 0) { ?>
                <option value="icici_pos_machine">
                    ICICI Pos Machine
                </option>
                <?php } ?>

                <option value="PayU">PayU</option>
                <option value="Other">Other</option>
            `;

            $(method).html(html);

            $(target)
                .val('')
                .removeAttr('readonly');
        }

    });
   
    </script>