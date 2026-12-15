(function () {
    'use strict';
    const cfg = window.HIIMS_SAVED_ASSESSMENT;
    if (!cfg || !cfg.exists) return;
    const form = document.getElementById('clinicalForm');
    const errors = [];
    const norm = v => String(v ?? '').trim().toLowerCase();
    const list = v => (Array.isArray(v) ? v : [v]).map(x => x && typeof x === 'object' ? x.complaint ?? x.type ?? x.name ?? x.text : x).filter(x => x != null && x !== '').map(String);
    const change = e => e.dispatchEvent(new Event('change', { bubbles: true }));
    function set(id, value, scope = form) {
        const vals = list(value);
        const pills = [...scope.querySelectorAll('.pill')].filter(e => e.dataset.group === id);
        if (pills.length) {
            const wanted = vals.map(v => norm(v) === 'nil' && id === 'allergy' ? 'none' : norm(v));
            if (wanted.some(v => !pills.some(e => norm(e.dataset.value) === v))) errors.push(id);
            pills.forEach(e => { const on = wanted.includes(norm(e.dataset.value)); e.classList.toggle('selected', on); e.setAttribute('aria-pressed', String(on)); });
            return;
        }
        const e = [...scope.querySelectorAll('[id]')].find(e => e.id === id);
        if (!e) { if (vals.length) errors.push(id); return; }
        if (['checkbox', 'radio'].includes(e.type)) {

            if (typeof value === 'boolean') {

                e.checked = value;

            } else {

                e.checked = vals.some(v =>
                    norm(v) === norm(e.value) ||
                    ['true', '1'].includes(norm(v))
                );

            }

            change(e);

            return;
        }
        if (e.tagName === 'SELECT') {
            const opts = vals.map(v => [...e.options].find(o => norm(o.value) === norm(v))?.value);
            if (opts.some(v => v === undefined)) { errors.push(id); return; }
            if (e.multiple) [...e.options].forEach(o => o.selected = opts.includes(o.value)); else e.value = opts[0] ?? '';
        } else e.value = vals.join('\n');
        change(e);
    }
    function general(d) {
        const groups = {
            patientPresentation: { chiefComplaint: 'chiefComplaint', symptoms: 'symptoms', hpi: 'hpi', socialHistory: 'socialHistory', pastMedicalHistory: 'pastMedicalHistory', familyHistory: 'familyHistory', remarks: 'presentationRemarks' },
            medications: { currentMedication: 'currentMedication', doctorNotes: 'doctorNotes', surgeryHistory: 'surgeryHistory' },
            'systemicReview.diabetes': { status: 'diabetes', yearsIfDiabetic: 'diabetesYears', notes: 'diabetesNotes' },
            'systemicReview.bloodPressure': { status: 'bloodPressure', remarks: 'bpRemarks' },
            'systemicReview.thyroid': { status: 'thyroid', remarks: 'thyroidRemarks' },
            'systemicReview.allergy': { types: 'allergy', details: 'allergyDetails' },
            'specializedHistory.gynaecHistory': { cycle: 'gynaecCycle', flow: 'gynaecFlow', pain: 'gynaecPain', discharge: 'gynaecDischarge', pregnancy: 'gynaecPregnancy', miscarriage: 'gynaecMiscarriage', remarks: 'gynaecRemarks' },
            'specializedHistory.mentalHealth': { anxietyDetails: 'anxiety', depressionDetails: 'depression', sleepDetails: 'sleepQuality', stressLevel: 'stressLevel', doctorNotes: 'mentalHealthRemarks' },
            'physicalExamination.balanceMobility': { sitting: 'balanceSitting', standing: 'balanceStanding', walking: 'balanceWalking', remarks: 'balanceRemarks' },
            'physicalExamination.pain': { site: 'painSite', scale: 'painScale', locationNotes: 'painLocationNotes' },
            'physicalExamination.asthaVidhaPariksha': Object.fromEntries(['tongue', 'pulse', 'eyes', 'nails', 'vataNotes', 'pittaNotes', 'kaphaNotes', 'overallPrakriti'].map(k => [k, k])),
            'investigations.viralMarkers': { types: 'viral', remarks: 'viralRemarks' },
            'investigations.radiology': { findings: 'radiology', remarks: 'radiologyRemarks' },
            'investigations.laboratory': { tests: 'laboratory', testsPrescribed: 'labTestsPrescribed' },
            'investigations.diagnosis': { provisional: 'provisionalDiagnosis', final: 'finalDiagnosis' },
            treatmentPlan: { patientEducation: 'patientEducation', diet: 'dietAdvice', lifestyle: 'lifestyleChanges', yogaPranayama: 'yogaPranayama' }
        };
        for (const k of ['gastro', 'respiratory', 'cardiac', 'nervous', 'urinary']) groups['specializedHistory.systemicNotes.' + k] = { symptoms: k, remarks: k + 'Remarks' };
        for (const [path, map] of Object.entries(groups)) {
            const obj = path.split('.').reduce((o, k) => o?.[k], d);
            if (obj) for (const [key, id] of Object.entries(map)) if (Object.prototype.hasOwnProperty.call(obj, key)) set(id, obj[key]);
        }
        if (d.physicalExamination?.painMapping) window.restoreClinicalPainMarks(d.physicalExamination.painMapping);
    }
    function disease(sections) {
        if (!Array.isArray(sections)) throw new Error('Invalid saved disease assessment');
        for (const s of sections) {
            const scope = [...form.querySelectorAll('[data-disease-section]')].find(e => e.dataset.diseaseSection === s.section);
            if (!scope) { errors.push(s.section); continue; }
            for (const f of s.fields || []) set(f.id, f.value, scope);
            if (s.pain) for (const [k, id] of Object.entries({ site: 'painSite', scale: 'painScale', locationNotes: 'painLocationNotes' })) if (s.pain[k] != null) set(id, s.pain[k], scope);
            if (s.painMapping) window.restoreClinicalPainMarks(s.painMapping);
        }
    }
    function table(id, rows, mapping, catalog) {

        if (!rows.length) return;

        const t = document.getElementById(id);

        if (!t) {
            errors.push(id);
            return;
        }

        const add = t.closest('.form-group')
            ?.querySelector('.add-row-btn');

        rows.forEach((r, i) => {

            // Generate additional rows
            if (i >= t.tBodies[0].rows.length) {

                if (window.addClinicalPrescriptionRow) {
                    window.addClinicalPrescriptionRow(id);
                } else {
                    add?.click();
                }
            }

            const tr = t.tBodies[0].rows[i];

            if (!tr) {
                errors.push(id);
                return;
            }

            // Restore fields in mapping order
            for (const [field, key] of Object.entries(mapping)) {

                const e = tr.querySelector(
                    '[data-field="' + field + '"]'
                );

                const val = r[key];

                if (val == null || val === '') continue;

                if (!e) {
                    errors.push(id + ' ' + field);
                    continue;
                }

                if (e.tagName === 'SELECT') {

                    // Restore previously prescribed medicine quantity
                    if (
                        id === 'treatmentMedicineTable' &&
                        field === 'qty'
                    ) {

                        const savedQty = Number(val);

                        if (
                            !Number.isInteger(savedQty) ||
                            savedQty <= 0
                        ) {
                            errors.push(id + ' invalid saved quantity');
                            continue;
                        }

                        // Check whether saved quantity is available
                        const exists = [...e.options].some(
                            o => o.value === String(savedQty)
                        );

                        // Preserve previously saved quantity
                        if (!exists) {

                            e.add(new Option(
                                String(savedQty),
                                String(savedQty)
                            ));

                        }

                        $(e).val(String(savedQty)).trigger('change');

                        continue;
                    }

                    const opt = [...e.options].find(o => {

                        if (catalog.includes(field)) {

                            return o.value.split('__')[0].trim() ===
                                String(val).trim();
                        }

                        return o.value === String(val);

                    });

                    if (!opt) {

                        errors.push(
                            id + ' ' + field +
                            ' (saved option unavailable)'
                        );

                        continue;
                    }

                    e.value = opt.value;

                    e.dispatchEvent(
                        new Event('change', {
                            bubbles: true
                        })
                    );

                    if (field === 'medicine' || field === 'therapy') {

                        console.log('Prescription restoration:', {
                            row: i + 1,
                            field: field,
                            savedId: val,
                            matchedOption: opt.value,
                            actualValue: e.value,
                            selectedIndex: e.selectedIndex
                        });

                    }

                    if (e.value !== opt.value) {

                        errors.push(
                            id + ' ' + field +
                            ' (selection restoration failed)'
                        );
                    }

                } else {

                    $(e).val(String(val)).trigger('change');

                }
            }

        });
    }
    function restore() {
        try {
            if (!form || !cfg.data || form.querySelector('[name="iaf_form"]').value !== cfg.formType) throw new Error('Saved form mismatch');
            if (cfg.formType === 'general') general(cfg.data); else disease(cfg.data);
            const care = { followup: 'Follow-ups', ipd: 'IPD-Admission', daycare: 'Day-Care-Admission' }[cfg.recommendedCareType];
            if (care && form.querySelector('[data-group="referred"]')) set('referred', care);
            table('treatmentMedicineTable', cfg.medicines || [], { medicine: 'medicine_id', qty: 'quantity', dosage: 'dosage', frequency: 'frequency', duration: 'duration' }, ['medicine']);
            table('panchkarmaTable', cfg.therapies || [], { therapy: 'therapy_id', qty: 'quantity', therapist: 'therapist_id' }, ['therapy', 'therapist']);
            // All native values have been restored

            window.HIIMS_RESTORING = false;

            if (typeof window.initClinicalPrescriptionSelects === 'function') {

                window.initClinicalPrescriptionSelects(
                    $('#treatmentMedicineTable')
                );

                window.initClinicalPrescriptionSelects(
                    $('#panchkarmaTable')
                );
            }
            if (cfg.formType === 'joint_disease') {

                window.updateDAS28?.();

            }
            window.refreshClinicalProgress?.();
            if (cfg.status === 'completed') { document.getElementById('btnSaveDraft')?.setAttribute('hidden', ''); document.getElementById('btnSaveContinueClinical').textContent = 'Update Assessment'; }
            if (errors.length) throw new Error('Some saved fields or catalog options could not be restored: ' + [...new Set(errors)].join(', '));
            const msg = document.createElement('div'); msg.className = 'alert alert-info'; msg.textContent = 'Previously saved assessment loaded. Review before updating.'; form.before(msg);
        } catch (e) {
            window.HIIMS_RESTORING = false;
            window.HIIMS_RESTORE_FAILED = true;
            const msg = document.createElement('div'); msg.className = 'alert alert-danger'; msg.textContent = e.message + ' Saving is blocked to prevent data loss.'; form?.before(msg);
            ['btnSaveDraft', 'btnSaveContinueClinical'].forEach(id => { const b = document.getElementById(id); if (b) b.disabled = true; });
        }
    }
    $(document).ready(function () {

        requestAnimationFrame(function () {

            restore();

        });

    });
})();

const esrInput = document.querySelector(
    '[data-das-esr="true"]'
);

if (esrInput) {
    $('#joint_5_63').val(esrInput.value);
}

window.updateDAS28?.();

window.refreshClinicalProgress?.();