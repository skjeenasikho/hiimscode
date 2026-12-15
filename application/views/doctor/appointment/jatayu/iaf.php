<link rel="stylesheet" href="<?= base_url('public/jatayu/clinical.css') ?>">

<?php if ($jatayuEnabled):
    $this->load->view('doctor/appointment/jatayu/voice_widget'); ?>

    <script>
        window.HIIMS_JATAYU = <?= json_encode([
                                    'enabled'    => true,
                                    'auth'       => $jatayuSession ?: NULL,
                                    'patient'    => $jatayuContext,
                                    'doctor'     => $doctor,
                                    'summaryUrl' => $jatayuSummaryUrl
                                ], JSON_HEX_TAG |
                                    JSON_HEX_AMP |
                                    JSON_HEX_APOS |
                                    JSON_HEX_QUOT) ?>;
    </script>

    <?php /* <script src="<?= base_url('public/jatayu/clinical-ui.js') ?>"></script> */ ?>
    <script src="<?= base_url('public/jatayu/body-mapping.js') ?>"></script>

    <script src="<?= base_url('public/jatayu/hiims-integration.js') ?>"></script>

    <script src="<?= base_url('public/jatayu/voice-widget.js') ?>"></script>

    <script type="module" src="<?= base_url('public/jatayu/jatayu-voice-ai.js') ?>"></script>

<?php else: ?>

    <script>
        window.HIIMS_JATAYU = {
            enabled: false
        };
    </script>

<?php endif; ?>

<script src="<?= base_url('public/jatayu/clinical-payload.js') ?>"></script>

<script>
    window.HIIMS_CLINICAL = <?= json_encode(
        $clinicalContext,
        JSON_HEX_TAG |
        JSON_HEX_AMP |
        JSON_HEX_APOS |
        JSON_HEX_QUOT
    ) ?>;
</script>

