
<table class="table table-striped table-bordered">
    <tr>
        <th>Services</th>
        <th>Product Code</th>
        <th>HSN Code</th>
        <th>Qty</th>
        <th>Total Amount</th>
        <th>Created Date</th>
    </tr>
    <?php
    $pcareTotalPrice = 0;
    if (!empty($PatientServiceList)) {
        $therapyTotalPrice = 0;
        foreach ($PatientServiceList as $PatientService) {
            $therapyTotal = $PatientService['total'] * $PatientService['service_price'];
            $therapyTotalPrice += $therapyTotal;
            ?>
            <tr>
                <td><?= $PatientService['service_name'] . ' (Rs.' . $PatientService['service_price'] . ')'; ?></td>
                <td><?= $PatientService['prodcode']; ?></td>
                <td><?= $PatientService['hsn_code']; ?></td>
                <td><?= $PatientService['service_price'] . " X " . $PatientService['total']; ?></td>
                <td><?= $therapyTotal; ?></td>
                <td><?= date("d-m-Y h:i A", strtotime($PatientService['created_at'])); ?></td>
            </tr>
            <?php
        }
        $productP = $orignalAmount = $totalPrice = $pcareTotalPrice + $therapyTotalPrice;
        ?>
        <tr>
            <th colspan="4" class="text-right">Total Amount (₹)</th>
            <td><span id="serviceTotal"><?= $totalPrice; ?></span></td>
        </tr>
        <tr>
            <th colspan="3" class="text-right">
                <?php
                $dissParams = ['patient_id' => $patient['id'], 'discount_type' => 'service', 'patient_type' => 'ipd'];
                $PatientSerDiscount = $this->CI->Patient_model->get_patient_discount($dissParams);
                $discount_ser_percentage = $PatientSerDiscount['discount_percentage']??'';
                $discount_ser_fixed = $PatientSerDiscount['discount_fixed']??'';
                $discount_ser_status = $PatientSerDiscount['status']??'';
                if (!empty($discount_ser_status)) {
                    echo '<span class="text-' . ($discount_ser_status === 'approved' ? 'success' : 'danger') . '">Discount ' . ucfirst($discount_ser_status) . '</span>';
                } else {
                    ?>
                    <button type="button" class="btn btn-outline-info btn-sm servicePatientDiscount" id="<?= $patient['id']; ?>" data-from="account" data-type="service" data-toggle="modal" data-target="#clickDiscountConfirmModal">Add Discount</button>
                    <?php
                }
                ?>
            </th>
            <th class="text-right">Discount <?= !empty($discount_ser_percentage) ? $discount_ser_percentage . "%" : "(₹)"; ?></th>
            <td class='discountApply'><?= !empty($discount_ser_percentage) ? $_discount = $totalPrice * ($discount_ser_percentage / 100) : $_discount =  $discount_ser_fixed; ?></td>
        </tr>
        <?= form_open_multipart('admin/patient/print_patient_care_bill/' . $patient['id'], ['class' => "form-horizontal", "target" => "_blank","id"=>"medicineForm"]); ?>
        <tr>
            <th colspan="4" class="text-right">Received Amount (₹)</th>
            <td>
                <?php
                $totalDiscount = $discount_ser_status === 'approved' ? ($discount_ser_percentage ? $totalPrice * ($discount_ser_percentage / 100) : $discount_ser_fixed) : 0;
                $productP = $totalPayableAmt = $totalPrice - $totalDiscount;
                ?>
                <input type="hidden" name="payable_amount" id="payable_amount" value="<?= $totalPayableAmt; ?>" class="form-control">
                <input type="text" name="recieved_amount" id="recieved_amount" value="<?= $totalPayableAmt; ?>" class="form-control" readonly>
            </td>
        </tr>
        <tr>
            <th colspan="4" class="text-right">Payable Amount (₹)</th>
            <td><?= $productP = $totalPayableAmt; ?></td>
        </tr>
        <tr>
            <?php include APPPATH."views/wallet/calculationForPurchase.php"; 
            ?>
        </tr>
        
        <tr>
            <?php 
            if(!$walletPackage || ($outStanding > 0 && !$pendingAmount ) ){
                if( (!isset($GET_Arogya['__arogya_apply']) || !$GET_Arogya['__arogya_apply']) || $outStanding > 0  ){
                    $this->load->view('blocks/paymentTrRow', ['draftInvoice' => "admin/{$typeSegment}/draft_invoice_medicine/", 'data' => $patient, 'discount' => $PatientDiscount,'layout'=>'patientServices']);
                }else{ ?>
                    <td colspan="8" class="text-right">
                        <input type="hidden" name="payment[payment_mode][]" value="arogya_points" />
                        <input type="hidden" name="payment[payment_method][]" value="arogya_points" />
                        <input type="hidden" name="payment[transaction_id][]" value="<?= 'arogya_'.time() ?>" />	
                        <input type="hidden" name="payment[order_date][]" value="<?php echo date('Y-m-d'); ?>" />
                        <input type="hidden" name="payment[transation_date][]" value="<?php echo date('Y-m-d'); ?>" />
                        <input type="submit"  name="pushOrder" class="btn btn-info text-light" value="Print Inoice & Push Order" id="create_invoice_link">
                    </td>
                <?php }
            }else{ ?>
                <input type="hidden" name="payment[payment_mode][]" value="wallet" />
                <input type="hidden" name="payment[payment_method][]" value="wallet" />
                <input type="hidden" name="payment[transaction_id][]" value="<?= 'wallet_'.time() ?>" />
                <!-- <input type="hidden" name="payment[order_date][]" value="<?php echo date('Y-m-d'); ?>" /> -->
                <!-- <input type="hidden" name="payment[transation_date][]" value="<?php echo date('Y-m-d'); ?>" /> -->
                <td  colspan="8" class="text-right">	 
                    <?php 
                         $provide = pendingWalletCheck($walletPackage, $finalAmount, $outStanding);
                         if(!$provide){ ?>
                            <div class="d-flex">
                                <div>
                                    <label>Transaction Date <span class='text-danger'>*</span></label>
                                    <div class="d-flex orderCalanderIcon position-relative">
                                        <input type="text" name="payment[transaction_date][]" value="" class="form-control datepickersMedicine dateRange required" id="transation_date_<?php echo $layout; ?>" readonly>
                                        <i class="fa fa-calendar" style="position: absolute; right: 8px; font-size: 16px; top: 6px;"></i>
                                    </div>
                                </div>
                                <div class="ml-2">
                                    <label>Order Date <span class='text-danger'>*</span></label>
                                    <div class="d-flex orderCalanderIcon position-relative">
                                        <input type="text" name="payment[order_date][]" value="" class="form-control datepickersMedicine dateRange required" id="order_date_<?php echo $layout; ?>" readonly >
                                        <i class="fa fa-calendar" style="position: absolute; right: 8px; font-size: 16px; top: 6px;"></i>
                                    </div>
                                </div>
                            </div>
                            <input type='button' name='confirmOrder' data-layout="patientServices" class="btn btn-info text-light printWithConfirm" value='Confirm Order' /> 
                            <input style="display: none" type="submit"  name="pushOrder" data-layout="patientServices" class="btn btn-info text-light" value="Print Inoice & Push Order" id="create_invoice_link">		
                        <?php }else{
                            noteForInstallment($provide);
                        } 
                    ?>
                </td>
            <?php } ?>
        </tr>
        <?= form_close(); ?>
        <?php
    } else {
        ?>
        <tr>
            <th colspan="7" class="text-center">Service is not exists</th>
        </tr>
        <?php
    }
    ?>
</table>

