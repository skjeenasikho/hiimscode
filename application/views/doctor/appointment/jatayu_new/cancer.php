<?php $assessmentType = "cancer";
$assessmentTitle = "Cancer Assessment";
include __DIR__ . "/common/header.php"; ?>
<ul class="nav nav-tabs" role="tablist">
    <li class="nav-item">
        <a class="nav-link active" href="#section1" role="tab">
            <span class="step">1</span>
            <span class="step-label">Chief Complaints</span>
            <div class="progress">
                <div class="progress-bar bg-success" style="width:0%"></div>
            </div>
            <small class="pct">0%</small>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="#section2" role="tab">
            <span class="step">2</span>
            <span class="step-label">History — Risk Factors &amp; Background</span>
            <div class="progress">
                <div class="progress-bar bg-success" style="width:0%"></div>
            </div>
            <small class="pct">0%</small>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="#section3" role="tab">
            <span class="step">3</span>
            <span class="step-label">Local / Tumour Examination</span>
            <div class="progress">
                <div class="progress-bar bg-success" style="width:0%"></div>
            </div>
            <small class="pct">0%</small>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="#section4" role="tab">
            <span class="step">4</span>
            <span class="step-label">Ayurveda Assessment</span>
            <div class="progress">
                <div class="progress-bar bg-success" style="width:0%"></div>
            </div>
            <small class="pct">0%</small>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="#section5" role="tab">
            <span class="step">5</span>
            <span class="step-label">Investigations</span>
            <div class="progress">
                <div class="progress-bar bg-success" style="width:0%"></div>
            </div>
            <small class="pct">0%</small>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="#section6" role="tab">
            <span class="step">6</span>
            <span class="step-label">Treatment Plan</span>
            <div class="progress">
                <div class="progress-bar bg-success" style="width:0%"></div>
            </div>
            <small class="pct">0%</small>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="#section7" role="tab">
            <span class="step">7</span>
            <span class="step-label">Advice / Follow-up</span>
            <div class="progress">
                <div class="progress-bar bg-success" style="width:0%"></div>
            </div>
            <small class="pct">0%</small>
        </a>
    </li>
