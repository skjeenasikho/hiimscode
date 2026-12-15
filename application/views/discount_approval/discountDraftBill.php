<?php
$login_id = (int) (_allSession('id') ?: 0);
$group_id = (int) (_allSession('group_id') ?: 0);
$canTakeAction = !empty($can_approve);

$level = (int) ($approval['required_level'] ?? 0);

$firstStatus = (int) ($approval['first_status'] ?? 0);
$secondStatus = (int) ($approval['second_status'] ?? 0);
$thirdApproved = (int) ($approval['third_status'] ?? 0) === 1;

$discountAlreadyApproved = (
    $level >= 1 &&
    (
        $firstStatus === 1 ||
        $secondStatus === 1 ||
        $thirdApproved
    )
);

// Lock only discount editing, not approval actions.
$discountReadonly = !$canTakeAction || $discountAlreadyApproved || ($data['status'] ?? '') !== 'pending';

$activeStage = $active_stage ?? null;
$availableStages = $available_stages ?? [];

$stageLabels = [
    'manager' => 'Branch Manager',
    'doctor' => 'Doctor',
    'head_office' => 'Head Office'
];

$stageStatus = [
    'manager' => $firstStatus,
    'doctor' => $secondStatus,
    'head_office' => (int) ($approval['third_status'] ?? 0)
];

$currentUserAlreadyUpdated = false;

if ($activeStage && isset($stageStatus[$activeStage])) {
    $currentUserAlreadyUpdated = $stageStatus[$activeStage] !== 0;
}

/*
|--------------------------------------------------------------------------
| Discount
|--------------------------------------------------------------------------
*/
$discountPercentage = (float) ($data['discount_percentage'] ?? 0);
$discountFixed      = (float) ($data['discount_fixed'] ?? 0);
$totalAmount        = (float) ($data['total_amount'] ?? 0);

$isPercentage = $discountPercentage > 0;

// $fieldName = $isPercentage
//     ? 'discount_percentage'
//     : 'discount_fixed';

$discountValue = $isPercentage
    ? $discountPercentage
    : $discountFixed;

// $finalAmount = $isPercentage
//     ? $totalAmount - (($totalAmount * $discountPercentage) / 100)
//     : $totalAmount - $discountFixed;

$discountAmount = $isPercentage
    ? ($totalAmount * $discountPercentage) / 100
    : $discountFixed;

$finalAmount = $totalAmount - $discountAmount;


/*
|--------------------------------------------------------------------------
| Discount limits
|--------------------------------------------------------------------------
| Franchise Level 2: Doctor can approve maximum 10%.
| Franchise Level 3: Head Office can approve up to bill amount.
| Non-franchise: Follow configured tier percentage AND amount.
*/

$billTotal = max(0, (float) $totalAmount);

// Passed from discountViewContext().
$isFranchise = !empty($is_franchise);

$maxDis = 100.0;
$maxAmt = $billTotal;

if ($isFranchise) {

    if ($level === 2) {
        $maxDis = 10.0;
        $maxAmt = $billTotal * 0.10;
    }
} elseif ($level < 3 && !empty($tier)) {

    $maxDis = min(
        100.0,
        max(0.0, (float) ($tier['percentage'] ?? 100))
    );

    $tierAmount = max(
        0.0,
        (float) ($tier['amount'] ?? $billTotal)
    );

    if (
        $level === 0 &&
        ($data['discount_type'] ?? '') === 'product'
    ) {
        $tierAmount = min($tierAmount, 500);
    }

    $maxAmt = min(
        $billTotal,
        $tierAmount,
        ($billTotal * $maxDis / 100)
    );
} else {

    // Level 3 without a configured tier.
    $maxDis = 100.0;
    $maxAmt = $billTotal;
}

// Effective percentage limit must also respect the amount cap.
$maxDis = $billTotal > 0
    ? min($maxDis, ($maxAmt / $billTotal) * 100)
    : 0;


/*
|--------------------------------------------------------------------------
| Draft bill totals
|--------------------------------------------------------------------------
*/
$medicineTotal = 0;
$medicineQty   = 0;

