<?php
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
$voucherDetails = _allSession('voucherDetails');
if( isset($voucherDetails['type']) && in_array($voucherDetails['type'], ['opd_consultation'])){
    //echo '<table class="table">';
}
$btntext = 'Apply';
$btncolor = 'success';
$vCode =  $readonly = '';

$voucherDiscount = 0;
if (voucher_types($voucherDetails['type']??'') && segment(4) == $voucherDetails['patient_id'] ) {
    $isGift = gift_voucher_clause($voucherDetails, 771);
    $isMedicineDiscount = $voucherDetails['type'] == 'medicine_discount';
    if(isset($productMedicines)){
        $invalidItems = array_filter($productMedicines, fn($item) => $item['product_id'] != 771);
    }

    // if (($isMedicineDiscount == 'medicine_discount' && $voucherDetails['type'] == 'medicine_discount')
    //         || (_allSession('type') && _allSession('type') == 'medicine_discount') ) {
    //         if ($totalPayableAmt > 500) {
    //             $this->session->unset_userdata('voucherDetails');
    //             echo "<script>window.location.reload();</script>";
    //         }
    // }

    if(isset($PatientServiceList)){
        $invalidServices = array_filter($PatientServiceList, fn($item) => $item['service_subcategory'] == 'CONSULTANCY');
    }

    if (($isGift && !$invalidItems ) || $isMedicineDiscount || (isset($invalidServices) && !$invalidServices) || $voucherDetails['type'] == 'opd_consultation' ) {
        $btntext = 'Remove';
        $btncolor = 'danger';
        $readonly = 'readonly';
        $vCode = base64_decode($voucherDetails['v_code']);
        $voucherDetails['appliedType'] = $voucherDetails['type'];
    }

    if ($isGift) {
        if (!$invalidItems) {
            $voucherDiscount = array_column($productMedicines, 'price');
            $voucherDiscount = (float)reset($voucherDiscount) - 0.01;
        }
    }

    if ($isMedicineDiscount) {
        $disPer = rtrim($voucherDetails['benefit'], "%");
        $voucherDiscount = ($totalPayableAmt * (float)$disPer) / 100;
        if($voucherDiscount > 500){
            $voucherDiscount = 500;
        }
    }

    if( isset($invalidServices) && !$invalidServices && isset($voucherDetails['type']) && $voucherDetails['type'] == 'panchkarma_therapy' ){
        $disAmount = ltrim($voucherDetails['benefit'], '₹');
        $voucherDiscount = $disAmount;
    }

    if($voucherDetails['type'] == 'opd_consultation'){
        $disAmount = ltrim($voucherDetails['benefit'], '₹');
        $voucherDiscount = $disAmount;
    }
}
$colSpan = isset($colSpan)?$colSpan:'';
echo "<tr>
        <th class='text-right' colspan='{$colSpan}'>Enter Voucher Code or Mobile Number</th>
        <td>
            <div class='input-group'>
                <input value='{$vCode}' oninput='checkAlphaNumeric(this)' class='form-control' {$readonly} />
                <div class='input-group-append'>
                    <span class='input-group-text bg-{$btncolor} text-light p-0 px-3 cursor-pointer actionOnVoucher'>{$btntext}</span>
                </div>
            </div>
        </td>
    </tr>";
if($vCode){
    echo "<tr>
            <th class='text-right' colspan='{$colSpan}'>Voucher Discount</th>
            <td><span class='discountApply'>{$voucherDiscount}</span> <br/> ({$voucherDetails['message']}) </td>
        </tr>";
    //$voucherDiscount = ltrim($voucherDetails['benefit'], '₹');
    $totalPayableAmt = (isset($totalPayableAmt))?round($totalPayableAmt - $voucherDiscount, 2): 0;
    $hiddenVoucher = encrypt(json_encode($voucherDetails));
    $inputHiddenVoucher = "<input type='hidden' value='{$hiddenVoucher}' name='voucherDetails' />";
    echo "<tr>
                <th class='text-right' colspan='{$colSpan}'>Final Amount {$inputHiddenVoucher}</th>
                <td class='outStanding'>{$totalPayableAmt}</td>

            </tr>";
}

if(isset($voucherDetails['type']) && in_array($voucherDetails['type'], ['opd_consultation'])){
    //echo '</table>';
}