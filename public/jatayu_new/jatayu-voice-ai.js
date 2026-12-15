// https://advanced-core-api-2-843489190437.asia-south1.run.app?
import { AppConfig, DEV_MODE, logger } from "./config.js";
logger("===  jatayu-voice-ai.js loaded ===");
logger("Application is running in DEV_MODE:", DEV_MODE);

const AUTH_BASE_URL = "https://jeenasikho-auth-pvrrcvbtkq-el.a.run.app";
// const AUTH_BASE_URL = "http://127.0.0.1:8001";
// const SUMMARIZATION_BASE_URL = "https://advanced-core-api-pvrrcvbtkq-el.a.run.app";

const SUMMARIZATION_BASE_URL = window.HIIMS_JATAYU.summaryUrl;


// const SUMMARIZATION_BASE_URL = "https://advanced-core-api-pvrrcvbtkq-el.a.run.app";

// const SUMMARIZATION_BASE_URL = "https://core-user-data-695153035299.asia-south1.run.app";

const REFRESH_TOKEN_API = "https://jeenasikho-auth-pvrrcvbtkq-el.a.run.app/refreshtoken";
// const REFRESH_TOKEN_API = "http://127.0.0.1:8001/refreshtoken";

const HELPER_API_URL = "https://jeenasikho-helper-service-pvrrcvbtkq-el.a.run.app";

// const HELPER_API_URL = "http://127.0.0.1:8002";

const TOKEN_REFRESH_INTERVAL = 50 * 60 * 1000;

const loginForm = document.getElementById("loginForm");
const loginFormElement = document.getElementById("loginFormElement");
const app = document.getElementById("app");
const recordCancelButton = document.getElementById("recordCancelButton");
const pauseResumeButton = document.getElementById("pauseResumeButton");
const processButton = document.getElementById("processButton");
const recordingStatus = document.getElementById("recordingStatus");
const resultsDiv = document.getElementById("results");
const resultContent = document.getElementById("resultContent");
const allRecordingsDiv = document.getElementById("allRecordings");
const timerSpan = document.getElementById("timer");
const tickIcon = document.getElementById("tickIcon");
const loaderIcon = document.getElementById("loaderIcon");
const mergePatientSummaryButton = document.getElementById(
    "mergePatientSummaryButton",
);
let currentAudio = null;
let currentPlayButton = null;
let mediaStream = null;
let audioContext = null;
let processorNode = null;
let audioData = [];
let sampleRate = null;
let uniqueUserId = "";
let chunkStartTime = 0;
let pendingChunkNumber = 0;
const CHUNK_DURATION_SECONDS = 10;
// Chunks upload across this many concurrent promise chains ("lanes"), round-
// robin by chunk_number, instead of one strictly-sequential queue. This is a
// browser-connection-budget choice, not tied to any backend batching cadence
// -- the server keys/sorts chunks by chunk_number regardless of arrival
// order or which lane carried them.
const CHUNK_UPLOAD_LANES = 3;
let chunkUploadLanes = Array.from({ length: CHUNK_UPLOAD_LANES }, () => Promise.resolve());
let recordingName = "";
let selectedLanguage = "auto";

let isRecording = false;
let isPaused = false;
let timerInterval;
let secondsElapsed = 0;
let stopReason = "cancel";
let audioName;
let currentPatientId = null;
let notificationTimeout;
let refreshTokenTimeout = null;
let patientCheckInterval = null;
let recordingsSummaryMap = {};
let rawRecordingsData = null;
window.IS_WIDGET_ALLOWED = false;

// global variable at the top with other variables
let isLanguageSavedAsDefault = false;

const languageGroups = [
    {
        label: "Indian Languages",
        items: [
            { value: "Bengali", label: "Bengali" },
            { value: "Kannada", label: "Kannada" },
            { value: "Malayalam", label: "Malayalam" },
            { value: "Telugu", label: "Telugu" },
            { value: "Gujarati", label: "Gujarati" },
            { value: "Marathi", label: "Marathi" },
            { value: "Punjabi", label: "Punjabi" },
            { value: "Tamil", label: "Tamil" },
            { value: "Hindi", label: "Hindi" },
            { value: "English (India)", label: "English (India)" },
            { value: "Urdu", label: "Urdu" },
        ],
    },
    {
        label: "Other Languages",
        items: [
            { value: "English", label: "English" },
            { value: "Arabic", label: "Arabic" },
            { value: "Burmese", label: "Burmese" },
        ],
    },
];

// let fields = [
//   "Complaints",
//   "Allergic_To",
//   "Past_Medical_History",
//   "Family_History",
//   "Personal_History",
//   "Systemic Examination",
//   "Provisional_Diagnosis",
//   "General_Examination",
//   "Medical_Advice",
//   "Investigation Advice",
//   "Instruction/Precaution",
// ];

// let fields = [
//   "allergies",
//   "chiefComplaint",
//   "examination",
//   "diagnosis",
//   "history",
//   "familyHistory",
//   "instructions",
//   "pharmacy",
//   "service",
//   "procedures",
//   "followUp",
// ];
let fields = [];

// Fallback schema from Final_Jeena_Sikho_Json_V2.json
const FALLBACK_SCHEMA = {
    "metadata": {
        "visitId": "string (UUID)",
        "visitType": "string enum: first/follow-up/other",
        "timestamp": "ISO 8601 datetime",
        "timezone": "string (optional, e.g., 'Asia/Kolkata')",
        "provider": "object or string (backward compatible) { doctorName: string, doctorId: string (optional) }",
        "language": "string (e.g., 'en', 'hi')",
        "source": "string (e.g., 'VoiceDocAI', 'manual', 'integration')",
        "version": "string (schema version)",
        "transcriptKey": "string (reference to original voice transcript, optional)"
    },
    "doctorInfo": {
        "emailID": "string (min 10 chars, max 2000 chars)",
        "doctorID": "string (max 300 chars)",
        "firstName": "string (min 1 chars, max 2000 chars)",
        "lastName": "string (min 1 chars, max 2000 chars)",
        "clinicName": "string (min 1 chars, max 2000 chars)",
        "clinicLocation": "string (min 1 chars, max 2000 chars)",
        "doctorSpecialization": "string (min 1 chars, max 2000 chars)",
        "clinicPincode": "string (max 10 chars)",
        "remarks": "string (additional notes, max 500 chars)"
    },
    "patientInfo": {
        "patientID": "string (min 10 chars, max 2000 chars)",
        "branchId": "string (max 100 chars)",
        "firstName": "string (min 1 chars, max 2000 chars)",
        "lastName": "string (min 1 chars, max 2000 chars)",
        "gender": "enum: ['Male', 'Female', 'Other']",
        "age": "number (years)",
        "language": "string (max 200 chars)",
        "remarks": "string (additional notes, max 500 chars)"
    },
    "patientPresentation": {
        "chiefComplaint": {
            "type": "array",
            "items": {
                "complaint": "string (each complaint text, max 500 chars)",
                "confidence": "number (0-1, optional, per-complaint VoiceDocAI extraction confidence)"
            }
        },
        "symptoms": "array of string (each symptom, max 500 chars)",
        "hpi": "array of string (each event/point in history, max 500 chars)",
        "socialHistory": "array of string (each item: occupation, lifestyle, habits, max 500 chars)",
        "pastMedicalHistory": "array of string (each previous condition, max 500 chars)",
        "familyHistory": "array of string (each hereditary condition, max 500 chars)",
        "remarks": "string (additional notes, max 1000 chars)"
    },
    "medications": {
        "currentMedication": "enum: ['YES', 'NO', ''] - default empty string if not mentioned",
        "doctorNotes": "string (remarks on current medications, max 1000 chars)",
        "surgeryHistory": "string (previous hospitalizations, max 1000 chars)",
        "currentMedicines": {
            "type": "array",
            "items": {
                "medicineName": "string",
                "medicineDosage": "string (e.g., '500mg')",
                "medicineFrequency": "string (e.g., 'Twice daily')",
                "medicineTiming": "string (e.g., 'Morning and Evening')",
                "medicineDuration": "string (e.g., '7 days')",
                "remarks": "string (notes specific to this medicine, max 500 chars)",
                "stamp": {
                    "Std_Code": "string (standard code, e.g., NRCeS drug code)",
                    "Std_Name": "string (standard medicine name)"
                }
            }
        }
    },
    "systemicReview": {
        "diabetes": {
            "status": "enum: ['YES', 'NO', ''] - default empty string if not mentioned",
            "yearsIfDiabetic": "number (years, if applicable), or empty string '' if not mentioned",
            "notes": "string (type, medication, HbA1c, max 500 chars)"
        },
        "bloodPressure": {
            "status": "enum: ['High BP', 'Low BP', 'No', ''] - default empty string if not mentioned",
            "remarks": "string (max 500 chars)"
        },
        "thyroid": {
            "status": "enum: ['Hypothyroid', 'Hyperthyroid', 'No', ''] - default empty string if not mentioned",
            "remarks": "string (max 500 chars)"
        },
        "allergy": {
            "types": {
                "type": "array",
                "items": {
                    "type": "enum: ['Food', 'Drug', 'other', 'Nil']",
                    "stamp": {
                        "Std_Code": "string (standard code, e.g., ICD-10 for allergy)",
                        "Std_Name": "string (standard name)"
                    }
                }
            },
            "details": "string (describe allergic reactions, max 500 chars)"
        }
    },
    "specializedHistory": {
        "gynaecHistory": {
            "cycle": "enum: ['Regular', 'Irregular']",
            "flow": "enum: ['Normal', 'Heavy', 'Scanty']",
            "pain": "string (max 500 chars)",
            "discharge": "string (max 500 chars)",
            "pregnancy": "string (G_P_A_L format, max 100 chars)",
            "miscarriage": "string (max 500 chars)",
            "remarks": "string (additional notes, max 500 chars)"
        },
        "mentalHealth": {
            "symptoms": "array of enum: ['Anxiety', 'Depression', 'Sleep Issues', 'Stress']",
            "anxietyDetails": "string (details for Anxiety symptom, max 500 chars)",
            "depressionDetails": "string (details for Depression symptom, max 500 chars)",
            "sleepDetails": "string (details for Sleep Issues symptom, max 500 chars)",
            "stressLevel": "enum: ['Mild', 'Moderate', 'Severe', 'None']",
            "doctorNotes": "string (max 500 chars)"
        },
        "systemicNotes": {
            "gastro": {
                "symptoms": "array of enum: ['Acidity', 'GERD', 'Gas', 'Abdominal Pain', 'Constipation', 'Loose Stool', 'Nausea', 'Nil']",
                "remarks": "string (max 500 chars)"
            },
            "respiratory": {
                "symptoms": "array of enum: ['SOB', 'Cough', 'Fever', 'Asthma', 'Wheeze', 'Nil', 'Others']",
                "remarks": "string (max 500 chars)"
            },
            "cardiac": {
                "symptoms": "array of enum: ['Chest Pain', 'Palpitations', 'Sweating', 'Dizziness', 'Nil', 'Others']",
                "remarks": "string (max 500 chars)"
            },
            "nervous": {
                "symptoms": "array of enum: ['Headache', 'Sensory Loss', 'Weakness', 'Nil', 'Others']",
                "remarks": "string (max 500 chars)"
            },
            "urinary": {
                "symptoms": "array of enum: ['Burning', 'Frequency', 'Blood', 'Low Output', 'Edema', 'Stones', 'None', 'Others']",
                "remarks": "string (max 500 chars)"
            }
        }
    },
    "physicalExamination": {
        "balanceMobility": {
            "sitting": "enum: ['Normal', 'Abnormal']",
            "standing": "enum: ['Normal', 'Abnormal']",
            "walking": "enum: ['Normal', 'Abnormal']",
            "remarks": "string (max 500 chars)"
        },
        "pain": {
            "site": "string (location of pain), or empty string '' if not mentioned",
            "scale": "number (0-10, where 10 is worst possible pain), or empty string '' if not mentioned",
            "characteristics": "array of enum: ['Pain', 'Tenderness', 'Swelling', 'Numbness']",
            "locationNotes": "string (describe pain characteristics, max 1000 chars)",
            "remarks": "string (additional pain remarks, max 500 chars)"
        },
        "painMapping": {
            "type": "array",
            "items": {
                "id": "string (unique mark ID)",
                "view": "enum: ['front', 'back']",
                "markerType": "enum: ['pain', 'tenderness', 'swelling', 'numbness']",
                "bodyZone": "enum: ['left-upper', 'left-middle', 'left-lower', 'right-upper', 'right-middle', 'right-lower', 'center-upper', 'center-lower']",
                "bodyHalf": "enum: ['left', 'right', 'center']",
                "bodyVertical": "enum: ['upper', 'middle', 'lower']",
                "xPercent": "number (0-100, percentage across body width)",
                "yPercent": "number (0-100, percentage down body height)",
                "bilateralSymmetry": "boolean (true if same mark appears on opposite side)",
                "notes": "string (optional description, max 200 chars)"
            }
        },
        "asthaVidhaPariksha": {
            "tongue": "string (Jihwa observations, max 500 chars)",
            "pulse": "string (Nadi characteristics, max 500 chars)",
            "eyes": "string (Drishthi observations, max 500 chars)",
            "nails": "string (Nakha observations, max 500 chars)",
            "vataNotes": "string (Vata assessment notes, max 500 chars)",
            "pittaNotes": "string (Pitta assessment notes, max 500 chars)",
            "kaphaNotes": "string (Kapha assessment notes, max 500 chars)",
            "overallPrakriti": "string (constitutional type assessment, max 1000 chars)",
            "remarks": "string (additional examination notes, max 500 chars)"
        }
    },
    "investigations": {
        "radiology": {
            "findings": "array of enum: ['X-Ray', 'MRI', 'Ultrasound', 'Nil']",
            "remarks": "string (findings and observations, max 1000 chars)"
        },
        "laboratory": {
            "tests": "array of enum: ['Blood', 'Urine', 'Culture', 'Nil']",
            "testsPrescribed": "string (e.g., 'CBC, LFT, RFT, HbA1c', max 500 chars)",
            "remarks": "string (lab result notes, max 500 chars)"
        },
        "diagnosis": {
            "provisional": "string (working diagnosis, max 500 chars)",
            "provisionalConfidence": "number (0-1, optional, VoiceDocAI extraction confidence)",
            "final": "string (confirmed diagnosis after investigations, max 500 chars)",
            "finalConfidence": "number (0-1, optional, VoiceDocAI extraction confidence)",
            "remarks": "string (additional diagnostic notes, max 500 chars)",
            "stamp": {
                "Std_Code": "string (standard code, e.g., ICD-10 diagnosis code)",
                "Std_Name": "string (standard diagnosis name)"
            }
        }
    },
    "treatmentPlan": {
        "patientEducation": "string (education and advice, max 1000 chars)",
        "prescribedMedicines": {
            "type": "array",
            "items": {
                "medicineName": "string",
                "medicineDosage": "string",
                "medicineFrequency": "string",
                "medicineTiming": "string",
                "medicineDuration": "string",
                "remarks": "string (notes specific to this medicine, max 500 chars)",
                "confidence": "number (0-1, optional, VoiceDocAI extraction confidence)",
                "stamp": {
                    "Std_Code": "string (standard code, e.g., NRCeS drug code)",
                    "Std_Name": "string (standard medicine name)"
                }
            }
        },
        "diet": "string (dietary recommendations, max 1000 chars)",
        "lifestyle": "string (lifestyle modifications, max 1000 chars)",
        "yogaPranayama": "string (yoga and breathing exercises, max 1000 chars)",
        "treatmentNotes": "string (additional notes, max 1000 chars)"
    },
    "progressMonitoring": {
        "visitNumber": "number (current visit count, e.g., 0, 1, 2, 3...) - defaults to 0 if not mentioned",
        "followUpRequired": "enum: ['YES', 'NO', ''] - default empty string if not mentioned",
        "followUpDate": "string (ISO 8601, optional)",
        "progressNotes": "string (max 1000 chars)",
        "comparisonWithPreviousVisit": "string (max 1000 chars)",
        "overallImprovement": "enum: ['Improved', 'Stable', 'Worsened', 'First Visit', ''] - default empty string if not mentioned"
    }
};

