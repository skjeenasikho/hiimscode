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
    function apply(result) {
        const summary = typeof result.summary === 'string' ? JSON.parse(result.summary) : result.summary;
        if (!summary || typeof summary !== 'object' || Array.isArray(summary)) throw new Error('Invalid summary');
        const flat = {};

        for (const [path, id] of Object.entries(mapping)) {

            const value = get(summary, path);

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
        if (window.applyDiseaseSummary) window.applyDiseaseSummary(summary);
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
