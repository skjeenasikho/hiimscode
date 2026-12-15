<?php $assessmentType = "kidney_disease";
$assessmentTitle = "Kidney Disease Assessment";
include __DIR__ . "/common/header.php"; ?>
<ul class="nav nav-tabs" role="tablist">
    <li class="nav-item"><a class="nav-link active" href="#section1" role="tab"><span class="step">1</span><span class="step-label">Chief Complaints</span>
            <div class="progress">
                <div class="progress-bar bg-success" style="width:0%"></div>
            </div><small class="pct">0%</small>
        </a></li>
    <li class="nav-item"><a class="nav-link" href="#section2" role="tab"><span class="step">2</span><span class="step-label">History</span>
            <div class="progress">
                <div class="progress-bar bg-success" style="width:0%"></div>
            </div><small class="pct">0%</small>
        </a></li>
    <li class="nav-item"><a class="nav-link" href="#section3" role="tab"><span class="step">3</span><span class="step-label">General Examination</span>
            <div class="progress">
                <div class="progress-bar bg-success" style="width:0%"></div>
            </div><small class="pct">0%</small>
        </a></li>
    <li class="nav-item"><a class="nav-link" href="#section4" role="tab"><span class="step">4</span><span class="step-label">Systemic Examination — Renal / Abdomen</span>
            <div class="progress">
                <div class="progress-bar bg-success" style="width:0%"></div>
            </div><small class="pct">0%</small>
        </a></li>
    <li class="nav-item"><a class="nav-link" href="#section5" role="tab"><span class="step">5</span><span class="step-label">Ayurveda Assessment</span>
            <div class="progress">
                <div class="progress-bar bg-success" style="width:0%"></div>
            </div><small class="pct">0%</small>
        </a></li>
    <li class="nav-item"><a class="nav-link" href="#section6" role="tab"><span class="step">6</span><span class="step-label">Investigations</span>
            <div class="progress">
                <div class="progress-bar bg-success" style="width:0%"></div>
            </div><small class="pct">0%</small>
        </a></li>
    <li class="nav-item"><a class="nav-link" href="#section7" role="tab"><span class="step">7</span><span class="step-label">Diagnosis</span>
            <div class="progress">
                <div class="progress-bar bg-success" style="width:0%"></div>
            </div><small class="pct">0%</small>
        </a></li>
    <li class="nav-item"><a class="nav-link" href="#section8" role="tab"><span class="step">8</span><span class="step-label">Treatment Plan</span>
            <div class="progress">
                <div class="progress-bar bg-success" style="width:0%"></div>
            </div><small class="pct">0%</small>
        </a></li>
    <li class="nav-item"><a class="nav-link" href="#section9" role="tab"><span class="step">9</span><span class="step-label">Advice / Follow-up</span>
            <div class="progress">
                <div class="progress-bar bg-success" style="width:0%"></div>
            </div><small class="pct">0%</small>
        </a></li>
