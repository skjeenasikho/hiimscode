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
        "investigations.viralMarkers.types": "viral",
        "investigations.viralMarkers.remarks": "viralRemarks",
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

    // Explicit section/key to current HTML control IDs, generated from the supplied forms.
    const diseaseMap = {"joint_disease":{"section1":{"chiefComplaints":["joint_1_1","joint_1_2","joint_1_3","joint_1_4","joint_1_5","joint_1_6","joint_1_7","joint_1_8","joint_1_9","joint_1_10","joint_1_11","joint_1_12","joint_1_13","joint_1_14","joint_1_15","joint_1_16"],"otherComplaints":["joint_1_17"],"affectedJointS":["joint_1_18","joint_1_19","joint_1_20","joint_1_21","joint_1_22","joint_1_23","joint_1_24","joint_1_25","joint_1_26","joint_1_27","joint_1_28"],"side":["joint_1_29"],"pattern":["joint_1_30"],"distribution":["joint_1_31"],"duration":["joint_1_32"],"onset":["joint_1_33"],"course":["joint_1_34"],"durationDetails":["joint_1_35"],"patientSMainConcern":["joint_1_36"],"remarks":["joint_1_37"]},"section2":{"hOPIHistoryOfPresentIllness":["joint_2_1"],"painCharacter":["joint_2_2","joint_2_3","joint_2_4","joint_2_5"],"painNature":["joint_2_6","joint_2_7","joint_2_8"],"aggravating":["joint_2_9","joint_2_10","joint_2_11","joint_2_12","joint_2_13"],"morningStiffness":["joint_2_14"],"morningStiffnessMinutes":["joint_2_15"],"familyHORAOAGout":["joint_2_16"],"familyHORAOAGoutRemarks":["joint_2_17"],"hOPsoriasis":["joint_2_18"],"hOPsoriasisRemarks":["joint_2_19"],"hOUrethritisIBDUveitis":["joint_2_20"],"hOUrethritisIBDUveitisRemarks":["joint_2_21"],"pastSurgeryInjury":["joint_2_22"],"pastSurgeryInjuryRemarks":["joint_2_23"],"occupation":["joint_2_24"],"occupationRemarks":["joint_2_25"],"drugs":["joint_2_26","joint_2_27","joint_2_28","joint_2_29","joint_2_30","joint_2_31","joint_2_32","joint_2_33"],"duration":["joint_2_34"],"diabetes":["joint_2_35"],"diabetesRemarks":["joint_2_36"],"hTNHypertension":["joint_2_37"],"hTNHypertensionRemarks":["joint_2_38"],"thyroid":["joint_2_39"],"thyroidRemarks":["joint_2_40"],"kidney":["joint_2_41"],"kidneyRemarks":["joint_2_42"],"obesity":["joint_2_43"],"obesityRemarks":["joint_2_44"],"extraArticularFeatures":["joint_2_45","joint_2_46","joint_2_47","joint_2_48","joint_2_49","joint_2_50","joint_2_51","joint_2_52","joint_2_53"],"remarks":["joint_2_54"]},"section3":{"findings":["joint_3_1","joint_3_2","joint_3_3","joint_3_4","joint_3_5","joint_3_6","joint_3_7","joint_3_8","joint_3_9","joint_3_10","joint_3_11","joint_3_12","joint_3_13","joint_3_14","joint_3_15","joint_3_16","joint_3_17"],"mobilityFunction":["joint_3_18"],"difficulty":["joint_3_19","joint_3_20","joint_3_21","joint_3_22"],"remarks":["joint_3_24"]},"section4":{},"section5":{"wOMAC096":["joint_5_3"],"hAQ03":["joint_5_4"],"shoulderRTender":["joint_5_5"],"shoulderRSwollen":["joint_5_6"],"shoulderLTender":["joint_5_7"],"shoulderLSwollen":["joint_5_8"],"elbowRTender":["joint_5_9"],"elbowRSwollen":["joint_5_10"],"elbowLTender":["joint_5_11"],"elbowLSwollen":["joint_5_12"],"wristRTender":["joint_5_13"],"wristRSwollen":["joint_5_14"],"wristLTender":["joint_5_15"],"wristLSwollen":["joint_5_16"],"mCP1RTender":["joint_5_17"],"mCP1RSwollen":["joint_5_18"],"mCP1LTender":["joint_5_19"],"mCP1LSwollen":["joint_5_20"],"mCP2RTender":["joint_5_21"],"mCP2RSwollen":["joint_5_22"],"mCP2LTender":["joint_5_23"],"mCP2LSwollen":["joint_5_24"],"mCP3RTender":["joint_5_25"],"mCP3RSwollen":["joint_5_26"],"mCP3LTender":["joint_5_27"],"mCP3LSwollen":["joint_5_28"],"mCP4RTender":["joint_5_29"],"mCP4RSwollen":["joint_5_30"],"mCP4LTender":["joint_5_31"],"mCP4LSwollen":["joint_5_32"],"mCP5RTender":["joint_5_33"],"mCP5RSwollen":["joint_5_34"],"mCP5LTender":["joint_5_35"],"mCP5LSwollen":["joint_5_36"],"pIP1IPThumbRTender":["joint_5_37"],"pIP1IPThumbRSwollen":["joint_5_38"],"pIP1IPThumbLTender":["joint_5_39"],"pIP1IPThumbLSwollen":["joint_5_40"],"pIP2RTender":["joint_5_41"],"pIP2RSwollen":["joint_5_42"],"pIP2LTender":["joint_5_43"],"pIP2LSwollen":["joint_5_44"],"pIP3RTender":["joint_5_45"],"pIP3RSwollen":["joint_5_46"],"pIP3LTender":["joint_5_47"],"pIP3LSwollen":["joint_5_48"],"pIP4RTender":["joint_5_49"],"pIP4RSwollen":["joint_5_50"],"pIP4LTender":["joint_5_51"],"pIP4LSwollen":["joint_5_52"],"pIP5RTender":["joint_5_53"],"pIP5RSwollen":["joint_5_54"],"pIP5LTender":["joint_5_55"],"pIP5LSwollen":["joint_5_56"],"kneeRTender":["joint_5_57"],"kneeRSwollen":["joint_5_58"],"kneeLTender":["joint_5_59"],"kneeLSwollen":["joint_5_60"],"patientGlobalAssessment0100":["joint_5_64"],"remarks":["joint_5_65"]},"section6":{"prakriti":["joint_6_1"],"vikritiVitiated":["joint_6_2","joint_6_3","joint_6_4"],"agni":["joint_6_5"],"ama":["joint_6_6"],"koshta":["joint_6_7"],"rogaRogiBala":["joint_6_8"],"srotas":["joint_6_9","joint_6_10","joint_6_11"],"dushyaTissuesAffected":["joint_6_12","joint_6_13","joint_6_14","joint_6_15","joint_6_16","joint_6_17"],"nidanaEtiology":["joint_6_18","joint_6_19","joint_6_20","joint_6_21","joint_6_22"],"samprapti":["joint_6_23"],"nadiPariksha":["joint_6_24"],"jihvaNetraPariksha":["joint_6_25"],"sandhiShotha":["joint_6_26","joint_6_27","joint_6_28","joint_6_29"],"vedanaPain":["joint_6_30","joint_6_31","joint_6_32","joint_6_33","joint_6_34"],"vataSubtype":["joint_6_35","joint_6_36","joint_6_37","joint_6_38","joint_6_39"],"remarks":["joint_6_40"]},"section7":{"hBGDLResult":["joint_7_1"],"eSRMmHrResult":["joint_7_2"],"cRPMgLResult":["joint_7_3"],"rAFactorIUMLResult":["joint_7_4"],"antiCCPUMLResult":["joint_7_5"],"aNAResult":["joint_7_6"],"sUricAcidMgDLResult":["joint_7_7"],"sCalciumMgDLResult":["joint_7_8"],"sPhosphorusMgDLResult":["joint_7_9"],"aLPULResult":["joint_7_10"],"vitaminD25OHNgMLResult":["joint_7_11"],"hLAB27Result":["joint_7_12"],"imaging":["joint_7_13","joint_7_14","joint_7_15","joint_7_16","joint_7_17","joint_7_18"],"jointFluidAnalysis":["joint_7_19","joint_7_20","joint_7_21","joint_7_22","joint_7_23","joint_7_24"],"synovialBiopsyOther":["joint_7_25","joint_7_26","joint_7_27","joint_7_28"],"othersSpecify":["joint_7_29"],"radiologicalGrade":["joint_7_30"],"kLGradeIfOA":["joint_7_31"],"remarks":["joint_7_32"]},"section8":{"rogaDisease":["joint_8_1","joint_8_2","joint_8_3","joint_8_4","joint_8_5","joint_8_6","joint_8_7","joint_8_8"],"rogaNidana":["joint_8_9"],"upadrava":["joint_8_10"],"sampraptiGhataka":["joint_8_11"],"chikitsaSutra":["joint_8_12"],"provisionalDiagnosis":["joint_8_13","joint_8_14","joint_8_15","joint_8_16","joint_8_17","joint_8_18","joint_8_19","joint_8_20"],"etiology":["joint_8_21","joint_8_22","joint_8_23","joint_8_24","joint_8_25","joint_8_26"],"differentialDiagnosis":["joint_8_27"],"iCD10Code":["joint_8_28"],"remarks":["joint_8_29"]},"section9":{"shodhanaShamana":["joint_9_1","joint_9_2","joint_9_3","joint_9_4","joint_9_5","joint_9_6","joint_9_7","joint_9_8","joint_9_9","joint_9_10","joint_9_11","joint_9_12"],"internalMedicine":["joint_9_13"],"externalApplications":["joint_9_14"],"pathyaAharaDiet":["joint_9_15"],"apathyaAvoid":["joint_9_16"],"viharaLifestyle":["joint_9_17"],"pharmacotherapy":["joint_9_18"],"interventionProcedure":["joint_9_19","joint_9_20","joint_9_21","joint_9_22","joint_9_23","joint_9_24"],"physiotherapyPlan":["joint_9_25"],"activityModification":["joint_9_26"],"supportiveCare":["joint_9_27"],"dietaryAdvice":["joint_9_28"],"lifestyleAdvice":["joint_9_29"],"remarks":["joint_9_30"]},"section10":{"hotSwollenJointFeverSeptic":["joint_10_1","joint_10_2","joint_10_3","joint_10_4","joint_10_5","joint_10_6"],"plan":["joint_10_7"],"warningSignsExplained":["joint_10_8"],"followUpDate":["joint_10_9"],"diet":["joint_10_10"],"activity":["joint_10_11"],"nextInvestigations":["joint_10_12"],"referral":["joint_10_13"],"remarks":["joint_10_14"]}},"liver_disease":{"section1":{"chiefComplaints":["liver_1_1","liver_1_2","liver_1_3","liver_1_4","liver_1_5","liver_1_6","liver_1_7","liver_1_8","liver_1_9","liver_1_10","liver_1_11","liver_1_12","liver_1_13","liver_1_14","liver_1_15","liver_1_16"],"otherComplaints":["liver_1_17"],"durationDetails":["liver_1_18"],"remarks":["liver_1_19"]},"section2":{"hOPIHistoryOfPresentIllness":["liver_2_1"],"alcoholHistory":["liver_2_2"],"alcoholHistoryRemarks":["liver_2_3"],"bloodTransfusionHO":["liver_2_4"],"bloodTransfusionHORemarks":["liver_2_5"],"qtyDayDuration":["liver_2_6"],"drugHerbalHO":["liver_2_7"],"familyHOLiverDisease":["liver_2_8"],"remarks":["liver_2_9"]},"section3":{"findings":["liver_3_1","liver_3_2","liver_3_3","liver_3_4","liver_3_5","liver_3_6","liver_3_7","liver_3_8","liver_3_9","liver_3_10","liver_3_11","liver_3_12","liver_3_13","liver_3_14","liver_3_15","liver_3_16"],"remarks":["liver_3_17"]},"section4":{"inspection":["liver_4_1"],"liverSizeCmBelowCostalMargin":["liver_4_2"],"consistency":["liver_4_3"],"consistencyRemarks":["liver_4_4"],"surface":["liver_4_5"],"surfaceRemarks":["liver_4_6"],"tenderness":["liver_4_7"],"tendernessRemarks":["liver_4_8"],"edge":["liver_4_9"],"edgeRemarks":["liver_4_10"],"spleen":["liver_4_11"],"cmBelowLCM":["liver_4_12"],"liverSpanCm":["liver_4_13"],"shiftingDullness":["liver_4_14"],"shiftingDullnessRemarks":["liver_4_15"],"fluidThrill":["liver_4_16"],"fluidThrillRemarks":["liver_4_17"],"puddleSign":["liver_4_18"],"puddleSignRemarks":["liver_4_19"],"remarks":["liver_4_20"]},"section5":{"prakriti":["liver_5_1"],"vikritiVitiated":["liver_5_2","liver_5_3","liver_5_4"],"agni":["liver_5_5"],"ama":["liver_5_6"],"rogaRogiBala":["liver_5_7"],"koshta":["liver_5_8"],"srotas":["liver_5_9","liver_5_10","liver_5_11"],"dushyaTissuesAffected":["liver_5_12","liver_5_13","liver_5_14","liver_5_15","liver_5_16"],"nidanaEtiology":["liver_5_17","liver_5_18","liver_5_19","liver_5_20","liver_5_21"],"samprapti":["liver_5_22"],"nadiPariksha":["liver_5_23"],"jihvaNetraPariksha":["liver_5_24"],"malaMutra":["liver_5_25"],"remarks":["liver_5_26"]},"section6":{"hBGDLResult":["liver_6_1"],"tBilirubinResult":["liver_6_2"],"dBilirubinResult":["liver_6_3"],"sGOTASTResult":["liver_6_4"],"sGPTALTResult":["liver_6_5"],"aLPResult":["liver_6_6"],"gGTResult":["liver_6_7"],"sAlbuminResult":["liver_6_8"],"pTINRResult":["liver_6_9"],"plateletsResult":["liver_6_10"],"creatinineResult":["liver_6_11"],"naKResult":["liver_6_12"],"naKResult2":["liver_6_13"],"viralMarkers":["liver_6_14","liver_6_15","liver_6_16","liver_6_17","liver_6_18","liver_6_19","liver_6_20","liver_6_21"],"imaging":["liver_6_22","liver_6_23","liver_6_24","liver_6_25","liver_6_26","liver_6_27"],"additional":["liver_6_28","liver_6_29","liver_6_30","liver_6_31","liver_6_32","liver_6_33"],"othersSpecify":["liver_6_34"],"childPughScore":["liver_6_35"],"mELDScore":["liver_6_36"],"remarks":["liver_6_37"]},"section7":{"rogaNidana":["liver_7_1"],"rogaDisease":["liver_7_2","liver_7_3","liver_7_4","liver_7_5"],"anyOtherDx":["liver_7_6"],"upadrava":["liver_7_7"],"sampraptiGhataka":["liver_7_8"],"chikitsaSutra":["liver_7_9"],"provisionalDiagnosis":["liver_7_10"],"differentialDiagnosis":["liver_7_11"],"etiology":["liver_7_12","liver_7_13","liver_7_14","liver_7_15","liver_7_16"],"stageGrade":["liver_7_17"],"iCDCode":["liver_7_18"],"remarks":["liver_7_19"]},"section8":{"shodhanaShamana":["liver_8_1","liver_8_2","liver_8_3","liver_8_4","liver_8_5","liver_8_6"],"internalMedicine":["liver_8_7"],"externalApplications":["liver_8_8"],"pathyaAharaDiet":["liver_8_9"],"apathyaAvoid":["liver_8_10"],"viharaLifestyle":["liver_8_11"],"pharmacotherapy":["liver_8_12"],"interventionProcedure":["liver_8_13","liver_8_14","liver_8_15","liver_8_16"],"supportiveCare":["liver_8_17"],"dietaryAdvice":["liver_8_18"],"lifestyleAdvice":["liver_8_19"],"remarks":["liver_8_20"]},"section9":{"warningSignsExplained":["liver_9_1"],"followUpDate":["liver_9_2"],"diet":["liver_9_3"],"activity":["liver_9_4"],"nextInvestigations":["liver_9_5"],"referral":["liver_9_6"],"remarks":["liver_9_7"]}},"kidney_disease":{"section1":{"chiefComplaints":["kidney_1_1","kidney_1_2","kidney_1_3","kidney_1_4","kidney_1_5","kidney_1_6","kidney_1_7","kidney_1_8","kidney_1_9","kidney_1_10","kidney_1_11","kidney_1_12","kidney_1_13","kidney_1_14","kidney_1_15","kidney_1_16"],"otherComplaints":["kidney_1_17"],"durationDetails":["kidney_1_18"],"remarks":["kidney_1_19"]},"section2":{"hOPIHistoryOfPresentIllness":["kidney_2_1"],"hODiabetesMellitus":["kidney_2_2"],"hODiabetesMellitusRemarks":["kidney_2_3"],"hOHypertension":["kidney_2_4"],"hOHypertensionRemarks":["kidney_2_5"],"hOKidneyStones":["kidney_2_6"],"hOKidneyStonesRemarks":["kidney_2_7"],"diabetesDuration":["kidney_2_8"],"hypertensionDuration":["kidney_2_9"],"nSAIDNephrotoxicDrugs":["kidney_2_10"],"familyHORenalDisease":["kidney_2_11"],"hOUTIPyelonephritis":["kidney_2_12"],"remarks":["kidney_2_13"]},"section3":{"findings":["kidney_3_1","kidney_3_2","kidney_3_3","kidney_3_4","kidney_3_5","kidney_3_6","kidney_3_7","kidney_3_8","kidney_3_9","kidney_3_10","kidney_3_11","kidney_3_12","kidney_3_13","kidney_3_14","kidney_3_15","kidney_3_16"],"remarks":["kidney_3_17"]},"section4":{"loinAsymmetry":["kidney_4_1"],"loinAsymmetryRemarks":["kidney_4_2"],"visibleMass":["kidney_4_3"],"visibleMassRemarks":["kidney_4_4"],"scars":["kidney_4_5"],"rightKidney":["kidney_4_6"],"rightKidneySizeCm":["kidney_4_7"],"leftKidney":["kidney_4_8"],"leftKidneySizeCm":["kidney_4_9"],"tenderness":["kidney_4_10"],"tendernessRemarks":["kidney_4_11"],"renalAngleTendernessRight":["kidney_4_12"],"renalAngleTendernessRightRemarks":["kidney_4_13"],"renalAngleTendernessLeft":["kidney_4_14"],"renalAngleTendernessLeftRemarks":["kidney_4_15"],"cVATenderness":["kidney_4_16"],"cVATendernessRemarks":["kidney_4_17"],"bladder":["kidney_4_18"],"bladderRemarks":["kidney_4_19"],"suprapubicTenderness":["kidney_4_20"],"suprapubicTendernessRemarks":["kidney_4_21"],"murphySPunchSign":["kidney_4_22"],"murphySPunchSignRemarks":["kidney_4_23"],"ballottement":["kidney_4_24"],"ballottementRemarks":["kidney_4_25"],"remarks":["kidney_4_26"]},"section5":{"prakriti":["kidney_5_1"],"vikritiVitiated":["kidney_5_2","kidney_5_3","kidney_5_4"],"agni":["kidney_5_5"],"ama":["kidney_5_6"],"rogaRogiBala":["kidney_5_7"],"srotas":["kidney_5_8","kidney_5_9","kidney_5_10"],"dushyaTissuesAffected":["kidney_5_11","kidney_5_12","kidney_5_13","kidney_5_14","kidney_5_15","kidney_5_16"],"nidanaEtiology":["kidney_5_17","kidney_5_18","kidney_5_19","kidney_5_20","kidney_5_21"],"samprapti":["kidney_5_22"],"nadiPariksha":["kidney_5_23"],"jihvaNetraPariksha":["kidney_5_24"],"varnaColour":["kidney_5_25"],"pramanaQuantity":["kidney_5_26"],"vegaFrequency":["kidney_5_27"],"vegavidharanaHO":["kidney_5_28"],"remarks":["kidney_5_29"]},"section6":{"sCreatinineResult":["kidney_6_1"],"sUreaBUNResult":["kidney_6_2"],"sUreaBUNResult2":["kidney_6_3"],"eGFRMLMinResult":["kidney_6_4"],"sUricAcidResult":["kidney_6_5"],"sElectrolytesNaKResult":["kidney_6_6"],"sElectrolytesNaKResult2":["kidney_6_7"],"sCalciumResult":["kidney_6_8"],"sPhosphorusResult":["kidney_6_9"],"sAlbuminResult":["kidney_6_10"],"hBGDLResult":["kidney_6_11"],"fastingGlucoseResult":["kidney_6_12"],"hbA1cResult":["kidney_6_13"],"lipidProfileResult":["kidney_6_14"],"urineExamination":["kidney_6_15","kidney_6_16","kidney_6_17","kidney_6_18","kidney_6_19","kidney_6_20"],"imaging":["kidney_6_21","kidney_6_22","kidney_6_23","kidney_6_24","kidney_6_25","kidney_6_26"],"additionalSpecial":["kidney_6_27","kidney_6_28","kidney_6_29","kidney_6_30","kidney_6_31","kidney_6_32"],"cKDStage":["kidney_6_33"],"aKINKDIGO":["kidney_6_34"],"remarks":["kidney_6_35"]},"section7":{"rogaNidana":["kidney_7_1"],"rogaDisease":["kidney_7_2","kidney_7_3","kidney_7_4","kidney_7_5","kidney_7_6"],"upadrava":["kidney_7_7"],"sampraptiGhataka":["kidney_7_8"],"chikitsaSutra":["kidney_7_9"],"provisionalDiagnosis":["kidney_7_10"],"differentialDiagnosis":["kidney_7_11"],"etiology":["kidney_7_12","kidney_7_13","kidney_7_14","kidney_7_15","kidney_7_16"],"iCDCode":["kidney_7_17"],"remarks":["kidney_7_18"]},"section8":{"shodhanaShamana":["kidney_8_1","kidney_8_2","kidney_8_3","kidney_8_4","kidney_8_5","kidney_8_6"],"internalMedicine":["kidney_8_7"],"externalApplications":["kidney_8_8"],"pathyaAharaDiet":["kidney_8_9"],"apathyaAvoid":["kidney_8_10"],"viharaLifestyle":["kidney_8_11"],"pharmacotherapy":["kidney_8_12"],"interventionProcedure":["kidney_8_13","kidney_8_14","kidney_8_15","kidney_8_16"],"bPDMManagement":["kidney_8_17"],"fluidRestriction":["kidney_8_18"],"supportiveCare":["kidney_8_19"],"dietaryAdvice":["kidney_8_20"],"lifestyleAdvice":["kidney_8_21"],"remarks":["kidney_8_22"]},"section9":{"warningSignsExplained":["kidney_9_1"],"followUpDate":["kidney_9_2"],"diet":["kidney_9_3"],"activity":["kidney_9_4"],"nextInvestigations":["kidney_9_5"],"referral":["kidney_9_6"],"remarks":["kidney_9_7"]}},"cancer":{"section1":{"chiefComplaints":["cancer_1_1","cancer_1_2","cancer_1_3","cancer_1_4","cancer_1_5","cancer_1_6","cancer_1_7","cancer_1_8","cancer_1_9","cancer_1_10","cancer_1_11","cancer_1_12","cancer_1_13","cancer_1_14","cancer_1_15","cancer_1_16"],"otherComplaints":["cancer_1_17"],"lumpMassSite":["cancer_1_18"],"bleedingSite":["cancer_1_19"],"durationDetails":["cancer_1_20"],"remarks":["cancer_1_21"]},"section2":{"hOPIHistoryOfPresentIllness":["cancer_2_1"],"familyHOCancer":["cancer_2_2"],"familyHOCancerRemarks":["cancer_2_3"],"tobacco":["cancer_2_4"],"tobaccoRemarks":["cancer_2_5"],"alcohol":["cancer_2_6"],"alcoholRemarks":["cancer_2_7"],"relation":["cancer_2_8"],"type":["cancer_2_9"],"packYears":["cancer_2_10"],"qtyWeek":["cancer_2_11"],"occupationalExposure":["cancer_2_12"],"radiationHO":["cancer_2_13"],"radiationHORemarks":["cancer_2_14"],"hepatitisBCHIV":["cancer_2_15"],"hepatitisBCHIVRemarks":["cancer_2_16"],"hPVHPylori":["cancer_2_17"],"hPVHPyloriRemarks":["cancer_2_18"],"remarks":["cancer_2_19"]},"section3":{"site":["cancer_3_1"],"sizeLCm":["cancer_3_2"],"sizeWCm":["cancer_3_3"],"sizeHCm":["cancer_3_4"],"shape":["cancer_3_5"],"shapeRemarks":["cancer_3_6"],"surface":["cancer_3_7"],"surfaceRemarks":["cancer_3_8"],"skin":["cancer_3_9"],"skinRemarks":["cancer_3_10"],"consistency":["cancer_3_11"],"consistencyRemarks":["cancer_3_12"],"mobility":["cancer_3_13"],"mobilityRemarks":["cancer_3_14"],"tenderness":["cancer_3_15"],"tendernessRemarks":["cancer_3_16"],"temperature":["cancer_3_17"],"temperatureRemarks":["cancer_3_18"],"margins":["cancer_3_19"],"marginsRemarks":["cancer_3_20"],"regionalLN":["cancer_3_21"],"regionalLNRemarks":["cancer_3_22"],"distantMets":["cancer_3_23"],"distantMetsRemarks":["cancer_3_24"],"remarks":["cancer_3_25"]},"section4":{"prakriti":["cancer_4_1"],"vikritiVitiated":["cancer_4_2","cancer_4_3","cancer_4_4"],"agni":["cancer_4_5"],"ama":["cancer_4_6"],"rogaRogiBala":["cancer_4_7"],"srotas":["cancer_4_8","cancer_4_9","cancer_4_10","cancer_4_11"],"dushyaTissuesAffected":["cancer_4_12","cancer_4_13","cancer_4_14","cancer_4_15","cancer_4_16","cancer_4_17"],"nidanaEtiology":["cancer_4_18","cancer_4_19","cancer_4_20","cancer_4_21","cancer_4_22"],"samprapti":["cancer_4_23"],"nadiPariksha":["cancer_4_24"],"jihvaNetraPariksha":["cancer_4_25"],"granthaGuna":["cancer_4_26","cancer_4_27","cancer_4_28","cancer_4_29"],"vedanaPain":["cancer_4_30"],"ojasStatusTridoshaAgniStatus":["cancer_4_31"],"remarks":["cancer_4_32"]},"section5":{"biopsySite":["cancer_5_1"],"histology":["cancer_5_2"],"histologyOther":["cancer_5_3"],"grade":["cancer_5_4"],"cEAResult":["cancer_5_5"],"aFPResult":["cancer_5_6"],"cA199Result":["cancer_5_7"],"cA125Result":["cancer_5_8"],"cA153Result":["cancer_5_9"],"pSAResult":["cancer_5_10"],"hCGResult":["cancer_5_11"],"othersResult":["cancer_5_12"],"imaging":["cancer_5_13","cancer_5_14","cancer_5_15","cancer_5_16","cancer_5_17","cancer_5_18"],"molecularIHC":["cancer_5_19","cancer_5_20","cancer_5_21","cancer_5_22","cancer_5_23","cancer_5_24","cancer_5_25","cancer_5_26"],"othersSpecify":["cancer_5_27"],"t":["cancer_5_28"],"n":["cancer_5_29"],"m":["cancer_5_30"],"stage":["cancer_5_31"],"remarks":["cancer_5_32"]},"section6":{"shodhanaShamana":["cancer_6_1","cancer_6_2","cancer_6_3","cancer_6_4","cancer_6_5","cancer_6_6"],"internalMedicine":["cancer_6_7"],"externalApplications":["cancer_6_8"],"pathyaAharaDiet":["cancer_6_9"],"apathyaAvoid":["cancer_6_10"],"viharaLifestyle":["cancer_6_11"],"rasayanaImmunomodulators":["cancer_6_12"],"yogaMeditation":["cancer_6_13"],"treatmentModality":["cancer_6_14","cancer_6_15","cancer_6_16","cancer_6_17","cancer_6_18","cancer_6_19","cancer_6_20","cancer_6_21"],"regimenProtocol":["cancer_6_22"],"cycleNo":["cancer_6_23"],"supportiveCare":["cancer_6_24"],"painManagement":["cancer_6_25"],"nutritionalSupport":["cancer_6_26"],"remarks":["cancer_6_27"]},"section7":{"warningSignsExplained":["cancer_7_1"],"followUpDate":["cancer_7_2"],"diet":["cancer_7_3"],"activity":["cancer_7_4"],"nextInvestigations":["cancer_7_5"],"referral":["cancer_7_6"],"remarks":["cancer_7_7"]}},"skin_disease":{"section1":{"chiefComplaints":["skin_1_1","skin_1_2","skin_1_3","skin_1_4","skin_1_5","skin_1_6","skin_1_7","skin_1_8","skin_1_9","skin_1_10","skin_1_11","skin_1_12","skin_1_13","skin_1_14","skin_1_15","skin_1_16"],"otherComplaints":["skin_1_17"],"durationDetails":["skin_1_18"],"remarks":["skin_1_19"]},"section2":{"hOPIOnsetProgression":["skin_2_1"],"aggravatingFactors":["skin_2_2","skin_2_3","skin_2_4","skin_2_5","skin_2_6","skin_2_7"],"personalHOAtopy":["skin_2_8","skin_2_9","skin_2_10"],"systemicSymptoms":["skin_2_11","skin_2_12","skin_2_13"],"previousTreatment":["skin_2_14"],"drugAllergies":["skin_2_15"],"familyHOSkinDisease":["skin_2_16"],"occupationExposures":["skin_2_17"],"remarks":["skin_2_18"]},"section3":{"findings":["skin_3_1","skin_3_2","skin_3_3","skin_3_4","skin_3_5","skin_3_6","skin_3_7","skin_3_8","skin_3_9","skin_3_10","skin_3_11","skin_3_12","skin_3_13","skin_3_14","skin_3_15","skin_3_16"],"othersSpecify":["skin_3_17"],"remarks":["skin_3_18"]},"section4":{"primaryLesion":["skin_4_1","skin_4_2","skin_4_3","skin_4_4","skin_4_5","skin_4_6","skin_4_7","skin_4_8","skin_4_9","skin_4_10","skin_4_11","skin_4_12"],"secondaryLesion":["skin_4_13","skin_4_14","skin_4_15","skin_4_16","skin_4_17","skin_4_18","skin_4_19"],"distribution":["skin_4_20","skin_4_21","skin_4_22","skin_4_23","skin_4_24","skin_4_25","skin_4_26","skin_4_27","skin_4_28"],"sitesInvolved":["skin_4_29","skin_4_30","skin_4_31","skin_4_32","skin_4_33","skin_4_34","skin_4_35","skin_4_36","skin_4_37"],"configuration":["skin_4_38","skin_4_39","skin_4_40","skin_4_41","skin_4_42","skin_4_43","skin_4_44"],"colour":["skin_4_45","skin_4_46","skin_4_47","skin_4_48","skin_4_49","skin_4_50","skin_4_51"],"sizeLCm":["skin_4_52"],"sizeWCm":["skin_4_53"],"number":["skin_4_54"],"bSA":["skin_4_55"],"specialSigns":["skin_4_56","skin_4_57","skin_4_58","skin_4_59","skin_4_60","skin_4_61"],"dermoscopyFindings":["skin_4_62"],"hairExamination":["skin_4_63","skin_4_64","skin_4_65","skin_4_66","skin_4_67","skin_4_68"],"nailExamination":["skin_4_69","skin_4_70","skin_4_71","skin_4_72","skin_4_73","skin_4_74","skin_4_75"],"remarks":["skin_4_76"]},"section5":{"prakriti":["skin_5_1"],"vikritiVitiated":["skin_5_2","skin_5_3","skin_5_4"],"agni":["skin_5_5"],"ama":["skin_5_6"],"rogaRogiBala":["skin_5_7"],"srotas":["skin_5_8","skin_5_9","skin_5_10"],"dushyaTissuesAffected":["skin_5_11","skin_5_12","skin_5_13","skin_5_14","skin_5_15","skin_5_16"],"nidanaEtiology":["skin_5_17","skin_5_18","skin_5_19","skin_5_20","skin_5_21"],"samprapti":["skin_5_22"],"nadiPariksha":["skin_5_23"],"jihvaNetraPariksha":["skin_5_24"],"type":["skin_5_25","skin_5_26","skin_5_27","skin_5_28","skin_5_29","skin_5_30","skin_5_31","skin_5_32"],"twakPariksha":["skin_5_33","skin_5_34","skin_5_35","skin_5_36","skin_5_37","skin_5_38"],"remarks":["skin_5_39"]},"section6":{"cBCResult":["skin_6_1"],"eSRCRPResult":["skin_6_2"],"eSRCRPResult2":["skin_6_3"],"totalIgEResult":["skin_6_4"],"lFTResult":["skin_6_5"],"kFTResult":["skin_6_6"],"fastingGlucoseResult":["skin_6_7"],"tSHResult":["skin_6_8"],"vitaminDResult":["skin_6_9"],"vitaminB12Result":["skin_6_10"],"aNAIfIndicatedResult":["skin_6_11"],"microbiology":["skin_6_12","skin_6_13","skin_6_14","skin_6_15","skin_6_16","skin_6_17","skin_6_18","skin_6_19"],"allergyTesting":["skin_6_20","skin_6_21","skin_6_22","skin_6_23"],"histopathologyOther":["skin_6_24","skin_6_25","skin_6_26","skin_6_27"],"othersSpecify":["skin_6_28"],"severityScore":["skin_6_29"],"scoreValue":["skin_6_30"],"remarks":["skin_6_31"]},"section7":{"rogaNidana":["skin_7_1"],"rogaDisease":["skin_7_2","skin_7_3","skin_7_4","skin_7_5","skin_7_6","skin_7_7","skin_7_8","skin_7_9"],"other":["skin_7_10"],"kushthaType":["skin_7_11"],"upadrava":["skin_7_12"],"sampraptiGhataka":["skin_7_13"],"chikitsaSutra":["skin_7_14"],"provisionalDiagnosis":["skin_7_15"],"differentialDiagnosis":["skin_7_16"],"etiology":["skin_7_17","skin_7_18","skin_7_19","skin_7_20","skin_7_21"],"iCDCode":["skin_7_22"],"remarks":["skin_7_23"]},"section8":{"shodhanaShamana":["skin_8_1","skin_8_2","skin_8_3","skin_8_4","skin_8_5","skin_8_6","skin_8_7","skin_8_8","skin_8_9","skin_8_10"],"internalMedicine":["skin_8_11"],"externalApplications":["skin_8_12"],"pathyaAharaDiet":["skin_8_13"],"apathyaAvoid":["skin_8_14"],"viharaLifestyle":["skin_8_15"],"topical":["skin_8_16"],"systemic":["skin_8_17"],"procedures":["skin_8_18","skin_8_19","skin_8_20","skin_8_21","skin_8_22","skin_8_23"],"skinCareAdvice":["skin_8_24"],"sunProtection":["skin_8_25"],"remarks":["skin_8_26"]},"section9":{"warningSignsExplained":["skin_9_1"],"followUpDate":["skin_9_2"],"diet":["skin_9_3"],"activity":["skin_9_4"],"nextInvestigations":["skin_9_5"],"referral":["skin_9_6"],"remarks":["skin_9_7"]}}};
    function applyStructuredDisease(summary, type) {
        const form = document.getElementById('clinicalForm');
        const sections = summary.assessment;
        if (!sections || typeof sections !== 'object' || Array.isArray(sections)) throw new Error('Missing disease assessment');
        let count = 0;
        const skipped = [];
        const emit = el => {
            el.classList.add('ai-filled');
            el.closest('.chk')?.classList.add('ai-filled');
            el.dispatchEvent(new Event('input', { bubbles: true }));
            el.dispatchEvent(new Event('change', { bubbles: true }));
            count++;
        };
        for (const [section, fields] of Object.entries(diseaseMap[type])) {
            const pane = form.querySelector('#' + section);
            const data = sections[section];
            if (!pane || !data) continue;
            for (const [key, ids] of Object.entries(fields)) {
                const value = data[key];
                if (value == null || value === '' || (Array.isArray(value) && !value.length)) continue;
                const controls = ids.map(id => document.getElementById(id)).filter(el => el && pane.contains(el) && !el.disabled && !el.readOnly);
                if (!controls.length) { skipped.push(section + '.' + key); continue; }
                if (controls.every(el => el.type === 'checkbox')) {
                    if (controls.some(el => el.checked)) continue;
                    if (typeof value === 'boolean' && controls.length === 1) {
                        // False does not erase a doctor's existing selection.
                        if (value) { controls[0].checked = true; emit(controls[0]); }
                        continue;
                    }
                    const vals = (Array.isArray(value) ? value : [value]).map(normalize);
                    const matches = controls.filter(el => vals.includes(normalize(el.value)));
                    if (vals.some(v => !matches.some(el => normalize(el.value) === v)) || (matches.length > 1 && matches.some(el => el.hasAttribute('data-ds-exclusive') || /^(none|nil)$/i.test(el.value)))) { skipped.push(section + '.' + key); continue; }
                    matches.forEach(el => { el.checked = true; emit(el); });
                    continue;
                }
                if (controls.length !== 1) { skipped.push(section + '.' + key); continue; }
                const el = controls[0];
                // Handle range sliders separately
                if (el.type === 'range') {

                    // Preserve manually entered or previously populated values
                    if (
                        el.dataset.userEdited === 'true' ||
                        el.classList.contains('ai-filled') ||
                        window.HIIMS_SAVED_ASSESSMENT?.exists
                    ) {
                        continue;
                    }

                    const score = Number(value);

                    if (
                        !Number.isFinite(score) ||
                        score < Number(el.min) ||
                        score > Number(el.max)
                    ) {
                        skipped.push(section + '.' + key);
                        continue;
                    }

                    el.value = String(score);

                    emit(el);

                    continue;
                }
                if (el.value.trim()) continue;
                if (el.tagName === 'SELECT') {
                    const option = [...el.options].find(o => o.value && normalize(o.value) === normalize(value));
                    if (!option) { skipped.push(section + '.' + key); continue; }
                    el.value = option.value;
                } else {
                    el.value = text(value);
                    if (!el.value || !el.checkValidity()) { el.value = ''; skipped.push(section + '.' + key); continue; }
                }
                emit(el);
            }
        }
        const viralSection = sections[{joint_disease:'section7',cancer:'section5',liver_disease:'section6',kidney_disease:'section6',skin_disease:'section6'}[type]] || {};
        const flat = {};
        if (Array.isArray(viralSection.viral) && viralSection.viral.length) flat.viral = viralSection.viral;
        if (typeof viralSection.viralRemarks === 'string') flat.viralRemarks = viralSection.viralRemarks;
        if (type === 'joint_disease') {
            const pain = sections.section4 || {};
            for (const key of ['painSite','painScale','painLocationNotes']) if (pain[key] != null) flat[key] = pain[key];
            const markers = window.HiimsBodyMapping?.resolve(pain.painMapping, document.getElementById('gender')?.value) || [];
            if (markers.length) window.applyJatayuPainMapping?.(markers);
        }
        window.applyJatayuData(flat);
        // Recalculate after all AI fields have been populated
        if (type === 'joint_disease') {

            window.updateDAS28?.();

        }
        window.refreshClinicalProgress?.();
        const status = document.getElementById('aiStatus');
        if (status) status.textContent = count + ' disease controls suggested, plus applicable pain/viral fields. Review highlighted values.' + (skipped.length ? ' Unmatched fields: ' + skipped.join(', ') : '');
        return window.getJatayuData();
    }

    function apply(result) {
        const summary = typeof result.summary === 'string' ? JSON.parse(result.summary) : result.summary;
        if (!summary || typeof summary !== 'object' || Array.isArray(summary)) throw new Error('Invalid summary');
        const type = document.querySelector('#clinicalForm [name="iaf_form"]')?.value;
        if (!type || (type !== 'general' && !diseaseMap[type])) throw new Error('Invalid current assessment type');
        if ((result.responseType || 'general') !== type) throw new Error('Jatayu response type does not match current form');
        if (type !== 'general') return applyStructuredDisease(summary, type);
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

