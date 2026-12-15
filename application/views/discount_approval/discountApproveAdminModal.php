<?php

$login_id  = (int) (_allSession('id') ?: 0);
$group_id  = (int) (_allSession('group_id') ?: 0);

$isHeadOffice = ($group_id === 35 || $login_id === 509 || $login_id === 2455);

$second_approver = false;
$first_approver  = false;

if ((int) $data['required_level'] === 2) {
    $second_approver = !empty($data['is_second_approver']);
    $first_approver  = !empty($data['is_first_approver']);
}

$maxDis = 100;
$maxAmt = $data['total_amount'];

if (!empty($tier)) {
    $maxDis = $tier['percentage'];
    $maxAmt = ($data['total_amount'] * $maxDis) / 100;
}

$currentUserAlreadyUpdated = false;
$otherUserAlreadyUpdated = false;

// Current user's approval status
if ($first_approver) {
    $currentUserAlreadyUpdated = in_array((int) $data['first_status'], [1, 2], true);

    // Doctor/second approver already acted
    $otherUserAlreadyUpdated = in_array((int) $data['second_status'], [1, 2], true);
}

if ($second_approver) {
    $currentUserAlreadyUpdated = in_array((int) $data['second_status'], [1, 2], true);

    // Manager/first approver already acted
    $otherUserAlreadyUpdated = in_array((int) $data['first_status'], [1, 2], true);
}

if ($isHeadOffice) {

    $currentUserAlreadyUpdated = false;

}

// Any approver has already taken action
$discountReadonly = $currentUserAlreadyUpdated || $otherUserAlreadyUpdated;
?>

<style>
    .dpx {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }

    .py label {
        cursor: pointer;
        margin-bottom: 0;
    }

    .option-input {
        appearance: none;
        -webkit-appearance: none;
        width: 20px;
        height: 20px;
        min-width: 20px;
        min-height: 20px;

        margin: 0 0.6rem 0 0;
        padding: 0;

        background: #cbd1d8;
        border: 2px solid #adb5bd;
        border-radius: 5px;

        cursor: pointer;
        position: relative;
        display: inline-block;
        vertical-align: middle;

        transition: background-color 0.15s ease,
                    border-color 0.15s ease;
    }

    .option-input:hover {
        background: #adb5bd;
    }

    .option-input:checked {
        background: #0b6c4b;
        border-color: #0b6c4b;
    }

    /* Tick */
    .option-input:checked::before {
        content: '✓';

        position: absolute;
        top: 50%;
        left: 50%;

        transform: translate(-50%, -53%);

        color: #fff;
        font-size: 16px;
        font-weight: 700;
        line-height: 1;
    }

    .option-input:focus {
        outline: none;
        box-shadow: 0 0 0 3px rgba(11, 108, 75, 0.2);
    }

    /* Optional: square checkbox */
    .option-input.radio {
        border-radius: 5px;
    }