// Load schema and extract fields from Final_Jeena_Sikho_Json_V2.json
async function loadSchemaFields() {
    try {
        // const response = await fetch("./Final_Jeena_Sikho_Json_V2.json");
        const response = await fetch(
            new URL(
                "./Final_Jeena_Sikho_Json_V2.json",
                import.meta.url
            )
        );
        if (!response.ok) {
            throw new Error(`Failed to load schema: ${response.status}`);
        }
        const schema = await response.json();
        fields = Object.keys(schema).filter(key => key !== "progressTracking");
        logger("Schema fields loaded from Final_Jeena_Sikho_Json_V2.json:", fields);
        return fields;
    } catch (error) {
        console.error("Error loading schema fields:", error);
        // Fallback to embedded schema from Final_Jeena_Sikho_Json_V2.json
        fields = Object.keys(FALLBACK_SCHEMA).filter(key => key !== "progressTracking");
        logger("Using fallback schema fields from embedded FALLBACK_SCHEMA:", fields);
        return fields;
    }
}

// Load schema on page load
loadSchemaFields();

function getApiLanguage() {
    return selectedLanguage && selectedLanguage.trim() !== ""
        ? selectedLanguage
        : "auto";
}

function enableWidget(shouldEnable = true) {
    // Explicit gate – widget depends ONLY on this parameter
    if (!shouldEnable) {
        console.log("Widget enable called with shouldEnable=false, skipping.");
        return;
    }

    console.log(
        "%c--- Running enableWidget() ---",
        "color: blue; font-weight: bold;",
    );

    const draggableWidget = document.getElementById("draggableWidget");
    if (draggableWidget) {
        console.log(
            "✅ SUCCESS: Found the draggableWidget element in the HTML.",
            draggableWidget,
        );
    } else {
        console.error(
            "❌ CRITICAL ERROR: Could not find the draggableWidget element! " +
            "The script might be running before the HTML has loaded. " +
            "Make sure your <script> tag has the 'defer' attribute.(1)",
        );
        return;
    }

    if (!app) console.warn("🔍 WARNING: The 'app' element variable is null.");
    if (!loginForm)
        console.warn("🔍 WARNING: The 'loginForm' element variable is null.");

    logger("Enabling widget and showing app.");
    window.isWidgetDisabled = false;

    // Enable widget UI
    draggableWidget.classList.remove("widget-disabled");
    console.log(
        "Attempted to remove 'widget-disabled' class. Current classes:",
        draggableWidget.className,
    );

    // Show app
    if (app) {
        app.style.display = "block";
        app.classList.add("logged-in");
    }

    // Hide login
    if (loginForm) {
        loginForm.style.display = "none";
    }

    // Show iframe (needs to be removed)
    const dataFrame = document.getElementById("dataFrame");
    if (dataFrame) {
        dataFrame.classList.add("show");
    }

    // Recorder initial state
    if (recordCancelButton) recordCancelButton.disabled = false;
    if (pauseResumeButton) pauseResumeButton.disabled = true;
    if (processButton) processButton.disabled = true;

    if (recordingStatus) {
        recordingStatus.textContent = "Ready to record";
        recordingStatus.style.color = "";
    }

    console.log(
        "%c--- Finished enableWidget() ---",
        "color: blue; font-weight: bold;",
    );
}

function disableWidget() {
    console.log("❌ Widget disabled (2)");

    window.IS_WIDGET_ALLOWED = false;
    window.isWidgetDisabled = true;

    const draggableWidget = document.getElementById("draggableWidget");
    if (draggableWidget) {
        draggableWidget.classList.add("widget-disabled");
    }

    if (app) app.style.display = "none";
    if (loginForm) loginForm.style.display = "block";

    const dataFrame = document.getElementById("dataFrame");
    if (dataFrame) dataFrame.classList.remove("show");
}

function updateMergeButtonState() {
    if (mergePatientSummaryButton) {
        const hasPatientId = !!currentPatientId && currentPatientId.trim() !== "";
        mergePatientSummaryButton.disabled = !hasPatientId;
        logger("Merge button updated - Patient ID present:", hasPatientId);
    }
}

document.addEventListener("DOMContentLoaded", async () => {

    disableWidget();

    const config = window.HIIMS_JATAYU;

    if (
        !config ||
        !config.enabled ||
        !config.auth ||
        !config.auth.token ||
        !config.patient ||
        !config.patient.identifier
    ) {
        return;
    }

    try {

        sessionStorage.setItem(
            "userData",
            JSON.stringify(config.auth)
        );

        sessionStorage.setItem(
            AppConfig.IDENTIFIER_KEY,
            config.patient.identifier
        );

        currentPatientId = config.patient.identifier;

        updateMergeButtonState();

        if (isTokenExpiringSoon(config.auth.token)) {

            const token = await refreshAccessToken();

            if (!token) {
                throw new Error("Jatayu session expired");
            }
        }

        const userLanguage = await fetchLanguageFromAPI();

        selectedLanguage = userLanguage || "auto";

        isLanguageSavedAsDefault = !!userLanguage;

        window.IS_WIDGET_ALLOWED = true;

        enableWidget(true);

        startTokenRefreshTimer();

        logger("HIIMS Jatayu widget initialized");

    } catch (error) {

        console.error("Jatayu initialization failed");

        disableWidget();

        showNotification(
            "Voice AI unavailable. Continue manually."
        );
    }
});

window.addEventListener("error", function (event) {
    console.error(
        "Global error:",
        event.error || event.message,
        "at",
        event.filename,
        "line",
        event.lineno,
    );
});

// Global unhandled promise rejection handler
window.addEventListener("unhandledrejection", function (event) {
    console.error("Unhandled promise rejection:", event.reason);
    event.preventDefault();
});

async function refreshAccessToken() {
    const userData = JSON.parse(sessionStorage.getItem("userData") || "{}");
    const currentRefreshToken = userData.refreshToken;
    if (!currentRefreshToken) {
        console.error("No refresh token available (4)");
        handleLogout();
        return null;
    }
    try {
        const response = await fetch(REFRESH_TOKEN_API, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
            },
            body: JSON.stringify({ refreshtoken: currentRefreshToken }),
        });
        if (!response.ok) {
            throw new Error("Failed to refresh token (5)");
        }
        const data = await response.json();
        if (data.id_token) {
            // id_token
            const updatedUserData = {
                ...userData,
                token: data.id_token,
            };
            sessionStorage.setItem("userData", JSON.stringify(updatedUserData));
            startTokenRefreshTimer();
            return data.id_token;
        }
        return null;
    } catch (error) {
        console.error("Error refreshing token: (6)", error);
        handleLogout();
        return null;
    }
}

function showNotification(message, duration = 4000) {
    const popup = document.getElementById("notificationPopup");
    const messageEl = document.getElementById("notificationMessage");

    if (!popup || !messageEl) {
        console.warn("Notification elements not found. Falling back to alert.");
        alert(message);
        return;
    }

    // If a notification is already showing, clear its timeout to reset the timer
    clearTimeout(notificationTimeout);

    // Set the message and show the popup
    messageEl.textContent = message;
    popup.classList.add("show");

    // Set a timer to hide the popup after the specified duration
    notificationTimeout = setTimeout(() => {
        popup.classList.remove("show");
    }, duration);
}

function startTokenRefreshTimer() {
    // Clear any existing timeout so pause/resume or repeated logins never stack
    // more than one pending refresh — this stays a single scheduled timeout,
    // not an interval/poll, so it adds no ongoing background load.
    if (refreshTokenTimeout) {
        clearTimeout(refreshTokenTimeout);
    }

    refreshTokenTimeout = setTimeout(async () => {
        const newToken = await refreshAccessToken();
        if (!newToken) {
            handleLogout();
        }
    }, TOKEN_REFRESH_INTERVAL);
}

// Encode audio to WAV format
function encodeWAV(samples, sampleRate) {
    const buffer = new ArrayBuffer(44 + samples.length * 2);
    const view = new DataView(buffer);

    writeString(view, 0, "RIFF");
    view.setUint32(4, 36 + samples.length * 2, true);
    writeString(view, 8, "WAVE");
    writeString(view, 12, "fmt ");
    view.setUint32(16, 16, true);
    view.setUint16(20, 1, true);
    view.setUint16(22, 1, true);
    view.setUint32(24, sampleRate, true);
    view.setUint32(28, sampleRate * 2, true);
    view.setUint16(32, 2, true);
    view.setUint16(34, 16, true);
    writeString(view, 36, "data");
    view.setUint32(40, samples.length * 2, true);
    floatTo16BitPCM(view, 44, samples);

    return new Blob([view], { type: "audio/wav" });
}

function floatTo16BitPCM(output, offset, input) {
    for (let i = 0; i < input.length; i++, offset += 2) {
        const s = Math.max(-1, Math.min(1, input[i]));
        output.setInt16(offset, s < 0 ? s * 0x8000 : s * 0x7fff, true);
    }
}

function writeString(view, offset, str) {
    for (let i = 0; i < str.length; i++) {
        view.setUint8(offset + i, str.charCodeAt(i));
    }
}

// ---------------------------------------------------------------------------
// CHAPTER 1: Chunk Durability (IndexedDB) + Async Recovery (chunk-audit-async)
// ---------------------------------------------------------------------------
//
// ARCHITECTURE PATTERN: Write-Ahead Logging (WAL)
//
// Every chunk goes through this flow:
//   1. Audio samples collected in memory (audioData array)
//   2. Encode to WAV format (buildWavBlobFromSamples)
//   3. ✓ WRITE-AHEAD: Save to IndexedDB BEFORE network attempt
//   4. ✗ Network upload attempt (postChunkBlob)
//   5. On success: Delete from IndexedDB ✓
//   6. On failure: Chunk stays in IndexedDB, automatic retry
//
// KEY INSIGHT: If network fails (no internet, timeout, etc):
//   - IndexedDB write succeeded → chunk is safe on disk
//   - Network upload failed → exception thrown
//   - chunk-audit-async discovers the chunk every 7 seconds
//   - Retries automatically without blocking UI
//   - When user hits "Process", drainPendingChunksBeforeEndStream() tries 3 more times
//   - Server also deduplicates via idempotent check (chunk_number)
//
// FAILURE RESILIENCE:
//   • Network disconnection → chunk-audit-async retries every 7s
//   • Browser crash → IndexedDB survives, next session can recover
//   • Page reload → Different session ID, but old chunks orphaned (see future enhancements)
//   • API failure (Gemini) → chunk stays in IndexedDB, frontend retries, backend dedupes
//
// BACKEND DEDUPLICATION:
//   • Server stores chunks in memory index keyed by chunk_number
//   • Idempotent check: if chunk #5 arrives twice, second is cached response
//   • So even if frontend retries, no double-billing or duplicate text
// ---------------------------------------------------------------------------
const CHUNK_QUEUE_DB_NAME = "jatayu_chunk_queue";
const CHUNK_QUEUE_STORE = "pending_chunks";

/**
 * ============================================================================
 * FUNCTION: openChunkQueueDb
 * ============================================================================
 * PURPOSE: Open (or create) the IndexedDB database for persisting chunks
 * WHEN CALLED: Every time we need to read/write pending chunks
 * HOW IT WORKS:
 *   1. First call: Creates database "jatayu_chunk_queue" with version 1
 *   2. onupgradeneeded: Fires only on first open or version change
 *   3. Creates "pending_chunks" object store with "id" as primary key
 *   4. Creates "sessionId" index for fast session-based queries
 * WHY IndexedDB:
 *   - Persistent: Survives browser close, page refresh, power loss
 *   - Async: Non-blocking, separate thread
 *   - Large storage: Can hold hundreds of MB unlike sessionStorage (5-10MB)
 * ============================================================================
 */
