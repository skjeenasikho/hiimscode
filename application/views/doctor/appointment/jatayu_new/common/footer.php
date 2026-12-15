            <div class="form-footer d-flex flex-wrap justify-content-between">
                <div><button type="button" id="prev" class="btn btn-outline-secondary">Previous</button> <button type="button" id="next" class="btn btn-outline-success">Next</button></div>
                <div><button type="button" id="btnSaveDraft" class="btn btn-outline-secondary">Save Draft</button> <button type="button" id="btnSaveContinueClinical" class="btn btn-success">Save &amp; Continue</button></div>
            </div>
        </div>
    </form>
</main>
<?php include __DIR__ . "/doctor_notes.php"; ?>
<script src="<?= base_url('public/jatayu_new/doctor-notes.js') ?>"></script>
<script>
window.HIIMS_SAVED_ASSESSMENT = <?= json_encode([

    'exists' => !empty($draftAssessment),

    'assessmentId' => (int) ($assessment_id ?? 0),

    'revision' => (int) ($revision ?? 0),

    'formType' => $iafForm,

    'status' => $assessmentStatus ?? ($draftAssessment['status'] ?? null),

    'data' => $draftData['assessment'] ?? null,

    'recommendedCareType' =>
        $draftAssessment['recommended_care_type'] ?? null,

    'followUpDate' =>
        $draftAssessment['follow_up_date'] ?? null,

    'medicines' => $draftMedicines ?? [],

    'therapies' => $draftTherapies ?? []

], JSON_HEX_TAG |
   JSON_HEX_AMP |
   JSON_HEX_APOS |
   JSON_HEX_QUOT |
   JSON_THROW_ON_ERROR) ?>;

   window.HIIMS_RESTORING = !!window.HIIMS_SAVED_ASSESSMENT?.exists;
</script>
<script src="<?= base_url('public/jatayu_new/disease-ui.js') ?>"></script>
<script src="<?= base_url('public/jatayu_new/clinical-ui.js') ?>"></script>
<script src="<?= base_url('public/jatayu_new/body-mapping.js') ?>"></script>
<script src="<?= base_url('public/jatayu_new/hiims-integration.js') ?>"></script>
<script src="<?= base_url('public/jatayu_new/clinical-payload.js') ?>"></script>
<script src="<?= base_url('public/jatayu_new/jatayu-recovery.js') ?>"></script>
<script src="<?= base_url('public/jatayu_new/clinical-restore.js') ?>"></script>