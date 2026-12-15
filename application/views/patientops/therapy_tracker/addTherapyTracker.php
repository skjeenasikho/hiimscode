<?php $isUpdate = !empty($details['patid']); ?>
<div class="modal" tabindex="-1" role="dialog" id="bootstrapPopup">
    <style>
        #bootstrapPopup .modal-dialog {
            height: calc(100vh - 1rem);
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
        }
        #bootstrapPopup .modal-title {
            color: #111;
            font-weight: 600;
        }
        #bootstrapPopup .demo-close {
            color: #222;
        }
        #therapyForm {
            margin-bottom: 0;
        }
        #therapyForm .modal-body {
            max-height: calc(100vh - 220px);
            overflow-y: auto;
            -webkit-overflow-scrolling: touch;
            background: #f4f4f4;
            padding: .5rem;
        }
        #therapyForm .therapy-section {
            background: #fff;
            border: 1px solid #d8d8d8;
            border-radius: 6px;
            padding: .5rem;
        }
        #therapyForm .therapy-section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .5rem;
            margin-bottom: .45rem;
        }
        #therapyForm .therapy-section-heading h6 {
            color: #171717;
            font-size: .85rem;
            font-weight: 600;
            margin: 0;
        }
        #therapyForm .therapy-entry-row {
            align-items: end;
            background: #f8f8f8;
            border: 1px solid #dedede;
            border-left: 3px solid #555;
            border-radius: 6px;
            margin: 0 0 .5rem;
            padding: .35rem;
        }
        #therapyForm .therapy-entry-row:last-child {
            margin-bottom: 0;
        }
        #therapyForm .therapy-entry-row-added label {
            display: none;
        }
        #therapyForm label {
            color: #333;
            font-size: .73rem;
            font-weight: 600;
            margin-bottom: .15rem;
        }
        #therapyForm .form-control,
        #therapyForm .select2-container--default .select2-selection--single {
            border-color: #cfcfcf;
            border-radius: 4px;
            height: 30px;
            min-height: 30px;
            padding: .15rem .4rem;
            font-size: .8rem;
        }
        #therapyForm .form-control:focus,
        #therapyForm .select2-container--default.select2-container--focus .select2-selection--single {
            border-color: #555;
            box-shadow: 0 0 0 .12rem rgba(0, 0, 0, .12);
        }
        #therapyForm .form-control[readonly] {
            background-color: #ededed;
            color: #333;
        }
        #therapyForm .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 28px;
            padding-left: .4rem;
            font-size: .8rem;
        }
        #therapyForm .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 28px;
        }
        #bootstrapPopup .select2-container--open .select2-dropdown {
            /* display: flex; */
            /* flex-direction: column-reverse; */
            border-color: #bdbdbd;
        }
        #bootstrapPopup .select2-container--default .select2-results__option--highlighted[aria-selected] {
            background: #333;
            color: #fff;
        }
        #therapyForm .patient-details-section {
            background: #f7f7f7;
            border-color: #d8d8d8;
        }
        #therapyForm .patient-details-section .therapy-section-heading h6 {
            color: #222;
        }
        #therapyForm .therapyContainer {
            border-color: #cfcfcf;
        }
        #therapyForm .therapyContainer > .therapy-section-heading {
            border-bottom: 1px solid #e5e5e5;
            padding-bottom: .4rem;
        }
        #therapyForm .remarks-section {
            background: #f7f7f7;
            border-color: #d8d8d8;
        }
        #therapyForm .remarks-section .therapy-section-heading h6 {
            color: #222;
        }
        #therapyForm .remarks-section textarea {
            min-height: 44px;
        }
        #therapyForm .removeTherapyRow {
            height: 30px;
            width: 30px;
            padding: 0;
        }
        #addTherapyRow{
            padding: 5px 2px;
            font-size: 11px;
            background: #fff !important;
        }
        #addTherapyRow:hover{
            background: #ff4081 !important;
        }
        #therapyForm #addTherapyRow,
        #therapyForm button[type="submit"] {
            background: #000;
            border-color: #222;
            color: #fff;
        }
        #therapyForm #addTherapyRow:hover,
        #therapyForm button[type="submit"]:hover {
            background: #000;
            border-color: #000;
            color: #fff;
        }
        #therapyForm .removeTherapyRow,
        #therapyForm .modal-footer .btn-secondary {
            background: #fff;
            border-color: #777;
            color: #222 !important;
        }
        #therapyForm .removeTherapyRow:hover,
        #therapyForm .modal-footer .btn-secondary:hover {
            background: #e9e9e9;
            border-color: #444;
            color: #111 !important;
        }
        @media (max-width: 1199.98px) {
            #therapyForm .therapy-entry-row > div {
                margin-top: .45rem;
            }
            #therapyForm .therapy-entry-row > div:first-child,
            #therapyForm .therapy-entry-row > div:nth-child(2) {
                margin-top: 0;
            }
        }
    </style>
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><?= !empty($details['patid']) ? 'Edit Therapy' : 'Add Therapy' ?></h5>
                <a href="javascript:void(0);" onclick="Custombox.modal.close();" class="demo-close"><i class="fa fa-times"></i></a>
            </div>
            <form id="therapyForm"  action="<?= base_url("patientops/tracker/saveTherapyTraker") ?>" method="POST">
                <div class="modal-body">
                    <?php crsfToken(); ?>
                    <input type="hidden" name="patid" value="<?= html_escape($details['patid'] ?? '') ?>">
                    <div id="therapysuccess" ></div>
                    <div class="therapy-section patient-details-section">
                        <div class="therapy-section-heading">
                            <div>
                                <h6>Patient &amp; Room Details</h6>
                            </div>
                        </div>
                        <div class='row'>
                            <div class='col-md-4'>
                                <label>Patient UHID<span class="text-danger">*</span></label>
                                <input class="form-control"
                                    name='uhid'
                                    id="patientUhid"
                                    placeholder="Search.."
                                    value="<?= $details['uhid'] ?? '' ?>"
                                    <?= (isset($details['uhid'])) ? 'readonly':'' ?> >
                                <input type="hidden" id="doctor_id" name="doctor_id" value="<?= $details['doctor_id'] ?? '' ?>">
                                <input type="hidden" id="patient_id" name="patient_id" value="<?= $details['patient_id'] ?? '' ?>">
                                <input type="hidden" id="therapy_date" name="therapy_date" value="<?= $details['therapy_date'] ?? '' ?>">
                            </div>
                            <div class='col-md-4 mt-2 mt-md-0'>
                                <label>Patient Name<span class="text-danger">*</span></label>
                                <input class="form-control" id="name" readonly value="<?= $details['patient_name'] ?? '' ?>" >
                            </div>
                            <div class='col-md-4 mt-2 mt-md-0'>
                                <label>Therapy Room<span class="text-danger">*</span></label>
                                <select class='form-control' id='therapyRoom' name='room'>
                                    <?php
                                        $selectedRoom = $assignTherapies[0]->room ?? '';
                                        echo "<option value=''>--Select--</option>";
                                        foreach($room??[] as $value){
                                            $selected = ((string) $value->id === (string) $selectedRoom) ? 'selected' : '';
                                            echo "<option {$selected} value='" . html_escape($value->id) . "'>" . html_escape($value->room_number) . "</option>";
                                        }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class='therapyContainer therapy-section mt-2 position-relative'>
                        <div class="therapy-section-heading">
                            <div>
                                <h6>Therapy Sessions</h6>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-primary" id="addTherapyRow">
                                <i class="fa fa-plus" aria-hidden="true"></i> Add More
                            </button>
                        </div>
                        <?php
                            $therapyRows = !empty($assignTherapies) ? $assignTherapies : [null];
                            $therapyRowCount = count($therapyRows);
                            $rowIndex = 0;
                            do {
                                $row = $therapyRows[$rowIndex] ?? null;
                                $selectedServiceId = $row->service_id ?? '';
                                $selectedTherapistId = $row->therapist_id ?? '';
                                $patientServiceId = $row->patient_service_id ?? '';
                                $patientServiceListId = $row->id ?? '';
                                $startTime = !empty($row->start_date) ? date('h:i A', strtotime($row->start_date)) : '';
                                $duration = $row->duration ?? '';
                        ?>
                        <div class="row therapy-entry-row<?= $rowIndex > 0 ? ' therapy-entry-row-added' : '' ?>">

                            <?php if ($isUpdate){ 
                                $checked = (!empty($row->complete_date) && $row->complete_date > 0);
                                ?>
                                <div class='col-md-1 col-xl-1'> 
                                    <label>Complete</label>
                                    <input class='cursor-pointer completeValue' style='margin: 8px;' type='checkbox' name='complete[]' <?= $checked? 'checked': '' ?> value='<?= $selectedServiceId??0 ?>'  >
                                </div>
                            <?php } ?>

                            <div class='col-md-<?= ($isUpdate)? '5': '6' ?> col-xl-<?= ($isUpdate)? '3': '4' ?>'>
                                <label>Therapy<span class="text-danger">*</span></label>
                                <select class='form-control select2Therapy' name='therapy_id[]' <?= $isUpdate && $selectedServiceId  ? 'disabled' : '' ?>>
                                    <option value=''>--Select--</option>
                                    <?php
                                        foreach($therapy ?? [] as $value){
                                            $selected = ((string) $selectedServiceId === (string) $value['id']) ? 'selected' : '';
                                            echo "<option value='" . html_escape($value['id']) . "' data-duration='" . html_escape($value['duration']) . "' {$selected}>" . html_escape($value['name']) . " (₹" . html_escape($value['price']) . ")</option>";
                                        }
                                    ?>
                                </select>
                                <?php if ($isUpdate && $selectedServiceId ): ?>
                                    <input type="hidden" name="therapy_id[]" value="<?= html_escape($selectedServiceId) ?>">
                                <?php endif; ?>
                            </div>
                            <div class='col-md-6 col-xl-3'>
                                <label>Therapist<span class="text-danger">*</span></label>
                                <select class='form-control therapistList' name='therapist_id[]' <?= $isUpdate && $selectedTherapistId ? 'disabled' : '' ?>>
                                    <option value=''>--Select--</option>
                                    <?php
                                        foreach($therapist ?? [] as $value){
                                            $selected = ((string) $selectedTherapistId === (string) $value['id']) ? 'selected' : '';
                                            echo "<option value='" . html_escape($value['id']) . "' {$selected}>" . html_escape($value['name']) . "</option>";
                                        }
                                    ?>
                                </select>
                                <?php if ($isUpdate && $selectedTherapistId): ?>
                                    <input type="hidden" name="therapist_id[]" value="<?= html_escape($selectedTherapistId) ?>">
                                <?php endif; ?>
                            </div>
                            <div class='col-md-6 col-xl-2'>
                                <label>Start Time<span class="text-danger">*</span></label>
                                <input name='start_time[]' class='form-control'
                                    value="<?= html_escape($startTime) ?>"
                                    end_time="<?= html_escape($duration) ?>"
                                    readonly <?= $isUpdate && $startTime ? 'disabled' : '' ?>>
                                <?php if ($isUpdate && $startTime): ?>
                                    <input type="hidden" name="start_time[]" value="<?= html_escape($startTime) ?>">
                                <?php endif; ?>
                            </div>
                            <div class='col-md-6 col-xl-2'>
                                <label>End Time<span class="text-danger">*</span></label>
                                <select class='form-control' name='end_time[]' <?= $isUpdate && $duration ? 'disabled' : '' ?>>
                                    <option value=''>--Select--</option>
                                </select>
                            </div>
                            <?php if ($isUpdate && $duration ): ?>
                                <input type="hidden" name="end_time[]" value="<?= html_escape($duration) ?>">
                            <?php endif; ?>
                            <input type="hidden" name="patient_service_id[]" value="<?= html_escape($patientServiceId) ?>">
                            <input type="hidden" name="patient_service_list[]" value="<?= html_escape($patientServiceListId) ?>">

                            <?php if(!$checked){ ?>
                                <div class="col-12 col-xl-1 d-flex align-items-end justify-content-end">
                                    <button type="button" class="btn btn-outline-danger removeTherapyRow" title="Remove therapy row" aria-label="Remove therapy row" style="<?= $isUpdate && !empty($patientServiceId) ? '' : 'display:none' ?>">
                                        <i class="fa fa-trash" aria-hidden="true"></i>
                                    </button>
                                </div>
                            <?php } ?>

                        </div>
                        <?php
                                $rowIndex++;
                            } while ($rowIndex < $therapyRowCount);
                        ?>
                    </div>
                    <div class="therapy-section remarks-section mt-2">
                        <div class="row">
                            <div class='col-12'>
                                <label>Remarks</label>
                                <textarea name='remark' rows='5' style="height: auto;" class='form-control' oninput="onlyAlphaAndNumber(this)"><?= html_escape($assignTherapies[0]->doctor_remark ?? '') ?></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary text-light" id='closed'  onclick="Custombox.modal.close();" >Close</button>
                    <button type="submit" class="btn btn-primary text-light"><?= !empty($details['patid']) ? 'Update' : 'Save' ?></button>
                </div>
            </form>
        </div>
    </div>
</div>