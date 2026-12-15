<div class="modal" tabindex="-1" role="dialog" id="bootstrapPopup">

    <style>
        #bootstrapPopup .modal-dialog {
            max-height: calc(100vh - 1rem);
        }

        #bootstrapPopup .modal-content {
            max-height: calc(100vh - 1rem);
            overflow: hidden;
            border: 1px solid #c9c9c9;
            border-radius: 8px;
            box-shadow: 0 12px 36px rgba(0, 0, 0, .2);
        }

        #bootstrapPopup .modal-header,
        #bootstrapPopup .modal-footer {
            background: #fff;
            border-color: #e2e2e2;
            padding: .5rem .75rem;
        }

        #bootstrapPopup .modal-title {
            color: #111;
            font-size: 1rem;
            font-weight: 600;
        }

        #bootstrapPopup .modal-body {
            max-height: calc(100vh - 180px);
            overflow-y: auto;
            background: #f4f4f4;
            padding: .5rem;
        }

        #bootstrapPopup .therapy-section {
            background: #fff;
            border: 1px solid #d8d8d8;
            border-radius: 6px;
            padding: .5rem;
        }

        #bootstrapPopup .therapy-section-heading {
            margin-bottom: .5rem;
        }

        #bootstrapPopup .therapy-section-heading h6 {
            color: #171717;
            font-size: .9rem;
            font-weight: 600;
            margin: 0;
        }

        #bootstrapPopup label {
            color: #555;
            font-size: .7rem;
            font-weight: 600;
            margin-bottom: .15rem;
        }

        #bootstrapPopup .view-value {
            display: block;
            min-height: 28px;
            padding: 4px 8px;
            background: #f8f8f8;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: .8rem;
            color: #222;
            overflow-wrap: anywhere;
        }

        #bootstrapPopup .mb-3 {
            margin-bottom: .5rem !important;
        }

        #bootstrapPopup .therapy-entry-row {
            background: #f8f8f8;
            border: 1px solid #dedede;
            border-left: 3px solid #555;
            border-radius: 6px;
            margin: 0 0 .5rem;
            padding: .5rem;
        }

        #bootstrapPopup .therapy-entry-row:last-child {
            margin-bottom: 0;
        }
    </style>

    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">View Therapy</h5>
                <a href="javascript:void(0);"
                   onclick="Custombox.modal.close();"
                   class="demo-close">
                    <i class="fa fa-times"></i>
                </a>
            </div>
            <div class="modal-body">
                <div class="therapy-section mb-3">
                    <div class="therapy-section-heading">
                        <h6>Patient &amp; Room Details</h6>
                    </div>
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label>Patient UHID</label>
                            <div class="view-value">
                                <?= html_escape($details['uhid'] ?? '') ?>
                            </div>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label>Patient Name</label>
                            <div class="view-value">
                                <?= html_escape($details['patient_name'] ?? '') ?>
                            </div>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label>Therapy Room</label>
                            <div class="view-value">
                                <?php
                                $roomNumber = $assignTherapies[0]->room_number??'';
                                echo html_escape($roomNumber);

                                // foreach ($room ?? [] as $roomValue) {
                                //     if ((string) $roomValue->id === (string) $selectedRoom) {
                                //         $roomNumber = $roomValue->room_number;
                                //         break;
                                //     }
                                // }

                                // echo html_escape($roomNumber);
                                ?>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <label>Therapy Date</label>
                            <div class="view-value">
                                <?= html_escape($details['therapy_date'] ?? '') ?>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Therapy Sessions -->
                <div class="therapy-section mb-3">

                    <div class="therapy-section-heading">
                        <h6>Therapy Sessions</h6>
                    </div>

                    <?php if (!empty($assignTherapies)): ?>

                        <?php foreach ($assignTherapies as $row): ?>

                            <?php
                            $therapyName = $row->service_name??'';
                            $therapistName = $row->therapiestName??'';

                            // foreach ($therapy ?? [] as $therapyValue) {
                            //     if ((string) $therapyValue['id'] === (string) ($row->service_id ?? '')) {
                            //         $therapyName = $therapyValue['name'];
                            //         break;
                            //     }
                            // }

                            // foreach ($therapist ?? [] as $therapistValue) {
                            //     if ((string) $therapistValue['id'] === (string) ($row->therapist_id ?? '')) {
                            //         $therapistName = $therapistValue['name'];
                            //         break;
                            //     }
                            // }

                            $startTime = !empty($row->start_date)
                                ? date('h:i A', strtotime($row->start_date))
                                : '';

                            $duration = $row->duration ?? '';
                            ?>

                            <div class="row therapy-entry-row">

                                <div class="col-md-4 mb-3">
                                    <label>Therapy</label>
                                    <div class="view-value">
                                        <?= html_escape($therapyName) ?>
                                    </div>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label>Therapist</label>
                                    <div class="view-value">
                                        <?= html_escape($therapistName) ?>
                                    </div>
                                </div>

                                <div class="col-md-2 mb-3">
                                    <label>Start Time</label>
                                    <div class="view-value">
                                        <?= html_escape($startTime) ?>
                                    </div>
                                </div>

                                <div class="col-md-2 mb-3">
                                    <label>Time</label>
                                    <div class="view-value">
                                        <?= html_escape($duration) ?>
                                    </div>
                                </div>

                            </div>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <div class="text-muted">
                            No therapy sessions found.
                        </div>

                    <?php endif; ?>

                </div>

                <!-- Remarks -->
                <div class="therapy-section">

                    <div class="therapy-section-heading">
                        <h6>Remarks</h6>
                    </div>

                    <div class="view-value">
                        <?= nl2br(html_escape($assignTherapies[0]->doctor_remark ?? '')) ?>
                    </div>

                </div>

            </div>

            <div class="modal-footer">
                <button type="button"
                    class="btn btn-sm btn-secondary"
                        onclick="Custombox.modal.close();">
                    Close
                </button>
            </div>

        </div>
    </div>
</div>