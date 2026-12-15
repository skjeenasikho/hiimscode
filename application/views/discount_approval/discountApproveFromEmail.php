<?php
$discountPercentage = (float) ($data['discount_percentage'] ?? 0);
$discountFixed      = (float) ($data['discount_fixed'] ?? 0);
$totalAmount        = (float) ($data['total_amount'] ?? 0);

$finalAmount = $discountPercentage > 0
    ? $totalAmount - (($totalAmount * $discountPercentage) / 100)
    : $totalAmount - $discountFixed;

/*
|--------------------------------------------------------------------------
| Discount limits
|--------------------------------------------------------------------------
| Franchise Level 2: Doctor can approve maximum 10%.
| Franchise Level 3: Head Office can approve up to bill amount.
| Non-franchise: Follow configured tier percentage AND amount.
*/

$billTotal = max(0, (float) $totalAmount);
$level = (int) ($approval['required_level'] ?? 0);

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


$canTakeAction = !empty($can_approve);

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

$stageStatus = [
    'manager'     => (int) ($approval['first_status'] ?? 0),
    'doctor'      => (int) ($approval['second_status'] ?? 0),
    'head_office' => (int) ($approval['third_status'] ?? 0)
];

$currentUserAlreadyUpdated = (
    $activeStage !== null &&
    isset($stageStatus[$activeStage]) &&
    $stageStatus[$activeStage] !== 0
);

$otherUserAlreadyUpdated = (
    (int) ($approval['first_status'] ?? 0) === 1 ||
    (int) ($approval['second_status'] ?? 0) === 1 ||
    (int) ($approval['third_status'] ?? 0) === 1
);

if (!empty($medicine)):

    /*
    |--------------------------------------------------------------------------
    | Medicine totals
    |--------------------------------------------------------------------------
    */

    $medicineTotal = 0;
    $medicineQty   = 0;

    foreach ($medicine as $med) {

        if (!empty($med['order_id'])) {
            continue;
        }

        $qty = (float) ($med['qty'] ?? 0);
        $price = (float) ($med['price_with_gst'] ?? 0);

        $medicineQty += $qty;
        $medicineTotal += ($price * $qty);
    }

    $medicineTotal = round($medicineTotal, 2);

else:

    /*
    |--------------------------------------------------------------------------
    | Services totals
    |--------------------------------------------------------------------------
    */

    $medicineTotal = 0;
    $medicineQty   = 0;

    foreach ($services as $med) {

        if (!empty($med['order_id'])) {
            continue;
        }

        $qty = (float) ($med['total'] ?? 0);
        $price = (float) ($med['service_price'] ?? 0);

        $medicineQty += $qty;
        $medicineTotal += ($price * $qty);
    }

    $medicineTotal = round($medicineTotal, 2);