if (!empty($medicine)) {

    foreach ($medicine as $med) {

        // if (!empty($med['order_id'])) {
        //     continue;
        // }

        $qty   = (float) ($med['qty'] ?? 0);
        $price = (float) ($med['price_with_gst'] ?? 0);

        $medicineQty   += $qty;
        $medicineTotal += ($price * $qty);
    }
} else {

    foreach ($services as $service) {

        // if (!empty($service['order_id'])) {
        //     continue;
        // }

        $qty   = (float) ($service['total'] ?? 0);
        $price = (float) ($service['service_price'] ?? 0);

        $medicineQty   += $qty;
        $medicineTotal += ($price * $qty);
    }
}

$medicineTotal = round($medicineTotal, 2);
?>

<style>
    .section-title {
        font-size: 18px;
        font-weight: 600;
        margin: 18px 0 10px;
    }

    .details-table td {
        vertical-align: middle;
    }

    .medicine-table th {
        background: #f1f3f5;
        white-space: nowrap;
    }

    .medicine-table td,
    .medicine-table th {
        vertical-align: middle;
    }

    .approval-status {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 4px;
        font-size: 13px;
        font-weight: 600;
    }

    .status-approved {
        color: #155724;
        background: #d4edda;
    }

    .status-rejected {
        color: #721c24;
        background: #f8d7da;
    }

    .status-pending {
        color: #856404;
        background: #fff3cd;
    }

    .dpx {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 20px;
    }

    .option-input {
        appearance: none;
        -webkit-appearance: none;
        width: 20px;
        height: 20px;
        min-width: 20px;
        min-height: 20px;
        margin: 0 6px 0 0;
        padding: 0;
        background: #cbd1d8;
        border: 2px solid #adb5bd;
        border-radius: 5px;
        cursor: pointer;
        position: relative;
        display: inline-block;
        vertical-align: middle;
    }

    .option-input:checked {
        background: #0b6c4b;
        border-color: #0b6c4b;
    }

    .option-input:checked::before {
        content: '✓';
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -53%);
        color: #fff;
        font-size: 16px;
        font-weight: 700;
    }

    .final-amount {
        font-size: 18px;
        font-weight: 700;
    }
</style>