</ul>
<div class="tab-content disease-form">
    <div class="tab-pane fade show active" id="section1" role="tabpanel" data-section="Chief Complaints" data-disease-section="Chief Complaints">
        <div class="sbody">
            <div class="fld s1"><label class="lbl">Chief Complaints</label>
                <div class="checks c4"><label class="chk"><input class="clinical-check" id="kidney_1_1" type="checkbox" value="Facial / pedal edema" /> Facial / pedal edema</label><label class="chk"><input class="clinical-check" id="kidney_1_2" type="checkbox" value="Frothy urine" /> Frothy urine</label><label class="chk"><input class="clinical-check" id="kidney_1_3" type="checkbox" value="Hematuria" /> Hematuria</label><label class="chk"><input class="clinical-check" id="kidney_1_4" type="checkbox" value="Oliguria / Anuria" /> Oliguria / Anuria</label><label class="chk"><input class="clinical-check" id="kidney_1_5" type="checkbox" value="Dysuria / burning" /> Dysuria / burning</label><label class="chk"><input class="clinical-check" id="kidney_1_6" type="checkbox" value="Flank pain (uni/bilateral)" /> Flank pain
                        (uni/bilateral)</label><label class="chk"><input class="clinical-check" id="kidney_1_7" type="checkbox" value="Nocturia" />
                        Nocturia</label><label class="chk"><input class="clinical-check" id="kidney_1_8" type="checkbox" value="Polyuria" />
                        Polyuria</label><label class="chk"><input class="clinical-check" id="kidney_1_9" type="checkbox" value="Hypertension" />
                        Hypertension</label><label class="chk"><input class="clinical-check" id="kidney_1_10" type="checkbox" value="Fatigue / weakness" />
                        Fatigue / weakness</label><label class="chk"><input class="clinical-check" id="kidney_1_11" type="checkbox" value="Nausea / vomiting" /> Nausea / vomiting</label><label class="chk"><input class="clinical-check" id="kidney_1_12" type="checkbox" value="Breathlessness" /> Breathlessness</label><label class="chk"><input class="clinical-check" id="kidney_1_13" type="checkbox" value="Recurrent UTI" /> Recurrent UTI</label><label class="chk"><input class="clinical-check" id="kidney_1_14" type="checkbox" value="Renal colic" /> Renal colic</label><label class="chk"><input class="clinical-check" id="kidney_1_15" type="checkbox" value="Passage of gravel/stones" /> Passage of gravel/stones</label><label class="chk"><input class="clinical-check" id="kidney_1_16" type="checkbox" value="Others" /> Others</label></div>
            </div>
            <div class="fld s1"><label class="lbl">Other complaints</label><input class="form-control" id="kidney_1_17" placeholder="Specify other complaints" type="text" /></div>
            <div class="fld s1"><label class="lbl">Duration &amp; Details</label><textarea class="form-control" id="kidney_1_18" placeholder="" rows="2"></textarea></div>
            <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" id="kidney_1_19" placeholder="Remarks" rows="9"></textarea></div>
        </div>
    </div>
    <div class="tab-pane fade" id="section2" role="tabpanel" data-section="History" data-disease-section="History">
        <div class="sbody">
            <div class="fld s1"><label class="lbl">HOPI: History of Present Illness</label><textarea class="form-control" id="kidney_2_1" placeholder="" rows="3"></textarea></div>
            <div class="conds" style="--n:3">
                <div class="chead">
                    <div class="ch">H/O Diabetes Mellitus</div>
                    <div class="ch">H/O Hypertension</div>
                    <div class="ch">H/O Kidney Stones</div>
                </div>
                <div class="cbody">
                    <div data-h="H/O Diabetes Mellitus"><select class="form-control" id="kidney_2_2">
                            <option value="">--select--</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select><textarea class="form-control" id="kidney_2_3" placeholder="Remarks" rows="3"></textarea></div>
                    <div data-h="H/O Hypertension"><select class="form-control" id="kidney_2_4">
                            <option value="">--select--</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select><textarea class="form-control" id="kidney_2_5" placeholder="Remarks" rows="3"></textarea></div>
                    <div data-h="H/O Kidney Stones"><select class="form-control" id="kidney_2_6">
                            <option value="">--select--</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select><textarea class="form-control" id="kidney_2_7" placeholder="Remarks" rows="3"></textarea></div>
                </div>
            </div>
            <div class="row g2">
                <div class="fld s1"><label class="lbl">Diabetes — Duration</label><input class="form-control" id="kidney_2_8" placeholder="" type="text" /></div>
                <div class="fld s1"><label class="lbl">Hypertension — Duration</label><input class="form-control" id="kidney_2_9" placeholder="" type="text" /></div>
            </div>
            <div class="row g3">
                <div class="fld s1"><label class="lbl">NSAID / Nephrotoxic drugs</label><textarea class="form-control" id="kidney_2_10" placeholder="" rows="2"></textarea></div>
                <div class="fld s1"><label class="lbl">Family H/O Renal Disease</label><textarea class="form-control" id="kidney_2_11" placeholder="" rows="2"></textarea></div>
                <div class="fld s1"><label class="lbl">H/O UTI / Pyelonephritis</label><textarea class="form-control" id="kidney_2_12" placeholder="" rows="2"></textarea></div>
            </div>
            <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" id="kidney_2_13" placeholder="Remarks" rows="9"></textarea></div>
        </div>
    </div>
    <div class="tab-pane fade" id="section3" role="tabpanel" data-section="General Examination" data-disease-section="General Examination">
        <div class="sbody">
            <div class="fld s1"><label class="lbl">Findings</label>
                <div class="checks c4"><label class="chk"><input class="clinical-check" id="kidney_3_1" type="checkbox" value="Pallor (+/−)" /> Pallor (+/−)</label><label class="chk"><input class="clinical-check" id="kidney_3_2" type="checkbox" value="Facial puffiness" /> Facial puffiness</label><label class="chk"><input class="clinical-check" id="kidney_3_3" type="checkbox" value="Pedal edema (pitting/non-pitting)" /> Pedal edema
                        (pitting/non-pitting)</label><label class="chk"><input class="clinical-check" id="kidney_3_4" type="checkbox" value="Generalized anasarca" /> Generalized anasarca</label><label class="chk"><input class="clinical-check" id="kidney_3_5" type="checkbox" value="Jaundice" /> Jaundice</label><label class="chk"><input class="clinical-check" id="kidney_3_6" type="checkbox" value="Skin pigmentation" /> Skin pigmentation</label><label class="chk"><input class="clinical-check" id="kidney_3_7" type="checkbox" value="Uremic frost" /> Uremic frost</label><label class="chk"><input class="clinical-check" id="kidney_3_8" type="checkbox" value="Purpura / petechiae" /> Purpura / petechiae</label><label class="chk"><input class="clinical-check" id="kidney_3_9" type="checkbox" value="Nail changes (leukonychia)" /> Nail changes
                        (leukonychia)</label><label class="chk"><input class="clinical-check" id="kidney_3_10" type="checkbox" value="Kussmaul breathing" /> Kussmaul breathing</label><label class="chk"><input class="clinical-check" id="kidney_3_11" type="checkbox" value="Pericardial rub" /> Pericardial rub</label><label class="chk"><input class="clinical-check" id="kidney_3_12" type="checkbox" value="Raised JVP" /> Raised JVP</label><label class="chk"><input class="clinical-check" id="kidney_3_13" type="checkbox" value="Lymphadenopathy" /> Lymphadenopathy</label><label class="chk"><input class="clinical-check" id="kidney_3_14" type="checkbox" value="Fundus changes" /> Fundus
                        changes</label><label class="chk"><input class="clinical-check" id="kidney_3_15" type="checkbox" value="AV fistula / graft present" /> AV fistula / graft present</label><label class="chk"><input class="clinical-check" id="kidney_3_16" type="checkbox" value="Renal transplant scar" /> Renal transplant scar</label></div>
            </div>
            <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" id="kidney_3_17" placeholder="Remarks" rows="9"></textarea></div>
        </div>
    </div>
    <div class="tab-pane fade" id="section4" role="tabpanel" data-section="Systemic Examination — Renal / Abdomen" data-disease-section="Systemic Examination — Renal / Abdomen">
        <div class="sbody">
            <h4 class="sub">Inspection (निरीक्षण)</h4>
            <div class="conds" style="--n:2">
                <div class="chead">
                    <div class="ch">Loin asymmetry</div>
                    <div class="ch">Visible mass</div>
                </div>
                <div class="cbody">
                    <div data-h="Loin asymmetry"><select class="form-control" id="kidney_4_1">
                            <option value="">--select--</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select><textarea class="form-control" id="kidney_4_2" placeholder="Remarks" rows="3"></textarea></div>
                    <div data-h="Visible mass"><select class="form-control" id="kidney_4_3">
                            <option value="">--select--</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select><textarea class="form-control" id="kidney_4_4" placeholder="Remarks" rows="3"></textarea></div>
                </div>
            </div>
            <div class="fld s1"><label class="lbl">Scars</label><input class="form-control" id="kidney_4_5" placeholder="" type="text" /></div>
            <h4 class="sub">Palpation (स्पर्श परीक्षण)</h4>
            <div class="row g4">
                <div class="fld s1"><label class="lbl">Right Kidney</label><select class="form-control" id="kidney_4_6">
                        <option value="">--select--</option>
                        <option value="Not palpable">Not palpable</option>
                        <option value="Palpable">Palpable</option>
                    </select></div>
                <div class="fld s1"><label class="lbl">Right Kidney — Size (cm)</label><input class="form-control" id="kidney_4_7" placeholder="cm" step="any" type="number" /></div>
                <div class="fld s1"><label class="lbl">Left Kidney</label><select class="form-control" id="kidney_4_8">
                        <option value="">--select--</option>
                        <option value="Not palpable">Not palpable</option>
                        <option value="Palpable">Palpable</option>
                    </select></div>
                <div class="fld s1"><label class="lbl">Left Kidney — Size (cm)</label><input class="form-control" id="kidney_4_9" placeholder="cm" step="any" type="number" /></div>
            </div>
            <div class="conds" style="--n:4">
                <div class="chead">
                    <div class="ch">Tenderness</div>
                    <div class="ch">Renal Angle Tenderness — Right</div>
                    <div class="ch">Renal Angle Tenderness — Left</div>
                    <div class="ch">CVA tenderness</div>
                </div>
                <div class="cbody">
                    <div data-h="Tenderness"><select class="form-control" id="kidney_4_10">
                            <option value="">--select--</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select><textarea class="form-control" id="kidney_4_11" placeholder="Remarks" rows="3"></textarea></div>
                    <div data-h="Renal Angle Tenderness — Right"><select class="form-control" id="kidney_4_12">
                            <option value="">--select--</option>
                            <option value="+">+</option>
                            <option value="−">−</option>
                        </select><textarea class="form-control" id="kidney_4_13" placeholder="Remarks" rows="3"></textarea></div>
                    <div data-h="Renal Angle Tenderness — Left"><select class="form-control" id="kidney_4_14">
                            <option value="">--select--</option>
                            <option value="+">+</option>
                            <option value="−">−</option>
                        </select><textarea class="form-control" id="kidney_4_15" placeholder="Remarks" rows="3"></textarea></div>
                    <div data-h="CVA tenderness"><select class="form-control" id="kidney_4_16">
                            <option value="">--select--</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select><textarea class="form-control" id="kidney_4_17" placeholder="Remarks" rows="3"></textarea></div>
                </div>
            </div>
            <div class="conds" style="--n:4">
                <div class="chead">
                    <div class="ch">Bladder</div>
                    <div class="ch">Suprapubic tenderness</div>
                    <div class="ch">Murphy's punch sign</div>
                    <div class="ch">Ballottement</div>
                </div>
                <div class="cbody">
                    <div data-h="Bladder"><select class="form-control" id="kidney_4_18">
                            <option value="">--select--</option>
                            <option value="Not distended">Not distended</option>
                            <option value="Distended — palpable">Distended — palpable</option>
                        </select><textarea class="form-control" id="kidney_4_19" placeholder="Remarks" rows="3"></textarea></div>
                    <div data-h="Suprapubic tenderness"><select class="form-control" id="kidney_4_20">
                            <option value="">--select--</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select><textarea class="form-control" id="kidney_4_21" placeholder="Remarks" rows="3"></textarea></div>
                    <div data-h="Murphy's punch sign"><select class="form-control" id="kidney_4_22">
                            <option value="">--select--</option>
                            <option value="+">+</option>
                            <option value="−">−</option>
                        </select><textarea class="form-control" id="kidney_4_23" placeholder="Remarks" rows="3"></textarea></div>
                    <div data-h="Ballottement"><select class="form-control" id="kidney_4_24">
                            <option value="">--select--</option>
                            <option value="+">+</option>
                            <option value="−">−</option>
                        </select><textarea class="form-control" id="kidney_4_25" placeholder="Remarks" rows="3"></textarea></div>
                </div>
            </div>
            <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" id="kidney_4_26" placeholder="Remarks" rows="9"></textarea></div>
        </div>
    </div>
    <div class="tab-pane fade" id="section5" role="tabpanel" data-section="Ayurveda Assessment" data-disease-section="Ayurveda Assessment">
        <div class="sbody">
            <h4 class="sub">Prakriti &amp; Dosha Analysis</h4>
            <div class="row g4">
                <div class="fld s1"><label class="lbl">Prakriti</label><select class="form-control" id="kidney_5_1">
                        <option value="">--select--</option>
                        <option value="Vata">Vata</option>
                        <option value="Pitta">Pitta</option>
                        <option value="Kapha">Kapha</option>
                        <option value="Dwi-doshaja">Dwi-doshaja</option>
                        <option value="Sannipatika">Sannipatika</option>
                    </select></div>
                <div class="fld s1"><label class="lbl">Vikriti (Vitiated)</label>
                    <div class="checks c3"><label class="chk"><input class="clinical-check" id="kidney_5_2" type="checkbox" value="Vata" /> Vata</label><label class="chk"><input class="clinical-check" id="kidney_5_3" type="checkbox" value="Pitta" />
                            Pitta</label><label class="chk"><input class="clinical-check" id="kidney_5_4" type="checkbox" value="Kapha" /> Kapha</label>
                    </div>
                </div>
                <div class="fld s1"><label class="lbl">Agni</label><select class="form-control" id="kidney_5_5">
                        <option value="">--select--</option>
                        <option value="Vishama">Vishama</option>
                        <option value="Tikshna">Tikshna</option>
                        <option value="Manda">Manda</option>
                        <option value="Sama">Sama</option>
                    </select></div>
                <div class="fld s1"><label class="lbl">Ama</label><select class="form-control" id="kidney_5_6">
                        <option value="">--select--</option>
                        <option value="Ama present">Ama present</option>
                        <option value="Nirama">Nirama</option>
                    </select></div>
            </div>
            <div class="row g4">
                <div class="fld s1"><label class="lbl">Roga / Rogi Bala</label><select class="form-control" id="kidney_5_7">
                        <option value="">--select--</option>
                        <option value="Pravara">Pravara</option>
                        <option value="Madhyama">Madhyama</option>
                        <option value="Avara">Avara</option>
                    </select></div>
                <div class="fld s3"><label class="lbl">Srotas</label>
                    <div class="checks c3"><label class="chk"><input class="clinical-check" id="kidney_5_8" type="checkbox" value="Mutravaha" /> Mutravaha</label><label class="chk"><input class="clinical-check" id="kidney_5_9" type="checkbox" value="Rasavaha" /> Rasavaha</label><label class="chk"><input class="clinical-check" id="kidney_5_10" type="checkbox" value="Raktavaha" /> Raktavaha</label></div>
                </div>
            </div>
            <div class="fld s1"><label class="lbl">Dushya (Tissues Affected)</label>
                <div class="checks c6"><label class="chk"><input class="clinical-check" id="kidney_5_11" type="checkbox" value="Rasa" /> Rasa</label><label class="chk"><input class="clinical-check" id="kidney_5_12" type="checkbox" value="Rakta" />
                        Rakta</label><label class="chk"><input class="clinical-check" id="kidney_5_13" type="checkbox" value="Meda" /> Meda</label><label class="chk"><input class="clinical-check" id="kidney_5_14" type="checkbox" value="Mutra (Urine)" /> Mutra (Urine)</label><label class="chk"><input class="clinical-check" id="kidney_5_15" type="checkbox" value="Vrikka (Kidney)" /> Vrikka
                        (Kidney)</label><label class="chk"><input class="clinical-check" id="kidney_5_16" type="checkbox" value="Basti (Bladder)" />
                        Basti (Bladder)</label></div>
            </div>
            <div class="fld s1"><label class="lbl">Nidana (Etiology)</label>
                <div class="checks c5"><label class="chk"><input class="clinical-check" id="kidney_5_17" type="checkbox" value="Vegavidharana" /> Vegavidharana</label><label class="chk"><input class="clinical-check" id="kidney_5_18" type="checkbox" value="Ati-lavana sevana" /> Ati-lavana sevana</label><label class="chk"><input class="clinical-check" id="kidney_5_19" type="checkbox" value="Ati-ushna / ati-sheeta" /> Ati-ushna / ati-sheeta</label><label class="chk"><input class="clinical-check" id="kidney_5_20" type="checkbox" value="Ati-shrama" /> Ati-shrama</label><label class="chk"><input class="clinical-check" id="kidney_5_21" type="checkbox" value="Krimi" /> Krimi</label></div>
            </div>
            <div class="row g3">
                <div class="fld s1"><label class="lbl">Samprapti</label><textarea class="form-control" id="kidney_5_22" placeholder="" rows="2"></textarea></div>
                <div class="fld s1"><label class="lbl">Nadi Pariksha</label><textarea class="form-control" id="kidney_5_23" placeholder="" rows="2"></textarea></div>
                <div class="fld s1"><label class="lbl">Jihva / Netra Pariksha</label><textarea class="form-control" id="kidney_5_24" placeholder="" rows="2"></textarea></div>
            </div>
            <h4 class="sub">Mutra Pariksha (Urine Exam)</h4>
            <div class="row g4">
                <div class="fld s1"><label class="lbl">Varna (Colour)</label><input class="form-control" id="kidney_5_25" placeholder="" type="text" /></div>
                <div class="fld s1"><label class="lbl">Pramana (Quantity)</label><input class="form-control" id="kidney_5_26" placeholder="" type="text" /></div>
                <div class="fld s1"><label class="lbl">Vega (Frequency)</label><input class="form-control" id="kidney_5_27" placeholder="" type="text" /></div>
                <div class="fld s1"><label class="lbl">Vegavidharana H/O</label><select class="form-control" id="kidney_5_28">
                        <option value="">--select--</option>
                        <option value="Yes">Yes</option>
                        <option value="No">No</option>
                    </select></div>
            </div>
            <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" id="kidney_5_29" placeholder="Remarks" rows="9"></textarea></div>
        </div>
    </div>
    <div class="tab-pane fade" id="section6" role="tabpanel" data-section="Investigations" data-disease-section="Investigations">
        <div class="sbody">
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
            <h4 class="sub">Laboratory Investigations</h4>
            <table class="grid-t lab-t table table-bordered table-sm">
                <thead>
                    <tr>
                        <th>Test</th>
                        <th>Result</th>
                        <th>Ref. Range</th>
                        <th>Flag</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>S. Creatinine</td>
                        <td><input class="form-control" data-ds-lab="" data-ref="0.7–1.3" id="kidney_6_1" placeholder="Result" step="any" type="number" /></td>
                        <td>0.7–1.3 mg/dL</td>
                        <td><span class="flag" data-flag=""></span> </td>
                    </tr>
                    <tr>
                        <td>S. Urea / BUN</td>
                        <td class="lab-multi"><input class="form-control" data-ds-lab="" data-ref="15–40" id="kidney_6_2" placeholder="Urea" step="any" type="number" /><input class="form-control" data-ds-lab="" data-ref="7–20" id="kidney_6_3" placeholder="BUN" step="any" type="number" />
                        </td>
                        <td>15–40 / 7–20</td>
                        <td><span class="flag" data-flag=""></span> <span class="flag" data-flag=""></span>
                        </td>
                    </tr>
                    <tr>
                        <td>eGFR (mL/min)</td>
                        <td><input class="form-control" data-ds-lab="" data-ref="&gt;90" id="kidney_6_4" placeholder="Result" step="any" type="number" /></td>
                        <td>&gt;90</td>
                        <td><span class="flag" data-flag=""></span> </td>
                    </tr>
                    <tr>
                        <td>S. Uric Acid</td>
                        <td><input class="form-control" data-ds-lab="" data-ref="3.5–7.2" id="kidney_6_5" placeholder="Result" step="any" type="number" /></td>
                        <td>3.5–7.2</td>
                        <td><span class="flag" data-flag=""></span> </td>
                    </tr>
                    <tr>
                        <td>S. Electrolytes (Na/K)</td>
                        <td class="lab-multi"><input class="form-control" data-ds-lab="" data-ref="136–145" id="kidney_6_6" placeholder="Na" step="any" type="number" /><input class="form-control" data-ds-lab="" data-ref="3.5–5" id="kidney_6_7" placeholder="K" step="any" type="number" />
                        </td>
                        <td>136–145 / 3.5–5</td>
                        <td><span class="flag" data-flag=""></span> <span class="flag" data-flag=""></span>
                        </td>
                    </tr>
                    <tr>
                        <td>S. Calcium</td>
                        <td><input class="form-control" data-ds-lab="" data-ref="8.5–10.5" id="kidney_6_8" placeholder="Result" step="any" type="number" /></td>
                        <td>8.5–10.5</td>
                        <td><span class="flag" data-flag=""></span> </td>
                    </tr>
                    <tr>
                        <td>S. Phosphorus</td>
                        <td><input class="form-control" data-ds-lab="" data-ref="2.5–4.5" id="kidney_6_9" placeholder="Result" step="any" type="number" /></td>
                        <td>2.5–4.5</td>
                        <td><span class="flag" data-flag=""></span> </td>
                    </tr>
                    <tr>
                        <td>S. Albumin</td>
                        <td><input class="form-control" data-ds-lab="" data-ref="3.5–5.5" id="kidney_6_10" placeholder="Result" step="any" type="number" /></td>
                        <td>3.5–5.5</td>
                        <td><span class="flag" data-flag=""></span> </td>
                    </tr>
                    <tr>
                        <td>HB (g/dL)</td>
                        <td><input class="form-control" data-ds-lab="" data-ref="12–17" id="kidney_6_11" placeholder="Result" step="any" type="number" /></td>
                        <td>12–17</td>
                        <td><span class="flag" data-flag=""></span> </td>
                    </tr>
                    <tr>
                        <td>Fasting Glucose</td>
                        <td><input class="form-control" data-ds-lab="" data-ref="70–100" id="kidney_6_12" placeholder="Result" step="any" type="number" /></td>
                        <td>70–100</td>
                        <td><span class="flag" data-flag=""></span> </td>
                    </tr>
                    <tr>
                        <td>HbA1c</td>
                        <td><input class="form-control" data-ds-lab="" data-ref="&lt;5.7" id="kidney_6_13" placeholder="Result" step="any" type="number" /></td>
                        <td>&lt;5.7%</td>
                        <td><span class="flag" data-flag=""></span> </td>
                    </tr>
                    <tr>
                        <td>Lipid Profile</td>
                        <td><input class="form-control" id="kidney_6_14" placeholder="Result" type="text" /></td>
                        <td>—</td>
                        <td></td>
                    </tr>
                </tbody>
            </table>
            <div class="row g2">
                <div class="fld s1"><label class="lbl">Urine Examination</label>
                    <div class="checks c3"><label class="chk"><input class="clinical-check" id="kidney_6_15" type="checkbox" value="Routine &amp; Microscopy" /> Routine &amp; Microscopy</label><label class="chk"><input class="clinical-check" id="kidney_6_16" type="checkbox" value="24hr Urine Protein" /> 24hr Urine Protein</label><label class="chk"><input class="clinical-check" id="kidney_6_17" type="checkbox" value="Urine ACR / PCR" /> Urine ACR /
                            PCR</label><label class="chk"><input class="clinical-check" id="kidney_6_18" type="checkbox" value="Urine Culture" /> Urine
                            Culture</label><label class="chk"><input class="clinical-check" id="kidney_6_19" type="checkbox" value="Urine Cytology" /> Urine
                            Cytology</label><label class="chk"><input class="clinical-check" id="kidney_6_20" type="checkbox" value="Bence-Jones Protein" />
                            Bence-Jones Protein</label></div>
                </div>
                <div class="fld s1"><label class="lbl">Imaging</label>
                    <div class="checks c3"><label class="chk"><input class="clinical-check" id="kidney_6_21" type="checkbox" value="USG KUB" /> USG KUB</label><label class="chk"><input class="clinical-check" id="kidney_6_22" type="checkbox" value="CT KUB (Plain/C+E)" /> CT KUB (Plain/C+E)</label><label class="chk"><input class="clinical-check" id="kidney_6_23" type="checkbox" value="MRI Abdomen" /> MRI Abdomen</label><label class="chk"><input class="clinical-check" id="kidney_6_24" type="checkbox" value="DTPA / DMSA Scan" /> DTPA / DMSA Scan</label><label class="chk"><input class="clinical-check" id="kidney_6_25" type="checkbox" value="IVU" /> IVU</label><label class="chk"><input class="clinical-check" id="kidney_6_26" type="checkbox" value="Renal Angiography" /> Renal Angiography</label></div>
                </div>
            </div>
            <div class="fld s1"><label class="lbl">Additional / Special</label>
                <div class="checks c6"><label class="chk"><input class="clinical-check" id="kidney_6_27" type="checkbox" value="ANA / ANCA" /> ANA / ANCA</label><label class="chk"><input class="clinical-check" id="kidney_6_28" type="checkbox" value="Anti-GBM" /> Anti-GBM</label><label class="chk"><input class="clinical-check" id="kidney_6_29" type="checkbox" value="C3 / C4" /> C3 / C4</label><label class="chk"><input class="clinical-check" id="kidney_6_30" type="checkbox" value="SPEP" /> SPEP</label><label class="chk"><input class="clinical-check" id="kidney_6_31" type="checkbox" value="Renal Biopsy" /> Renal Biopsy</label><label class="chk"><input class="clinical-check" id="kidney_6_32" type="checkbox" value="PTH Level" /> PTH Level</label></div>
            </div>
            <div class="row g2">
                <div class="fld s1"><label class="lbl">CKD Stage</label><select class="form-control" id="kidney_6_33">
                        <option value="">--select--</option>
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <option value="3a">3a</option>
                        <option value="3b">3b</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                    </select></div>
                <div class="fld s1"><label class="lbl">AKIN / KDIGO</label><input class="form-control" id="kidney_6_34" placeholder="" type="text" />
                </div>
            </div>
            <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" id="kidney_6_35" placeholder="Remarks" rows="9"></textarea></div>
        </div>
    </div>
    <div class="tab-pane fade" id="section7" role="tabpanel" data-section="Diagnosis" data-disease-section="Diagnosis">
        <div class="sbody">
            <div class="row g2">
                <div class="panel">
                    <h4 class="sub">🌿 Ayurveda Diagnosis</h4>
                    <div class="fld s1"><label class="lbl">Roga Nidana</label><input class="form-control" id="kidney_7_1" placeholder="" type="text" /></div>
                    <div class="fld s1"><label class="lbl">Roga (Disease)</label>
                        <div class="checks c2"><label class="chk"><input class="clinical-check" id="kidney_7_2" type="checkbox" value="Mutraghata" /> Mutraghata</label><label class="chk"><input class="clinical-check" id="kidney_7_3" type="checkbox" value="Mutrakrichhra" /> Mutrakrichhra</label><label class="chk"><input class="clinical-check" id="kidney_7_4" type="checkbox" value="Ashmari" /> Ashmari</label><label class="chk"><input class="clinical-check" id="kidney_7_5" type="checkbox" value="Prameha" /> Prameha</label><label class="chk"><input class="clinical-check" id="kidney_7_6" type="checkbox" value="Vrikka Roga" /> Vrikka Roga</label></div>
                    </div>
                    <div class="fld s1"><label class="lbl">Upadrava</label><input class="form-control" id="kidney_7_7" placeholder="" type="text" /></div>
                    <div class="fld s1"><label class="lbl">Samprapti Ghataka</label><input class="form-control" id="kidney_7_8" placeholder="" type="text" /></div>
                    <div class="fld s1"><label class="lbl">Chikitsa Sutra</label><textarea class="form-control" id="kidney_7_9" placeholder="" rows="2"></textarea></div>
                </div>
                <div class="panel">
                    <h4 class="sub">⚖ Modern Diagnosis</h4>
                    <div class="fld s1"><label class="lbl">Provisional Diagnosis</label><textarea class="form-control" id="kidney_7_10" placeholder="" rows="2"></textarea></div>
                    <div class="fld s1"><label class="lbl">Differential Diagnosis</label><textarea class="form-control" id="kidney_7_11" placeholder="" rows="2"></textarea></div>
                    <div class="fld s1"><label class="lbl">Etiology</label>
                        <div class="checks c2"><label class="chk"><input class="clinical-check" id="kidney_7_12" type="checkbox" value="Diabetic" /> Diabetic</label><label class="chk"><input class="clinical-check" id="kidney_7_13" type="checkbox" value="Hypertensive" /> Hypertensive</label><label class="chk"><input class="clinical-check" id="kidney_7_14" type="checkbox" value="Glomerular" /> Glomerular</label><label class="chk"><input class="clinical-check" id="kidney_7_15" type="checkbox" value="Obstructive" /> Obstructive</label><label class="chk"><input class="clinical-check" id="kidney_7_16" type="checkbox" value="Other" /> Other</label></div>
                    </div>
                    <div class="fld s1"><label class="lbl">ICD Code</label><input class="form-control" id="kidney_7_17" placeholder="" type="text" />
                    </div>
                </div>
            </div>
            <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" id="kidney_7_18" placeholder="Remarks" rows="9"></textarea></div>
        </div>
    </div>
    <div class="tab-pane fade" id="section8" role="tabpanel" data-section="Treatment Plan" data-disease-section="Treatment Plan">
        <div class="sbody">
            <div class="row g2">
                <div class="panel">
                    <h4 class="sub">🌿 Ayurveda Treatment Plan</h4>
                    <div class="fld s1"><label class="lbl">Shodhana / Shamana</label>
                        <div class="checks c2"><label class="chk"><input class="clinical-check" id="kidney_8_1" type="checkbox" value="Virechana" /> Virechana</label><label class="chk"><input class="clinical-check" id="kidney_8_2" type="checkbox" value="Basti (Kshara/Kwatha)" /> Basti (Kshara/Kwatha)</label><label class="chk"><input class="clinical-check" id="kidney_8_3" type="checkbox" value="Swedana" /> Swedana</label><label class="chk"><input class="clinical-check" id="kidney_8_4" type="checkbox" value="Uttara Basti" /> Uttara
                                Basti</label><label class="chk"><input class="clinical-check" id="kidney_8_5" type="checkbox" value="Shamana Chikitsa" />
                                Shamana Chikitsa</label><label class="chk"><input class="clinical-check" id="kidney_8_6" type="checkbox" value="Rasayana" /> Rasayana</label></div>
                    </div>
                    <div class="fld s1"><label class="lbl">Internal Medicine</label><textarea class="form-control" id="kidney_8_7" placeholder="" rows="3"></textarea></div>
                    <div class="fld s1"><label class="lbl">External Applications</label><textarea class="form-control" id="kidney_8_8" placeholder="" rows="2"></textarea></div>
                    <div class="fld s1"><label class="lbl">Pathya / Ahara (Diet)</label><textarea class="form-control" id="kidney_8_9" placeholder="" rows="2"></textarea></div>
                    <div class="fld s1"><label class="lbl">Apathya (Avoid)</label><textarea class="form-control" id="kidney_8_10" placeholder="" rows="2"></textarea></div>
                    <div class="fld s1"><label class="lbl">Vihara / Lifestyle</label><textarea class="form-control" id="kidney_8_11" placeholder="" rows="2"></textarea></div>
                </div>
                <div class="panel">
                    <h4 class="sub">⚖ Modern Treatment Plan</h4>
                    <div class="fld s1"><label class="lbl">Pharmacotherapy</label><textarea class="form-control" id="kidney_8_12" placeholder="" rows="3"></textarea></div>
                    <div class="fld s1"><label class="lbl">Intervention / Procedure</label>
                        <div class="checks c2"><label class="chk"><input class="clinical-check" id="kidney_8_13" type="checkbox" value="Dialysis (HD/PD)" /> Dialysis (HD/PD)</label><label class="chk"><input class="clinical-check" id="kidney_8_14" type="checkbox" value="Transplant evaluation" /> Transplant
                                evaluation</label><label class="chk"><input class="clinical-check" id="kidney_8_15" type="checkbox" value="Stone removal (ESWL/PCNL)" /> Stone removal (ESWL/PCNL)</label><label class="chk"><input class="clinical-check" id="kidney_8_16" type="checkbox" value="Catheterization" /> Catheterization</label></div>
                    </div>
                    <div class="fld s1"><label class="lbl">BP / DM Management</label><textarea class="form-control" id="kidney_8_17" placeholder="" rows="2"></textarea></div>
                    <div class="fld s1"><label class="lbl">Fluid Restriction</label><select class="form-control" id="kidney_8_18">
                            <option value="">--select--</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select></div>
                    <div class="fld s1"><label class="lbl">Supportive Care</label><textarea class="form-control" id="kidney_8_19" placeholder="" rows="2"></textarea></div>
                    <div class="fld s1"><label class="lbl">Dietary Advice</label><textarea class="form-control" id="kidney_8_20" placeholder="" rows="2"></textarea></div>
                    <div class="fld s1"><label class="lbl">Lifestyle Advice</label><textarea class="form-control" id="kidney_8_21" placeholder="" rows="2"></textarea></div>
                </div>
            </div>
            <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" id="kidney_8_22" placeholder="Remarks" rows="9"></textarea></div>
        </div>
    </div>
    <div class="tab-pane fade" id="section9" role="tabpanel" data-section="Advice / Follow-up" data-disease-section="Advice / Follow-up">
        <div class="sbody">
            <div class="row g2">
                <div class="fld s1"><label class="lbl">Warning Signs Explained</label><select class="form-control" id="kidney_9_1">
                        <option value="">--select--</option>
                        <option value="Yes">Yes</option>
                        <option value="No">No</option>
                    </select></div>
                <div class="fld s1"><label class="lbl">Follow-up Date</label><input class="form-control" id="kidney_9_2" placeholder="" type="date" /></div>
            </div>
            <div class="row g2">
                <div class="fld s1"><label class="lbl">Diet</label><textarea class="form-control" id="kidney_9_3" placeholder="" rows="2"></textarea></div>
                <div class="fld s1"><label class="lbl">Activity</label><textarea class="form-control" id="kidney_9_4" placeholder="" rows="2"></textarea></div>
            </div>
            <div class="row g2">
                <div class="fld s1"><label class="lbl">Next Investigations</label><input class="form-control" id="kidney_9_5" placeholder="" type="text" /></div>
                <div class="fld s1"><label class="lbl">Referral</label><input class="form-control" id="kidney_9_6" placeholder="" type="text" />
                </div>
            </div>
            <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" id="kidney_9_7" placeholder="Remarks" rows="9"></textarea></div>
        </div>
    </div>
</div><?php include __DIR__ . "/common/footer.php"; ?>