function openChunkQueueDb() {
    return new Promise((resolve, reject) => {
        const request = indexedDB.open(CHUNK_QUEUE_DB_NAME, 1);
        request.onupgradeneeded = () => {
            const db = request.result;
            if (!db.objectStoreNames.contains(CHUNK_QUEUE_STORE)) {
                const store = db.createObjectStore(CHUNK_QUEUE_STORE, { keyPath: "id" });
                store.createIndex("sessionId", "sessionId", { unique: false });
            }
        };
        request.onsuccess = () => resolve(request.result);
        request.onerror = () => reject(request.error);
    });
}

/**
 * ============================================================================
 * FUNCTION: savePendingChunk (WRITE-AHEAD PATTERN)
 * ============================================================================
 * PURPOSE: Persist chunk to IndexedDB BEFORE attempting network upload
 * WHEN CALLED: From enqueueChunkUpload() at line 924
 * CRITICAL: This is the FIRST step, BEFORE postChunkBlob() network call
 *
 * WHAT'S SAVED (record object):
 *   {
 *     id: "sessionId_chunkNumber",        // Primary key: "abc-123_5"
 *     sessionId: "abc-123",               // Session identifier
 *     recordingName: "recording-xyz",     // Recording identifier
 *     chunkNumber: 5,                     // Sequence (0, 1, 2, 3...)
 *     language: "en",                     // Language hint
 *     blob: Blob,                         // Binary WAV audio data
 *     createdAt: 1721472428123           // Timestamp
 *   }
 *
 * FAILURE HANDLING:
 *   - If savePendingChunk fails → log error but continue (line 925)
 *   - Still attempt network upload anyway
 *   - Chunk may be lost, but better than blocking the user
 *
 * SUCCESS FLOW:
 *   - savePendingChunk succeeds ✓
 *   - postChunkBlob succeeds ✓ → call deletePendingChunk() (line 819)
 *   - postChunkBlob fails ✗ → chunk stays in IndexedDB
 *     → chunk-audit-async will retry every 7 seconds
 *
 * KEY CONTRACT: Only delete after upload succeeds!
 *   Never delete BEFORE network call
 *   Never delete if upload fails
 * ============================================================================
 */
async function savePendingChunk(record) {
    const db = await openChunkQueueDb();
    return new Promise((resolve, reject) => {
        const tx = db.transaction(CHUNK_QUEUE_STORE, "readwrite");
        tx.objectStore(CHUNK_QUEUE_STORE).put(record);
        tx.oncomplete = () => resolve();
        tx.onerror = () => reject(tx.error);
    });
}

async function deletePendingChunk(id) {
    const db = await openChunkQueueDb();
    return new Promise((resolve, reject) => {
        const tx = db.transaction(CHUNK_QUEUE_STORE, "readwrite");
        tx.objectStore(CHUNK_QUEUE_STORE).delete(id);
        tx.oncomplete = () => resolve();
        tx.onerror = () => reject(tx.error);
    });
}

/**
 * ============================================================================
 * FUNCTION: getPendingChunksForSession
 * ============================================================================
 * PURPOSE: Query IndexedDB to find all chunks that haven't been uploaded yet
 * WHEN CALLED:
 *   1. auditPendingChunks() every 7 seconds (line 835)
 *   2. drainPendingChunksBeforeEndStream() before finalizing (line 875)
 *   3. clearPendingChunksForSession() to clean up (line 726)
 *
 * HOW IT WORKS:
 *   1. Open IndexedDB connection
 *   2. Query "sessionId" index for matching records
 *   3. CRITICAL: Sort by chunkNumber to preserve correct order
 *      Why? Chunks may arrive out-of-order due to network delays
 *      Server also sorts, so order preserved across retries
 *
 * RETURN VALUE: Array of records, sorted by chunkNumber
 *   [
 *     { id, sessionId, chunkNumber: 0, ... },
 *     { id, sessionId, chunkNumber: 1, ... },
 *     { id, sessionId, chunkNumber: 3, ... }  // Note: #2 not present (already uploaded)
 *   ]
 *
 * INVARIANT: Returned records are sorted!
 *   This ensures when we retry them, they merge into transcript in correct position
 * ============================================================================
 */
async function getPendingChunksForSession(sessionId) {
    if (!sessionId) return [];
    const db = await openChunkQueueDb();
    return new Promise((resolve, reject) => {
        const tx = db.transaction(CHUNK_QUEUE_STORE, "readonly");
        const index = tx.objectStore(CHUNK_QUEUE_STORE).index("sessionId");
        const request = index.getAll(sessionId);
        request.onsuccess = () => {
            const records = request.result || [];
            records.sort((a, b) => a.chunkNumber - b.chunkNumber);  // CRITICAL: Preserve order
            resolve(records);
        };
        request.onerror = () => reject(request.error);
    });
}

async function clearPendingChunksForSession(sessionId) {
    const records = await getPendingChunksForSession(sessionId);
    for (const record of records) {
        await deletePendingChunk(record.id);
    }
}

// Chunk ids currently mid-flight, shared between the live upload queue and
// the chunk-audit-async worker so the same chunk is never sent to the
// server twice concurrently (the backend also de-dupes by chunk_number,
// this just avoids wasting the race in the common case).
const chunksInFlight = new Set();

function buildWavBlobFromSamples(samplesArray) {
    let totalLength = 0;
    for (let i = 0; i < samplesArray.length; i++) {
        totalLength += samplesArray[i].length;
    }

    const audioBuffer = new Float32Array(totalLength);
    let offset = 0;
    for (let i = 0; i < samplesArray.length; i++) {
        audioBuffer.set(samplesArray[i], offset);
        offset += samplesArray[i].length;
    }

    return encodeWAV(audioBuffer, sampleRate);
}

// Core POST — shared by the live upload path and the chunk-audit recovery
// path so a resend behaves identically to a first attempt.
async function postChunkBlob(wavBlob, chunkNumber, sessionId, name, language) {
    const userData = JSON.parse(sessionStorage.getItem("userData"));

    const formData = new FormData();
    formData.append("file", wavBlob, `chunk-${chunkNumber}.wav`);
    formData.append("chunk_id", sessionId);
    formData.append("chunk_number", chunkNumber.toString());
    formData.append("name", name);
    formData.append("language", language);

    let response = await fetch(
        `${SUMMARIZATION_BASE_URL}/api/upload-and-transcribe`,
        {
            method: "POST",
            headers: {
                Authorization: `Bearer ${userData.token}`,
            },
            body: formData,
        },
    );

    if (response.status === 401) {
        const newToken = await refreshAccessToken();
        if (!newToken) {
            handleLogout();
            throw new Error(`Chunk ${chunkNumber} upload aborted: session expired`);
        }
        response = await fetch(
            `${SUMMARIZATION_BASE_URL}/api/upload-and-transcribe`,
            {
                method: "POST",
                headers: { Authorization: `Bearer ${newToken}` },
                body: formData,
            },
        );
        if (response.status === 401) {
            handleLogout();
            throw new Error(`Chunk ${chunkNumber} upload aborted: session expired after refresh`);
        }
    }

    if (!response.ok) {
        throw new Error(
            `Chunk upload failed: ${response.status} ${response.statusText} (8)`,
        );
    }

    return response.json();
}

// Uploads one pending-chunk record, guarding against a concurrent duplicate
// send and deleting the IndexedDB record only once the server confirms it.
async function uploadPendingChunk(record) {
    if (chunksInFlight.has(record.id)) return;
    chunksInFlight.add(record.id);
    try {
        const result = await postChunkBlob(
            record.blob,
            record.chunkNumber,
            record.sessionId,
            record.recordingName,
            record.language,
        );
        await deletePendingChunk(record.id);
        logger(`Chunk ${record.chunkNumber} uploaded successfully`);
        return result;
    } finally {
        chunksInFlight.delete(record.id);
    }
}

/**
 * ============================================================================
 * CHAPTER 2: Async Chunk Recovery (chunk-audit-async)
 * ============================================================================
 * This is the BACKGROUND RECOVERY SYSTEM
 *
 * PROBLEM SOLVED: What if a chunk fails to upload?
 *   - User doesn't know
 *   - Frontend doesn't retry automatically
 *   - Chunk stays in IndexedDB forever
 *
 * SOLUTION: chunk-audit-async
 *   - Runs automatically every 7 seconds (line 853)
 *   - Discovers chunks stuck in IndexedDB
 *   - Retries them without blocking UI
 *   - Also triggered on 'online' event (internet reconnected)
 *
 * KEY BENEFIT:
 *   Users recording over unstable connections (WiFi dropouts, cellular)
 *   don't need to do anything special. Failed chunks auto-recover.
 *
 * RESILIENCE:
 *   - Catches errors per-chunk (line 839)
 *   - One chunk failure doesn't stop others
 *   - Retries forever (until end-stream drain stops it)
 * ============================================================================
 */
let chunkAuditIntervalId = null;

/**
 * FUNCTION: auditPendingChunks
 * PURPOSE: Find and retry all chunks that haven't been uploaded yet
 * WHEN CALLED:
 *   1. Every 7 seconds via setInterval (line 853)
 *   2. On 'online' event (internet reconnected)
 *
 * HOW IT WORKS:
 *   1. Check if we have an active session (uniqueUserId)
 *   2. Query IndexedDB for all pending chunks (line 835)
 *   3. For each pending chunk:
 *      - Attempt uploadPendingChunk(record) (line 808)
 *      - If succeeds: chunk deleted from IndexedDB
 *      - If fails: chunk stays, will retry at next interval
 *   4. Log any failures but don't rethrow (line 839)
 *
 * IDEMPOTENT: Safe to call multiple times
 *   - Chunks already in flight (chunksInFlight set) are skipped
 *   - Chunks already deleted are not found in IndexedDB
 *   - Calling it 100 times is safe
 */
async function auditPendingChunks() {
    if (!uniqueUserId) return;
    const pending = await getPendingChunksForSession(uniqueUserId);
    for (const record of pending) {
        try {
            await uploadPendingChunk(record);
        } catch (error) {
            logger(`chunk-audit-async: retry failed for chunk ${record.chunkNumber}`, error);
            // Don't rethrow; continue to next chunk
        }
    }
}

/**
 * FUNCTION: handleOnlineForChunkAudit
 * PURPOSE: Immediately audit chunks when internet reconnects
 * WHEN CALLED: 'online' event fires (window.addEventListener line 858)
 *
 * SCENARIO: User was offline for 2 minutes
 *   - Chunks failed to upload during offline period (stayed in IndexedDB)
 *   - User regains internet connection
 *   - 'online' event fires → handleOnlineForChunkAudit() called
 *   - Immediately tries to upload stuck chunks (not waiting 7s)
 *   - User experience: Automatic recovery without action
 */
function handleOnlineForChunkAudit() {
    auditPendingChunks().catch((error) =>
        console.error("chunk-audit-async (online) failed", error),
    );
}

/**
 * FUNCTION: startChunkAudit
 * PURPOSE: Initialize the background chunk recovery system
 * WHEN CALLED: startRecording() function (beginning of recording)
 *
 * SETUP:
 *   1. Start interval: auditPendingChunks() every 7 seconds
 *   2. Listen for 'online' event (internet reconnect)
 *
 * GUARD: Don't start twice (line 852)
 *   if (chunkAuditIntervalId) return;
 *
 * RUNNING IN BACKGROUND:
 *   While user is recording, this background worker silently:
 *   - Checks IndexedDB every 7 seconds
 *   - Finds chunks that failed
 *   - Retries them
 *   - No UI blocking, no user interaction needed
 */
function startChunkAudit() {
    if (chunkAuditIntervalId) return;  // Already started

    // ========== PERIODIC RETRY ==========
    // Run every 7 seconds (7000ms)
    // This interval is a balance:
    //   - Fast enough to recover quickly (not waiting 60s)
    //   - Slow enough to not hammer the server
    chunkAuditIntervalId = setInterval(() => {
        auditPendingChunks().catch((error) =>
            console.error("chunk-audit-async failed", error),
        );
    }, 7000);

    // ========== RECONNECT TRIGGER ==========
    // Also listen for 'online' event
    // This handles the case where network was offline for a while
    window.addEventListener("online", handleOnlineForChunkAudit);
}

/**
 * FUNCTION: stopChunkAudit
 * PURPOSE: Stop the background chunk recovery system
 * WHEN CALLED: stopRecording() function (user clicks Process)
 *
 * WHY STOP:
 *   Recording is ending, we'll do one final drain (line 874)
 *   After that, we don't need continuous retries
 *
 * CLEANUP:
 *   1. Clear the setInterval so it doesn't keep running
 *   2. Remove the 'online' event listener
 */
function stopChunkAudit() {
    if (chunkAuditIntervalId) {
        clearInterval(chunkAuditIntervalId);
        chunkAuditIntervalId = null;
    }
    window.removeEventListener("online", handleOnlineForChunkAudit);
}

/**
 * ============================================================================
 * CHAPTER 3: Final Mandatory Recovery (drainPendingChunksBeforeEndStream)
 * ============================================================================
 * PURPOSE: One last attempt to recover all failed chunks before finalizing
 * WHEN CALLED: Line 874 in process button handler, RIGHT BEFORE endStream()
 *
 * CRITICAL CONTEXT:
 *   - chunk-audit-async has been running every 7 seconds (background)
 *   - User just clicked "Process" to end the recording
 *   - This is the LAST CHANCE to get stuck chunks to the server
 *   - After this, we finalize on server (no more retries)
 *
 * BOUNDED STRATEGY (Never hangs UI):
 *   - Max 3 attempts
 *   - 1.5 seconds delay between attempts
 *   - Worst case: 3 * 1.5s = 4.5 seconds
 *   - User can wait 4.5s; prevents infinite loops on persistent outages
 *
 * FLOW:
 *   1. Query IndexedDB: find all chunks not yet uploaded
 *   2. For each chunk: uploadPendingChunk(record)
 *   3. If succeeds: chunk deleted from IndexedDB
 *   4. If fails: chunk stays in IndexedDB
 *   5. After attempt: re-query IndexedDB (check if more failed)
 *   6. If chunks remain AND attempts left: wait 1.5s, retry
 *   7. After max attempts: Check remaining
 *   8. If chunks still stuck: Show warning "X chunk(s) couldn't be uploaded"
 *   9. CONTINUE ANYWAY (graceful degradation)
 *   10. Call endStream() (line 1198)
 *
 * GRACEFUL DEGRADATION:
 *   - Best case: All chunks recovered ✓
 *   - Partial case: Some chunks recovered, some failed
 *     → Show warning, continue → Transcript has gaps
 *   - Worst case: All chunks failed
 *     → Show warning, continue → Empty transcript (user can re-record)
 *
 * WHY NOT FAIL ON REMAINING CHUNKS:
 *   Reason: User just spent time recording
 *   - Immediate failure = user angry, might close tab, lose everything
 *   - Graceful degradation = Try best effort, show honest warning, let user save what they can
 *
 * SERVER GUARANTEE:
 *   Even if chunks don't make it by end-stream deadline:
 *   - Server keeps chunks in memory for 10+ minutes
 *   - Chunks can arrive late (server is lenient)
 *   - But ordering is guaranteed by chunk_number
 * ============================================================================
 */