<div class="modal-dialog" style="max-width: 1200px; width: 95%;">

    <form
        id="discountApprovalForm"
        action="<?= base_url('discount_approval/discountApproveAdminModal') ?>"
        method="post">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title">
                    Discount Approval
                </h5>

                <button
                    type="button"
                    class="close"
                    data-dismiss="modal">
                    <span>&times;</span>
                </button>

            </div>


            <div class="modal-body">

                <!-- ========================================================= -->
                <!-- PATIENT DETAILS -->
                <!-- ========================================================= -->

                <?php
                $discountViaLabels = [
                    'poor_patient'            => 'Poor Patient',
                    'camp_patient'            => 'Camp Patient',
                    'round_off'               => 'No Change (Round Off)',
                    'staff_employee_discount' => 'Staff/Employee Discount',
                    'special_discount'        => 'Special Discount',
                    'insurance_company'      => 'Insurance Company',
                ];

                $discountVia = $data['discount_via'] ?? '';

                $escape = static function ($value) {
                    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
                };

                $display = static function ($value) use ($escape) {
                    return $escape(
                        $value !== null && trim((string) $value) !== '' ? $value : 'N/A'
                    );
                };

                $visitDate = 'N/A';
                if (!empty($data['visit_date'])) {
                    $timestamp = strtotime($data['visit_date']);
                    if ($timestamp !== false) {
                        $visitDate = date('d-m-Y', $timestamp);
                    }
                }
                ?>

                <div class="section-title mt-0">
                    Patient Details
                </div>

                <table class="table table-bordered details-table">
                    <tbody>
                        <tr>
                            <td><b>Name</b></td>
                            <td><?= $display(ucfirst($data['patient_name'] ?? '')) ?></td>

                            <td><b>UHID</b></td>
                            <td><?= $display($data['uhid'] ?? null) ?></td>
                        </tr>

                        <tr>
                            <td><b>Type</b></td>
                            <td><?= $display(ucfirst($data['discount_type'] ?? '')) ?></td>

                            <td><b>Requested By</b></td>
                            <td><?= $display($data['pharma_name'] ?? null) ?></td>
                        </tr>

                        <?php /*
                        <tr>
                            <td><b>Discount Via / For</b></td>
                            <td colspan="3">
                                <?= $display($discountViaLabels[$discountVia] ?? $discountVia) ?>
                            </td>
                        </tr>

                        <?php if ($discountVia === 'camp_patient'): ?>
                            <tr>
                                <td><b>Visit Date</b></td>
                                <td colspan="3"><?= $escape($visitDate) ?></td>
                            </tr>
                        <?php endif; ?>

                        <?php if ($discountVia === 'staff_employee_discount'): ?>
                            <tr>
                                <td><b>Staff / Emp. JS ID</b></td>
                                <td><?= $display($data['emp_id'] ?? null) ?></td>

                                <td><b>Relation</b></td>
                                <td><?= $display(ucfirst($data['staff_relation'] ?? '')) ?></td>
                            </tr>
                        <?php endif; */?>

                        <tr>
                            <td><b>Remarks</b></td>
                            <td colspan="3">
                                <?= nl2br($display($data['discount_remark'] ?? null)) ?>
                            </td>
                        </tr>
                    </tbody>
                </table>


                <!-- ========================================================= -->
                <!-- DRAFT BILL -->
                <!-- ========================================================= -->

                <div class="section-title">
                    Bill Details
                </div>


                <?php if (!empty($medicine)): ?>

                    <!-- MEDICINE -->

                    <div class="table-responsive">

                        <table class="table table-bordered table-sm medicine-table">

                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Medicine</th>
                                    <th>Qty</th>
                                    <th>Doctor</th>
                                    <th>Dosage</th>
                                    <th>Frequency</th>
                                    <th>Days</th>
                                    <th>Remark</th>
                                    <th>Price</th>
                                    <th>Total</th>
                                    <th>Date</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php
                                $sr = 1;
                                ?>

                                <?php foreach ($medicine as $c): ?>

                                    <?php
                                    // if (!empty($c['order_id'])) {
                                    //     continue;
                                    // }

                                    $qty   = (float) ($c['qty'] ?? 0);
                                    $price = (float) ($c['price_with_gst'] ?? 0);

                                    $medTotal = $price * $qty;
                                    ?>

                                    <tr>

                                        <td>
                                            <?= $sr++ ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($c['medicine_name'] ?? 'N/A') ?>
                                        </td>

                                        <td>
                                            <?= $qty ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($doctorName ?? 'N/A') ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($c['dosage'] ?? '') ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($c['frequency'] ?? '') ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($c['days'] ?? '') ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($c['remark'] ?? '') ?>
                                        </td>

                                        <td>
                                            ₹<?= number_format($price, 2) ?>
                                        </td>

                                        <td>
                                            ₹<?= number_format($medTotal, 2) ?>
                                        </td>

                                        <td>
                                            <?= !empty($c['created_at'])
                                                ? date('d-m-Y h:i A', strtotime($c['created_at']))
                                                : 'N/A'
                                            ?>
                                        </td>

                                    </tr>

                                <?php endforeach; ?>


                                <?php if ($sr === 1): ?>

                                    <tr>
                                        <td
                                            colspan="11"
                                            class="text-center text-muted py-4">
                                            No medicine records found.
                                        </td>
                                    </tr>

                                <?php endif; ?>

                            </tbody>

                            <tfoot>

                                <tr>

                                    <td colspan="2" class="text-right">
                                        <b>Total Qty</b>
                                    </td>

                                    <td>
                                        <b><?= $medicineQty ?></b>
                                    </td>

                                    <td colspan="5"></td>

                                    <td>
                                        <b>Total</b>
                                    </td>

                                    <td>
                                        <b>₹<?= number_format($medicineTotal, 2) ?></b>
                                    </td>

                                    <td></td>

                                </tr>

                            </tfoot>

                        </table>

                    </div>


                <?php else: ?>

                    <!-- SERVICES -->

                    <div class="table-responsive">

                        <table class="table table-bordered table-sm medicine-table">

                            <thead>

                                <tr>

                                    <th>#</th>
                                    <th>Service</th>
                                    <th>Qty</th>
                                    <th>Doctor</th>
                                    <th>Product Code</th>
                                    <th>HSN Code</th>
                                    <th>Price</th>
                                    <th>Total</th>
                                    <th>Date</th>

                                </tr>

                            </thead>

                            <tbody>

                                <?php
                                $sr = 1;
                                ?>

                                <?php foreach ($services as $c): ?>

                                    <?php

                                    // if (!empty($c['order_id'])) {
                                    //     continue;
                                    // }

                                    $qty   = (float) ($c['total'] ?? 0);
                                    $price = (float) ($c['service_price'] ?? 0);

                                    $serviceTotal = $price * $qty;

                                    ?>

                                    <tr>

                                        <td>
                                            <?= $sr++ ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($c['service_name'] ?? 'N/A') ?>
                                        </td>

                                        <td>
                                            <?= $qty ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($doctorName ?? 'N/A') ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($c['prodcode'] ?? '') ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($c['hsn_code'] ?? '') ?>
                                        </td>

                                        <td>
                                            ₹<?= number_format($price, 2) ?>
                                        </td>

                                        <td>
                                            ₹<?= number_format($serviceTotal, 2) ?>
                                        </td>

                                        <td>
                                            <?= !empty($c['created_at'])
                                                ? date('d-m-Y h:i A', strtotime($c['created_at']))
                                                : 'N/A'
                                            ?>
                                        </td>

                                    </tr>

                                <?php endforeach; ?>


                                <?php if ($sr === 1): ?>

                                    <tr>

                                        <td
                                            colspan="9"
                                            class="text-center text-muted py-4">
                                            No service records found.
                                        </td>

                                    </tr>

                                <?php endif; ?>

                            </tbody>

                            <tfoot>

                                <tr>

                                    <td colspan="2" class="text-right">
                                        <b>Total Qty</b>
                                    </td>

                                    <td>
                                        <b><?= $medicineQty ?></b>
                                    </td>

                                    <td colspan="3"></td>

                                    <td>
                                        <b>Total</b>
                                    </td>

                                    <td>
                                        <b>₹<?= number_format($medicineTotal, 2) ?></b>
                                    </td>

                                    <td></td>

                                </tr>

                            </tfoot>

                        </table>

                    </div>

                <?php endif; ?>


                <!-- ========================================================= -->
                <!-- DISCOUNT DETAILS -->
                <!-- ========================================================= -->

                <?php
                $billAmount = (float) $totalAmount;
                $isPercentage = $discountPercentage > 0;

                $discountValue = $isPercentage
                    ? $discountPercentage
                    : $discountFixed;

                $discountAmount = $isPercentage
                    ? ($billAmount * $discountValue / 100)
                    : $discountValue;

                $equivalentValue = $isPercentage
                    ? '₹ ' . number_format($discountAmount, 2)
                    : ($billAmount > 0
                        ? number_format(($discountValue / $billAmount) * 100, 2) . '%'
                        : 'N/A');

                $finalAmount = $billAmount - $discountAmount;
                ?>

                <div class="section-title mt-4">
                    Discount Details
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered details-table discount-details-table">
                        <tr>
                            <td><b>Bill Amount</b></td>
                            <td>₹<?= number_format($billAmount, 2) ?></td>

                            <td>
                                <b>Discount (<?= $isPercentage ? '%' : '₹' ?>)</b>
                            </td>

                            <td>
                                <?php if (!$discountReadonly): ?>

                                    <input
                                        type="text"
                                        class="form-control"
                                        id="discount"
                                        name="<?= $isPercentage ? 'discount_percentage' : 'discount_fixed' ?>"
                                        value="<?= html_escape($discountValue) ?>"
                                        data-type="<?= $isPercentage ? 'percentage' : 'fixed' ?>"
                                        data-bill-amount="<?= $billAmount ?>"
                                        data-max-percentage="<?= $maxDis ?>"
                                        data-max-amount="<?= $maxAmt ?>"
                                        oninput="updateDiscountCalculation(this)"
                                        required>

                                <?php else: ?>

                                    <?= $isPercentage
                                        ? number_format($discountValue, 2) . '%'
                                        : '₹' . number_format($discountValue, 2) ?>

                                <?php endif; ?>
                            </td>

                            <td>
                                <b><?= $isPercentage ? 'Amount (₹)' : 'Percentage (%)' ?></b>
                            </td>

                            <td>
                                <span id="discountEquivalent">
                                    <?= $equivalentValue ?>
                                </span>
                            </td>
                        </tr>

                        <tr>
                            <td><b>Final Amount</b></td>
                            <td colspan="5">
                                <span id="finalPrice" class="final-amount">
                                    ₹<?= number_format($finalAmount, 2) ?>
                                </span>
                            </td>
                        </tr>
                    </table>
                </div>


                <?php $this->load->view('discount_approval/_approval_status', ['data' => $data, 'approval' => $approval]); ?>

                <!-- ========================================================= -->
                <!-- APPROVAL ACTION -->
                <!-- ========================================================= -->

                <?php if ($canTakeAction): ?>

                    <div class="section-title mt-4">
                        Approval Action
                    </div>

                    <!-- Hidden values -->

                    <input type="hidden" name="approval_stage" value="<?= html_escape($approval_stage ?? '') ?>">
                    <input type="hidden" name="approval_expires" value="<?= (int)($approval_expires ?? 0) ?>">
                    <input type="hidden" name="approval_auth" value="<?= html_escape($approval_auth ?? '') ?>">
                    <input type="hidden" name="approved_group_id" value="<?= (int)($approver_group ?? $group_id) ?>">

                    <input
                        type="hidden"
                        name="approved_by"
                        value="<?= (int)($approver ?? $login_id) ?>">


                    <input
                        type="hidden"
                        name="discount_id"
                        value="<?= $data['id'] ?>">

                    <input
                        type="hidden"
                        name="is_first_approver"
                        value="<?= $data['is_first_approver'] ?? 0 ?>">

                    <input
                        type="hidden"
                        name="is_second_approver"
                        value="<?= $data['is_second_approver'] ?? 0 ?>">

                    <input
                        type="hidden"
                        name="level"
                        value="<?= $data['required_level'] ?? 0 ?>">

                    <input
                        type="hidden"
                        name="orignal_discount"
                        value="<?= $discountValue ?>">


                    <table class="table table-bordered">

                        <tr>

                            <td style="width: 180px;">
                                <b>Decision</b>
                            </td>

                            <td>

                                <div class="dpx">

                                    <label>

                                        <input
                                            type="radio"
                                            class="option-input"
                                            name="status"
                                            value="1"
                                            checked>

                                        Approve

                                    </label>


                                    <label>

                                        <input
                                            type="radio"
                                            class="option-input"
                                            name="status"
                                            value="2">

                                        Reject

                                    </label>

                                </div>

                            </td>

                        </tr>


                        <tr>

                            <td>
                                <b>Remark</b>
                            </td>

                            <td>

                                <textarea
                                    class="form-control"
                                    name="remark"
                                    rows="3"
                                    placeholder="Enter remarks..."></textarea>

                            </td>

                        </tr>

                    </table>


                <?php else: ?>

                    <div class="alert alert-info mt-4">

                        <?php if ($currentUserAlreadyUpdated): ?>

                            You have already taken action on this discount request.

                        <?php /*elseif ($otherUserAlreadyUpdated): ?>

                            Waiting for your assigned approval stage.

                        <?php */ else: ?>

                            Approval is not available for your account at this stage. Discount status:
                            <strong>
                                <?= ucfirst($data['status'] ?? '') ?>
                            </strong>

                        <?php endif; ?>

                    </div>

                <?php endif; ?>


            </div>


            <!-- ========================================================= -->
            <!-- FOOTER -->
            <!-- ========================================================= -->

            <div class="modal-footer">

                <button
                    type="button"
                    class="btn btn-secondary"
                    data-dismiss="modal">
                    Close
                </button>

                <?php if ($canTakeAction): ?>

                    <button
                        type="submit"
                        class="btn btn-primary"
                        id="discountApprovalSubmit">
                        Submit Approval
                    </button>

                <?php endif; ?>

            </div>

        </div>

    </form>

