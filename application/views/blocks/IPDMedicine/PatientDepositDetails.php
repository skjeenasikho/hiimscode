<table class="table table-striped table-bordered">
    <tr>
        <th>Payment Title</th>
        <th>Price</th>
        <th>Mode</th>
        <th>Method</th>
        <th>Transaction ID</th>
        <th>Transaction Date</th>
        <th>Status</th>
        <th>Remark</th>
        <th>Created Date</th>
        <th>Action</th>
    </tr>
    <?php
        $this->CI->load->model('Payment_model');
        $dataBill = $this->CI->Payment_model->get_patient_payment($patient['id']);
        $totalDepositPrice = 0;
        if (!empty($dataBill)) {
            foreach ($dataBill as $c) { ?>
                <tr>
                    <td><?php echo $c['title'] ? $c['title'] : ""; ?></td>
                    <td><?php echo $depositTotal = $c['Price']; ?></td>
                    <td><?php echo $c['mode'] ? ucfirst($c['mode']) : "N\A"; ?></td>
                    <td><?php echo $c['payment_method'] ? ucfirst($c['payment_method']) : "N\A"; ?></td>
                    <td><?php echo $c['transaction_id'] ? $c['transaction_id'] : "N\A"; ?></td>
                    <td><?php echo $c['transaction_date'] ? $c['transaction_date'] : "N\A"; ?></td>
                    <td>
                        <?php if ($c['status'] == 'unpaid') {
                            echo "<span class='text-danger'>" . ucfirst($c['status']) . "</span>";
                        } else {
                            echo "<span class='text-success'>" . ucfirst($c['status']) . "</span>";
                        } ?>
                    </td>
                    <td><?php echo $c['remark']; ?></td>
                    <td><?php echo date("d-m-Y h:i A", strtotime($c['created_at'])); ?></td>
                    <td>
                        <?php if (!empty($depositTotal)) { ?>
                            <?php if ($c['status'] == 'paid') { ?>
                                <a href="<?php echo site_url('admin/patient/print_patient_payment/' . $c['id']); ?>" id="patient_payment_print_btn" target="_blank" class="btn btn-info">
                                    <i class="fa fa-print"></i> Print
                                </a>
                            <?php } ?>
                            <a href="<?php echo site_url('admin/patient/edit_patient_payment/' . $patient['id'] . '/' . $c['id']); ?>" class="btn btn-info">
                                <i class="fa fa-edit"></i>
                            </a>
                        <?php } ?>
                    </td>
                </tr>
            <?php
                $totalDepositPrice += $depositTotal;
            }

            $this->CI->load->model('Patient_invoices_model');
            $productBill = $this->CI->Patient_invoices_model->get_patient_product_invoices($patient['id']);
            $productTotalPrice = 0;
            if (!empty($PatientMedicine)) {
                $comma_string = array();
                foreach ($PatientMedicine as $medicine) {
                    if ($medicine['medicine_type'] == 'free') {
                        $withoutGSTotal = 0;
                    } else {
                        $withoutGSTotal = $medicine['total_with_gst'];
                        if(isset($taxSumArray[$medicine['gst_rate']])){
                            $taxSumArray[$medicine['gst_rate']] += $withoutGSTotal;
                        }
                    }
                    $comma_string[] = $medicine['hsn_code'];
                    $productTotalPrice += $withoutGSTotal;
                }

                $disParams = array('patient_id' => $patient['id']??'', 'discount_type' => 'product', 'patient_type' => 'ipd');
                $PatientDiscount = $this->CI->Patient_model->get_patient_discount($disParams);
                $discount_percentage = $PatientDiscount['discount_percentage']??'';
                $discount_fixed = $PatientDiscount['discount_fixed']??'';
                $discount_status = $PatientDiscount['status']??'';

                if (!empty($discount_percentage)) {
                    $totalPayable = $productTotalPrice * ($discount_percentage / 100);
                } else {
                    $totalPayable = $discount_fixed;
                }

                if ($discount_status == 'approved') {
                    if ($discount_percentage != '') {
                        $totalDiscount = $productTotalPrice * ($discount_percentage / 100);
                    }

                    if ($discount_percentage == '' && $discount_fixed != '') {
                        $totalDiscount = $productTotalPrice - $discount_fixed;
                    }
                } else {
                    $totalDiscount = 0;
                }

                if ($totalDiscount > 0) {
                    $totalPayableAmt = $productTotalPrice - $totalDiscount;
                } else {
                    $totalPayableAmt = $productTotalPrice;
                }
                ?>
                <tr>
                    <th colspan="10" style="text-align: center;">Medicine Bill Detail</th>
                </tr>
                <tr>
                    <td>Total Medicine Price</td>
                    <td id="setTotalPayableAmount33"><?php echo $totalPayableAmt; ?></td>
                    <td>HSN Code</td>
                    <td><?php
                        $comma_separated = implode(",", array_unique($comma_string));
                        echo $comma_separated;
                    ?></td>
                </tr>
            <?php } else {
                $totalPayableAmt = 0;
            }

            if (!empty($dataPackage)) {
                $totalPackageAmount = 0; ?>
                <tr>
                    <th colspan="10" style="text-align: center;">Package Detail</th>
                </tr>
                <?php
                foreach ($dataPackage as $c) {
                    $getPackagePrice = $c['package_price'];
                    $getPackageName = $c['package_name'];
                    $getPackageStartDate = $c['start_date'];
                    $getPackageEndDate = $c['end_date'];
                    $getPackageDays = $c['total_days'];

                    $currentDate = date('Y-m-d');
                    $currentDate = date('Y-m-d', strtotime($currentDate));

                    if (($currentDate >= $getPackageStartDate) && ($currentDate <= $getPackageEndDate)) {
                        $countDays = strtotime(date('Y-m-d')) - strtotime($c['start_date']);
                        $countTotalDays = abs(round($countDays / 86400) + 1);
                    } else if (($getPackageStartDate < $currentDate) && ($getPackageEndDate < $currentDate)) {
                        $countDays = strtotime($c['end_date']) - strtotime($c['start_date']);
                        $countTotalDays = abs(round($countDays / 86400) + 1);
                    } else {
                        $countTotalDays = 0;
                    }

                    $diff = strtotime($c['end_date']) - strtotime($c['start_date']);
                    $totalDays = abs(round($diff / 86400) + 1);
                    $getPackageTotalAmount = $getPackagePrice * $countTotalDays;
                    ?>
                    <tr>
                        <td>Package Price</td>
                        <td><?php echo $getPackageTotalAmount; ?></td>
                        <td><?php echo $getPackageName . " ( " . $getPackagePrice . " x " . $countTotalDays . " )"; ?></td>
                        <td>Days</td>
                        <td><?php echo $totalDays; ?></td>
                        <td><?php echo date("d M, Y", strtotime($getPackageStartDate)) . "  -to-  " . date("d M, Y", strtotime($getPackageEndDate)); ?></td>
                    </tr>
                <?php
                    $totalPackageAmount += $getPackageTotalAmount;
                    $getMedicineAndPackageAmount = $totalPackageAmount;
                }
                ?>
                <tr>
                    <th class="text-right"> Total Package Amount (₹)</th>
                    <td><?php echo $totalPackageAmount; ?></td>
                </tr>
            <?php } else {
                $totalPackageAmount = 0;
                $getMedicineAndPackageAmount = 0;
            } ?>

            <tr>
                <th class="text-right"> Total Deposit Amount (₹)</th>
                <td><?php echo $totalDepositPrice; ?></td>
            </tr>
            <tr>
                <th class="text-right"> Total Amount (₹)</th>
                <?php
                    $setTotalMediAndPackageAmnt = $getMedicineAndPackageAmount + $totalPayableAmt;
                    $removeDepositAmount = $totalDepositPrice - $setTotalMediAndPackageAmnt;
                    $setBgClass = $removeDepositAmount >= 0 ? 'amount-diposited' : 'amount-pending';
                ?>
                <td class="<?php echo $setBgClass; ?>">
                    <?php echo $removeDepositAmount; ?>
                </td>
            </tr>
        <?php } else { ?>
            <tr>
                <th colspan="7" class="text-center"> No Deposit</th>
            </tr>
        <?php } ?>
</table>
