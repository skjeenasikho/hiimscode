<?php $assessmentType = "general";
$assessmentTitle = "Clinical Assessment Record";
include __DIR__ . "/common/header.php"; ?>
<ul class="nav nav-tabs" role="tablist">
    <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#section1" role="tab"><span class="step">1</span><span class="step-label">Patient Presentation</span>
            <div class="progress">
                <div class="progress-bar bg-success" style="width:0%"></div>
            </div><small class="pct">0%</small>
        </a>
    </li>
    <li class="nav-item"><a class="nav-link " data-toggle="tab" href="#section2" role="tab"><span class="step">2</span><span class="step-label">Medications</span>
            <div class="progress">
                <div class="progress-bar bg-success" style="width:0%"></div>
            </div><small class="pct">0%</small>
        </a>
    </li>
    <li class="nav-item"><a class="nav-link " data-toggle="tab" href="#section3" role="tab"><span class="step">3</span><span class="step-label">Systemic Review</span>
            <div class="progress">
                <div class="progress-bar bg-success" style="width:0%"></div>
            </div><small class="pct">0%</small>
        </a>
    </li>
    <li class="nav-item"><a class="nav-link " data-toggle="tab" href="#section4" role="tab"><span class="step">4</span><span class="step-label">Specialized History</span>
            <div class="progress">
                <div class="progress-bar bg-success" style="width:0%"></div>
            </div><small class="pct">0%</small>
        </a>
    </li>
    <li class="nav-item"><a class="nav-link " data-toggle="tab" href="#section5" role="tab"><span class="step">5</span><span class="step-label">Physical Exam</span>
            <div class="progress">
                <div class="progress-bar bg-success" style="width:0%"></div>
            </div><small class="pct">0%</small>
        </a>
    </li>
    <li class="nav-item"><a class="nav-link " data-toggle="tab" href="#section6" role="tab"><span class="step">6</span><span class="step-label">Investigations</span>
            <div class="progress">
                <div class="progress-bar bg-success" style="width:0%"></div>
            </div><small class="pct">0%</small>
        </a>
    </li>
    <li class="nav-item"><a class="nav-link " data-toggle="tab" href="#section7" role="tab"><span class="step">7</span><span class="step-label">Treatment Plan</span>
            <div class="progress">
                <div class="progress-bar bg-success" style="width:0%"></div>
            </div><small class="pct">0%</small>
        </a>
    </li>
    <li class="nav-item"><a class="nav-link " data-toggle="tab" href="#section8" role="tab"><span class="step">8</span><span class="step-label">Panchkarma Therapies</span>
            <div class="progress">
                <div class="progress-bar bg-success" style="width:0%"></div>
            </div><small class="pct">0%</small>
        </a>
    </li>
