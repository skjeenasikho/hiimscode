<?php $assessmentType = "liver_disease";
$assessmentTitle = "Liver Disease Assessment";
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
    <li class="nav-item"><a class="nav-link" href="#section4" role="tab"><span class="step">4</span><span class="step-label">Systemic Examination — Abdomen / Hepatic</span>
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
                <div class="checks c4"><label class="chk"><input class="clinical-check" id="liver_1_1" type="checkbox" value="Jaundice" /> Jaundice</label><label class="chk"><input class="clinical-check" id="liver_1_2" type="checkbox" value="Abdominal distension" /> Abdominal distension</label><label class="chk"><input class="clinical-check" id="liver_1_3" type="checkbox" value="Right hypochondrial pain" /> Right hypochondrial pain</label><label class="chk"><input class="clinical-check" id="liver_1_4" type="checkbox" value="Loss of appetite" /> Loss of appetite</label><label class="chk"><input class="clinical-check" id="liver_1_5" type="checkbox" value="Nausea / Vomiting" /> Nausea /
                        Vomiting</label><label class="chk"><input class="clinical-check" id="liver_1_6" type="checkbox" value="Fatigue / Weakness" />
                        Fatigue / Weakness</label><label class="chk"><input class="clinical-check" id="liver_1_7" type="checkbox" value="Dark urine" />
                        Dark urine</label><label class="chk"><input class="clinical-check" id="liver_1_8" type="checkbox" value="Pale / clay stools" />
                        Pale / clay stools</label><label class="chk"><input class="clinical-check" id="liver_1_9" type="checkbox" value="Pruritus (itching)" /> Pruritus (itching)</label><label class="chk"><input class="clinical-check" id="liver_1_10" type="checkbox" value="Pedal edema" /> Pedal edema</label><label class="chk"><input class="clinical-check" id="liver_1_11" type="checkbox" value="Hematemesis / Melena" /> Hematemesis / Melena</label><label class="chk"><input class="clinical-check" id="liver_1_12" type="checkbox" value="Confusion / Altered sensorium" /> Confusion / Altered
                        sensorium</label><label class="chk"><input class="clinical-check" id="liver_1_13" type="checkbox" value="Weight loss" /> Weight
                        loss</label><label class="chk"><input class="clinical-check" id="liver_1_14" type="checkbox" value="Fever" /> Fever</label><label class="chk"><input class="clinical-check" id="liver_1_15" type="checkbox" value="Easy bruising / bleeding" /> Easy bruising /
                        bleeding</label><label class="chk"><input class="clinical-check" id="liver_1_16" type="checkbox" value="Others" /> Others</label>
                </div>
            </div>
            <div class="fld s1"><label class="lbl">Other complaints</label><input class="form-control" id="liver_1_17" placeholder="Specify other complaints" type="text" /></div>
            <div class="fld s1"><label class="lbl">Duration &amp; Details</label><textarea class="form-control" id="liver_1_18" placeholder="" rows="2"></textarea></div>
            <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" id="liver_1_19" placeholder="Remarks" rows="9"></textarea></div>
        </div>
    </div>
    <div class="tab-pane fade" id="section2" role="tabpanel" data-section="History" data-disease-section="History">
        <div class="sbody">
            <div class="fld s1"><label class="lbl">HOPI: History of Present Illness</label><textarea class="form-control" id="liver_2_1" placeholder="" rows="3"></textarea></div>
            <div class="conds" style="--n:2">
                <div class="chead">
                    <div class="ch">Alcohol History</div>
                    <div class="ch">Blood Transfusion H/O</div>
                </div>
                <div class="cbody">
                    <div data-h="Alcohol History"><select class="form-control" id="liver_2_2">
                            <option value="">--select--</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select><textarea class="form-control" id="liver_2_3" placeholder="Remarks" rows="3"></textarea></div>
                    <div data-h="Blood Transfusion H/O"><select class="form-control" id="liver_2_4">
                            <option value="">--select--</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select><textarea class="form-control" id="liver_2_5" placeholder="Remarks" rows="3"></textarea></div>
                </div>
            </div>
            <div class="fld s1"><label class="lbl">Qty/Day &amp; Duration</label><input class="form-control" id="liver_2_6" placeholder="" type="text" /></div>
            <div class="row g2">
                <div class="fld s1"><label class="lbl">Drug / Herbal H/O</label><textarea class="form-control" id="liver_2_7" placeholder="" rows="2"></textarea></div>
                <div class="fld s1"><label class="lbl">Family H/O Liver Disease</label><textarea class="form-control" id="liver_2_8" placeholder="" rows="2"></textarea></div>
            </div>
            <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" id="liver_2_9" placeholder="Remarks" rows="9"></textarea></div>
        </div>
    </div>
    <div class="tab-pane fade" id="section3" role="tabpanel" data-section="General Examination" data-disease-section="General Examination">
        <div class="sbody">
            <div class="fld s1"><label class="lbl">Findings</label>
                <div class="checks c4"><label class="chk"><input class="clinical-check" id="liver_3_1" type="checkbox" value="Icterus (+/−)" /> Icterus (+/−)</label><label class="chk"><input class="clinical-check" id="liver_3_2" type="checkbox" value="Pallor (+/−)" /> Pallor (+/−)</label><label class="chk"><input class="clinical-check" id="liver_3_3" type="checkbox" value="Clubbing (+/−)" /> Clubbing (+/−)</label><label class="chk"><input class="clinical-check" id="liver_3_4" type="checkbox" value="Spider nevi" /> Spider nevi</label><label class="chk"><input class="clinical-check" id="liver_3_5" type="checkbox" value="Palmar erythema" /> Palmar erythema</label><label class="chk"><input class="clinical-check" id="liver_3_6" type="checkbox" value="Dupuytren's contracture" />
                        Dupuytren's contracture</label><label class="chk"><input class="clinical-check" id="liver_3_7" type="checkbox" value="Parotid enlargement" /> Parotid enlargement</label><label class="chk"><input class="clinical-check" id="liver_3_8" type="checkbox" value="Gynecomastia" /> Gynecomastia</label><label class="chk"><input class="clinical-check" id="liver_3_9" type="checkbox" value="Ascites (shifting dullness)" /> Ascites (shifting dullness)</label><label class="chk"><input class="clinical-check" id="liver_3_10" type="checkbox" value="Caput medusae" /> Caput medusae</label><label class="chk"><input class="clinical-check" id="liver_3_11" type="checkbox" value="Fetor hepaticus" /> Fetor
                        hepaticus</label><label class="chk"><input class="clinical-check" id="liver_3_12" type="checkbox" value="Asterixis" />
                        Asterixis</label><label class="chk"><input class="clinical-check" id="liver_3_13" type="checkbox" value="Pedal edema" /> Pedal
                        edema</label><label class="chk"><input class="clinical-check" id="liver_3_14" type="checkbox" value="Scratch marks / excoriation" /> Scratch marks / excoriation</label><label class="chk"><input class="clinical-check" id="liver_3_15" type="checkbox" value="Lymphadenopathy" /> Lymphadenopathy</label><label class="chk"><input class="clinical-check" id="liver_3_16" type="checkbox" value="Cyanosis (−)" /> Cyanosis (−)</label></div>
            </div>
            <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" id="liver_3_17" placeholder="Remarks" rows="9"></textarea></div>
        </div>
    </div>
    <div class="tab-pane fade" id="section4" role="tabpanel" data-section="Systemic Examination — Abdomen / Hepatic" data-disease-section="Systemic Examination — Abdomen / Hepatic">
        <div class="sbody">
            <div class="fld s1"><label class="lbl">Inspection</label><textarea class="form-control" id="liver_4_1" placeholder="" rows="2"></textarea></div>
            <h4 class="sub">Liver</h4>
            <div class="fld s1"><label class="lbl">Liver — Size (cm below costal margin)</label><input class="form-control" id="liver_4_2" placeholder="cm" step="any" type="number" /></div>
            <div class="conds" style="--n:4">
                <div class="chead">
                    <div class="ch">Consistency</div>
                    <div class="ch">Surface</div>
                    <div class="ch">Tenderness</div>
                    <div class="ch">Edge</div>
                </div>
                <div class="cbody">
                    <div data-h="Consistency"><select class="form-control" id="liver_4_3">
                            <option value="">--select--</option>
                            <option value="Soft">Soft</option>
                            <option value="Firm">Firm</option>
                            <option value="Hard">Hard</option>
                        </select><textarea class="form-control" id="liver_4_4" placeholder="Remarks" rows="3"></textarea></div>
                    <div data-h="Surface"><select class="form-control" id="liver_4_5">
                            <option value="">--select--</option>
                            <option value="Smooth">Smooth</option>
                            <option value="Nodular">Nodular</option>
                        </select><textarea class="form-control" id="liver_4_6" placeholder="Remarks" rows="3"></textarea></div>
                    <div data-h="Tenderness"><select class="form-control" id="liver_4_7">
                            <option value="">--select--</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select><textarea class="form-control" id="liver_4_8" placeholder="Remarks" rows="3"></textarea></div>
                    <div data-h="Edge"><select class="form-control" id="liver_4_9">
                            <option value="">--select--</option>
                            <option value="Sharp">Sharp</option>
                            <option value="Rounded">Rounded</option>
                            <option value="Irregular">Irregular</option>
                        </select><textarea class="form-control" id="liver_4_10" placeholder="Remarks" rows="3"></textarea></div>
                </div>
            </div>
            <h4 class="sub">Spleen</h4>
            <div class="row g2">
                <div class="fld s1"><label class="lbl">Spleen</label><select class="form-control" id="liver_4_11">
                        <option value="">--select--</option>
                        <option value="Not palpable">Not palpable</option>
                        <option value="Palpable">Palpable</option>
                    </select></div>
                <div class="fld s1"><label class="lbl">cm below LCM</label><input class="form-control" id="liver_4_12" placeholder="cm" step="any" type="number" /></div>
            </div>
            <h4 class="sub">Percussion</h4>
            <div class="fld s1"><label class="lbl">Liver span (cm)</label><input class="form-control" id="liver_4_13" placeholder="cm" step="any" type="number" /></div>
            <div class="conds" style="--n:3">
                <div class="chead">
                    <div class="ch">Shifting dullness</div>
                    <div class="ch">Fluid thrill</div>
                    <div class="ch">Puddle sign</div>
                </div>
                <div class="cbody">
                    <div data-h="Shifting dullness"><select class="form-control" id="liver_4_14">
                            <option value="">--select--</option>
                            <option value="Present">Present</option>
                            <option value="Absent">Absent</option>
                        </select><textarea class="form-control" id="liver_4_15" placeholder="Remarks" rows="3"></textarea></div>
                    <div data-h="Fluid thrill"><select class="form-control" id="liver_4_16">
                            <option value="">--select--</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select><textarea class="form-control" id="liver_4_17" placeholder="Remarks" rows="3"></textarea></div>
                    <div data-h="Puddle sign"><select class="form-control" id="liver_4_18">
                            <option value="">--select--</option>
                            <option value="Positive">Positive</option>
                            <option value="Negative">Negative</option>
                        </select><textarea class="form-control" id="liver_4_19" placeholder="Remarks" rows="3"></textarea></div>
                </div>
            </div>
            <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" id="liver_4_20" placeholder="Remarks" rows="9"></textarea></div>
        </div>
    </div>
    <div class="tab-pane fade" id="section5" role="tabpanel" data-section="Ayurveda Assessment" data-disease-section="Ayurveda Assessment">
        <div class="sbody">
            <h4 class="sub">Prakriti &amp; Dosha Analysis</h4>
            <div class="row g4">
                <div class="fld s1"><label class="lbl">Prakriti</label><select class="form-control" id="liver_5_1">
                        <option value="">--select--</option>
                        <option value="Vata">Vata</option>
                        <option value="Pitta">Pitta</option>
                        <option value="Kapha">Kapha</option>
                        <option value="Dwi-doshaja">Dwi-doshaja</option>
                        <option value="Sannipatika">Sannipatika</option>
                    </select></div>
                <div class="fld s1"><label class="lbl">Vikriti (Vitiated)</label>
                    <div class="checks c3"><label class="chk"><input class="clinical-check" id="liver_5_2" type="checkbox" value="Vata" /> Vata</label><label class="chk"><input class="clinical-check" id="liver_5_3" type="checkbox" value="Pitta" />
                            Pitta</label><label class="chk"><input class="clinical-check" id="liver_5_4" type="checkbox" value="Kapha" /> Kapha</label>
                    </div>
                </div>
                <div class="fld s1"><label class="lbl">Agni</label><select class="form-control" id="liver_5_5">
                        <option value="">--select--</option>
                        <option value="Vishama">Vishama</option>
                        <option value="Tikshna">Tikshna</option>
                        <option value="Manda">Manda</option>
                        <option value="Sama">Sama</option>
                    </select></div>
                <div class="fld s1"><label class="lbl">Ama</label><select class="form-control" id="liver_5_6">
                        <option value="">--select--</option>
                        <option value="Ama present">Ama present</option>
                        <option value="Nirama">Nirama</option>
                    </select></div>
            </div>
            <div class="row g4">
                <div class="fld s1"><label class="lbl">Roga / Rogi Bala</label><select class="form-control" id="liver_5_7">
                        <option value="">--select--</option>
                        <option value="Pravara">Pravara</option>
                        <option value="Madhyama">Madhyama</option>
                        <option value="Avara">Avara</option>
                    </select></div>
                <div class="fld s1"><label class="lbl">Koshta</label><select class="form-control" id="liver_5_8">
                        <option value="">--select--</option>
                        <option value="Krura">Krura</option>
                        <option value="Mrudu">Mrudu</option>
                        <option value="Madhyama">Madhyama</option>
                    </select></div>
                <div class="fld s2"><label class="lbl">Srotas</label>
                    <div class="checks c3"><label class="chk"><input class="clinical-check" id="liver_5_9" type="checkbox" value="Yakritvaha" /> Yakritvaha</label><label class="chk"><input class="clinical-check" id="liver_5_10" type="checkbox" value="Rasavaha" /> Rasavaha</label><label class="chk"><input class="clinical-check" id="liver_5_11" type="checkbox" value="Raktavaha" /> Raktavaha</label></div>
                </div>
            </div>
            <div class="fld s1"><label class="lbl">Dushya (Tissues Affected)</label>
                <div class="checks c5"><label class="chk"><input class="clinical-check" id="liver_5_12" type="checkbox" value="Rasa" /> Rasa</label><label class="chk"><input class="clinical-check" id="liver_5_13" type="checkbox" value="Rakta" />
                        Rakta</label><label class="chk"><input class="clinical-check" id="liver_5_14" type="checkbox" value="Mamsa" />
                        Mamsa</label><label class="chk"><input class="clinical-check" id="liver_5_15" type="checkbox" value="Meda" /> Meda</label><label class="chk"><input class="clinical-check" id="liver_5_16" type="checkbox" value="Yakrit (Liver)" /> Yakrit (Liver)</label></div>
            </div>
            <div class="fld s1"><label class="lbl">Nidana (Etiology)</label>
                <div class="checks c5"><label class="chk"><input class="clinical-check" id="liver_5_17" type="checkbox" value="Virudhahara" /> Virudhahara</label><label class="chk"><input class="clinical-check" id="liver_5_18" type="checkbox" value="Madya sevana" /> Madya sevana</label><label class="chk"><input class="clinical-check" id="liver_5_19" type="checkbox" value="Kshara / Agni" /> Kshara / Agni</label><label class="chk"><input class="clinical-check" id="liver_5_20" type="checkbox" value="Vidahi dravya" /> Vidahi dravya</label><label class="chk"><input class="clinical-check" id="liver_5_21" type="checkbox" value="Krimi" /> Krimi</label></div>
            </div>
            <div class="row g3">
                <div class="fld s1"><label class="lbl">Samprapti</label><textarea class="form-control" id="liver_5_22" placeholder="" rows="2"></textarea></div>
                <div class="fld s1"><label class="lbl">Nadi Pariksha</label><textarea class="form-control" id="liver_5_23" placeholder="" rows="2"></textarea></div>
                <div class="fld s1"><label class="lbl">Jihva / Netra Pariksha</label><textarea class="form-control" id="liver_5_24" placeholder="" rows="2"></textarea></div>
            </div>
            <div class="fld s1"><label class="lbl">Mala / Mutra</label><textarea class="form-control" id="liver_5_25" placeholder="" rows="2"></textarea></div>
            <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" id="liver_5_26" placeholder="Remarks" rows="9"></textarea></div>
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
                        <td>HB (g/dL)</td>
                        <td><input class="form-control" data-ds-lab="" data-ref="12–17" id="liver_6_1" placeholder="Result" step="any" type="number" /></td>
                        <td>12–17</td>
                        <td><span class="flag" data-flag=""></span> </td>
                    </tr>
                    <tr>
                        <td>T. Bilirubin</td>
                        <td><input class="form-control" data-ds-lab="" data-ref="0.1–1.2" id="liver_6_2" placeholder="Result" step="any" type="number" /></td>
                        <td>0.1–1.2</td>
                        <td><span class="flag" data-flag=""></span> </td>
                    </tr>
                    <tr>
                        <td>D. Bilirubin</td>
                        <td><input class="form-control" data-ds-lab="" data-ref="0.0–0.3" id="liver_6_3" placeholder="Result" step="any" type="number" /></td>
                        <td>0.0–0.3</td>
                        <td><span class="flag" data-flag=""></span> </td>
                    </tr>
                    <tr>
                        <td>SGOT (AST)</td>
                        <td><input class="form-control" data-ds-lab="" data-ref="5–40" id="liver_6_4" placeholder="Result" step="any" type="number" /></td>
                        <td>5–40</td>
                        <td><span class="flag" data-flag=""></span> </td>
                    </tr>
                    <tr>
                        <td>SGPT (ALT)</td>
                        <td><input class="form-control" data-ds-lab="" data-ref="7–56" id="liver_6_5" placeholder="Result" step="any" type="number" /></td>
                        <td>7–56</td>
                        <td><span class="flag" data-flag=""></span> </td>
                    </tr>
                    <tr>
                        <td>ALP</td>
                        <td><input class="form-control" data-ds-lab="" data-ref="44–147" id="liver_6_6" placeholder="Result" step="any" type="number" /></td>
                        <td>44–147</td>
                        <td><span class="flag" data-flag=""></span> </td>
                    </tr>
                    <tr>
                        <td>GGT</td>
                        <td><input class="form-control" data-ds-lab="" data-ref="9–48" id="liver_6_7" placeholder="Result" step="any" type="number" /></td>
                        <td>9–48</td>
                        <td><span class="flag" data-flag=""></span> </td>
                    </tr>
                    <tr>
                        <td>S. Albumin</td>
                        <td><input class="form-control" data-ds-lab="" data-ref="3.5–5.5" id="liver_6_8" placeholder="Result" step="any" type="number" /></td>
                        <td>3.5–5.5</td>
                        <td><span class="flag" data-flag=""></span> </td>
                    </tr>
                    <tr>
                        <td>PT / INR</td>
                        <td><input class="form-control" data-ds-lab="" data-ref="&lt;1.1" id="liver_6_9" placeholder="INR" step="any" type="number" /></td>
                        <td>INR &lt;1.1</td>
                        <td><span class="flag" data-flag=""></span> </td>
                    </tr>
                    <tr>
                        <td>Platelets</td>
                        <td><input class="form-control" data-ds-lab="" data-ref="1.5–4.5" id="liver_6_10" placeholder="Result" step="any" type="number" /></td>
                        <td>1.5–4.5L</td>
                        <td><span class="flag" data-flag=""></span> </td>
                    </tr>
                    <tr>
                        <td>Creatinine</td>
                        <td><input class="form-control" data-ds-lab="" data-ref="0.7–1.3" id="liver_6_11" placeholder="Result" step="any" type="number" /></td>
                        <td>0.7–1.3</td>
                        <td><span class="flag" data-flag=""></span> </td>
                    </tr>
                    <tr>
                        <td>Na⁺ / K⁺</td>
                        <td class="lab-multi"><input class="form-control" data-ds-lab="" data-ref="136–145" id="liver_6_12" placeholder="Na⁺" step="any" type="number" /><input class="form-control" data-ds-lab="" data-ref="3.5–5" id="liver_6_13" placeholder="K⁺" step="any" type="number" />
                        </td>
                        <td>136–145 / 3.5–5</td>
                        <td><span class="flag" data-flag=""></span> <span class="flag" data-flag=""></span>
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="row g2">
                <?php /*
                <div class="fld s1"><label class="lbl">Viral Markers</label>
                    <div class="checks c4"><label class="chk"><input class="clinical-check" id="liver_6_14" type="checkbox" value="HBsAg" /> HBsAg</label><label class="chk"><input class="clinical-check" id="liver_6_15" type="checkbox" value="Anti-HCV" /> Anti-HCV</label><label class="chk"><input class="clinical-check" id="liver_6_16" type="checkbox" value="HAV IgM" /> HAV IgM</label><label class="chk"><input class="clinical-check" id="liver_6_17" type="checkbox" value="HEV IgM" /> HEV IgM</label><label class="chk"><input class="clinical-check" id="liver_6_18" type="checkbox" value="HDV" /> HDV</label><label class="chk"><input class="clinical-check" id="liver_6_19" type="checkbox" value="HBV DNA" />
                            HBV DNA</label><label class="chk"><input class="clinical-check" id="liver_6_20" type="checkbox" value="HCV RNA" /> HCV
                            RNA</label><label class="chk"><input class="clinical-check" id="liver_6_21" type="checkbox" value="CMV / EBV" /> CMV /
                            EBV</label></div>
                </div> */ ?>
                <div class="fld s1"><label class="lbl">Imaging</label>
                    <div class="checks c3"><label class="chk"><input class="clinical-check" id="liver_6_22" type="checkbox" value="USG Abdomen" /> USG Abdomen</label><label class="chk"><input class="clinical-check" id="liver_6_23" type="checkbox" value="CT Abdomen" /> CT Abdomen</label><label class="chk"><input class="clinical-check" id="liver_6_24" type="checkbox" value="MRI / MRCP" /> MRI / MRCP</label><label class="chk"><input class="clinical-check" id="liver_6_25" type="checkbox" value="FibroScan" /> FibroScan</label><label class="chk"><input class="clinical-check" id="liver_6_26" type="checkbox" value="ERCP" /> ERCP</label><label class="chk"><input class="clinical-check" id="liver_6_27" type="checkbox" value="Liver Biopsy" /> Liver Biopsy</label></div>
                </div>
            </div>
            <div class="row g3">
                <div class="fld s2"><label class="lbl">Additional</label>
                    <div class="checks c3"><label class="chk"><input class="clinical-check" id="liver_6_28" type="checkbox" value="ANA / AMA / ASMA" /> ANA / AMA / ASMA</label><label class="chk"><input class="clinical-check" id="liver_6_29" type="checkbox" value="Ceruloplasmin" /> Ceruloplasmin</label><label class="chk"><input class="clinical-check" id="liver_6_30" type="checkbox" value="Iron / Ferritin" /> Iron /
                            Ferritin</label><label class="chk"><input class="clinical-check" id="liver_6_31" type="checkbox" value="AFP" />
                            AFP</label><label class="chk"><input class="clinical-check" id="liver_6_32" type="checkbox" value="Ascitic fluid analysis" /> Ascitic fluid analysis</label><label class="chk"><input class="clinical-check" id="liver_6_33" type="checkbox" value="Others" /> Others</label></div>
                </div>
                <div class="fld s1"><label class="lbl">Others (specify)</label><input class="form-control" id="liver_6_34" placeholder="" type="text" /></div>
            </div>
            <div class="row g2">
                <div class="fld s1"><label class="lbl">Child-Pugh Score</label><select class="form-control" id="liver_6_35">
                        <option value="">--select--</option>
                        <option value="A">A</option>
                        <option value="B">B</option>
                        <option value="C">C</option>
                    </select></div>
                <div class="fld s1"><label class="lbl">MELD Score</label><input class="form-control" id="liver_6_36" placeholder="" type="text" />
                </div>
            </div>
            <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" id="liver_6_37" placeholder="Remarks" rows="9"></textarea></div>
        </div>
    </div>
    <div class="tab-pane fade" id="section7" role="tabpanel" data-section="Diagnosis" data-disease-section="Diagnosis">
        <div class="sbody">
            <div class="row g2">
                <div class="panel">
                    <h4 class="sub">🌿 Ayurveda Diagnosis</h4>
                    <div class="fld s1"><label class="lbl">Roga Nidana</label><input class="form-control" id="liver_7_1" placeholder="" type="text" /></div>
                    <div class="fld s1"><label class="lbl">Roga (Disease)</label>
                        <div class="checks c2"><label class="chk"><input class="clinical-check" id="liver_7_2" type="checkbox" value="Kamala" /> Kamala</label><label class="chk"><input class="clinical-check" id="liver_7_3" type="checkbox" value="Pandu" /> Pandu</label><label class="chk"><input class="clinical-check" id="liver_7_4" type="checkbox" value="Yakritodara" /> Yakritodara</label><label class="chk"><input class="clinical-check" id="liver_7_5" type="checkbox" value="Halimaka" /> Halimaka</label></div>
                    </div>
                    <div class="fld s1"><label class="lbl">Any other Dx</label><input class="form-control" id="liver_7_6" placeholder="" type="text" /></div>
                    <div class="fld s1"><label class="lbl">Upadrava</label><input class="form-control" id="liver_7_7" placeholder="" type="text" /></div>
                    <div class="fld s1"><label class="lbl">Samprapti Ghataka</label><input class="form-control" id="liver_7_8" placeholder="" type="text" /></div>
                    <div class="fld s1"><label class="lbl">Chikitsa Sutra</label><textarea class="form-control" id="liver_7_9" placeholder="" rows="2"></textarea></div>
                </div>
                <div class="panel">
                    <h4 class="sub">⚖ Modern Diagnosis</h4>
                    <div class="fld s1"><label class="lbl">Provisional Diagnosis</label><textarea class="form-control" id="liver_7_10" placeholder="" rows="2"></textarea></div>
                    <div class="fld s1"><label class="lbl">Differential Diagnosis</label><textarea class="form-control" id="liver_7_11" placeholder="" rows="2"></textarea></div>
                    <div class="fld s1"><label class="lbl">Etiology</label>
                        <div class="checks c2"><label class="chk"><input class="clinical-check" id="liver_7_12" type="checkbox" value="Viral" /> Viral</label><label class="chk"><input class="clinical-check" id="liver_7_13" type="checkbox" value="Alcoholic" /> Alcoholic</label><label class="chk"><input class="clinical-check" id="liver_7_14" type="checkbox" value="NAFLD/NASH" /> NAFLD/NASH</label><label class="chk"><input class="clinical-check" id="liver_7_15" type="checkbox" value="Autoimmune" /> Autoimmune</label><label class="chk"><input class="clinical-check" id="liver_7_16" type="checkbox" value="Drug-induced" /> Drug-induced</label></div>
                    </div>
                    <div class="fld s1"><label class="lbl">Stage / Grade</label><input class="form-control" id="liver_7_17" placeholder="" type="text" /></div>
                    <div class="fld s1"><label class="lbl">ICD Code</label><input class="form-control" id="liver_7_18" placeholder="" type="text" />
                    </div>
                </div>
            </div>
            <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" id="liver_7_19" placeholder="Remarks" rows="9"></textarea></div>
        </div>
    </div>
    <div class="tab-pane fade" id="section8" role="tabpanel" data-section="Treatment Plan" data-disease-section="Treatment Plan">
        <div class="sbody">
            <div class="row g2">
                <div class="panel">
                    <h4 class="sub">🌿 Ayurveda Treatment Plan</h4>
                    <div class="fld s1"><label class="lbl">Shodhana / Shamana</label>
                        <div class="checks c2"><label class="chk"><input class="clinical-check" id="liver_8_1" type="checkbox" value="Vamana" /> Vamana</label><label class="chk"><input class="clinical-check" id="liver_8_2" type="checkbox" value="Virechana" /> Virechana</label><label class="chk"><input class="clinical-check" id="liver_8_3" type="checkbox" value="Basti" /> Basti</label><label class="chk"><input class="clinical-check" id="liver_8_4" type="checkbox" value="Raktamokshana" /> Raktamokshana</label><label class="chk"><input class="clinical-check" id="liver_8_5" type="checkbox" value="Shamana Chikitsa" /> Shamana Chikitsa</label><label class="chk"><input class="clinical-check" id="liver_8_6" type="checkbox" value="Rasayana" /> Rasayana</label></div>
                    </div>
                    <div class="fld s1"><label class="lbl">Internal Medicine</label><textarea class="form-control" id="liver_8_7" placeholder="" rows="3"></textarea></div>
                    <div class="fld s1"><label class="lbl">External Applications</label><textarea class="form-control" id="liver_8_8" placeholder="" rows="2"></textarea></div>
                    <div class="fld s1"><label class="lbl">Pathya / Ahara (Diet)</label><textarea class="form-control" id="liver_8_9" placeholder="" rows="2"></textarea></div>
                    <div class="fld s1"><label class="lbl">Apathya (Avoid)</label><textarea class="form-control" id="liver_8_10" placeholder="" rows="2"></textarea></div>
                    <div class="fld s1"><label class="lbl">Vihara / Lifestyle</label><textarea class="form-control" id="liver_8_11" placeholder="" rows="2"></textarea></div>
                </div>
                <div class="panel">
                    <h4 class="sub">⚖ Modern Treatment Plan</h4>
                    <div class="fld s1"><label class="lbl">Pharmacotherapy</label><textarea class="form-control" id="liver_8_12" placeholder="" rows="3"></textarea></div>
                    <div class="fld s1"><label class="lbl">Intervention / Procedure</label>
                        <div class="checks c2"><label class="chk"><input class="clinical-check" id="liver_8_13" type="checkbox" value="Paracentesis" /> Paracentesis</label><label class="chk"><input class="clinical-check" id="liver_8_14" type="checkbox" value="Endoscopy / Banding" /> Endoscopy /
                                Banding</label><label class="chk"><input class="clinical-check" id="liver_8_15" type="checkbox" value="TIPS" />
                                TIPS</label><label class="chk"><input class="clinical-check" id="liver_8_16" type="checkbox" value="Transplant referral" /> Transplant referral</label></div>
                    </div>
                    <div class="fld s1"><label class="lbl">Supportive Care</label><textarea class="form-control" id="liver_8_17" placeholder="" rows="2"></textarea></div>
                    <div class="fld s1"><label class="lbl">Dietary Advice</label><textarea class="form-control" id="liver_8_18" placeholder="" rows="2"></textarea></div>
                    <div class="fld s1"><label class="lbl">Lifestyle Advice</label><textarea class="form-control" id="liver_8_19" placeholder="" rows="2"></textarea></div>
                </div>
            </div>
            <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" id="liver_8_20" placeholder="Remarks" rows="9"></textarea></div>
        </div>
    </div>
    <div class="tab-pane fade" id="section9" role="tabpanel" data-section="Advice / Follow-up" data-disease-section="Advice / Follow-up">
        <div class="sbody">
            <div class="row g2">
                <div class="fld s1"><label class="lbl">Warning Signs Explained</label><select class="form-control" id="liver_9_1">
                        <option value="">--select--</option>
                        <option value="Yes">Yes</option>
                        <option value="No">No</option>
                    </select></div>
                <div class="fld s1"><label class="lbl">Follow-up Date</label><input class="form-control" id="liver_9_2" placeholder="" type="date" /></div>
            </div>
            <div class="row g2">
                <div class="fld s1"><label class="lbl">Diet</label><textarea class="form-control" id="liver_9_3" placeholder="" rows="2"></textarea></div>
                <div class="fld s1"><label class="lbl">Activity</label><textarea class="form-control" id="liver_9_4" placeholder="" rows="2"></textarea></div>
            </div>
            <div class="row g2">
                <div class="fld s1"><label class="lbl">Next Investigations</label><input class="form-control" id="liver_9_5" placeholder="" type="text" /></div>
                <div class="fld s1"><label class="lbl">Referral</label><input class="form-control" id="liver_9_6" placeholder="" type="text" />
                </div>
            </div>
            <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" id="liver_9_7" placeholder="Remarks" rows="9"></textarea></div>
        </div>
    </div>
</div><?php include __DIR__ . "/common/footer.php"; ?>