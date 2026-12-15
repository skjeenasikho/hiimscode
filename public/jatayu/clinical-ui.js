/**
 * Clinical UI Manager
 * Handles pills, medicine table, pain mapping, progress tracking
 * Exports: window.ClinicalUI
 */

const ClinicalUI = (() => {
  "use strict";

  // Debounce timer for progress recalculation
  let progressDebounceTimer = null;

  /**
   * PILLS MANAGEMENT
   */

  /**
   * Manage single-select pills
   * Clears siblings, applies .selected class
   */
  function selectSinglePill(pillElement) {
    if (!pillElement || !pillElement.dataset.group) return;

    const group = pillElement.dataset.group;
    const container = pillElement.parentElement;

    if (!container) return;

    // Clear other pills in same group
    const siblings = container.querySelectorAll(
      `[data-group="${group}"].pill`
    );
    siblings.forEach((sib) => sib.classList.remove("selected"));

    // Select this pill
    pillElement.classList.add("selected");

    // Dispatch change event
    dispatchPillChangeEvent(pillElement, group);

    // Trigger progress recalculation
    refreshProgress();
  }

  /**
   * Manage multi-select pills
   * Toggles .selected class
   */
  function toggleMultiPill(pillElement) {
    if (!pillElement || !pillElement.dataset.group) return;

    pillElement.classList.toggle("selected");

    // Dispatch change event
    dispatchPillChangeEvent(pillElement, pillElement.dataset.group);

    // Trigger progress recalculation
    refreshProgress();
  }

  /**
   * Dispatch custom change event on pill selection
   */
  function dispatchPillChangeEvent(pillElement, group) {
    if (!pillElement || !group) return;

    const event = new CustomEvent("pillSelected", {
      detail: {
        group,
        value: pillElement.dataset.value,
        label: pillElement.textContent,
        selected: pillElement.classList.contains("selected"),
      },
      bubbles: true,
      cancelable: true,
    });

    pillElement.dispatchEvent(event);
  }

  /**
   * Get selected pills from a group
   */
  function getSelectedPills(group) {
    if (!group) return [];

    const doc = getTargetDocument();
    if (!doc) return [];

    const pills = doc.querySelectorAll(`[data-group="${group}"].pill.selected`);
    return Array.from(pills).map((p) => ({
      value: p.dataset.value,
      label: p.textContent,
    }));
  }

  /**
   * Clear pills selection
   */
  function clearPillSelection(group) {
    if (!group) return;

    const doc = getTargetDocument();
    if (!doc) return;

    const pills = group
      ? doc.querySelectorAll(`[data-group="${group}"].pill.selected`)
      : doc.querySelectorAll(".pill.selected");

    pills.forEach((p) => p.classList.remove("selected"));
  }

  /**
   * MEDICINE TABLE MANAGEMENT
   */

  /**
   * Parse and append medicine rows to table
   * Deduplicate before append; never overwrite clinician data
   * Keep minimum 1 empty row
   */
  function appendMedicineRows(medicinesInput) {
    const doc = getTargetDocument();
    if (!doc) return;

    const table = doc.getElementById("medicineTable");
    if (!table) return;

    const tbody = table.querySelector("tbody");
    if (!tbody) return;

    // Parse medicines using SchemaNormalizer
    const SchemaNorm = getTargetWindow().SchemaNormalizer;
    if (!SchemaNorm) {
      console.warn("SchemaNormalizer not available");
      return;
    }

    const medicines = SchemaNorm.parseMedicines(medicinesInput);
    if (!medicines.length) return;

    // Get existing medicines for deduplication
    const existingMedicines = getExistingMedicines(tbody);

    // Filter duplicates
    const toAdd = medicines.filter((med) => !isDuplicateMedicine(med, existingMedicines));

    if (!toAdd.length) return;

    // Append rows
    toAdd.forEach((med) => {
      addMedicineRow(tbody, med);
    });

    // Ensure minimum 1 empty row
    ensureMinimumEmptyRow(tbody);

    // Trigger progress recalculation
    refreshProgress();
  }

  /**
   * NEW: Append structured medicine rows (already parsed from backend)
   * Used when backend sends medications.medicineTable array
   * FIXED: Reuses first empty row instead of creating new rows for all medicines
   */
  function appendMedicineRowsStructured(medicinesArray) {
    const doc = getTargetDocument();
    if (!doc || !Array.isArray(medicinesArray)) return;

    const table = doc.getElementById("medicineTable");
    if (!table) return;

    const tbody = table.querySelector("tbody");
    if (!tbody) return;

    // Medicines are already parsed - just deduplicate and add
    const existingMedicines = getExistingMedicines(tbody);
    const toAdd = medicinesArray.filter((med) => !isDuplicateMedicine(med, existingMedicines));

    if (!toAdd.length) return;

    console.log(`[FormAutoPopulate] Adding ${toAdd.length} structured medicines to Card 2`);

    // FIXED: Check if first row is empty and reuse it for first medicine
    const rows = tbody.querySelectorAll("tr");
    let firstRowEmpty = false;
    let firstRowIndex = 0;

    if (rows.length > 0) {
      const firstRow = rows[0];
      const inputs = firstRow.querySelectorAll("input");
      let isEmpty = true;
      for (const input of inputs) {
        if (input.value.trim()) {
          isEmpty = false;
          break;
        }
      }
      firstRowEmpty = isEmpty;
    }

    // Populate first row if empty, otherwise create new rows
    toAdd.forEach((med, idx) => {
      if (idx === 0 && firstRowEmpty && rows.length > 0) {
        // Populate first empty row
        populateMedicineRow(rows[0], med);
      } else {
        // Create new rows for remaining medicines
        addMedicineRow(tbody, med);
      }
    });

    ensureMinimumEmptyRow(tbody);
    refreshProgress();
  }

  /**
   * Helper: Populate existing medicine row with data
   */
  function populateMedicineRow(row, medicine) {
    const inputs = row.querySelectorAll("input");
    const fieldMappings = [
      { schemaField: "medicineName", field: "name" },
      { schemaField: "medicineDosage", field: "dosage" },
      { schemaField: "medicineFrequency", field: "frequency" },
      { schemaField: "medicineTiming", field: "timing" },
      { schemaField: "medicineDuration", field: "duration" },
    ];

    inputs.forEach((input, idx) => {
      if (idx < fieldMappings.length) {
        const mapping = fieldMappings[idx];
        const value = medicine[mapping.schemaField] || medicine[mapping.field] || "";
        input.value = value;
        input.dispatchEvent(new Event("input", { bubbles: true }));
        input.dispatchEvent(new Event("change", { bubbles: true }));
      }
    });
  }

  /**
   * Parse and append treatment medicine rows to treatment table (Card 7)
   * This populates prescribed medicines from VoiceDocAI
   * Deduplicate before append; never overwrite clinician data
   * Keep minimum 1 empty row
   */
  function appendTreatmentMedicineRows(medicinesInput) {
    const doc = getTargetDocument();
    if (!doc) return;

    const table = doc.getElementById("treatmentMedicineTable");
    if (!table) {
      console.warn("Treatment medicine table (treatmentMedicineTable) not found");
      return;
    }

    const tbody = table.querySelector("tbody");
    if (!tbody) return;

    // Parse medicines using SchemaNormalizer
    const SchemaNorm = getTargetWindow().SchemaNormalizer;
    if (!SchemaNorm) {
      console.warn("SchemaNormalizer not available");
      return;
    }

    const medicines = SchemaNorm.parseMedicines(medicinesInput);
    if (!medicines.length) {
      console.log("No medicines extracted from input");
      return;
    }

    // Get existing medicines for deduplication
    const existingMedicines = getExistingMedicines(tbody);

    // Filter duplicates
    const toAdd = medicines.filter((med) => !isDuplicateMedicine(med, existingMedicines));

    if (!toAdd.length) {
      console.log("No new treatment medicines to add (all duplicates)");
      return;
    }

    console.log(`[VoiceDocAI] Adding ${toAdd.length} treatment medicines to Card 7 (Prescribed Medicines)`);

    // Append rows
    toAdd.forEach((med) => {
      addMedicineRow(tbody, med);
    });

    // Ensure minimum 1 empty row
    ensureMinimumEmptyRow(tbody);

    // Trigger progress recalculation
    refreshProgress();
  }

  /**
   * NEW: Append structured medicine rows (already parsed from backend)
   * Used when backend sends treatmentPlan.medicines array
   * FIXED: Reuses first empty row instead of creating new rows for all medicines
   */
  function appendTreatmentMedicineRowsStructured(medicinesArray) {
    const doc = getTargetDocument();
    if (!doc || !Array.isArray(medicinesArray)) return;

    const table = doc.getElementById("treatmentMedicineTable");
    if (!table) {
      console.warn("Treatment medicine table (treatmentMedicineTable) not found");
      return;
    }

    const tbody = table.querySelector("tbody");
    if (!tbody) return;

    // Medicines are already parsed - just deduplicate and add
    const existingMedicines = getExistingMedicines(tbody);
    const toAdd = medicinesArray.filter((med) => !isDuplicateMedicine(med, existingMedicines));

    if (!toAdd.length) {
      console.log("[VoiceDocAI] No new treatment medicines to add (all duplicates)");
      return;
    }

    console.log(`[VoiceDocAI] Adding ${toAdd.length} structured treatment medicines to Card 7`);

    // FIXED: Check if first row is empty and reuse it for first medicine
    const rows = tbody.querySelectorAll("tr");
    let firstRowEmpty = false;

    if (rows.length > 0) {
      const firstRow = rows[0];
      const inputs = firstRow.querySelectorAll("input");
      let isEmpty = true;
      for (const input of inputs) {
        if (input.value.trim()) {
          isEmpty = false;
          break;
        }
      }
      firstRowEmpty = isEmpty;
    }

    // Populate first row if empty, otherwise create new rows
    toAdd.forEach((med, idx) => {
      if (idx === 0 && firstRowEmpty && rows.length > 0) {
        // Populate first empty row
        populateMedicineRow(rows[0], med);
      } else {
        // Create new rows for remaining medicines
        addMedicineRow(tbody, med);
      }
    });

    ensureMinimumEmptyRow(tbody);
    refreshProgress();
  }

  /**
   * Get existing medicines from table
   */
  function getExistingMedicines(tbody) {
    const medicines = [];
    const rows = tbody.querySelectorAll("tr");

    rows.forEach((row) => {
      const nameInput = row.querySelector('input[data-field="name"]');
      if (nameInput && nameInput.value.trim()) {
        medicines.push({
          name: nameInput.value.trim().toLowerCase(),
          dosage: (row.querySelector('input[data-field="dosage"]')?.value || "").trim().toLowerCase(),
        });
      }
    });

    return medicines;
  }

  /**
   * Check if medicine is duplicate
   */
  function isDuplicateMedicine(newMed, existing) {
    const newName = (newMed.name || "").trim().toLowerCase();
    const newDosage = (newMed.dosage || "").trim().toLowerCase();

    return existing.some(
      (ex) => ex.name === newName && ex.dosage === newDosage
    );
  }

  /**
   * Add medicine row to table
   */
  function addMedicineRow(tbody, medicine) {
    const row = document.createElement("tr");

    // Map both old format (name, dosage) and new format (medicineName, medicineDosage)
    const fieldMappings = [
      { field: "name", schemaField: "medicineName", placeholder: "Medicine" },
      { field: "dosage", schemaField: "medicineDosage", placeholder: "Dosage" },
      { field: "frequency", schemaField: "medicineFrequency", placeholder: "Frequency" },
      { field: "timing", schemaField: "medicineTiming", placeholder: "Timing" },
      { field: "duration", schemaField: "medicineDuration", placeholder: "Duration" },
    ];

    fieldMappings.forEach((mapping) => {
      const cell = document.createElement("td");
      const input = document.createElement("input");

      input.type = "text";
      input.placeholder = mapping.placeholder;
      input.dataset.field = mapping.field;
      
      // Get value from new schema format first, then fall back to old format
      const value = medicine[mapping.schemaField] || medicine[mapping.field] || "";
      input.value = value;

      // Dispatch change event on input
      input.addEventListener("input", () => {
        input.dispatchEvent(new Event("change", { bubbles: true }));
        refreshProgress();
      });

      cell.appendChild(input);
      row.appendChild(cell);
    });

    // Add delete button
    const deleteCell = document.createElement("td");
    const deleteBtn = document.createElement("button");
    deleteBtn.type = "button";
    deleteBtn.textContent = "Delete";
    deleteBtn.addEventListener("click", () => {
      deleteMedicineRow(row, tbody);
    });

    deleteCell.appendChild(deleteBtn);
    row.appendChild(deleteCell);

    tbody.appendChild(row);
  }

  /**
   * Delete medicine row - always allow deletion, ensureMinimumEmptyRow will add empty row back
   */
  function deleteMedicineRow(row, tbody) {
    row.remove();
    ensureMinimumEmptyRow(tbody);
    refreshProgress();
  }

  /**
   * Ensure at least 1 empty row at bottom
   */
  function ensureMinimumEmptyRow(tbody) {
    const rows = tbody.querySelectorAll("tr");
    let hasEmpty = false;

    for (const row of rows) {
      const inputs = row.querySelectorAll("input");
      let isEmpty = true;

      for (const input of inputs) {
        if (input.value.trim()) {
          isEmpty = false;
          break;
        }
      }

      if (isEmpty) {
        hasEmpty = true;
        break;
      }
    }

    if (!hasEmpty) {
      const newRow = document.createElement("tr");
      const fields = ["name", "dosage", "frequency", "timing", "duration"];

      fields.forEach(() => {
        const cell = document.createElement("td");
        const input = document.createElement("input");
        input.type = "text";
        input.placeholder = "Add medicine";
        input.addEventListener("input", () => {
          input.dispatchEvent(new Event("change", { bubbles: true }));
          ensureMinimumEmptyRow(tbody);
          refreshProgress();
        });

        cell.appendChild(input);
        newRow.appendChild(cell);
      });

      // Add delete button placeholder
      const deleteCell = document.createElement("td");
      const deleteBtn = document.createElement("button");
      deleteBtn.type = "button";
      deleteBtn.textContent = "Delete";
      deleteBtn.addEventListener("click", () => {
        deleteMedicineRow(newRow, tbody);
      });

      deleteCell.appendChild(deleteBtn);
      newRow.appendChild(deleteCell);

      tbody.appendChild(newRow);
    }
  }

  /**
   * PAIN MAPPING
   */

  /**
   * Body zoning system: 8 zones (left/center/right × upper/middle/lower)
   */
  const BODY_ZONES = {
    "left-upper": { xRange: [0, 33.33], yRange: [0, 33.33] },
    "left-middle": { xRange: [0, 33.33], yRange: [33.33, 66.67] },
    "left-lower": { xRange: [0, 33.33], yRange: [66.67, 100] },
    "center-upper": { xRange: [33.33, 66.67], yRange: [0, 33.33] },
    "center-middle": { xRange: [33.33, 66.67], yRange: [33.33, 66.67] },
    "center-lower": { xRange: [33.33, 66.67], yRange: [66.67, 100] },
    "right-upper": { xRange: [66.67, 100], yRange: [0, 33.33] },
    "right-middle": { xRange: [66.67, 100], yRange: [33.33, 66.67] },
    "right-lower": { xRange: [66.67, 100], yRange: [66.67, 100] },
  };

  /**
   * Body regions vocabulary (for detailed mapping)
   */
  const BODY_REGIONS = {
    head: "head",
    neck: "neck",
    left_shoulder: "left_shoulder",
    right_shoulder: "right_shoulder",
    left_elbow: "left_elbow",
    right_elbow: "right_elbow",
    left_wrist: "left_wrist",
    right_wrist: "right_wrist",
    chest: "chest",
    abdomen: "abdomen",
    pelvis: "pelvis",
    left_hip: "left_hip",
    right_hip: "right_hip",
    upper_back: "upper_back",
    lower_back: "lower_back",
    lumbar: "lumbar",
    thoracic: "thoracic",
    cervical: "cervical",
    left_knee: "left_knee",
    right_knee: "right_knee",
    left_ankle: "left_ankle",
    right_ankle: "right_ankle",
  };

  /**
   * Calculate body zone from coordinates
   */
  function calculateBodyZone(xPct, yPct) {
    for (const [zone, range] of Object.entries(BODY_ZONES)) {
      if (
        xPct >= range.xRange[0] &&
        xPct <= range.xRange[1] &&
        yPct >= range.yRange[0] &&
        yPct <= range.yRange[1]
      ) {
        return zone;
      }
    }
    return "center-middle"; // Default
  }

  /**
   * Detect if mark has bilateral symmetry (same location on both sides)
   */
  function hasBilateralSymmetry(marks, newMark) {
    const view = newMark.view;
    const zone = newMark.bodyZone;

    // Check if there's a mark with opposite symmetry
    const opposite = zone
      .replace("left-", "right-")
      .replace("right-", "left-");

    return marks.some(
      (m) =>
        m.view === view &&
        m.bodyZone === opposite &&
        m.type === newMark.type
    );
  }

  /**
   * Initialize pain mapping SVG handlers
   */
  function initPainMapping() {
    const doc = getTargetDocument();
    if (!doc) return;

    const frontSvg = doc.getElementById("painMappingFront");
    const backSvg = doc.getElementById("painMappingBack");

    if (frontSvg) {
      setupPainSvgHandlers(frontSvg, "front");
    }

    if (backSvg) {
      setupPainSvgHandlers(backSvg, "back");
    }
  }

  /**
   * Setup click handlers for pain SVG
   */
  function setupPainSvgHandlers(svg, view) {
    svg.addEventListener("click", (e) => {
      e.preventDefault();
      e.stopPropagation();

      // Get active mark type
      const doc = getTargetDocument();
      const activeType = doc.querySelector(".pain-mark-type.active");
      if (!activeType) return;

      const markType = activeType.textContent.trim().toLowerCase();

      // Get click coordinates as percentage
      const rect = svg.getBoundingClientRect();
      const svgRect = svg.getBoundingClientRect();
      const xPct = ((e.clientX - svgRect.left) / svgRect.width) * 100;
      const yPct = ((e.clientY - svgRect.top) / svgRect.height) * 100;

      // Add mark
      addPainMark(view, markType, xPct, yPct);
      updatePainMarkDisplay(svg, view);
    });

    // Remove mark on marker click
    svg.addEventListener("click", (e) => {
      if (e.target.classList.contains("pain-marker")) {
        e.preventDefault();
        e.stopPropagation();

        const markId = e.target.dataset.markId;
        removePainMark(markId);
        updatePainMarkDisplay(svg, view);
      }
    });
  }

  /**
   * Add pain mark to JSON storage with enhanced metadata
   */
  function addPainMark(view, type, xPct, yPct) {
    const doc = getTargetDocument();
    const marksField = doc.getElementById("painMarks");

    if (!marksField) return;

    let marks = [];
    try {
      marks = JSON.parse(marksField.value || "[]");
    } catch {
      marks = [];
    }

    // Calculate body zone and metadata
    const bodyZone = calculateBodyZone(xPct, yPct);
    const markId = `mark_${Date.now()}_${Math.random()}`;

    const newMark = {
      id: markId,
      view,
      markerType: type,
      bodyZone,
      bodyHalf: bodyZone.includes("left-")
        ? "left"
        : bodyZone.includes("right-")
        ? "right"
        : "center",
      bodyVertical: bodyZone.includes("upper")
        ? "upper"
        : bodyZone.includes("lower")
        ? "lower"
        : "middle",
      quadrant: bodyZone.replace(/-/g, "-"),
      xPercent: Math.round(xPct * 10) / 10,
      yPercent: Math.round(yPct * 10) / 10,
      bilateralSymmetry: false,
    };

    // Check for bilateral symmetry
    newMark.bilateralSymmetry = hasBilateralSymmetry(marks, newMark);

    marks.push(newMark);

    marksField.value = JSON.stringify(marks);
    marksField.dispatchEvent(new Event("change", { bubbles: true }));
  }

  /**
   * Remove pain mark
   */
  function removePainMark(markId) {
    const doc = getTargetDocument();
    const marksField = doc.getElementById("painMarks");

    if (!marksField) return;

    let marks = [];
    try {
      marks = JSON.parse(marksField.value || "[]");
    } catch {
      marks = [];
    }

    marks = marks.filter((m) => m.id !== markId);
    marksField.value = JSON.stringify(marks);
    marksField.dispatchEvent(new Event("change", { bubbles: true }));
  }

  /**
   * Re-render pain marks from hidden #painMarks JSON (after auto-populate)
   */
  function applyPainMarksFromStorage() {
    const doc = getTargetDocument();
    const frontSvg = doc.getElementById("painMappingFront");
    const backSvg = doc.getElementById("painMappingBack");
    if (frontSvg) updatePainMarkDisplay(frontSvg, "front");
    if (backSvg) updatePainMarkDisplay(backSvg, "back");
    updatePainMarkCount();
  }

  /**
   * Therapies list — add / remove / populate
   */
  function createTherapyRow(doc, value) {
    const row = doc.createElement("div");
    row.className = "therapy-row";

    const input = doc.createElement("input");
    input.type = "text";
    input.className = "therapy-input";
    input.placeholder = "Therapy name or notes...";
    input.value = value || "";
    input.addEventListener("input", () => refreshProgress());

    const removeBtn = doc.createElement("button");
    removeBtn.type = "button";
    removeBtn.className = "therapy-remove";
    removeBtn.textContent = "×";
    removeBtn.title = "Remove therapy";
    removeBtn.addEventListener("click", () => {
      row.remove();
      refreshProgress();
    });

    row.appendChild(input);
    row.appendChild(removeBtn);
    return row;
  }

  function addTherapyRow(value) {
    const doc = getTargetDocument();
    const list = doc.getElementById("therapyList");
    if (!list) return;
    list.appendChild(createTherapyRow(doc, value));
    refreshProgress();
  }

  function setTherapies(therapies) {
    const doc = getTargetDocument();
    const list = doc.getElementById("therapyList");
    if (!list || !Array.isArray(therapies)) return;

    list.innerHTML = "";
    therapies.forEach((item) => {
      const val =
        typeof item === "string"
          ? item
          : item.name || item.therapyName || item.title || "";
      if (val) addTherapyRow(val);
    });
    refreshProgress();
  }

  function getTherapies() {
    const doc = getTargetDocument();
    const list = doc.getElementById("therapyList");
    if (!list) return [];
    return Array.from(list.querySelectorAll(".therapy-input"))
      .map((input) => input.value.trim())
      .filter(Boolean);
  }

  function initTherapies() {
    const doc = getTargetDocument();
    const addBtn = doc.getElementById("btnAddTherapy");
    if (!addBtn || addBtn.dataset.bound) return;
    addBtn.dataset.bound = "true";
    addBtn.addEventListener("click", () => addTherapyRow(""));
  }

  /**
   * Update pain mark visual display on SVG
   */
  function updatePainMarkDisplay(svg, view) {
    const doc = getTargetDocument();
    const marksField = doc.getElementById("painMarks");

    if (!marksField) return;

    let marks = [];
    try {
      marks = JSON.parse(marksField.value || "[]");
    } catch {
      marks = [];
    }

    // Clear existing markers
    svg.querySelectorAll(".pain-marker").forEach((m) => m.remove());

    // Filter marks for this view
    const viewMarks = marks.filter((m) => m.view === view);

    // Add markers
    viewMarks.forEach((mark) => {
      const marker = document.createElementNS("http://www.w3.org/2000/svg", "circle");
      marker.classList.add("pain-marker");
      marker.dataset.markId = mark.id;
      // Support both old (xPct/yPct) and new (xPercent/yPercent) field names
      const xPct = mark.xPercent || mark.xPct || 0;
      const yPct = mark.yPercent || mark.yPct || 0;
      marker.cx.baseVal.value = (xPct / 100) * svg.width.baseVal.value;
      marker.cy.baseVal.value = (yPct / 100) * svg.height.baseVal.value;
      marker.r.baseVal.value = 8;

      // Set color based on type
      const typeColors = {
        pain: "#ef5350",
        tenderness: "#ff9800",
        swelling: "#ff9800",
        numbness: "#2196f3",
      };

      marker.setAttribute("fill", typeColors[mark.markerType] || typeColors[mark.type] || "#999");
      marker.setAttribute("stroke", "white");
      marker.setAttribute("stroke-width", "2");
      marker.setAttribute("cursor", "pointer");

      svg.appendChild(marker);
    });

    // Update count
    updatePainMarkCount();
  }

  /**
   * Update pain mark count display
   */
  function updatePainMarkCount() {
    const doc = getTargetDocument();
    const marksField = doc.getElementById("painMarks");
    const countElement = doc.querySelector(".pain-count");

    if (!countElement || !marksField) return;

    let marks = [];
    try {
      marks = JSON.parse(marksField.value || "[]");
    } catch {
      marks = [];
    }

    countElement.textContent = `${marks.length} mark${marks.length !== 1 ? "s" : ""} placed`;
  }

  /**
   * Clear all pain marks
   */
  function clearPainMarks() {
    const doc = getTargetDocument();
    const marksField = doc.getElementById("painMarks");

    if (marksField) {
      marksField.value = "[]";
      marksField.dispatchEvent(new Event("change", { bubbles: true }));
    }

    const frontSvg = doc.getElementById("painMappingFront");
    const backSvg = doc.getElementById("painMappingBack");

    if (frontSvg) {
      frontSvg.querySelectorAll(".pain-marker").forEach((m) => m.remove());
    }

    if (backSvg) {
      backSvg.querySelectorAll(".pain-marker").forEach((m) => m.remove());
    }

    updatePainMarkCount();
    refreshProgress();
  }

  /**
   * PROGRESS TRACKING
   */

  let lastProgressTrackingSchema = null;

  const SECTION_DOM_TO_SCHEMA = {
    "patient-presentation": "patientPresentation",
    medications: "medications",
    "systemic-review": "systemicReview",
    "specialized-history": "specializedHistory",
    "physical-examination": "physicalExamination",
    investigations: "investigations",
    "treatment-plan": "treatmentPlan",
    "progress-monitoring": "progressMonitoring",
  };

  /**
   * Apply progressTracking from JSON (backend-computed) to UI bars/stepper
   * Note: Progress is now calculated from actual DOM state, not from backend progressTracking
   * This function now only applies sectionStatus (badge labels)
   */
  function applyProgressTrackingFromSchema(summary) {
    if (!summary || typeof summary !== "object") return;
    lastProgressTrackingSchema = summary.progressTracking || null;
    if (!lastProgressTrackingSchema) return;

    const doc = getTargetDocument();
    const sectionStatus = lastProgressTrackingSchema.sectionStatus || {};

    updateStepperDisplay();
    // Recalculate and update progress AND badges from actual DOM state
    updateProgressDisplay();
  }

  /**
   * Calculate section completion percentage
   */
  function calculateSectionProgress(sectionId) {
    const doc = getTargetDocument();
    if (!doc) return 0;

    const section = doc.querySelector(`[data-section="${sectionId}"]`);
    if (!section) return 0;

    // Get all form inputs and textareas (but not hidden or pills)
    const inputs = section.querySelectorAll(
      'input:not([type="hidden"]), textarea, select'
    );

    // Get all pill groups in this section
    const pillGroups = section.querySelectorAll('.pills-container');
    const totalElements = inputs.length + pillGroups.length;

    if (totalElements === 0) return 0;

    let filled = 0;

    // Count filled inputs/textareas
    inputs.forEach((input) => {
      if (input.value && input.value.trim()) {
        filled++;
      }
    });

    // Count pill groups that have at least one pill selected
    pillGroups.forEach((pillGroup) => {
      const selectedPills = pillGroup.querySelectorAll('.pill.selected');
      if (selectedPills.length > 0) {
        filled++;
      }
    });

    const percent = Math.round((filled / totalElements) * 100);
    console.log(`[Progress] Section: ${sectionId}, Filled: ${filled}/${totalElements}, Percent: ${percent}%`);
    return percent;
  }

  /**
   * Calculate overall completion percentage
   */
  function calculateOverallProgress() {
    const doc = getTargetDocument();
    if (!doc) return 0;

    const sections = doc.querySelectorAll("#screen-clinical [data-section]");
    if (sections.length === 0) return 0;

    let totalProgress = 0;
    sections.forEach((section) => {
      const sectionId = section.dataset.section;
      totalProgress += calculateSectionProgress(sectionId);
    });

    return Math.round(totalProgress / sections.length);
  }

  /**
   * Update stepper and progress bars
   */
  function updateProgressDisplay() {
    const doc = getTargetDocument();
    if (!doc) return;

    const overallPercent = calculateOverallProgress();

    // Update overall completion bar
    const completionPercent = doc.querySelector(".completion-percent");
    if (completionPercent) {
      completionPercent.textContent = `${overallPercent}%`;
    }

    const progressBarFill = doc.querySelector(".progress-bar-small-fill");
    if (progressBarFill) {
      progressBarFill.style.width = `${overallPercent}%`;
    }

    // Update card progress bars
    const cards = doc.querySelectorAll("[data-section]");
    cards.forEach((card) => {
      const sectionId = card.dataset.section;
      const percent = calculateSectionProgress(sectionId);

      const progressBar = card.querySelector(".progress-bar-fill");
      if (progressBar) {
        progressBar.style.width = `${percent}%`;
      }

      const progressLabel = card.querySelector(".progress-label");
      if (progressLabel) {
        progressLabel.textContent = `${percent}%`;
      }

      // Update card badge status
      const badge = card.querySelector(".card-badge");
      if (badge) {
        badge.classList.remove("not-started", "in-progress", "completed");
        if (percent === 0) {
          badge.classList.add("not-started");
          badge.textContent = "Not Started";
        } else if (percent === 100) {
          badge.classList.add("completed");
          badge.textContent = "Completed";
        } else {
          badge.classList.add("in-progress");
          badge.textContent = "In Progress";
        }
      }
    });

    // Update sections complete count
    const sectionsCountEl = doc.getElementById("sectionsCompleteCount");
    if (sectionsCountEl) {
      const totalSections = 8;
      if (lastProgressTrackingSchema?.completedSections !== undefined) {
        sectionsCountEl.textContent = `${lastProgressTrackingSchema.completedSections} of ${totalSections} sections complete`;
      } else {
        const cards = doc.querySelectorAll("#screen-clinical [data-section]");
        let completed = 0;
        cards.forEach((card) => {
          if (calculateSectionProgress(card.dataset.section) === 100) {
            completed++;
          }
        });
        sectionsCountEl.textContent = `${completed} of ${totalSections} sections complete`;
      }
    }

    // Update stepper
    updateStepperDisplay();
  }

  /**
   * Update 8-step stepper display
   */
  function updateStepperDisplay() {
    const doc = getTargetDocument();
    if (!doc) return;

    // Map sections to stepper steps
    const stepMap = [
      "patient-presentation",
      "medications",
      "systemic-review",
      "specialized-history",
      "physical-examination",
      "investigations",
      "treatment-plan",
      "progress-monitoring",
    ];

    const steps = doc.querySelectorAll(".stepper-step");

    steps.forEach((step, index) => {
      const stepNum = index + 1;
      const sectionId = stepMap[index];
      let percent = 0;
      let statusLabel = "Not Started";

      if (sectionId) {
        percent = calculateSectionProgress(sectionId);
        const schemaKey = SECTION_DOM_TO_SCHEMA[sectionId];
        if (schemaKey && lastProgressTrackingSchema?.sectionStatus?.[schemaKey]) {
          statusLabel = lastProgressTrackingSchema.sectionStatus[schemaKey];
        } else if (percent === 100) {
          statusLabel = "Completed";
        } else if (percent > 0) {
          statusLabel = "In Progress";
        }
      }

      const circle = step.querySelector(".stepper-circle");
      if (circle) circle.textContent = stepNum;

      step.classList.remove("not-started", "in-progress", "completed");
      if (statusLabel === "Completed" || percent === 100) {
        step.classList.add("completed");
      } else if (statusLabel === "In Progress" || percent > 0) {
        step.classList.add("in-progress");
      } else {
        step.classList.add("not-started");
      }

      const status = step.querySelector(".stepper-status");
      if (status) status.textContent = statusLabel;
    });
  }

  /**
   * Refresh progress with debounce
   */
  function refreshProgress() {
    if (progressDebounceTimer) {
      clearTimeout(progressDebounceTimer);
    }

    progressDebounceTimer = setTimeout(() => {
      updateProgressDisplay();
    }, 100);
  }

  /**
   * UTILITY FUNCTIONS
   */

  /**
   * Get target document (iframe or parent)
   */
  function getTargetDocument() {
    try {
      if (typeof document !== "undefined") {
        return document;
      }
    } catch (e) {
      // Silently ignore
    }
    return null;
  }

  /**
   * Get target window (iframe or parent)
   */
  function getTargetWindow() {
    try {
      if (typeof window !== "undefined") {
        return window;
      }
    } catch (e) {
      // Silently ignore
    }
    return null;
  }

  /**
   * Screen navigation: Clinical Assessment → New Appointment
   */
  function showScreen(screenId) {
    const doc = getTargetDocument();
    if (!doc) return;

    const clinical = doc.getElementById("screen-clinical");
    const appointment = doc.getElementById("screen-appointment");

    if (screenId === "appointment") {
      clinical?.classList.remove("screen-active");
      clinical?.classList.add("screen-hidden");
      appointment?.classList.remove("screen-hidden");
      appointment?.classList.add("screen-active");
      window.scrollTo(0, 0);
    } else {
      appointment?.classList.remove("screen-active");
      appointment?.classList.add("screen-hidden");
      clinical?.classList.remove("screen-hidden");
      clinical?.classList.add("screen-active");
      window.scrollTo(0, 0);
    }
  }

  function initScreenNavigation() {
    const doc = getTargetDocument();
    if (!doc) return;

    doc.getElementById("btnSaveContinueClinical")?.addEventListener("click", () => {
      showScreen("appointment");
    });

    doc.getElementById("btnBackToClinical")?.addEventListener("click", () => {
      showScreen("clinical");
    });

    doc.getElementById("btnSaveContinueAppointment")?.addEventListener("click", () => {
      refreshProgress();
    });

    doc.getElementById("btnSaveDraft")?.addEventListener("click", () => {
      refreshProgress();
    });
  }

  /**
   * Gender-based Gynaec / Obs History visibility
   */
  function updateGynaecSection(gender) {
    const doc = getTargetDocument();
    if (!doc) return;

    const section = doc.getElementById("gynaecSection");
    const fields = doc.getElementById("gynaecFields");
    const naMsg = doc.getElementById("gynaecNA");
    if (!section || !fields || !naMsg) return;

    const inputs = fields.querySelectorAll("input, textarea, button.pill");

    section.classList.remove("gynaec-hidden", "gynaec-disabled");

    if (gender === "Female") {
      section.classList.remove("hidden");
      fields.classList.remove("hidden");
      naMsg.classList.add("hidden");
      inputs.forEach((el) => {
        el.disabled = false;
      });
    } else if (gender === "Male") {
      section.classList.remove("hidden");
      fields.classList.add("hidden");
      naMsg.classList.remove("hidden");
      section.classList.add("gynaec-disabled");
      inputs.forEach((el) => {
        el.disabled = true;
      });
    } else {
      section.classList.add("gynaec-hidden");
      fields.classList.add("hidden");
      naMsg.classList.add("hidden");
      inputs.forEach((el) => {
        el.disabled = true;
      });
    }

    refreshProgress();
  }

  function initGenderGynaec() {
    const doc = getTargetDocument();
    if (!doc) return;

    const genderSelect = doc.getElementById("gender");
    if (!genderSelect) return;

    const onChange = () => updateGynaecSection(genderSelect.value);
    genderSelect.addEventListener("change", onChange);
    onChange();
  }

  /**
   * Initialize all UI components
   */
  function init() {
    const doc = getTargetDocument();
    if (!doc) return;

    initScreenNavigation();
    initGenderGynaec();
    initTherapies();

    // Setup pain mapping
    initPainMapping();

    // Setup pain mark type selection
    const markTypes = doc.querySelectorAll(".pain-mark-type");
    markTypes.forEach((type) => {
      type.addEventListener("click", () => {
        markTypes.forEach((t) => t.classList.remove("active"));
        type.classList.add("active");
      });
    });

    // Setup Clear All button
    const clearAllBtn = doc.querySelector(".pain-clear-all");
    if (clearAllBtn) {
      clearAllBtn.addEventListener("click", clearPainMarks);
    }

    // Guard: Only bind pill and add-row listeners once
    if (!window.__clinicalUIBound) {
      window.__clinicalUIBound = true;

      // Setup pill interactions with event delegation (uses document for global scope)
      document.addEventListener("click", (e) => {
        const pill = e.target.closest(".pill");
        if (!pill || !pill.dataset.group) return;
        
        // Determine if single or multi select based on data-group
        const isSingleSelect = isSingleSelectGroup(pill.dataset.group);
        if (isSingleSelect) {
          selectSinglePill(pill);
        } else {
          toggleMultiPill(pill);
        }
      });

      // Setup Add Row button for medicine tables (event delegation for both)
      document.addEventListener("click", (e) => {
        if (e.target && e.target.classList.contains("add-row-btn")) {
          // Find medicine table wrapper (button is sibling, not child)
          const formGroup = e.target.closest(".form-group");
          const tableWrapper = formGroup ? formGroup.querySelector(".medicine-table-wrapper") : null;
          if (tableWrapper) {
            const tbody = tableWrapper.querySelector("table tbody");
            if (tbody) {
              addMedicineRow(tbody, {});
              ensureMinimumEmptyRow(tbody);
              refreshProgress();
            }
          }
        }
      });
    }

    // Initial progress calculation
    updateProgressDisplay();
  }

  /**
   * Check if group is single-select
   */
  function isSingleSelectGroup(group) {
    const singleSelectGroups = [
      "currentMedication",
      "diabetes",
      "bloodPressure",
      "thyroid",
      "stressLevel",
      "balanceSitting",
      "balanceStanding",
      "balanceWalking",
      "painScale",
      "gynaecCycle",
      "gynaecFlow",
    ];
    return singleSelectGroups.includes(group);
  }

  /**
   * Public API
   */
  return {
    init,
    selectSinglePill,
    toggleMultiPill,
    getSelectedPills,
    clearPillSelection,
    appendMedicineRows,
    appendMedicineRowsStructured,
    appendTreatmentMedicineRows,
    appendTreatmentMedicineRowsStructured,
    clearPainMarks,
    updateProgressDisplay,
    refreshProgress,
    initPainMapping,
    showScreen,
    updateGynaecSection,
    applyPainMarksFromStorage,
    applyProgressTrackingFromSchema,
    addTherapyRow,
    setTherapies,
    getTherapies,
  };
})();

// Attach to window for iframe access
if (typeof window !== "undefined") {
  window.ClinicalUI = ClinicalUI;

  // Auto-initialize on DOM ready
  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", () => {
      ClinicalUI.init();
    });
  } else {
    ClinicalUI.init();
  }
}

// Support CommonJS if needed
if (typeof module !== "undefined" && module.exports) {
  module.exports = ClinicalUI;
}