async function drainPendingChunksBeforeEndStream(maxAttempts = 3, retryDelayMs = 1500) {
    let remaining = await getPendingChunksForSession(uniqueUserId);

    // Try up to maxAttempts times to recover all chunks
    for (let attempt = 1; attempt <= maxAttempts && remaining.length > 0; attempt++) {
        // For this attempt, try each remaining chunk
        for (const record of remaining) {
            try {
                await uploadPendingChunk(record);
                // If succeeds: deletePendingChunk() called inside uploadPendingChunk (line 819)
            } catch (error) {
                logger(`Drain attempt ${attempt}: chunk ${record.chunkNumber} still failing`, error);
                // Chunk stays in IndexedDB; will check again after this loop
            }
        }

        // Re-query: which chunks are STILL pending?
        remaining = await getPendingChunksForSession(uniqueUserId);

        // If we've got remaining chunks and haven't hit max attempts yet: wait and retry
        if (remaining.length > 0 && attempt < maxAttempts) {
            await new Promise((resolve) => setTimeout(resolve, retryDelayMs));
        }
    }

    // After all attempts: check if any chunks STILL stuck
    if (remaining.length > 0) {
        // ========== HONEST WARNING TO USER ==========
        showNotification(
            `${remaining.length} chunk(s) couldn't be uploaded — transcript may have gaps.`,
            6000,
        );
        logger(`Proceeding to end-stream with ${remaining.length} unrecovered chunk(s)`, remaining);
    }

    // CONTINUE ANYWAY (graceful degradation)
    // Don't throw error or block; let user see what they got
    return remaining.length;
}

/**
 * ============================================================================
 * FUNCTION: enqueueChunkUpload (MAIN ENTRY POINT FOR CHUNK UPLOADS)
 * ============================================================================
 * PURPOSE: Queue a chunk for upload with write-ahead durability
 * WHEN CALLED: From onAudioProcess (every 10 seconds when recording)
 *
 * CRITICAL FLOW - This is the heart of the durability system:
 *
 *   STEP 1: Build WAV blob
 *     wavBlob = buildWavBlobFromSamples(samples)
 *     Size: ~100-200KB per 10 seconds of audio
 *
 *   STEP 2: Create record object
 *     Contains: sessionId, chunkNumber, language, blob, timestamp
 *
 *   STEP 3: WRITE-AHEAD to IndexedDB (CRITICAL)
 *     savePendingChunk(record)
 *     - Chunk is now on disk
 *     - Survives: network failure, browser crash, power loss
 *     - Even if network call fails next, chunk is safe
 *     - Failure: Log error but continue (don't block)
 *
 *   STEP 4: Queue onto this chunk's lane (round-robin by chunk_number)
 *     chunkUploadLanes[lane] = chunkUploadLanes[lane]
 *       .then(() => persisted)        // Wait for IndexedDB write
 *       .then(() => uploadPendingChunk(record))  // Attempt network upload
 *       .catch(error => log it)       // Log failures but don't rethrow
 *
 *   STEP 5: Network upload attempt
 *     uploadPendingChunk(record) at line 808
 *     - If succeeds: deletePendingChunk() (line 819)
 *     - If fails: Exception caught, chunk stays in IndexedDB
 *       → chunk-audit-async will retry every 7 seconds
 *
 * PARALLEL LANES (chunkUploadLanes, CHUNK_UPLOAD_LANES = 3):
 *   Why? So up to 3 chunks can be uploading at once instead of strictly
 *   one-at-a-time, while each individual lane stays FIFO with itself.
 *   Benefits:
 *     - Chunk order doesn't matter to correctness: the server keys/sorts by
 *       chunk_number regardless of arrival order or which lane carried it
 *     - chunksInFlight still prevents the chunk-audit-async worker from
 *       double-sending a chunk that's mid-flight in its lane
 *     - Server still deduplicates by chunk_number either way
 *
 * RESILIENCE:
 *   - IndexedDB write fails → log but continue to network attempt
 *   - Network fails → chunk stays in IndexedDB
 *     → chunk-audit-async (line 833) discovers it every 7s
 *     → Retries automatically without blocking UI
 * ============================================================================
 */
function resetChunkUploadLanes() {
    chunkUploadLanes = Array.from({ length: CHUNK_UPLOAD_LANES }, () => Promise.resolve());
}

// Waits for every lane's currently-queued work to settle -- since each lane
// is a promise chain, awaiting its current tail is enough to guarantee
// everything enqueued so far (across all 3 lanes) has finished.
function waitForAllChunkUploads() {
    return Promise.allSettled(chunkUploadLanes);
}

function enqueueChunkUpload(samples, chunkNumber) {
    if (!samples.length) {
        return;
    }

    logger(`Queueing chunk ${chunkNumber} for upload`);

    const sessionId = uniqueUserId;
    const wavBlob = buildWavBlobFromSamples(samples);
    const record = {
        id: `${sessionId}_${chunkNumber}`,
        sessionId,
        recordingName,
        chunkNumber,
        language: getApiLanguage(),
        blob: wavBlob,
        createdAt: Date.now(),
    };

    // ========== WRITE-AHEAD PATTERN ==========
    // Persist to IndexedDB BEFORE network attempt
    // This guarantees the chunk is safe on disk even if network fails
    const persisted = savePendingChunk(record).catch((error) => {
        console.error(`Failed to persist chunk ${chunkNumber} to IndexedDB`, error);
        // Don't rethrow; continue to network attempt anyway
    });

    // ========== PARALLEL LANES ==========
    // Round-robin this chunk onto one of CHUNK_UPLOAD_LANES concurrent chains.
    const lane = (chunkNumber - 1) % CHUNK_UPLOAD_LANES;
    chunkUploadLanes[lane] = chunkUploadLanes[lane]
        .then(() => persisted)                    // Wait for IndexedDB write
        .then(() => uploadPendingChunk(record))   // Attempt network upload
        .catch((error) => {
            console.error(
                `Chunk ${chunkNumber} upload queue encountered an error (7)`,
                error,
            );
            // Chunk stays in IndexedDB; chunk-audit-async will retry later
        });

    return chunkUploadLanes[lane];
}

// Upload final chunk
async function uploadFinalChunk() {
    if (audioData.length === 0 || !sampleRate) return;

    logger("Uploading final chunk...");

    const wavBlob = buildWavBlobFromSamples(audioData);
    audioData = [];

    // Continue the same sequence used by the interim chunks so the final chunk
    // gets the next number instead of colliding with chunk #1.
    const finalChunkNumber = ++pendingChunkNumber;
    const sessionId = uniqueUserId;
    const record = {
        id: `${sessionId}_${finalChunkNumber}`,
        sessionId,
        recordingName,
        chunkNumber: finalChunkNumber,
        language: getApiLanguage(),
        blob: wavBlob,
        createdAt: Date.now(),
    };

    await savePendingChunk(record).catch((error) => {
        console.error(`Failed to persist final chunk ${finalChunkNumber} to IndexedDB`, error);
    });

    return uploadPendingChunk(record);
}

// Normalize the AI summary object to the flat format expected by the
// FormAutoPopulateService.  The new API response nests many items under
// categories like "chiefComplaint", "allergies" etc.  We convert those to
// the older key names used in FIELD_MAPPINGS so that existing population
// logic continues working with minimal changes.
function normalizeForAutoPopulate(summary) {
    if (!summary || typeof summary !== "object") {
        return summary;
    }

    const norm = {};

    // helper that extracts property or returns empty string
    const safe = (o, p) => (o && o[p] ? o[p] : "");

    // chief complaints → Complaints field (old key)
    if (Array.isArray(summary.chiefComplaint)) {
        norm["Chief Complaints and HOPI"] = summary.chiefComplaint
            .map((c) => {
                let str = safe(c, "complaintName");
                if (c.note) {
                    str += ` (${c.note})`;
                }
                return str.trim();
            })
            .filter((s) => s);
    }

    // new style chief complaints key
    if (Array.isArray(summary["Chief Complaints and HOPI"])) {
        norm["Chief Complaints and HOPI"] = summary["Chief Complaints and HOPI"]
            .map((c) => {
                let str = safe(c, "complaintName");
                if (c.note) {
                    str += ` (${c.note})`;
                }
                return str.trim();
            })
            .filter((s) => s);
    }

    // allergies → Allergy
    if (Array.isArray(summary.Allergy)) {
        norm.Allergy = summary.Allergy.map((a) => {
            let str = safe(a, "allergiesName");
            if (a.note) {
                str += `: ${a.note}`;
            }
            return str.trim();
        }).filter((s) => s);
    }
    // keep old key as fallback
    if (Array.isArray(summary.allergies)) {
        norm.Allergy = summary.allergies
            .map((a) => {
                let str = safe(a, "allergiesName");
                if (a.reaction) {
                    str += `: ${a.reaction}`;
                }
                return str.trim();
            })
            .filter((s) => s);
    }

    // past medical history
    if (Array.isArray(summary.history)) {
        norm.Past_History = summary.history
            .map((h) => {
                let str = safe(h, "condition");
                if (h.diagnosis_date) {
                    str += ` (${h.diagnosis_date})`;
                }
                return str.trim();
            })
            .filter((s) => s);
    }

    // family history (the UI still has this separate)
    if (Array.isArray(summary.familyHistory)) {
        norm.Family_History = summary.familyHistory
            .map((f) => {
                let str = `${safe(f, "relation")} ${safe(f, "condition")}`.trim();
                return str;
            })
            .filter((s) => s);
    }

    // examination → Physical Examination or keep as before
    if (Array.isArray(summary.examination)) {
        norm["Physical Examination"] = summary.examination
            .map((e) => {
                let str = `${safe(e, "system")} : ${safe(e, "finding")}`;
                if (e.note) {
                    str += ` (${e.note})`;
                }
                return str.trim();
            })
            .filter((s) => s);
    }

    // also handle explicit Physical Examination field
    if (Array.isArray(summary["Physical Examination"])) {
        norm["Physical Examination"] = summary["Physical Examination"]
            .map((e) => {
                let str = `${safe(e, "examination")} : ${safe(e, "note")}`;
                return str.trim();
            })
            .filter((s) => s);
    }

    // diagnosis → Diagnosis
    if (Array.isArray(summary.diagnosis)) {
        norm.Diagnosis = summary.diagnosis
            .map((d) => safe(d, "diagnosisName"))
            .filter((s) => s);
    }

    // orders and procedures
    if (Array.isArray(summary["Orders and Procedures"])) {
        norm["Orders and Procedures"] = summary["Orders and Procedures"]
            .map((o) => safe(o, "testOrServiceName"))
            .filter((s) => s);
    }
    // old procedures key too
    if (Array.isArray(summary.procedures)) {
        norm["Orders and Procedures"] = summary.procedures
            .map((pr) => safe(pr, "test"))
            .filter((s) => s);
    }

    // medication
    if (Array.isArray(summary.Medication)) {
        norm.Medication = summary.Medication.map((m) => {
            let str = safe(m, "medicineName");
            if (m.dosageAmount && m.dosageUnit) {
                str += ` ${m.dosageAmount}${m.dosageUnit}`;
            }
            if (m.frequency) {
                str += `, ${m.frequency}`;
            }
            if (m.instructions) {
                str += ` (${m.instructions})`;
            }
            return str.trim();
        }).filter((s) => s);
    }

    // advice/instructions
    if (Array.isArray(summary["Advice and Instructions"])) {
        norm["Advice and Instructions"] = summary["Advice and Instructions"]
            .map((a) => safe(a, "generalInstructions"))
            .filter((s) => s);
    }
    // also merge legacy advice/instruction arrays
    if (Array.isArray(summary.instructions)) {
        norm["Advice and Instructions"] = (
            norm["Advice and Instructions"] || []
        ).concat(summary.instructions.map((i) => safe(i, "instruction")));
    }
    if (Array.isArray(summary.Advice)) {
        norm["Advice and Instructions"] = (
            norm["Advice and Instructions"] || []
        ).concat(summary.Advice.map((a) => a));
    }

    // referral
    if (summary.Referral && typeof summary.Referral === "object") {
        norm.Referral = `${safe(summary.Referral, "facility")} ${safe(
            summary.Referral,
            "remarks",
        )}`.trim();
    }

    // followup
    if (Array.isArray(summary.Followup)) {
        norm.Followup = summary.Followup.map((f) => {
            let str = safe(f, "followUpDate");
            if (f.note) {
                str += ` (${f.note})`;
            }
            return str;
        }).filter((s) => s);
    }

    // Vitals conversion: build a list of key: value strings
    if (Array.isArray(summary.Vitals) && summary.Vitals.length > 0) {
        const v = summary.Vitals[0];
        const vitalsList = [];
        ["height", "weight", "pulse", "bp", "hc", "spo2", "rr"].forEach((k) => {
            if (v[k]) {
                vitalsList.push(`${k}: ${v[k]}`);
            }
        });
        if (v.captured_date_time) {
            vitalsList.push(`captured: ${v.captured_date_time}`);
        }
        if (vitalsList.length > 0) {
            norm.Vitals = vitalsList;
        }
    }


    // if we didn't fill any keys, return original object so that existing
    // behaviour (rendering) isn't inadvertently affected.
    if (Object.keys(norm).length === 0) {
        return summary;
    }

    return norm;
}