</ul>
<div class="tab-content">
    <div class="tab-pane fade show active" data-section="patient-presentation" id="section1" role="tabpanel">

        <div class="card-content row">
            <div class="form-group col-md-12">
                <label for="chiefComplaint">Chief Complaint <span class="text-danger">*</span></label>
                <textarea class="form-control" id="chiefComplaint" minlength="10" name="chiefComplaint" placeholder="Describe main complaint..." required></textarea>
            </div>
            <div class="form-group col-md-6">
                <label for="symptoms">Symptoms <span class="text-danger">*</span></label>
                <textarea class="form-control" id="symptoms" name="symptoms" placeholder="List all symptoms..." required></textarea>
            </div>
            <div class="form-group col-md-6">
                <label for="hpi">History of Present Illness (HPI)</label>
                <textarea class="form-control" id="hpi" name="hpi" placeholder="Onset, duration, progression..." data-progress-ignore></textarea>
            </div>
            <div class="form-group col-md-6" style="display: none;">
                <label for="gender">Gender</label>
                <select class="form-control" id="gender" name="gender">
                    <option value="">Select gender</option>
                    <option value="Male" <?= $patient['gender'] == 'Male' ? 'selected' : '' ?>>Male</option>
                    <option value="Female" <?= $patient['gender'] == 'Female' ? 'selected' : '' ?>>Female</option>
                    <option value="Other">Other</option>
                </select>
            </div>
            <div class="form-group col-md-6">
                <label for="socialHistory">Social History</label>
                <textarea class="form-control" id="socialHistory" name="socialHistory" placeholder="Occupation, lifestyle..." data-progress-ignore></textarea>
            </div>
            <div class="form-group col-md-6">
                <label for="pastMedicalHistory">Past Medical History</label>
                <textarea class="form-control" id="pastMedicalHistory" name="pastMedicalHistory" placeholder="Previous conditions..." data-progress-ignore></textarea>
            </div>
            <div class="form-group col-md-6">
                <label for="familyHistory">Family History</label>
                <textarea class="form-control" id="familyHistory" name="familyHistory" placeholder="Hereditary conditions..." data-progress-ignore></textarea>
            </div>
            <div class="form-group col-md-6">
                <label for="presentationRemarks">Doctor Notes</label>
                <textarea class="form-control" id="presentationRemarks" name="presentationRemarks" placeholder="Additional notes..." data-progress-ignore></textarea>
            </div>
        </div>
    </div>
    <div class="tab-pane fade" data-section="medications" id="section2" role="tabpanel">

        <div class="card-content row">
            <div class="form-group col-md-12">
                <div class="pills-group">
                    <label class="pills-group-label">Current Medication <span class="text-danger">*</span></label>
                    <div class="pills-container" data-required="true" data-label="Current Medication">
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="currentMedication" data-value="YES" type="button">YES</button>
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="currentMedication" data-value="NO" type="button">NO</button>
                    </div>
                </div>
            </div>
            <div class="form-group col-md-12"><label for="doctorNotes">Remarks / Doctor Notes</label><textarea class="form-control" id="doctorNotes" name="doctorNotes" placeholder="Doctor notes on current medications..." data-progress-ignore></textarea></div>
            <div class="form-group col-md-12"><label for="surgeryHistory">Surgery History</label><textarea class="form-control" id="surgeryHistory" name="surgeryHistory" placeholder="Previous hospitalizations..." data-progress-ignore></textarea></div>
        </div>
    </div>
    <div class="tab-pane fade" data-section="systemic-review" id="section3" role="tabpanel">

        <div class="card-content row">
            <div class="form-group col-md-6">
                <div class="pills-group"><label class="pills-group-label">Diabetes</label>
                    <div class="pills-container">
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="diabetes" data-value="YES" type="button">YES</button>
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="diabetes" data-value="NO" type="button">NO</button>
                    </div>
                </div>
            </div>
            <div class="form-group col-md-6"><label for="diabetesNotes">Diabetes Notes</label><textarea class="form-control" id="diabetesNotes" name="diabetesNotes" placeholder="e.g. Type 2, on Metformin, HbA1c 7.2"></textarea></div>
            <div class="form-group col-md-12"><label for="diabetesYears">Years If Diabetic</label><input class="form-control" id="diabetesYears" name="diabetesYears" placeholder="e.g. 5" type="text" /></div>
            <div class="form-group col-md-6">
                <div class="pills-group"><label class="pills-group-label">Blood Pressure</label>
                    <div class="pills-container">
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="bloodPressure" data-value="High BP" type="button">High BP</button>
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="bloodPressure" data-value="Low BP" type="button">Low BP</button>
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="bloodPressure" data-value="No" type="button">No</button>
                    </div>
                </div>
            </div>
            <div class="form-group col-md-6"><label for="bpRemarks">Remarks</label><textarea class="form-control" id="bpRemarks" name="bpRemarks" placeholder="BP remarks..."></textarea></div>
            <div class="form-group col-md-6">
                <div class="pills-group"><label class="pills-group-label">Thyroid Disorder</label>
                    <div class="pills-container">
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="thyroid" data-value="Hypothyroid" type="button">Hypothyroid</button>
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="thyroid" data-value="Hyperthyroid" type="button">Hyperthyroid</button>
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="thyroid" data-value="No" type="button">No</button>
                    </div>
                </div>
            </div>
            <div class="form-group col-md-6"><label for="thyroidRemarks">Remarks</label><textarea class="form-control" id="thyroidRemarks" name="thyroidRemarks" placeholder="Thyroid remarks..."></textarea></div>
            <div class="form-group col-md-6">
                <div class="pills-group"><label class="pills-group-label">Allergy History</label>
                    <div class="pills-container">
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="allergy" data-value="Food" type="button">Food</button>
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="allergy" data-value="Drug" type="button">Drug</button>
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="allergy" data-value="Other" type="button">Other</button>
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="allergy" data-value="None" type="button">None</button>
                    </div>
                </div>
            </div>
            <div class="form-group col-md-6"><label for="allergyDetails">Allergy Details</label><textarea class="form-control" id="allergyDetails" name="allergyDetails" placeholder="Describe allergy reactions..."></textarea></div>
        </div>
    </div>
    <div class="tab-pane fade" data-section="specialized-history" id="section4" role="tabpanel">

        <div class="card-content row">
            <!-- Gynaec / Obs History -->
            <div class="gynaec-section full col-md-12" id="gynaecSection">
                <h3 class="subsection-title">Gynaec / Obs History</h3>
                <div class="gynaec-na hidden" id="gynaecNA">N/A (Male Patient)</div>
                <div class="gynaec-fields" id="gynaecFields">
                    <div class="form-group">
                        <div class="pills-group"><label class="pills-group-label">Cycle</label>
                            <div class="pills-container">
                                <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="gynaecCycle" data-value="Regular" type="button">Regular</button>
                                <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="gynaecCycle" data-value="Irregular" type="button">Irregular</button>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="pills-group"><label class="pills-group-label">Flow</label>
                            <div class="pills-container">
                                <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="gynaecFlow" data-value="Normal" type="button">Normal</button>
                                <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="gynaecFlow" data-value="Heavy" type="button">Heavy</button>
                                <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="gynaecFlow" data-value="Scanty" type="button">Scanty</button>
                            </div>
                        </div>
                    </div>
                    <div class="form-group"><label for="gynaecPain">Pain</label><input class="form-control" id="gynaecPain" name="gynaecPain" placeholder="Pain details..." type="text" /></div>
                    <div class="form-group"><label for="gynaecDischarge">Discharge</label><input class="form-control" id="gynaecDischarge" name="gynaecDischarge" placeholder="Discharge details..." type="text" /></div>
                    <div class="form-group"><label for="gynaecPregnancy">Pregnancy</label><input class="form-control" id="gynaecPregnancy" name="gynaecPregnancy" placeholder="G_P_A_L format..." type="text" /></div>
                    <div class="form-group"><label for="gynaecMiscarriage">Miscarriage</label><input class="form-control" id="gynaecMiscarriage" name="gynaecMiscarriage" placeholder="Miscarriage history..." type="text" /></div>
                    <div class="form-group full" style="grid-column:1/-1"><label for="gynaecRemarks">Remarks</label><textarea class="form-control" id="gynaecRemarks" name="gynaecRemarks" placeholder="Additional gynaec notes..."></textarea></div>
                </div>
            </div>
            <!-- Mental & Psychological Health -->
            <div class="form-group col-md-12">
                <h3 class="subsection-title">
                    Mental &amp; Psychological Health
                </h3>
            </div>

            <!-- Anxiety -->
            <div class="form-group col-md-6">
                <label>Anxiety</label>
                <div class="pills-container">
                    <button type="button" aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="anxiety" data-value="Mild">Mild</button>
                    <button type="button" aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="anxiety" data-value="Moderate">Moderate</button>
                    <button type="button" aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="anxiety" data-value="Severe">Severe</button>
                    <button type="button" aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="anxiety" data-value="None">None</button>
                </div>
            </div>

            <!-- Depression -->
            <div class="form-group col-md-6">
                <label>Depression</label>
                <div class="pills-container">
                    <button type="button" aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="depression" data-value="Mild">Mild</button>
                    <button type="button" aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="depression" data-value="Moderate">Moderate</button>
                    <button type="button" aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="depression" data-value="Severe">Severe</button>
                    <button type="button" aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="depression" data-value="None">None</button>
                </div>
            </div>

            <!-- Sleep Quality -->
            <div class="form-group col-md-6">
                <label>Sleep Quality</label>
                <div class="pills-container">
                    <button type="button" aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="sleepQuality" data-value="Good">Good</button>
                    <button type="button" aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="sleepQuality" data-value="Fair">Fair</button>
                    <button type="button" aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="sleepQuality" data-value="Poor">Poor</button>
                    <button type="button" aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="sleepQuality" data-value="Insomnia">Insomnia</button>
                </div>
            </div>

            <!-- Stress Level -->
            <div class="form-group col-md-6">
                <label>
                    Stress Level <span class="text-danger">*</span>
                </label>
                <div class="pills-container" data-required="true" data-label="Stress Level">
                    <button type="button" aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="stressLevel" data-value="Mild">Mild</button>
                    <button type="button" aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="stressLevel" data-value="Moderate">Moderate</button>
                    <button type="button" aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="stressLevel" data-value="Severe">Severe</button>
                    <button type="button" aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="stressLevel" data-value="None">None</button>
                </div>
            </div>

            <!-- Remarks / Doctor Notes -->
            <div class="form-group col-md-12">
                <label for="mentalHealthRemarks">
                    Remarks / Doctor Notes
                </label>
                <textarea class="form-control" id="mentalHealthRemarks" name="mentalHealthRemarks" rows="3" placeholder="Doctor notes on stress and psychological health..."></textarea>
            </div>
            <!-- Systemic Notes -->
            <div class="form-group full col-md-12">
                <h3 class="subsection-title">Systemic Notes</h3>
            </div>
            <div class="form-group col-md-6">
                <div class="pills-group"><label class="pills-group-label">Gastro</label>
                    <div class="pills-container">
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="gastro" data-value="Acidity" type="button">Acidity</button>
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="gastro" data-value="GERD" type="button">GERD</button>
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="gastro" data-value="Gas" type="button">Gas</button>
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="gastro" data-value="Abdominal Pain" type="button">Abdominal Pain</button>
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="gastro" data-value="Constipation" type="button">Constipation</button>
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="gastro" data-value="Loose Stool" type="button">Loose Stool</button>
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="gastro" data-value="Nausea" type="button">Nausea</button>
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="gastro" data-value="Other" type="button">Other</button>
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="gastro" data-value="None" type="button">None</button>
                    </div>
                </div>
            </div>
            <div class="form-group col-md-6"><label for="gastroRemarks">Remarks / Doctor Notes</label><textarea class="form-control" id="gastroRemarks" name="gastroRemarks" placeholder="Gastro system remarks..."></textarea></div>
            <div class="form-group col-md-6">
                <div class="pills-group"><label class="pills-group-label">Respiratory</label>
                    <div class="pills-container">
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="respiratory" data-value="SOB" type="button">SOB</button>
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="respiratory" data-value="Cough" type="button">Cough</button>
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="respiratory" data-value="Fever" type="button">Fever</button>
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="respiratory" data-value="Asthma" type="button">Asthma</button>
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="respiratory" data-value="Wheeze" type="button">Wheeze</button>
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="respiratory" data-value="Other" type="button">Other</button>
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="respiratory" data-value="None" type="button">None</button>
                    </div>
                </div>
            </div>
            <div class="form-group col-md-6"><label for="respiratoryRemarks">Remarks</label><textarea class="form-control" id="respiratoryRemarks" name="respiratoryRemarks" placeholder="Respiratory system remarks..."></textarea></div>
            <div class="form-group col-md-6">
                <div class="pills-group"><label class="pills-group-label">Cardiac</label>
                    <div class="pills-container">
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="cardiac" data-value="Chest Pain" type="button">Chest Pain</button>
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="cardiac" data-value="Palpitations" type="button">Palpitations</button>
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="cardiac" data-value="Sweating" type="button">Sweating</button>
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="cardiac" data-value="Dizziness" type="button">Dizziness</button>
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="cardiac" data-value="Other" type="button">Other</button>
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="cardiac" data-value="None" type="button">None</button>
                    </div>
                </div>
            </div>
            <div class="form-group col-md-6"><label for="cardiacRemarks">Remarks</label><textarea class="form-control" id="cardiacRemarks" name="cardiacRemarks" placeholder="Cardiac system remarks..."></textarea></div>
            <div class="form-group col-md-6">
                <div class="pills-group"><label class="pills-group-label">Nervous System</label>
                    <div class="pills-container">
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="nervous" data-value="Headache" type="button">Headache</button>
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="nervous" data-value="Sensory Loss" type="button">Sensory Loss</button>
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="nervous" data-value="Weakness" type="button">Weakness</button>
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="nervous" data-value="Other" type="button">Other</button>
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="nervous" data-value="None" type="button">None</button>
                    </div>
                </div>
            </div>
            <div class="form-group col-md-6"><label for="nervousRemarks">Remarks</label><textarea class="form-control" id="nervousRemarks" name="nervousRemarks" placeholder="Nervous system remarks..."></textarea></div>
            <div class="form-group col-md-6">
                <div class="pills-group"><label class="pills-group-label">Urinary System</label>
                    <div class="pills-container">
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="urinary" data-value="Burning" type="button">Burning</button>
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="urinary" data-value="Frequency" type="button">Frequency</button>
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="urinary" data-value="Blood" type="button">Blood</button>
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="urinary" data-value="Low Output" type="button">Low Output</button>
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="urinary" data-value="Edema" type="button">Edema</button>
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="urinary" data-value="Stones" type="button">Stones</button>
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="urinary" data-value="Other" type="button">Other</button>
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="urinary" data-value="None" type="button">None</button>
                    </div>
                </div>
            </div>
            <div class="form-group col-md-6"><label for="urinaryRemarks">Remarks</label><textarea class="form-control" id="urinaryRemarks" name="urinaryRemarks" placeholder="Urinary system remarks..."></textarea></div>
        </div>
    </div>
    <div class="tab-pane fade" data-section="physical-examination" id="section5" role="tabpanel">

        <div class="card-content row">
            <h3 class="subsection-title col-md-12 mx-3">Balance and Mobility</h3>
            <div class="form-group full balance-row col-md-12">
                <div class="pills-group"><label class="pills-group-label">Sitting <span class="text-danger">*</span></label>
                    <div class="pills-container" data-required="true" data-label="Sitting">
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="balanceSitting" data-value="Normal" type="button">Normal</button>
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="balanceSitting" data-value="Abnormal" type="button">Abnormal</button>
                    </div>
                </div>
                <div class="pills-group"><label class="pills-group-label">Standing <span class="text-danger">*</span></label>
                    <div class="pills-container" data-required="true" data-label="Standing">
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="balanceStanding" data-value="Normal" type="button">Normal</button>
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="balanceStanding" data-value="Abnormal" type="button">Abnormal</button>
                    </div>
                </div>
                <div class="pills-group"><label class="pills-group-label">Walking <span class="text-danger">*</span></label>
                    <div class="pills-container" data-required="true" data-label="Walking">
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="balanceWalking" data-value="Normal" type="button">Normal</button>
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="balanceWalking" data-value="Abnormal" type="button">Abnormal</button>
                    </div>
                </div>
                <div class="form-group remarks-box"><label for="balanceRemarks">Remarks</label><textarea class="form-control" id="balanceRemarks" name="balanceRemarks" placeholder="Notes..." data-progress-ignore></textarea></div>
            </div>
            <h3 class="subsection-title col-md-12 mx-3">Pain Assessment</h3>
            <div class="form-group col-md-5"><label for="painSite">Pain Site</label><input class="form-control" id="painSite" name="painSite" placeholder="e.g. Lower back, right knee..." type="text" data-progress-ignore /></div>
            <div class="form-group col-md-7">
                <div class="pills-group"><label class="pills-group-label">Pain Scale (0–10)</label>
                    <small style="color:var(--text-secondary);font-size:12px;">Score 10 — Worst possible pain</small>
                    <div class="pills-container" data-progress-ignore>
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="painScale" data-value="0" type="button">0</button><button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="painScale" data-value="1" type="button">1</button>
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="painScale" data-value="2" type="button">2</button><button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="painScale" data-value="3" type="button">3</button>
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="painScale" data-value="4" type="button">4</button><button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="painScale" data-value="5" type="button">5</button>
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="painScale" data-value="6" type="button">6</button><button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="painScale" data-value="7" type="button">7</button>
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="painScale" data-value="8" type="button">8</button><button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="painScale" data-value="9" type="button">9</button>
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="painScale" data-value="10" type="button">10</button>
                    </div>
                </div>
            </div>
            <div class="pain-section full col-md-12">
                <p class="pain-instructions">Click on the body diagram to mark pain areas. Click on a marker to remove it.</p>
                <div class="pain-controls">
                    <div class="pain-mark-type pain active"><span class="pain-mark-indicator"></span> Pain / Tenderness</div>
                    <div class="pain-mark-type swelling"><span class="pain-mark-indicator"></span> Swelling</div>
                    <div class="pain-mark-type numbness"><span class="pain-mark-indicator"></span> Numbness</div>
                    <button class="pain-clear-all btn btn-sm btn-outline-secondary" type="button">Clear All</button>
                    <span class="pain-count">0 marks placed</span>
                </div>
                <div class="pain-layout mt-3">
                    <?php
                    $isMale = strtolower($patient['gender']) === 'male';

                    $im = $isMale ? 'maleBodyFrontView' : 'femaleBodyFrontView';
                    $im1 = $isMale ? 'maleBodyBackView' : 'femaleBodyBackView';
                    ?>
                    <div class="pain-diagram-container">
                        <div class="pain-svg-wrapper">
                            <div class="pain-image-container" data-view="front">
                                <img src="<?= base_url("public/jatayu/{$im}.svg") ?>"
                                    alt="Front View" id="painMappingFront" draggable="false">
                                <div class="pain-overlay"></div>
                            </div>
                            <div class="pain-svg-label text-center">
                                Front View
                            </div>
                        </div>

                        <div class="pain-svg-wrapper">
                            <div class="pain-image-container" data-view="back">
                                <img src="<?= base_url("public/jatayu/{$im1}.svg") ?>"
                                    alt="Back View" id="painMappingBack" draggable="false">
                                <div class="pain-overlay"></div>
                            </div>
                            <div class="pain-svg-label text-center">
                                Back View
                            </div>
                        </div>
                    </div>

                    <div class="pain-note">
                        <label style="font-weight: 600;">Legend</label>
                        <div class="pain-legend">
                            <span><i style="background:#ef4444;"></i> Pain / Tenderness</span>
                            <span><i style="background:#f59e0b;"></i> Swelling</span>
                            <span><i style="background:#3b82f6;"></i> Numbness</span>
                        </div>
                        <br>
                        <label for="painLocationNotes" style="font-weight: 600;">Pain Location Notes</label><textarea class="form-control" id="painLocationNotes" name="painLocationNotes" placeholder="e.g. Lower back (L4-L5), right knee lateral..." data-progress-ignore></textarea>
                    </div>
                </div>
                <input id="painMarks" type="hidden" name="painMarks" value="[]" />
            </div>
            <div class="form-group full col-md-12">
                <h3 class="subsection-title">Ashta Vidha Pariksha</h3>
            </div>
            <div class="ayur-grid full col-md-12">
                <div class="form-group">
                    <label for="tongue">Tongue (Jihwa) <span class="text-danger">*</span></label>
                    <input class="form-control" id="tongue" name="tongue" placeholder="Appearance..." type="text" required />
                </div>
                <div class="form-group">
                    <label for="pulse">Pulse (Nadi) <span class="text-danger">*</span></label>
                    <input class="form-control" id="pulse" name="pulse" placeholder="Quality, Rate..." type="text" required />
                </div>
                <div class="form-group">
                    <label for="eyes">Eyes (Drishti)</label>
                    <input class="form-control" id="eyes" name="eyes" placeholder="Observations..." type="text" data-progress-ignore />
                </div>
                <div class="form-group">
                    <label for="nails">Nails (Nakha)</label>
                    <input class="form-control" id="nails" name="nails" placeholder="Color, Texture..." type="text" data-progress-ignore />
                </div>
                <div class="form-group">
                    <label for="pittaNotes">Pitta</label>
                    <input class="form-control" id="pittaNotes" name="pittaNotes" placeholder="Assessment..." type="text" data-progress-ignore />
                </div>
                <div class="form-group">
                    <label for="kaphaNotes">Kapha</label>
                    <input class="form-control" id="kaphaNotes" name="kaphaNotes" placeholder="Assessment..." type="text" data-progress-ignore />
                </div>
                <div class="form-group">
                    <label for="vataNotes">Dosha-Vata</label>
                    <textarea class="form-control" id="vataNotes" name="vataNotes" placeholder="Assessment..." data-progress-ignore></textarea>
                </div>
                <div class="form-group">
                    <label for="overallPrakriti">Overall Prakriti <span class="text-danger">*</span></label>
                    <textarea class="form-control" id="overallPrakriti" name="overallPrakriti" placeholder="Constitution..." required></textarea>
                </div>
            </div>
        </div>
    </div>
    <div class="tab-pane fade" data-section="investigations" id="section6" role="tabpanel">

        <div class="card-content row">
            <div class="investigation-column col-md-12">
                <div class="form-group">
                    <div class="pills-group"><label class="pills-group-label">Viral markers <span class="text-danger">*</span></label>
                        <div class="pills-container" data-required="true" data-label="Viral markers">
                            <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="viral" data-value="hepatitis_b" type="button">Hepatitis B</button>
                            <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="viral" data-value="hepatitis_c" type="button">Hepatitis C</button>
                            <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="viral" data-value="hiv" type="button">HIV</button>
                            <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="viral" data-value="None" type="button">None</button>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label for="viralRemarks">Viral Remarks </label>
                    <textarea class="form-control" id="viralRemarks" name="viralRemarks" placeholder="Remarks on viral markers..."></textarea>
                </div>
            </div>
            <div class="investigation-column col-md-6">
                <div class="form-group">
                    <div class="pills-group"><label class="pills-group-label">Radiology Findings</label>
                        <div class="pills-container" data-progress-ignore>
                            <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="radiology" data-value="X-Ray" type="button">X-Ray</button>
                            <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="radiology" data-value="MRI" type="button">MRI</button>
                            <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="radiology" data-value="Ultrasound" type="button">Ultrasound</button>
                            <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="radiology" data-value="Other" type="button">Other</button>
                            <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="radiology" data-value="None" type="button">None</button>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label for="radiologyRemarks">Radiology Remarks</label>
                    <textarea class="form-control" id="radiologyRemarks" name="radiologyRemarks" placeholder="Remarks on radiology findings..." data-progress-ignore></textarea>
                </div>
                <div class="form-group">
                    <label for="provisionalDiagnosis">Provisional Diagnosis</label>
                    <textarea class="form-control" id="provisionalDiagnosis" name="provisionalDiagnosis" placeholder="Working diagnosis..." data-progress-ignore></textarea>
                </div>
            </div>
            <div class="investigation-column col-md-6">
                <div class="form-group">
                    <div class="pills-group"><label class="pills-group-label">Laboratory Tests</label>
                        <div class="pills-container" data-progress-ignore>
                            <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="laboratory" data-value="Blood" type="button">Blood</button>
                            <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="laboratory" data-value="Urine" type="button">Urine</button>
                            <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="laboratory" data-value="Culture" type="button">Culture</button>
                            <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="laboratory" data-value="Other" type="button">Other</button>
                            <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="laboratory" data-value="None" type="button">None</button>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label for="labTestsPrescribed">Lab Tests Prescribed By Doctor</label>
                    <textarea class="form-control" id="labTestsPrescribed" name="labTestsPrescribed" placeholder="e.g. CBC, LFT, RFT, HbA1c..." data-progress-ignore></textarea>
                </div>
                <div class="form-group">
                    <label for="finalDiagnosis">Final Diagnosis <span class="text-danger">*</span></label>
                    <textarea class="form-control" id="finalDiagnosis" name="finalDiagnosis" placeholder="Confirmed diagnosis after investigations..." required></textarea>
                </div>
            </div>
        </div>
    </div>
    <div class="tab-pane fade" data-section="treatment-plan" id="section7" role="tabpanel">

        <div class="card-content row">
            <div class="form-group col-md-6"><label for="patientEducation">Patient Education</label><textarea class="form-control" id="patientEducation" name="patientEducation" placeholder="Patient education and advice..." data-progress-ignore></textarea></div>
            <div class="form-group col-md-12">
                <label>Prescribed Medicines</label>
                <div class="medicine-table-wrapper table-responsive">
                    <table class="medicine-table table table-bordered table-sm" id="treatmentMedicineTable">
                        <thead>
                            <tr>
                                <th>Medicine</th>
                                <th>Qty</th>
                                <th>Dosage</th>
                                <th>Frequency</th>
                                <th>Days</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <select class="form-control add-medicine-initial" data-field="medicine" name="medicine[]"> <?php /* onchange="addQtyByProduct(this)"*/ ?>
                                        <option value="">--Select--</option>
                                        <?php
                                        if ($medicine) {
                                            foreach ($medicine as $key => $value) {
                                                $label = str_replace('_', ' ', $key);
                                                echo "<optgroup label='{$label}'>";
                                                foreach ($value as $childKey => $childValue) {
                                                    echo "<option value=\"{$childValue->id}__{$childValue->name}\" labelType=\"{$label}\" qty=\"{$childValue->remaining_quantity}\" price=\"{$childValue->price}\" {$selected}>{$childValue->name}</option>";
                                                }
                                                echo "</optgroup>";
                                            }
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td>
                                    <select class="form-control" data-field="qty" name="qty[]">
                                        <option value="">--Select--</option>
                                    </select>
                                </td>
                                <td>
                                    <select name="dosage[]" data-field="dosage" id="dosage" class="form-control">
                                        <option value="">--select--</option>
                                        <option value="Tablet">Tablet</option>
                                        <option value="1/4">1/4</option>
                                        <option value="1/2-Spoon :2.5ml">1/2-Spoon :2.5ml</option>
                                        <option value="1-Spoon :5ml">1-Spoon :5ml</option>
                                        <option value="2-Spoon :10ml">2-Spoon :10ml</option>
                                        <option value="3-Spoon :15ml">3-Spoon :15ml</option>
                                        <option value="4-Spoon :20ml">4-Spoon :20ml</option>
                                        <option value="10-Mg">10-Mg</option>
                                        <option value="20-Mg">20-Mg</option>
                                        <option value="30-Mg">30-Mg</option>
                                        <option value="50-Mg">50-Mg</option>
                                        <option value="100-Mg">100-Mg</option>
                                        <option value="150-Mg">150-Mg</option>
                                        <option value="200-Mg">200-Mg</option>
                                        <option value="250-Mg">250-Mg</option>
                                        <option value="300-Mg">300-Mg</option>
                                        <option value="500-Mg">500-Mg</option>
                                        <option value="5 Drop">5 Drop</option>
                                        <option value="10 Drop">10 Drop</option>
                                        <option value="15 Drop">15 Drop</option>
                                        <option value="20 Drop">20 Drop</option>
                                        <option value="25 Drop">25 Drop</option>
                                        <option value="30 Drop">30 Drop</option>
                                        <option value="35 Drop">35 Drop</option>
                                        <option value="40 Drop">40 Drop</option>
                                    </select>
                                </td>
                                <td>
                                    <select name="frequency[]" data-field="frequency" id="frequency" class="form-control">
                                        <option value="">--select--</option>
                                        <option value="1-1-1">1-1-1</option>
                                        <option value="1-0-1">1-0-1</option>
                                        <option value="1-1-0">1-1-0</option>
                                        <option value="0-1-1">0-1-1</option>
                                        <option value="0-0-1">0-0-1</option>
                                        <option value="1-0-0">1-0-0</option>
                                        <option value="2-2-2">2-2-2</option>
                                        <option value="2-0-2">2-0-2</option>
                                        <option value="0-0-2">0-0-2</option>
                                    </select>
                                </td>
                                <td>
                                    <input class="form-control" data-field="duration" name="duration[]" placeholder="Days" type="text" />
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-outline-secondary" type="button">Delete</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <button class="medicine-table add-row-btn btn btn-sm btn-outline-secondary" type="button">+ Add Row</button>
            </div>
            <div class="form-group col-md-12">
                <label for="dietAdvice">Diet Advice <span class="text-danger">*</span></label>
                <textarea class="form-control" id="dietAdvice" name="dietAdvice" placeholder="Pathya-Apathya..." required></textarea>
            </div>
            <div class="form-group col-md-6">
                <label for="lifestyleChanges">Lifestyle Changes</label>
                <textarea class="form-control" id="lifestyleChanges" name="lifestyleChanges" placeholder="Sleep, exercise..." data-progress-ignore></textarea>
            </div>
            <div class="form-group col-md-6">
                <label for="yogaPranayama">Yoga / Pranayama</label>
                <textarea class="form-control" id="yogaPranayama" name="yogaPranayama" placeholder="Specific asanas..." data-progress-ignore></textarea>
            </div>
        </div>
    </div>
    <div class="tab-pane fade" data-section="panchkarma-therapies" id="section8" role="tabpanel">

        <div class="card-content row">
            <div class="form-group col-md-12">
                <label>Panchkarma Therapies</label>
                <div class="medicine-table-wrapper table-responsive">
                    <table class="medicine-table table table-bordered table-sm" id="panchkarmaTable">
                        <thead>
                            <tr>
                                <th>Therapy</th>
                                <th>No of Therapy or Naturopathy</th>
                                <th>Therapist</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <select class="form-control add-panchkarma-initial" data-field="therapy" name="therapy[]">
                                        <option value="">--Select--</option>
                                        <?php
                                        if ($panchKarma) {
                                            foreach ($panchKarma as $key => $value) {
                                                echo "<option value='{$value->id}__{$value->name}'>{$value->name}</option>";
                                            }
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td>
                                    <select class="form-control" data-field="qty" name="therapy_qty[]">
                                        <option value="">--Select--</option>
                                        <?php
                                        for ($i = 1; $i <= 10; $i++) {
                                            echo "<option value='{$i}'>{$i}</option>";
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td>
                                    <select name="therapist[]" data-field="therapist" class="form-control">
                                        <option value="">--Select--</option>
                                        <?php
                                        foreach ($therapists as $value) {
                                            echo "<option value='{$value->id}__{$value->name}'>{$value->name}</option>";
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-outline-secondary" type="button">Delete</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <button class="medicine-table add-row-btn btn btn-sm btn-outline-secondary" type="button">+ Add Row</button>
            </div>
            <div class="form-group col-md-12">
                <div class="pills-group"><label class="pills-group-label">Patient Referred To <span class="text-danger">*</span></label>
                    <div class="pills-container" data-required="true" data-label="Patient Referred To">
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="referred" data-value="Follow-ups" type="button">Follow Ups</button>
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="referred" data-value="IPD-Admission" type="button">IPD Admission</button>
                        <button aria-pressed="false" class="pill btn btn-sm btn-outline-secondary" data-group="referred" data-value="Day-Care-Admission" type="button">Day Care Admission</button>
                    </div>
                </div>
            </div>
        </div>
    </div>


</div>
<?php include __DIR__ . "/common/footer.php"; ?>