</ul>
<div class="tab-content disease-form">
    <div class="tab-pane fade show active" id="section1" role="tabpanel" data-section="Chief Complaints" data-disease-section="Chief Complaints">
        <div class="sbody">
            <div class="fld s1">
                <label class="lbl">Chief Complaints</label>
                <div class="checks c4">
                    <label class="chk">
                        <input class="clinical-check" id="cancer_1_1" type="checkbox" value="Lump / mass" /> Lump / mass
                    </label>
                    <label class="chk">
                        <input class="clinical-check" id="cancer_1_2" type="checkbox" value="Ulcer (non-healing)" /> Ulcer (non-healing)
                    </label>
                    <label class="chk">
                        <input class="clinical-check" id="cancer_1_3" type="checkbox" value="Unexplained weight loss" /> Unexplained weight loss
                    </label>
                    <label class="chk">
                        <input class="clinical-check" id="cancer_1_4" type="checkbox" value="Persistent pain" /> Persistent pain
                    </label>
                    <label class="chk">
                        <input class="clinical-check" id="cancer_1_5" type="checkbox" value="Bleeding" /> Bleeding
                    </label>
                    <label class="chk">
                        <input class="clinical-check" id="cancer_1_6" type="checkbox" value="Dysphagia" /> Dysphagia
                    </label>
                    <label class="chk">
                        <input class="clinical-check" id="cancer_1_7" type="checkbox" value="Persistent cough / hemoptysis" /> Persistent cough / hemoptysis
                    </label>
                    <label class="chk">
                        <input class="clinical-check" id="cancer_1_8" type="checkbox" value="Change in bowel habits" />Change in bowel habits
                    </label>
                    <label class="chk">
                        <input class="clinical-check" id="cancer_1_9" type="checkbox" value="Blood in stool / urine" /> Blood in stool / urine
                    </label>
                    <label class="chk">
                        <input class="clinical-check" id="cancer_1_10" type="checkbox" value="Fatigue / weakness" /> Fatigue / weakness
                    </label>
                    <label class="chk">
                        <input class="clinical-check" id="cancer_1_11" type="checkbox" value="Fever (persistent)" /> Fever (persistent)
                    </label>
                    <label class="chk">
                        <input class="clinical-check" id="cancer_1_12" type="checkbox" value="Night sweats" /> Night sweats
                    </label>
                    <label class="chk">
                        <input class="clinical-check" id="cancer_1_13" type="checkbox" value="Lymph node enlargement" />Lymph node enlargement
                    </label>
                    <label class="chk">
                        <input class="clinical-check" id="cancer_1_14" type="checkbox" value="Skin changes / pigmentation" /> Skin changes / pigmentation
                    </label>
                    <label class="chk">
                        <input class="clinical-check" id="cancer_1_15" type="checkbox" value="Hoarseness of voice" /> Hoarseness of voice
                    </label>
                    <label class="chk">
                        <input class="clinical-check" id="cancer_1_16" type="checkbox" value="Others" /> Others
                    </label>
                </div>
            </div>
            <div class="fld s1">
                <label class="lbl">Other complaints</label>
                <input class="form-control" id="cancer_1_17" placeholder="Specify other complaints" type="text" />
            </div>
            <div class="row g2">
                <div class="fld s1"><label class="lbl">Lump / mass (site)</label><input class="form-control" id="cancer_1_18" placeholder="" type="text" /></div>
                <div class="fld s1"><label class="lbl">Bleeding (site)</label><input class="form-control" id="cancer_1_19" placeholder="" type="text" /></div>
            </div>
            <div class="fld s1"><label class="lbl">Duration &amp; Details</label><textarea class="form-control" id="cancer_1_20" placeholder="" rows="2"></textarea></div>
            <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" id="cancer_1_21" placeholder="Remarks" rows="9"></textarea></div>
        </div>
    </div>
    <div class="tab-pane fade" id="section2" role="tabpanel" data-section="History — Risk Factors &amp; Background" data-disease-section="History — Risk Factors &amp; Background">
        <div class="sbody">
            <div class="fld s1"><label class="lbl">HOPI: History of Present Illness</label><textarea class="form-control" id="cancer_2_1" placeholder="" rows="3"></textarea></div>
            <h4 class="sub">Risk Factors</h4>
            <div class="conds" style="--n:3">
                <div class="chead">
                    <div class="ch">Family H/O Cancer</div>
                    <div class="ch">Tobacco</div>
                    <div class="ch">Alcohol</div>
                </div>
                <div class="cbody">
                    <div data-h="Family H/O Cancer"><select class="form-control" id="cancer_2_2">
                            <option value="">--select--</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select><textarea class="form-control" id="cancer_2_3" placeholder="Remarks" rows="3"></textarea></div>
                    <div data-h="Tobacco"><select class="form-control" id="cancer_2_4">
                            <option value="">--select--</option>
                            <option value="Smoker">Smoker</option>
                            <option value="Smokeless">Smokeless</option>
                            <option value="Never">Never</option>
                        </select><textarea class="form-control" id="cancer_2_5" placeholder="Remarks" rows="3"></textarea></div>
                    <div data-h="Alcohol"><select class="form-control" id="cancer_2_6">
                            <option value="">--select--</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select><textarea class="form-control" id="cancer_2_7" placeholder="Remarks" rows="3"></textarea></div>
                </div>
            </div>
            <div class="row g4">
                <div class="fld s1"><label class="lbl">Relation</label><input class="form-control" id="cancer_2_8" placeholder="" type="text" /></div>
                <div class="fld s1"><label class="lbl">Type</label><input class="form-control" id="cancer_2_9" placeholder="" type="text" />
                </div>
                <div class="fld s1"><label class="lbl">Pack-years</label><input class="form-control" id="cancer_2_10" placeholder="" type="text" /></div>
                <div class="fld s1"><label class="lbl">Qty/week</label><input class="form-control" id="cancer_2_11" placeholder="" type="text" /></div>
            </div>
            <div class="fld s1"><label class="lbl">Occupational Exposure</label><input class="form-control" id="cancer_2_12" placeholder="" type="text" /></div>
            <div class="conds" style="--n:3">
                <div class="chead">
                    <div class="ch">Radiation H/O</div>
                    <div class="ch">Hepatitis B/C / HIV</div>
                    <div class="ch">HPV / H. pylori</div>
                </div>
                <div class="cbody">
                    <div data-h="Radiation H/O"><select class="form-control" id="cancer_2_13">
                            <option value="">--select--</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select><textarea class="form-control" id="cancer_2_14" placeholder="Remarks" rows="3"></textarea></div>
                    <div data-h="Hepatitis B/C / HIV"><select class="form-control" id="cancer_2_15">
                            <option value="">--select--</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select><textarea class="form-control" id="cancer_2_16" placeholder="Remarks" rows="3"></textarea></div>
                    <div data-h="HPV / H. pylori"><select class="form-control" id="cancer_2_17">
                            <option value="">--select--</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select><textarea class="form-control" id="cancer_2_18" placeholder="Remarks" rows="3"></textarea></div>
                </div>
            </div>
            <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" id="cancer_2_19" placeholder="Remarks" rows="9"></textarea></div>
        </div>
    </div>
    <div class="tab-pane fade" id="section3" role="tabpanel" data-section="Local / Tumour Examination" data-disease-section="Local / Tumour Examination">
        <div class="sbody">
            <div class="row g4">
                <div class="fld s1"><label class="lbl">Site</label><input class="form-control" id="cancer_3_1" placeholder="" type="text" /></div>
                <div class="fld s1"><label class="lbl">Size — L (cm)</label><input class="form-control" id="cancer_3_2" placeholder="cm" step="any" type="number" /></div>
                <div class="fld s1"><label class="lbl">Size — W (cm)</label><input class="form-control" id="cancer_3_3" placeholder="cm" step="any" type="number" /></div>
                <div class="fld s1"><label class="lbl">Size — H (cm)</label><input class="form-control" id="cancer_3_4" placeholder="cm" step="any" type="number" /></div>
            </div>
            <h4 class="sub">Inspection (निरीक्षण)</h4>
            <div class="conds" style="--n:3">
                <div class="chead">
                    <div class="ch">Shape</div>
                    <div class="ch">Surface</div>
                    <div class="ch">Skin</div>
                </div>
                <div class="cbody">
                    <div data-h="Shape"><select class="form-control" id="cancer_3_5">
                            <option value="">--select--</option>
                            <option value="Round">Round</option>
                            <option value="Oval">Oval</option>
                            <option value="Irregular">Irregular</option>
                        </select><textarea class="form-control" id="cancer_3_6" placeholder="Remarks" rows="3"></textarea></div>
                    <div data-h="Surface"><select class="form-control" id="cancer_3_7">
                            <option value="">--select--</option>
                            <option value="Smooth">Smooth</option>
                            <option value="Ulcerated">Ulcerated</option>
                            <option value="Cauliflower">Cauliflower</option>
                        </select><textarea class="form-control" id="cancer_3_8" placeholder="Remarks" rows="3"></textarea></div>
                    <div data-h="Skin"><select class="form-control" id="cancer_3_9">
                            <option value="">--select--</option>
                            <option value="Normal">Normal</option>
                            <option value="Discolored">Discolored</option>
                            <option value="Fixed">Fixed</option>
                        </select><textarea class="form-control" id="cancer_3_10" placeholder="Remarks" rows="3"></textarea></div>
                </div>
            </div>
            <h4 class="sub">Palpation (स्पर्श परीक्षण)</h4>
            <div class="conds" style="--n:5">
                <div class="chead">
                    <div class="ch">Consistency</div>
                    <div class="ch">Mobility</div>
                    <div class="ch">Tenderness</div>
                    <div class="ch">Temperature</div>
                    <div class="ch">Margins</div>
                </div>
                <div class="cbody">
                    <div data-h="Consistency"><select class="form-control" id="cancer_3_11">
                            <option value="">--select--</option>
                            <option value="Soft">Soft</option>
                            <option value="Firm">Firm</option>
                            <option value="Hard">Hard</option>
                        </select><textarea class="form-control" id="cancer_3_12" placeholder="Remarks" rows="3"></textarea></div>
                    <div data-h="Mobility"><select class="form-control" id="cancer_3_13">
                            <option value="">--select--</option>
                            <option value="Mobile">Mobile</option>
                            <option value="Fixed">Fixed</option>
                        </select><textarea class="form-control" id="cancer_3_14" placeholder="Remarks" rows="3"></textarea></div>
                    <div data-h="Tenderness"><select class="form-control" id="cancer_3_15">
                            <option value="">--select--</option>
                            <option value="+">+</option>
                            <option value="−">−</option>
                        </select><textarea class="form-control" id="cancer_3_16" placeholder="Remarks" rows="3"></textarea></div>
                    <div data-h="Temperature"><select class="form-control" id="cancer_3_17">
                            <option value="">--select--</option>
                            <option value="Warm">Warm</option>
                            <option value="Normal">Normal</option>
                        </select><textarea class="form-control" id="cancer_3_18" placeholder="Remarks" rows="3"></textarea></div>
                    <div data-h="Margins"><select class="form-control" id="cancer_3_19">
                            <option value="">--select--</option>
                            <option value="Well-defined">Well-defined</option>
                            <option value="Ill-defined">Ill-defined</option>
                            <option value="Infiltrative">Infiltrative</option>
                        </select><textarea class="form-control" id="cancer_3_20" placeholder="Remarks" rows="3"></textarea></div>
                </div>
            </div>
            <h4 class="sub">Spread</h4>
            <div class="conds" style="--n:2">
                <div class="chead">
                    <div class="ch">Regional LN</div>
                    <div class="ch">Distant Mets</div>
                </div>
                <div class="cbody">
                    <div data-h="Regional LN"><select class="form-control" id="cancer_3_21">
                            <option value="">--select--</option>
                            <option value="Not palpable">Not palpable</option>
                            <option value="Palpable">Palpable</option>
                        </select><textarea class="form-control" id="cancer_3_22" placeholder="Remarks" rows="3"></textarea></div>
                    <div data-h="Distant Mets"><select class="form-control" id="cancer_3_23">
                            <option value="">--select--</option>
                            <option value="Suspected">Suspected</option>
                            <option value="Not suspected">Not suspected</option>
                        </select><textarea class="form-control" id="cancer_3_24" placeholder="Remarks" rows="3"></textarea></div>
                </div>
            </div>
            <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" id="cancer_3_25" placeholder="Remarks" rows="9"></textarea></div>
        </div>
    </div>
    <div class="tab-pane fade" id="section4" role="tabpanel" data-section="Ayurveda Assessment" data-disease-section="Ayurveda Assessment">
        <div class="sbody">
            <h4 class="sub">Prakriti &amp; Dosha Analysis</h4>
            <div class="row g4">
                <div class="fld s1"><label class="lbl">Prakriti</label><select class="form-control" id="cancer_4_1">
                        <option value="">--select--</option>
                        <option value="Vata">Vata</option>
                        <option value="Pitta">Pitta</option>
                        <option value="Kapha">Kapha</option>
                        <option value="Dwi-doshaja">Dwi-doshaja</option>
                        <option value="Sannipatika">Sannipatika</option>
                    </select></div>
                <div class="fld s1"><label class="lbl">Vikriti (Vitiated)</label>
                    <div class="checks c3"><label class="chk"><input class="clinical-check" id="cancer_4_2" type="checkbox" value="Vata" /> Vata</label><label class="chk"><input class="clinical-check" id="cancer_4_3" type="checkbox" value="Pitta" />
                            Pitta</label><label class="chk"><input class="clinical-check" id="cancer_4_4" type="checkbox" value="Kapha" /> Kapha</label>
                    </div>
                </div>
                <div class="fld s1"><label class="lbl">Agni</label><select class="form-control" id="cancer_4_5">
                        <option value="">--select--</option>
                        <option value="Vishama">Vishama</option>
                        <option value="Tikshna">Tikshna</option>
                        <option value="Manda">Manda</option>
                        <option value="Sama">Sama</option>
                    </select></div>
                <div class="fld s1"><label class="lbl">Ama</label><select class="form-control" id="cancer_4_6">
                        <option value="">--select--</option>
                        <option value="Ama present">Ama present</option>
                        <option value="Nirama">Nirama</option>
                    </select></div>
            </div>
            <div class="row g4">
                <div class="fld s1"><label class="lbl">Roga / Rogi Bala</label><select class="form-control" id="cancer_4_7">
                        <option value="">--select--</option>
                        <option value="Pravara">Pravara</option>
                        <option value="Madhyama">Madhyama</option>
                        <option value="Avara">Avara</option>
                    </select></div>
                <div class="fld s3"><label class="lbl">Srotas</label>
                    <div class="checks c4"><label class="chk"><input class="clinical-check" id="cancer_4_8" type="checkbox" value="Rasavaha" /> Rasavaha</label><label class="chk"><input class="clinical-check" id="cancer_4_9" type="checkbox" value="Raktavaha" /> Raktavaha</label><label class="chk"><input class="clinical-check" id="cancer_4_10" type="checkbox" value="Mamsavaha" /> Mamsavaha</label><label class="chk"><input class="clinical-check" id="cancer_4_11" type="checkbox" value="Medovaha" /> Medovaha</label></div>
                </div>
            </div>
            <div class="fld s1"><label class="lbl">Dushya (Tissues Affected)</label>
                <div class="checks c6"><label class="chk"><input class="clinical-check" id="cancer_4_12" type="checkbox" value="Medo Arbuda" /> Medo Arbuda</label><label class="chk"><input class="clinical-check" id="cancer_4_13" type="checkbox" value="Mamsa Arbuda" /> Mamsa Arbuda</label><label class="chk"><input class="clinical-check" id="cancer_4_14" type="checkbox" value="Rakta Arbuda" /> Rakta Arbuda</label><label class="chk"><input class="clinical-check" id="cancer_4_15" type="checkbox" value="Asthi Arbuda" /> Asthi Arbuda</label><label class="chk"><input class="clinical-check" id="cancer_4_16" type="checkbox" value="Majja Arbuda" /> Majja Arbuda</label><label class="chk"><input class="clinical-check" id="cancer_4_17" type="checkbox" value="Granthi (benign)" /> Granthi (benign)</label></div>
            </div>
            <div class="fld s1"><label class="lbl">Nidana (Etiology)</label>
                <div class="checks c5"><label class="chk"><input class="clinical-check" id="cancer_4_18" type="checkbox" value="Tridosha vitiation" /> Tridosha vitiation</label><label class="chk"><input class="clinical-check" id="cancer_4_19" type="checkbox" value="Beeja dosha" /> Beeja dosha</label><label class="chk"><input class="clinical-check" id="cancer_4_20" type="checkbox" value="Manasika (mental)" /> Manasika (mental)</label><label class="chk"><input class="clinical-check" id="cancer_4_21" type="checkbox" value="Aharaja (dietary)" /> Aharaja (dietary)</label><label class="chk"><input class="clinical-check" id="cancer_4_22" type="checkbox" value="Vihara (lifestyle)" /> Vihara
                        (lifestyle)</label></div>
            </div>
            <div class="row g3">
                <div class="fld s1"><label class="lbl">Samprapti</label><textarea class="form-control" id="cancer_4_23" placeholder="" rows="2"></textarea></div>
                <div class="fld s1"><label class="lbl">Nadi Pariksha</label><textarea class="form-control" id="cancer_4_24" placeholder="" rows="2"></textarea></div>
                <div class="fld s1"><label class="lbl">Jihva / Netra Pariksha</label><textarea class="form-control" id="cancer_4_25" placeholder="" rows="2"></textarea></div>
            </div>
            <h4 class="sub">Grantha / Arbuda Lakshana</h4>
            <div class="row g3">
                <div class="fld s1"><label class="lbl">Grantha Guna</label>
                    <div class="checks c2"><label class="chk"><input class="clinical-check" id="cancer_4_26" type="checkbox" value="Sthira" /> Sthira</label><label class="chk"><input class="clinical-check" id="cancer_4_27" type="checkbox" value="Sara" /> Sara</label><label class="chk"><input class="clinical-check" id="cancer_4_28" type="checkbox" value="Mahat" /> Mahat</label><label class="chk"><input class="clinical-check" id="cancer_4_29" type="checkbox" value="Alpam" /> Alpam</label></div>
                </div>
                <div class="fld s1"><label class="lbl">Vedana (Pain)</label><select class="form-control" id="cancer_4_30">
                        <option value="">--select--</option>
                        <option value="Bahurvedana">Bahurvedana</option>
                        <option value="Alpavedana">Alpavedana</option>
                        <option value="Nirvedana">Nirvedana</option>
                    </select></div>
                <div class="fld s1"><label class="lbl">Ojas Status (Tridosha &amp; Agni Status)</label><select class="form-control" id="cancer_4_31">
                        <option value="">--select--</option>
                        <option value="Depleted">Depleted</option>
                        <option value="Partially depleted">Partially depleted</option>
                        <option value="Normal">Normal</option>
                    </select></div>
            </div>
            <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" id="cancer_4_32" placeholder="Remarks" rows="9"></textarea></div>
        </div>
    </div>
    <div class="tab-pane fade" id="section5" role="tabpanel" data-section="Investigations" data-disease-section="Investigations">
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
            <h4 class="sub">Histopathology / Biopsy</h4>
            <div class="row g4">
                <div class="fld s1"><label class="lbl">Biopsy Site</label><input class="form-control" id="cancer_5_1" placeholder="" type="text" /></div>
                <div class="fld s1"><label class="lbl">Histology</label><select class="form-control" id="cancer_5_2">
                        <option value="">--select--</option>
                        <option value="Adenocarcinoma">Adenocarcinoma</option>
                        <option value="Squamous cell">Squamous cell</option>
                        <option value="Sarcoma">Sarcoma</option>
                    </select></div>
                <div class="fld s1"><label class="lbl">Histology (other)</label><input class="form-control" id="cancer_5_3" placeholder="" type="text" /></div>
                <div class="fld s1"><label class="lbl">Grade</label><select class="form-control" id="cancer_5_4">
                        <option value="">--select--</option>
                        <option value="G1 Well">G1 Well</option>
                        <option value="G2 Moderate">G2 Moderate</option>
                        <option value="G3 Poor">G3 Poor</option>
                        <option value="G4 Undiff.">G4 Undiff.</option>
                    </select></div>
            </div>
            <h4 class="sub">Tumor Markers</h4>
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
                        <td>CEA</td>
                        <td><input class="form-control" data-ds-lab="" data-ref="&lt;5" id="cancer_5_5" placeholder="Result" step="any" type="number" /></td>
                        <td>&lt;5 ng/mL</td>
                        <td><span class="flag" data-flag=""></span> </td>
                    </tr>
                    <tr>
                        <td>AFP</td>
                        <td><input class="form-control" data-ds-lab="" data-ref="&lt;10" id="cancer_5_6" placeholder="Result" step="any" type="number" /></td>
                        <td>&lt;10 ng/mL</td>
                        <td><span class="flag" data-flag=""></span> </td>
                    </tr>
                    <tr>
                        <td>CA 19-9</td>
                        <td><input class="form-control" data-ds-lab="" data-ref="&lt;37" id="cancer_5_7" placeholder="Result" step="any" type="number" /></td>
                        <td>&lt;37 U/mL</td>
                        <td><span class="flag" data-flag=""></span> </td>
                    </tr>
                    <tr>
                        <td>CA 125</td>
                        <td><input class="form-control" data-ds-lab="" data-ref="&lt;35" id="cancer_5_8" placeholder="Result" step="any" type="number" /></td>
                        <td>&lt;35 U/mL</td>
                        <td><span class="flag" data-flag=""></span> </td>
                    </tr>
                    <tr>
                        <td>CA 15-3</td>
                        <td><input class="form-control" data-ds-lab="" data-ref="&lt;30" id="cancer_5_9" placeholder="Result" step="any" type="number" /></td>
                        <td>&lt;30 U/mL</td>
                        <td><span class="flag" data-flag=""></span> </td>
                    </tr>
                    <tr>
                        <td>PSA</td>
                        <td><input class="form-control" data-ds-lab="" data-ref="&lt;4" id="cancer_5_10" placeholder="Result" step="any" type="number" /></td>
                        <td>&lt;4 ng/mL</td>
                        <td><span class="flag" data-flag=""></span> </td>
                    </tr>
                    <tr>
                        <td>β-hCG</td>
                        <td><input class="form-control" data-ds-lab="" data-ref="&lt;5" id="cancer_5_11" placeholder="Result" step="any" type="number" /></td>
                        <td>&lt;5 mIU/mL</td>
                        <td><span class="flag" data-flag=""></span> </td>
                    </tr>
                    <tr>
                        <td>Others</td>
                        <td><input class="form-control" id="cancer_5_12" placeholder="Test &amp; result" type="text" /></td>
                        <td></td>
                        <td></td>
                    </tr>
                </tbody>
            </table>
            <div class="row g2">
                <div class="fld s1"><label class="lbl">Imaging</label>
                    <div class="checks c3"><label class="chk"><input class="clinical-check" id="cancer_5_13" type="checkbox" value="CT Chest/Abd/Pelvis" /> CT Chest/Abd/Pelvis</label><label class="chk"><input class="clinical-check" id="cancer_5_14" type="checkbox" value="MRI (site)" /> MRI (site)</label><label class="chk"><input class="clinical-check" id="cancer_5_15" type="checkbox" value="PET-CT" /> PET-CT</label><label class="chk"><input class="clinical-check" id="cancer_5_16" type="checkbox" value="USG" /> USG</label><label class="chk"><input class="clinical-check" id="cancer_5_17" type="checkbox" value="Bone Scan" /> Bone Scan</label><label class="chk"><input class="clinical-check" id="cancer_5_18" type="checkbox" value="Endoscopy / Bronchoscopy" /> Endoscopy / Bronchoscopy</label></div>
                </div>
                <div class="fld s1"><label class="lbl">Molecular / IHC</label>
                    <div class="checks c4"><label class="chk"><input class="clinical-check" id="cancer_5_19" type="checkbox" value="ER / PR" /> ER / PR</label><label class="chk"><input class="clinical-check" id="cancer_5_20" type="checkbox" value="HER2" /> HER2</label><label class="chk"><input class="clinical-check" id="cancer_5_21" type="checkbox" value="Ki-67" />
                            Ki-67</label><label class="chk"><input class="clinical-check" id="cancer_5_22" type="checkbox" value="PD-L1" />
                            PD-L1</label><label class="chk"><input class="clinical-check" id="cancer_5_23" type="checkbox" value="EGFR / ALK" /> EGFR /
                            ALK</label><label class="chk"><input class="clinical-check" id="cancer_5_24" type="checkbox" value="MSI / MMR" /> MSI /
                            MMR</label><label class="chk"><input class="clinical-check" id="cancer_5_25" type="checkbox" value="BRCA 1/2" /> BRCA
                            1/2</label><label class="chk"><input class="clinical-check" id="cancer_5_26" type="checkbox" value="Others" /> Others</label>
                    </div>
                </div>
            </div>
            <div class="fld s1"><label class="lbl">Others (specify)</label><input class="form-control" id="cancer_5_27" placeholder="" type="text" /></div>
            <h4 class="sub">TNM Staging</h4>
            <div class="row g4">
                <div class="fld s1"><label class="lbl">T</label><input class="form-control" id="cancer_5_28" placeholder="" type="text" /></div>
                <div class="fld s1"><label class="lbl">N</label><input class="form-control" id="cancer_5_29" placeholder="" type="text" /></div>
                <div class="fld s1"><label class="lbl">M</label><input class="form-control" id="cancer_5_30" placeholder="" type="text" /></div>
                <div class="fld s1"><label class="lbl">Stage</label><select class="form-control" id="cancer_5_31">
                        <option value="">--select--</option>
                        <option value="I">I</option>
                        <option value="II">II</option>
                        <option value="III">III</option>
                        <option value="IV">IV</option>
                    </select></div>
            </div>
            <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" id="cancer_5_32" placeholder="Remarks" rows="9"></textarea></div>
        </div>
    </div>
    <div class="tab-pane fade" id="section6" role="tabpanel" data-section="Treatment Plan" data-disease-section="Treatment Plan">
        <div class="sbody">
            <div class="row g2">
                <div class="panel">
                    <h4 class="sub">🌿 Ayurveda Treatment (Supportive / Palliative)</h4>
                    <div class="fld s1"><label class="lbl">Shodhana / Shamana</label>
                        <div class="checks c2"><label class="chk"><input class="clinical-check" id="cancer_6_1" type="checkbox" value="Shamana Chikitsa" /> Shamana Chikitsa</label><label class="chk"><input class="clinical-check" id="cancer_6_2" type="checkbox" value="Rasayana (immunity)" /> Rasayana (immunity)</label><label class="chk"><input class="clinical-check" id="cancer_6_3" type="checkbox" value="Shodhana (if fit)" /> Shodhana (if
                                fit)</label><label class="chk"><input class="clinical-check" id="cancer_6_4" type="checkbox" value="Vajikarana" />
                                Vajikarana</label><label class="chk"><input class="clinical-check" id="cancer_6_5" type="checkbox" value="Manasika Chikitsa" /> Manasika Chikitsa</label><label class="chk"><input class="clinical-check" id="cancer_6_6" type="checkbox" value="Panchakarma (modified)" /> Panchakarma (modified)</label></div>
                    </div>
                    <div class="fld s1"><label class="lbl">Internal Medicine</label><textarea class="form-control" id="cancer_6_7" placeholder="" rows="3"></textarea></div>
                    <div class="fld s1"><label class="lbl">External Applications</label><textarea class="form-control" id="cancer_6_8" placeholder="" rows="2"></textarea></div>
                    <div class="fld s1"><label class="lbl">Pathya / Ahara (Diet)</label><textarea class="form-control" id="cancer_6_9" placeholder="" rows="2"></textarea></div>
                    <div class="fld s1"><label class="lbl">Apathya (Avoid)</label><textarea class="form-control" id="cancer_6_10" placeholder="" rows="2"></textarea></div>
                    <div class="fld s1"><label class="lbl">Vihara / Lifestyle</label><textarea class="form-control" id="cancer_6_11" placeholder="" rows="2"></textarea></div>
                    <div class="fld s1"><label class="lbl">Rasayana / Immunomodulators</label><textarea class="form-control" id="cancer_6_12" placeholder="" rows="2"></textarea></div>
                    <div class="fld s1"><label class="lbl">Yoga / Meditation</label><textarea class="form-control" id="cancer_6_13" placeholder="" rows="2"></textarea></div>
                </div>
                <div class="panel">
                    <h4 class="sub">⚖ Modern Oncology Treatment</h4>
                    <div class="fld s1"><label class="lbl">Treatment Modality</label>
                        <div class="checks c2"><label class="chk"><input class="clinical-check" id="cancer_6_14" type="checkbox" value="Surgery" /> Surgery</label><label class="chk"><input class="clinical-check" id="cancer_6_15" type="checkbox" value="Chemotherapy" /> Chemotherapy</label><label class="chk"><input class="clinical-check" id="cancer_6_16" type="checkbox" value="Radiotherapy" /> Radiotherapy</label><label class="chk"><input class="clinical-check" id="cancer_6_17" type="checkbox" value="Immunotherapy" />
                                Immunotherapy</label><label class="chk"><input class="clinical-check" id="cancer_6_18" type="checkbox" value="Targeted Therapy" /> Targeted Therapy</label><label class="chk"><input class="clinical-check" id="cancer_6_19" type="checkbox" value="Hormonal Therapy" /> Hormonal Therapy</label><label class="chk"><input class="clinical-check" id="cancer_6_20" type="checkbox" value="Palliative Care" /> Palliative Care</label><label class="chk"><input class="clinical-check" id="cancer_6_21" type="checkbox" value="Clinical Trial" /> Clinical Trial</label>
                        </div>
                    </div>
                    <div class="fld s1"><label class="lbl">Regimen / Protocol</label><textarea class="form-control" id="cancer_6_22" placeholder="" rows="3"></textarea></div>
                    <div class="fld s1"><label class="lbl">Cycle No.</label><input class="form-control" id="cancer_6_23" placeholder="" type="text" />
                    </div>
                    <div class="fld s1"><label class="lbl">Supportive Care</label><textarea class="form-control" id="cancer_6_24" placeholder="" rows="2"></textarea></div>
                    <div class="fld s1"><label class="lbl">Pain Management</label><textarea class="form-control" id="cancer_6_25" placeholder="" rows="2"></textarea></div>
                    <div class="fld s1"><label class="lbl">Nutritional Support</label><textarea class="form-control" id="cancer_6_26" placeholder="" rows="2"></textarea></div>
                </div>
            </div>
            <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" id="cancer_6_27" placeholder="Remarks" rows="9"></textarea></div>
        </div>
    </div>
    <div class="tab-pane fade" id="section7" role="tabpanel" data-section="Advice / Follow-up" data-disease-section="Advice / Follow-up">
        <div class="sbody">
            <div class="row g2">
                <div class="fld s1"><label class="lbl">Warning Signs Explained</label><select class="form-control" id="cancer_7_1">
                        <option value="">--select--</option>
                        <option value="Yes">Yes</option>
                        <option value="No">No</option>
                    </select></div>
                <div class="fld s1"><label class="lbl">Follow-up Date</label><input class="form-control" id="cancer_7_2" placeholder="" type="date" /></div>
            </div>
            <div class="row g2">
                <div class="fld s1"><label class="lbl">Diet</label><textarea class="form-control" id="cancer_7_3" placeholder="" rows="2"></textarea></div>
                <div class="fld s1"><label class="lbl">Activity</label><textarea class="form-control" id="cancer_7_4" placeholder="" rows="2"></textarea></div>
            </div>
            <div class="row g2">
                <div class="fld s1"><label class="lbl">Next Investigations</label><input class="form-control" id="cancer_7_5" placeholder="" type="text" /></div>
                <div class="fld s1"><label class="lbl">Referral</label><input class="form-control" id="cancer_7_6" placeholder="" type="text" />
                </div>
            </div>
            <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" id="cancer_7_7" placeholder="Remarks" rows="9"></textarea></div>
        </div>
    </div>
</div><?php include __DIR__ . "/common/footer.php"; ?>