/**
 * ============================================================================
 * CHAPTER 4: Finalize & Summarize (endStream)
 * ============================================================================
 * PURPOSE: Finalize recording on server, get AI summary, populate form
 * WHEN CALLED: Line 2494 in process button handler (AFTER drain)
 *
 * SERVER SIDE (backend/main.py line 3392):
 *   1. Retrieve all chunks from memory index (transcript_chunks_store[name])
 *   2. Sort chunks by chunk_number (correct order preserved)
 *   3. Join text parts: " ".join(transcript_parts)
 *   4. Generate summary via Gemini API (extract fields)
 *   5. Upload to GCS (persistent storage)
 *   6. Delete from memory index (cleanup)
 *   7. Return: transcript + summary
 *
 * FRONTEND SIDE (This function):
 *   1. Call POST /api/end-stream
 *   2. Handle token refresh if 401 (expired auth)
 *   3. Get response: transcript + summary
 *   4. Normalize summary for auto-populate (normalizeForAutoPopulate line 976)
 *   5. Pass to FormAutoPopulateService (auto-populate form fields)
 *
 * KEY INVARIANT:
 *   This is called AFTER drainPendingChunksBeforeEndStream() (line 874)
 *   All chunks have had one final chance to reach the server
 *   Server now has all (or most) chunks ready to reconstruct transcript
 * ============================================================================
 */
async function endStream() {
    const userData = JSON.parse(sessionStorage.getItem("userData"));

    // TEST: Reproduces the malformed `fields` shape the real Jeenasikho admin
    // client sends (JSKH-60) - a single-element array wrapping the object,
    // instead of the plain object build_default_schema_v2() expects. Backend
    // unwraps this in _normalize_fields_payload() (main.py); sending it from
    // here lets us exercise that unwrap path end-to-end instead of only via
    // test_end_to_end.py's CLIENT_STYLE_FIELDS fixture.
    const patientId = currentPatientId || "TEST-PATIENT-001";
    const config = window.HIIMS_JATAYU;

    const patient = config.patient;
    const doctor = config.doctor;

    if (
        !patient?.identifier ||
        !patient?.visit_id ||
        !doctor?.id
    ) {
        throw new Error('Invalid HIIMS consultation context');
    }

    function splitName(name) {

        const parts = String(name || '')
            .trim()
            .split(/\s+/);

        return {
            firstName: parts.shift() || '',
            lastName: parts.join(' ')
        };
    }

    const patientName = splitName(patient.name);
    const doctorName = splitName(doctor.name);

    const genderMap = {
        male: 'Male',
        female: 'Female',
        other: 'Other'
    };

    const gender = genderMap[
        String(patient.gender || '').toLowerCase()
    ] || '';

    const age = patient.age == null || patient.age === ''
        ? null
        : Number(patient.age);

    const clientStyleFields = [
        {
            metadata: {
                visitId: recordingName,
                timestamp: new Date().toISOString(),
                timezone: 'Asia/Kolkata',

                provider: {
                    doctorName: doctor.name,
                    doctorId: String(doctor.id)
                },

                language: getApiLanguage(),
                source: 'VoiceDocAI',
                version: '2.0',
                transcriptKey: ''
            },

            patientInfo: {
                appointmentId: String(patient.visit_id),
                uhid: String(patient.uhid),
                patientID: String(patient.identifier),
                branchId: String(patient.branch_id),

                firstName: patientName.firstName,
                lastName: patientName.lastName,

                gender: gender,

                ...(Number.isFinite(age) && age >= 0
                    ? { age: age }
                    : {}),

                language: getApiLanguage(),
                remarks: ''
            },

            doctorInfo: {
                emailID: doctor.email || '',
                doctorID: String(doctor.id),
                firstName: doctorName.firstName,
                lastName: doctorName.lastName,
                clinicName: doctor.clinicName || '',
                clinicLocation: doctor.clinicLocation || '',
                doctorSpecialization: doctor.specialization || '',
                clinicPincode: doctor.clinicPincode || '',
                remarks: ''
            }
        }
    ];

    const payload = {
        name: recordingName,          // Session identifier
        fields: clientStyleFields,    // Array-wrapped object (see comment above) - matches real client's payload shape
        source: "med",                // Source identifier
        language: getApiLanguage(),   // Language hint
        responseType: iafForm
    };

    try {
        logger("Calling end_stream API with payload:", {
            name: payload.name,
        });

        let response = await fetch(`${SUMMARIZATION_BASE_URL}/api/end-stream`, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                Authorization: `Bearer ${userData.token}`,
            },
            body: JSON.stringify(payload),
        });

        if (response.status === 401) {
            const newToken = await refreshAccessToken();
            if (!newToken) {
                handleLogout();
                return;
            }
            response = await fetch(`${SUMMARIZATION_BASE_URL}/api/end-stream`, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    Authorization: `Bearer ${newToken}`,
                },
                body: JSON.stringify(payload),
            });
            if (response.status === 401) {
                handleLogout();
                return;
            }
        }

        if (!response.ok) {
            throw new Error(`End stream failed: ${response.status}(12)`);
        }

        const result = await response.json();
        // await window.HIIMS.onJatayuResponse({
        //     sessionId: recordingName,
        //     response: result
        // });
        // window.HiimsJatayu.apply(result);
        // Persist original response before autofill
        try {

            await window.HiimsAiRecovery.saveResponse(result, recordingName);

            showNotification('AI response saved successfully.');

        } catch (error) {

            console.error('Unable to persist AI response:', error.message);

            showNotification(
                'AI response received but recovery save failed. ' +
                'Please save the clinical assessment before closing.'
            );

        }

        logger("End stream result:", result);
        let summary = result.summary;
        let fullTranscript = result.transcript || "";  // ← Get transcript from end-stream response

        if (result.summary) {
            // Parse and display summary
            let summaryObj = summary; // Use original summary directly
            if (typeof summaryObj === "string") {
                try {
                    summaryObj = JSON.parse(summaryObj);
                } catch (e) {
                    console.error("Failed to parse summary string:", e);
                    summaryObj = { "Raw Response": summary };
                }
            }

            // Pass canonical nested schema directly to form population
            // FormAutoPopulateService expects: medications.medicineTable, treatmentPlan.medicines, systemicReview.*, etc.
            console.log("[VoiceDocAI] Auto-populating form with canonical nested schema:", summaryObj);

            if (
                window.HiimsJatayu &&
                typeof window.HiimsJatayu.apply === "function"
            ) {

                window.HiimsJatayu.apply(result);

                showNotification(
                    "Clinical assessment updated. Please review AI suggestions."
                );

            } else {

                showNotification(
                    "Unable to populate clinical assessment."
                );
            }

            // Display results
            resultsDiv.classList.remove("hidden");
            resultContent.innerHTML = renderSummary(summaryObj);
            recordingStatus.textContent = "Processing complete";

            // Upload combined audio in background
            uploadCombinedAudio(recordingName);
        }

        return result;
    } catch (error) {
        console.error("Error ending stream:(13)", error);
        throw error;
    }
}

// Upload combined audio file
async function uploadCombinedAudio(name) {
    const userData = JSON.parse(sessionStorage.getItem("userData"));

    const payload = {
        chunk_id: uniqueUserId,
        name: name,
        email: userData.email,
    };

    try {
        logger("Starting combined audio upload");

        const response = await fetch(
            `${SUMMARIZATION_BASE_URL}/api/upload-combined-audio`,
            {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    Authorization: `Bearer ${userData.token}`,
                },
                body: JSON.stringify(payload),
            },
        );

        if (response.status === 401) {
            const newToken = await refreshAccessToken();
            if (!newToken) {
                handleLogout();
                return;
            }
            response = await fetch(
                `${SUMMARIZATION_BASE_URL}/api/upload-combined-audio`,
                {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        Authorization: `Bearer ${newToken}`,
                    },
                    body: JSON.stringify(payload),
                },
            );
            if (response.status === 401) {
                handleLogout();
                return;
            }
        }

        if (!response.ok) {
            throw new Error(`Combined audio upload failed: ${response.status}(14)`);
        }

        const result = await response.json();
        logger("Combined audio uploaded:", result);
        return result;
    } catch (error) {
        console.error("Error uploading combined audio:(15)", error);
    }
}

// Delete Consultation/Recording API
async function deleteConsultation(email, name, sessionId) {
    const userData = JSON.parse(sessionStorage.getItem("userData"));

    if (!userData || !userData.token) {
        throw new Error("User not authenticated");
    }

    const payload = {
        email: email,
        name: name,
    };

    try {
        console.log("Calling delete API with payload:", {
            email: payload.email,
            name: payload.name,
        });

        const response = await fetch(`${HELPER_API_URL}/api/delete`, {
            method: "DELETE",
            headers: {
                "Content-Type": "application/json",
                Authorization: `Bearer ${userData.token}`,
            },
            body: JSON.stringify(payload),
        });

        if (response.status === 401) {
            const newToken = await refreshAccessToken();
            if (!newToken) {
                handleLogout();
                throw new Error("Session expired, please login again");
            }
            const retryResponse = await fetch(`${HELPER_API_URL}/api/delete`, {
                method: "DELETE",
                headers: {
                    "Content-Type": "application/json",
                    Authorization: `Bearer ${newToken}`,
                },
                body: JSON.stringify(payload),
            });
            if (retryResponse.status === 401) {
                handleLogout();
                throw new Error("Unauthorized: Invalid token");
            }
            if (!retryResponse.ok) {
                throw new Error(`Delete failed: ${retryResponse.status}`);
            }
            const result = await retryResponse.json();
            console.log("Consultation deleted successfully:", result);
            return result;
        }

        if (!response.ok) {
            const errorData = await response.json().catch(() => ({}));
            if (response.status === 404) {
                throw new Error("Summary not found");
            } else if (response.status === 500) {
                throw new Error("Failed to delete files on server");
            }
            throw new Error(
                errorData.detail || `Delete failed: ${response.status}`
            );
        }

        const result = await response.json();
        console.log("Consultation deleted successfully:", result);
        return result;
    } catch (error) {
        console.error("Error deleting consultation:", error);
        throw error;
    }
}

function handleLogout() {

    if (refreshTokenTimeout) {

        clearTimeout(refreshTokenTimeout);

        refreshTokenTimeout = null;
    }

    sessionStorage.removeItem("userData");

    window.IS_WIDGET_ALLOWED = false;

    resetApplicationState();

    disableWidget();

    showNotification(
        "Jatayu session expired. Please reopen the assessment."
    );
}

function resetApplicationState() {
    logger("=== Resetting application state for new patient ===");

    // 1. Stop any ongoing recording and timer
    if (processorNode) {
        processorNode.disconnect();
        processorNode.onaudioprocess = null;
    }

    if (audioContext) {
        audioContext.close();
        audioContext = null;
    }

    if (mediaStream) {
        mediaStream.getTracks().forEach((track) => track.stop());
        mediaStream = null;
    }

    stopTimer();

    // 2. Clear all audio data
    audioData = [];
    audioName = undefined;
    recordingName = "";
    uniqueUserId = "";
    resetChunkUploadLanes();
    pendingChunkNumber = 0;

    // 3. Reset internal state flags
    isRecording = false;
    isPaused = false;
    secondsElapsed = 0;
    stopReason = "cancel";

    // 4. Reset the UI to its default initial state
    if (recordingStatus) {
        recordingStatus.textContent = "Ready to record a new session.";
        recordingStatus.style.color = "";
    }

    if (resultsDiv) {
        resultsDiv.classList.add("hidden");
    }
    if (resultContent) {
        resultContent.innerHTML = "";
    }
    if (allRecordingsDiv) {
        allRecordingsDiv.classList.add("hidden");
    }

    if (recordCancelButton) {
        document.getElementById("recordIcon").style.display = "block";
        document.getElementById("cancelIcon").style.display = "none";
        recordCancelButton.classList.remove("cancel");
        recordCancelButton.classList.add("record");
    }

    if (pauseResumeButton) {
        pauseResumeButton.disabled = true;
        pauseResumeButton.classList.remove("resume");
        pauseResumeButton.classList.add("pause");
        pauseResumeButton.innerHTML = `
      <svg viewBox="0 0 24 24" fill="none">
          <rect x="6" y="5" width="4" height="14" fill="#2196F3"/>
          <rect x="14" y="5" width="4" height="14" fill="#2196F3"/>
      </svg>
    `;
    }

    if (processButton) {
        processButton.disabled = true;
        processButton.classList.remove("loader");
        if (tickIcon) tickIcon.style.display = "inline";
        if (loaderIcon) loaderIcon.style.display = "none";
    }

    logger("=== Application state reset complete ===");
}

function checkAndHandlePatientChange() {
    const { IDENTIFIER_KEY } = AppConfig;
    if (!IDENTIFIER_KEY) {
        return false;
    }

    const newPatientId = sessionStorage.getItem(IDENTIFIER_KEY);

    // Check if the patient ID has changed since the last check
    if (newPatientId !== currentPatientId) {
        logger(
            `Patient context changed from '${currentPatientId}' to '${newPatientId}'.`,
        );

        showNotification(
            "Patient has changed. The action was cancelled. Please try again.",
        );
        resetApplicationState();

        currentPatientId = newPatientId;
        updateMergeButtonState();

        return true;
    }

    return false;
}

function showError(message) {
    const errorDiv = document.getElementById("loginError");
    errorDiv.textContent = message;
    setTimeout(() => {
        errorDiv.textContent = "";
    }, 3000);
}

function startTimer() {
    secondsElapsed = 0;
    timerSpan.textContent = "00:00";
    timerInterval = setInterval(() => {
        if (!isPaused) {
            secondsElapsed++;
            const min = String(Math.floor(secondsElapsed / 60)).padStart(2, "0");
            const sec = String(secondsElapsed % 60).padStart(2, "0");
            timerSpan.textContent = `${min}:${sec}`;
        }
    }, 1000);
}

