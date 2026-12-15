<?php defined('BASEPATH') or exit('No direct script access allowed');
$e = static function ($v) {
    return html_escape((string)($v ?? ''));
};
$path = 'doctor/appointment/jatayu_new/preview/';
?>
<link rel="stylesheet" href="<?= base_url('public/jatayu_new/clinical-preview.css') ?>">
<div class="clinical-preview">
    <header class="preview-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <div><small class="text-success">HIIMS / Clinical Assessment</small>
                <h3><?= $e(ucwords(str_replace('_', ' ', $assessment['form_type']))) ?> Assessment</h3><small>Assessment #<?= (int)$assessment['id'] ?> | Revision <?= (int)$assessment['revision'] ?></small>
            </div><span class="badge badge-<?= $assessment['status'] === 'completed' ? 'success' : 'warning' ?>"><?= $e(ucfirst($assessment['status'])) ?></span>
        </div>
        <hr>
        <div class="row">
            <?php foreach (['Patient Name' => $patient['patientName'] ?? '', 'UHID' => $assessment['uhid'], 'Age' => $patient['age'] ?? '', 'Gender' => $patient['gender'] ?? '', 'Patient Type' => strtoupper($assessment['patient_type']), 'Visit ID' => $assessment['visit_id'], 'Doctor' => $doctor['doctorName'] ?? '', 'Assessment Date' => $assessment['created_at'], 'Recommended Care' => $assessment['recommended_care_type'] ?? '', 'Follow-up Date' => $assessment['follow_up_date'] ?? ''] as $label => $value): ?>
                <div class="col-lg-3 col-md-4 col-6 mb-3">
                    <div class="preview-label"><?= $e($label) ?></div>
                    <div><?= $e($value === '' ? '-' : $value) ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    </header>
    <div class="preview-actions no-print"><button type="button" class="btn btn-outline-secondary btn-sm" onclick="history.back()">Back</button>
        <div><button type="button" class="btn btn-outline-success btn-sm" data-doctor-notes-open>Doctor Notes</button>
            <button type="button" id="expandAll" class="btn btn-outline-success btn-sm">Expand All</button>
            <button type="button" id="collapseAll" class="btn btn-outline-secondary btn-sm">Collapse All</button>
            <!-- <button type="button" onclick="window.print()" class="btn btn-success btn-sm">Print</button> -->
        </div>
    </div>
    <?php foreach ($sections as $i => $section): ?>
        <details class="preview-section" <?= $i === 0 ? 'open' : '' ?>>
            <summary><span class="preview-number"><?= sprintf('%02d', $i + 1) ?></span> <?= $e($section['section']) ?></summary>
            <div class="preview-body">
                <?php $this->load->view($path . 'fields', ['fields' => $section['fields']]); ?>
                <?php if (!empty($section['painMapping'])) $this->load->view($path . 'pain_mapping', ['marks' => $section['painMapping'], 'gender' => $patient['gender'] ?? '']); ?>
                <?php if (empty($section['fields']) && empty($section['painMapping'])): ?><p class="text-muted">No information recorded.</p><?php endif; ?>
            </div>
        </details>
    <?php endforeach; ?>
    <?php if ($medicines) $this->load->view($path . 'medicines', ['medicines' => $medicines]); ?>
    <?php if ($therapies) $this->load->view($path . 'therapies', ['therapies' => $therapies]); ?>
</div>
<?php $notesData = json_decode($assessment['assessment_json'] ?? '', TRUE); ?>
<input type="hidden" id="doctorNotesTranscript" value="<?= $e($notesData['doctorNotesTranscript'] ?? '') ?>">
<?php include __DIR__ . '/../common/doctor_notes.php'; ?>
<script src="<?= base_url('public/jatayu_new/doctor-notes.js') ?>"></script>
<script>
    (function() {
        const sections = Array.from(document.querySelectorAll('.clinical-preview details'));
        document.getElementById('expandAll').onclick = () => sections.forEach(s => s.open = true);
        document.getElementById('collapseAll').onclick = () => sections.forEach(s => s.open = false);
        let previous = [];
        window.addEventListener('beforeprint', () => {
            previous = sections.map(s => s.open);
            sections.forEach(s => s.open = true);
        });
        window.addEventListener('afterprint', () => sections.forEach((s, i) => s.open = previous[i]));
    })();
</script>