</style>
<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <form class="w-100" action="<?= base_url('discount_approval/discountApproveAdminModal') ?>" method="post" id="discountModal">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Discount Approval</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <input type="hidden" value="<?= _allSession('id') ?>" name="approved_by" />
                <input type="hidden" value="<?= $data['id'] ?>" name="discount_id" />
                <input type="hidden" value="<?= $data['is_first_approver'] ?>" name="is_first_approver">
                <input type="hidden" value="<?= $data['is_second_approver'] ?>" name="is_second_approver">
                <input type="hidden" value="<?= $data['required_level'] ?>" name="level">

                <h6 class='text-info pl-2'>Patiet Details</h6>
                <table class='table mb-0'>
                    <tr>
                        <td><b>Name</b></td>
                        <td><?= $data['patient_name']  ?></td>
                        <td><b>UHID</b></td>
                        <td colspan="3"><?= $data['uhid']  ?></td>
                    </tr>
                    <tr>
                        <td><b>Type</b></td>
                        <td><?= ucfirst($data['discount_type'] ?? '') ?></td>
                        <td><b>Request By</b></td>
                        <td colspan="3"><?= $data['pharma_name'] ?? '' ?></td>
                    </tr>
                    <?php /*
                    <tr>
                        <td><b>Bill Amount (₹)</b></td>
                        <td><span id='billDate'><?= $data['total_amount'] ?? '' ?></span></td>
                        <td><b>Discount (<?= ($data['discount_percentage']) ? '%' : '₹'; ?>)</b></td>
                        <td colspan="3">
                            <?php if($data['status'] == 'pending' && !$currentUserAlreadyUpdated) { ?>
                                <input class='form-control'
                                    name='<?= ($data['discount_percentage']) ? 'discount_percentage' : 'discount_fixed'; ?>'

                                    value="<?= ($data['discount_percentage']) ? $data['discount_percentage'] : $data['discount_fixed']; ?>"

                                    data-type='<?= ($data['discount_percentage']) ? 'percentage' : 'fixed'; ?>'

                                    id="discount"

                                    <?= $discountReadonly ? 'readonly' : ''; ?>

                                    oninput="onlyNumberWithPoint(this, <?= ($data['discount_percentage']) ? $maxDis : $maxAmt; ?>)">

                                <input type='hidden' name='orignal_discount' value='<?= ($data['discount_percentage']) ? $data['discount_percentage'] : $data['discount_fixed']; ?>' />
                            <?php } else { ?>
                                <?= ($data['discount_percentage']) ? $data['discount_percentage'] : $data['discount_fixed']; ?>
                            <?php } ?>
                        </td>
                    </tr> */ ?>

                    <?php
                    $billAmount = (float) ($data['total_amount'] ?? 0);
                    $isPercentage = !empty($data['discount_percentage']);

                    $discountValue = (float) (
                        $isPercentage
                            ? $data['discount_percentage']
                            : ($data['discount_fixed'] ?? 0)
                    );

                    $equivalentValue = $isPercentage
                        ? '₹ ' . number_format(($billAmount * $discountValue) / 100, 2)
                        : ($billAmount > 0
                            ? number_format(($discountValue / $billAmount) * 100, 2) . '%'
                            : 'N/A');
                    ?>

                    <tr>
                        <td><b>Bill Amount (₹)</b></td>
                        <td>
                            <span id="billDate"><?= html_escape($data['total_amount'] ?? '') ?></span>
                        </td>

                        <td><b>Discount (<?= $isPercentage ? '%' : '₹' ?>)</b></td>
                        <td>
                            <?php if ($data['status'] == 'pending' && !$currentUserAlreadyUpdated): ?>
                                <input class="form-control"
                                    name="<?= $isPercentage ? 'discount_percentage' : 'discount_fixed' ?>"
                                    value="<?= $discountValue ?>"
                                    data-type="<?= $isPercentage ? 'percentage' : 'fixed' ?>"
                                    data-bill-amount="<?= $billAmount ?>"
                                    id="discount"
                                    <?= $discountReadonly ? 'readonly' : '' ?>
                                    oninput="onlyNumberWithPoint(this, <?= $isPercentage ? $maxDis : $maxAmt ?>); updateDiscountEquivalent(this);">

                                <input type="hidden"
                                    name="orignal_discount"
                                    value="<?= $discountValue ?>">
                            <?php else: ?>
                                <?= $discountValue ?>
                            <?php endif; ?>
                        </td>

                        <td>
                            <b><?= $isPercentage ? 'Amount (₹)' : 'Percentage (%)' ?></b>
                        </td>
                        <td>
                            <span id="discountEquivalent"><?= $equivalentValue ?></span>
                        </td>
                    </tr>
                    <tr>
                        <td><b>Final Amount (₹)</b></td>
                        <td <?php if(!$second_approver && !$first_approver && !($isHeadOffice && (int)$data['required_level'] === 2)) { echo 'colspan="3"'; } ?>>
                            <span id='finalPrice'>
                                <?= ($data['discount_percentage']) ? $data['total_amount'] - (($data['total_amount'] * $data['discount_percentage']) / 100) : $data['total_amount'] - $data['discount_fixed']; ?>
                            </span>
                        </td>
                        <?php if ($data['required_level'] == 2): ?>

                            <?php if ($isHeadOffice): ?>

                                <!-- ===================================================== -->
                                <!-- HEAD OFFICE VIEW -->
                                <!-- ===================================================== -->

                                <td><b>Manager Approval</b></td>
                                <td>
                                    <b class="text-info">
                                        <?php
                                        if ((int) $data['first_status'] === 1) {
                                            echo 'Approved';
                                        } elseif ((int) $data['first_status'] === 2) {
                                            echo 'Rejected';
                                        } else {
                                            echo 'Pending';
                                        }
                                        ?>
                                    </b>
                                </td>

                                <td><b>Doctor Approval</b></td>
                                <td>
                                    <b class="text-info">
                                        <?php
                                        if ((int) $data['second_status'] === 1) {
                                            echo 'Approved';
                                        } elseif ((int) $data['second_status'] === 2) {
                                            echo 'Rejected';
                                        } else {
                                            echo 'Pending';
                                        }
                                        ?>
                                    </b>
                                </td>

                            <?php elseif ($first_approver): ?>

                                <!-- Current user = Manager -->
                                <td><b>Doctor Approval</b></td>
                                <td>
                                    <b class="text-info">
                                        <?php
                                        if ((int) $data['second_status'] === 1) {
                                            echo 'Approved';
                                        } elseif ((int) $data['second_status'] === 2) {
                                            echo 'Rejected';
                                        } else {
                                            echo 'Pending';
                                        }
                                        ?>
                                    </b>
                                </td>

                            <?php elseif ($second_approver): ?>

                                <!-- Current user = Doctor -->
                                <td><b>Manager Approval</b></td>
                                <td>
                                    <b class="text-info">
                                        <?php
                                        if ((int) $data['first_status'] === 1) {
                                            echo 'Approved';
                                        } elseif ((int) $data['first_status'] === 2) {
                                            echo 'Rejected';
                                        } else {
                                            echo 'Pending';
                                        }
                                        ?>
                                    </b>
                                </td>

                            <?php endif; ?>

                        <?php endif; ?>
                    </tr>
                    <?php if ($data['status'] == 'pending' && !$currentUserAlreadyUpdated) { ?>
                    <tr>
                        <td colspan="7">
                            <div class="dpx">
                                <div class='py'>
                                    <label>
                                        <input type="radio" class="option-input radio" name="status" checked value='1' />
                                        Approve
                                    </label>
                                </div>
                                <div class="py">
                                    <label>
                                        <input type="radio" class="option-input radio" name="status" value='2' />
                                        Reject
                                    </label>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <?php } else { if($currentUserAlreadyUpdated) {
                        $st = 'first_status';
                        if($second_approver) { 
                            $st = 'second_status';
                        } ?>
                            <tr>
                                <td><b>Your Approval</b></td>
                                <td colspan="5">
                                    <b class="text-info"><?php
                                        if ((int) $data[$st] === 1) {
                                            echo 'Approved';
                                        } elseif ((int) $data[$st] === 2) {
                                            echo 'Rejected';
                                        } else {
                                            echo 'Pending';
                                        }
                                        ?>
                                    </b>
                                </td>
                            </tr>
                        <?php } else { ?>
                            <tr>
                                <td><b>Status</b></td>
                                <td colspan="5"><b class="text-info"><?= ucfirst($data['status']) ?></b></td>
                            </tr>
                    <?php } } ?>
                    <tr class='remarkTr' <?php if(empty($data['remark'])) {echo "style='display: nonne;'";} ?>>
                        <td colspan='6'>
                            <div class='form-group'>
                                <label><b>Discount Remark</b></label>
                                <textarea class='remark form-control' readonly disabled><?= $data['discount_remark'] ?? '' ?></textarea>
                            </div>
                            <div class='form-group'>
                                <label><b>Remark</b></label>
                                <textarea class='remark form-control' name='remark' <?php if(!empty($data['remark'])) {echo "readonly";} ?>><?= $data['remark'] ?></textarea>
                            </div>
                        </td>
                    </tr>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <?php if($data['status'] == 'pending' && !$currentUserAlreadyUpdated) { ?>
                    <button type="submit" class="btn btn-primary">Submit</button>
                <?php } ?>
            </div>
        </div>
    </form>