function stopTimer() {
    clearInterval(timerInterval);
    timerSpan.textContent = "00:00";
}

function displaySummaryForRecording(recordingName) {
    const summary = recordingsSummaryMap[recordingName];

    if (!summary) {
        console.error("Summary not found for:(23)", recordingName);
        showNotification("Could not find summary for that recording.");
        return;
    }

    // Use the existing render function to generate the summary HTML
    resultContent.innerHTML = renderSummary(summary);

    // Create and add a "Back to List" button at the top of the results
    const backButton = document.createElement("button");
    backButton.textContent = "← Back to List";
    backButton.style.marginBottom = "15px"; // Add some space below it
    backButton.onclick = () => {
        resultsDiv.classList.add("hidden");
        allRecordingsDiv.classList.remove("hidden");
    };
    // Prepend the button so it appears before the summary content
    resultContent.prepend(backButton);

    // Toggle the visibility of the main containers
    allRecordingsDiv.classList.add("hidden");
    resultsDiv.classList.remove("hidden");
}

function renderSummary(summary) {

    const pre = document.createElement("pre");

    pre.textContent = JSON.stringify(summary, null, 2);

    return pre.outerHTML;
}

function renderSummaryTEST(summary) {
    let html = "";
    const separator = ";#";

    if (typeof summary !== "object" || summary === null) {
        return `<p>${summary || "No summary available"}</p>`;
    }

    for (const key in summary) {
        if (Object.prototype.hasOwnProperty.call(summary, key)) {
            const title = key.replace(/_/g, " ");
            const value = summary[key];
            let contentHtml = "";

            // --- Handle arrays (either simple strings or objects) ---
            if (Array.isArray(value)) {
                if (value.length > 0) {
                    contentHtml = '<ul class="summary-list">';
                    value.forEach((item) => {
                        if (item && typeof item === "object") {
                            // build a readable string from object properties
                            const parts = [];
                            for (const prop in item) {
                                if (
                                    Object.prototype.hasOwnProperty.call(item, prop) &&
                                    item[prop] !== undefined &&
                                    item[prop] !== null &&
                                    String(item[prop]).trim() !== ""
                                ) {
                                    parts.push(`${prop}: ${item[prop]}`);
                                }
                            }
                            contentHtml += `<li>${parts.join(", ")}</li>`;
                        } else {
                            // primitive value
                            contentHtml += `<li>${item}</li>`;
                        }
                    });
                    contentHtml += "</ul>";
                } else {
                    contentHtml = `<p>Not mentioned</p>`;
                }
            }
            // --- FALLBACK: Handle the old string format for single summaries ---
            else if (typeof value === "string" && value.includes(separator)) {
                const items = value
                    .split(separator)
                    .map((item) => item.trim())
                    .filter((item) => item.length > 0);

                contentHtml = '<ul class="summary-list">';
                items.forEach((item) => {
                    contentHtml += `<li>${item}</li>`;
                });
                contentHtml += "</ul>";
            } else {
                contentHtml = `<p>${value || "Not mentioned"}</p>`;
            }

            html += `
                <div class="summary-item">
                    <strong>${title}:</strong>
                    ${contentHtml}
                </div>
            `;
        }
    }
    return html;
}

// DEBUG (COMMENTED OUT): Debug function to set patient ID for local testing
// To re-enable: Uncomment function below and also uncomment the debug input in index.html

function setPatientIdForTesting() {
    const patientIdInput = document.getElementById("debugPatientIdInput");
    if (!patientIdInput) {
        console.warn("Debug input field not found");
        return;
    }

    const patientId = patientIdInput.value.trim();
    if (!patientId) {
        showNotification("Please enter a patient ID", 2000);
        return;
    }

    sessionStorage.setItem(AppConfig.IDENTIFIER_KEY, patientId);
    currentPatientId = patientId;

    updateMergeButtonState();
    showNotification(`Patient ID set to: ${patientId}`, 3000);
    logger("Patient ID set for testing:", patientId);
}

// Expose to global scope for HTML onclick
window.setPatientIdForTesting = setPatientIdForTesting;

async function fetchAndDisplayMergedSummaryForCurrentPatient() {
    if (checkAndHandlePatientChange()) {
        return;
    }
    if (!currentPatientId) {
        showNotification("No patient selected for merge.", 4000);
        return;
    }

    if (mergePatientSummaryButton) {
        mergePatientSummaryButton.disabled = true;
    }

    // Same-day merge needs the just-finalized recording's actual name (its
    // embedded date + its transcript) -- currentPatientId alone carries no
    // date, and merging against an empty transcript would be meaningless.
    if (!recordingName) {
        showNotification("No recent recording to merge -- finish a recording for this patient first.", 5000);
        if (mergePatientSummaryButton) {
            mergePatientSummaryButton.disabled = false;
        }
        return;
    }

    showNotification("Checking for a same-day visit to merge...", 3000);

    try {
        const userData = JSON.parse(sessionStorage.getItem("userData") || "{}");
        if (!userData?.email) {
            throw new Error("User not logged in.");
        }

        const response = await fetch(`${SUMMARIZATION_BASE_URL}/api/merge-same-day`, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                Authorization: `Bearer ${userData.token}`,
            },
            body: JSON.stringify({
                email: userData.email,
                name: recordingName,
            }),
        });

        if (!response.ok) {
            throw new Error(`API Error: ${response.status}`);
        }

        const result = await response.json();

        if (!result.merged) {
            showNotification("No earlier visit from today for this patient -- nothing to merge.", 5000);
            return;
        }

        // result already carries {patient_id, date, total_records, records: [...]}
        // -- the same shape /api/merge-records returns, just date-scoped and
        // unblended (each record is its own untouched summary/transcript) --
        // so the existing records-array rendering branch in
        // displayMergedSummaryForPatient handles it with no changes needed.
        sessionStorage.setItem("mergedSummary", JSON.stringify(result));

        displayMergedSummaryForPatient(currentPatientId);
        showNotification(`Found ${result.total_records} visit(s) from today for patient: ${currentPatientId}`, 3000);
    } catch (error) {
        console.error("Failed to fetch or merge patient summary:", error);
        showNotification(`Merge failed: ${error.message}`, 5000);
    } finally {
        if (mergePatientSummaryButton) {
            mergePatientSummaryButton.disabled = false;
        }
    }
}

function mergeSummariesByPatientId(recordingsData) {
    const patientSummaries = {};
    const jsons = Array.isArray(recordingsData?.jsons)
        ? recordingsData.jsons
        : Array.isArray(recordingsData?.data?.jsons)
            ? recordingsData.data.jsons
            : [];

    if (!jsons.length) {
        return patientSummaries;
    }

    jsons.forEach((item) => {
        if (!item || typeof item !== "object" || Object.keys(item).length === 0)
            return;

        const name = Object.keys(item)[0];
        const summary = item[name]?.summary;
        if (!summary) return;

        const matchId = name.match(/^MR-([^ ]+)/);
        const patientId = matchId ? matchId[1] : "UNKNOWN_PATIENT";
        const matchDate = name.match(/^MR-[^ ]+ (.*)/);
        const recordingDate = matchDate ? matchDate[1] : "Unknown Date";

        if (!patientSummaries[patientId]) {
            patientSummaries[patientId] = {};
        }

        for (const key in summary) {
            if (!Object.prototype.hasOwnProperty.call(summary, key)) continue;

            if (!patientSummaries[patientId][key]) {
                patientSummaries[patientId][key] = [];
            }

            let newValues = [];
            const val = summary[key];

            if (Array.isArray(val)) {
                newValues = val
                    .filter((item) => item !== null && item !== undefined && item !== "")
                    .map((item) => (typeof item === "object" ? item : String(item)));
            } else if (typeof val === "string") {
                newValues = val
                    .split(";#")
                    .map((s) => s.trim())
                    .filter((v) => v && v.toLowerCase() !== "not mentioned");
            } else if (val && typeof val === "object") {
                newValues = [val];
            }

            const newEntries = newValues.map((value) => ({
                text: typeof value === "object" ? value : String(value),
                date: recordingDate,
            }));

            patientSummaries[patientId][key].push(...newEntries);

            const uniqueTracker = new Set();
            patientSummaries[patientId][key] = patientSummaries[patientId][
                key
            ].filter((entry) => {
                const uniqueKey = `${typeof entry.text === "object" ? JSON.stringify(entry.text) : entry.text}|${entry.date}`;
                if (uniqueTracker.has(uniqueKey)) {
                    return false;
                }
                uniqueTracker.add(uniqueKey);
                return true;
            });
        }
    });

    return patientSummaries;
}

function escapeHtml(str) {
    return String(str)
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#39;");
}

function displayMergedSummaryForPatient(patientId) {
    // DEBUG: Uncomment console logs below if needed for troubleshooting
    // console.log("displayMergedSummaryForPatient called with:", patientId);

    const mergedData = JSON.parse(sessionStorage.getItem("mergedSummary") || "{}");
    // console.log("Merged data from sessionStorage:", mergedData);

    if (!mergedData || Object.keys(mergedData).length === 0) {
        console.error("Merged summary not found for:", patientId);
        showNotification("No merged summary found for this patient.", 4000);
        return;
    }

    let htmlContent = "";

    // Handle new format from /api/merge-records
    if (mergedData.records && Array.isArray(mergedData.records)) {
        // console.log("Found records array with", mergedData.records.length, "records");

        htmlContent = `
      <h3 style="color: #333; margin-bottom: 20px; text-align: center;">
        📋 Merged Patient History - ${escapeHtml(patientId)} (${mergedData.total_records} visits)
      </h3>
    `;

        mergedData.records.forEach((record, index) => {
            const summary = record.summary || {};
            const transcript = record.transcript || "No transcript available";

            htmlContent += `
        <div style="margin-bottom: 30px; padding: 15px; border: 2px solid #007bff; border-radius: 6px; background: #f8f9fa;">
          <h4 style="margin: 0 0 15px 0; color: #007bff; border-bottom: 2px solid #007bff; padding-bottom: 10px;">
            📅 Visit ${index + 1}: ${escapeHtml(record.date_time)}
          </h4>

          <div style="margin-bottom: 15px; background: white; padding: 10px; border-radius: 4px;">
            <strong style="color: #333; display: block; margin-bottom: 8px;">📝 Summary:</strong>
            ${renderSummary(summary)}
          </div>

          <div style="background: white; padding: 10px; border-radius: 4px; border-left: 4px solid #28a745;">
            <strong style="color: #333; display: block; margin-bottom: 8px;">💬 Transcript:</strong>
            <p style="white-space: pre-wrap; word-wrap: break-word; font-size: 13px; margin: 0; color: #555; line-height: 1.6;">
              ${escapeHtml(transcript)}
            </p>
          </div>
        </div>
      `;
        });
    } else {
        // Fallback for old format
        // console.log("Using fallback format for merged data");
        htmlContent = `
      <h3>Merged Summary for ${escapeHtml(patientId)}</h3>
      ${renderSummary(mergedData)}
    `;
    }

    // console.log("Setting resultContent innerHTML");
    if (resultContent) {
        resultContent.innerHTML = htmlContent;
        // console.log("resultContent updated successfully");
    } else {
        console.error("resultContent element not found!");
    }

    // Hide other views and show results
    // console.log("Showing results view, hiding other views");
    if (mergedSummaryView) {
        mergedSummaryView.classList.add("hidden");
    }
    if (allRecordingsDiv) {
        allRecordingsDiv.classList.add("hidden");
    }
    if (resultsDiv) {
        resultsDiv.classList.remove("hidden");
        // console.log("Results div is now visible");
    } else {
        console.error("resultsDiv element not found!");
    }
}

// Render recordings list with Play, View Summary, and Delete buttons
function renderRecordingsList(recordingsData) {
    if (!allRecordingsDiv) return;

    const jsons = Array.isArray(recordingsData?.jsons)
        ? recordingsData.jsons
        : Array.isArray(recordingsData?.data?.jsons)
            ? recordingsData.data.jsons
            : [];

    if (!jsons.length) {
        allRecordingsDiv.innerHTML = `
      <h3>All Recordings</h3>
      <p style="color: #666; font-style: italic;">No recordings available.</p>
    `;
        return;
    }

    // Clear recordingsSummaryMap and repopulate
    recordingsSummaryMap = {};

    // Build HTML for recordings list
    let recordingsHtml = "<h3>All Recordings</h3>\n<ul>";

    jsons.forEach((item) => {
        if (!item || typeof item !== "object" || Object.keys(item).length === 0)
            return;

        const recordingName = Object.keys(item)[0];
        const recordingData = item[recordingName];
        const summary = recordingData?.summary || {};

        // Store summary in map
        recordingsSummaryMap[recordingName] = summary;

        // Build list item with buttons
        recordingsHtml += `
      <li>
        <span>${escapeHtml(recordingName)}</span>
        <div>
          <button class="action-btn" data-name="${escapeHtml(recordingName)}" title="Play/Pause audio">▶ Play</button>
          <button class="action-btn view-summary-btn" data-name="${escapeHtml(recordingName)}" title="View summary">📋 Summary</button>
          <button class="action-btn delete-btn" data-name="${escapeHtml(recordingName)}" title="Delete consultation">🗑 Delete</button>
        </div>
      </li>
    `;
    });

    recordingsHtml += "</ul>";
    allRecordingsDiv.innerHTML = recordingsHtml;
    allRecordingsDiv.classList.remove("hidden");

    logger("Recordings list rendered with", jsons.length, "items");
}


