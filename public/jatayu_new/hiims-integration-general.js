/* HIIMS adapter: call only after authenticated visit/session validation and raw response persistence. */
(function () {
    'use strict';
    const mapping = {
        "patientPresentation.chiefComplaint": "chiefComplaint",
        "patientPresentation.symptoms": "symptoms",
        "patientPresentation.hpi": "hpi",
        "patientPresentation.socialHistory": "socialHistory",
        "patientPresentation.pastMedicalHistory": "pastMedicalHistory",
        "patientPresentation.familyHistory": "familyHistory",
        "patientPresentation.remarks": "presentationRemarks",
        "medications.currentMedication": "currentMedication",
        "medications.doctorNotes": "doctorNotes",
        "medications.surgeryHistory": "surgeryHistory",
        "systemicReview.diabetes.status": "diabetes",
        "systemicReview.diabetes.yearsIfDiabetic": "diabetesYears",
        "systemicReview.diabetes.notes": "diabetesNotes",
        "systemicReview.bloodPressure.status": "bloodPressure",
        "systemicReview.bloodPressure.remarks": "bpRemarks",
        "systemicReview.thyroid.status": "thyroid",
        "systemicReview.thyroid.remarks": "thyroidRemarks",
        "systemicReview.allergy.types": "allergy",
        "systemicReview.allergy.details": "allergyDetails",
        "specializedHistory.gynaecHistory.cycle": "gynaecCycle",
        "specializedHistory.gynaecHistory.flow": "gynaecFlow",
        "specializedHistory.gynaecHistory.pain": "gynaecPain",
        "specializedHistory.gynaecHistory.discharge": "gynaecDischarge",
        "specializedHistory.gynaecHistory.pregnancy": "gynaecPregnancy",
        "specializedHistory.gynaecHistory.miscarriage": "gynaecMiscarriage",
        "specializedHistory.gynaecHistory.remarks": "gynaecRemarks",
        // "specializedHistory.mentalHealth.symptoms": "mentalHealth",
        "specializedHistory.mentalHealth.anxietyDetails": "anxiety",
        "specializedHistory.mentalHealth.depressionDetails": "depression",
        "specializedHistory.mentalHealth.sleepDetails": "sleepQuality",
        "specializedHistory.mentalHealth.stressLevel": "stressLevel",
        "specializedHistory.mentalHealth.doctorNotes": "mentalHealthRemarks",
        "specializedHistory.systemicNotes.gastro.symptoms": "gastro",
        "specializedHistory.systemicNotes.gastro.remarks": "gastroRemarks",
        "specializedHistory.systemicNotes.respiratory.symptoms": "respiratory",
        "specializedHistory.systemicNotes.respiratory.remarks": "respiratoryRemarks",
        "specializedHistory.systemicNotes.cardiac.symptoms": "cardiac",
        "specializedHistory.systemicNotes.cardiac.remarks": "cardiacRemarks",
        "specializedHistory.systemicNotes.nervous.symptoms": "nervous",
        "specializedHistory.systemicNotes.nervous.remarks": "nervousRemarks",
        "specializedHistory.systemicNotes.urinary.symptoms": "urinary",
        "specializedHistory.systemicNotes.urinary.remarks": "urinaryRemarks",
        "physicalExamination.balanceMobility.sitting": "balanceSitting",
        "physicalExamination.balanceMobility.standing": "balanceStanding",
        "physicalExamination.balanceMobility.walking": "balanceWalking",
        "physicalExamination.balanceMobility.remarks": "balanceRemarks",
        "physicalExamination.pain.site": "painSite",
        "physicalExamination.pain.locationNotes": "painLocationNotes",
        "physicalExamination.asthaVidhaPariksha.tongue": "tongue",
        "physicalExamination.asthaVidhaPariksha.pulse": "pulse",
        "physicalExamination.asthaVidhaPariksha.eyes": "eyes",
        "physicalExamination.asthaVidhaPariksha.nails": "nails",
        "physicalExamination.asthaVidhaPariksha.vataNotes": "vataNotes",
        "physicalExamination.asthaVidhaPariksha.pittaNotes": "pittaNotes",
        "physicalExamination.asthaVidhaPariksha.kaphaNotes": "kaphaNotes",
        "physicalExamination.asthaVidhaPariksha.overallPrakriti": "overallPrakriti",
        "investigations.radiology.findings": "radiology",
        "investigations.radiology.remarks": "radiologyRemarks",
        "investigations.laboratory.tests": "laboratory",
        "investigations.laboratory.testsPrescribed": "labTestsPrescribed",
        "investigations.diagnosis.provisional": "provisionalDiagnosis",
        "investigations.diagnosis.final": "finalDiagnosis",
        "treatmentPlan.patientEducation": "patientEducation",
        "treatmentPlan.diet": "dietAdvice",
        "treatmentPlan.lifestyle": "lifestyleChanges",
        "treatmentPlan.yogaPranayama": "yogaPranayama",
        "treatmentPlan.treatmentNotes": "treatmentNotes",
        "physicalExamination.pain.scale": "painScale",
        // "physicalExamination.pain.characteristics": "painCharacteristics",
        "medications.remarks": "doctorNotes"
    };
    const get = (obj, path) => path.split('.').reduce((v, k) => v == null ? undefined : v[k], obj);
    const scalar = v => typeof v === 'string' || typeof v === 'number' ? String(v) : '';
    const text = v => Array.isArray(v) ? v.map(x => scalar(typeof x === 'object' && x !== null ? x.complaint ?? x.type ?? x.name ?? x.text : x)).filter(Boolean).join('\n') : scalar(v);
    const normalize = value => String(value ?? '')
        .trim()
        .toLowerCase()
        .replace(/\s+/g, ' ');

    const pillAliases = {
        '*': {
            'others': 'other'
        },

        allergy: {
            'nil': 'none',
            'no': 'none'
        },

        bloodPressure: {
            'high': 'high bp',
            'low': 'low bp'
        },

        thyroid: {
            'hypo': 'hypothyroid',
            'hyper': 'hyperthyroid'
        },

        respiratory: {
            'shortness of breath': 'sob',
            'breathlessness': 'sob'
        },

        urinary: {
            'burning sensation': 'burning',
            'burning urination': 'burning',
            'dysuria': 'burning'
        }
    };

    function normalizePillValue(group, value) {

        const key = normalize(value);

        return pillAliases[group]?.[key] ??
            pillAliases['*'][key] ??
            key;
    }

    // Disease-specific suggestions: only explicit positive structured symptoms.
    function applyDiseaseFields(s) {
        const form = document.getElementById('clinicalForm');
        const type = form?.querySelector('[name="iaf_form"]')?.value;
        const prefixes = { joint_disease: 'joint', kidney_disease: 'kidney', liver_disease: 'liver', cancer: 'cancer', skin_disease: 'skin' };
        const prefix = prefixes[type];
        if (!prefix) return;
        const p = s.patientPresentation || {}, m = s.medications || {}, r = s.systemicReview || {};
        const notes = s.specializedHistory?.systemicNotes || {};
        const items = v => text(v).split(/\n/).map(normalize).filter(Boolean);
        const symptoms = [...items(p.chiefComplaint), ...items(p.symptoms), ...Object.values(notes).flatMap(n => items(n?.symptoms))];
        const has = re => symptoms.some(v => ! /\b(no|denies|without|not|negative|history of)\b/i.test(v) && re.test(v));
        const history = items(p.pastMedicalHistory);
        const stones = history.some(v => /^(kidney|renal) (stone|stones|calculi)$/.test(v));
        const high = ['high bp', 'high', 'hypertension'].includes(normalize(r.bloodPressure?.status));
        const yesno = v => ['yes', 'no'].includes(normalize(v)) ? normalize(v) : '';
        const join = (...v) => [...new Set(v.map(text).filter(x => x.trim()))].join('\n');
        let count = 0;
        const put = (id, v) => {
            const e = document.getElementById(prefix + '_' + id);
            if (!e || !form.contains(e) || e.disabled || e.readOnly || v == null || v === '') return;
            if (e.type === 'checkbox') {
                if (v !== true || e.checked) return;
                const group = e.closest('.checks');
                if (group && group.querySelector('input[data-ds-exclusive]:checked')) return;
                e.checked = true;
            } else {
                if (e.value.trim()) return;
                if (e.tagName === 'SELECT') {
                    const opt = Array.from(e.options).find(o => o.value && normalize(o.value) === normalize(v));
                    if (!opt) return; e.value = opt.value;
                } else { e.value = String(v); if (!e.checkValidity()) { e.value = ''; return; } }
            }
            e.classList.add('ai-filled'); e.closest('.chk')?.classList.add('ai-filled');
            e.dispatchEvent(new Event('input', { bubbles: true })); e.dispatchEvent(new Event('change', { bubbles: true })); count++;
        };
        const checks = rules => Object.entries(rules).forEach(([id, re]) => put(id, has(re)));
        const jointPain = has(/\b(knee|hip|shoulder|elbow|wrist|ankle|joint) pain\b/);
        const weak = /^(fatigue|weakness|fatigue \/ weakness)$/;
        const common = join(p.chiefComplaint, p.symptoms);
        const historyNotes = join(p.pastMedicalHistory, m.surgeryHistory, m.remarks);
        put('1_17', common);
        put('2_1', text(p.hpi));
        if (prefix === 'joint') {
            put('1_1', jointPain);
            checks({ '1_2': /^joint swelling$/, '1_3': /^morning stiffness$/, '1_4': /^restricted movement$/, '1_14': /^difficulty walking$/, '1_15': /^(numbness|tingling)$/ });
            for (const [id, site] of Object.entries({ '1_18': 'knee', '1_19': 'hip', '1_20': 'shoulder', '1_21': 'elbow', '1_22': 'wrist', '1_23': 'ankle' })) {
                put(id, has(new RegExp('\\b' + site + ' (pain|swelling|stiffness)\\b')));
            }
            const hpi = text(p.hpi);
            const duration = hpi.match(/\b(?:knee|hip|shoulder|elbow|wrist|ankle|joint) pain for (\d+(?:\.\d+)?)\s*(days?|weeks?|months?|years?)\b/i);
            if (duration) { const days = Number(duration[1]) * ({ d: 1, w: 7, m: 30.4375, y: 365.25 }[duration[2][0].toLowerCase()]); if (days > 0) put('1_32', days < 91.3125 ? '< 3 months' : days < 365.25 ? '3 months – 1 year' : days <= 1826.25 ? '1 – 5 years' : '> 5 years'); }
            put('1_35', hpi); put('1_36', text(p.chiefComplaint)); put('1_37', text(p.remarks));
            put('2_35', yesno(r.diabetes?.status)); put('2_36', text(r.diabetes?.notes));
            put('2_37', high ? 'Yes' : ''); put('2_38', text(r.bloodPressure?.remarks));
            put('2_39', text(r.thyroid?.status)); put('2_40', text(r.thyroid?.remarks));
            put('2_41', stones ? 'Yes' : ''); put('2_42', stones ? join(p.pastMedicalHistory, m.surgeryHistory) : ''); put('2_54', historyNotes);
        } else if (prefix === 'kidney') {
            checks({ '1_2': /^frothy urine$/, '1_3': /^(hematuria|blood in urine)$/, '1_5': /^(dysuria|burning urination)$/, '1_7': /^nocturia$/, '1_8': /^polyuria$/, '1_10': weak, '1_11': /^(nausea|vomiting)$/, '1_12': /^(sob|breathlessness|shortness of breath)$/, '1_14': /^renal colic$/ });
            put('1_9', high); put('1_19', text(p.remarks)); put('2_2', yesno(r.diabetes?.status)); put('2_3', text(r.diabetes?.notes)); put('2_4', high ? 'Yes' : ''); put('2_5', text(r.bloodPressure?.remarks)); put('2_6', stones ? 'Yes' : ''); put('2_7', stones ? join('History of kidney stones', m.surgeryHistory) : ''); put('2_8', text(r.diabetes?.yearsIfDiabetic)); put('2_13', historyNotes);
        } else if (prefix === 'liver') {
            checks({ '1_1': /^jaundice$/, '1_2': /^abdominal distension$/, '1_4': /^loss of appetite$/, '1_5': /^(nausea|vomiting)$/, '1_6': weak, '1_7': /^dark urine$/, '1_9': /^(pruritus|itching)$/, '1_13': /^weight loss$/, '1_14': /^fever$/ }); put('1_19', text(p.remarks)); put('2_9', historyNotes);
        } else if (prefix === 'cancer') {
            checks({ '1_10': weak, '1_12': /^night sweats$/, '1_15': /^hoarseness of voice$/ }); put('1_20', text(p.hpi)); put('1_21', text(p.remarks));
        } else if (prefix === 'skin') {
            checks({ '1_1': /^rash$/, '1_2': /^(pruritus|itching)$/, '1_3': /^(scaling|flaking)$/, '1_9': /^(hair loss|alopecia)$/, '2_8': /^asthma$/, '2_9': /^allergic rhinitis$/, '2_10': /^eczema$/, '2_11': /^fever$/, '2_13': /^weight loss$/ }); put('2_12', jointPain); put('1_19', text(p.remarks)); put('2_18', historyNotes);
        }
        // Exact, context-specific shared fields only. Never infer lab results or diagnoses.
        const shared = { 'Prakriti': 'physicalExamination.asthaVidhaPariksha.overallPrakriti', 'Nadi Pariksha': 'physicalExamination.asthaVidhaPariksha.pulse', 'Provisional Diagnosis': 'investigations.diagnosis.provisional', 'Dietary Advice': 'treatmentPlan.diet', 'Pathya / Ahara (Diet)': 'treatmentPlan.diet', 'Lifestyle Advice': 'treatmentPlan.lifestyle', 'Vihara / Lifestyle': 'treatmentPlan.lifestyle', 'Yoga / Meditation': 'treatmentPlan.yogaPranayama' };
        form.querySelectorAll('.disease-form .fld').forEach(f => {
            const label = f.querySelector('.lbl')?.textContent.trim(); const path = shared[label]; if (!path) return;
            const controls = f.querySelectorAll('input,select,textarea'); if (controls.length !== 1) return;
            const e = controls[0]; if (e.id.startsWith(prefix + '_')) put(e.id.slice(prefix.length + 1), text(get(s, path)));
        });
        const status = document.getElementById('aiStatus'); if (status) status.textContent = count + ' disease fields suggested by AI. Review highlighted values.';
    }

    function apply(result) {
        const summary = typeof result.summary === 'string' ? JSON.parse(result.summary) : result.summary;
        if (!summary || typeof summary !== 'object' || Array.isArray(summary)) throw new Error('Invalid summary');
        const flat = {};

        for (const [path, id] of Object.entries(mapping)) {

            const value = get(summary, path);
            if (id === "currentMedication" && /not taking|no current medication/i.test(text(get(summary, "medications.remarks"))) && normalize(value) === "yes") continue;

            if (value == null || value === '') continue;

            const pills = Array.from(
                document.querySelectorAll('#clinicalForm .pill')
            ).filter(e => e.dataset.group === id);

            if (pills.length) {

                const incoming = Array.isArray(value)
                    ? value
                    : [value];

                const matches = [];

                incoming.forEach(item => {

                    const raw = typeof item === 'object' && item !== null
                        ? item.type ?? item.value ?? item.name ?? item.text
                        : item;

                    const normalized = normalizePillValue(id, raw);

                    if (!normalized) return;

                    const pill = pills.find(e =>
                        normalize(e.dataset.value) === normalized
                    );

                    if (pill) {

                        matches.push(pill.dataset.value);

                    }
                });

                if (matches.length) {
                    flat[id] = [...new Set(matches)];
                }

            } else {

                const element = document.getElementById(id);

                // Skip fields removed from the current form
                if (!element) continue;

                const v = text(value);

                // Preserve the primary mapping when using fallback fields
                if (v && !flat[id]) {
                    flat[id] = v;
                }
            }
        }
        // Gender and patient/doctor identity must come from HIIMS, not AI.
        window.applyJatayuData(flat);
        applyDiseaseFields(summary);
        // Apply AI-generated body markings
        const painMapping = get(
            summary,
            'physicalExamination.painMapping'
        );

        if (
            window.HiimsBodyMapping &&
            typeof window.applyJatayuPainMapping === 'function'
        ) {

            // Gender must come from HIIMS
            const gender = document.getElementById('gender')?.value;

            const resolvedMarkers = window.HiimsBodyMapping.resolve(
                painMapping,
                gender
            );

            if (resolvedMarkers.length) {

                window.applyJatayuPainMapping(resolvedMarkers);

            } else if (Array.isArray(painMapping) && painMapping.length) {

                console.warn(
                    'Jatayu returned no valid anatomical markers.'
                );
            }
        }
        const medicineFields = { name: 'medicineName', dosage: 'medicineDosage', frequency: 'medicineFrequency', timing: 'medicineTiming', duration: 'medicineDuration' };
        for (const [paths, id] of [

            [
                [
                    'medications.medicineTable',
                    'medications.currentMedicines'
                ],
                'medicineTable'
            ],

            [
                [
                    'treatmentPlan.medicines',
                    'treatmentPlan.prescribedMedicines'
                ],
                'treatmentMedicineTable'
            ]

        ]) {

            const list = paths
                .map(path => get(summary, path))
                .find(value =>
                    Array.isArray(value) && value.length > 0
                ) || [];

            const table = document.getElementById(id);
            if (!Array.isArray(list) || !table) continue;
            const rows = () => Array.from(table.querySelectorAll('tbody tr'));
            for (const med of list) {
                if (!med || typeof med !== 'object' || !scalar(med.medicineName).trim()) continue;
                const values = Object.fromEntries(Object.entries(medicineFields).map(([k, v]) => [k, scalar(med[v])]));
                const norm = v => v.trim().toLowerCase();
                if (rows().some(r => norm(r.querySelector('[data-field="name"]')?.value || '') === norm(values.name))) continue; // leave existing medicine untouched; review conflicts in raw response
                let row = rows().find(r => Array.from(r.querySelectorAll('input')).every(e => !e.value.trim()));
                if (!row) { table.closest('.form-group')?.querySelector('.add-row-btn')?.click(); row = rows().at(-1); }
                if (!row || Array.from(row.querySelectorAll('input')).some(e => e.value.trim())) continue;
                for (const [k, v] of Object.entries(values)) { const e = row.querySelector('[data-field="' + k + '"]'); if (e && v) { e.value = v; e.dispatchEvent(new Event('input', { bubbles: true })); e.classList.add('ai-filled'); } }
            }
        }
        return window.getJatayuData();
    }
    window.HiimsJatayu = { apply };
})();
