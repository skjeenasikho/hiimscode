(function (window) {

    'use strict';

    const clean = value => String(value ?? '').trim();

    const lower = value => clean(value).toLowerCase();

    const toArray = value => {

        if (Array.isArray(value)) {
            return value.map(clean).filter(Boolean);
        }

        const str = clean(value);

        return str
            ? str.split(/\r?\n/).map(clean).filter(Boolean)
            : [];
    };

    const toNumber = value => {

        if (clean(value) === '') return null;

        const number = Number(value);

        return Number.isFinite(number) ? number : null;
    };

    // Split ID__NAME dropdown values
    function splitSelection(value) {

        const str = clean(value);
        const index = str.indexOf('__');

        if (index === -1) {
            return {
                id: null,
                name: str
            };
        }

        return {
            id: toNumber(str.substring(0, index)),
            name: str.substring(index + 2).trim()
        };
    }

    // Split patient / doctor name
    function splitName(value) {

        const parts = clean(value).split(/\s+/);

        return {
            firstName: parts.shift() || '',
            lastName: parts.join(' ')
        };
    }

    // Convert hidden JSON string into actual array
    function getPainMapping(value) {

        const markers = Array.isArray(value)
            ? value
            : JSON.parse(value || '[]');

        if (!Array.isArray(markers)) {
            throw new Error('Invalid pain mapping data.');
        }

        return markers.map(mark => ({

            id: mark.id,
            view: mark.view,
            markerType: mark.markerType,

            bodyZone: mark.bodyZone || '',
            bodyHalf: mark.bodyHalf || '',
            bodyVertical: mark.bodyVertical || '',
            bodyCode: mark.bodyCode ?? null,
            bodyRegion: mark.bodyRegion || '',

            xPercent: toNumber(mark.xPercent),
            yPercent: toNumber(mark.yPercent),

            bilateralSymmetry: mark.bilateralSymmetry === true,

            notes: clean(mark.notes),
            source: mark.source || 'manual'

        }));
    }

    // Systemic Notes
    function systemicNotes(symptoms, remarks) {

        return {
            symptoms: toArray(symptoms).map(lower),
            remarks: clean(remarks)
        };
    }

    // Convert selected medicines
    function getMedicines(rows) {

        return (rows || [])
            .filter(row => clean(row.medicine))
            .map(row => {

                const medicine = splitSelection(row.medicine);

                return {

                    medicineId: medicine.id,
                    medicineName: medicine.name,

                    quantity: toNumber(row.qty),

                    medicineDosage: clean(row.dosage),
                    medicineFrequency: clean(row.frequency),

                    durationAmount: toNumber(row.duration),
                    durationUnit: 'DAY'

                };
            });
    }

    // Convert Panchkarma therapies
    function getTherapies(rows, context) {

        return (rows || [])
            .filter(row => clean(row.therapy))
            .map(row => {

                const therapy = splitSelection(row.therapy);
                const therapist = splitSelection(row.therapist);

                return {

                    uhid: context.uhid,
                    appointmentId: context.appointmentId,
                    patientType: context.patientType,

                    therapyId: therapy.id,
                    therapyName: therapy.name,

                    therapySessions: toNumber(row.qty),

                    therapistId: therapist.id,
                    therapistName: therapist.name

                };
            });
    }

    function getRecommendedCareType(value) {

        const mapping = {
            'Follow-ups': 'followup',
            'IPD-Admission': 'ipd',
            'Day-Care-Admission': 'daycare'
        };

        return mapping[value] || '';
    }

    // ==========================================
    // MAIN CLINICAL PAYLOAD
    // ==========================================

    // HIIMS-only extension; not part of the vendor schema.
    function collectDiseaseAssessment() {

        return Array.from(
            document.querySelectorAll('#clinicalForm [data-disease-section]')
        ).map(section => {

            const fields = [];

            section.querySelectorAll(
                'input, select, textarea'
            ).forEach(el => {

                if (el.disabled || !el.id) return;

                if (el.id === 'painMarks') return;

                if (el.type === 'hidden') return;

                if (
                    ['checkbox', 'radio'].includes(el.type) &&
                    !el.checked
                ) {
                    return;
                }

                const value = el.multiple
                    ? Array.from(el.selectedOptions).map(o => o.value)
                    : el.value;

                if (
                    value == null ||
                    value === '' ||
                    (Array.isArray(value) && !value.length)
                ) {
                    return;
                }

                const label =
                    el.closest('.fld')?.querySelector('.lbl')?.textContent ||
                    el.closest('[data-h]')?.dataset.h ||
                    el.closest('label')?.textContent ||
                    el.getAttribute('data-label') ||
                    el.id;

                fields.push({
                    id: el.id,
                    label: label.trim(),
                    joint: el.closest('.jpanel')?.dataset.joint || null,
                    value: value
                });

            });

            // Selected pill groups
            const groups = new Map();

            section.querySelectorAll('.pill.selected')
                .forEach(el => {

                    const group = el.dataset.group;

                    if (!group || el.disabled) return;

                    if (!groups.has(group)) {

                        groups.set(group, {
                            id: group,
                            label:
                                el.closest('.fld')?.querySelector('.lbl')
                                    ?.textContent.trim() ||
                                group,
                            value: []
                        });

                    }

                    groups.get(group).value.push(
                        el.dataset.value
                    );

                });

            fields.push(...groups.values());

            const result = {
                section: section.dataset.diseaseSection,
                fields: fields
            };

            // Joint Disease body mapping
            const painMarks = section.querySelector('#painMarks');

            if (painMarks) {

                result.pain = {
                    site: clean(
                        section.querySelector('#painSite')?.value
                    ),

                    scale: toNumber(
                        section.querySelector(
                            '#painScale, .pill.selected[data-group="painScale"]'
                        )?.value ||
                        section.querySelector(
                            '.pill.selected[data-group="painScale"]'
                        )?.dataset.value
                    ),

                    locationNotes: clean(
                        section.querySelector('#painLocationNotes')?.value
                    )
                };

                result.painMapping = getPainMapping(
                    painMarks.value
                );

            }

            return result;

        });
    }

    window.getClinicalPayload = function () {

        const d = window.getJatayuData();

        const ctx = window.HIIMS_CLINICAL;

        if (!ctx) {
            throw new Error('Clinical context is missing.');
        }

        const formType = document.querySelector('[name="iaf_form"]').value;
        if (formType !== 'general') {

            return {
                doctorNotesTranscript: document.getElementById('doctorNotesTranscript')?.value || '',
                appointmentId: ctx.appointmentId,
                branchId: ctx.branchId,
                doctorId: ctx.doctorId,
                patientType: ctx.patientType,
                uhid: ctx.uhid,

                assessmentType: formType,

                recommendedCareType: getRecommendedCareType(
                    d.referred
                ),

                diseaseAssessment: collectDiseaseAssessment(),

                updatedPrescribedMedicines: getMedicines(
                    d.treatmentMedicineTable
                ),

                therapies: getTherapies(
                    d.panchkarmaTable,
                    ctx
                )
            };

        }
        const patient = splitName(ctx.patientName);
        const doctor = splitName(ctx.doctorName);

        const medicines = getMedicines(
            d.treatmentMedicineTable
        );

        const therapies = getTherapies(
            d.panchkarmaTable,
            ctx
        );

        const updatedResponse = {

            // ===============================
            // METADATA
            // ===============================

            metadata: {

                visitId: String(ctx.appointmentId),

                timestamp: new Date().toISOString(),

                timezone: 'Asia/Kolkata',

                provider: {
                    doctorName: ctx.doctorName,
                    doctorId: String(ctx.doctorId)
                },

                source: 'HIIMS',
                version: '1.0'

            },

            // ===============================
            // DOCTOR INFORMATION
            // ===============================

            doctorInfo: {

                emailID: ctx.doctorEmail,
                doctorID: String(ctx.doctorId),

                firstName: doctor.firstName,
                lastName: doctor.lastName,

                clinicName: 'HIIMS'

            },

            // ===============================
            // PATIENT INFORMATION
            // ===============================

            patientInfo: {

                appointmentId: ctx.appointmentId,

                uhid: ctx.uhid,
                patientID: ctx.uhid,

                firstName: patient.firstName,
                lastName: patient.lastName,

                gender: ctx.gender,
                age: ctx.age

            },

            // ===============================
            // 1. PATIENT PRESENTATION
            // ===============================

            patientPresentation: {

                chiefComplaint: clean(d.chiefComplaint)
                    ? [{
                        complaint: clean(d.chiefComplaint)
                    }]
                    : [],

                symptoms: toArray(d.symptoms),

                hpi: toArray(d.hpi),

                socialHistory: toArray(d.socialHistory),

                pastMedicalHistory: toArray(
                    d.pastMedicalHistory
                ),

                familyHistory: toArray(d.familyHistory),

                remarks: clean(d.presentationRemarks)

            },

            // ===============================
            // 2. MEDICATIONS
            // ===============================

            medications: {

                currentMedication: clean(
                    d.currentMedication
                ),

                doctorNotes: clean(d.doctorNotes),

                surgeryHistory: clean(d.surgeryHistory)

            },

            // ===============================
            // 3. SYSTEMIC REVIEW
            // ===============================

            systemicReview: {

                diabetes: {

                    status: clean(d.diabetes),

                    yearsIfDiabetic: clean(
                        d.diabetesYears
                    ),

                    notes: clean(d.diabetesNotes)

                },

                bloodPressure: {

                    status: clean(d.bloodPressure),

                    remarks: clean(d.bpRemarks)

                },

                thyroid: {

                    status: clean(d.thyroid),

                    remarks: clean(d.thyroidRemarks)

                },

                allergy: {

                    types: toArray(d.allergy).map(type => ({
                        type: lower(type) === 'none'
                            ? 'Nil'
                            : type
                    })),

                    details: clean(d.allergyDetails)

                }

            },

            // ===============================
            // 4. SPECIALIZED HISTORY
            // ===============================

            specializedHistory: {

                gynaecHistory: lower(ctx.gender) === 'female'
                    ? {

                        cycle: clean(d.gynaecCycle),
                        flow: clean(d.gynaecFlow),
                        pain: clean(d.gynaecPain),

                        discharge: clean(d.gynaecDischarge),

                        pregnancy: clean(d.gynaecPregnancy),

                        miscarriage: clean(d.gynaecMiscarriage),

                        remarks: clean(d.gynaecRemarks)

                    }
                    : null,

                mentalHealth: {

                    anxietyDetails: clean(d.anxiety),

                    depressionDetails: clean(d.depression),

                    sleepDetails: clean(d.sleepQuality),

                    stressLevel: clean(d.stressLevel),

                    doctorNotes: clean(d.mentalHealthRemarks)

                },

                systemicNotes: {

                    gastro: systemicNotes(
                        d.gastro,
                        d.gastroRemarks
                    ),

                    respiratory: systemicNotes(
                        d.respiratory,
                        d.respiratoryRemarks
                    ),

                    cardiac: systemicNotes(
                        d.cardiac,
                        d.cardiacRemarks
                    ),

                    nervous: systemicNotes(
                        d.nervous,
                        d.nervousRemarks
                    ),

                    urinary: systemicNotes(
                        d.urinary,
                        d.urinaryRemarks
                    )

                }

            },

            // ===============================
            // 5. PHYSICAL EXAMINATION
            // ===============================

            physicalExamination: {

                balanceMobility: {

                    sitting: lower(d.balanceSitting),

                    standing: lower(d.balanceStanding),

                    walking: lower(d.balanceWalking),

                    remarks: clean(d.balanceRemarks)

                },

                pain: {

                    site: clean(d.painSite),

                    scale: toNumber(d.painScale),

                    locationNotes: clean(
                        d.painLocationNotes
                    )

                },

                painMapping: getPainMapping(d.painMarks),

                asthaVidhaPariksha: {

                    tongue: clean(d.tongue),

                    pulse: clean(d.pulse),

                    eyes: clean(d.eyes),

                    nails: clean(d.nails),

                    vataNotes: clean(d.vataNotes),

                    pittaNotes: clean(d.pittaNotes),

                    kaphaNotes: clean(d.kaphaNotes),

                    overallPrakriti: clean(
                        d.overallPrakriti
                    )

                }

            },

            // ===============================
            // 6. INVESTIGATIONS
            // ===============================

            investigations: {

                viralMarkers: {

                    types: toArray(d.viral),

                    remarks: clean(d.viralRemarks)
                    
                },

                radiology: {

                    findings: toArray(d.radiology),

                    remarks: clean(d.radiologyRemarks)

                },

                laboratory: {

                    tests: toArray(d.laboratory),

                    testsPrescribed: clean(
                        d.labTestsPrescribed
                    )

                },

                diagnosis: {

                    provisional: clean(
                        d.provisionalDiagnosis
                    ),

                    final: clean(d.finalDiagnosis)

                }

            },

            // ===============================
            // 7. TREATMENT PLAN
            // ===============================

            treatmentPlan: {

                patientEducation: toArray(
                    d.patientEducation
                ),

                prescribedMedicines: medicines.map(m => ({

                    medicineId: m.medicineId,

                    medicineName: m.medicineName,

                    medicineQuantity: m.quantity,

                    medicineDosage: m.medicineDosage,

                    medicineFrequency: m.medicineFrequency,

                    medicineDuration: m.durationAmount !== null
                        ? m.durationAmount + ' Days'
                        : '',

                    durationValue: m.durationAmount,

                    durationUnit: 'DAYS',

                    frequencyKey: m.medicineFrequency

                })),

                diet: toArray(d.dietAdvice),

                lifestyle: toArray(d.lifestyleChanges),

                yogaPranayama: toArray(d.yogaPranayama)

            }

        };

        // ===============================
        // FINAL PAYLOAD
        // ===============================

        return {

            doctorNotesTranscript: document.getElementById('doctorNotesTranscript')?.value || '',
                appointmentId: ctx.appointmentId,

            branchId: ctx.branchId,

            doctorId: ctx.doctorId,

            patientType: ctx.patientType,

            uhid: ctx.uhid,

            recommendedCareType: getRecommendedCareType(
                d.referred
            ),

            updatedResponse: updatedResponse,

            updatedPrescribedMedicines: medicines,

            therapies: therapies,
            assessmentType: formType,
            diseaseAssessment: collectDiseaseAssessment()

        };

    };

})(window);