recordCancelButton?.addEventListener("click", async () => {
    if (!sessionStorage.getItem("userData")) {
        console.error(
            "Record button clicked, but user is not logged in. Aborting.",
        );
        handleLogout();
        return;
    }

    if (!isRecording) {
        // --- START A NEW RECORDING (NEW STREAMING APPROACH) ---
        if (checkAndHandlePatientChange()) {
            return;
        }

        // Guard against a stale token if this tab has been idle/backgrounded
        // long enough that the proactive refresh timer never got to run.
        await refreshTokenIfExpiringSoon();

        // Reset all recording state
        pendingChunkNumber = 0;
        audioData = [];
        resetChunkUploadLanes();
        chunkStartTime = Date.now();

        // Generate new unique user ID
        uniqueUserId =
            Math.random().toString(36).slice(2) + Math.random().toString(36).slice(2);
        logger("New recording - Unique user ID:", uniqueUserId);

        // Generate recording name
        const currentDate = new Date();
        const formattedDate = currentDate
            .toLocaleString("en-US", {
                month: "short",
                day: "numeric",
                year: "numeric",
                hour: "2-digit",
                minute: "2-digit",
                hour12: true,
            })
            .replace(/[,]/g, "");

        const patientIdentifier = currentPatientId || "0000";
        // const patientIdentifier =  "0101";
        const identifier = `MR-${patientIdentifier}`;
        recordingName = `${identifier} ${formattedDate}`;
        audioName = recordingName; // Keep compatibility
        logger("Recording name for this session:", recordingName);

        try {
            const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
            const context = new (window.AudioContext || window.webkitAudioContext)();

            // Ensure audio context is running
            if (context.state === "suspended") {
                await context.resume();
            }

            mediaStream = stream;
            audioContext = context;
            sampleRate = context.sampleRate;

            const source = context.createMediaStreamSource(stream);
            processorNode = context.createScriptProcessor(4096, 1, 1);

            source.connect(processorNode);
            processorNode.connect(context.destination);

            // Audio processing handler
            processorNode.onaudioprocess = (e) => {
                const inputBuffer = e.inputBuffer.getChannelData(0);
                audioData.push(new Float32Array(inputBuffer));

                const currentTime = Date.now();
                const elapsedSeconds = (currentTime - chunkStartTime) / 1000;

                if (elapsedSeconds >= CHUNK_DURATION_SECONDS) {
                    chunkStartTime = currentTime;
                    const chunkSamples = [...audioData];
                    audioData = []; // Clear BEFORE enqueue

                    if (chunkSamples.length) {
                        const chunkNumber = ++pendingChunkNumber;
                        logger("Chunk captured:", {
                            chunkNumber,
                            durationSeconds: CHUNK_DURATION_SECONDS,
                        });
                        enqueueChunkUpload(chunkSamples, chunkNumber);
                    }
                }
            };

            isRecording = true;
            isPaused = false;
            startTimer();
            startChunkAudit();

            // Start patient check interval
            patientCheckInterval = setInterval(() => {
                checkAndHandlePatientChange();
            }, 2000);

            // Update UI
            recordingStatus.textContent = "Recording...";
            document.getElementById("recordIcon").style.display = "none";
            document.getElementById("cancelIcon").style.display = "block";
            recordCancelButton.classList.add("cancel");
            recordCancelButton.classList.remove("record");
            pauseResumeButton.disabled = false;
            processButton.disabled = false;
            resultsDiv.classList.add("hidden");
            if (allRecordingsDiv) allRecordingsDiv.classList.add("hidden");

            logger("Recording started successfully");
        } catch (error) {
            console.error("Error accessing microphone:(24)", error);
            recordingStatus.textContent =
                error.message || "Error accessing microphone";
            recordingStatus.style.color = "red";
            document.getElementById("recordIcon").style.display = "block";
            document.getElementById("cancelIcon").style.display = "none";
            recordCancelButton.classList.remove("cancel");
            recordCancelButton.classList.add("record");
            pauseResumeButton.disabled = true;
        }
    } else {
        // --- CANCEL THE CURRENT RECORDING ---
        // Stop processors
        if (processorNode) {
            processorNode.disconnect();
            processorNode.onaudioprocess = null;
        }

        if (audioContext) {
            audioContext.close();
            audioContext = null;
        }

        if (mediaStream) {
            mediaStream.getTracks().forEach((t) => t.stop());
            mediaStream = null;
        }

        if (patientCheckInterval) {
            clearInterval(patientCheckInterval);
            patientCheckInterval = null;
        }

        stopChunkAudit();
        clearPendingChunksForSession(uniqueUserId).catch((error) =>
            console.error("Failed to clear pending chunks for cancelled session", error),
        );

        // Reset all recording state
        isRecording = false;
        isPaused = false;
        stopTimer();
        audioData = [];
        pendingChunkNumber = 0;
        uniqueUserId = "";
        recordingName = "";
        audioName = undefined;
        resetChunkUploadLanes();

        // Reset UI
        recordingStatus.textContent = "Recording cancelled. Ready to record.";
        document.getElementById("recordIcon").style.display = "block";
        document.getElementById("cancelIcon").style.display = "none";
        recordCancelButton.classList.remove("cancel");
        recordCancelButton.classList.add("record");
        pauseResumeButton.disabled = true;
        processButton.disabled = true;

        // Reset pause button
        if (pauseResumeButton) {
            pauseResumeButton.classList.remove("resume");
            pauseResumeButton.classList.add("pause");
            pauseResumeButton.innerHTML = `
        <svg viewBox="0 0 24 24" fill="none">
            <rect x="6" y="5" width="4" height="14" fill="#2196F3"/>
            <rect x="14" y="5" width="4" height="14" fill="#2196F3"/>
        </svg>
      `;
        }

        logger("Recording cancelled and state cleared");
    }
});

/**
 * Decodes a JWT's payload without verifying its signature — good enough for
 * a client-side "is this close to expiry" check; the backend still verifies
 * the token for real on every request.
 */
function decodeJwtPayload(token) {
    try {
        let base64 = token.split(".")[1].replace(/-/g, "+").replace(/_/g, "/");
        while (base64.length % 4) base64 += "=";
        return JSON.parse(atob(base64));
    } catch (error) {
        logger("decodeJwtPayload: failed to decode token", error);
        return null;
    }
}

// If we can't tell (decode failure / no exp claim), assume NOT expiring —
// avoids forcing an extra refresh call on every resume when in doubt.
function isTokenExpiringSoon(token, bufferMs = 5 * 60 * 1000) {
    const payload = decodeJwtPayload(token);
    if (!payload || !payload.exp) return false;
    return payload.exp * 1000 - Date.now() < bufferMs;
}

/**
 * Safety net for the case a long pause/idle period outlasts the background
 * refresh timer (laptop sleep, throttled/suspended background tab, etc).
 * Only refreshes when the token is actually close to expiry, so a quick
 * pause/resume or a fresh recording right after login doesn't add an extra
 * network call. Returns the refreshAccessToken() promise when a refresh was
 * triggered, or a resolved no-op promise otherwise — callers that are about
 * to start uploading (new recording) should await it; callers resuming an
 * in-progress recording can fire-and-forget since the next chunk upload is
 * still ~10s away.
 */
function refreshTokenIfExpiringSoon() {
    const userData = JSON.parse(sessionStorage.getItem("userData") || "{}");
    if (userData.token && isTokenExpiringSoon(userData.token)) {
        logger("Token close to expiry — refreshing proactively");
        return refreshAccessToken();
    }
    return Promise.resolve(null);
}

/**
 * Tells the backend a recording session was deliberately paused/resumed, so
 * it isn't mistaken for an abandoned session while no chunks are uploading.
 * Fire-and-forget: never blocks the pause/resume UI and never throws — a
 * failed status ping shouldn't stop the doctor from pausing/resuming audio.
 * One request per button press, not a poll/heartbeat, so it adds no ongoing load.
 */
async function notifySessionStatus(status) {
    if (!recordingName) return;
    const userData = JSON.parse(sessionStorage.getItem("userData") || "{}");
    if (!userData.token) return;

    const endpoint = status === "paused" ? "/api/session/pause" : "/api/session/resume";
    const payload = { name: recordingName };

    try {
        let response = await fetch(`${SUMMARIZATION_BASE_URL}${endpoint}`, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                Authorization: `Bearer ${userData.token}`,
            },
            body: JSON.stringify(payload),
        });

        if (response.status === 401) {
            const newToken = await refreshAccessToken();
            if (!newToken) return;
            response = await fetch(`${SUMMARIZATION_BASE_URL}${endpoint}`, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    Authorization: `Bearer ${newToken}`,
                },
                body: JSON.stringify(payload),
            });
        }

        if (!response.ok) {
            logger(`notifySessionStatus(${status}) failed: ${response.status}`);
        }
    } catch (error) {
        logger(`notifySessionStatus(${status}) errored`, error);
    }
}

pauseResumeButton?.addEventListener("click", () => {
    if (!sessionStorage.getItem("userData")) {
        handleLogout();
        return;
    }

    if (!isRecording && !isPaused) return;

    if (isRecording && !isPaused) {
        // Pause recording
        if (processorNode) {
            processorNode.disconnect();
        }
        isRecording = false;
        isPaused = true;

        pauseResumeButton.classList.remove("pause");
        pauseResumeButton.classList.add("resume");
        pauseResumeButton.innerHTML = `
      <svg viewBox="0 0 24 24" fill="none">
          <polygon points="6,4 20,12 6,20" fill="#2196F3"/>
      </svg>
    `;
        recordingStatus.textContent = "Paused";

        logger("Recording paused");
        notifySessionStatus("paused");
    } else if (isPaused) {
        // Resume recording
        if (audioContext && processorNode && mediaStream) {
            const source = audioContext.createMediaStreamSource(mediaStream);
            source.connect(processorNode);
            processorNode.connect(audioContext.destination);

            isRecording = true;
            isPaused = false;
            chunkStartTime = Date.now(); // Reset chunk timing

            pauseResumeButton.classList.remove("resume");
            pauseResumeButton.classList.add("pause");
            pauseResumeButton.innerHTML = `
        <svg viewBox="0 0 24 24" fill="none">
            <rect x="6" y="5" width="4" height="14" fill="#2196F3"/>
            <rect x="14" y="5" width="4" height="14" fill="#2196F3"/>
        </svg>
      `;
            recordingStatus.textContent = "Recording...";

            logger("Recording resumed");
            refreshTokenIfExpiringSoon();
            notifySessionStatus("recording");
        }
    }
});

/**
 * ============================================================================
 * MASTER FLOW: Process Button Click Handler
 * ============================================================================
 * This is the ORCHESTRATOR that ties everything together
 *
 * USER EXPERIENCE:
 *   1. User records for a few minutes (chunks uploaded in background)
 *   2. User clicks "Process" button
 *   3. This handler executes the final sequence:
 *      a) Stop recording
 *      b) Upload final chunk
 *      c) DRAIN: Final attempt to recover all failed chunks
 *      d) FINALIZE: Call end-stream API
 *      e) AUTO-POPULATE: Form filled with AI data
 *      f) CLEANUP: Remove IndexedDB records
 *   4. Form shows summary; user can edit and save
 *
 * KEY GUARANTEES:
 *   - All chunks that can reach server will be included in transcript
 *   - Transcript reconstructed in correct order (sorted by chunk_number)
 *   - AI summary extracted and mapped to form fields
 *   - Even if some chunks failed, process continues (graceful degradation)
 *
 * TIMELINE (for 10-minute recording):
 *   Recording: ~10 minutes (user is talking)
 *   Background: chunk-audit-async running every 7s (auto-recovery)
 *   User clicks Process:
 *     ~100ms: Stop audio stream
 *     ~1-5s: Upload final chunk
 *     ~4.5s: drainPendingChunksBeforeEndStream (3 attempts, 1.5s each)
 *     ~5-30s: endStream API call (Gemini processing)
 *     ~1s: FormAutoPopulateService populate form
 *   Total: ~15-45 seconds (depends on network + Gemini latency)
 *
 * ERROR HANDLING:
 *   - 401 Unauthorized: Refresh token, retry
 *   - Network error: Log, show error to user
 *   - Partial failure: Show warning "X chunks missing", continue
 * ============================================================================
 */
processButton?.addEventListener("click", async () => {
    if (!sessionStorage.getItem("userData")) {
        handleLogout();
        return;
    }

    if (!isRecording && !isPaused) {
        logger("No active recording to process(25)");
        return;
    }

    logger("Processing recording...");

    // Stop processor
    if (processorNode) {
        processorNode.disconnect();
        processorNode.onaudioprocess = null;
    }

    // Close audio context
    if (audioContext) {
        audioContext.close();
        audioContext = null;
    }

    // Stop media stream
    if (mediaStream) {
        mediaStream.getTracks().forEach((track) => track.stop());
        mediaStream = null;
    }

    isRecording = false;
    isPaused = false;
    stopTimer();
    if (patientCheckInterval) {
        clearInterval(patientCheckInterval);
        patientCheckInterval = null;
    }

    // Update UI
    recordingStatus.textContent = "Processing...";
    document.getElementById("recordIcon").style.display = "block";
    document.getElementById("cancelIcon").style.display = "none";
    recordCancelButton.classList.remove("cancel");
    recordCancelButton.classList.add("record");
    pauseResumeButton.disabled = true;
    processButton.disabled = true;

    if (tickIcon) tickIcon.style.display = "none";
    if (loaderIcon) loaderIcon.style.display = "block";

    // Reset pause button
    if (pauseResumeButton) {
        pauseResumeButton.classList.remove("resume");
        pauseResumeButton.classList.add("pause");
        pauseResumeButton.innerHTML = `
      <svg viewBox="0 0 24 24" fill="none">
          <rect x="6" y="5" width="4" height="14" fill="#2196F3"/>
          <rect x="14" y="5" width="4" height="14" fill="#2196F3"/>
      </svg>
    `;
    }

    const endingSessionId = uniqueUserId;
    stopChunkAudit();

    try {
        // ========== STEP A: WAIT FOR PENDING & UPLOAD FINAL CHUNK ==========
        // Ensure any chunks still being uploaded (across all 3 lanes) complete first
        await waitForAllChunkUploads();

        // Whatever audio is left in the buffer (may be < 10 seconds)
        // Example: User recorded 23 seconds
        //   Chunk 0: 0-10s (already uploaded)
        //   Chunk 1: 10-20s (already uploaded)
        //   Final: 20-23s (remaining 3 seconds)
        if (audioData.length > 0) {
            logger("Uploading final chunk before ending stream...");
            await uploadFinalChunk();
        }

        // ========== STEP C: FINAL RECOVERY (CRITICAL) ==========
        // chunk-audit-async has been retrying in background
        // Now do one final mandatory drain before finalizing
        // This ensures all chunks that CAN reach server will be there
        // Max 3 attempts, 1.5s delay = max 4.5 seconds (bounded)
        logger("Auditing for any chunks that failed to upload...");
        await drainPendingChunksBeforeEndStream();

        // ========== STEP D: FINALIZE ON SERVER ==========
        // Server now:
        //   1. Retrieves all chunks from in-memory index
        //   2. Reconstructs full transcript (sorted by chunk_number)
        //   3. Generates AI summary
        //   4. Uploads to GCS (persistent storage)
        //   5. Returns transcript + summary
        logger("Calling endStream API...");
        await endStream();

        // ========== STEP E: CLEANUP IndexedDB ==========
        // Session finalized server-side; delete all records
        // This prevents orphaned chunks from lingering
        // Why wait until after endStream success?
        //   - If endStream fails, chunks stay in IndexedDB
        //   - User can click "Process" again and chunks will retry
        //   - If we deleted first, chunks lost forever (bad!)
        clearPendingChunksForSession(endingSessionId).catch((error) =>
            console.error("Failed to clear pending chunks after end-stream", error),
        );

        if (tickIcon) tickIcon.style.display = "block";
        if (loaderIcon) loaderIcon.style.display = "none";
        recordingStatus.textContent = "Processing complete!";
        processButton.disabled = false;
        updateMergeButtonState();

        logger("Processing completed successfully");
    } catch (error) {
        console.error("Processing error:", error);
        recordingStatus.textContent = `Error: ${error.message}`;
        if (tickIcon) tickIcon.style.display = "none";
        if (loaderIcon) loaderIcon.style.display = "none";
        processButton.disabled = false;
        updateMergeButtonState();
    }
});

