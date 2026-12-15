<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bill Of Supply</title>
</head>
<style>
    .table-border table,
    .table-border th,
    .table-border td {
        border: 1px solid black;
        border-collapse: collapse;
        font-size: 11px;
    }

    table,
    th,
    td {
        border-collapse: collapse;
        font-size: 11px;
    }

    .table-border th,
    .table-border td {
        border: 1px solid black;
        border-collapse: collapse;
        font-family: Calibri;
        font-size: 11px;
        padding: 6px 8px !important;
    }
    .inner-service-row td {
        border-top: 0 !important;
        border-bottom: 0 !important;
    }
</style>

<body>
    <div style="position: relative;max-width: 800px; margin: 50px auto; background-color: #fff;">
        <div style="margin:0 auto 10px; text-align: center; font-size: 30px;"><strong>Bill Of Supply</strong></div>
        <table class="invoice-table" border="0" cellpadding="0" cellspacing="0" width="100%" style="border-bottom: 0;">
            <tbody>
                <tr>
                    <td align="left" style="border:1px solid #000;padding:10px;font-size: 11px;">
                        <p style="margin:0;"><strong><?php if ($invoiceDetail['firm_name']) {
                                                            echo $invoiceDetail['firm_name'];
                                                        } else {
                                                            echo "JEENA SIKHO LIFECARE LTD";
                                                        } ?></strong></p>
                        <p style="margin:0;"><?php echo $invoiceDetail['branch_address']; ?></p>
                        <p style="margin:0;">Tehsil-<?php echo $invoiceDetail['branch_tehsil']; ?></p>
                        <p style="margin:0;">Disitt-<?php echo $invoiceDetail['branch_district']; ?></p>
                        <p style="margin:0;">GSTIN/UIN: <?php echo $invoiceDetail['gst_number']; ?></p>
                        <p style="margin:0;"><strong>State Name: </strong> <?php echo $invoiceDetail['branch_state']; ?>, code: <?php echo $invoiceDetail['state_code']; ?></p>
                    </td>
                </tr>
            </tbody>
        </table>
        <?php if ($invoiceDetail['patient_uhid'] == "") {
            $contact = $invoiceDetail['dierect_contact'];
            $patient_name = $invoiceDetail['patient_name'];
            $puhid = "";
        } else {
            $contact = $invoiceDetail['contactNo'];
            $patient_name = $invoiceDetail['pat_name'];
            $puhid = $invoiceDetail['patient_uhid'];
        } ?>
        <table style="width: 100%;">
            <tr>
                <td bgcolor="#fff" style="border:1px solid #000;padding:10px;font-size: 11px;">
                    <p style="margin:0;">Buyer (Bill to)</p>
                    <p style="margin:0;"><strong><?php echo $patient_name; ?></strong></strong></p>
                    <?php if ($puhid) { ?><p style="margin:0;"><strong>UHID:</strong> <?php echo $puhid; ?></p> <?php } ?>
                    <p style="margin:0;"><?php echo $invoiceDetail['patient_address']; ?></p>
                    <p style="margin:0;"><strong>State Name:</strong> <?php echo $invoiceDetail['patient_state']; ?>, Pincode: <?php echo $invoiceDetail['patient_pin_code']; ?></p>
                </td>
                <td align="right" style="border:1px solid #000;padding:10px;font-size: 11px;">
                    <p style="margin:0;"><strong>Invoice Date :</strong> <?php echo date("d-m-Y", strtotime($invoiceDetail['created'])); ?></p>
                    <p style="margin:0;"><strong>Order No :</strong> <?php echo $invoiceDetail['order_id']; ?></p>
                    <p style="margin:0;"><strong>Invoice No :</strong> <?php echo $invoiceSrNumber; ?></p>
                </td>
            </tr>
            </tbody>
        </table>

        <table class="table-border" bgcolor="#fff"
            style="border:1px solid #000;padding:10px; font-size: 11px;width: 100%;">
            <tbody>
                <tr>
                    <th align="center" style="padding:10px;">S No.</th>
                    <th align="left" style="padding:10px;">Description of Goods</th>
                    <th align="center" style="padding:10px;">HSN/SAC</th>
                    <th align="center" style="padding:10px;">GST Rate</th>
                    <th align="center" style="padding:10px;">Quantity</th>
                    <th align="center" style="padding:10px;">Rate(Per Unit)</th>
                    <th align="center" style="padding:10px;"><?= (isset($invoiceDetail['arogya_points']) && $invoiceDetail['arogya_points'] > 0) ? "JS Health Point" : 'Disc.'; ?></th>
                    <th align="center" style="padding:10px;">Amount(Excl GST)</th>
                </tr>
                <?php
                $sr = 1;
                $gstRate = array();
                $checkDoublicate = [];
                foreach ($combinedMedicines as $Medicine) {
                    if ($Medicine['status'] != 'returned') {
                        $totalAmount = $Medicine['quantity'] * $Medicine['unit_price'];
                        $amountAtferDisc = $totalAmount - $Medicine['discount'];
                        //$totalGST= number_format($amountAtferDisc-($amountAtferDisc*(100/(100+$Medicine['gst_rate']))),2);
                        //$totalFinalAmount=$amountAtferDisc-$totalGST;
                        $gst_rate = $Medicine['gst_rate'];
                        $totalGST = $amountAtferDisc - ($amountAtferDisc * (100 / (100 + $gst_rate)));
                        $totalFinalAmount = $amountAtferDisc - $totalGST;
                        $totalGSTPrice += $totalGST;
                        $GrandtotalWithoutGST += $totalFinalAmount;
                        $totalDiscount += $Medicine['discount'];
                        $totalRate += $Medicine['unit_price'];
                        //$totalRate added service invoice
                        $GrandtotalPrice += $amountAtferDisc;
                        //$GrandtotalPrice
                        if (!in_array($Medicine['gst_rate'], $gstRate)) {
                            $gstRate[] = $Medicine['gst_rate'];
                            $gstFinalArray[$Medicine['gst_rate']] = array('gst_price' => $totalGST);
                        } else {
                            $gstFinalArray[$Medicine['gst_rate']]['gst_price'] += $totalGST;
                        }
                        $discountPercent = ($Medicine['discount'] / $totalAmount) * 100;

                ?>
                    <?php if (!empty($Medicine['inner_services'])): ?>

                        <?php foreach ($Medicine['inner_services'] as $ser): 
                                if(in_array($ser['id'], $checkDoublicate)){
                                    continue;
                                }else{
                                    $checkDoublicate[$ser['id']] = $ser['id'];
                                }
                              $totalAmount = $ser['service_price'] * $ser['qty'];
                              $discountAmount = ($totalAmount * $discountPercent) / 100;
                              $finalAmount = $ser['service_price'] - $discountAmount;
                            ?>

                            <?php if (!empty($ser['service_name'])): ?>

                                <tr>
                                    <td align="center" style="padding:10px;">
                                        <?= $sr ?>
                                    </td>

                                    <td align="left" style="padding:10px;">
                                        <?= htmlspecialchars($ser['service_name']) ?>
                                    </td>

                                    <td align="center" style="padding:10px;">
                                        <?= htmlspecialchars($Medicine['hsn_code']) ?>
                                    </td>

                                    <td align="center" style="padding:10px;">
                                        <?= $Medicine['gst_rate'] ?>%
                                    </td>

                                    <td align="center" style="padding:10px;">
                                        <?= (int) $ser['qty'] ?>
                                    </td>

                                    <td align="center" style="padding:10px;">
                                        <?= $ser['service_price'] ?>
                                    </td>

                                    <td align="center" style="padding:10px;">
                                        <?php echo number_format($discountAmount, 2); ?>
                                        <?php //echo number_format($Medicine['discount'], 2); ?>
                                    </td>

                                    <td align="center" style="padding:10px;">
                                        <?php //echo number_format((float) $finalAmount * (int) $ser['qty'], 2); ?>
                                        <?php  echo number_format((float) $ser['service_price'] * (int) $ser['qty'] - $discountAmount, 2) ?>
                                    </td>
                                </tr>

                                <?php $sr++; $totalQuantity += $ser['qty']; ?>

                            <?php endif; ?>

                        <?php endforeach; ?>

                    <?php else: ?>
                        <tr>
                            <td align="center" style="padding:10px;"><?php echo $sr; ?></td>
                            <td align="left" style="padding:10px;"><?php echo $Medicine['medicine_name']; ?></td>
                            <td align="center" style="padding:10px;"><?php echo $Medicine['hsn_code']; ?></td>
                            <td align="center" style="padding:10px;"><?php echo $Medicine['gst_rate']; ?>%</td>
                            <td align="center" style="padding:10px;"><?php echo $Medicine['quantity']; ?></td>
                            <td align="center" style="padding:10px;"><?php echo $Medicine['unit_price']; ?></td>
                            <td align="center" style="padding:10px;"><?php echo number_format($Medicine['discount'], 2); ?></td>
                            <td align="center" style="padding:10px;"><?php echo number_format($totalFinalAmount, 2); ?></td>
                        </tr>
                    <?php $sr++; $totalQuantity += $Medicine['quantity']; endif; ?>
                        <?php /* if (!empty($Medicine['inner_services'])): ?>

                            <tr class="inner-service-row">
                                <td></td>

                                <td colspan="7" style="padding: 5px 10px 3px 25px;font-size: 11px;font-weight: bold;">
                                    <?= $Medicine['medicine_name'] ?> Includes:
                                </td>
                            </tr>

                            <?php foreach ($Medicine['inner_services'] as $ser): ?>

                                <?php if (!empty($ser['service_name'])): ?>

                                    <tr class="inner-service-row">
                                        <td></td>

                                        <td colspan="4" style="padding: 3px 10px 3px 40px;font-size: 11px; border-right: 0;">
                                            ↳ <?= htmlspecialchars($ser['service_name']) ?>
                                            × <?= (int) $ser['qty'] ?>
                                        </td>

                                        <!-- <td style="border-left: 0;border-right: 0;"></td> -->

                                        <td colspan="3" style="padding: 3px 10px;font-size: 11px;color: #666; border-left: 0;" align="left">
                                            <?= number_format($ser['service_price'], 2) ?>
                                        </td>
                                    </tr>

                                <?php endif; ?>

                            <?php endforeach; ?>

                        <?php endif; */ ?>
                <?php 
                    }
                }
                ?>
                <tr>
                    <td align="center" style="padding:10px;"></td>
                    <td align="center" style="padding:10px;" colspan="3">Sub Total</td>
                    <td align="center" style="padding:10px;"><?php echo $totalQuantity;    ?></td>
                    <td align="center" style="padding:10px;"><?php  //echo $totalRate;	
                                                                ?></td>
                    <td align="center" style="padding:10px;"><?php echo number_format($totalDiscount, 2);    ?></td>
                    <td align="center" style="padding:10px;"><?php echo number_format($GrandtotalWithoutGST, 2);    ?></td>
                </tr>
                <tr style="border-top:none;">
                    <td style="padding:10px; "></td>
                    <td align="right" style="padding:10px;">
                        <?php foreach ($gstFinalArray as $key => $gstArray) {
                            echo '<strong>CGST@ ' . ($key / 2) . "% </strong><br>";
                            echo '<strong>SGST@ ' . ($key / 2) . "% </strong><br>";
                        }
                        ?>
                    </td>
                    <td align="center" style="padding:10px;">
                        <?php foreach ($gstFinalArray as $key => $gstArray) {
                            echo number_format($gstArray['gst_price'] / 2, 2) . "<br>";
                            echo number_format($gstArray['gst_price'] / 2, 2) . "<br>";
                        }
                        ?>
                    </td>
                    <td align="center" style="padding:10px;"></td>
                    <td align="center" style="padding:10px;"></td>
                    <td align="center" style="padding:10px;"></td>
                    <td align="center" style="padding:10px;"></td>
                    <td align="center" style="padding:10px;">
                        <?php echo number_format($totalGSTPrice, 2); ?>
                    </td>
                </tr>
                <tr>
                    <td align="center" style="padding:10px;"></td>
                    <td align="center" style="padding:10px;"><strong>Total</strong></td>
                    <td align="center" style="padding:10px;"></td>
                    <td align="center" style="padding:10px;"></td>
                    <td align="center" style="padding:10px;"><strong><?php echo $totalQuantity; ?> Nos.</strong></td>
                    <td align="center" style="padding:10px;"></td>
                    <td align="center" style="padding:10px;"></td>
                    <td align="center" style="padding:10px;"><strong><?php echo number_format($GrandtotalPrice, 2);    ?></strong></td>
                </tr>
            </tbody>
        </table>


        <div align="right" style="margin-bottom:1px;">E. & O.E</div>
        <div style="font-size:11px;margin:0;">Amount Chargeable (In words)</div>
        <div style="font-size:11px;margin:5px 0 10px;"><strong>INR <?php echo $invoiceTotalinWord; ?> Only
            </strong></div>

        <?php arogyPointForInvoice($invoiceDetail) ?>
        <div align="right" style="margin-bottom:8px;"></div>

        <table class="table-border" style="width: 100%;">
            <tbody>
                <tr>
                    <td align="center" style="padding:10px">
                        <strong> HSN/SAC</strong>
                    </td>
                    <td align="center" style="padding:10px">
                        <strong>Taxable Value</strong>
                    </td>
                    <td align="center" style="padding:5px 0px" colspan="2">
                        <strong>CGST</strong>
                        <table style="border:none;">
                            <tr style="border:none;">
                                <td colspan="2" style="border:none; padding:5px;font-size:12px;">
                                    <p> <strong>Rate</strong></p>
                                </td>
                                <td colspan="2" style="border:none; padding:5px;font-size:12px;">
                                    <p><strong> Amount</strong></p>
                                </td>
                            </tr>
                        </table>
                    </td>
                    <td align="center" style="padding:5px 0px" colspan="2">
                        <strong> SGST/UTGST</strong>
                        <table style="border:none;">
                            <tr style="border:none;">
                                <td rowspan="2" style="border:none; padding:5px;font-size:12px;">
                                    <p><strong> Rate </strong></p>
                                </td>
                                <td rowspan="2" style="border:none; padding:5px; font-size:12px;">
                                    <p> <strong>Amount</strong></p>
                                </td>
                            </tr>
                        </table>
                    </td>

                    <td align="center" style="padding:10px">
                        <strong>Total Tax</strong>
                    </td>
                </tr>
                <?php
                $hsn = array();
                $hsnFinalArray = array();
                foreach ($combinedMedicines as $Medicine) {
                    if ($Medicine['status'] != 'returned') {
                        $totalAmount = $Medicine['quantity'] * $Medicine['unit_price'];
                        $amountAtferDisc = $totalAmount - $Medicine['discount'];
                        $totalGST = number_format($amountAtferDisc - ($amountAtferDisc * (100 / (100 + $Medicine['gst_rate']))), 2);
                        if (!in_array($Medicine['hsn_code'], $hsn)) {
                            $hsn[] = $Medicine['hsn_code'];
                            $hsnFinalArray[$Medicine['hsn_code']] = array('hsn_code' => $Medicine['hsn_code'], 'unit_price' => $amountAtferDisc, 'gst_rate' => $Medicine['gst_rate'], 'gst_price' => $totalGST);
                        } else {
                            $hsnFinalArray[$Medicine['hsn_code']]['unit_price'] += $amountAtferDisc;
                            $hsnFinalArray[$Medicine['hsn_code']]['gst_price'] += $totalGST;
                        }
                    }
                }
                //Final HSN Array

                foreach ($hsnFinalArray as $Medicine) {
                    $totalTexableVal += $Medicine['unit_price'] - $Medicine['gst_price'];
                ?>
                    <tr>
                        <td align="center" style="padding:10px"><?php echo $Medicine['hsn_code']; ?></td>
                        <td align="center" style="padding:10px"><?php echo number_format($Medicine['unit_price'] - $Medicine['gst_price'], 2); ?></td>
                        <td align="center" style="padding:10px;"><?php echo $Medicine['gst_rate'] / 2; ?>%</td>
                        <td align="center" style="padding:10px;"> <?php echo number_format($Medicine['gst_price'] / 2, 2); ?></td>
                        <td align="center" style="padding:10px;"><?php echo $Medicine['gst_rate'] / 2; ?>%</td>
                        <td align="center" style="padding:10px;"><?php echo number_format($Medicine['gst_price'] / 2, 2); ?></td>
                        <td align="center" style="padding:10px;"><?php echo number_format($Medicine['gst_price'], 2); ?></td>
                    </tr>
                <?php } ?>
                <tr>
                    <td align="center" style="padding:10px;">
                        <strong>Total</strong>
                    </td>
                    <td align="center" style="padding:10px;">
                        <?php echo $totalTexableVal; ?>
                    </td>
                    <td align="center" style="padding:10px;"></td>
                    <td align="center" style="padding:10px;"></td>
                    <td align="center" style="padding:10px;"></td>
                    <td align="center" style="padding:10px;"></td>
                    <td align="center" style="padding:10px;"></td>
                </tr>
            </tbody>
        </table>

        <div style="margin:6px 0 6px; font-size:11px;">Tax Amount (In words): <strong> INR <?php echo $gstTotalinWord; ?> Only
            </strong></div>
        <table style="width: 100%;">
            <tbody>
                <tr class="w-50">
                    <td style="max-width: 400px;padding-bottom:10px;text-decoration: underline;">
                        <strong>Declaration:</strong>
                    </td>
                    <td style="max-width: 400px;"> </td>
                </tr>
                <tr class="w-50">
                    <td style="max-width: 400px;">
                        We declare that this invoice shows the actual price of the goods described and that all
                        particulars are true and correct.<br><br>
                        <div align="left" style="margin-top:15px"><strong>This is a Computer Generated Invoice</strong></div>
                    </td>
                    <td style="max-width: 400px; text-align:center; padding-top:0px;">
                        Authorised Signatory:</td>

                </tr>
                <tr class="w-50">
                    <td style="max-width: 400px;"></td>

                    <td style="max-width: 400px;  text-align: right;  padding-top:0">
                        <strong>For <?php if ($invoiceDetail['firm_name']) {
                                        echo $invoiceDetail['firm_name'];
                                    } else {
                                        echo "JEENA SIKHO LIFECARE LTD";
                                    } ?></strong>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</body>

</html>