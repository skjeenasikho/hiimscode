<table class="table table-striped table-bordered">
    <tr>
        <th colspan="2">Services</th>
        <th>Product Code</th>
        <th>QTY/Days</th>
        <th>Total Amount</th>
        <th>Created Date</th>
    </tr>
    <?php if (!empty($PatientExtraTherapy)) {
        $therapyTotalPrice = 0;
        foreach ($PatientExtraTherapy as $extraTherapy) { ?>
        <tr>
            <td colspan="2">
                <?php echo $extraTherapy['therapy_name'] . ' (Rs.' . $extraTherapy['therapy_price'] . ')'; ?>
            </td>
            <td><?php echo $extraTherapy['prodcode']; ?></td>
            <td><?php echo $extraTherapy['therapy_price'] . " X " . $extraTherapy['total']; ?></td>
            <td><?php echo $therapyTotal = $extraTherapy['total'] * $extraTherapy['therapy_price']; ?></td>
            <td><?php echo date("d-m-Y h:i A", strtotime($extraTherapy['created_at'])); ?></td>
        </tr>
        <?php $therapyTotalPrice += $therapyTotal; } ?>

        <tr>
            <th colspan="4" class="text-right">Total Amount (₹)</th>
            <td><span id="serviceTotal"><?php echo $therapyTotalPrice; ?></span></td>
        </tr>

        <tr>
            <th colspan="3" class="text-right">
                <?php
                $dissParams = [
                    'patient_id' => $patient['id'],
                    'discount_type' => 'service',
                    'patient_type' => 'ipd'
                ];
                $PatientSerDiscount = $this->CI->Patient_model->get_patient_discount($dissParams);
                $discount_ser_percentage = $PatientSerDiscount['discount_percentage']??'';
                $discount_ser_fixed = $PatientSerDiscount['discount_fixed']??'';
                $discount_ser_status = $PatientSerDiscount['status']??'';
                ?>

                <?php if (!empty($discount_ser_status)) {
                    if (in_array($discount_ser_status, ['pending', 'cancel'])) {
                        echo '<span class="text-danger">Discount Approval ' . ucfirst($discount_ser_status) . '</span>';
                    } else {
                        echo '<span class="text-success">Discount ' . ucfirst($discount_ser_status) . '</span>';
                    }
                } else { ?>
                    <button type="button" class="btn btn-outline-info btn-sm servicePatientDiscount" 
                            id="<?= $patient['id'] ?>" data-from="account" 
                            data-type="service" data-toggle="modal" 
                            data-target="#clickDiscountConfirmModal">Add Discount
                    </button>
                <?php } ?>
            </th>
            <th class="text-right">
                <?php $productP = $totalPrice = $therapyTotalPrice; ?>
                Discount <?php if (!empty($discount_ser_percentage)) echo $discount_ser_percentage . "%"; ?> (₹)
            </th>
            <td>
                <?php 
                if (!empty($discount_ser_percentage)) {
                    echo $totalPrice * ($discount_ser_percentage / 100);
                } else {
                    echo $discount_ser_fixed;
                } 
                ?>
            </td>
        </tr>

        <tr>
            <th colspan="4" class="text-right">Payable Amount (₹)</th>
            <td>
                <?php
                if ($discount_ser_status == 'approved') {
                    if (!empty($discount_ser_percentage)) {
                        echo $totalPayable = $totalPrice - ($totalPrice * ($discount_ser_percentage / 100));
                    }
                    if (!empty($discount_ser_fixed)) {
                        $totalPayable = $totalPrice - $discount_ser_fixed;
                        echo $totalPayable;
                    }
                } else {
                    echo $totalPrice;
                }
                ?>
            </td>
        </tr>

        <!-- Form to create and print invoice -->
        <?php echo form_open_multipart('admin/patient/print_patient_panel_care_bill/' . $patient['id'], ["class" => "form-horizontal", "target" => "_blank"]); ?>
        <tr>
            <td colspan="4"></td>
            <td class="text-left">
                <label for="invoice_date" class="control-label">Invoice Date <span class="text-danger">*</span></label><br>
                <input type="text" name="invoice_date" value="<?php echo date('Y-m-d'); ?>" 
                       class="form-control-static datepicker mb-3" id="invoice_date" readonly required><br>
            </td>
            <td>
                <input type="submit" name="submitInvoice" class="btn btn-info" 
                       value="Create & Print Invoice" id="create_invoice_link" 
                       onclick="return confirm('Are you sure?')">
            </td>
        </tr>
        <?php echo form_close(); ?>

    <?php } else { ?>
        <tr>
            <th colspan="7" class="text-center">Service is not exists</th>
        </tr>
    <?php } ?>
</table>