document.getElementById("logoutButton")?.addEventListener("click", async () => {
    try {
        const userData = JSON.parse(sessionStorage.getItem("userData"));
        const response = await fetch(`${AUTH_BASE_URL}/logout`, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
            },
            body: JSON.stringify({
                emailid: userData.email,
            }),
        });
        if (!response.ok) {
            throw new Error("Failed to Logout(26)");
        }
        sessionStorage.removeItem("userData");
        window.location.reload();
    } catch (error) {
        console.error("Logout Error:(27)", error);
        recordingStatus.textContent = "Logout Error: " + error;
    }
});

allRecordingsDiv?.addEventListener("click", (event) => {
    const button = event.target;
    if (!button.classList.contains("action-btn")) return; // Ignore clicks that aren't on our buttons

    if (!sessionStorage.getItem("userData")) {
        handleLogout();
        return;
    }
    const recordingName = button.dataset.name;

    // Case 1: A "Play/Pause" button was clicked
    if (!button.classList.contains("view-summary-btn") && !button.classList.contains("delete-btn")) {
        if (currentPlayButton === button && currentAudio) {
            if (currentAudio.paused) {
                currentAudio.play();
            } else {
                currentAudio.pause();
            }
        }
    }
    // Case 2: A "View Summary" button was clicked
    else if (button.classList.contains("view-summary-btn")) {
        if (recordingName) {
            displaySummaryForRecording(recordingName);
        }
    }
    // Case 3: A "Delete" button was clicked
    else if (button.classList.contains("delete-btn")) {
        if (recordingName) {
            handleDeleteConsultation(recordingName, button);
        }
    }
});

// Handle consultation deletion with confirmation and notifications
async function handleDeleteConsultation(recordingName, deleteButton) {
    const userData = JSON.parse(sessionStorage.getItem("userData"));

    // Confirm deletion with user
    const confirmed = window.confirm(
        `Are you sure you want to delete "${recordingName}"?\n\nThis will permanently delete the summary, transcript, and associated files.`
    );

    if (!confirmed) {
        return;
    }

    // Disable button and show loading state
    deleteButton.disabled = true;
    const originalText = deleteButton.textContent;
    deleteButton.textContent = "Deleting...";

    try {
        // Call delete API
        const result = await deleteConsultation(
            userData.email,
            recordingName,
            userData.session_id
        );

        // Show success notification
        const deletedItems = result.deleted || {};
        let successMessage = "Consultation deleted successfully";
        if (deletedItems.summary) {
            successMessage += " - Summary deleted";
        }
        if (deletedItems.transcript) {
            successMessage += ", Transcript deleted";
        }

        showNotification(successMessage, 4000);

        // Remove the recording item from UI
        const listItem = deleteButton.closest("li");
        if (listItem) {
            listItem.style.opacity = "0.5";
            setTimeout(() => {
                listItem.remove();
            }, 300);
        }

        // Refresh the recordings list after a short delay
        setTimeout(() => {
            fetchAndDisplayMergedSummaryForCurrentPatient();
        }, 500);

        logger("Consultation deleted:", result);
    } catch (error) {
        console.error("Delete error:", error);

        // Determine error message
        let errorMessage = "Failed to delete consultation";
        if (error.message.includes("not found")) {
            errorMessage = "Summary not found - may have already been deleted";
        } else if (error.message.includes("Unauthorized")) {
            errorMessage = "Session expired - please login again";
        } else if (error.message.includes("Failed to delete files")) {
            errorMessage = "Server error: Failed to delete files";
        }

        showNotification(errorMessage, 5000);
    } finally {
        // Re-enable button and restore original text
        deleteButton.disabled = false;
        deleteButton.textContent = originalText;
    }
}

// Language Settings Modal Functionality
const languageModal = document.getElementById("languageModal");
const languageSettingsButton = document.getElementById(
    "languageSettingsButton",
);
const closeLanguageModal = document.getElementById("closeLanguageModal");
const saveLanguageBtn = document.getElementById("saveLanguageBtn");
const cancelLanguageBtn = document.getElementById("cancelLanguageBtn");
const languageGroupsContainer = document.getElementById("languageGroups");
const selectedLanguageDisplay = document.getElementById(
    "selectedLanguageDisplay",
);
const setAsDefaultCheckbox = document.getElementById("setAsDefaultCheckbox");

let tempSelectedLanguage = selectedLanguage;
let tempSetAsDefault = false;
let mergedData = {};

// Function to get session_id from userData
function getSessionId() {
    const userData = JSON.parse(sessionStorage.getItem("userData"));
    return userData?.session_id || "";
}

// Function to fetch language from API
async function fetchLanguageFromAPI() {
    try {
        const userData = JSON.parse(sessionStorage.getItem("userData"));
        if (!userData || !userData.token) {
            console.error("User not authenticated");
            return "auto";
        }

        const response = await fetch(`${HELPER_API_URL}/getLanguage`, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                Authorization: `Bearer ${userData.token}`,
            },
            body: JSON.stringify({
                session_id: getSessionId(),
            }),
        });

        if (response.status === 401) {
            const newToken = await refreshAccessToken();
            if (!newToken) {
                handleLogout();
                return "auto";
            }
            const retryResponse = await fetch(`${HELPER_API_URL}/getLanguage`, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    Authorization: `Bearer ${newToken}`,
                },
                body: JSON.stringify({
                    session_id: getSessionId(),
                }),
            });
            if (retryResponse.status === 401) {
                handleLogout();
                return "auto";
            }
            if (!retryResponse.ok) {
                throw new Error(`Failed to fetch language: ${retryResponse.status}`);
            }
            const data = await retryResponse.json();
            return data.language || "auto";
        }

        if (!response.ok) {
            throw new Error(`Failed to fetch language: ${response.status}`);
        }

        const data = await response.json();
        return data.language || "auto";
    } catch (error) {
        console.error("Error fetching language:", error);
        return "auto";
    }
}

async function saveLanguageToAPI(language) {
    try {
        const userData = JSON.parse(sessionStorage.getItem("userData"));
        if (!userData || !userData.token) {
            console.error("User not authenticated");
            return false;
        }

        const setAsDefault = document.getElementById("setAsDefaultCheckbox").checked;

        const response = await fetch(`${HELPER_API_URL}/setLanguage`, {
            method: "PUT",
            headers: {
                "Content-Type": "application/json",
                Authorization: `Bearer ${userData.token}`,
            },
            body: JSON.stringify({
                language: language,
                session_id: getSessionId(),
                set_as_default: setAsDefault,
            }),
        });

        if (response.status === 401) {
            const newToken = await refreshAccessToken();
            if (!newToken) {
                handleLogout();
                return false;
            }
            const retryResponse = await fetch(`${HELPER_API_URL}/setLanguage`, {
                method: "PUT",
                headers: {
                    "Content-Type": "application/json",
                    Authorization: `Bearer ${newToken}`,
                },
                body: JSON.stringify({
                    language: language,
                    session_id: getSessionId(),
                    set_as_default: setAsDefault,
                }),
            });
            if (retryResponse.status === 401) {
                handleLogout();
                return false;
            }
            if (!retryResponse.ok) {
                throw new Error(`Failed to save language: ${retryResponse.status}`);
            }
            const data = await retryResponse.json();
            console.log("Language saved to API:", data);
            return true;
        }

        if (!response.ok) {
            throw new Error(`Failed to save language: ${response.status}`);
        }

        const data = await response.json();
        console.log("Language saved to API:", data);
        return true;
    } catch (error) {
        console.error("Error saving language to API:", error);
        showNotification("Failed to save language preference", 3000);
        return false;
    }
}

// Populate language groups
function populateLanguageGroups() {
    languageGroupsContainer.innerHTML = "";

    languageGroups.forEach((group) => {
        const groupDiv = document.createElement("div");
        groupDiv.className = "language-group";

        const titleDiv = document.createElement("div");
        titleDiv.className = "language-group-title";
        titleDiv.textContent = group.label;
        groupDiv.appendChild(titleDiv);

        const optionsDiv = document.createElement("div");
        optionsDiv.className = "language-options";

        group.items.forEach((lang) => {
            const optionDiv = document.createElement("div");
            optionDiv.className = "language-option";
            optionDiv.textContent = lang.label;
            optionDiv.dataset.value = lang.value;

            if (tempSelectedLanguage === lang.value) {
                optionDiv.classList.add("selected");
            }

            optionDiv.addEventListener("click", () => {
                // Remove selected class from all options
                document.querySelectorAll(".language-option").forEach((opt) => {
                    opt.classList.remove("selected");
                });

                // Add selected class to clicked option
                optionDiv.classList.add("selected");
                tempSelectedLanguage = lang.value;

                // Update display
                selectedLanguageDisplay.textContent = lang.label;
                if (setAsDefaultCheckbox && tempSelectedLanguage !== selectedLanguage) {
                    setAsDefaultCheckbox.checked = false;
                }
            });

            optionsDiv.appendChild(optionDiv);
        });

        groupDiv.appendChild(optionsDiv);
        languageGroupsContainer.appendChild(groupDiv);
    });

    // Add "Auto (Default)" option
    const autoGroup = document.createElement("div");
    autoGroup.className = "language-group";
    autoGroup.style.marginTop = "20px";

    const autoOption = document.createElement("div");
    autoOption.className = "language-option";
    autoOption.textContent = "Auto (Default)";
    autoOption.dataset.value = "auto";
    autoOption.style.gridColumn = "1 / -1";

    if (tempSelectedLanguage === "auto") {
        autoOption.classList.add("selected");
    }

    autoOption.addEventListener("click", () => {
        document.querySelectorAll(".language-option").forEach((opt) => {
            opt.classList.remove("selected");
        });
        autoOption.classList.add("selected");
        tempSelectedLanguage = "auto";
        selectedLanguageDisplay.textContent = "Auto (Default)";
        // Reset checkbox when language changes
        if (setAsDefaultCheckbox && tempSelectedLanguage !== selectedLanguage) {
            setAsDefaultCheckbox.checked = false;
        }
    });

    autoGroup.appendChild(autoOption);
    languageGroupsContainer.appendChild(autoGroup);
}

// Open modal
// Open modal
languageSettingsButton?.addEventListener("click", () => {
    tempSelectedLanguage = selectedLanguage;

    // Set checkbox based on saved status
    if (setAsDefaultCheckbox) {
        setAsDefaultCheckbox.checked = isLanguageSavedAsDefault;
    }

    populateLanguageGroups();

    // Update display
    const currentLangLabel =
        languageGroups
            .flatMap((g) => g.items)
            .find((l) => l.value === selectedLanguage)?.label || "Auto (Default)";
    selectedLanguageDisplay.textContent = currentLangLabel;

    languageModal.style.display = "flex";
});

// Close modal
closeLanguageModal?.addEventListener("click", () => {
    languageModal.style.display = "none";
});

cancelLanguageBtn?.addEventListener("click", () => {
    languageModal.style.display = "none";
});

// Save language selection
saveLanguageBtn?.addEventListener("click", async () => {
    selectedLanguage = tempSelectedLanguage;

    const shouldSaveToAPI = setAsDefaultCheckbox && setAsDefaultCheckbox.checked;

    if (shouldSaveToAPI) {
        const success = await saveLanguageToAPI(selectedLanguage);
        if (success) {
            isLanguageSavedAsDefault = true; // Mark as saved
            showNotification(
                `Language set to: ${selectedLanguageDisplay.textContent} and saved as default`,
                3000,
            );
        } else {
            showNotification(
                `Language set to: ${selectedLanguageDisplay.textContent} (for this session only)`,
                3000,
            );
        }
    } else {
        isLanguageSavedAsDefault = false; // Not saved as default
        showNotification(
            `Language set to: ${selectedLanguageDisplay.textContent} (for this session only)`,
            3000,
        );
    }

    languageModal.style.display = "none";
});

// Close modal when clicking outside
languageModal?.addEventListener("click", (e) => {
    if (e.target === languageModal) {
        languageModal.style.display = "none";
    }
});

mergePatientSummaryButton?.addEventListener(
    "click",
    fetchAndDisplayMergedSummaryForCurrentPatient,
);
