<?php $assessmentType = "skin_disease";
$assessmentTitle = "Skin Disease Assessment";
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
    <li class="nav-item"><a class="nav-link" href="#section4" role="tab"><span class="step">4</span><span class="step-label">Cutaneous Examination — Lesion Assessment</span>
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
                <div class="checks c4"><label class="chk"><input class="clinical-check" id="skin_1_1" type="checkbox" value="Rash / eruption" /> Rash / eruption</label><label class="chk"><input class="clinical-check" id="skin_1_2" type="checkbox" value="Pruritus (itching)" /> Pruritus (itching)</label><label class="chk"><input class="clinical-check" id="skin_1_3" type="checkbox" value="Scaling / flaking" /> Scaling / flaking</label><label class="chk"><input class="clinical-check" id="skin_1_4" type="checkbox" value="Discoloration" /> Discoloration</label><label class="chk"><input class="clinical-check" id="skin_1_5" type="checkbox" value="Vesicles / bullae" /> Vesicles / bullae</label><label class="chk"><input class="clinical-check" id="skin_1_6" type="checkbox" value="Pustules" /> Pustules</label><label class="chk"><input class="clinical-check" id="skin_1_7" type="checkbox" value="Ulceration" /> Ulceration</label><label class="chk"><input class="clinical-check" id="skin_1_8" type="checkbox" value="Nodule / mass" /> Nodule / mass</label><label class="chk"><input class="clinical-check" id="skin_1_9" type="checkbox" value="Hair loss (alopecia)" /> Hair loss
                        (alopecia)</label><label class="chk"><input class="clinical-check" id="skin_1_10" type="checkbox" value="Nail changes" /> Nail
                        changes</label><label class="chk"><input class="clinical-check" id="skin_1_11" type="checkbox" value="Pigmentation changes" />
                        Pigmentation changes</label><label class="chk"><input class="clinical-check" id="skin_1_12" type="checkbox" value="Depigmentation" /> Depigmentation</label><label class="chk"><input class="clinical-check" id="skin_1_13" type="checkbox" value="Burning sensation" /> Burning sensation</label><label class="chk"><input class="clinical-check" id="skin_1_14" type="checkbox" value="Pain at lesion site" /> Pain at lesion site</label><label class="chk"><input class="clinical-check" id="skin_1_15" type="checkbox" value="Oozing / discharge" /> Oozing / discharge</label><label class="chk"><input class="clinical-check" id="skin_1_16" type="checkbox" value="Others" /> Others</label></div>
            </div>
            <div class="fld s1"><label class="lbl">Other complaints</label><input class="form-control" id="skin_1_17" placeholder="Specify other complaints" type="text" /></div>
            <div class="fld s1"><label class="lbl">Duration &amp; Details</label><textarea class="form-control" id="skin_1_18" placeholder="" rows="2"></textarea></div>
            <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" id="skin_1_19" placeholder="Remarks" rows="9"></textarea></div>
        </div>
    </div>
    <div class="tab-pane fade" id="section2" role="tabpanel" data-section="History" data-disease-section="History">
        <div class="sbody">
            <div class="fld s1"><label class="lbl">HOPI (onset, progression)</label><textarea class="form-control" id="skin_2_1" placeholder="" rows="3"></textarea></div>
            <div class="row g3">
                <div class="fld s1"><label class="lbl">Aggravating Factors</label>
                    <div class="checks c3"><label class="chk"><input class="clinical-check" id="skin_2_2" type="checkbox" value="Sun" /> Sun</label><label class="chk"><input class="clinical-check" id="skin_2_3" type="checkbox" value="Heat" /> Heat</label><label class="chk"><input class="clinical-check" id="skin_2_4" type="checkbox" value="Stress" /> Stress</label><label class="chk"><input class="clinical-check" id="skin_2_5" type="checkbox" value="Food" /> Food</label><label class="chk"><input class="clinical-check" id="skin_2_6" type="checkbox" value="Drugs" /> Drugs</label><label class="chk"><input class="clinical-check" id="skin_2_7" type="checkbox" value="Season" /> Season</label></div>
                </div>
                <div class="fld s1"><label class="lbl">Personal H/O Atopy</label>
                    <div class="checks c1"><label class="chk"><input class="clinical-check" id="skin_2_8" type="checkbox" value="Asthma" /> Asthma</label><label class="chk"><input class="clinical-check" id="skin_2_9" type="checkbox" value="Allergic rhinitis" /> Allergic rhinitis</label><label class="chk"><input class="clinical-check" id="skin_2_10" type="checkbox" value="Eczema" /> Eczema</label></div>
                </div>
                <div class="fld s1"><label class="lbl">Systemic Symptoms</label>
                    <div class="checks c1"><label class="chk"><input class="clinical-check" id="skin_2_11" type="checkbox" value="Fever" /> Fever</label><label class="chk"><input class="clinical-check" id="skin_2_12" type="checkbox" value="Joint pain" /> Joint pain</label><label class="chk"><input class="clinical-check" id="skin_2_13" type="checkbox" value="Weight loss" /> Weight loss</label></div>
                </div>
            </div>
            <div class="row g2">
                <div class="fld s1"><label class="lbl">Previous Treatment</label><textarea class="form-control" id="skin_2_14" placeholder="" rows="2"></textarea></div>
                <div class="fld s1"><label class="lbl">Drug Allergies</label><textarea class="form-control" id="skin_2_15" placeholder="" rows="2"></textarea></div>
            </div>
            <div class="row g2">
                <div class="fld s1"><label class="lbl">Family H/O Skin Disease</label><textarea class="form-control" id="skin_2_16" placeholder="" rows="2"></textarea></div>
                <div class="fld s1"><label class="lbl">Occupation / Exposures</label><textarea class="form-control" id="skin_2_17" placeholder="" rows="2"></textarea></div>
            </div>
            <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" id="skin_2_18" placeholder="Remarks" rows="9"></textarea></div>
        </div>
    </div>
    <div class="tab-pane fade" id="section3" role="tabpanel" data-section="General Examination" data-disease-section="General Examination">
        <div class="sbody">
            <div class="fld s1"><label class="lbl">Findings</label>
                <div class="checks c4"><label class="chk"><input class="clinical-check" id="skin_3_1" type="checkbox" value="Pallor" /> Pallor</label><label class="chk"><input class="clinical-check" id="skin_3_2" type="checkbox" value="Icterus" /> Icterus</label><label class="chk"><input class="clinical-check" id="skin_3_3" type="checkbox" value="Lymphadenopathy" /> Lymphadenopathy</label><label class="chk"><input class="clinical-check" id="skin_3_4" type="checkbox" value="Hepatomegaly" /> Hepatomegaly</label><label class="chk"><input class="clinical-check" id="skin_3_5" type="checkbox" value="Splenomegaly" /> Splenomegaly</label><label class="chk"><input class="clinical-check" id="skin_3_6" type="checkbox" value="Joint swelling" /> Joint swelling</label><label class="chk"><input class="clinical-check" id="skin_3_7" type="checkbox" value="Mucosal lesions" /> Mucosal lesions</label><label class="chk"><input class="clinical-check" id="skin_3_8" type="checkbox" value="Oral ulcers" /> Oral ulcers</label><label class="chk"><input class="clinical-check" id="skin_3_9" type="checkbox" value="Genital lesions" /> Genital
                        lesions</label><label class="chk"><input class="clinical-check" id="skin_3_10" type="checkbox" value="Fever" />
                        Fever</label><label class="chk"><input class="clinical-check" id="skin_3_11" type="checkbox" value="Clubbing" />
                        Clubbing</label><label class="chk"><input class="clinical-check" id="skin_3_12" type="checkbox" value="Thyroid enlargement" /> Thyroid enlargement</label><label class="chk"><input class="clinical-check" id="skin_3_13" type="checkbox" value="Peripheral neuropathy" /> Peripheral neuropathy</label><label class="chk"><input class="clinical-check" id="skin_3_14" type="checkbox" value="Anaemia signs" /> Anaemia signs</label><label class="chk"><input class="clinical-check" id="skin_3_15" type="checkbox" value="Generalized edema" /> Generalized
                        edema</label><label class="chk"><input class="clinical-check" id="skin_3_16" type="checkbox" value="Others" /> Others</label>
                </div>
            </div>
            <div class="fld s1"><label class="lbl">Others (specify)</label><input class="form-control" id="skin_3_17" placeholder="" type="text" /></div>
            <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" id="skin_3_18" placeholder="Remarks" rows="9"></textarea></div>
        </div>
    </div>
    <div class="tab-pane fade" id="section4" role="tabpanel" data-section="Cutaneous Examination — Lesion Assessment" data-disease-section="Cutaneous Examination — Lesion Assessment">
        <div class="sbody">
            <div class="fld s1"><label class="lbl">Primary Lesion</label>
                <div class="checks c6"><label class="chk"><input class="clinical-check" id="skin_4_1" type="checkbox" value="Macule" /> Macule</label><label class="chk"><input class="clinical-check" id="skin_4_2" type="checkbox" value="Papule" /> Papule</label><label class="chk"><input class="clinical-check" id="skin_4_3" type="checkbox" value="Nodule" /> Nodule</label><label class="chk"><input class="clinical-check" id="skin_4_4" type="checkbox" value="Plaque" /> Plaque</label><label class="chk"><input class="clinical-check" id="skin_4_5" type="checkbox" value="Vesicle" /> Vesicle</label><label class="chk"><input class="clinical-check" id="skin_4_6" type="checkbox" value="Bulla" /> Bulla</label><label class="chk"><input class="clinical-check" id="skin_4_7" type="checkbox" value="Pustule" /> Pustule</label><label class="chk"><input class="clinical-check" id="skin_4_8" type="checkbox" value="Wheal" /> Wheal</label><label class="chk"><input class="clinical-check" id="skin_4_9" type="checkbox" value="Scale" />
                        Scale</label><label class="chk"><input class="clinical-check" id="skin_4_10" type="checkbox" value="Crust" />
                        Crust</label><label class="chk"><input class="clinical-check" id="skin_4_11" type="checkbox" value="Ulcer" />
                        Ulcer</label><label class="chk"><input class="clinical-check" id="skin_4_12" type="checkbox" value="Fissure" />
                        Fissure</label></div>
            </div>
            <div class="fld s1"><label class="lbl">Secondary Lesion</label>
                <div class="checks c4"><label class="chk"><input class="clinical-check" id="skin_4_13" type="checkbox" value="Erosion" /> Erosion</label><label class="chk"><input class="clinical-check" id="skin_4_14" type="checkbox" value="Excoriation" /> Excoriation</label><label class="chk"><input class="clinical-check" id="skin_4_15" type="checkbox" value="Lichenification" /> Lichenification</label><label class="chk"><input class="clinical-check" id="skin_4_16" type="checkbox" value="Scar" /> Scar</label><label class="chk"><input class="clinical-check" id="skin_4_17" type="checkbox" value="Atrophy" /> Atrophy</label><label class="chk"><input class="clinical-check" id="skin_4_18" type="checkbox" value="Pigmentation" /> Pigmentation</label><label class="chk"><input class="clinical-check" id="skin_4_19" type="checkbox" value="Depigmentation" /> Depigmentation</label>
                </div>
            </div>
            <div class="fld s1"><label class="lbl">Distribution</label>
                <div class="checks c5"><label class="chk"><input class="clinical-check" id="skin_4_20" type="checkbox" value="Localized" /> Localized</label><label class="chk"><input class="clinical-check" id="skin_4_21" type="checkbox" value="Generalized" /> Generalized</label><label class="chk"><input class="clinical-check" id="skin_4_22" type="checkbox" value="Symmetrical" /> Symmetrical</label><label class="chk"><input class="clinical-check" id="skin_4_23" type="checkbox" value="Asymmetrical" />
                        Asymmetrical</label><label class="chk"><input class="clinical-check" id="skin_4_24" type="checkbox" value="Flexural" />
                        Flexural</label><label class="chk"><input class="clinical-check" id="skin_4_25" type="checkbox" value="Extensor" />
                        Extensor</label><label class="chk"><input class="clinical-check" id="skin_4_26" type="checkbox" value="Photo-distributed" /> Photo-distributed</label><label class="chk"><input class="clinical-check" id="skin_4_27" type="checkbox" value="Dermatomal" /> Dermatomal</label><label class="chk"><input class="clinical-check" id="skin_4_28" type="checkbox" value="Acral" /> Acral</label></div>
            </div>
            <div class="fld s1"><label class="lbl">Sites Involved</label>
                <div class="checks c5"><label class="chk"><input class="clinical-check" id="skin_4_29" type="checkbox" value="Scalp" /> Scalp</label><label class="chk"><input class="clinical-check" id="skin_4_30" type="checkbox" value="Face" />
                        Face</label><label class="chk"><input class="clinical-check" id="skin_4_31" type="checkbox" value="Trunk" /> Trunk</label><label class="chk"><input class="clinical-check" id="skin_4_32" type="checkbox" value="Upper limbs" /> Upper limbs</label><label class="chk"><input class="clinical-check" id="skin_4_33" type="checkbox" value="Lower limbs" /> Lower limbs</label><label class="chk"><input class="clinical-check" id="skin_4_34" type="checkbox" value="Palms/Soles" /> Palms/Soles</label><label class="chk"><input class="clinical-check" id="skin_4_35" type="checkbox" value="Genital" /> Genital</label><label class="chk"><input class="clinical-check" id="skin_4_36" type="checkbox" value="Intertriginous" /> Intertriginous</label><label class="chk"><input class="clinical-check" id="skin_4_37" type="checkbox" value="Mucosa" /> Mucosa</label></div>
            </div>
            <div class="fld s1"><label class="lbl">Configuration</label>
                <div class="checks c4"><label class="chk"><input class="clinical-check" id="skin_4_38" type="checkbox" value="Annular" /> Annular</label><label class="chk"><input class="clinical-check" id="skin_4_39" type="checkbox" value="Linear" /> Linear</label><label class="chk"><input class="clinical-check" id="skin_4_40" type="checkbox" value="Grouped" /> Grouped</label><label class="chk"><input class="clinical-check" id="skin_4_41" type="checkbox" value="Disseminated" /> Disseminated</label><label class="chk"><input class="clinical-check" id="skin_4_42" type="checkbox" value="Target/Iris" /> Target/Iris</label><label class="chk"><input class="clinical-check" id="skin_4_43" type="checkbox" value="Polycyclic" /> Polycyclic</label><label class="chk"><input class="clinical-check" id="skin_4_44" type="checkbox" value="Serpiginous" /> Serpiginous</label>
                </div>
            </div>
            <div class="fld s1"><label class="lbl">Colour</label>
                <div class="checks c4"><label class="chk"><input class="clinical-check" id="skin_4_45" type="checkbox" value="Erythematous" /> Erythematous</label><label class="chk"><input class="clinical-check" id="skin_4_46" type="checkbox" value="Hyperpigmented" /> Hyperpigmented</label><label class="chk"><input class="clinical-check" id="skin_4_47" type="checkbox" value="Hypopigmented" /> Hypopigmented</label><label class="chk"><input class="clinical-check" id="skin_4_48" type="checkbox" value="Flesh coloured" /> Flesh coloured</label><label class="chk"><input class="clinical-check" id="skin_4_49" type="checkbox" value="Violaceous" /> Violaceous</label><label class="chk"><input class="clinical-check" id="skin_4_50" type="checkbox" value="Yellow" /> Yellow</label><label class="chk"><input class="clinical-check" id="skin_4_51" type="checkbox" value="Brown/Black" /> Brown/Black</label></div>
            </div>
            <div class="row g4">
                <div class="fld s1"><label class="lbl">Size — L (cm)</label><input class="form-control" id="skin_4_52" placeholder="cm" step="any" type="number" /></div>
                <div class="fld s1"><label class="lbl">Size — W (cm)</label><input class="form-control" id="skin_4_53" placeholder="cm" step="any" type="number" /></div>
                <div class="fld s1"><label class="lbl">Number</label><input class="form-control" id="skin_4_54" placeholder="" type="number" />
                </div>
                <div class="fld s1"><label class="lbl">BSA (%)</label><input class="form-control" id="skin_4_55" placeholder="%" step="any" type="number" /></div>
            </div>
            <div class="fld s1"><label class="lbl">Special Signs</label>
                <div class="checks c6"><label class="chk"><input class="clinical-check" id="skin_4_56" type="checkbox" value="Auspitz" /> Auspitz</label><label class="chk"><input class="clinical-check" id="skin_4_57" type="checkbox" value="Darier" /> Darier</label><label class="chk"><input class="clinical-check" id="skin_4_58" type="checkbox" value="Nikolsky" /> Nikolsky</label><label class="chk"><input class="clinical-check" id="skin_4_59" type="checkbox" value="Koebner" /> Koebner</label><label class="chk"><input class="clinical-check" id="skin_4_60" type="checkbox" value="Wickham striae" /> Wickham striae</label><label class="chk"><input class="clinical-check" id="skin_4_61" type="checkbox" value="Diascopy" /> Diascopy</label></div>
            </div>
            <div class="fld s1"><label class="lbl">Dermoscopy Findings</label><textarea class="form-control" id="skin_4_62" placeholder="" rows="2"></textarea></div>
            <div class="row g2">
                <div class="fld s1"><label class="lbl">Hair Examination</label>
                    <div class="checks c2"><label class="chk"><input class="clinical-check" id="skin_4_63" type="checkbox" value="Alopecia areata" /> Alopecia areata</label><label class="chk"><input class="clinical-check" id="skin_4_64" type="checkbox" value="Telogen effluvium" /> Telogen effluvium</label><label class="chk"><input class="clinical-check" id="skin_4_65" type="checkbox" value="AGA" /> AGA</label><label class="chk"><input class="clinical-check" id="skin_4_66" type="checkbox" value="Tinea capitis" /> Tinea capitis</label><label class="chk"><input class="clinical-check" id="skin_4_67" type="checkbox" value="Scarring" /> Scarring</label><label class="chk"><input class="clinical-check" id="skin_4_68" type="checkbox" value="Normal" /> Normal</label></div>
                </div>
                <div class="fld s1"><label class="lbl">Nail Examination</label>
                    <div class="checks c2"><label class="chk"><input class="clinical-check" id="skin_4_69" type="checkbox" value="Pitting" /> Pitting</label><label class="chk"><input class="clinical-check" id="skin_4_70" type="checkbox" value="Onycholysis" /> Onycholysis</label><label class="chk"><input class="clinical-check" id="skin_4_71" type="checkbox" value="Subungual hyperkeratosis" /> Subungual hyperkeratosis</label><label class="chk"><input class="clinical-check" id="skin_4_72" type="checkbox" value="Oil drop" /> Oil drop</label><label class="chk"><input class="clinical-check" id="skin_4_73" type="checkbox" value="Leukonychia" /> Leukonychia</label><label class="chk"><input class="clinical-check" id="skin_4_74" type="checkbox" value="Clubbing" /> Clubbing</label><label class="chk"><input class="clinical-check" id="skin_4_75" type="checkbox" value="Normal" /> Normal</label></div>
                </div>
            </div>
            <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" id="skin_4_76" placeholder="Remarks" rows="9"></textarea></div>
        </div>
    </div>
    <div class="tab-pane fade" id="section5" role="tabpanel" data-section="Ayurveda Assessment" data-disease-section="Ayurveda Assessment">
        <div class="sbody">
            <h4 class="sub">Prakriti &amp; Dosha Analysis</h4>
            <div class="row g4">
                <div class="fld s1"><label class="lbl">Prakriti</label><select class="form-control" id="skin_5_1">
                        <option value="">--select--</option>
                        <option value="Vata">Vata</option>
                        <option value="Pitta">Pitta</option>
                        <option value="Kapha">Kapha</option>
                        <option value="Dwi-doshaja">Dwi-doshaja</option>
                        <option value="Sannipatika">Sannipatika</option>
                    </select></div>
                <div class="fld s1"><label class="lbl">Vikriti (Vitiated)</label>
                    <div class="checks c3"><label class="chk"><input class="clinical-check" id="skin_5_2" type="checkbox" value="Vata" /> Vata</label><label class="chk"><input class="clinical-check" id="skin_5_3" type="checkbox" value="Pitta" />
                            Pitta</label><label class="chk"><input class="clinical-check" id="skin_5_4" type="checkbox" value="Kapha" /> Kapha</label>
                    </div>
                </div>
                <div class="fld s1"><label class="lbl">Agni</label><select class="form-control" id="skin_5_5">
                        <option value="">--select--</option>
                        <option value="Vishama">Vishama</option>
                        <option value="Tikshna">Tikshna</option>
                        <option value="Manda">Manda</option>
                        <option value="Sama">Sama</option>
                    </select></div>
                <div class="fld s1"><label class="lbl">Ama</label><select class="form-control" id="skin_5_6">
                        <option value="">--select--</option>
                        <option value="Ama present">Ama present</option>
                        <option value="Nirama">Nirama</option>
                    </select></div>
            </div>
            <div class="row g4">
                <div class="fld s1"><label class="lbl">Roga / Rogi Bala</label><select class="form-control" id="skin_5_7">
                        <option value="">--select--</option>
                        <option value="Pravara">Pravara</option>
                        <option value="Madhyama">Madhyama</option>
                        <option value="Avara">Avara</option>
                    </select></div>
                <div class="fld s3"><label class="lbl">Srotas</label>
                    <div class="checks c3"><label class="chk"><input class="clinical-check" id="skin_5_8" type="checkbox" value="Rasavaha" /> Rasavaha</label><label class="chk"><input class="clinical-check" id="skin_5_9" type="checkbox" value="Raktavaha" /> Raktavaha</label><label class="chk"><input class="clinical-check" id="skin_5_10" type="checkbox" value="Swedavaha" /> Swedavaha</label></div>
                </div>
            </div>
            <div class="fld s1"><label class="lbl">Dushya (Tissues Affected)</label>
                <div class="checks c6"><label class="chk"><input class="clinical-check" id="skin_5_11" type="checkbox" value="Twak (Skin)" /> Twak (Skin)</label><label class="chk"><input class="clinical-check" id="skin_5_12" type="checkbox" value="Rasa" /> Rasa</label><label class="chk"><input class="clinical-check" id="skin_5_13" type="checkbox" value="Rakta" />
                        Rakta</label><label class="chk"><input class="clinical-check" id="skin_5_14" type="checkbox" value="Mamsa" />
                        Mamsa</label><label class="chk"><input class="clinical-check" id="skin_5_15" type="checkbox" value="Lohita (Blood)" /> Lohita
                        (Blood)</label><label class="chk"><input class="clinical-check" id="skin_5_16" type="checkbox" value="Ambu (Lymph)" /> Ambu
                        (Lymph)</label></div>
            </div>
            <div class="fld s1"><label class="lbl">Nidana (Etiology)</label>
                <div class="checks c5"><label class="chk"><input class="clinical-check" id="skin_5_17" type="checkbox" value="Virudhahara" /> Virudhahara</label><label class="chk"><input class="clinical-check" id="skin_5_18" type="checkbox" value="Asatmya" /> Asatmya</label><label class="chk"><input class="clinical-check" id="skin_5_19" type="checkbox" value="Krimi (infection)" /> Krimi (infection)</label><label class="chk"><input class="clinical-check" id="skin_5_20" type="checkbox" value="Manasika (stress)" /> Manasika (stress)</label><label class="chk"><input class="clinical-check" id="skin_5_21" type="checkbox" value="Ritu (seasonal)" /> Ritu (seasonal)</label></div>
            </div>
            <div class="row g3">
                <div class="fld s1"><label class="lbl">Samprapti</label><textarea class="form-control" id="skin_5_22" placeholder="" rows="2"></textarea></div>
                <div class="fld s1"><label class="lbl">Nadi Pariksha</label><textarea class="form-control" id="skin_5_23" placeholder="" rows="2"></textarea></div>
                <div class="fld s1"><label class="lbl">Jihva / Netra Pariksha</label><textarea class="form-control" id="skin_5_24" placeholder="" rows="2"></textarea></div>
            </div>
            <h4 class="sub">Kushtha Classification</h4>
            <div class="fld s1"><label class="lbl">Type</label>
                <div class="checks c4"><label class="chk"><input class="clinical-check" id="skin_5_25" type="checkbox" value="Kapardichchharda" /> Kapardichchharda</label><label class="chk"><input class="clinical-check" id="skin_5_26" type="checkbox" value="Kitibha" /> Kitibha</label><label class="chk"><input class="clinical-check" id="skin_5_27" type="checkbox" value="Sidhma" /> Sidhma</label><label class="chk"><input class="clinical-check" id="skin_5_28" type="checkbox" value="Pama" /> Pama</label><label class="chk"><input class="clinical-check" id="skin_5_29" type="checkbox" value="Dadru" /> Dadru</label><label class="chk"><input class="clinical-check" id="skin_5_30" type="checkbox" value="Visphota" /> Visphota</label><label class="chk"><input class="clinical-check" id="skin_5_31" type="checkbox" value="Vivarana" /> Vivarana</label><label class="chk"><input class="clinical-check" id="skin_5_32" type="checkbox" value="Ekakushta" /> Ekakushta</label></div>
            </div>
            <div class="fld s1"><label class="lbl">Twak Pariksha</label>
                <div class="checks c6"><label class="chk"><input class="clinical-check" id="skin_5_33" type="checkbox" value="Ruksha" /> Ruksha</label><label class="chk"><input class="clinical-check" id="skin_5_34" type="checkbox" value="Snigdha" /> Snigdha</label><label class="chk"><input class="clinical-check" id="skin_5_35" type="checkbox" value="Ushna" /> Ushna</label><label class="chk"><input class="clinical-check" id="skin_5_36" type="checkbox" value="Sheeta" />
                        Sheeta</label><label class="chk"><input class="clinical-check" id="skin_5_37" type="checkbox" value="Sthula" />
                        Sthula</label><label class="chk"><input class="clinical-check" id="skin_5_38" type="checkbox" value="Sukshma" /> Sukshma</label>
                </div>
            </div>
            <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" id="skin_5_39" placeholder="Remarks" rows="9"></textarea></div>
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
                        <td>CBC</td>
                        <td><input class="form-control" id="skin_6_1" placeholder="Result" type="text" /></td>
                        <td>—</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>ESR / CRP</td>
                        <td class="lab-multi"><input class="form-control" data-ds-lab="" data-ref="&lt;20" id="skin_6_2" placeholder="ESR" step="any" type="number" /><input class="form-control" data-ds-lab="" data-ref="&lt;6" id="skin_6_3" placeholder="CRP" step="any" type="number" /></td>
                        <td>&lt;20 / &lt;6</td>
                        <td><span class="flag" data-flag=""></span> <span class="flag" data-flag=""></span>
                        </td>
                    </tr>
                    <tr>
                        <td>Total IgE</td>
                        <td><input class="form-control" data-ds-lab="" data-ref="&lt;100" id="skin_6_4" placeholder="Result" step="any" type="number" /></td>
                        <td>&lt;100 IU/mL</td>
                        <td><span class="flag" data-flag=""></span> </td>
                    </tr>
                    <tr>
                        <td>LFT</td>
                        <td><input class="form-control" id="skin_6_5" placeholder="Result" type="text" /></td>
                        <td>—</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>KFT</td>
                        <td><input class="form-control" id="skin_6_6" placeholder="Result" type="text" /></td>
                        <td>—</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>Fasting Glucose</td>
                        <td><input class="form-control" data-ds-lab="" data-ref="70–100" id="skin_6_7" placeholder="Result" step="any" type="number" /></td>
                        <td>70–100</td>
                        <td><span class="flag" data-flag=""></span> </td>
                    </tr>
                    <tr>
                        <td>TSH</td>
                        <td><input class="form-control" data-ds-lab="" data-ref="0.4–4.0" id="skin_6_8" placeholder="Result" step="any" type="number" /></td>
                        <td>0.4–4.0</td>
                        <td><span class="flag" data-flag=""></span> </td>
                    </tr>
                    <tr>
                        <td>Vitamin D</td>
                        <td><input class="form-control" data-ds-lab="" data-ref="30–100" id="skin_6_9" placeholder="Result" step="any" type="number" /></td>
                        <td>30–100</td>
                        <td><span class="flag" data-flag=""></span> </td>
                    </tr>
                    <tr>
                        <td>Vitamin B12</td>
                        <td><input class="form-control" data-ds-lab="" data-ref="200–900" id="skin_6_10" placeholder="Result" step="any" type="number" /></td>
                        <td>200–900</td>
                        <td><span class="flag" data-flag=""></span> </td>
                    </tr>
                    <tr>
                        <td>ANA (if indicated)</td>
                        <td><select class="form-control" data-ds-lab="" data-ref="Negative" id="skin_6_11">
                                <option value="">--select--</option>
                                <option value="Negative">Negative</option>
                                <option value="Positive">Positive</option>
                            </select></td>
                        <td>Negative</td>
                        <td><span class="flag" data-flag=""></span> </td>
                    </tr>
                </tbody>
            </table>
            <div class="row g2">
                <div class="fld s1"><label class="lbl">Microbiology</label>
                    <div class="checks c4"><label class="chk"><input class="clinical-check" id="skin_6_12" type="checkbox" value="KOH Mount" /> KOH Mount</label><label class="chk"><input class="clinical-check" id="skin_6_13" type="checkbox" value="Skin Scraping" /> Skin Scraping</label><label class="chk"><input class="clinical-check" id="skin_6_14" type="checkbox" value="Tzanck Smear" /> Tzanck Smear</label><label class="chk"><input class="clinical-check" id="skin_6_15" type="checkbox" value="Gram Stain" /> Gram Stain</label><label class="chk"><input class="clinical-check" id="skin_6_16" type="checkbox" value="Culture &amp; Sensitivity" /> Culture &amp; Sensitivity</label><label class="chk"><input class="clinical-check" id="skin_6_17" type="checkbox" value="Wood's Lamp" /> Wood's
                            Lamp</label><label class="chk"><input class="clinical-check" id="skin_6_18" type="checkbox" value="AFB (Leprosy)" /> AFB
                            (Leprosy)</label><label class="chk"><input class="clinical-check" id="skin_6_19" type="checkbox" value="VDRL / RPR" /> VDRL /
                            RPR</label></div>
                </div>
                <div class="fld s1"><label class="lbl">Allergy Testing</label>
                    <div class="checks c2"><label class="chk"><input class="clinical-check" id="skin_6_20" type="checkbox" value="Patch Test" /> Patch Test</label><label class="chk"><input class="clinical-check" id="skin_6_21" type="checkbox" value="Prick Test" /> Prick Test</label><label class="chk"><input class="clinical-check" id="skin_6_22" type="checkbox" value="Specific IgE" /> Specific IgE</label><label class="chk"><input class="clinical-check" id="skin_6_23" type="checkbox" value="SPT (Food)" /> SPT (Food)</label></div>
                </div>
            </div>
            <div class="row g3">
                <div class="fld s2"><label class="lbl">Histopathology / Other</label>
                    <div class="checks c4"><label class="chk"><input class="clinical-check" id="skin_6_24" type="checkbox" value="Skin Biopsy" /> Skin Biopsy</label><label class="chk"><input class="clinical-check" id="skin_6_25" type="checkbox" value="Direct Immunofluorescence" /> Direct Immunofluorescence</label><label class="chk"><input class="clinical-check" id="skin_6_26" type="checkbox" value="ELISA / Serology" /> ELISA / Serology</label><label class="chk"><input class="clinical-check" id="skin_6_27" type="checkbox" value="Others" /> Others</label></div>
                </div>
                <div class="fld s1"><label class="lbl">Others (specify)</label><input class="form-control" id="skin_6_28" placeholder="" type="text" /></div>
            </div>
            <div class="row g2">
                <div class="fld s1"><label class="lbl">Severity Score</label><select class="form-control" id="skin_6_29">
                        <option value="">--select--</option>
                        <option value="PASI">PASI</option>
                        <option value="SCORAD">SCORAD</option>
                        <option value="DLQI">DLQI</option>
                        <option value="BS">BS</option>
                    </select></div>
                <div class="fld s1"><label class="lbl">Score Value</label><input class="form-control" id="skin_6_30" placeholder="" type="text" /></div>
            </div>
            <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" id="skin_6_31" placeholder="Remarks" rows="9"></textarea></div>
        </div>
    </div>
    <div class="tab-pane fade" id="section7" role="tabpanel" data-section="Diagnosis" data-disease-section="Diagnosis">
        <div class="sbody">
            <div class="row g2">
                <div class="panel">
                    <h4 class="sub">🌿 Ayurveda Diagnosis</h4>
                    <div class="fld s1"><label class="lbl">Roga Nidana</label><input class="form-control" id="skin_7_1" placeholder="" type="text" /></div>
                    <div class="fld s1"><label class="lbl">Roga (Disease)</label>
                        <div class="checks c2"><label class="chk"><input class="clinical-check" id="skin_7_2" type="checkbox" value="Kushtha" /> Kushtha</label><label class="chk"><input class="clinical-check" id="skin_7_3" type="checkbox" value="Pama" /> Pama</label><label class="chk"><input class="clinical-check" id="skin_7_4" type="checkbox" value="Dadru" />
                                Dadru</label><label class="chk"><input class="clinical-check" id="skin_7_5" type="checkbox" value="Kitibha" />
                                Kitibha</label><label class="chk"><input class="clinical-check" id="skin_7_6" type="checkbox" value="Sidhma" />
                                Sidhma</label><label class="chk"><input class="clinical-check" id="skin_7_7" type="checkbox" value="Visphota" />
                                Visphota</label><label class="chk"><input class="clinical-check" id="skin_7_8" type="checkbox" value="Vivarana" />
                                Vivarana</label><label class="chk"><input class="clinical-check" id="skin_7_9" type="checkbox" value="Charmadala" />
                                Charmadala</label></div>
                    </div>
                    <div class="fld s1"><label class="lbl">Other</label><input class="form-control" id="skin_7_10" placeholder="" type="text" /></div>
                    <div class="fld s1"><label class="lbl">Kushtha Type</label><select class="form-control" id="skin_7_11">
                            <option value="">--select--</option>
                            <option value="Maha Kushtha (7)">Maha Kushtha (7)</option>
                            <option value="Kshudra Kushtha (11)">Kshudra Kushtha (11)</option>
                        </select></div>
                    <div class="fld s1"><label class="lbl">Upadrava</label><input class="form-control" id="skin_7_12" placeholder="" type="text" /></div>
                    <div class="fld s1"><label class="lbl">Samprapti Ghataka</label><input class="form-control" id="skin_7_13" placeholder="" type="text" /></div>
                    <div class="fld s1"><label class="lbl">Chikitsa Sutra</label><textarea class="form-control" id="skin_7_14" placeholder="" rows="2"></textarea></div>
                </div>
                <div class="panel">
                    <h4 class="sub">⚖ Modern Diagnosis</h4>
                    <div class="fld s1"><label class="lbl">Provisional Diagnosis</label><textarea class="form-control" id="skin_7_15" placeholder="" rows="2"></textarea></div>
                    <div class="fld s1"><label class="lbl">Differential Diagnosis</label><textarea class="form-control" id="skin_7_16" placeholder="" rows="2"></textarea></div>
                    <div class="fld s1"><label class="lbl">Etiology</label>
                        <div class="checks c2"><label class="chk"><input class="clinical-check" id="skin_7_17" type="checkbox" value="Infectious" /> Infectious</label><label class="chk"><input class="clinical-check" id="skin_7_18" type="checkbox" value="Autoimmune" /> Autoimmune</label><label class="chk"><input class="clinical-check" id="skin_7_19" type="checkbox" value="Allergic" /> Allergic</label><label class="chk"><input class="clinical-check" id="skin_7_20" type="checkbox" value="Drug-induced" /> Drug-induced</label><label class="chk"><input class="clinical-check" id="skin_7_21" type="checkbox" value="Neoplastic" /> Neoplastic</label></div>
                    </div>
                    <div class="fld s1"><label class="lbl">ICD Code</label><input class="form-control" id="skin_7_22" placeholder="" type="text" />
                    </div>
                </div>
            </div>
            <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" id="skin_7_23" placeholder="Remarks" rows="9"></textarea></div>
        </div>
    </div>
    <div class="tab-pane fade" id="section8" role="tabpanel" data-section="Treatment Plan" data-disease-section="Treatment Plan">
        <div class="sbody">
            <div class="row g2">
                <div class="panel">
                    <h4 class="sub">🌿 Ayurveda Treatment Plan</h4>
                    <div class="fld s1"><label class="lbl">Shodhana / Shamana</label>
                        <div class="checks c2"><label class="chk"><input class="clinical-check" id="skin_8_1" type="checkbox" value="Vamana" /> Vamana</label><label class="chk"><input class="clinical-check" id="skin_8_2" type="checkbox" value="Virechana" /> Virechana</label><label class="chk"><input class="clinical-check" id="skin_8_3" type="checkbox" value="Raktamokshana" /> Raktamokshana</label><label class="chk"><input class="clinical-check" id="skin_8_4" type="checkbox" value="Lepa (external paste)" /> Lepa (external
                                paste)</label><label class="chk"><input class="clinical-check" id="skin_8_5" type="checkbox" value="Abhyanga (oil)" />
                                Abhyanga (oil)</label><label class="chk"><input class="clinical-check" id="skin_8_6" type="checkbox" value="Swedana" />
                                Swedana</label><label class="chk"><input class="clinical-check" id="skin_8_7" type="checkbox" value="Takra Dhara" />
                                Takra Dhara</label><label class="chk"><input class="clinical-check" id="skin_8_8" type="checkbox" value="Kashaya Dhara" /> Kashaya Dhara</label><label class="chk"><input class="clinical-check" id="skin_8_9" type="checkbox" value="Shamana Chikitsa" /> Shamana Chikitsa</label><label class="chk"><input class="clinical-check" id="skin_8_10" type="checkbox" value="Rasayana" /> Rasayana</label></div>
                    </div>
                    <div class="fld s1"><label class="lbl">Internal Medicine</label><textarea class="form-control" id="skin_8_11" placeholder="" rows="3"></textarea></div>
                    <div class="fld s1"><label class="lbl">External Applications</label><textarea class="form-control" id="skin_8_12" placeholder="" rows="2"></textarea></div>
                    <div class="fld s1"><label class="lbl">Pathya / Ahara (Diet)</label><textarea class="form-control" id="skin_8_13" placeholder="" rows="2"></textarea></div>
                    <div class="fld s1"><label class="lbl">Apathya (Avoid)</label><textarea class="form-control" id="skin_8_14" placeholder="" rows="2"></textarea></div>
                    <div class="fld s1"><label class="lbl">Vihara / Lifestyle</label><textarea class="form-control" id="skin_8_15" placeholder="" rows="2"></textarea></div>
                </div>
                <div class="panel">
                    <h4 class="sub">⚖ Modern Treatment Plan</h4>
                    <h4 class="sub">Pharmacotherapy (Topical / Systemic)</h4>
                    <div class="fld s1"><label class="lbl">Topical</label><textarea class="form-control" id="skin_8_16" placeholder="" rows="2"></textarea></div>
                    <div class="fld s1"><label class="lbl">Systemic</label><textarea class="form-control" id="skin_8_17" placeholder="" rows="2"></textarea></div>
                    <div class="fld s1"><label class="lbl">Procedures</label>
                        <div class="checks c2"><label class="chk"><input class="clinical-check" id="skin_8_18" type="checkbox" value="Phototherapy (UVB/PUVA)" /> Phototherapy (UVB/PUVA)</label><label class="chk"><input class="clinical-check" id="skin_8_19" type="checkbox" value="Cryotherapy" />
                                Cryotherapy</label><label class="chk"><input class="clinical-check" id="skin_8_20" type="checkbox" value="Electrocautery" /> Electrocautery</label><label class="chk"><input class="clinical-check" id="skin_8_21" type="checkbox" value="Excision" /> Excision</label><label class="chk"><input class="clinical-check" id="skin_8_22" type="checkbox" value="Intralesional injection" /> Intralesional injection</label><label class="chk"><input class="clinical-check" id="skin_8_23" type="checkbox" value="Desensitization" />
                                Desensitization</label></div>
                    </div>
                    <div class="fld s1"><label class="lbl">Skin Care Advice</label><textarea class="form-control" id="skin_8_24" placeholder="" rows="2"></textarea></div>
                    <div class="fld s1"><label class="lbl">Sun Protection</label><select class="form-control" id="skin_8_25">
                            <option value="">--select--</option>
                            <option value="Advised">Advised</option>
                            <option value="N/A">N/A</option>
                        </select></div>
                </div>
            </div>
            <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" id="skin_8_26" placeholder="Remarks" rows="9"></textarea></div>
        </div>
    </div>
    <div class="tab-pane fade" id="section9" role="tabpanel" data-section="Advice / Follow-up" data-disease-section="Advice / Follow-up">
        <div class="sbody">
            <div class="row g2">
                <div class="fld s1"><label class="lbl">Warning Signs Explained</label><select class="form-control" id="skin_9_1">
                        <option value="">--select--</option>
                        <option value="Yes">Yes</option>
                        <option value="No">No</option>
                    </select></div>
                <div class="fld s1"><label class="lbl">Follow-up Date</label><input class="form-control" id="skin_9_2" placeholder="" type="date" /></div>
            </div>
            <div class="row g2">
                <div class="fld s1"><label class="lbl">Diet</label><textarea class="form-control" id="skin_9_3" placeholder="" rows="2"></textarea></div>
                <div class="fld s1"><label class="lbl">Activity</label><textarea class="form-control" id="skin_9_4" placeholder="" rows="2"></textarea></div>
            </div>
            <div class="row g2">
                <div class="fld s1"><label class="lbl">Next Investigations</label><input class="form-control" id="skin_9_5" placeholder="" type="text" /></div>
                <div class="fld s1"><label class="lbl">Referral</label><input class="form-control" id="skin_9_6" placeholder="" type="text" />
                </div>
            </div>
            <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" id="skin_9_7" placeholder="Remarks" rows="9"></textarea></div>
        </div>
    </div>
</div><?php include __DIR__ . "/common/footer.php"; ?>