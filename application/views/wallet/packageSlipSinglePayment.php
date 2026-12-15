

<style>
    .container-fluid{
        width:100%;
        padding:0px;
        margin:0px;
    }

    table, th, td {
        border: 1px solid black;
        border-collapse: collapse;
    }
    </style>
<?php 
    if($data['sanklp_type'] == 'advance' ){
        $paymentData = isJson($data['patient_wallet_installment']);
        $data['totalamount'] = $data['pwrm'];
        $data['amount'] = $data['pwrm'];
        if($paymentData){
            $data['totalamount'] = $data['amount'] = array_sum(array_column($paymentData, 'deposit'));
        }
    }
    
?>
<div class="container-fluid" style="border:1px solid #000!important; width:100%; max-width:100%;">
<?php if($data['branch_logo']){ ?>
    <table class="row" style="display: flex; border: none;">
        <tr style="border: none;">
            <td style="border: none;">
                <img src='<?= FCPATH . "public/uploads/shuddhi_img.png" ?>' width='140px' height='60px' />
            </td>
            <td style="text-align: center; border: none; padding: 10px; color: blue; margin: auto;">
                <h5 style="text-align: center;  letter-spacing: .4px; font-size:15px; font-family: Calibri;"><span style="font-size:15px; font-weight:600; padding-top:2px;"> <strong><?php if($data['firm_name']){ echo $data['firm_name']; }else{ echo "JEENA SIKHO LIFECARE LTD"; } ?></strong></span></h5>
                <p style="padding-top:-20px">
                    <span style="font-size:11px; font-weight:400;">
                    <?php echo $data['branchaddress']; ?><br>
                    Tehsil-<?php echo $data['branchtehsil']; ?>
                    Distt-<?php echo $data['branchdistrict']; ?>
                    </span></p>
                    <p style="padding-top:-10px">
                    <span style="font-size:11px; text-align:center;" >GSTIN/UIN : <strong><?php echo $data['gst_number']; ?></strong></span><br>
                    <span style="font-size:11px; text-align:center;">State Name : <strong><?php echo $data['branchstate']; ?>, Code : <?php echo $data['state_code']; ?></strong></span></p>
            </td>
            
            <td style="border: none;">
                    <img src='<?= FCPATH . 'public/'.$data['branch_logo'] ?>' width='110px' height='90px' style="float: right;" />
                </td>
            </tr>
    </table>
<?php  }else{ ?>
    <div style="text-align: center; border: none; padding: 10px; color: blue;">
        <img src='<?= FCPATH . "public/uploads/shuddhi_img.png" ?>' width='140px' height='60px' />
        <h5 style="text-align: center;  letter-spacing: .4px; font-size:15px; font-family: Calibri;"><span style="font-size:15px; font-weight:600; padding-top:2px;"> <strong><?php if($data['firm_name']){ echo $data['firm_name']; }else{ echo "JEENA SIKHO LIFECARE LTD"; } ?></strong></span></h5>
        <p style="padding-top:-20px">
            <span style="font-size:11px; font-weight:400;">
            <?php echo $data['branchaddress']; ?><br>
            Tehsil-<?php echo $data['branchtehsil']; ?>
            Distt-<?php echo $data['branchdistrict']; ?>
            </span></p>
            <?php if($data['sanklp_type'] !== 'advance' && $data['sanklp_type'] == 'mmb'){ ?>
            <p style="padding-top:-10px">
            <span style="font-size:11px; text-align:center;" >GSTIN/UIN : <strong><?php echo $data['gst_number']; ?></strong></span><br>
            <span style="font-size:11px; text-align:center;">State Name : <strong><?php echo $data['branchstate']; ?>, Code : <?php echo $data['state_code']; ?></strong></span></p> 
            <?php } ?>
    </div>
<?php } 
?>
    <div class="row" style="text-align: center; width: 100%; ">
        <h3 style="text-align: center; color: #28a745; letter-spacing: .4px; font-size:16px; font-family: Calibri;">
            <?php 
                if($data['sanklp_type'] == 'mmb'){
                    echo 'Madhumeh Mukt Bharat Program';
                }elseif($data['sanklp_type'] == 'advance'){
                    echo 'Jeena Sikho Payment Receipt';
                }else{
                    echo 'Shuddhi Membership Receipt';
                }
            ?>
        </h3>
    </div>
    <table width="100%" style="border:none;" >
        <tr>
            <td width="75%" style="border:none; padding:3px 10px 10px 10px; font-size: 12px;">
                <strong>Receipt No : </strong><?php echo $data['pwInstallId']; ?>
                <br />
                <?php if($data['sanklp_type'] !== 'advance'){ ?>
                    <strong>Start Date : </strong><?php echo date("d M Y", strtotime($data['pwcreatedat'])); ?>
                    <br />
                    <strong>Expire Date: </strong> <?php echo date("d M Y", strtotime($data['expire'])); ?> 
                <?php } ?>
            </td>
            <td width="25%" style="border:none!important; vertical-align: middle; padding:0px; font-size: 12px;">
                <strong>Date : </strong><?php echo date("d-m-Y"); ?>
            </td>
        </tr>
        
    </table>
    <table width="100%">
            <tr>
            <td colspan="2" width="100%" style="font-size:12px; padding:5px 10px; line-height: 18px;">
                    Patient Name<br>
                <strong><?php echo $data['patient_name']; ?></strong><br>
                    UHID: <strong><?php echo $data['patient_id']; ?></strong><br>
                Mobile : <strong><?php echo $data['contact_number']; ?></strong><br>
                Address : <strong><?= $data['address'] ?></strong><br>
                </tr>
    </table>
    <table width="100%" style="font-size: 11px;">
        <?php if($data['sanklp_type'] !== 'advance'){ ?>
        <tr style="font-size: 11px; ">
            <td colspan="5" style="text-align:left; padding: 5px 10px; border-bottom:none;"><strong>Staff Name</strong></td>
            <td style="border-bottom:none; text-align:center;"><strong> <?php echo $data['staff_name']; ?></strong></td>
        </tr>
        <tr style="font-size: 11px; ">
            <td colspan="5" style="text-align:left; padding: 5px 10px; border-bottom:none;"><strong>Employee Code</strong></td>
            <td style="border-bottom:none; text-align:center;"><strong> <?php echo $data['staff_code']; ?></strong></td>
        </tr> 
        <tr style="font-size: 11px; ">
            <td colspan="5" style="text-align:left; padding: 5px 10px; border-bottom:none;"><strong>Package</strong></td>
            <td style="border-bottom:none; text-align:center;"><strong> <?php echo $data['type'] . '<br />'. $data['discountBenefit']; ?></strong></td>
        </tr> 
        <?php } ?>
        <tr style="font-size: 11px;">
                <td  colspan="5"  style="font-size:12px; font-weight:bold; padding: 5px 10px; border-bottom:none;">Payable  Total ₹</td>
                <td style="font-size:11px; font-weight:bold; border-bottom:none; text-align:center;"><?php  echo $sum = array_sum(array_column(isJson($data['patient_wallet_installment']), 'deposit')); ?>
                </td>
        </tr>
        <?php if($data['sanklp_type'] !== 'advance'){ ?>
         <tr style="font-size: 11px;">
            <td  colspan="5"  style="font-size:12px; font-weight:bold; padding: 5px 10px; border-bottom:none;">Benefit ₹ (Additional Amount as per package)</td>
            <td style="font-size:11px; font-weight:bold; border-bottom:none; text-align:center;"><?php echo $data['benefit']."%" ?>
                <?php 
                    // if(isset($sum) && $sum ){
                    //     echo $sum + ($sum * $data['benefit']/100);
                    // }
                if($data['sanklp_type'] !== 'advance' && $data['sanklp_type'] !== 'mmb'){     
                    if(isset($sum) && $sum ){
                        $percentValue = !empty($data['benefit']) 
                            ? ($sum * $data['benefit']) / 100 
                            : 0;
                        echo " / ".$percentValue;   
                    }    
                }
                ?>
            </td>
        </tr> 
        <?php } ?>
        <?php if($data['sanklp_type'] !== 'advance'){ ?>
          <tr style="font-size: 11px;">
            <td  colspan="5"  style="font-size:12px; font-weight:bold; padding: 5px 10px; border-bottom:none;">Balance wallet amount including benefit ₹</td>
            <td style="font-size:11px; font-weight:bold; border-bottom:none; text-align:center;">
                <?php 
                     if(isset($sum) && $sum ){
                         echo $sum + ($sum * $data['benefit']/100);
                     }else{
                         echo 0.00;
                     }
                ?>
            </td>
        </tr> 
        <?php } ?>
        <?php if( $data['pending'] > 0 ){ ?>
            <tr style="font-size: 11px;">
                    <td  colspan="5"  style="font-size:12px; font-weight:bold; padding: 5px 10px; border-bottom:none;">Pending ₹</td>
                    <td style="font-size:11px; font-weight:bold; border-bottom:none; text-align:center;"><?php echo india_money_format($data['pending'] ); ?></td>
            </tr>
        <?php } ?>
        <?php if($data['sanklp_type'] !== 'advance' && $data['sanklp_type'] == 'mmb'){ ?>
        <tr style="font-size: 11px;">
            <td  colspan="5"  style="font-size:12px; font-weight:bold; padding: 5px 10px; border-bottom:none;">Remaining Amount in Patient Wallet ₹</td>
            <td style="font-size:11px; font-weight:bold; border-bottom:none; text-align:center;">
                <?php echo (int)$data['pwrm']; ?>
            </td>
        </tr>
        <?php } ?> 
        <tr style="font-size: 11px;">
            <td  colspan="6"  style="font-size:11px; font-weight:bold; padding: 5px 10px; border-bottom:none;">Amount in Words :  <?php 
                if($data['min'] > 0 && $data['max'] > 0 ){
                    echo numberToWords($sum); 
                }else{
                    echo numberToWords($data['amount'] - $data['pending']); 
                }
                ?> 
            </td>
        </tr>
        <?php 
            if(isset($data['patient_wallet_installment']) && !empty($data['patient_wallet_installment']) && $history = isJson($data['patient_wallet_installment']) ){

                $payment = $data['payment'];
                if(!empty($payment)) {
                    $payment = json_decode($payment, true);

                    $tempArray = [];

                    // reshape json
                    foreach($payment as $key => $value){

                        foreach($value as $childKey => $childValue){

                            $tempArray[$childKey][$key] = $childValue;
                        }
                    }

                    $history = [];

                    $offlineAmount = 0;
                    $offlineRow = [];

                    foreach($tempArray as $value){

                        $mode   = trim($value['payment_mode'] ?? '');
                        $method = trim($value['payment_method'] ?? '');

                        // skip blank rows
                        if($mode == '' || $method == ''){
                            continue;
                        }

                        // merge offline
                        if($mode == 'offline'){

                            $offlineAmount += (float)($value['amount'] ?? 0);

                            $offlineRow = [
                                'payment_mode'     => 'offline',
                                'payment_method'   => 'Cash',
                                'transaction_id'   => '',
                                'amount'           => 0,
                                'transaction_date' => $data['trans_data'] ?? ''
                            ];

                        }else{

                            $history[] = $value;
                        }
                    }

                    // append merged offline row
                    if($offlineAmount > 0){

                        $offlineRow['amount'] = $offlineAmount;

                        $history[] = $offlineRow;
                    }
                }

                echo "<tr><td style='text-align: center; font-size: 15px; font-weight: 800; padding:20px;' colspan='6'>Mode of Payment</td></tr>";
                echo "<tr style='background: #17a2b8; ' >
                    <td style='text-align: center;' >Deposit</td>
                    <td style='text-align: center;' >Payment Method</td>
                    <td style='text-align: center;' >Payment Date</td>
                    <td style='text-align: center;' colspan='3' >Transaction ID</td>
                </tr>";
                foreach($history as $value) {

                    $amt        = $value['amount'] ?? ($value['deposit'] ?? 0);
                    $trans_date = $value['transaction_date'] ?? ($data['trans_data'] ?? '');
                    $method     = $value['payment_method'] ?? ($value['payment_medthod'] ?? 'N/A');
                    $trans_id   = $value['transaction_id'] ?? '';

                    // Razorpay
                    if($method == 'razarpay_pos_mancine'){

                        $method = "Razorpay POS";

                        $rrn = $value['rrNumber'] ?? '';

                        if(!empty($rrn)){
                            $trans_id .= " - RRN: {$rrn}";
                        }
                    }

                    // ICICI
                    if($method == 'icici_pos_machine'){

                        $method = "ICICI POS";

                        $rrn = $value['rrNumber'] ?? '';

                        if(!empty($rrn)){
                            $trans_id .= " - RRN: {$rrn}";
                        }
                    }

                    // Other
                    if($method == 'Other' && !empty($value['other_method'])){

                        $method .= " - {$value['other_method']}";
                    }

                    // PayU label cleanup
                    if($method == 'PayU'){
                        $method = 'PayU';
                    }

                    $trans_date = !empty($trans_date) ? date('d-m-Y', strtotime($trans_date)) : 'N/A';

                    $remark = $value['remark'] ?? 'N/A';

                    echo "
                    <tr>
                        <td style='text-align:center;'>{$amt}</td>
                        <td style='text-align:center;'>{$method}</td>
                        <td style='text-align:center;'>{$trans_date}</td>
                        <td style='text-align:center;' colspan='3'>{$trans_id}</td>
                    </tr>";
                }
            }
        ?>
    </table>
    <?php if($data['sanklp_type'] !== 'advance'){ ?>
     <p style="font-size:10px; padding:-10px 0px; text-align:center; border:0px solid #000;"> Note: In case of a refund, all availed benefits will be forfeited, and the amount corresponding to those benefits will be deducted from the original amount paid at the time of first registration.</p> 
    <?php } ?>
    <?php if($data['sanklp_type'] != 'advance' && $data['sanklp_type'] != 'mmb'){?>
    <h6 style="padding:10px 10px; border:0px solid #000;">Shuddhi Membership Terms & Conditions</h6>
    <ol style="font-size:8px; border:0px solid #000;">
        <li>The membership is valid for a fixed period from the date of issue, as per the package selected.</li>
        <li>The membership fee will be as applicable to the chosen package.</li>
        <li>Each membership includes an additional benefit credited to the patient’s virtual wallet, the value of which will be calculated as a percentage of the membership fee.</li>
        <li>The total amount credited to the virtual wallet can only be used for the payment of medicines received from Jeena Sikho-Lifecare Ltd.</li>
        <li>The membership fee is strictly non-refundable.</li>
        <li>The balance in the virtual wallet is exclusively for the purchase of medicines and cannot be used for availing medical services and treatments.</li>
        <li>The company reserves the right to forfeit all benefits if the membership is not utilized within the stipulated validity period.</li>
        <li>The patient is responsible for safekeeping this slip as a record of their membership.</li>
        <li>Jeena Sikho-Lifecare Ltd. reserves the right to modify these terms and conditions at any time. Any updates will be communicated to the patient or published on the company’s official website.</li>
    </ol>
    <?php } ?>   
    <p style="font-size:10px; padding:10px 0px; text-align:center; border:0px solid #000;"> This is the computer generated slip  no need stamp signature required.</p>
</div><!-- container -->
<!-- partial -->