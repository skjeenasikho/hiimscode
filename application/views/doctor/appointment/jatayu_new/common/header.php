<link rel="stylesheet" href="<?= base_url('public/jatayu_new/clinical.css') ?>">

<?php if ($jatayuEnabled):
    $this->load->view('doctor/appointment/jatayu/voice_widget'); ?>

    <script>
        
    var iafForm = <?= json_encode($iafForm) ?>;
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

    <?php /* <script src="<?= base_url('public/jatayu_new/clinical-ui.js') ?>"></script> */ ?>

    <script src="<?= base_url('public/jatayu_new/voice-widget.js') ?>"></script>

    <script type="module" src="<?= base_url('public/jatayu_new/jatayu-voice-ai.js') ?>"></script>

<?php else: ?>

    <script>
        window.HIIMS_JATAYU = {
            enabled: false
        };
    </script>

<?php endif; ?>

<script>
    window.HIIMS_CLINICAL = <?= json_encode(
        $clinicalContext,
        JSON_HEX_TAG |
        JSON_HEX_AMP |
        JSON_HEX_APOS |
        JSON_HEX_QUOT
    ) ?>;
</script>

<script>
window.HIIMS_AI_RECOVERY = <?= json_encode([
    'saveUrl' => base_url(
        'doctor/appointment/saveJatayuResponse/' .
        $jatayuContext['visit_id'] . '/' .
        $jatayuContext['patient_type']
    ),

    'csrf' => $clinicalCsrf,

    'formType' => $iafForm ?? $assessmentType ?? 'general',

    'pendingResponseId' => !empty($pendingAiResponse)
        ? (int) $pendingAiResponse['id']
        : null,

    'pendingResponse' => !empty($pendingAiResponse)
        ? json_decode($pendingAiResponse['response_json'], TRUE)
        : null

], JSON_HEX_TAG |
   JSON_HEX_AMP |
   JSON_HEX_APOS |
   JSON_HEX_QUOT |
   JSON_THROW_ON_ERROR) ?>;
</script>
<?php if (!empty($pendingAiResponse)): ?>

    <div class="alert alert-warning"
         id="jatayuRecoveryAlert">

        <div class="d-flex justify-content-between
                    align-items-center flex-wrap">

            <div>

                <strong>
                    <i class="fa fa-history mr-1"></i>
                    Previous AI assessment found
                </strong>

                <div class="small mt-1">

                    Recorded on:
                    <?= html_escape(
                        $pendingAiResponse['created_at']
                    ) ?>

                    <br>

                    Restore previously generated clinical data
                    without recording again.

                </div>

            </div>

            <div class="mt-2">

                <button type="button"
                        id="btnIgnoreAiResponse"
                        class="btn btn-outline-secondary btn-sm">

                    Start Fresh

                </button>

                <button type="button"
                        id="btnRestoreAiResponse"
                        class="btn btn-success btn-sm">

                    Restore AI Data

                </button>

            </div>

        </div>

    </div>

<?php endif; ?>

<main class="shell p-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div><small class="text-muted">JATAYU / CLINICAL WORKSPACE</small>
            <h4><?= html_escape($assessmentTitle) ?></h4>
        </div><button type="button" class="btn btn-outline-success btn-sm" data-doctor-notes-open><i class="fa fa-file-text-o mr-1"></i> Doctor Notes</button>
    </div>
    <div class="card mb-3">
        <div class="card-body py-3">

            <h6 class="font-weight-bold mb-3">
                <i class="fa fa-user-circle text-success mr-1"></i>
                Patient Details
            </h6>

            <div class="row">

                <div class="col-md-4 col-6 mb-2">
                    <small class="text-muted d-block">Patient Name</small>
                    <strong>
                        <?= html_escape($patient['patient_name'] ?? '-') ?>
                    </strong>
                </div>

                <div class="col-md-4 col-6 mb-2">
                    <small class="text-muted d-block">UHID</small>
                    <strong class="text-success">
                        <?= html_escape($patient['uhid'] ?? '-') ?>
                    </strong>
                </div>

                <div class="col-md-2 col-6 mb-2">
                    <small class="text-muted d-block">Age</small>
                    <strong>
                        <?= html_escape($patient['age'] ?? '-') ?>
                    </strong>
                </div>

                <div class="col-md-2 col-6 mb-2">
                    <small class="text-muted d-block">Gender</small>
                    <strong>
                        <?= html_escape(ucfirst($patient['gender'] ?? '-')) ?>
                    </strong>
                </div>

                <div class="col-md-4 col-6 mb-2">
                    <small class="text-muted d-block">
                        Blood Pressure (mmHg)
                    </small>
                    <strong>
                        <?= html_escape($patient['blood_pressure'] ?? '-') ?>
                    </strong>
                </div>

                <div class="col-md-4 col-6 mb-2">
                    <small class="text-muted d-block">
                        Sugar Level (mg/dL)
                    </small>
                    <strong>
                        <?= html_escape($patient['sugar_level'] ?? '-') ?>
                    </strong>
                </div>

                <div class="col-md-4 col-6 mb-2">
                    <small class="text-muted d-block">
                        Temperature (°F)
                    </small>
                    <strong>
                        <?= html_escape($patient['temperature'] ?? '-') ?>
                    </strong>
                </div>

            </div>

        </div>
    </div>
    <div class="card mb-3">
        <div class="card-body">
            <div class="d-flex justify-content-between"><strong>Form completion</strong><span id="sectionsCompleteCount">0 sections complete</span><strong id="overall">0%</strong></div>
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
    <!-- <form id="clinicalForm" method="post" action="<?= html_escape(current_url()) ?>"> -->
    <form id="clinicalForm" method="POST" action="<?= base_url('doctor/appointment/saveClinicalAssessment/' . $jatayuContext['visit_id'] . '/' . $jatayuContext['patient_type']) ?>">
        <div class="card">
            <input type="hidden" id="doctorNotesTranscript" data-progress-ignore value="<?= html_escape((string) ($draftData['doctorNotesTranscript'] ?? '')) ?>">
            <input type="hidden" name="iaf_form" value="<?= html_escape($assessmentType) ?>">
            <input type="hidden" name="jatayu_payload" id="jatayu_payload" value="" data-progress-ignore>
            <input type="hidden" name="assessment_id" value="<?= (int) ($assessment_id ?? 0) ?>">
            <input type="hidden" name="revision" value="<?= (int) ($revision ?? 0) ?>">
            <input type="hidden" name="save_type" id="save_type" value="completed">
            <input type="hidden" name="clinical_csrf" value="<?= html_escape($clinicalCsrf) ?>">
            <input type="hidden" name="jatayu_response_id" id="jatayu_response_id" value="">


