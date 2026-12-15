<?php
$level = (int) ($data['required_level'] ?? 0);
$isFranchise = !empty($isFranchise);

$overallStatus = strtolower(
    (string) ($data['discount_status'] ?? 'pending')
);

$finished = in_array(
    $overallStatus,
    ['approved', 'cancel', 'rejected'],
    true
);

$firstStatus = (int) ($data['first_status'] ?? 0);
$secondStatus = (int) ($data['second_status'] ?? 0);
$thirdStatus = (int) ($data['third_status'] ?? 0);

$createdAt = strtotime(
    (string) ($data['created_at'] ?? '')
);

$now = time();

$managerDeadline = $createdAt
    ? $createdAt + 600
    : null;

$managerApprovedAt = !empty($data['first_approved_on'])
    ? strtotime($data['first_approved_on'])
    : false;

$doctorStart = $managerDeadline;

if (
    $managerDeadline !== null &&
    $firstStatus === 1 &&
    $managerApprovedAt
) {
    $doctorStart = min(
        $managerApprovedAt,
        $managerDeadline
    );
}

$doctorDeadline = $doctorStart !== null
    ? $doctorStart + 600
    : null;

$contacts = [];

/*
|--------------------------------------------------------------------------
| Manager
|--------------------------------------------------------------------------
*/

if (
    !$isFranchise &&
    in_array($level, [1, 2, 3], true)
) {
    $contacts[] = [
        'role' => 'Manager',
        'name' => $data['manager_name'] ?? '',
        'phone' => $data['manager_phone'] ?? '',
        'email' => '',
        'status' => $firstStatus,
        'stage' => 'manager'
    ];
}

/*
|--------------------------------------------------------------------------
| Doctor
|--------------------------------------------------------------------------
*/

if (
    ($level === 2) ||
    ($level === 3 && !$isFranchise)
) {
    $contacts[] = [
        'role' => 'Doctor',
        'name' => $data['doctor_name'] ?? '',
        'phone' => $data['doctor_phone'] ?? '',
        'email' => '',
        'status' => $secondStatus,
        'stage' => 'doctor'
    ];
}

/*
|--------------------------------------------------------------------------
| Head Office
|--------------------------------------------------------------------------
| Level 1/2: fallback after escalation
| Level 3: mandatory final approval
|--------------------------------------------------------------------------
*/

$showHO = false;

if ($level === 3) {

    $showHO = true;
} elseif (
    in_array($level, [1, 2], true) &&
    (
        $thirdStatus !== 0 ||
        (
            !$finished &&
            $managerDeadline !== null &&
            $now >= $managerDeadline
        )
    )
) {

    $showHO = true;
}

if ($showHO) {

    foreach (($team ?? []) as $member) {

        $contacts[] = [
            'role' => 'Head Office',
            'name' => is_array($member)
                ? ($member['name'] ?? '')
                : ($member->name ?? ''),
            'phone' => is_array($member)
                ? ($member['phone'] ?? '')
                : ($member->phone ?? ''),
            'email' => is_array($member)
                ? ($member['email'] ?? '')
                : ($member->email ?? ''),
            'status' => $thirdStatus,
            'stage' => 'head_office'
        ];
    }

    if (empty($team)) {

        $contacts[] = [
            'role' => 'Head Office',
            'name' => 'Assignment pending',
            'phone' => '',
            'email' => '',
            'status' => $thirdStatus,
            'stage' => 'head_office'
        ];
    }
}

/*
|--------------------------------------------------------------------------
| Approval route labels
|--------------------------------------------------------------------------
*/

if ($level === 0) {

    $routeLabel = 'Self Approval';
} elseif ($level === 1) {

    $routeLabel = 'Manager, with Head Office escalation';
} elseif ($level === 2) {

    $routeLabel = $isFranchise
        ? 'Doctor, with Head Office escalation'
        : 'Manager and Doctor, with Head Office escalation';
} elseif ($level === 3) {

    $routeLabel = $isFranchise
        ? 'Head Office'
        : 'Manager, Doctor and Head Office';
} else {

    $routeLabel = 'Assigned approvers';
}
?>

