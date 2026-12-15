/**
 * Schema Normalizer
 * Parses and normalizes clinical data (medicines, pills) with fuzzy matching
 * Exports: window.SchemaNormalizer
 */

const SchemaNormalizer = (() => {
  "use strict";

  /**
   * Parse medicines from various input formats
   * Priority: Structured → Pipe → Comma-separated → Raw text
   *
   * @param {string|object|array} input - Raw medicine data
   * @returns {array} Normalized medicine objects
   */
  function parseMedicines(input) {
    if (!input) return [];

    const medicines = [];

    // Tier 1: Structured objects (API response format)
    if (Array.isArray(input)) {
      medicines.push(...parseStructuredMedicines(input));
    } else if (typeof input === "object") {
      medicines.push(parseStructuredMedicine(input));
    } else if (typeof input === "string") {
      // Tier 2: Pipe-separated format
      if (input.includes("|")) {
        medicines.push(...parsePipeSeparatedMedicines(input));
      }
      // Tier 3: Comma-separated heuristic
      else if (input.includes(",") && !input.includes("\n")) {
        medicines.push(...parseCommaSeparatedMedicines(input));
      }
      // Tier 4: Raw text fallback
      else {
        medicines.push(...parseRawMedicineText(input));
      }
    }

    return medicines;
  }

  /**
   * Tier 1: Parse structured medicine objects
   * Handles API aliases: medicineName, dosageAmount, dosageUnit, etc.
   */
  function parseStructuredMedicines(medicines) {
    return medicines
      .map((med) => {
        if (typeof med === "string") {
          return { name: med };
        }
        return parseStructuredMedicine(med);
      })
      .filter((m) => m.name); // Only keep if name exists
  }

  function parseStructuredMedicine(med) {
    if (!med) return null;

    // Extract name (handle API aliases)
    const name =
      med.name ||
      med.medicineName ||
      med.medicine ||
      med.Medicine ||
      med.Medicine_Name ||
      null;

    if (!name) return null;

    // Extract dosage (handle aliases)
    const dosage = normalizeDosage(
      med.dosage ||
        med.dosageAmount ||
        med.Dosage ||
        med.Dosage_Amount ||
        med.dose ||
        ""
    );
    const unit =
      med.dosageUnit || med.unit || med.Unit || med.Dosage_Unit || "";

    // Extract frequency/timing
    const frequency =
      med.frequency ||
      med.Frequency ||
      med.Dose_Frequency ||
      med.dose_frequency ||
      "";
    const timing = med.timing || med.Timing || med.Timing_of_Medicine || "";
    const duration = med.duration || med.Duration || med.Duration_Days || "";

    return {
      name: String(name).trim(),
      dosage: dosage.trim(),
      unit: unit.trim(),
      frequency: frequency.trim(),
      timing: timing.trim(),
      duration: duration.trim(),
      rawInput: JSON.stringify(med),
    };
  }

  /**
   * Tier 2: Parse pipe-separated format
   * E.g., "Aspirin|500mg|Twice daily|Morning and Evening|7 days"
   */
  function parsePipeSeparatedMedicines(text) {
    if (!text || typeof text !== "string") return [];

    const records = text.split(/\n+/).filter((l) => l.trim());

    return records
      .map((record) => {
        const parts = record.split("|").map((p) => p.trim());

        if (parts.length === 0 || !parts[0]) return null;

        return {
          name: parts[0],
          dosage: normalizeDosage(parts[1] || ""),
          frequency: parts[2] || "",
          timing: parts[3] || "",
          duration: parts[4] || "",
          rawInput: record,
        };
      })
      .filter((m) => m && m.name);
  }

  /**
   * Tier 3: Parse comma-separated medicines (single line)
   * E.g., "Aspirin 500mg, Paracetamol 1000mg"
   */
  function parseCommaSeparatedMedicines(text) {
    if (!text || typeof text !== "string") return [];

    const medicines = text.split(",").map((item) => {
      const trimmed = item.trim();
      if (!trimmed) return null;

      // Try to extract name and dosage
      const match = trimmed.match(/^([a-zA-Z\s]+?)(\s+[0-9.]+.*)?$/i);

      if (match) {
        return {
          name: match[1].trim(),
          dosage: match[2] ? normalizeDosage(match[2].trim()) : "",
          rawInput: trimmed,
        };
      }

      // Fallback: entire item is name
      return {
        name: trimmed,
        rawInput: trimmed,
      };
    });

    return medicines.filter((m) => m && m.name);
  }

  /**
   * Tier 4: Parse raw medicine text
   * Handles newline-separated or multi-line descriptions
   * Extracts frequency, timing, duration from natural language
   */
  function parseRawMedicineText(text) {
    if (!text || typeof text !== "string") return [];

    const lines = text
      .split(/\n+/)
      .map((l) => l.trim())
      .filter((l) => l);

    return lines.map((line) => {
      const medicine = {
        name: line,
        rawInput: line,
      };
      
      // Enrich with extracted frequency/timing/duration
      return enrichMedicineWithExtractedData(medicine, line);
    });
  }

  /**
   * Normalize dosage: extract numeric value + unit
   * E.g., "500mg" → "500", unit: "mg"
   */
  function normalizeDosage(dosageStr) {
    if (!dosageStr || typeof dosageStr !== "string") return "";

    // Remove extra whitespace and special characters
    const normalized = dosageStr
      .trim()
      .replace(/\s+/g, " ")
      .replace(/[()[\]]/g, "");
    return normalized;
  }

  /**
   * Normalize pill/option label for comparison
   * Handles whitespace, case, common variations
   */
  function normalizePillLabel(label) {
    if (!label) return "";

    return (
      String(label)
        .trim()
        .toLowerCase()
        // Normalize whitespace
        .replace(/\s+/g, " ")
        // Common variations: spaces around slashes
        .replace(/\s*\/\s*/g, "/")
        // Remove extra punctuation
        .replace(/[()[\]]/g, "")
    );
  }

  /**
   * Levenshtein distance for fuzzy matching
   * Returns similarity score 0-1 (higher = more similar)
   */
  function levenshteinSimilarity(str1, str2) {
    if (!str1 || !str2) return 0;

    const s1 = normalizePillLabel(str1);
    const s2 = normalizePillLabel(str2);

    if (s1 === s2) return 1;

    const longer = s1.length > s2.length ? s1 : s2;
    const shorter = s1.length > s2.length ? s2 : s1;

    if (longer.length === 0) return 1;

    const editDistance = levenshteinDistance(longer, shorter);
    return 1 - editDistance / longer.length;
  }

  /**
   * Calculate Levenshtein distance
   */
  function levenshteinDistance(s1, s2) {
    const costs = [];

    for (let i = 0; i <= s1.length; i++) {
      let lastValue = i;
      for (let j = 0; j <= s2.length; j++) {
        if (i === 0) {
          costs[j] = j;
        } else if (j > 0) {
          let newValue = costs[j - 1];
          if (s1.charAt(i - 1) !== s2.charAt(j - 1)) {
            newValue = Math.min(Math.min(newValue, lastValue), costs[j]) + 1;
          }
          costs[j - 1] = lastValue;
          lastValue = newValue;
        }
      }
      if (i > 0) costs[s2.length] = lastValue;
    }

    return costs[s2.length];
  }

  /**
   * Find best matching pill from available options
   * Uses fuzzy matching with similarity threshold
   *
   * @param {string} input - User input or value to match
   * @param {array} options - Available pill labels
   * @param {number} threshold - Minimum similarity (0-1, default 0.7)
   * @returns {string|null} Best matching option or null
   */
  function findBestPillMatch(input, options, threshold = 0.7) {
    if (!input || !Array.isArray(options) || options.length === 0) {
      return null;
    }

    const normalized = normalizePillLabel(input);

    // Exact match first
    const exact = options.find((opt) => normalizePillLabel(opt) === normalized);
    if (exact) return exact;

    // Fuzzy match
    let bestMatch = null;
    let bestScore = threshold;

    for (const option of options) {
      const score = levenshteinSimilarity(input, option);
      if (score > bestScore) {
        bestScore = score;
        bestMatch = option;
      }
    }

    return bestMatch;
  }

  /**
   * Extract medicine name variations
   * Handles common abbreviations and synonyms
   */
  function extractMedicineVariations(medicineName) {
    if (!medicineName) return [];

    const variations = [medicineName];
    const lower = medicineName.toLowerCase();

    // Common medicine abbreviations
    const abbreviations = {
      paracetamol: ["acetaminophen", "tylenol"],
      aspirin: ["asa"],
      ibuprofen: ["advil", "motrin"],
      metformin: ["glucophage"],
      atorvastatin: ["lipitor"],
      lisinopril: ["prinivil", "zestril"],
      amlodipine: ["norvasc"],
      omeprazole: ["prilosec"],
      ranitidine: ["zantac"],
      amoxicillin: ["amoxil"],
      ciprofloxacin: ["cipro"],
      doxycycline: ["vibramycin"],
    };

    // Add known variations
    if (abbreviations[lower]) {
      variations.push(...abbreviations[lower]);
    }

    return variations;
  }

  /**
   * Validate medicine object structure
   */
  function validateMedicine(medicine) {
    if (!medicine || typeof medicine !== "object") return false;
    if (!medicine.name || typeof medicine.name !== "string") return false;
    return true;
  }

  /**
   * Client-specific normalization map
   * Maps common variations to standardized form
   */
  const normalizationMap = {
    // Blood Pressure normalization
    "high bp": "High BP",
    "high blood pressure": "High BP",
    "bp high": "High BP",
    hypertension: "High BP",
    "low bp": "Low BP",
    hypotension: "Low BP",

    // Thyroid normalization
    "hyper thyroid": "Hyperthyroid",
    "hyperthyroid": "Hyperthyroid",
    "hypo thyroid": "Hypothyroid",
    "hypothyroid": "Hypothyroid",

    // Allergy normalization
    "drug allergy": "Drug",
    "drug allergen": "Drug",
    "food allergy": "Food",
    "food allergen": "Food",

    // Mental health normalization
    depression: "Depression",
    anxiety: "Anxiety",
    "sleep issues": "Sleep Issues",
    "sleep problem": "Sleep Issues",
    insomnia: "Sleep Issues",

    // Gastro normalization
    acidity: "Acidity",
    gerd: "GERD",
    "acid reflux": "GERD",
    gas: "Gas",
    "abdominal pain": "Abdominal Pain",
    constipation: "Constipation",
    diarrhea: "Loose Stool",
    "loose stool": "Loose Stool",
    nausea: "Nausea",
    vomiting: "Nausea",

    // Respiratory normalization
    sob: "SOB",
    "shortness of breath": "SOB",
    cough: "Cough",
    fever: "Fever",
    asthma: "Asthma",
    wheeze: "Wheeze",
    wheezing: "Wheeze",

    // Cardiac normalization
    "chest pain": "Chest Pain",
    "chest discomfort": "Chest Pain",
    palpitations: "Palpitations",
    "heart palpitations": "Palpitations",
    sweating: "Sweating",
    dizziness: "Dizziness",
    vertigo: "Dizziness",

    // Nervous system normalization
    headache: "Headache",
    "migraine": "Headache",
    "sensory loss": "Sensory Loss",
    paresthesia: "Sensory Loss",
    weakness: "Weakness",
    "muscle weakness": "Weakness",

    // Urinary normalization
    "burning urination": "Burning",
    dysuria: "Burning",
    frequency: "Frequency",
    "urinary frequency": "Frequency",
    polyuria: "Frequency",
    hematuria: "Blood",
    "blood in urine": "Blood",
    "low output": "Low Output",
    "low urine output": "Low Output",
    edema: "Edema",
    swelling: "Edema",
    stones: "Stones",
    "kidney stones": "Stones",
    "urinary stones": "Stones",
    "urinary calculi": "Stones",
    nil: "None",
    "no symptoms": "None",

    // Radiology normalization
    "xray": "X-Ray",
    "x-ray": "X-Ray",
    "ct scan": "CT",
    mri: "MRI",
    ultrasound: "Ultrasound",
    "ultra sound": "Ultrasound",

    // Lab tests normalization
    "blood test": "Blood",
    "blood work": "Blood",
    cbc: "Blood",
    "urine test": "Urine",
    ua: "Urine",
    culture: "Culture",
  };

  /**
   * Normalize value using client-specific mapping
   * Falls back to fuzzy matching if no exact match
   */
  function normalizeValue(input, mapType = "general") {
    if (!input) return null;

    const normalized = String(input).trim().toLowerCase();

    // Check exact match in normalization map
    if (normalizationMap[normalized]) {
      return normalizationMap[normalized];
    }

    // Check fuzzy match in normalization map keys
    for (const [key, value] of Object.entries(normalizationMap)) {
      if (
        levenshteinSimilarity(input, key) > 0.8 ||
        normalized.includes(key) ||
        key.includes(normalized)
      ) {
        return value;
      }
    }

    // Return original if no match found
    return input;
  }

  /**
   * Normalize pain marker coordinates for body zone mapping
   * Validates and clamps x/y percentages to 0-100
   */
  function normalizePainCoordinates(xPercent, yPercent) {
    const x = Math.max(0, Math.min(100, parseFloat(xPercent) || 0));
    const y = Math.max(0, Math.min(100, parseFloat(yPercent) || 0));
    return { x: Math.round(x * 10) / 10, y: Math.round(y * 10) / 10 };
  }

  /**
   * Detect body region from pain marker coordinates
   * Returns body zone name (e.g., "left-upper", "center-middle")
   */
  function detectBodyRegion(xPercent, yPercent) {
    const x = Math.max(0, Math.min(100, xPercent || 0));
    const y = Math.max(0, Math.min(100, yPercent || 0));

    // Determine horizontal zone
    let horizontal = "center";
    if (x < 33.33) horizontal = "left";
    else if (x > 66.67) horizontal = "right";

    // Determine vertical zone
    let vertical = "middle";
    if (y < 33.33) vertical = "upper";
    else if (y > 66.67) vertical = "lower";

    return `${horizontal}-${vertical}`;
  }

  /**
   * Parse frequency, timing, and duration from natural language text
   * Handles patterns like "twice daily", "after food", "for 7 days", "BID", "TID"
   * Returns object with extracted frequency, timing, duration, and duration_type
   */
  function parseFrequencyTimingDuration(text) {
    if (!text || typeof text !== "string") {
      return { frequency: "", timing: "", duration: "", duration_type: "" };
    }

    const lowercaseText = text.toLowerCase().trim();
    let frequency = "";
    let timing = "";
    let duration = "";
    let duration_type = "";

    // Frequency patterns
    const frequencyPatterns = {
      "once daily": "Once Daily",
      "od": "Once Daily",
      "twice daily": "Twice Daily",
      "bd": "Twice Daily",
      "two times a day": "Twice Daily",
      "thrice daily": "Thrice Daily",
      "tid": "Thrice Daily",
      "three times a day": "Thrice Daily",
      "four times a day": "Four Times Daily",
      "qid": "Four Times Daily",
      "every day": "Daily",
      "daily": "Daily",
      "every week": "Weekly",
      "weekly": "Weekly",
      "every month": "Monthly",
      "monthly": "Monthly",
      "as needed": "As Needed",
      "sos": "As Needed",
      "pro re nata": "As Needed",
      "prn": "As Needed",
      "alternate days": "Alternate Days",
      "every other day": "Alternate Days",
    };

    // Timing patterns
    const timingPatterns = {
      "morning": "Morning",
      "evening": "Evening",
      "night": "Night",
      "at night": "Night",
      "before food": "Before Food",
      "after food": "After Food",
      "with food": "With Food",
      "empty stomach": "Empty Stomach",
      "before meals": "Before Meals",
      "after meals": "After Meals",
      "morning and evening": "Morning and Evening",
      "morning evening": "Morning and Evening",
      "for fever": "For Fever",
      "for pain": "For Pain",
      "for cough": "For Cough",
    };

    // Duration patterns
    const durationPatterns = [
      { regex: /(\d+)\s*days?/i, unit: "Days" },
      { regex: /(\d+)\s*weeks?/i, unit: "Weeks" },
      { regex: /(\d+)\s*months?/i, unit: "Months" },
      { regex: /(\d+)\s*hours?/i, unit: "Hours" },
    ];

    // Extract frequency
    for (const [pattern, value] of Object.entries(frequencyPatterns)) {
      if (lowercaseText.includes(pattern)) {
        frequency = value;
        break;
      }
    }

    // Extract timing
    for (const [pattern, value] of Object.entries(timingPatterns)) {
      if (lowercaseText.includes(pattern)) {
        timing = value;
        break;
      }
    }

    // Extract duration
    for (const { regex, unit } of durationPatterns) {
      const match = lowercaseText.match(regex);
      if (match) {
        duration = match[1];
        duration_type = unit;
        break;
      }
    }

    return { frequency, timing, duration, duration_type };
  }

  /**
   * Enhance medicine parsing with NLP frequency/timing/duration extraction
   * Merges natural language extraction with existing fields
   */
  function enrichMedicineWithExtractedData(medicine, rawText) {
    if (!rawText || typeof rawText !== "string") return medicine;

    const extracted = parseFrequencyTimingDuration(rawText);

    // Only override if not already set
    if (!medicine.frequency && extracted.frequency) {
      medicine.frequency = extracted.frequency;
    }
    if (!medicine.timing && extracted.timing) {
      medicine.timing = extracted.timing;
    }
    if (!medicine.duration && extracted.duration) {
      medicine.duration = extracted.duration;
      if (extracted.duration_type) {
        medicine.duration = `${extracted.duration} ${extracted.duration_type}`;
      }
    }

    return medicine;
  }

  /**
   * Public API
   */
  return {
    parseMedicines,
    parseStructuredMedicines,
    parseStructuredMedicine,
    parsePipeSeparatedMedicines,
    parseCommaSeparatedMedicines,
    parseRawMedicineText,
    normalizePillLabel,
    levenshteinSimilarity,
    findBestPillMatch,
    extractMedicineVariations,
    validateMedicine,
    normalizeDosage,
    // New extensions
    normalizeValue,
    normalizePainCoordinates,
    detectBodyRegion,
    normalizationMap,
    // Frequency/Timing/Duration parsing
    parseFrequencyTimingDuration,
    enrichMedicineWithExtractedData,
  };
})();

// Attach to window for iframe access
if (typeof window !== "undefined") {
  window.SchemaNormalizer = SchemaNormalizer;
}

// Support CommonJS if needed
if (typeof module !== "undefined" && module.exports) {
  module.exports = SchemaNormalizer;
}
