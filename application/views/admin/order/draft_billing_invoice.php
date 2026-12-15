<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Draft Bill Invoice</title>
</head>
<style>
    .table-border table,
    .table-border th,
    .table-border td {
        border: 1px solid black;
        border-collapse: collapse;
        font-family: Calibri;
        font-size:11px;
    }

    table,
    th,
    td {
        border-collapse: collapse;
        font-family: Calibri;
          font-size:11px;
    }
   .invoice-table p{
     font-size: 11px;
    }
</style>
<body>
    <div style="position: relative;max-width: 800px; margin: 50px auto; background-color: #fff;">
    <div style="margin:0 auto 20px; text-align: center; font-size: 30px; font-family: Calibri"><strong>Draft Bill Invoice</strong></div>
        <table class="invoice-table" border="0" cellpadding="0" cellspacing="0" width="100%" style="border-bottom: 0;">
            <tbody>
                <tr>
                    <td rowspan="2" bgcolor="#fff" style="border:1px solid #000;padding:10px;font-size: 11px;">
                        <p style="margin:0;"><strong><?php echo "JEENA SIKHO LIFECARE LTD"; ?></strong></p>
                        <p style="margin:0;"><?php echo $invoiceDetail['branch_address']; ?></p>
                        <p style="margin:0;">Tehsil-<?php echo $invoiceDetail['branch_tehsil']; ?></p>
                        <p style="margin:0;">Disitt-<?php echo $invoiceDetail['branch_district']; ?></p>
                        <p style="margin:0;">GSTIN/UIN: <?php echo $invoiceDetail['gst_number']; ?></p>
                        <p style="margin:0;"><strong>State Name: </strong> <?php echo $invoiceDetail['branch_state']; ?>, code: <?php echo $invoiceDetail['state_code']; ?></p>
                    </td>
                    <td align="center" style="border:1px solid #000;padding:10px;font-size: 11px;">
                        <p style="margin:0;">Invoice No.</p>
                        <p style="margin:0;"><strong><?php echo "JS-".date('Y')."-".date('m')."-".str_pad($invoiceDetail['id'], 4, 0, STR_PAD_LEFT ); ?></strong></p>
                    </td>
                    <td align="center" style="border:1px solid #000;padding:10px;font-size: 11px;">
                        <p style="margin:0;">Date</p>
                        <p style="margin:0;"><strong><?php echo date("d-m-Y", strtotime($invoiceDetail['created_at'])); ?></strong></p>
                    </td>
                </tr>
                <tr>
                    <td align="center" style="border:1px solid #000;padding:10px;font-size: 11px;">
                        <p style="margin:0;">Order No.</p>
                        <p style="margin:0;"><strong><?php echo $invoiceDetail['order_id']; ?></strong></p>
                    </td>
                    <td align="center" style="border:1px solid #000;padding:10px;font-size: 11px;">
                        <p style="margin:0;">Mode/Terms of Payment</p>

                    </td>
                </tr>
                	<?php if($invoiceDetail['patient_uhid'] == ""){ 
                   	 $contact = $invoiceDetail['dierect_contact']; 
					 $patient_name = $invoiceDetail['patient_name'];
                   	 $puhid = "";
                   	 }else{ 
                   	 $contact = $invoiceDetail['contactNo'];
					 $patient_name = $invoiceDetail['pat_name'];
                   	 $puhid = $invoiceDetail['patient_uhid'];
                   	 } ?>
                <tr>
                    <td rowspan="2" bgcolor="#fff" style="border:1px solid #000;padding:10px; font-size: 11px;">
                        <p style="margin:0;">Buyer (Bill to)</p>
                        <p style="margin:0;"><strong><?php echo $patient_name; ?></strong></p>
                        <?php if($puhid){ ?><p style="margin:0;"><strong>UHID:</strong> <?php echo $puhid; ?></p> <?php } ?>
                        <p style="margin:0;"><?php echo $invoiceDetail['patient_address']; ?></p>
                        <p style="margin:0;"><strong>State Name:</strong> <?php echo $invoiceDetail['patient_state']; ?>, Pincode: <?php echo $invoiceDetail['patient_pin_code']; ?></p>
                    </td>
                    <td align="center" style="border:1px solid #000;padding:10px;font-size: 11px;">
                        <p style="margin:0;">Reference No. & Date</p>
                    </td>
                    <td align="center" style="border:1px solid #000;padding:10px;font-size: 11px;">
                        <p style="margin:0;">Other References</p>
                    </td>
                </tr>
                <tr>
                    <td align="center" style="border:1px solid #000;padding:10px;font-size: 11px;">
                        <strong>Terms of Delivery</strong>
                    </td>
                    <td align="center" style="border:1px solid #000;padding:10px;font-size: 11px;">
                    </td>
                </tr>
              
            </tbody>
        </table>

       <?php 
            $extraCols = 0;
            if ($showExpiryDate) $extraCols++;
            if ($showBatchNo) $extraCols++;

            $baseColspan = 3;
            $totalColspan = $baseColspan + $extraCols;
            $colspanValue = ($extraCols > 0) ? ($extraCols + 1) : null;
        ?>              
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
                    <th align="center" style="padding:10px;">Disc.</th>
                    <th align="center" style="padding:10px;">Amount(Excl GST)</th>
                </tr>
                 <?php  
    			    $sr=1;
    			    $gstRate=array();
                    $order_details = json_decode($invoiceDetail['order_details'], true );
                    $combinedMedicines = [];
                    foreach($order_details as $service){  
                        if(!isset($combinedMedicines[$service['product_id']])){
                            $combinedMedicines[$service['product_id']] = [
                                'Description_of_Goods' => $service['service_name'],
                                'HSN' => $service['hsn_code'],
                                'GST' => "0%",
                                'Quantity' => 0,
                                'Rate' => $service['service_price'],
                                'Disc' => 0,
                                'Amount' => 0
                            ];
                        }

                        $combinedMedicines[$service['product_id']]['Quantity']++;
                        $orderPrice[$service['product_id']] += $service['service_price'];
                        $discountInPer[$key] = ($invoiceDetail['discount'] * 100)/$orderPrice[$service['product_id']];
                        $combinedMedicines[$service['product_id']]['Disc'] = ($orderPrice[$service['product_id']] * $discountInPer[$key]/ 100);
                        $combinedMedicines[$service['product_id']]['AmountWithoutDiscount'] = $orderPrice[$service['product_id']];
                        $combinedMedicines[$service['product_id']]['Amount'] = $orderPrice[$service['product_id']] - $combinedMedicines[$service['product_id']]['Disc'];
                    }
                    $i = 1;
    			    foreach($combinedMedicines as $Medicine){  
            	    ?>
                    <tr>
                        <td align="center" style="padding:10px;"><?php echo $sr; ?></td>
                        <td align="left" style="padding:10px;"><?php echo $Medicine['Description_of_Goods']; ?></td>
                        <td align="center" style="padding:10px;"><?php echo $Medicine['HSN']; ?></td>
                        <td align="center" style="padding:10px;"><?php echo $Medicine['GST']; ?>%</td>
                        <td align="center" style="padding:10px;"><?php echo $Medicine['Quantity']; ?></td>
                        <td align="center" style="padding:10px;"><?php echo $Medicine['Rate']; ?></td>
                        <td align="center" style="padding:10px;"><?php echo number_format($Medicine['Disc'],2); ?></td>
                        <td align="center" style="padding:10px;"><?php echo number_format($Medicine['AmountWithoutDiscount'],2); ?></td>
                    </tr>
                    <?php  $i++; 
    			    } 
    			  ?>
			    <tr>
			        <td align="center" style="padding:10px;"></td>
                    <td align="center" style="padding:10px;" colspan="<?php echo $totalColspan; ?>">Sub Total</td>
                    <td align="center" style="padding:10px;"><?= $invoiceDetail['qty'];	?></td>
                    <td align="center" style="padding:10px;"><?php  //echo $totalRate;	?></td>
                    <td align="center" style="padding:10px;"><?php  echo number_format($invoiceDetail['discount'],2);	?></td>
                    <td align="center" style="padding:10px;"><?php  echo number_format(($invoiceDetail['order_price'] - $invoiceDetail['discount']),2);	?></td>
                </tr>
                <tr style="border-top:none;">
                    <td style="padding:10px; height:150px "></td>
                    <td align="right" style="padding:10px; height:150px" <?= $colspanValue ? 'colspan="' . $colspanValue . '"' : '' ?>>
                        <?php foreach($gstFinalArray as $key=>$gstArray){
                           echo '<strong>CGST@ '.($key/2)."% </strong><br>";
                           echo '<strong>SGST@ '.($key/2)."% </strong><br>";
                        }
                        ?>
                        <!--p style="margin:0;"><strong>Round Off</strong></p-->
                    </td>
                    <td align="center" style="padding:10px; height:150px">
                     <?php foreach($gstFinalArray as $key=>$gstArray){
                           echo number_format($gstArray['gst_price']/2,2)."<br>";
                           echo number_format($gstArray['gst_price']/2,2)."<br>";
                        }
                        ?>    
                    </td>
                    <td align="center" style="padding:10px; height:150px"></td>
                    <td align="center" style="padding:10px; height:150px"></td>
                    <td align="center" style="padding:10px; height:150px">
                        <p style="margin:0;"> <strong></strong></p>
                        <p style="margin:0;"> <strong></strong></p>
                    </td>
                    <td align="center" style="padding:10px; height:150px"></td>
                    <td align="center" style="padding:10px; height:150px">
                      <?php echo number_format($totalGSTPrice,2); ?>
                    </td>
                </tr>
                <tr>
                    <td align="center" style="padding:10px;"></td>
                    <td align="center" style="padding:10px;" <?= $colspanValue ? 'colspan="' . $colspanValue . '"' : '' ?>><strong>Total</strong></td>
                    <td align="center" style="padding:10px;"></td>
                    <td align="center" style="padding:10px;"></td>
                    <td align="center" style="padding:10px;"><strong><?= $invoiceDetail['qty'];	?> Nos.</strong></td>
                    <td align="center" style="padding:10px;"></td>
                
                    <td align="center" style="padding:10px;"></td>
                    <td align="center" style="padding:10px;"><strong><?php  echo number_format(($invoiceDetail['order_price'] - $invoiceDetail['discount']),2);	?></strong></td>
                </tr>
            </tbody>
        </table>


        <div align="right" style="margin-bottom:20px;">E. & O.E</div>

        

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
                        This draft bill is generated for reference. Final prices and details will be confirmed in the official invoice.<br><br>
                        <div align="left" style="margin-top:15px"><strong>This is a Computer Draft Bill</strong></div>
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