<div class="modal-dialog modal-lg">
    <div class="modal-content">

        <div class="modal-header">
            <h5 class="modal-title">
                Discount Approval Contacts
            </h5>

            <button type="button"
                class="close"
                data-dismiss="modal"
                aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>

        <div class="modal-body">

            <?php if ($level === 0): ?>

                <div class="alert alert-success mb-0">
                    This discount request is self-approved.
                    No additional approver is required.
                </div>

            <?php else: ?>

                <div class="alert alert-info">
                    <strong>Approval Route:</strong>
                    <?= html_escape($routeLabel) ?>

                    <?php if ($level === 3 && !$isFranchise): ?>
                        <div class="mt-2 small">
                            Manager and Doctor have 10-minute
                            approval windows. They may still act
                            after their TAT expires, until the
                            request is finalized. Head Office
                            gives the final approval.
                        </div>
                    <?php endif; ?>
                </div>

                <?php if (empty($contacts)): ?>

                    <div class="alert alert-warning mb-0">
                        No approval contacts are available.
                    </div>

                <?php endif; ?>

                <?php foreach ($contacts as $contact): ?>

                    <?php
                    $name = trim((string) $contact['name']);
                    $phone = trim((string) $contact['phone']);
                    $email = trim((string) $contact['email']);

                    $stage = $contact['stage'];
                    $state = (int) $contact['status'];

                    $dialNumber = preg_replace(
                        '/[^0-9+]/',
                        '',
                        $phone
                    );

                    $statusLabel = 'Pending';
                    $statusClass = 'badge-warning';

                    if ($state === 1) {

                        $statusLabel = 'Approved';
                        $statusClass = 'badge-success';
                    } elseif ($state === 2) {

                        $statusLabel = 'Rejected';
                        $statusClass = 'badge-danger';
                    } elseif ($finished) {

                        $statusLabel = 'Not Completed';
                        $statusClass = 'badge-secondary';
                    } elseif (
                        $level === 3 &&
                        !$isFranchise
                    ) {

                        if (
                            $stage === 'doctor' &&
                            $firstStatus !== 1 &&
                            $doctorStart !== null &&
                            $now < $doctorStart
                        ) {
                            $statusLabel = 'Waiting for Manager';
                        } elseif (
                            $stage === 'head_office' &&
                            $secondStatus !== 1 &&
                            (
                                $doctorDeadline === null ||
                                $now < $doctorDeadline
                            )
                        ) {
                            $statusLabel = 'Waiting for Doctor';
                        } elseif (
                            $stage === 'manager' &&
                            $managerDeadline !== null &&
                            $now >= $managerDeadline
                        ) {
                            $statusLabel = 'Pending (TAT exceeded)';
                        } elseif (
                            $stage === 'doctor' &&
                            $doctorDeadline !== null &&
                            $now >= $doctorDeadline
                        ) {
                            $statusLabel = 'Pending (TAT exceeded)';
                        }
                    }

                    $displayName = $name !== ''
                        ? $name
                        : 'Not assigned';
                    ?>

                    <div class="border rounded p-3 mb-3">

                        <div class="d-flex align-items-center
                                    justify-content-between flex-wrap mb-2">

                            <span class="badge badge-primary">
                                <?= html_escape($contact['role']) ?>
                            </span>

                            <span class="badge <?= $statusClass ?>">
                                <?= html_escape($statusLabel) ?>
                            </span>

                        </div>

                        <h6 class="mb-2">
                            <?= html_escape($displayName) ?>
                        </h6>

                        <div>
                            <strong>Phone:</strong>

                            <?php if ($dialNumber !== ''): ?>

                                <a href="tel:<?= html_escape($dialNumber) ?>">
                                    <?= html_escape($phone) ?>
                                </a>

                            <?php else: ?>

                                <span class="text-muted">
                                    Not available
                                </span>

                            <?php endif; ?>
                        </div>

                        <?php if ($email !== ''): ?>

                            <div class="mt-1"
                                style="overflow-wrap:anywhere;">
                                <strong>Email:</strong>

                                <a href="mailto:<?= html_escape($email) ?>">
                                    <?= html_escape($email) ?>
                                </a>
                            </div>

                        <?php endif; ?>

                    </div>

                <?php endforeach; ?>

            <?php endif; ?>

        </div>

        <div class="modal-footer justify-content-end">

            <button type="button"
                class="btn btn-secondary text-light"
                data-dismiss="modal">
                Close
            </button>

        </div>

    </div>
</div>