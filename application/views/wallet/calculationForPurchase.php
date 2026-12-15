

<?php 

$walletPackage = releaseAmountForTPA($patientArr['uhid'], $walletPackage);

$colSpan = (isset($isServices) && $isServices  )?"4":"6"; 
$colSpan = (segment(1) == 'clinic')?6: $colSpan;

include APPPATH . 'views/voucher/applyVoucher.php';
if(isset($patientArr['patient_type']) && in_array($patientArr['patient_type'], ['NORMAL']) && empty($voucherDetails) ){
    include APPPATH."views/arogya/applyCoins.php";
}

?>

<tr>
    <input type="hidden" name="recieved_amount" value="<?= $totalPayableAmt  ?>" >
<?php
/* error_reporting(E_ALL);
ini_set('display_errors', 1);  */

/* cashless start */
if(isset($patientArr['patient_type']) && $isServices && in_array($patientArr['patient_type'], ['TPA', 'TPA (Private Insurance)']) ){
    echo "<tr><th colspan='{$colSpan}' class='text-right'>Is CashLess</th>";
    echo "<td>
            <div class='form-group'>
                <label for='cashlessNo' class='cursor-pointer'>No</label>
                <input id='cashlessNo' type='radio' value='no' checked class='cursor-pointer' name='isCashless'/> 
                <label for='cashlessYes' class='cursor-pointer'>Yes</label>
                <input type='radio' value='yes' name='isCashless' class='cursor-pointer' id='cashlessYes'/>
            </div>
            <div class='form-group' id='cashLessInput' style='display: none;'>
                <div class='input-group' >
                    <input type='text' class='form-control' id='cashLlessAmount' oninput='onlyNumberWithPoint(this, 100)' >
                    <div class='input-group-append' >
                        <span class='input-group-text' style='padding: 0.187rem .70rem !important;' id='basic-addon2'>%</span>
                    </div>
                </div>
            </div>
                <script>
                    document.querySelector('#cashLlessAmount').addEventListener('keyup', function(){
                        let totalPayableAmt = document.querySelector('input[name=recieved_amount]').value;
                        let dueAmount = (totalPayableAmt * this.value /100);
                        document.querySelector('#due_amount').value = dueAmount;
                    });
        
                    let cashLessInput = document.getElementById('cashLessInput');
                    let voucherApply = document.querySelector('#voucherApply');
                    document.querySelectorAll('input[name=isCashless]').forEach(input => {
                        input.addEventListener('change', function () {
                            if (this.checked && this.value === 'yes') {
                                cashLessInput.style.display = 'block';
                                if(voucherApply){
                                    document.querySelector('#voucherApply').style.display = 'none';
                                }
                            } else {
                                cashLessInput.style.display = 'none';
                                if(voucherApply){
                                    document.querySelector('#voucherApply').style.display = 'contents';
                                }
                            }
                        });
                    });
                    
                </script>
            </td>
        </tr>
        ";
} 

/* cashless end */