</div>


<?php if ($canTakeAction): ?>

    <script>
        (function() {

            const discountInput = document.getElementById('discount');

            $('#discountApprovalForm input[name="status"]').on('change', function() {
                const rejected = $('#discountApprovalForm input[name="status"]:checked').val() === '2';
                $('#discountApprovalForm textarea[name="remark"]').attr('placeholder', rejected ? 'Reason for rejection (required)' : 'Enter remarks...');
            });
            $('#discountApprovalForm').on('submit', function(e) {

                e.preventDefault();

                const discount =
                    parseFloat($('#discount').val()) || 0;

                if (discountInput && discount <= 0) {

                    Swal.fire({
                        title: 'Warning',
                        text: 'Enter discount greater than 0',
                        icon: 'warning'
                    });

                    return false;
                }

                if ($('#discountApprovalForm input[name="status"]:checked').val() === '2' && !$.trim($('#discountApprovalForm textarea[name="remark"]').val())) {
                    Swal.fire({
                        title: 'Warning',
                        text: 'Enter rejection reason',
                        icon: 'warning'
                    });
                    return false;
                }
                const submitButton =
                    $('#discountApprovalSubmit');

                submitButton
                    .prop('disabled', true)
                    .text('Submitting...');

                this.submit();

            });

        })();


        function updateDiscountCalculation(input) {

            let value = input.value.replace(/[^0-9.]/g, '');

            const firstDot = value.indexOf('.');

            if (firstDot !== -1) {
                value =
                    value.substring(0, firstDot + 1) +
                    value.substring(firstDot + 1).replace(/\./g, '');
            }

            if (value.charAt(0) === '.') {
                value = '0' + value;
            }

            input.value = value;

            const billAmount = parseFloat(input.dataset.billAmount) || 0;
            const maxPercentage = parseFloat(input.dataset.maxPercentage) || 0;
            const maxAmount = parseFloat(input.dataset.maxAmount) || 0;

            const type = input.dataset.type;

            let discountValue = parseFloat(value) || 0;
            let discountAmount = 0;
            let discountPercentage = 0;

            if (type === 'percentage') {

                discountPercentage = Math.min(discountValue, maxPercentage);

                discountAmount = billAmount * discountPercentage / 100;

                if (discountAmount > maxAmount) {
                    discountAmount = maxAmount;
                    discountPercentage = billAmount > 0 ?
                        discountAmount * 100 / billAmount :
                        0;
                }

                if (discountValue > discountPercentage) {
                    input.value = String(
                        Math.floor(discountPercentage * 10000) / 10000
                    );
                }

            } else {

                discountAmount = Math.min(discountValue, maxAmount);

                discountPercentage = billAmount > 0 ?
                    discountAmount * 100 / billAmount :
                    0;

                if (discountValue > discountAmount) {
                    input.value = String(discountAmount);
                }
            }

            const finalAmount = Math.max(0, billAmount - discountAmount);

            const equivalent = document.getElementById('discountEquivalent');
            const finalPrice = document.getElementById('finalPrice');

            if (equivalent) {
                equivalent.textContent = type === 'percentage' ?
                    '₹ ' + discountAmount.toFixed(2) :
                    discountPercentage.toFixed(2) + '%';
            }

            if (finalPrice) {
                finalPrice.textContent = '₹' + finalAmount.toFixed(2);
            }
        }
    </script>

<?php endif; ?>