</div>
<?php if($data['status'] == 'pending' && !$currentUserAlreadyUpdated) { ?>
<script>
    // document.querySelectorAll('input[type=radio]').forEach(function(radio) {
    //     radio.addEventListener('change', function() {
    //         if (this.checked && this.value === '2') {
    //             document.querySelector('.remarkTr').style.display = 'contents';
    //         } else {
    //             document.querySelector('.remarkTr').style.display = 'none';
    //         }
    //     });
    // });

    /*
    document.querySelector('#discount').addEventListener('input', function() {
        let val = this.value;
        let billDate = parseFloat(document.querySelector('#billDate').textContent);
        let type = this.getAttribute('data-type');
        let finalPrice = document.querySelector('#finalPrice');
        if (type == 'fixed') {
            finalPrice.innerHTML = (billDate - val);
        } else {
            finalPrice.innerHTML = parseFloat(billDate) - parseFloat(billDate * val / 100);
        }
    }); */
    const discountInput = document.querySelector('#discount');

    if (discountInput) {
        discountInput.addEventListener('input', function () {
            const discount = parseFloat(this.value) || 0;
            const billAmount = parseFloat(
                document.querySelector('#billDate').textContent.replace(/,/g, '')
            ) || 0;

            const isPercentage = this.dataset.type === 'percentage';
            const finalPrice = document.querySelector('#finalPrice');
            const equivalent = document.querySelector('#discountEquivalent');

            const discountAmount = isPercentage
                ? (billAmount * discount) / 100
                : discount;

            if (finalPrice) {
                finalPrice.textContent = (billAmount - discountAmount).toFixed(2);
            }

            if (equivalent) {
                equivalent.textContent = isPercentage
                    ? '₹ ' + discountAmount.toFixed(2)
                    : (billAmount > 0
                        ? ((discount / billAmount) * 100).toFixed(2) + '%'
                        : 'N/A');
            }
        });
    }

    var maxDis = <?= $maxDis ?>;
    $('#discountModal').on('submit', function(e) {
        e.preventDefault();

        dis =  parseInt($('#discount').val() || 0);

        if(dis <= 0) {
            Swal.fire({
                title: 'Warning',
                text: 'Enter discount greater than 0',
                icon: 'warning'
            });
            return;
        }

        this.submit();
    });
</script>
<?php } ?>