$pendingAmount = $walletHistory = [];
if( $walletPackage ){
    __checkAndUpdateWallet($walletPackage);
    $isServices = $isServices??false;

    
    $payAmount = $totalPayableAmt;
    
    $walletList = $walletPackage;
    if( isset($_GET['selectedPackage']) && !empty($_GET['selectedPackage']) && !$isServices ){
        $decodeString = base64_decode($_GET['selectedPackage']);
        if($decodeString){
            $explodeString = explode('_', $decodeString);
            $walletList = array_filter(array_map(function($value) use($explodeString){
                return in_array($value->pwid, $explodeString)?$value:[];
            },$walletList));
        }
    }

    

    if($isServices){
        $walletList = array_filter($walletList, function($value){
            return $value->sanklp_type == 'advance';
        });

        if( isset($_GET['selectedServices']) && !empty($_GET['selectedServices']) && $isServices ){
            $decodeString = base64_decode($_GET['selectedPackage']);
            if($decodeString){
                $explodeString = explode('_', $decodeString);
                $walletList = array_filter(array_map(function($value) use($explodeString){
                    return in_array($value->pwid, $explodeString)?$value:[];
                },$walletList));
            }
        }

    }

    if($walletList){
        foreach($walletList as $key => $value){
            if( $value->expire > date('Y-m-d h:i:s') && $value->status && $value->pwrm > 0  ){
                $walletHistory[$key]['actualWalletAmount'] = $value->pwrm;
                $walletHistory[$key]['pending'] = $value->pending;
                if($value->pending > 0){
                    $value->pwrm = ($value->pwrm - $value->amount * 10/100);
                }
                
                $walletHistory[$key]['medicinePrice'] =  $orignalAmount;
                $walletHistory[$key]['walletId'] =  $value->pwid;
                $walletHistory[$key]['package'] =  $value->type;
                $walletHistory[$key]['discount%'] =  $value->discount."%";
                $walletHistory[$key]['walletAmount'] =  _nf($value->pwrm);
                $realAmount = ($value->pwrm/(1-$value->discount/100));

                $walletHistory[$key]['deductionLimit'] =  $realAmount;
    
                $pendingAmount[$value->pwid] = $value->pending;



                if( $payAmount  > $realAmount ){
                    $walletHistory[$key]['applyDiscount'] = _nf($realAmount - $value->pwrm);
                    $walletHistory[$key]['remaining'] = 0;
                    $walletHistory[$key]['deductionInWallet'] =  _nf($value->pwrm);
                    $walletHistory[$key]['outStanding'] =  _nf($payAmount  - $realAmount);
                    // if( $value->sanklp_type == 'advance' && isset($_discount) && $_discount > 0 ){
                    //     $walletHistory[$key]['applyDiscount'] = $_discount;
                    //     $walletHistory[$key]['deductionInWallet'] =  _nf($value->pwrm - $_discount);
                    //     $walletHistory[$key]['outStanding'] =  _nf(($payAmount  - $realAmount) - $_discount );
                    //     if($walletHistory[$key]['outStanding'] > 0){
                    //         $walletHistory[$key]['deductionInWallet'] =  _nf($value->pwrm);
                    //         $walletHistory[$key]['applyDiscount'] = 0;
                            
                    //     }

                    // }
                    
                    $payAmount = _nf($payAmount - $realAmount);
                }else{
                    $walletHistory[$key]['applyDiscount'] = _nf($payAmount * $value->discount/100);
                    $walletHistory[$key]['remaining'] = _nf($value->pwrm - ($payAmount - ($payAmount * $value->discount/100) ));
                    $walletHistory[$key]['deductionInWallet'] = _nf($payAmount - ($payAmount * $value->discount/100));
                    // if( $value->sanklp_type == 'advance' && isset($_discount) && $_discount > 0 ){
                    //     $walletHistory[$key]['applyDiscount'] = $_discount;
                    //     $walletHistory[$key]['deductionInWallet'] =  _nf($payAmount - $_discount);
                    //     $walletHistory[$key]['remaining'] = _nf($value->pwrm - $walletHistory[$key]['deductionInWallet']);
                    // }
                    $walletHistory[$key]['outStanding'] =  0;
                    $payAmount = 0;
                    break;
                }
            }
        }
    }
}
$pendingAmount = array_values(array_filter($pendingAmount));

if($walletHistory){
     
     $finalAmount = 0;
     $outStanding = 0;
     $applyDiscount = 0;
     foreach($walletHistory as $key => $value){ 
        $finalAmount += $value['deductionInWallet'];
        $outStanding = $value['outStanding'];
 ?>
        <tr>
            <th colspan="<?= $colSpan ?>" class="text-right text-success"><?= $value['package'] ?></th>
            <td><?= $value['walletAmount'] ?></td>
        </tr>
        <?php if(isset($walletHistory[$key-1]['outStanding'])){ ?>
            <tr>
                <th colspan="<?= $colSpan ?>" class="text-right">Outstanding</th>
                <td ><?= $walletHistory[$key-1]['outStanding'] ?></td>
            </tr>
        <?php } ?>
        <tr>
            <th colspan="<?= $colSpan ?>" class="text-right">Discount (<?= $value['discount%'] ?>)</th>
            <td class='discountApply'><?= $value['applyDiscount'] ?></td>
        </tr>
        <tr>
            <th colspan="<?= $colSpan ?>" class="text-right">Deduction</th>
            <td><?= $value['deductionInWallet'] ?></td>
        </tr>
<?php $applyDiscount += $value['applyDiscount']; }

    $arrayEncode = encrypt(json_encode($walletHistory));

    echo "<tr>
            <th class='text-right' colspan='{$colSpan}'>Total Deduction From Wallet (₹)</th>
            <td style='box-shadow: rgb(204, 219, 232) 3px 3px 6px 0px inset, rgba(255, 255, 255, 0.5) -3px -3px 6px 1px inset;' class='text-success' >
                <input type='hidden' name='walletHistory' value='{$arrayEncode}' />                
                {$finalAmount}
            </td>
        </tr>";
    echo ($outStanding > 0)?"<tr><th class='text-right text-danger' colspan='{$colSpan}'>OutStanding (₹)</th><td class='outStanding'>{$outStanding}</td></tr>":'';

}
?>

    <th colspan="<?= $colSpan ?>" class="text-right"> Due Amount (₹)</th>
    <td><input type="text" name="due_amount"  id="due_amount"  value="0" class="form-control" readonly></td>
</tr>
<?php $this->load->view('blocks/mmbDoctorPitch', ['PatientMedicine' => $PatientMedicine]); ?>











