
<?php 

if (isset($discount_status) && $discount_status !== 'approved') {
    $_discount = 0;
}

$checkWalletExist = [];
if($walletPackage){
    $checkWalletExist = array_values(array_filter($walletPackage, function($value){
        return ($value->sanklp_type !== 'advance')?$value:[];
    }));
}
if(!isset($_GET['arogya_token']) && !$_discount && !$checkWalletExist ){
    $_GET['arogya_token'] = encrypt("{$patientAgDetails['contact_number']}_{$patientAgDetails['uhid']}");
    echo "<tr class='d-none'>
            <td><input name='arogyaToken[token]' value='{$_GET['arogya_token']}' type='hidden' /></td>
            <td><input name='arogyaToken[applyCoinDeduction]' value='0' type='hidden' /></td>
            </tr>";
}

if( ( !$checkWalletExist ) && isset($arogyaCoins['coins']) && $arogyaCoins['isArogyaActive'] && !$_discount && substr($arogyaCoins['card'], 0, 4) != '2000' ){ 
    $GET_Arogya = $_GET;
    //$deductionArogyaPoint = (isset($GET_Arogya['arogya_token']))?deductionArogyaPoint($GET_Arogya['arogya_token']): '';
    $deductionArogyaPoint = (isset($GET_Arogya['__arogya']))?decrypt($GET_Arogya['__arogya']): '';

    $cardDiscount = cardType(['uhid' => $patientAgDetails['uhid'], 'phone' => $patientAgDetails['contact_number']]);

    if($cardDiscount['benifit'] > 0 && $cardDiscount['type'] !== 'JS_Health_Card' ){ 
            $cardName = "Swadeshi Health";
        ?>
        <tr>
            <th colspan="<?= $colSpan ?>" class="text-right"><?php echo "{$cardName} Card Applied — <span class='text-danger'>{$cardDiscount['benifit']}%</span> Discount Added." ?></th>
            <td class='discountApply'>
                <?php echo $_discount = ($totalPayableAmt * $cardDiscount['benifit']/100);  ?>
            </td>
        </tr>
        <tr>
            <th colspan="<?= $colSpan ?>" class="text-right">Outstanding</th>
            <td class='outStanding'><b><?= $totalPayableAmt = $totalPayableAmt - $_discount;  ?></b></td>
        </tr>
    <?php }
    ?>
    <tr>
        <th colspan="<?= $colSpan ?>" class="text-right text-success">Apply Swadeshi Health Points <span class='jsHealthDeduction'><?= $deductionArogyaPoint ?></span></th>
        <td>
            <input name='arogyaToken[token]' value="<?= $GET_Arogya['arogya_token']??'' ?>" type="hidden" />  
            <div class='input-group arogyaPointsBox'>
                <div class="layout-switch d-flex">
                    <?php if(!isset($GET_Arogya['__arogya_apply']) || $GET_Arogya['__arogya_apply'] == 0){ ?>
                        <input type="radio" id="hori-switch" class='arogyaActive' name="arogyaActive" value="0" checked />
                        <label for="hori-switch">No</label>
                        <input type="radio" id="vert-switch" class='arogyaActive' name="arogyaActive" value="1" />
                        <label for="vert-switch">Yes</label>
                        <div class='otpButtonForarogya' style='margin-left: 10px;'></div>
                    <?php }else{
                        $remove = base_url($_SERVER['REDIRECT_URL']);
                        echo "<a href='{$remove}' style='padding: 3px 15px; vertical-align: baseline;' class='removeArogya btn btn-danger text-light'>Remove</a>";
                    } ?>
                </div>
            </div>
        </td>
    </tr>
    <?php   
            $applyCoinDeduction = 0;
            if(isset($GET_Arogya['__arogya_apply']) && $GET_Arogya['__arogya_apply'] == 1){ 
                
                if(!$walletPackage){
                    $outAmount = (isset($outStanding) && $outStanding > 0)? $outStanding: $totalPayableAmt;

                    if($deductionArogyaPoint > $outAmount ){ 
                        ?>
                        <tr>
                            <th colspan="<?= $colSpan ?>" class='text-right text-info'>Deduction Coins</th>
                            <td class='outStanding'><b><?php echo $applyCoinDeduction = $outAmount; $totalPayableAmt = $totalPayableAmt - $applyCoinDeduction; ?></b></td>
                        </tr>
              <?php }else{ $applyCoinDeduction = $deductionArogyaPoint; $outStanding = $outAmount - $deductionArogyaPoint; ?>
                        <tr>
                            <th colspan="<?= $colSpan ?>" class='text-right text-danger'>Outstanding</th>
                            <td class='outStanding'><?= $totalPayableAmt = $outStanding ?></td>
                        </tr>
              <?php }        
                }else{
                    /* wallet Exist */
                    $outStanding = $totalPayableAmt;
                    if($deductionArogyaPoint > $outStanding ){ ?>
                        <tr>
                            <th colspan="<?= $colSpan ?>" class='text-right text-info'>Deduction Coins</th>
                            <td class='outStanding'><b><?php echo $applyCoinDeduction = $outStanding; $totalPayableAmt = $totalPayableAmt - $applyCoinDeduction; ?></b></td>
                        </tr>
                    <?php 
                        $outStanding = 0;
                    }else{ ?>
                        <tr>
                            <th colspan="<?= $colSpan ?>" class='text-right text-info'>Deduction Coins</th>
                            <td class='outStanding'><b><?= $applyCoinDeduction = $deductionArogyaPoint; ?></b></td>
                        </tr>
                        <tr>
                            <th colspan="<?= $colSpan ?>" class='text-right text-danger'>Outstanding</th>
                            <td class='outStanding'><b><?=  $totalPayableAmt = $outStanding - $deductionArogyaPoint ?></b></td>
                        </tr>
             <?php }
                }
                
            }
            echo "<input name='arogyaToken[applyCoinDeduction]' value='{$applyCoinDeduction}' type='hidden' />";
            ?>
    <?php section('script') ?>
        <script>
            let otpTimer = null; 
            $(document).on('change', "input[name=arogyaActive]", function(e){
                if (otpTimer) {
                    clearInterval(otpTimer);
                    otpTimer = null;
                }
                $('.otpButtonForarogya').html("");
                if($(this).val() == 1){
                    let html = `<button style='padding: 3px 15px; vertical-align: baseline;'  
                                class='btn btn-primary text-light customPopup sendOtpForArogya'  
                                data-url='arogya/verifyCoins' 
                                data-id='<?= $patientArr['uhid'] ?>'>Send OTP</button>`;
                    $('.otpButtonForarogya').html(html);
                }
            });
            $(document).on('click', '.sendOtpForArogya', function() {
                if (otpTimer) {
                    clearInterval(otpTimer);
                    otpTimer = null;
                }
                let btn = $(this);
                let parentDiv = btn.closest('div');
                let originalBtn = btn.clone(true);
                let appendHtml = `<button class="btn btn-primary text-light resentOtp" 
                                style="padding: 3px 15px; vertical-align: baseline;">
                                Resend 60</button>`;
                parentDiv.html(appendHtml);
                let count = 60;
                otpTimer = setInterval(() => {
                    count--;
                    parentDiv.children().html(`Resend ${count}`);

                    if (count === 0) {
                        clearInterval(otpTimer);
                        otpTimer = null;
                        parentDiv.html(originalBtn);
                    }
                }, 1000);
            });
        </script>
    <?php end_section() ?>
<?php }?>