<style>
    .shell {
        max-width: 1450px;
        margin: auto
    }

    .nav-tabs {
        display: flex;
        flex-wrap: nowrap;
        overflow-x: auto
    }

    .nav-tabs .nav-item {
        flex: 1;
        min-width: 112px;
        text-align: center
    }

    .nav-tabs .nav-link {
        color: #526174;
        padding: 12px 5px
    }

    .nav-tabs .nav-link.active {
        color: #087c56;
        border-top: 3px solid #087c56
    }

    .step {
        display: block;
        margin: 0 auto 8px;
        width: 30px;
        height: 30px;
        line-height: 30px;
        border-radius: 50%;
        background: #e9ecef;
        font-weight: bold
    }

    .active .step {
        outline: 2px solid #087c56
    }

    .done .step {
        background: #087c56;
        color: white
    }

    .step-label {
        display: block;
        min-height: 42px;
        font-size: 12px;
        font-weight: 600
    }

    .nav-tabs .progress {
        height: 5px;
        margin: 5px 12px
    }

    .pct {
        font-size: 11px
    }

    .form-group label {
        font-weight: 600;
        font-size: 14px
    }

    textarea.form-control {
        min-height: 85px
    }

    .pill {
        margin: 3px
    }

    .pill.selected {
        background: #087c56;
        color: white;
        border-color: #087c56
    }

    .ai-filled {
        border-color: #d69e25 !important;
        background: #fff9e8 !important
    }

    .subsection-title {
        font-size: 16px;
        border-bottom: 1px solid #ddd;
        padding: 10px 0
    }

    .gynaec-fields,
    .ayur-grid,
    .balance-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
        gap: 12px
    }

    .pain-layout,
    .pain-diagram-container,
    .pain-controls {
        display: flex;
        flex-wrap: wrap;
        gap: 12px
    }

    .pain-svg-wrapper svg {
        width: 150px;
        cursor: crosshair
    }

    .pain-mark-type {
        cursor: pointer;
        padding: 6px;
        border: 1px solid #ddd
    }

    .pain-mark-type.active {
        border-color: #087c56
    }

    .pain-note {
        flex: 1;
        min-width: 200px
    }

    .medicine-table input {
        min-width: 100px
    }

    .hidden {
        display: none
    }

    .tab-pane {
        padding: 22px
    }

    .form-footer {
        position: sticky;
        bottom: 0;
        background: white;
        padding: 14px;
        border-top: 1px solid #ddd;
        z-index: 5
    }

    .progress {
        height: 8px
    }

    .pain-legend {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        font-size: 12px;
        font-weight: 500;
        color: #495057;
    }

    .pain-legend span {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .pain-legend i {
        display: inline-block;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        flex-shrink: 0;
    }
</style>
<main class="shell p-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div><small class="text-muted">JATAYU / CLINICAL WORKSPACE</small>
            <h4>Clinical Assessment Record</h4>
        </div><span class="text-muted small">AI-assisted documentation</span>
    </div>
    <div class="card mb-3">
        <div class="card-body">
            <div class="d-flex justify-content-between"><strong>Form completion</strong><span id="sectionsCompleteCount">0 of 8 sections complete</span><strong id="overall">0%</strong></div>
            <div class="progress mt-2">
                <div id="overallBar" class="progress-bar bg-success" style="width:0%"></div>
            </div>
        </div>
    </div>
    <?php if (!empty($jatayuEnabled)): ?>
        <div class="card mb-3">
            <div class="card-body py-3"><strong>Voice documentation</strong>
                <div id="voiceWidgetMount" class="mt-2"></div><small class="text-muted">Connect Jatayu voice widget here. Review AI suggestions before saving.</small>
                <div id="aiStatus" role="status"></div>
            </div>
        </div>
    <?php endif; ?>
    <form id="clinicalForm">
        <div class="card">
            <input type="hidden" name="jatayu_payload" id="jatayu_payload" value="" data-progress-ignore>
            <ul class="nav nav-tabs" role="tablist">
                <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#section1" role="tab"><span class="step">1</span><span class="step-label">Patient Presentation</span>
                        <div class="progress">
                            <div class="progress-bar bg-success" style="width:0%"></div>
                        </div><small class="pct">0%</small>
                    </a>
                </li>
                <li class="nav-item"><a class="nav-link " data-toggle="tab" href="#section2" role="tab"><span class="step">2</span><span class="step-label">Medications</span>
                        <div class="progress">
                            <div class="progress-bar bg-success" style="width:0%"></div>
                        </div><small class="pct">0%</small>
                    </a>
                </li>
                <li class="nav-item"><a class="nav-link " data-toggle="tab" href="#section3" role="tab"><span class="step">3</span><span class="step-label">Systemic Review</span>
                        <div class="progress">
                            <div class="progress-bar bg-success" style="width:0%"></div>
                        </div><small class="pct">0%</small>
                    </a>
                </li>
                <li class="nav-item"><a class="nav-link " data-toggle="tab" href="#section4" role="tab"><span class="step">4</span><span class="step-label">Specialized History</span>
                        <div class="progress">
                            <div class="progress-bar bg-success" style="width:0%"></div>
                        </div><small class="pct">0%</small>
                    </a>
                </li>
                <li class="nav-item"><a class="nav-link " data-toggle="tab" href="#section5" role="tab"><span class="step">5</span><span class="step-label">Physical Exam</span>
                        <div class="progress">
                            <div class="progress-bar bg-success" style="width:0%"></div>
                        </div><small class="pct">0%</small>
                    </a>
                </li>
                <li class="nav-item"><a class="nav-link " data-toggle="tab" href="#section6" role="tab"><span class="step">6</span><span class="step-label">Investigations</span>
                        <div class="progress">
                            <div class="progress-bar bg-success" style="width:0%"></div>
                        </div><small class="pct">0%</small>
                    </a>
                </li>
                <li class="nav-item"><a class="nav-link " data-toggle="tab" href="#section7" role="tab"><span class="step">7</span><span class="step-label">Treatment Plan</span>
                        <div class="progress">
                            <div class="progress-bar bg-success" style="width:0%"></div>
                        </div><small class="pct">0%</small>
                    </a>
                </li>
                <li class="nav-item"><a class="nav-link " data-toggle="tab" href="#section8" role="tab"><span class="step">8</span><span class="step-label">Panchkarma Therapies</span>
                        <div class="progress">
                            <div class="progress-bar bg-success" style="width:0%"></div>
                        </div><small class="pct">0%</small>
                    </a>
                </li><?php /*
                <li class="nav-item"><a class="nav-link " data-toggle="tab" href="#section9" role="tab"><span class="step">9</span><span class="step-label">Diagnosis Proforma</span>
                        <div class="progress">
                            <div class="progress-bar bg-success" style="width:0%"></div>
                        </div><small class="pct">0%</small>
                    </a>
                </li>
                
                <li class="nav-item"><a class="nav-link " data-toggle="tab" href="#section9" role="tab"><span class="step">9</span><span class="step-label">Progress</span>
                        <div class="progress">
                            <div class="progress-bar bg-success" style="width:0%"></div>
                        </div><small class="pct">0%</small>
                    </a>
                </li> */ ?>
            </ul>
            <div class="tab-content">
                <div class="tab-pane fade show active" data-section="patient-presentation" id="section1" role="tabpanel">

                    <div class="card-content row">
                        <div class="form-group col-md-12">
                            <label for="chiefComplaint">Chief Complaint <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="chiefComplaint" minlength="10" name="chiefComplaint" placeholder="Describe main complaint..." required></textarea>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="symptoms">Symptoms <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="symptoms" name="symptoms" placeholder="List all symptoms..." required></textarea>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="hpi">History of Present Illness (HPI)</label>
                            <textarea class="form-control" id="hpi" name="hpi" placeholder="Onset, duration, progression..." data-progress-ignore></textarea>
                        </div>
                        <div class="form-group col-md-6" style="display: none;">
                            <label for="gender">Gender</label>
                            <select class="form-control" id="gender" name="gender">
                                <option value="">Select gender</option>
                                <option value="Male" <?= $patient['gender'] == 'Male' ? 'selected' : '' ?>>Male</option>
                                <option value="Female" <?= $patient['gender'] == 'Female' ? 'selected' : '' ?>>Female</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="socialHistory">Social History</label>
                            <textarea class="form-control" id="socialHistory" name="socialHistory" placeholder="Occupation, lifestyle..." data-progress-ignore></textarea>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="pastMedicalHistory">Past Medical History</label>
                            <textarea class="form-control" id="pastMedicalHistory" name="pastMedicalHistory" placeholder="Previous conditions..." data-progress-ignore></textarea>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="familyHistory">Family History</label>
                            <textarea class="form-control" id="familyHistory" name="familyHistory" placeholder="Hereditary conditions..." data-progress-ignore></textarea>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="presentationRemarks">Doctor Notes</label>
                            <textarea class="form-control" id="presentationRemarks" name="presentationRemarks" placeholder="Additional notes..." data-progress-ignore></textarea>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" data-section="medications" id="section2" role="tabpanel">

                    <div class="card-content row">
                        <div class="form-group col-md-12">
                            <div class="pills-group">
                                <label class="pills-group-label">Current Medication <span class="text-danger">*</span></label>
                                <div class="pills-container" data-required="true" data-label="Current Medication">
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="currentMedication" data-value="YES" type="button">YES</button>
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="currentMedication" data-value="NO" type="button">NO</button>
                                </div>
                            </div>
                        </div>
                        <div class="form-group col-md-12"><label for="doctorNotes">Remarks / Doctor Notes</label><textarea class="form-control" id="doctorNotes" name="doctorNotes" placeholder="Doctor notes on current medications..." data-progress-ignore></textarea></div>
                        <div class="form-group col-md-12"><label for="surgeryHistory">Surgery History</label><textarea class="form-control" id="surgeryHistory" name="surgeryHistory" placeholder="Previous hospitalizations..." data-progress-ignore></textarea></div>
                    </div>
                </div>
                <div class="tab-pane fade" data-section="systemic-review" id="section3" role="tabpanel">

                    <div class="card-content row">
                        <div class="form-group col-md-6">
                            <div class="pills-group"><label class="pills-group-label">Diabetes</label>
                                <div class="pills-container">
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="diabetes" data-value="YES" type="button">YES</button>
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="diabetes" data-value="NO" type="button">NO</button>
                                </div>
                            </div>
                        </div>
                        <div class="form-group col-md-6"><label for="diabetesNotes">Diabetes Notes</label><textarea class="form-control" id="diabetesNotes" name="diabetesNotes" placeholder="e.g. Type 2, on Metformin, HbA1c 7.2"></textarea></div>
                        <div class="form-group col-md-12"><label for="diabetesYears">Years If Diabetic</label><input class="form-control" id="diabetesYears" name="diabetesYears" placeholder="e.g. 5" type="text" /></div>
                        <div class="form-group col-md-6">
                            <div class="pills-group"><label class="pills-group-label">Blood Pressure</label>
                                <div class="pills-container">
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="bloodPressure" data-value="High BP" type="button">High BP</button>
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="bloodPressure" data-value="Low BP" type="button">Low BP</button>
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="bloodPressure" data-value="No" type="button">No</button>
                                </div>
                            </div>
                        </div>
                        <div class="form-group col-md-6"><label for="bpRemarks">Remarks</label><textarea class="form-control" id="bpRemarks" name="bpRemarks" placeholder="BP remarks..."></textarea></div>
                        <div class="form-group col-md-6">
                            <div class="pills-group"><label class="pills-group-label">Thyroid Disorder</label>
                                <div class="pills-container">
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="thyroid" data-value="Hypothyroid" type="button">Hypothyroid</button>
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="thyroid" data-value="Hyperthyroid" type="button">Hyperthyroid</button>
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="thyroid" data-value="No" type="button">No</button>
                                </div>
                            </div>
                        </div>
                        <div class="form-group col-md-6"><label for="thyroidRemarks">Remarks</label><textarea class="form-control" id="thyroidRemarks" name="thyroidRemarks" placeholder="Thyroid remarks..."></textarea></div>
                        <div class="form-group col-md-6">
                            <div class="pills-group"><label class="pills-group-label">Allergy History</label>
                                <div class="pills-container">
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="allergy" data-value="Food" type="button">Food</button>
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="allergy" data-value="Drug" type="button">Drug</button>
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="allergy" data-value="Other" type="button">Other</button>
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="allergy" data-value="None" type="button">None</button>
                                </div>
                            </div>
                        </div>
                        <div class="form-group col-md-6"><label for="allergyDetails">Allergy Details</label><textarea class="form-control" id="allergyDetails" name="allergyDetails" placeholder="Describe allergy reactions..."></textarea></div>
                    </div>
                </div>
                <div class="tab-pane fade" data-section="specialized-history" id="section4" role="tabpanel">

                    <div class="card-content row">
                        <!-- Gynaec / Obs History -->
                        <div class="gynaec-section full col-md-12" id="gynaecSection">
                            <h3 class="subsection-title">Gynaec / Obs History</h3>
                            <div class="gynaec-na hidden" id="gynaecNA">N/A (Male Patient)</div>
                            <div class="gynaec-fields" id="gynaecFields">
                                <div class="form-group">
                                    <div class="pills-group"><label class="pills-group-label">Cycle</label>
                                        <div class="pills-container">
                                            <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="gynaecCycle" data-value="Regular" type="button">Regular</button>
                                            <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="gynaecCycle" data-value="Irregular" type="button">Irregular</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="pills-group"><label class="pills-group-label">Flow</label>
                                        <div class="pills-container">
                                            <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="gynaecFlow" data-value="Normal" type="button">Normal</button>
                                            <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="gynaecFlow" data-value="Heavy" type="button">Heavy</button>
                                            <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="gynaecFlow" data-value="Scanty" type="button">Scanty</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group"><label for="gynaecPain">Pain</label><input class="form-control" id="gynaecPain" name="gynaecPain" placeholder="Pain details..." type="text" /></div>
                                <div class="form-group"><label for="gynaecDischarge">Discharge</label><input class="form-control" id="gynaecDischarge" name="gynaecDischarge" placeholder="Discharge details..." type="text" /></div>
                                <div class="form-group"><label for="gynaecPregnancy">Pregnancy</label><input class="form-control" id="gynaecPregnancy" name="gynaecPregnancy" placeholder="G_P_A_L format..." type="text" /></div>
                                <div class="form-group"><label for="gynaecMiscarriage">Miscarriage</label><input class="form-control" id="gynaecMiscarriage" name="gynaecMiscarriage" placeholder="Miscarriage history..." type="text" /></div>
                                <div class="form-group full" style="grid-column:1/-1"><label for="gynaecRemarks">Remarks</label><textarea class="form-control" id="gynaecRemarks" name="gynaecRemarks" placeholder="Additional gynaec notes..."></textarea></div>
                            </div>
                        </div>
                        <!-- Mental & Psychological Health -->
                        <div class="form-group col-md-12">
                            <h3 class="subsection-title">
                                Mental &amp; Psychological Health
                            </h3>
                        </div>

                        <!-- Anxiety -->
                        <div class="form-group col-md-6">
                            <label>Anxiety</label>
                            <div class="pills-container">
                                <button type="button" aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="anxiety" data-value="Mild">Mild</button>
                                <button type="button" aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="anxiety" data-value="Moderate">Moderate</button>
                                <button type="button" aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="anxiety" data-value="Severe">Severe</button>
                                <button type="button" aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="anxiety" data-value="None">None</button>
                            </div>
                        </div>

                        <!-- Depression -->
                        <div class="form-group col-md-6">
                            <label>Depression</label>
                            <div class="pills-container">
                                <button type="button" aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="depression" data-value="Mild">Mild</button>
                                <button type="button" aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="depression" data-value="Moderate">Moderate</button>
                                <button type="button" aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="depression" data-value="Severe">Severe</button>
                                <button type="button" aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="depression" data-value="None">None</button>
                            </div>
                        </div>

                        <!-- Sleep Quality -->
                        <div class="form-group col-md-6">
                            <label>Sleep Quality</label>
                            <div class="pills-container">
                                <button type="button" aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="sleepQuality" data-value="Good">Good</button>
                                <button type="button" aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="sleepQuality" data-value="Fair">Fair</button>
                                <button type="button" aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="sleepQuality" data-value="Poor">Poor</button>
                                <button type="button" aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="sleepQuality" data-value="Insomnia">Insomnia</button>
                            </div>
                        </div>

                        <!-- Stress Level -->
                        <div class="form-group col-md-6">
                            <label>
                                Stress Level <span class="text-danger">*</span>
                            </label>
                            <div class="pills-container" data-required="true" data-label="Stress Level">
                                <button type="button" aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="stressLevel" data-value="Mild">Mild</button>
                                <button type="button" aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="stressLevel" data-value="Moderate">Moderate</button>
                                <button type="button" aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="stressLevel" data-value="Severe">Severe</button>
                                <button type="button" aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="stressLevel" data-value="None">None</button>
                            </div>
                        </div>

                        <!-- Remarks / Doctor Notes -->
                        <div class="form-group col-md-12">
                            <label for="mentalHealthRemarks">
                                Remarks / Doctor Notes
                            </label>
                            <textarea class="form-control" id="mentalHealthRemarks" name="mentalHealthRemarks" rows="3" placeholder="Doctor notes on stress and psychological health..."></textarea>
                        </div>
                        <!-- Systemic Notes -->
                        <div class="form-group full col-md-12">
                            <h3 class="subsection-title">Systemic Notes</h3>
                        </div>
                        <div class="form-group col-md-6">
                            <div class="pills-group"><label class="pills-group-label">Gastro</label>
                                <div class="pills-container">
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="gastro" data-value="Acidity" type="button">Acidity</button>
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="gastro" data-value="GERD" type="button">GERD</button>
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="gastro" data-value="Gas" type="button">Gas</button>
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="gastro" data-value="Abdominal Pain" type="button">Abdominal Pain</button>
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="gastro" data-value="Constipation" type="button">Constipation</button>
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="gastro" data-value="Loose Stool" type="button">Loose Stool</button>
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="gastro" data-value="Nausea" type="button">Nausea</button>
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="gastro" data-value="Other" type="button">Other</button>
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="gastro" data-value="None" type="button">None</button>
                                </div>
                            </div>
                        </div>
                        <div class="form-group col-md-6"><label for="gastroRemarks">Remarks / Doctor Notes</label><textarea class="form-control" id="gastroRemarks" name="gastroRemarks" placeholder="Gastro system remarks..."></textarea></div>
                        <div class="form-group col-md-6">
                            <div class="pills-group"><label class="pills-group-label">Respiratory</label>
                                <div class="pills-container">
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="respiratory" data-value="SOB" type="button">SOB</button>
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="respiratory" data-value="Cough" type="button">Cough</button>
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="respiratory" data-value="Fever" type="button">Fever</button>
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="respiratory" data-value="Asthma" type="button">Asthma</button>
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="respiratory" data-value="Wheeze" type="button">Wheeze</button>
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="respiratory" data-value="Other" type="button">Other</button>
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="respiratory" data-value="None" type="button">None</button>
                                </div>
                            </div>
                        </div>
                        <div class="form-group col-md-6"><label for="respiratoryRemarks">Remarks</label><textarea class="form-control" id="respiratoryRemarks" name="respiratoryRemarks" placeholder="Respiratory system remarks..."></textarea></div>
                        <div class="form-group col-md-6">
                            <div class="pills-group"><label class="pills-group-label">Cardiac</label>
                                <div class="pills-container">
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="cardiac" data-value="Chest Pain" type="button">Chest Pain</button>
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="cardiac" data-value="Palpitations" type="button">Palpitations</button>
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="cardiac" data-value="Sweating" type="button">Sweating</button>
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="cardiac" data-value="Dizziness" type="button">Dizziness</button>
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="cardiac" data-value="Other" type="button">Other</button>
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="cardiac" data-value="None" type="button">None</button>
                                </div>
                            </div>
                        </div>
                        <div class="form-group col-md-6"><label for="cardiacRemarks">Remarks</label><textarea class="form-control" id="cardiacRemarks" name="cardiacRemarks" placeholder="Cardiac system remarks..."></textarea></div>
                        <div class="form-group col-md-6">
                            <div class="pills-group"><label class="pills-group-label">Nervous System</label>
                                <div class="pills-container">
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="nervous" data-value="Headache" type="button">Headache</button>
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="nervous" data-value="Sensory Loss" type="button">Sensory Loss</button>
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="nervous" data-value="Weakness" type="button">Weakness</button>
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="nervous" data-value="Other" type="button">Other</button>
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="nervous" data-value="None" type="button">None</button>
                                </div>
                            </div>
                        </div>
                        <div class="form-group col-md-6"><label for="nervousRemarks">Remarks</label><textarea class="form-control" id="nervousRemarks" name="nervousRemarks" placeholder="Nervous system remarks..."></textarea></div>
                        <div class="form-group col-md-6">
                            <div class="pills-group"><label class="pills-group-label">Urinary System</label>
                                <div class="pills-container">
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="urinary" data-value="Burning" type="button">Burning</button>
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="urinary" data-value="Frequency" type="button">Frequency</button>
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="urinary" data-value="Blood" type="button">Blood</button>
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="urinary" data-value="Low Output" type="button">Low Output</button>
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="urinary" data-value="Edema" type="button">Edema</button>
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="urinary" data-value="Stones" type="button">Stones</button>
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="urinary" data-value="Other" type="button">Other</button>
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="urinary" data-value="None" type="button">None</button>
                                </div>
                            </div>
                        </div>
                        <div class="form-group col-md-6"><label for="urinaryRemarks">Remarks</label><textarea class="form-control" id="urinaryRemarks" name="urinaryRemarks" placeholder="Urinary system remarks..."></textarea></div>
                    </div>
                </div>
                <div class="tab-pane fade" data-section="physical-examination" id="section5" role="tabpanel">

                    <div class="card-content row">
                        <h3 class="subsection-title col-md-12 mx-3">Balance and Mobility</h3>
                        <div class="form-group full balance-row col-md-12">
                            <div class="pills-group"><label class="pills-group-label">Sitting <span class="text-danger">*</span></label>
                                <div class="pills-container" data-required="true" data-label="Sitting">
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="balanceSitting" data-value="Normal" type="button">Normal</button>
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="balanceSitting" data-value="Abnormal" type="button">Abnormal</button>
                                </div>
                            </div>
                            <div class="pills-group"><label class="pills-group-label">Standing <span class="text-danger">*</span></label>
                                <div class="pills-container" data-required="true" data-label="Standing">
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="balanceStanding" data-value="Normal" type="button">Normal</button>
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="balanceStanding" data-value="Abnormal" type="button">Abnormal</button>
                                </div>
                            </div>
                            <div class="pills-group"><label class="pills-group-label">Walking <span class="text-danger">*</span></label>
                                <div class="pills-container" data-required="true" data-label="Walking">
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="balanceWalking" data-value="Normal" type="button">Normal</button>
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="balanceWalking" data-value="Abnormal" type="button">Abnormal</button>
                                </div>
                            </div>
                            <div class="form-group remarks-box"><label for="balanceRemarks">Remarks</label><textarea class="form-control" id="balanceRemarks" name="balanceRemarks" placeholder="Notes..." data-progress-ignore></textarea></div>
                        </div>
                        <h3 class="subsection-title col-md-12 mx-3">Pain Assessment</h3>
                        <div class="form-group col-md-5"><label for="painSite">Pain Site</label><input class="form-control" id="painSite" name="painSite" placeholder="e.g. Lower back, right knee..." type="text" data-progress-ignore /></div>
                        <div class="form-group col-md-7">
                            <div class="pills-group"><label class="pills-group-label">Pain Scale (0–10)</label>
                                <small style="color:var(--text-secondary);font-size:12px;">Score 10 — Worst possible pain</small>
                                <div class="pills-container" data-progress-ignore>
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="painScale" data-value="0" type="button">0</button><button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="painScale" data-value="1" type="button">1</button>
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="painScale" data-value="2" type="button">2</button><button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="painScale" data-value="3" type="button">3</button>
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="painScale" data-value="4" type="button">4</button><button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="painScale" data-value="5" type="button">5</button>
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="painScale" data-value="6" type="button">6</button><button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="painScale" data-value="7" type="button">7</button>
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="painScale" data-value="8" type="button">8</button><button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="painScale" data-value="9" type="button">9</button>
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="painScale" data-value="10" type="button">10</button>
                                </div>
                            </div>
                        </div>
                        <div class="pain-section full col-md-12">
                            <p class="pain-instructions">Click on the body diagram to mark pain areas. Click on a marker to remove it.</p>
                            <div class="pain-controls">
                                <div class="pain-mark-type pain active"><span class="pain-mark-indicator"></span> Pain / Tenderness</div>
                                <div class="pain-mark-type swelling"><span class="pain-mark-indicator"></span> Swelling</div>
                                <div class="pain-mark-type numbness"><span class="pain-mark-indicator"></span> Numbness</div>
                                <button class="pain-clear-all btn btn-sm btn-outline-secondary" type="button">Clear All</button>
                                <span class="pain-count">0 marks placed</span>
                            </div>
                            <div class="pain-layout mt-3">
                                <?php
                                $isMale = strtolower($patient['gender']) === 'male';

                                $im = $isMale ? 'maleBodyFrontView' : 'femaleBodyFrontView';
                                $im1 = $isMale ? 'maleBodyBackView' : 'femaleBodyBackView';
                                ?>
                                <div class="pain-diagram-container">
                                    <div class="pain-svg-wrapper">
                                        <div class="pain-image-container" data-view="front">
                                            <img src="<?= base_url("public/jatayu/{$im}.svg") ?>"
                                                alt="Front View" id="painMappingFront" draggable="false">
                                            <div class="pain-overlay"></div>
                                        </div>
                                        <div class="pain-svg-label text-center">
                                            Front View
                                        </div>
                                    </div>

                                    <div class="pain-svg-wrapper">
                                        <div class="pain-image-container" data-view="back">
                                            <img src="<?= base_url("public/jatayu/{$im1}.svg") ?>"
                                                alt="Back View" id="painMappingBack" draggable="false">
                                            <div class="pain-overlay"></div>
                                        </div>
                                        <div class="pain-svg-label text-center">
                                            Back View
                                        </div>
                                    </div>
                                </div>

                                <div class="pain-note">
                                    <label style="font-weight: 600;">Legend</label>
                                    <div class="pain-legend">
                                        <span><i style="background:#ef4444;"></i> Pain / Tenderness</span>
                                        <span><i style="background:#f59e0b;"></i> Swelling</span>
                                        <span><i style="background:#3b82f6;"></i> Numbness</span>
                                    </div>
                                    <br>
                                    <label for="painLocationNotes" style="font-weight: 600;">Pain Location Notes</label><textarea class="form-control" id="painLocationNotes" name="painLocationNotes" placeholder="e.g. Lower back (L4-L5), right knee lateral..." data-progress-ignore></textarea>
                                </div>
                            </div>
                            <input id="painMarks" type="hidden" name="painMarks" value="[]" />
                        </div>
                        <div class="form-group full col-md-12">
                            <h3 class="subsection-title">Ashta Vidha Pariksha</h3>
                        </div>
                        <div class="ayur-grid full col-md-12">
                            <div class="form-group">
                                <label for="tongue">Tongue (Jihwa)</label>
                                <input class="form-control" id="tongue" name="tongue" placeholder="Appearance..." type="text" data-progress-ignore />
                            </div>
                            <div class="form-group">
                                <label for="pulse">Pulse (Nadi)</label>
                                <input class="form-control" id="pulse" name="pulse" placeholder="Quality, Rate..." type="text" data-progress-ignore />
                            </div>
                            <div class="form-group">
                                <label for="eyes">Eyes (Drishti)</label>
                                <input class="form-control" id="eyes" name="eyes" placeholder="Observations..." type="text" data-progress-ignore />
                            </div>
                            <div class="form-group">
                                <label for="nails">Nails (Nakha)</label>
                                <input class="form-control" id="nails" name="nails" placeholder="Color, Texture..." type="text" data-progress-ignore />
                            </div>
                            <div class="form-group">
                                <label for="pittaNotes">Pitta</label>
                                <input class="form-control" id="pittaNotes" name="pittaNotes" placeholder="Assessment..." type="text" data-progress-ignore />
                            </div>
                            <div class="form-group">
                                <label for="kaphaNotes">Kapha</label>
                                <input class="form-control" id="kaphaNotes" name="kaphaNotes" placeholder="Assessment..." type="text" data-progress-ignore />
                            </div>
                            <div class="form-group">
                                <label for="vataNotes">Dosha-Vata</label>
                                <textarea class="form-control" id="vataNotes" name="vataNotes" placeholder="Assessment..." data-progress-ignore></textarea>
                            </div>
                            <div class="form-group">
                                <label for="overallPrakriti">Overall Prakriti <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="overallPrakriti" name="overallPrakriti" placeholder="Constitution..." required></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" data-section="investigations" id="section6" role="tabpanel">

                    <div class="card-content row">
                        <div class="investigation-column col-md-6">
                            <div class="form-group">
                                <div class="pills-group"><label class="pills-group-label">Radiology Findings</label>
                                    <div class="pills-container" data-progress-ignore>
                                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="radiology" data-value="X-Ray" type="button">X-Ray</button>
                                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="radiology" data-value="MRI" type="button">MRI</button>
                                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="radiology" data-value="Ultrasound" type="button">Ultrasound</button>
                                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="radiology" data-value="Other" type="button">Other</button>
                                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="radiology" data-value="None" type="button">None</button>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="radiologyRemarks">Radiology Remarks</label>
                                <textarea class="form-control" id="radiologyRemarks" name="radiologyRemarks" placeholder="Remarks on radiology findings..." data-progress-ignore></textarea>
                            </div>
                            <div class="form-group">
                                <label for="provisionalDiagnosis">Provisional Diagnosis</label>
                                <textarea class="form-control" id="provisionalDiagnosis" name="provisionalDiagnosis" placeholder="Working diagnosis..." data-progress-ignore></textarea>
                            </div>
                        </div>
                        <div class="investigation-column col-md-6">
                            <div class="form-group">
                                <div class="pills-group"><label class="pills-group-label">Laboratory Tests</label>
                                    <div class="pills-container" data-progress-ignore>
                                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="laboratory" data-value="Blood" type="button">Blood</button>
                                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="laboratory" data-value="Urine" type="button">Urine</button>
                                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="laboratory" data-value="Culture" type="button">Culture</button>
                                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="laboratory" data-value="Other" type="button">Other</button>
                                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="laboratory" data-value="None" type="button">None</button>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="labTestsPrescribed">Lab Tests Prescribed By Doctor</label>
                                <textarea class="form-control" id="labTestsPrescribed" name="labTestsPrescribed" placeholder="e.g. CBC, LFT, RFT, HbA1c..." data-progress-ignore></textarea>
                            </div>
                            <div class="form-group">
                                <label for="finalDiagnosis">Final Diagnosis <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="finalDiagnosis" name="finalDiagnosis" placeholder="Confirmed diagnosis after investigations..." required></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" data-section="treatment-plan" id="section7" role="tabpanel">

                    <div class="card-content row">
                        <div class="form-group col-md-6"><label for="patientEducation">Patient Education</label><textarea class="form-control" id="patientEducation" name="patientEducation" placeholder="Patient education and advice..." data-progress-ignore></textarea></div>
                        <div class="form-group col-md-12">
                            <label>Prescribed Medicines</label>
                            <div class="medicine-table-wrapper table-responsive">
                                <table class="medicine-table table table-bordered table-sm" id="treatmentMedicineTable">
                                    <thead>
                                        <tr>
                                            <th>Medicine</th>
                                            <th>Qty</th>
                                            <th>Dosage</th>
                                            <th>Frequency</th>
                                            <th>Days</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <select class=" selectToolDropdown initSelect2 form-control add-medicine-initial" data-field="medicine" name="medicine[]" onchange="addQtyByProduct(this)">
                                                    <option value="">--Select--</option>
                                                    <?php
                                                    if ($medicine) {
                                                        foreach ($medicine as $key => $value) {
                                                            $label = str_replace('_', ' ', $key);
                                                            echo "<optgroup label='{$label}'>";
                                                            foreach ($value as $childKey => $childValue) {
                                                                echo "<option value=\"{$childValue->id}__{$childValue->name}\" labelType=\"{$label}\" qty=\"{$childValue->remaining_quantity}\" price=\"{$childValue->price}\" {$selected}>{$childValue->name}</option>";
                                                            }
                                                            echo "</optgroup>";
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                            </td>
                                            <td>
                                                <select class="form-control" data-field="qty" name="qty[]">
                                                    <option value="">--Select--</option>
                                                </select>
                                            </td>
                                            <td>
                                                <select name="dosage[]" data-field="dosage" id="dosage" class="form-control">
                                                    <option value="">--select--</option>
                                                    <option value="Tablet">Tablet</option>
                                                    <option value="1/4">1/4</option>
                                                    <option value="1/2-Spoon :2.5ml">1/2-Spoon :2.5ml</option>
                                                    <option value="1-Spoon :5ml">1-Spoon :5ml</option>
                                                    <option value="2-Spoon :10ml">2-Spoon :10ml</option>
                                                    <option value="3-Spoon :15ml">3-Spoon :15ml</option>
                                                    <option value="4-Spoon :20ml">4-Spoon :20ml</option>
                                                    <option value="10-Mg">10-Mg</option>
                                                    <option value="20-Mg">20-Mg</option>
                                                    <option value="30-Mg">30-Mg</option>
                                                    <option value="50-Mg">50-Mg</option>
                                                    <option value="100-Mg">100-Mg</option>
                                                    <option value="150-Mg">150-Mg</option>
                                                    <option value="200-Mg">200-Mg</option>
                                                    <option value="250-Mg">250-Mg</option>
                                                    <option value="300-Mg">300-Mg</option>
                                                    <option value="500-Mg">500-Mg</option>
                                                    <option value="5 Drop">5 Drop</option>
                                                    <option value="10 Drop">10 Drop</option>
                                                    <option value="15 Drop">15 Drop</option>
                                                    <option value="20 Drop">20 Drop</option>
                                                    <option value="25 Drop">25 Drop</option>
                                                    <option value="30 Drop">30 Drop</option>
                                                    <option value="35 Drop">35 Drop</option>
                                                    <option value="40 Drop">40 Drop</option>
                                                </select>
                                            </td>
                                            <td>
                                                <select name="frequency[]" data-field="frequency" id="frequency" class="form-control">
                                                    <option value="">--select--</option>
                                                    <option value="1-1-1">1-1-1</option>
                                                    <option value="1-0-1">1-0-1</option>
                                                    <option value="1-1-0">1-1-0</option>
                                                    <option value="0-1-1">0-1-1</option>
                                                    <option value="0-0-1">0-0-1</option>
                                                    <option value="1-0-0">1-0-0</option>
                                                    <option value="2-2-2">2-2-2</option>
                                                    <option value="2-0-2">2-0-2</option>
                                                    <option value="0-0-2">0-0-2</option>
                                                </select>
                                            </td>
                                            <td>
                                                <input class="form-control" data-field="duration" name="duration[]" placeholder="Days" type="text" />
                                            </td>
                                            <td>
                                                <button class="btn btn-sm btn-outline-secondary" type="button">Delete</button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <button class="medicine-table add-row-btn btn btn-sm btn-outline-secondary" type="button">+ Add Row</button>
                        </div>
                        <div class="form-group col-md-12">
                            <label for="dietAdvice">Diet Advice <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="dietAdvice" name="dietAdvice" placeholder="Pathya-Apathya..." required></textarea>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="lifestyleChanges">Lifestyle Changes</label>
                            <textarea class="form-control" id="lifestyleChanges" name="lifestyleChanges" placeholder="Sleep, exercise..." data-progress-ignore></textarea>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="yogaPranayama">Yoga / Pranayama</label>
                            <textarea class="form-control" id="yogaPranayama" name="yogaPranayama" placeholder="Specific asanas..." data-progress-ignore></textarea>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" data-section="panchkarma-therapies" id="section8" role="tabpanel">

                    <div class="card-content row">
                        <div class="form-group col-md-12">
                            <label>Panchkarma Therapies</label>
                            <div class="medicine-table-wrapper table-responsive">
                                <table class="medicine-table table table-bordered table-sm" id="panchkarmaTable">
                                    <thead>
                                        <tr>
                                            <th>Therapy</th>
                                            <th>No of Therapy or Naturopathy</th>
                                            <th>Therapist</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <select class=" selectToolDropdown initSelect2 form-control add-panchkarma-initial" data-field="therapy" name="therapy[]" onchange="checkTherapy(this)">
                                                    <option value="">--Select--</option>
                                                    <?php
                                                    if ($panchKarma) {
                                                        foreach ($panchKarma as $key => $value) {
                                                            echo "<option value='{$value->id}__{$value->name}'>{$value->name}</option>";
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                            </td>
                                            <td>
                                                <select class="form-control" data-field="qty" name="therapy_qty[]">
                                                    <option value="">--Select--</option>
                                                    <?php
                                                    for ($i = 1; $i <= 10; $i++) {
                                                        echo "<option value='{$i}'>{$i}</option>";
                                                    }
                                                    ?>
                                                </select>
                                            </td>
                                            <td>
                                                <select name="therapist[]" data-field="therapist" class="form-control">
                                                    <option value="">--Select--</option>
                                                    <?php
                                                    foreach ($therapists as $value) {
                                                        echo "<option value='{$value->id}__{$value->name}'>{$value->name}</option>";
                                                    }
                                                    ?>
                                                </select>
                                            </td>
                                            <td>
                                                <button class="btn btn-sm btn-outline-secondary" type="button">Delete</button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <button class="medicine-table add-row-btn btn btn-sm btn-outline-secondary" type="button">+ Add Row</button>
                        </div>
                        <div class="form-group col-md-12">
                            <div class="pills-group"><label class="pills-group-label">Patient Referred To <span class="text-danger">*</span></label>
                                <div class="pills-container" data-required="true" data-label="Patient Referred To">
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="referred" data-value="Follow-ups" type="button">Follow Ups</button>
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="referred" data-value="IPD-Admission" type="button">IPD Admission</button>
                                    <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="referred" data-value="Day-Care-Admission" type="button">Day Care Admission</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ========================================== SECTION 9 ===================================== -->
                <?php // include "section9-nav.php" 
                ?>
                <!-- ========================================== SECTION 9 ===================================== -->
                <?php /*
                <div class="tab-pane fade" id="section8" role="tabpanel">
                    <div class="row">
                        <div class="form-group col-md-6"><label>Progress Status</label>
                            <div class="pills-container"><button type="button" class="pill btn btn-sm btn-outline-secondary" data-group="progressStatus" data-value="better" aria-pressed="false">Better</button><button type="button" class="pill btn btn-sm btn-outline-secondary" data-group="progressStatus" data-value="same" aria-pressed="false">Same</button><button type="button" class="pill btn btn-sm btn-outline-secondary" data-group="progressStatus" data-value="worse" aria-pressed="false">Worse</button><button type="button" class="pill btn btn-sm btn-outline-secondary" data-group="progressStatus" data-value="new symptoms" aria-pressed="false">New Symptoms</button></div>
                        </div>
                        <div class="form-group col-md-6"><label>Medicine Adherence</label>
                            <div class="pills-container"><button type="button" class="pill btn btn-sm btn-outline-secondary" data-group="medicineAdherence" data-value="regular" aria-pressed="false">Regular</button><button type="button" class="pill btn btn-sm btn-outline-secondary" data-group="medicineAdherence" data-value="irregular" aria-pressed="false">Irregular</button><button type="button" class="pill btn btn-sm btn-outline-secondary" data-group="medicineAdherence" data-value="side effects" aria-pressed="false">Side Effects</button></div>
                        </div>
                        <div class="form-group col-md-6"><label for="painRecovery">Pain recovery (%)</label><input type="number" min="0" max="100" class="form-control" id="painRecovery" name="painRecovery"></div>
                        <div class="form-group col-md-6"><label for="digestionRecovery">Digestion recovery (%)</label><input type="number" min="0" max="100" class="form-control" id="digestionRecovery" name="digestionRecovery"></div>
                        <div class="form-group col-md-6"><label for="energyRecovery">Energy recovery (%)</label><input type="number" min="0" max="100" class="form-control" id="energyRecovery" name="energyRecovery"></div>
                        <div class="form-group col-md-6"><label for="sleepRecovery">Sleep recovery (%)</label><input type="number" min="0" max="100" class="form-control" id="sleepRecovery" name="sleepRecovery"></div>
                        <div class="form-group col-12"><label for="clinicalRemarks">Clinical Remarks *</label><textarea class="form-control" id="clinicalRemarks" name="clinicalRemarks"></textarea></div>
                    </div>
                </div> */ ?>
            </div>
            <div class="form-footer d-flex flex-wrap justify-content-between">
                <div><button type="button" id="prev" class="btn btn-outline-secondary">Previous</button> <button type="button" id="next" class="btn btn-outline-success">Next</button></div>
                <div><button type="button" id="btnSaveDraft" class="btn btn-outline-secondary">Save Draft</button> <button type="button" id="btnSaveContinueClinical" class="btn btn-success">Save &amp; Continue</button></div>
            </div>
        </div>
    </form>
</main>
<script>
    (function($) {
        const form = $('#clinicalForm');

        const multi = new Set([
            'allergy',
            'mentalHealth',
            'gastro',
            'respiratory',
            'cardiac',
            'nervous',
            'urinary',
            'painCharacteristics',
            'radiology',
            'laboratory'
        ]);

        function group(k) {
            return form.find('.pill').filter(function() {
                return this.dataset.group === k;
            });
        }

        function choose(k, values) {
            group(k).each(function() {
                let on = values.includes(this.dataset.value);
                $(this).toggleClass('selected', on).attr('aria-pressed', String(on));
            });
        }

        function selected(k) {
            return group(k).filter('.selected').map(function() {
                return this.dataset.value;
            }).get();
        }
        form.on('click', '.pill', function() {
            let k = this.dataset.group,
                v = this.dataset.value,
                a = selected(k);
            if (!multi.has(k)) a = a.includes(v) ? [] : [v];
            else if (a.includes(v)) a = a.filter(x => x !== v);
            else {
                if (/^(nil|none)$/i.test(v)) a = [];
                else a = a.filter(x => !/^(nil|none)$/i.test(x));
                if (k === 'gastro' && v === 'Constipation') a = a.filter(x => x !== 'Loose Stool');
                if (k === 'gastro' && v === 'Loose Stool') a = a.filter(x => x !== 'Constipation');
                a.push(v);
            }
            choose(k, a);
            group(k).removeClass('ai-filled');
            update();
        });

        function applicable(el) {
            return !el.closest('#gynaecFields') || $('#gender').val() === 'Female';
        }

        function update() {

            let sum = 0;
            let complete = 0;

            const tabs = form.find('.nav-tabs .nav-link');
            const totalSections = tabs.length;

            const isFemale = $('#gender').val() === 'Female';

            $('#gynaecFields').toggle(isFemale);

            $('#gynaecNA')
                .toggleClass('hidden', isFemale)
                .text('Not applicable / gender not selected');

            function isFilled(el) {

                if (el.disabled) return false;

                if (el.type === 'checkbox' || el.type === 'radio') {
                    return el.checked;
                }

                const value = $(el).val();

                if (Array.isArray(value)) {
                    return value.length > 0 && el.checkValidity();
                }

                return value != null &&
                    String(value).trim() !== '' &&
                    el.checkValidity();
            }

            tabs.each(function() {

                const tab = $(this);
                const section = form.find(tab.attr('href'));

                let total = 0;
                let filled = 0;

                const seen = new Set();

                // Normal fields and pill groups
                section.find(
                    'input:not([type="hidden"]), textarea, select, .pill'
                ).each(function() {

                    // Exclude non-applicable fields
                    if (!applicable(this)) return;

                    // Tables are calculated separately
                    if (this.closest('table')) return;

                    // Exclude patient identity and system fields
                    if (this.id === 'gender') return;

                    if (this.disabled) return;

                    if (this.closest('[data-progress-ignore]')) return;

                    // Count each pill group only once
                    if (this.matches('.pill')) {

                        const key = this.dataset.group;

                        if (!key || seen.has(key)) return;

                        seen.add(key);

                        total++;

                        if (selected(key).length > 0) {
                            filled++;
                        }

                    } else {

                        total++;

                        if (isFilled(this)) {
                            filled++;
                        }
                    }
                });

                // Medicine and Panchkarma tables
                section.find('table.medicine-table').each(function() {

                    total++;

                    const rows = $(this).find('tbody tr').toArray();

                    let startedRows = 0;
                    let completedRows = 0;

                    rows.forEach(function(row) {

                        const fields = $(row)
                            .find('input[data-field], select[data-field], textarea[data-field]')
                            .toArray()
                            .filter(el => !el.disabled);

                        if (!fields.length) return;

                        // Ignore completely empty rows
                        if (!fields.some(isFilled)) return;

                        startedRows++;

                        // All fields in the row must be filled
                        if (fields.every(isFilled)) {
                            completedRows++;
                        }
                    });

                    // Table contributes a maximum of one progress unit
                    if (startedRows > 0) {
                        filled += completedRows / startedRows;
                    }
                });

                // Pain mapping
                const painField = section.find('#painMarks');

                if (painField.length) {

                    total++;

                    try {

                        const painMarks = JSON.parse(
                            painField.val() || '[]'
                        );

                        if (Array.isArray(painMarks) && painMarks.length > 0) {
                            filled++;
                        }

                    } catch (error) {
                        console.warn('Invalid pain mapping JSON');
                    }
                }

                // Individual section progress
                const isComplete = total > 0 && filled === total;

                const pct = total ?
                    Math.min(
                        isComplete ? 100 : 99,
                        Math.round(filled * 100 / total)
                    ) :
                    0;

                sum += pct;

                if (isComplete) {
                    complete++;
                }

                tab.toggleClass('done', isComplete);

                tab.find('.progress-bar')
                    .css('width', pct + '%')
                    .attr('aria-valuenow', pct);

                tab.find('.pct').text(pct + '%');

            });

            // Overall progress
            const overall = totalSections ?
                Math.min(
                    complete === totalSections ? 100 : 99,
                    Math.round(sum / totalSections)
                ) :
                0;

            $('#overall').text(overall + '%');

            $('#overallBar')
                .css('width', overall + '%')
                .attr('aria-valuenow', overall);

            $('#sectionsCompleteCount').text(
                complete + ' of ' + totalSections + ' sections complete'
            );
        }
        form.on('input change', 'input,textarea,select', function() {
            $(this).removeClass('ai-filled');
            update();
        });
        form.on('click', '.add-row-btn', function() {

            let table = $(this).closest('.form-group').find('table');

            if (['treatmentMedicineTable', 'panchkarmaTable'].includes(table.attr('id'))) {

                let tr = table.find('tbody tr:first').clone(false, false);

                // Remove cloned Select2 elements
                tr.find('.select2-container').remove();

                // Reset Select2 attributes
                tr.find('select').each(function() {
                    $(this)
                        .removeClass('select2-hidden-accessible')
                        .removeAttr('data-select2-id tabindex aria-hidden id')
                        .removeData('select2')
                        .val('');

                    $(this).find('option, optgroup')
                        .removeAttr('data-select2-id');
                });

                // Reset quantity dropdown
                if (table.attr('id') === 'treatmentMedicineTable') {

                    tr.find('[data-field="qty"]').html(
                        '<option value="">--Select--</option>'
                    );
                }

                // Reset inputs
                tr.find('input').val('');

                // Remove AI-filled highlighting
                tr.find('.ai-filled').removeClass('ai-filled');

                // Append new row
                table.find('tbody').append(tr);

                // Initialize Select2 for new medicine dropdown
                tr.find('.initSelect2').select2({
                    width: '100%'
                });

            } else {

                // Existing functionality for other medicine tables
                let tr = $('<tr>');

                ['name', 'dosage', 'frequency', 'timing', 'duration']
                .forEach(k => {
                    tr.append($('<td>').append($('<input>', {
                        class: 'form-control',
                        type: 'text',
                        'data-field': k,
                        placeholder: k
                    })));
                });

                tr.append(
                    '<td><button type="button" class="btn btn-sm btn-outline-danger">Delete</button></td>'
                );

                table.find('tbody').append(tr);
            }

            update();
        });
        form.on('click', 'table tbody button', function() {
            $(this).closest('tr').remove();
            update();
        });

        function showSection(index) {

            const links = form.find('.nav-tabs .nav-link');

            if (index < 0 || index >= links.length) return;

            const link = links.eq(index);
            const target = link.attr('href');

            // Reset navigation
            links.removeClass('active')
                .attr('aria-selected', 'false');

            // Hide all sections
            form.find('.tab-pane').removeClass('show active');

            // Activate selected section
            link.addClass('active')
                .attr('aria-selected', 'true');

            form.find(target).addClass('show active');

            // Update navigation buttons
            $('#prev').prop('disabled', index === 0);
            $('#next').prop('disabled', index === links.length - 1);

            // Initialize Select2 in active section
            form.find(target).find('.initSelect2').each(function() {

                if (!$(this).hasClass('select2-hidden-accessible')) {
                    $(this).select2({
                        width: '100%'
                    });
                }
            });

            update();
        }

        function move(n) {

            const links = form.find('.nav-tabs .nav-link');

            const index = links.index(links.filter('.active'));

            showSection(index + n);
        }

        $('#prev').on('click', function() {
            move(-1);
        });

        $('#next').on('click', function() {
            move(1);
        });

        // Direct tab click
        form.on('click', '.nav-tabs .nav-link', function(e) {

            e.preventDefault();
            e.stopPropagation();

            const links = form.find('.nav-tabs .nav-link');

            showSection(links.index(this));
        });

        showSection(0);

        let marks = [];
        let markType = 'pain';

        const painColors = {
            pain: '#ef4444',
            swelling: '#f59e0b',
            numbness: '#3b82f6'
        };

        function generateMarkId() {
            return Date.now().toString(36) +
                Math.random().toString(36).substring(2, 10);
        }

        // Select marker type
        $('.pain-mark-type').on('click', function() {

            const type = Object.keys(painColors).find(
                key => this.classList.contains(key)
            );

            if (!type) return;

            markType = type;

            $('.pain-mark-type').removeClass('active');
            $(this).addClass('active');
        });

        // Sync hidden field
        function syncMarks() {

            $('#painMarks')
                .val(JSON.stringify(marks))
                .trigger('change');

            $('.pain-count').text(
                marks.length + ' marks placed'
            );
        }

        // Render all markers
        function renderPainMarks() {

            $('.pain-overlay .mark').remove();

            marks.forEach(function(mark) {

                const overlay = document.querySelector(
                    '.pain-image-container[data-view="' +
                    mark.view +
                    '"] .pain-overlay'
                );

                if (!overlay) return;

                const marker = document.createElement('span');

                marker.className = mark.source === 'ai' ?
                    'mark ai-mark' :
                    'mark';

                marker.dataset.id = mark.id;

                marker.style.left = mark.xPercent + '%';
                marker.style.top = mark.yPercent + '%';

                marker.style.backgroundColor =
                    painColors[mark.markerType];

                const painLabels = {
                    pain: 'Pain / Tenderness',
                    swelling: 'Swelling',
                    numbness: 'Numbness'
                };

                marker.title =
                    painLabels[mark.markerType] +
                    (mark.notes ? ' - ' + mark.notes : '') +
                    (mark.source === 'ai' ? ' (AI suggested)' : '');

                overlay.appendChild(marker);

            });

            syncMarks();
        }

        // Common function for manual and AI marking
        function addPainMark(data, source = 'manual') {

            if (!data || typeof data !== 'object') {
                return false;
            }

            const view = String(data.view || '').toLowerCase();

            let type = String(
                data.markerType || data.type || ''
            ).trim().toLowerCase();

            // Combine pain and tenderness into one marker type
            if (['tenderness', 'pain/tenderness', 'pain / tenderness'].includes(type)) {
                type = 'pain';
            }

            const rawX = data.xPercent ?? data.xPct ?? data.x;
            const rawY = data.yPercent ?? data.yPct ?? data.y;

            if (
                rawX == null || rawX === '' ||
                rawY == null || rawY === '' ||
                !['string', 'number'].includes(typeof rawX) ||
                !['string', 'number'].includes(typeof rawY)
            ) {
                return false;
            }

            const x = Number(rawX);
            const y = Number(rawY);

            if (
                !['front', 'back'].includes(view) ||
                !Object.prototype.hasOwnProperty.call(painColors, type) ||
                !Number.isFinite(x) ||
                !Number.isFinite(y) ||
                x < 0 || x > 100 ||
                y < 0 || y > 100
            ) {
                return false;
            }

            // Prevent duplicate AI markers
            const exists = marks.some(function(mark) {

                return mark.view === view &&
                    mark.markerType === type &&
                    Math.abs(mark.xPercent - x) < 1 &&
                    Math.abs(mark.yPercent - y) < 1;

            });

            if (exists) return false;

            marks.push({
                id: generateMarkId(),
                view: view,
                markerType: type,
                xPercent: Number(x.toFixed(2)),
                yPercent: Number(y.toFixed(2)),
                bodyZone: data.bodyZone || '',
                bodyHalf: data.bodyHalf || '',
                bodyVertical: data.bodyVertical || '',
                bilateralSymmetry: data.bilateralSymmetry === true,
                notes: typeof data.notes === 'string' ? data.notes : '',
                source: source,
                bodyCode: data.bodyCode ?? null,
                bodyRegion: data.bodyRegion || '',
            });

            return true;
        }

        // Manual click marking
        $('.pain-overlay').on('click', function(e) {

            const existingMarker = e.target.closest('.mark');

            // Remove existing marker
            if (existingMarker) {

                const id = existingMarker.dataset.id;

                marks = marks.filter(mark => mark.id !== id);

                renderPainMarks();

                return;
            }

            const rect = this.getBoundingClientRect();

            if (!rect.width || !rect.height) return;

            const xPercent =
                ((e.clientX - rect.left) / rect.width) * 100;

            const yPercent =
                ((e.clientY - rect.top) / rect.height) * 100;

            const view = $(this)
                .closest('.pain-image-container')
                .data('view');

            addPainMark({
                view: view,
                markerType: markType,
                xPercent: xPercent,
                yPercent: yPercent
            });

            renderPainMarks();

        });

        // Clear all markers
        $('.pain-clear-all').on('click', function() {

            marks = [];

            renderPainMarks();

        });

        // Public function for Jatayu AI
        window.applyJatayuPainMapping = function(painMapping) {

            if (!Array.isArray(painMapping)) return 0;

            let added = 0;

            painMapping.forEach(function(mark) {

                if (addPainMark(mark, 'ai')) {
                    added++;
                }

            });

            renderPainMarks();

            return added;
        };

        // Restore previously saved markers
        try {

            const savedMarks = JSON.parse(
                $('#painMarks').val() || '[]'
            );

            if (Array.isArray(savedMarks)) {

                savedMarks.forEach(function(mark) {

                    addPainMark(
                        mark,
                        mark.source === 'ai' ? 'ai' : 'manual'
                    );

                });

            }

        } catch (error) {
            console.error('Invalid saved pain mapping');
        }

        renderPainMarks();

        $('.pain-svg-wrapper svg').click(function(e) {
            if (e.target.classList.contains('mark')) {
                marks = marks.filter(m => m.id !== e.target.dataset.id);
                e.target.remove();
                syncMarks();
                return;
            }
            let pt = this.createSVGPoint();
            pt.x = e.clientX;
            pt.y = e.clientY;
            pt = pt.matrixTransform(this.getScreenCTM().inverse());
            let id = String(Date.now()) + Math.random();
            let c = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
            for (let [k, v] of Object.entries({
                    cx: pt.x,
                    cy: pt.y,
                    r: 5,
                    fill: {
                        pain: '#dc3545',
                        swelling: '#ffc107',
                        numbness: '#007bff'
                    } [markType],
                    class: 'mark',
                    'data-id': id
                })) c.setAttribute(k, v);
            this.appendChild(c);
            marks.push({
                id,
                view: this.id === 'painMappingFront' ? 'front' : 'back',
                x: pt.x / 2,
                y: pt.y / 3,
                type: markType
            });
            syncMarks();
        });
        $('.pain-clear-all').click(() => {
            marks = [];
            $('.mark').remove();
            syncMarks();
        });
        window.applyJatayuData = function(data) {
            let applied = 0;
            Object.entries(data || {}).forEach(([k, v]) => {
                if (v == null || v === '') return;
                let g = group(k);
                if (g.length) {
                    if (!applicable(g[0])) return;
                    if (selected(k).length) return;
                    let values = Array.isArray(v) ? v : [v];
                    let valid = g.map(function() {
                        return this.dataset.value;
                    }).get();
                    let matches = values.map(x => valid.find(y => y.toLowerCase() === String(x).toLowerCase())).filter(x => x !== undefined);
                    if (matches.length !== values.length || (!multi.has(k) && matches.length !== 1) || (matches.length > 1 && matches.some(x => /^(nil|none)$/i.test(x))) || (k === 'gastro' && matches.includes('Constipation') && matches.includes('Loose Stool'))) return;
                    choose(k, matches);
                    g.filter('.selected').addClass('ai-filled');
                    applied++;
                    return;
                }
                let el = document.getElementById(k);
                if (!el || !form[0].contains(el) || !el.matches('input:not([type=hidden]),textarea,select') || !applicable(el) || el.value.trim() || typeof v === 'object') return;
                el.value = String(v);
                if (!el.value || !el.checkValidity()) {
                    el.value = '';
                    return;
                }
                $(el).addClass('ai-filled');
                applied++;
            });
            update();
            $('#aiStatus').text(applied + ' fields suggested by AI. Review highlighted values.');
        };
        window.getJatayuData = function() {
            let out = {};
            form.find('input[id],textarea[id],select[id]').not('#jatayu_payload').each(function() {
                if (applicable(this) && !this.closest('table')) out[this.id] = this.value;
            });
            form.find('.pill').each(function() {
                if (applicable(this)) out[this.dataset.group] = multi.has(this.dataset.group) ? selected(this.dataset.group) : (selected(this.dataset.group)[0] || '');
            });
            form.find('table.medicine-table').each(function() {
                out[this.id] = $(this).find('tbody tr').map(function() {
                    let r = {};
                    $(this).find('input[data-field], select[data-field], textarea[data-field]').each(function() {
                        r[this.dataset.field] = this.value;
                    });
                    return r;
                }).get().filter(r => Object.values(r).some(Boolean));
            });
            return out;
        };

        $('#btnSaveContinueClinical').on('click', function() {

            const errors = validateClinicalForm();

            if (errors.length > 0) {

                const firstError = errors[0];

                // Navigate to first invalid section
                showSection(firstError.sectionIndex);

                // Prepare validation messages
                const wrapper = $('<div>', {
                    class: 'text-left'
                });

                let previousSection = '';

                errors.forEach(function(error) {

                    if (previousSection !== error.sectionName) {

                        $('<div>', {
                                class: 'font-weight-bold text-danger mt-2'
                            })
                            .text(error.sectionName)
                            .appendTo(wrapper);

                        previousSection = error.sectionName;
                    }

                    $('<div>', {
                            class: 'small mb-1'
                        })
                        .text('• ' + error.message)
                        .appendTo(wrapper);
                });

                Swal.fire({
                    icon: 'warning',
                    title: 'Incomplete Assessment',
                    html: wrapper.html(),
                    confirmButtonText: 'Complete Required Fields',
                    width: 650
                }).then(function() {

                    const element = $(firstError.element);

                    if (element.length) {

                        element[0].scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        });

                        if (element.hasClass('pills-container')) {

                            element.find('.pill').first().trigger('focus');

                        } else if (
                            element.hasClass('select2-hidden-accessible')
                        ) {

                            element.next('.select2-container')
                                .find('.select2-selection')
                                .trigger('focus');

                        } else {

                            element.trigger('focus');
                        }
                    }
                });

                return;
            }

            // // All sections successfully validated
            // const data = window.getJatayuData();

            // // Trigger backend save integration
            // // form.trigger('jatayu:save', [data, false]);

            // console.log('Clinical Assessment Form Data:', data);

            // console.log('JSON Payload:', JSON.stringify(data, null, 2));

            try {

                const payload = window.getClinicalPayload();

                $('#jatayu_payload').val(
                    JSON.stringify(payload)
                );

                // // Prevent duplicate submission
                // $('#btnSaveContinueClinical')
                //     .prop('disabled', true)
                //     .text('Saving...');

                // // Submit form using POST
                // form[0].submit();

                console.log('Clinical Payload:', payload);

                console.log('JSON Payload:', JSON.stringify(payload, null, 2));

            } catch (error) {

                // $('#btnSaveContinueClinical')
                //     .prop('disabled', false)
                //     .text('Save & Continue');

                Swal.fire({
                    icon: 'error',
                    title: 'Unable to prepare assessment',
                    text: error.message
                });

            }

        });

        $('#btnSaveDraft').on('click', function() {

            const data = window.getJatayuData();

            console.log('Draft data:', data);

            Swal.fire({
                icon: 'info',
                title: 'Save Draft',
                text: 'Backend save integration is pending.'
            });
        });

        function validateClinicalForm() {

            const errors = [];

            const links = form.find('.nav-tabs .nav-link');

            // Reset previous validation
            form.find('.is-invalid').removeClass('is-invalid');
            links.removeClass('section-invalid');

            function addError(section, element, message) {

                $(element).addClass('is-invalid');

                const sectionId = '#' + section.attr('id');

                const tab = links.filter(function() {
                    return $(this).attr('href') === sectionId;
                });

                tab.addClass('section-invalid');

                errors.push({
                    sectionIndex: links.index(tab),
                    sectionName: tab.find('.step-label').text().trim(),
                    element: element,
                    message: message
                });
            }

            function getFieldLabel(el) {

                const label = form.find('label').filter(function() {
                    return el.id && this.htmlFor === el.id;
                }).first();

                return label.text().replace(/\*/g, '').trim() ||
                    el.getAttribute('data-label') ||
                    el.getAttribute('placeholder') ||
                    el.name ||
                    'Required field';
            }

            function hasValue(el) {

                const value = $(el).val();

                if (Array.isArray(value)) {
                    return value.length > 0;
                }

                return value != null && String(value).trim() !== '';
            }

            links.each(function() {

                const section = form.find($(this).attr('href'));

                // 1. Validate standard required fields
                section.find('input, textarea, select').each(function() {

                    if (this.disabled) return;

                    if (!applicable(this)) return;

                    if (this.type === 'hidden') return;

                    // Table validation handled separately
                    if (this.closest('table')) return;

                    const label = getFieldLabel(this);

                    if (this.required && !hasValue(this)) {

                        addError(
                            section,
                            this,
                            label + ' is required.'
                        );

                        return;
                    }

                    // Validate minlength, maxlength, pattern, min, max etc.
                    if (hasValue(this) && !this.checkValidity()) {

                        addError(
                            section,
                            this,
                            label + ': ' + this.validationMessage
                        );

                        return;
                    }

                    // Explicit minlength validation for AI-filled values
                    if (
                        hasValue(this) &&
                        this.minLength > 0 &&
                        String(this.value).trim().length < this.minLength
                    ) {

                        addError(
                            section,
                            this,
                            label + ' must contain at least ' +
                            this.minLength + ' characters.'
                        );
                    }
                });

                // 2. Validate required pill groups
                section.find(
                    '.pills-container[data-required="true"]'
                ).each(function() {

                    if (!applicable(this)) return;

                    const container = $(this);

                    const label = container.attr('data-label') ||
                        'Please select an option';

                    if (!container.find('.pill.selected').length) {

                        addError(
                            section,
                            this,
                            label + ' is required.'
                        );
                    }
                });

                // 3. Validate Medicine and Panchkarma rows
                section.find('table.medicine-table').each(function() {

                    const table = $(this);

                    const tableName = table.attr('id') === 'panchkarmaTable' ?
                        'Panchkarma Therapies' :
                        'Prescribed Medicines';

                    table.find('tbody tr').each(function(rowIndex) {

                        const fields = $(this).find(
                            'input[data-field], select[data-field], textarea[data-field]'
                        ).toArray().filter(el => !el.disabled);

                        // Ignore completely empty rows
                        if (!fields.some(hasValue)) return;

                        // Validate all fields in a started row
                        fields.forEach(function(el) {

                            const fieldName = $(el)
                                .closest('table')
                                .find('thead th')
                                .eq($(el).closest('td').index())
                                .text()
                                .trim();

                            if (!hasValue(el) || !el.checkValidity()) {

                                addError(
                                    section,
                                    el,
                                    tableName +
                                    ' - Row ' + (rowIndex + 1) +
                                    ': ' + fieldName +
                                    ' is required or invalid.'
                                );
                            }
                        });
                    });
                });
            });

            return errors;
        }

        form.on('input change', 'input, textarea, select', function() {

            const value = $(this).val();

            if (
                value != null &&
                String(value).trim() !== '' &&
                this.checkValidity()
            ) {
                $(this).removeClass('is-invalid');
            }
        });

        form.on('click', '.pill', function() {

            const container = $(this).closest('.pills-container');

            if (container.find('.pill.selected').length) {
                container.removeClass('is-invalid');
            }
        });
        update();
    })(jQuery);

    const addQtyByProduct = (event) => {
        let currentId = event.id;
        let selected = event.options.selectedIndex;
        let selectMedicine = event.options[selected].value;
        if (selected > 0) {

            let initSelect2 = document.querySelectorAll('.initSelect2');

            for (let i = 0; i < (initSelect2.length); i++) {
                if (currentId !== initSelect2[i].id && initSelect2[i].value == selectMedicine) {
                    $(event).val(null);
                    Swal.fire({
                        icon: "error",
                        title: "Oops...",
                        text: "Therapy already exist."
                    });
                    $(event).val(null).trigger('change');
                    return false;
                }
            }

            if (typeof event.options[selected] !== 'undefined') {
                let qty = event.options[selected].getAttribute('qty');
                let select = event.parentElement.nextElementSibling.querySelector('select');
                select.innerHTML = '';
                if (qty > 15) {
                    qty = 15
                }
                var optSelect = document.createElement('option');
                optSelect.value = '';
                optSelect.innerHTML = '--Select--';
                select.appendChild(optSelect);

                for (let i = 1; i <= qty; i++) {
                    var opt = document.createElement('option');
                    opt.value = i;
                    opt.innerHTML = i;
                    select.appendChild(opt);
                }
            }
        }
    }

    $('#treatmentMedicineTable .initSelect2').each(function() {
        if (!$(this).hasClass('select2-hidden-accessible')) {
            $(this).select2({
                width: '100%'
            });
        }
    });
</script>