endif;
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Discount Approval</title>

    <!-- Use your existing Bootstrap CSS if already loaded globally -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

    <style>
        body {
            background: #f5f6f8;
            font-size: 14px;
            color: #333;
        }

        .approval-wrapper {
            max-width: 1200px;
            margin: 30px auto;
        }

        .approval-card {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, .08);
            overflow: hidden;
        }

        .approval-header {
            padding: 18px 24px;
            background: #0b6c4b;
            color: #fff;
        }

        .approval-header h4 {
            margin: 0;
            font-weight: 600;
        }

        .approval-body {
            padding: 24px;
        }

        .section-title {
            font-size: 16px;
            font-weight: 600;
            color: #0b6c4b;
            margin-bottom: 12px;
        }

        .details-table td {
            vertical-align: middle;
            padding: 10px 12px;
        }

        .details-table td:first-child,
        .details-table td:nth-child(3),
        .details-table td:nth-child(5) {
            background: #f8f9fa;
            font-weight: 600;
            width: 15%;
        }

        .medicine-table th {
            background: #f1f3f5;
            white-space: nowrap;
        }

        .medicine-table td,
        .medicine-table th {
            vertical-align: middle;
        }

        .amount-box {
            background: #f8f9fa;
            border: 1px solid #e2e6ea;
            border-radius: 6px;
            padding: 15px;
        }

        .final-amount {
            font-size: 20px;
            font-weight: 700;
            color: #0b6c4b;
        }

        .approval-status {
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-approved {
            background: #d4edda;
            color: #155724;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-rejected {
            background: #f8d7da;
            color: #721c24;
        }

        .approval-actions {
            border-top: 1px solid #eee;
            padding-top: 20px;
            margin-top: 20px;
        }

        .dpx {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .option-input {
            appearance: none;
            -webkit-appearance: none;

            width: 20px;
            height: 20px;

            margin-right: 7px;

            background: #fff;
            border: 2px solid #adb5bd;
            border-radius: 5px;

            cursor: pointer;
            position: relative;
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

            transform: translate(-50%, -55%);

            color: #fff;
            font-size: 14px;
            font-weight: 700;
        }

        .readonly-field {
            background: #f5f5f5;
        }

        .medicine-total {
            font-weight: 700;
            background: #f8f9fa;
        }

        @media(max-width: 767px) {

            .approval-wrapper {
                margin: 10px;
            }

            .approval-body {
                padding: 15px;
            }

            .details-table td {
                padding: 7px;
            }

            .medicine-table {
                min-width: 1000px;
            }

            .medicine-wrapper {
                overflow-x: auto;
            }

        }
    </style>

</head>

<body>
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

    <div class="approval-wrapper">

        <?php if ($this->session->flashdata('error_flash')) { ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Error!</strong>
                <?= $this->session->flashdata('error_flash'); ?>

                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        <?php } else if ($this->session->flashdata('success_flash')) { ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Success!</strong>
                <?= $this->session->flashdata('success_flash'); ?>

                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        <?php } ?>

        <div class="approval-card">

            <!-- Header -->

            <div class="approval-header">

                <h4>
                    Discount Approval Request
                </h4>

                <small>
                    Please review the patient bill and discount details before approving.
                </small>

            </div>


            <div class="approval-body">

                <!-- ========================================================= -->
                <!-- PATIENT DETAILS -->
                <!-- ========================================================= -->

                <div class="section-title">
                    Patient Details
                </div>

                <table class="table table-bordered details-table">

                    <tr>

                        <td>Name</td>

                        <td>
                            <?= ucfirst(htmlspecialchars($data['patient_name'] ?? 'N/A')) ?>
                        </td>

                        <td>UHID</td>

                        <td>
                            <?= htmlspecialchars($data['uhid'] ?? 'N/A') ?>
                        </td>

                    </tr>

                    <tr>

                        <td>Type</td>

                        <td>
                            <?= ucfirst($data['discount_type'] ?? 'N/A') ?>
                        </td>

                        <td>Request By</td>

                        <td>
                            <?= htmlspecialchars($data['pharma_name'] ?? 'N/A') ?>
                        </td>

                    </tr>

                    <tr>
                        <td>Remarks</td>

                        <td colspan="3">
                            <?= nl2br($data['discount_remark'] ?: 'N/A') ?>
                        </td>
                    </tr>

                </table>

                <?php if (!empty($medicine)): ?>

                    <!-- ========================================================= -->
                    <!-- MEDICINE / DRAFT BILL -->
                    <!-- ========================================================= -->

                    <div class="section-title mt-4">
                        Draft Bill Details
                    </div>

                    <div class="medicine-wrapper">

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

                                foreach ($medicine as $c):

                                    if (!empty($c['order_id'])) {
                                        continue;
                                    }

                                    $qty = (float) ($c['qty'] ?? 0);

                                    $price = (float) ($c['price_with_gst'] ?? 0);

                                    $medTotal = $price * $qty;

                                ?>

                                    <tr>

                                        <td>
                                            <?= $sr++ ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($c['medicine_name'] ?: 'N/A') ?>
                                        </td>

                                        <td>
                                            <?= $qty ?>
                                        </td>

                                        <td>

                                            <?php

                                            echo htmlspecialchars($doctorName);

                                            ?>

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

                                        <td colspan="11"
                                            class="text-center text-muted py-4">

                                            No medicine records found.

                                        </td>

                                    </tr>

                                <?php endif; ?>

                            </tbody>

                            <tfoot>

                                <tr class="medicine-total">

                                    <td colspan="2" class="text-right">
                                        Total Qty
                                    </td>

                                    <td>
                                        <?= $medicineQty ?>
                                    </td>

                                    <td colspan="5"></td>

                                    <td>
                                        Total
                                    </td>

                                    <td>
                                        ₹<?= number_format($medicineTotal, 2) ?>
                                    </td>

                                    <td></td>

                                </tr>

                            </tfoot>

                        </table>

                    </div>

                <?php else: ?>

                    <!-- ========================================================= -->
                    <!-- SERVICES / DRAFT BILL -->
                    <!-- ========================================================= -->

                    <div class="section-title mt-4">
                        Draft Bill Details
                    </div>

                    <div class="medicine-wrapper">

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

                                foreach ($services as $c):

                                    if (!empty($c['order_id'])) {
                                        continue;
                                    }

                                    $qty = (float) ($c['total'] ?? 0);

                                    $price = (float) ($c['service_price'] ?? 0);

                                    $medTotal = $price * $qty;

                                ?>

                                    <tr>

                                        <td>
                                            <?= $sr++ ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($c['service_name'] ?: 'N/A') ?>
                                        </td>

                                        <td>
                                            <?= $qty ?>
                                        </td>

                                        <td>

                                            <?php

                                            echo htmlspecialchars($doctorName);

                                            ?>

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

                                        <td colspan="11"
                                            class="text-center text-muted py-4">

                                            No services records found.

                                        </td>

                                    </tr>

                                <?php endif; ?>

                            </tbody>

                            <tfoot>

                                <tr class="medicine-total">

                                    <td colspan="2" class="text-right">
                                        Total Qty
                                    </td>

                                    <td>
                                        <?= $medicineQty ?>
                                    </td>

                                    <td colspan="3"></td>

                                    <td>
                                        Total
                                    </td>

                                    <td>
                                        ₹<?= number_format($medicineTotal, 2) ?>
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

                <div class="section-title mt-4">
                    Discount Details
                </div>

               <?php
                $billAmount = (float) $totalAmount;
                $isPercentage = $discountPercentage > 0;

                $discountValue = (float) (
                    $isPercentage ? $discountPercentage : $discountFixed
                );

                $equivalentValue = $isPercentage
                    ? '₹ ' . number_format(($billAmount * $discountValue) / 100, 2)
                    : ($billAmount > 0
                        ? number_format(($discountValue / $billAmount) * 100, 2) . '%'
                        : 'N/A');
                ?>

                <style>
                    .discount-details-table #discount {
                        min-width: 130px;
                        width: 100%;
                    }
                </style>
                <div class="table-responsive">
                    <table class="table table-bordered details-table discount-details-table">
                        <tr>
                            <td>Bill Amount</td>
                            <td>₹<?= number_format($billAmount, 2) ?></td>

                            <td>Discount (<?= $isPercentage ? '%' : '₹' ?>)</td>
                            <td>
                                <?php if (
                                    ($data['status'] ?? '') === 'pending' &&
                                    !$discountReadonly
                                ): ?>

                                    <input
                                        type="text"
                                        class="form-control"
                                        id="discount"
                                        name="<?= $isPercentage ? 'discount_percentage' : 'discount_fixed' ?>"
                                        value="<?= html_escape($discountValue) ?>"
                                        data-type="<?= $isPercentage ? 'percentage' : 'fixed' ?>"
                                        inputmode="decimal">

                                <?php else: ?>

                                    <?= $isPercentage
                                        ? number_format($discountValue, 2) . '%'
                                        : '₹' . number_format($discountValue, 2) ?>

                                    <?php if ($discountAlreadyApproved): ?>
                                        <div class="text-muted mt-1" style="font-size: 12px;">
                                            <i class="fa fa-lock"></i>
                                            Discount locked after previous approval.
                                        </div>
                                    <?php endif; ?>

                                <?php endif; ?>
                            </td>

                            <td><?= $isPercentage ? 'Amount (₹)' : 'Percentage (%)' ?></td>
                            <td>
                                <span id="discountEquivalent">
                                    <?= $equivalentValue ?>
                                </span>
                            </td>
                        </tr>

                        <tr>
                            <td>Final Amount</td>
                            <td colspan="5">
                                <span id="finalPrice" class="final-amount">
                                    ₹<?= number_format($finalAmount, 2) ?>
                                </span>
                            </td>
                        </tr>
                    </table>
                </div>

                <?php $this->load->view('discount_approval/_approval_status', ['data' => $data, 'approval' => $approval]); ?>

                <?php if ($canTakeAction): ?>

                    <div class="approval-actions">

                        <form
                            id="discountApprovalForm"
                            action="<?= base_url('discount_approval/discountApproveAdminModal') ?>"
                            method="post">

                            <input type="hidden" name="approval_stage" value="<?= html_escape($approval_stage ?? '') ?>">
                            <input type="hidden" name="approval_expires" value="<?= (int)($approval_expires ?? 0) ?>">
                            <input type="hidden" name="approval_auth" value="<?= html_escape($approval_auth ?? '') ?>">
                            <input
                                type="hidden"
                                name="approved_by"
                                value="<?= $approver ?>">

                            <input
                                type="hidden"
                                name="approved_group_id"
                                value="<?= $approver_group ?>">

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

                            <!-- <input
                                type="hidden"
                                class="form-control"
                                id="discount"
                                name=""
                                value=""
                                data-type=""> -->

                            <input
                                type="hidden"
                                name="orignal_discount"
                                value="<?= $discountValue ?>">

                            <div class="form-group">

                                <label>
                                    <b>Decision</b>
                                </label>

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

                            </div>
                            <div
                                class="form-group remarkTr"
                                id="remarkBox">

                                <label>
                                    <b>Remark</b>
                                </label>

                                <textarea
                                    class="form-control"
                                    name="remark"
                                    rows="3"
                                    placeholder="Enter remarks..."></textarea>

                            </div>


                            <div class="text-right">

                                <button
                                    type="submit"
                                    class="btn btn-primary">
                                    Submit Approval
                                </button>

                            </div>

                        </form>

                    </div>

                <?php else: ?>

                    <div class="alert alert-info mt-4">

                        <?php if ($currentUserAlreadyUpdated): ?>

                            You have already taken action on this discount request.

                        <?php elseif ($otherUserAlreadyUpdated): ?>

                            Another approver has already taken action on this request.

                        <?php else: ?>

                            Discount status:
                            <strong>
                                <?= ucfirst($data['status'] ?? '') ?>
                            </strong>

                        <?php endif; ?>

                    </div>

                <?php endif; ?>

            </div>

        </div>

    </div>


    <script>
        document.addEventListener('DOMContentLoaded', function() {

           const discount = document.getElementById('discount');
            const finalPrice = document.getElementById('finalPrice');
            const discountEquivalent = document.getElementById('discountEquivalent');
            const billAmount = Number(<?= json_encode((float) $totalAmount) ?>);

            if (discount) {
                discount.addEventListener('input', function () {
                    let value = parseFloat(this.value) || 0;
                    const isPercentage = this.dataset.type === 'percentage';

                    const maximum = isPercentage ? <?= json_encode((float)$maxDis) ?> : <?= json_encode((float)$maxAmt) ?>;
                    const clampedValue = Math.max(0, Math.min(value, maximum));

                    if (value > maximum) {
                        this.value = clampedValue;
                    }

                    value = clampedValue;

                    const discountAmount = isPercentage
                        ? (billAmount * value) / 100
                        : value;

                    if (finalPrice) {
                        finalPrice.textContent =
                            '₹' + (billAmount - discountAmount).toFixed(2);
                    }

                    if (discountEquivalent) {
                        discountEquivalent.textContent = isPercentage
                            ? '₹ ' + discountAmount.toFixed(2)
                            : (billAmount > 0
                                ? ((value / billAmount) * 100).toFixed(2) + '%'
                                : 'N/A');
                    }
                });
            }


            // const radios =
            //     document.querySelectorAll('input[name="status"]');

            // const remarkBox =
            //     document.getElementById('remarkBox');

            // radios.forEach(function(radio) {

            //     radio.addEventListener('change', function() {

            //         if (this.value === '2' && this.checked) {

            //             remarkBox.style.display = 'block';

            //         } else {

            //             remarkBox.style.display = 'none';

            //         }

            //     });

            // });

        });
    </script>

    <script>
        const approvalForm = document.getElementById('discountApprovalForm');
        if (approvalForm) approvalForm.addEventListener('submit', function(e) {

            e.preventDefault();
            const form = this;
            const discount = document.getElementById('discount');

            if (form.querySelector('input[name="status"]:checked')?.value === '2' && !form.querySelector('textarea[name="remark"]')?.value.trim()) {
                alert('Enter rejection reason'); return;
            }
            if (!discount) { form.submit(); return; }

            // Remove previously appended fields
            form.querySelectorAll('.discount-submit-field').forEach(function(el) {
                el.remove();
            });

            // Current discount value
            const discountValue = discount.value;

            if (!Number.isFinite(parseFloat(discountValue)) || parseFloat(discountValue) <= 0) {
                alert('Enter discount greater than 0')
                return;
            }

            // Current discount field name
            const discountFieldName = discount.name;

            // Append current discount field
            const discountInput = document.createElement('input');
            discountInput.type = 'hidden';
            discountInput.name = discountFieldName;
            discountInput.value = discountValue;
            discountInput.className = 'discount-submit-field';

            if (discountFieldName) form.appendChild(discountInput);

            // Disable visible discount field so it isn't submitted twice
            discount.disabled = true;

            // Finally submit
            form.submit();
        });

        function onlyNumberWithPoint(input, maxDigits = 1) {
            let v = input.value.replace(/[^0-9.]/g, '');
            let c = (v.match(/\./g) || []).length;
            let maxDigitsHasDot = maxDigits.toString().includes('.');
            if (c > 1 || (!maxDigitsHasDot && v == maxDigits && c > 1) || Number(v) > maxDigits) {
                input.value = '';
                return false;
            }
            if (v.trim().charAt(0) === '.') {
                v = '0' + v;
            }
            input.value = v;
        }
    </script>

</body>

</html>