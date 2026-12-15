<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diagnostic Services Bill</title>
</head>
<style> .table-border table,.table-border th,.table-border td { border: 1px solid #1A1A1A;border-collapse: collapse;font-size: 11px;}
        table,th,td {border-collapse: collapse;font-size: 11px;}
        .table-border th,.table-border td {border: 1px solid black;border-collapse: collapse;font-family: Calibri;font-size:11px;}
</style>
<body>
    <?php $tableThStyle = "align='center' style='padding:10px;'"; ?>
    <table style="width: 100%; padding-top: 0px; margin-top: 0px;">
        <tbody>
            <tr>
                <td style="width: 33.33%; text-align: left;"><img style="width: 120px;" src='<?= base_url("public/uploads/shuddhi_logo.png") ?>' /></td>
                <td style='width: 33.33%'><div style="text-align: center; font-size: 30px;"><strong>Bill Of Supply</strong></div></td>
                <td style="width: 33.33%; text-align: right;"><img style="width: 120px;" src='<?= APPPATH ."views/diagnosticServices/chandan-logo.png" ?>' /></td>
            </tr>
        </tbody>
    </table>
    <div style="position: relative;max-width: 800px; margin: 15px auto; background-color: #fff;">
        <table class="invoice-table" border="0" cellpadding="0" cellspacing="0" width="100%" style="border-bottom: 0;">
            <tbody>
                <tr>
                    <td align="left" style="border:1px solid #000;padding:10px;font-size: 11px;">
                        <p><strong><?php if($orderDetails['branchName']){ echo $orderDetails['branchName']; }else{ echo "JEENA SIKHO LIFECARE LTD"; } ?></strong></p>
                        <p><?php echo $orderDetails['address']; ?></p>
                        <p>Tehsil-<?php echo $orderDetails['tehsil']; ?></p>
                        <p>Disitt-<?php echo $orderDetails['district']; ?></p>
                        <p>GSTIN/UIN: <?php echo $orderDetails['gst_number']; ?></p>
                        <p><strong>State Name: </strong> <?php echo $orderDetails['state']; ?>, code: <?php echo $orderDetails['state_code']; ?></p>
                    </td>
                </tr>
            </tbody>
        </table>
        <table style="width: 100%;">
            <tbody>
                <tr>
                    <td bgcolor="#fff" style="border:1px solid #000;padding:10px;font-size: 11px;">
                        <p>Buyer (Bill to)</p>
                        <p><strong><?= $orderDetails['patientName']; ?></strong></strong></p>
                        <p><strong>UHID:</strong><?= $orderDetails['uhid']; ?></p>
                        <p><?php echo $orderDetails['patientAddress']; ?></p>
                        <p><strong>State Name:</strong> <?php echo $orderDetails['patientState']; ?>, Pincode: <?php echo $orderDetails['patientPincode']; ?></p>
                    </td>
                    <td align="right" style="border:1px solid #000;padding:10px;font-size: 11px;">
                        <p><strong>Invoice Date :</strong> <?php echo date("d-m-Y", strtotime($orderDetails['created_at'])); ?></p>
                        <p><strong>Order No :</strong> <?php echo $orderNo = str_pad($orderDetails['id'], 6, 0, STR_PAD_LEFT) ; ?></p>
                        <p><strong>Invoice No :</strong> <?php echo "JS/CH/{$orderNo}"; ?></p>
                    </td>
                </tr>
            </tbody>
        </table>
        <table class="table-border" bgcolor="#fff"
            style="border:1px solid #000;padding:10px; font-size: 11px;width: 100%;">
            <tbody>
                <tr>
                    <th <?= $tableThStyle ?>>S No.</th>
                    <th <?= $tableThStyle ?>>Services</th>
                    <th <?= $tableThStyle ?>>Qty</th>
                    <th <?= $tableThStyle ?>>Amount</th>
                </tr>
                <?php 
                   $services = json_decode($orderDetails['dspDetails'], true); 
                   $qty = count($services);
                   $subTotal = array_sum(array_column($services, 'rate'));
                   echo "
                        <tr>
                            <td {$tableThStyle} >1.</td>
                            <td {$tableThStyle} >Diagnostic Services</td>
                            <td {$tableThStyle} >{$qty}</td>
                            <td {$tableThStyle} >{$subTotal}</td>
                        </tr>
                   ";
                ?>

                <tr>
                    <td <?= $tableThStyle ?> colspan="2"></td>
                    <td <?= $tableThStyle ?> >Sub Total</td>
                    <td <?= $tableThStyle ?>><?= $subTotal ?></td>
                </tr>
                <tr>
                    <td <?= $tableThStyle ?> colspan="2"></td>
                    <td <?= $tableThStyle ?>><strong>Total</strong></td>
                    <td <?= $tableThStyle ?>><strong><?= $subTotal ?></strong></td>
                </tr>
            </tbody>
        </table>
        
        


        <div align="right" style="margin-bottom:20px;">E. & O.E</div>
        <div style="font-size:11px;margin:0;">Amount Chargeable (In words)</div>
        <?php $CI =& get_instance(); $CI->load->model('Order_model'); ?>
        <div style="font-size:11px;margin:5px 0 20px;">
            <strong>INR <?= $CI->Order_model->convert_number_to_word(trim($subTotal)) ?> Only</strong>
        </div>

        <div align="right" style="margin-bottom:20px;"></div>
        <?php $orderDetails['order_id'] = $orderDetails['id']; arogyPointForInvoice($orderDetails); ?>

        <div align="right" style="margin-bottom:20px;"></div>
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
                    <td style="max-width: 400px; text-align:center; padding-top:10px;">
                        Authorised Signatory:</td>

                </tr>
                <tr class="w-50">
                    <td style="max-width: 400px;"></td>

                    <td style="max-width: 400px;  text-align: right;  padding-top:0">
                        <strong>For <?php if($invoiceDetail['firm_name']){ echo $invoiceDetail['firm_name']; }else{ echo "JEENA SIKHO LIFECARE LTD"; } ?></strong>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</body>

</html>