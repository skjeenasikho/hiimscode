<?php
$ap = isset($approval) && is_array($approval) ? $approval : [];

$level = (int) ($ap['required_level'] ?? 0);

$overallStatus = (string) ($data['status'] ?? 'pending');

$firstStatus = (int) ($ap['first_status'] ?? 0);
$secondStatus = (int) ($ap['second_status'] ?? 0);
$thirdStatus = (int) ($ap['third_status'] ?? 0);

$hasManager = (int) ($ap['first_approver'] ?? 0) > 0;
$hasDoctor = (int) ($ap['second_approver'] ?? 0) > 0;

$headMembers = json_decode(
    (string) ($ap['third_link'] ?? '[]'),
    true
);

$hasHeadOffice = (
    is_array($headMembers) &&
    count($headMembers) > 0
);

$steps = [];

$createdAt = strtotime((string) ($data['created_at'] ?? ''));
$now = time();

$managerDeadline = $createdAt ? $createdAt + 600 : null;

$headOfficeVisible = false;

/*
|--------------------------------------------------------------------------
| Manager
|--------------------------------------------------------------------------
*/

if ($hasManager && in_array($level, [1, 2, 3], true)) {
    $steps[] = [
        'name'   => 'Manager Approval',
        'status' => $firstStatus,
        'stage'  => 'manager'
    ];
}

/*
|--------------------------------------------------------------------------
| Doctor
|--------------------------------------------------------------------------
*/

if ($hasDoctor && in_array($level, [2, 3], true)) {
    $steps[] = [
        'name'   => 'Doctor Approval',
        'status' => $secondStatus,
        'stage'  => 'doctor'
    ];
}

/*
|--------------------------------------------------------------------------
| Head Office visibility
|--------------------------------------------------------------------------
| Level 1 / 2: Show only after 10-minute escalation.
| Level 3: Always show assigned HO, even while waiting.
|--------------------------------------------------------------------------
*/

if ($hasHeadOffice) {

    if ($level === 3) {

        // Mandatory final stage: show from the beginning.
        $headOfficeVisible = true;

    } elseif ($level === 1 || $level === 2) {

        // Show after escalation, or retain a completed HO result.
        $headOfficeVisible = (
            $thirdStatus !== 0 ||
            (
                $managerDeadline !== null &&
                $now >= $managerDeadline &&
                $overallStatus === 'pending'
            )
        );
    }

    if ($headOfficeVisible) {
        $steps[] = [
            'name'   => 'Head Office Approval',
            'status' => $thirdStatus,
            'stage'  => 'head_office'
        ];
    }
}

/*
|--------------------------------------------------------------------------
| Level 3 timing
|--------------------------------------------------------------------------
*/

$createdAt = strtotime(
    (string) ($data['created_at'] ?? '')
);

$now = time();

$managerDeadline = $createdAt
    ? $createdAt + 600
    : null;

$managerApprovedAt = strtotime(
    (string) ($ap['first_approved_on'] ?? '')
);

$doctorStart = null;
$doctorDeadline = null;

if ($managerDeadline !== null) {

    $doctorStart = (
        $firstStatus === 1 && $managerApprovedAt
    )
        ? min($managerApprovedAt, $managerDeadline)
        : $managerDeadline;

    $doctorDeadline = $doctorStart + 600;
}

$finished = in_array(
    $overallStatus,
    ['approved', 'cancel', 'rejected'],
    true
);

?>

<div class="section-title mt-4">
    Approval Status
</div>

<table class="table table-bordered details-table">

    <?php if (empty($steps)): ?>

        <tr>
            <td><b>Approval</b></td>
            <td>
                <?php if ($level === 0 && $overallStatus === 'approved'): ?>

                    <span class="approval-status status-approved">
                        Self Approved
                    </span>

                <?php else: ?>

                    <span class="approval-status status-pending">
                        Approval assignment pending
                    </span>

                <?php endif; ?>
            </td>
        </tr>

    <?php endif; ?>

    <?php foreach ($steps as $step): ?>

        <?php

        $stage = $step['stage'];
        $state = (int) $step['status'];

        $isWaiting = false;
        $isTatExceeded = false;

        /*
        |--------------------------------------------------------------------------
        | Level 3 sequential status
        |--------------------------------------------------------------------------
        */

        if (
            $level === 3 &&
            !$finished &&
            $createdAt &&
            $state === 0
        ) {

            if ($stage === 'manager') {

                $isTatExceeded = (
                    $managerDeadline !== null &&
                    $now >= $managerDeadline
                );

            } elseif ($stage === 'doctor') {

                $isWaiting = (
                    $firstStatus !== 1 &&
                    $doctorStart !== null &&
                    $now < $doctorStart
                );

                $isTatExceeded = (
                    !$isWaiting &&
                    $doctorDeadline !== null &&
                    $now >= $doctorDeadline
                );

            } elseif ($stage === 'head_office') {

                $isWaiting = (
                    $secondStatus !== 1 &&
                    (
                        $doctorDeadline === null ||
                        $now < $doctorDeadline
                    )
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Display status
        |--------------------------------------------------------------------------
        */

        if ($state === 1) {

            $label = 'Approved';
            $css = 'status-approved';

        } elseif ($state === 2) {

            $label = 'Rejected';
            $css = 'status-rejected';

        } elseif ($finished) {

            $label = 'Not Completed';
            $css = 'status-pending';

        } elseif ($isWaiting) {

            $label = 'Waiting for previous approval';
            $css = 'status-pending';

        } elseif ($isTatExceeded) {

            $label = 'Pending (TAT exceeded)';
            $css = 'status-pending';

        } else {

            $label = 'Pending';
            $css = 'status-pending';
        }

        ?>

        <tr>
            <td>
                <?= html_escape($step['name']) ?>
            </td>

            <td>
                <span class="approval-status <?= $css ?>">
                    <?= html_escape($label) ?>
                </span>
            </td>
        </tr>

    <?php endforeach; ?>

    <tr>
        <td><b>Overall Status</b></td>

        <td>
            <?php

            if ($overallStatus === 'approved') {

                $overallLabel = 'Approved';
                $overallCss = 'status-approved';

            } elseif (
                in_array(
                    $overallStatus,
                    ['cancel', 'rejected'],
                    true
                )
            ) {

                $overallLabel = 'Rejected';
                $overallCss = 'status-rejected';

            } else {

                $overallLabel = 'Pending';
                $overallCss = 'status-pending';
            }

            ?>

            <span class="approval-status <?= $overallCss ?>">
                <?= html_escape($overallLabel) ?>
            </span>
        </td>
    </tr>

</table>