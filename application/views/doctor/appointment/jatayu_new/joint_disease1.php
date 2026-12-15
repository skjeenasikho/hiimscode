<?php $assessmentType = "joint_disease";
$assessmentTitle = "Joint Disease Assessment";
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
    <li class="nav-item"><a class="nav-link" href="#section4" role="tab"><span class="step">4</span><span class="step-label">Local / Joint Examination</span>
            <div class="progress">
                <div class="progress-bar bg-success" style="width:0%"></div>
            </div><small class="pct">0%</small>
        </a></li>
    <li class="nav-item"><a class="nav-link" href="#section5" role="tab"><span class="step">5</span><span class="step-label">Functional Assessment</span>
            <div class="progress">
                <div class="progress-bar bg-success" style="width:0%"></div>
            </div><small class="pct">0%</small>
        </a></li>
    <li class="nav-item"><a class="nav-link" href="#section6" role="tab"><span class="step">6</span><span class="step-label">Ayurveda Assessment</span>
            <div class="progress">
                <div class="progress-bar bg-success" style="width:0%"></div>
            </div><small class="pct">0%</small>
        </a></li>
    <li class="nav-item"><a class="nav-link" href="#section7" role="tab"><span class="step">7</span><span class="step-label">Investigations</span>
            <div class="progress">
                <div class="progress-bar bg-success" style="width:0%"></div>
            </div><small class="pct">0%</small>
        </a></li>
    <li class="nav-item"><a class="nav-link" href="#section8" role="tab"><span class="step">8</span><span class="step-label">Diagnosis</span>
            <div class="progress">
                <div class="progress-bar bg-success" style="width:0%"></div>
            </div><small class="pct">0%</small>
        </a></li>
    <li class="nav-item"><a class="nav-link" href="#section9" role="tab"><span class="step">9</span><span class="step-label">Treatment Plan</span>
            <div class="progress">
                <div class="progress-bar bg-success" style="width:0%"></div>
            </div><small class="pct">0%</small>
        </a></li>
    <li class="nav-item"><a class="nav-link" href="#section10" role="tab"><span class="step">10</span><span class="step-label">Advice / Follow-up</span>
            <div class="progress">
                <div class="progress-bar bg-success" style="width:0%"></div>
            </div><small class="pct">0%</small>
        </a></li>
</ul>
<div class="tab-content disease-form">
    <div class="tab-pane fade show active" id="section1" role="tabpanel" data-section="Chief Complaints" data-disease-section="Chief Complaints">
        <div class="sbody">
            <div class="fld s1"><label class="lbl">Chief Complaints</label>
                <div class="checks c4"><label class="chk"><input class="clinical-check" id="joint_1_1" type="checkbox" value="Joint pain (mono/poly)" /> Joint pain (mono/poly)</label><label class="chk"><input class="clinical-check" id="joint_1_2" type="checkbox" value="Joint swelling" /> Joint swelling</label><label class="chk"><input class="clinical-check" id="joint_1_3" type="checkbox" value="Morning stiffness" /> Morning stiffness</label><label class="chk"><input class="clinical-check" id="joint_1_4" type="checkbox" value="Restricted movement" /> Restricted
                        movement</label><label class="chk"><input class="clinical-check" id="joint_1_5" type="checkbox" value="Joint deformity" /> Joint
                        deformity</label><label class="chk"><input class="clinical-check" id="joint_1_6" type="checkbox" value="Crepitus" />
                        Crepitus</label><label class="chk"><input class="clinical-check" id="joint_1_7" type="checkbox" value="Instability / giving way" />
                        Instability / giving way</label><label class="chk"><input class="clinical-check" id="joint_1_8" type="checkbox" value="Locking of joint" /> Locking of joint</label><label class="chk"><input class="clinical-check" id="joint_1_9" type="checkbox" value="Redness / warmth" /> Redness / warmth</label><label class="chk"><input class="clinical-check" id="joint_1_10" type="checkbox" value="Back pain / stiffness" /> Back pain / stiffness</label><label class="chk"><input class="clinical-check" id="joint_1_11" type="checkbox" value="Muscle wasting" /> Muscle wasting</label><label class="chk"><input class="clinical-check" id="joint_1_12" type="checkbox" value="Limb length discrepancy" /> Limb length discrepancy</label><label class="chk"><input class="clinical-check" id="joint_1_13" type="checkbox" value="Trauma / injury" /> Trauma / injury</label><label class="chk"><input class="clinical-check" id="joint_1_14" type="checkbox" value="Difficulty walking" /> Difficulty walking</label><label class="chk"><input class="clinical-check" id="joint_1_15" type="checkbox" value="Numbness / tingling" /> Numbness /
                        tingling</label><label class="chk"><input class="clinical-check" id="joint_1_16" type="checkbox" value="Others" /> Others</label></div>
            </div>
            <div class="fld s1"><label class="lbl">Other complaints</label><input class="form-control" id="joint_1_17" placeholder="Specify other complaints" type="text" /></div>
            <div class="fld s1"><label class="lbl">Affected Joint(s)</label>
                <div class="checks c4"><label class="chk"><input class="clinical-check" data-ds-joint-choice="" id="joint_1_18" type="checkbox" value="Knee" /> Knee</label><label class="chk"><input class="clinical-check" data-ds-joint-choice="" id="joint_1_19" type="checkbox" value="Hip" />
                        Hip</label><label class="chk"><input class="clinical-check" data-ds-joint-choice="" id="joint_1_20" type="checkbox" value="Shoulder" />
                        Shoulder</label><label class="chk"><input class="clinical-check" data-ds-joint-choice="" id="joint_1_21" type="checkbox" value="Elbow" />
                        Elbow</label><label class="chk"><input class="clinical-check" data-ds-joint-choice="" id="joint_1_22" type="checkbox" value="Wrist" /> Wrist</label><label class="chk"><input class="clinical-check" data-ds-joint-choice="" id="joint_1_23" type="checkbox" value="Ankle / Foot" /> Ankle / Foot</label><label class="chk"><input class="clinical-check" data-ds-joint-choice="" id="joint_1_24" type="checkbox" value="Spine (Cervical)" /> Spine
                        (Cervical)</label><label class="chk"><input class="clinical-check" data-ds-joint-choice="" id="joint_1_25" type="checkbox" value="Spine (Lumbar)" /> Spine
                        (Lumbar)</label><label class="chk"><input class="clinical-check" data-ds-joint-choice="" id="joint_1_26" type="checkbox" value="Hand / Small joints" />
                        Hand / Small joints</label><label class="chk"><input class="clinical-check" data-ds-joint-choice="" id="joint_1_27" type="checkbox" value="SI joint" /> SI
                        joint</label><label class="chk"><input class="clinical-check" data-ds-joint-choice="" id="joint_1_28" type="checkbox" value="Other" /> Other</label></div>
            </div>
            <div class="row g3">
                <div class="fld s1"><label class="lbl">Side</label><select class="form-control" id="joint_1_29">
                        <option value="">--select--</option>
                        <option value="Right">Right</option>
                        <option value="Left">Left</option>
                        <option value="Both">Both</option>
                    </select></div>
                <div class="fld s1"><label class="lbl">Pattern</label><select class="form-control" id="joint_1_30">
                        <option value="">--select--</option>
                        <option value="Mono">Mono</option>
                        <option value="Oligo">Oligo</option>
                        <option value="Poly">Poly</option>
                    </select></div>
                <div class="fld s1"><label class="lbl">Distribution</label><select class="form-control" id="joint_1_31">
                        <option value="">--select--</option>
                        <option value="Symmetrical">Symmetrical</option>
                        <option value="Asymmetrical">Asymmetrical</option>
                    </select></div>
            </div>
            <div class="row g3">
                <div class="fld s1"><label class="lbl">Duration</label><select class="form-control" id="joint_1_32">
                        <option value="">--select--</option>
                        <option value="&lt; 3 months">&lt; 3 months</option>
                        <option value="3 months – 1 year">3 months – 1 year</option>
                        <option value="1 – 5 years">1 – 5 years</option>
                        <option value="&gt; 5 years">&gt; 5 years</option>
                    </select></div>
                <div class="fld s1"><label class="lbl">Onset</label><select class="form-control" id="joint_1_33">
                        <option value="">--select--</option>
                        <option value="Sudden">Sudden</option>
                        <option value="Gradual">Gradual</option>
                        <option value="Post-traumatic">Post-traumatic</option>
                    </select></div>
                <div class="fld s1"><label class="lbl">Course</label><select class="form-control" id="joint_1_34">
                        <option value="">--select--</option>
                        <option value="Progressive">Progressive</option>
                        <option value="Episodic">Episodic</option>
                        <option value="Static">Static</option>
                    </select></div>
            </div>
            <div class="fld s1"><label class="lbl">Duration &amp; Details</label><textarea class="form-control" id="joint_1_35" placeholder="" rows="2"></textarea></div>
            <div class="fld s1"><label class="lbl">Patient's main concern (मरीज़ की सबसे बड़ी तकलीफ़)</label><textarea class="form-control" id="joint_1_36" placeholder="" rows="2"></textarea></div>
            <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" id="joint_1_37" placeholder="Remarks" rows="9"></textarea></div>
        </div>
    </div>
    <div class="tab-pane fade" id="section2" role="tabpanel" data-section="History" data-disease-section="History">
        <div class="sbody">
            <div class="fld s1"><label class="lbl">HOPI: History of Present Illness</label><textarea class="form-control" id="joint_2_1" placeholder="Onset, progression, previous treatment and response..." rows="3"></textarea></div>
            <div class="row g4">
                <div class="fld s1"><label class="lbl">Pain Character</label>
                    <div class="checks c2"><label class="chk"><input class="clinical-check" id="joint_2_2" type="checkbox" value="Aching" /> Aching</label><label class="chk"><input class="clinical-check" id="joint_2_3" type="checkbox" value="Sharp" /> Sharp</label><label class="chk"><input class="clinical-check" id="joint_2_4" type="checkbox" value="Burning" /> Burning</label><label class="chk"><input class="clinical-check" id="joint_2_5" type="checkbox" value="Throbbing" /> Throbbing</label></div>
                </div>
                <div class="fld s1"><label class="lbl">Pain Nature</label>
                    <div class="checks c1"><label class="chk"><input class="clinical-check" id="joint_2_6" type="checkbox" value="Mechanical (activity ↑)" /> Mechanical (activity ↑)</label><label class="chk"><input class="clinical-check" id="joint_2_7" type="checkbox" value="Inflammatory (rest/night ↑)" />
                            Inflammatory (rest/night ↑)</label><label class="chk"><input class="clinical-check" id="joint_2_8" type="checkbox" value="Radiating" /> Radiating</label></div>
                </div>
                <div class="fld s1"><label class="lbl">Aggravating</label>
                    <div class="checks c2"><label class="chk"><input class="clinical-check" id="joint_2_9" type="checkbox" value="Activity / stairs" /> Activity / stairs</label><label class="chk"><input class="clinical-check" id="joint_2_10" type="checkbox" value="Rest" /> Rest</label><label class="chk"><input class="clinical-check" id="joint_2_11" type="checkbox" value="Night" /> Night</label><label class="chk"><input class="clinical-check" id="joint_2_12" type="checkbox" value="Morning" /> Morning</label><label class="chk"><input class="clinical-check" id="joint_2_13" type="checkbox" value="Weather" /> Weather</label></div>
                </div>
                <div class="fld s1"><label class="lbl">Morning Stiffness</label><select class="form-control" id="joint_2_14">
                        <option value="">--select--</option>
                        <option value="None">None</option>
                        <option value="&lt; 30 min">&lt; 30 min</option>
                        <option value="30–60 min">30–60 min</option>
                        <option value="&gt; 1 hour">&gt; 1 hour</option>
                    </select><input class="form-control" id="joint_2_15" placeholder="Minutes" type="number" /></div>
            </div>
            <h4 class="sub">Joint-related History (जोड़ संबंधी इतिहास)</h4>
            <div class="conds" style="--n:5">
                <div class="chead">
                    <div class="ch">Family H/O RA / OA / Gout (पारिवारिक)</div>
                    <div class="ch">H/O Psoriasis (सोरायसिस)</div>
                    <div class="ch">H/O Urethritis / IBD / Uveitis</div>
                    <div class="ch">Past Surgery / Injury (चोट / ऑपरेशन)</div>
                    <div class="ch">Occupation (काम का तरीका)</div>
                </div>
                <div class="cbody">
                    <div data-h="Family H/O RA / OA / Gout (पारिवारिक)"><select class="form-control" id="joint_2_16">
                            <option value="">--select--</option>
                            <option value="None">None</option>
                            <option value="RA">RA</option>
                            <option value="OA">OA</option>
                            <option value="Gout">Gout</option>
                            <option value="Ankylosing Spondylitis">Ankylosing Spondylitis</option>
                            <option value="Yes (type unknown)">Yes (type unknown)</option>
                        </select><textarea class="form-control" id="joint_2_17" placeholder="Remarks" rows="3"></textarea></div>
                    <div data-h="H/O Psoriasis (सोरायसिस)"><select class="form-control" id="joint_2_18">
                            <option value="">--select--</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select><textarea class="form-control" id="joint_2_19" placeholder="Remarks" rows="3"></textarea></div>
                    <div data-h="H/O Urethritis / IBD / Uveitis"><select class="form-control" id="joint_2_20">
                            <option value="">--select--</option>
                            <option value="None">None</option>
                            <option value="Urethritis">Urethritis</option>
                            <option value="IBD">IBD</option>
                            <option value="Uveitis">Uveitis</option>
                        </select><textarea class="form-control" id="joint_2_21" placeholder="Remarks" rows="3"></textarea></div>
                    <div data-h="Past Surgery / Injury (चोट / ऑपरेशन)"><select class="form-control" id="joint_2_22">
                            <option value="">--select--</option>
                            <option value="None">None</option>
                            <option value="Trauma / injury">Trauma / injury</option>
                            <option value="Fracture">Fracture</option>
                            <option value="Joint replacement">Joint replacement</option>
                            <option value="Arthroscopy">Arthroscopy</option>
                            <option value="Spine surgery">Spine surgery</option>
                        </select><textarea class="form-control" id="joint_2_23" placeholder="Remarks" rows="3"></textarea></div>
                    <div data-h="Occupation (काम का तरीका)"><select class="form-control" id="joint_2_24">
                            <option value="">--select--</option>
                            <option value="Sitting">Sitting</option>
                            <option value="Standing">Standing</option>
                            <option value="Heavy work">Heavy work</option>
                            <option value="Homemaker">Homemaker</option>
                            <option value="Retired">Retired</option>
                        </select><textarea class="form-control" id="joint_2_25" placeholder="Remarks" rows="3"></textarea></div>
                </div>
            </div>
            <h4 class="sub">Drug History (दवा इतिहास)</h4>
            <div class="row g4">
                <div class="fld s3"><label class="lbl">Drugs</label>
                    <div class="checks c4"><label class="chk"><input class="clinical-check" id="joint_2_26" type="checkbox" value="NSAIDs / Painkillers" /> NSAIDs / Painkillers</label><label class="chk"><input class="clinical-check" id="joint_2_27" type="checkbox" value="Steroid" /> Steroid</label><label class="chk"><input class="clinical-check" id="joint_2_28" type="checkbox" value="DMARD (Methotrexate)" /> DMARD (Methotrexate)</label><label class="chk"><input class="clinical-check" id="joint_2_29" type="checkbox" value="Intra-articular injection" /> Intra-articular injection</label><label class="chk"><input class="clinical-check" id="joint_2_30" type="checkbox" value="Calcium / Vit D" /> Calcium / Vit D</label><label class="chk"><input class="clinical-check" id="joint_2_31" type="checkbox" value="Oil / Massage" /> Oil / Massage</label><label class="chk"><input class="clinical-check" id="joint_2_32" type="checkbox" value="Ayurvedic / Desi" /> Ayurvedic /
                            Desi</label><label class="chk"><input class="clinical-check" data-ds-exclusive="" id="joint_2_33" type="checkbox" value="None" />
                            None</label></div>
                </div>
                <div class="fld s1"><label class="lbl">Duration</label><input class="form-control" id="joint_2_34" placeholder="e.g. NSAIDs 6 months" type="text" /></div>
            </div>
            <h4 class="sub">Medical History (please give full details)</h4>
            <div class="conds" style="--n:5">
                <div class="chead">
                    <div class="ch">Diabetes (मधुमेह)</div>
                    <div class="ch">HTN (hypertension - उच्च रक्तचाप)</div>
                    <div class="ch">Thyroid (थाइरोइड)</div>
                    <div class="ch">Kidney (गुर्दा)</div>
                    <div class="ch">Obesity (मोटापा)</div>
                </div>
                <div class="cbody">
                    <div data-h="Diabetes (मधुमेह)"><select class="form-control" id="joint_2_35">
                            <option value="">--select--</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select><textarea class="form-control" id="joint_2_36" placeholder="Remarks" rows="3"></textarea></div>
                    <div data-h="HTN (hypertension - उच्च रक्तचाप)"><select class="form-control" id="joint_2_37">
                            <option value="">--select--</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select><textarea class="form-control" id="joint_2_38" placeholder="Remarks" rows="3"></textarea></div>
                    <div data-h="Thyroid (थाइरोइड)"><select class="form-control" id="joint_2_39">
                            <option value="">--select--</option>
                            <option value="No">No</option>
                            <option value="Hypothyroid">Hypothyroid</option>
                            <option value="Hyperthyroid">Hyperthyroid</option>
                        </select><textarea class="form-control" id="joint_2_40" placeholder="Remarks" rows="3"></textarea></div>
                    <div data-h="Kidney (गुर्दा)"><select class="form-control" id="joint_2_41">
                            <option value="">--select--</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select><textarea class="form-control" id="joint_2_42" placeholder="Remarks" rows="3"></textarea></div>
                    <div data-h="Obesity (मोटापा)"><select class="form-control" id="joint_2_43">
                            <option value="">--select--</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select><textarea class="form-control" id="joint_2_44" placeholder="Remarks" rows="3"></textarea></div>
                </div>
            </div>
            <div class="fld s1"><label class="lbl">Extra-articular Features</label>
                <div class="checks c5"><label class="chk"><input class="clinical-check" id="joint_2_45" type="checkbox" value="Skin / Psoriasis" /> Skin / Psoriasis</label><label class="chk"><input class="clinical-check" id="joint_2_46" type="checkbox" value="Eye" /> Eye</label><label class="chk"><input class="clinical-check" id="joint_2_47" type="checkbox" value="Oral ulcer" /> Oral ulcer</label><label class="chk"><input class="clinical-check" id="joint_2_48" type="checkbox" value="Fever" /> Fever</label><label class="chk"><input class="clinical-check" id="joint_2_49" type="checkbox" value="Weight loss" /> Weight loss</label><label class="chk"><input class="clinical-check" id="joint_2_50" type="checkbox" value="Fatigue" /> Fatigue</label><label class="chk"><input class="clinical-check" id="joint_2_51" type="checkbox" value="Numbness / Weakness" /> Numbness /
                        Weakness</label><label class="chk"><input class="clinical-check" id="joint_2_52" type="checkbox" value="Bladder-bowel change" /> Bladder-bowel change</label><label class="chk"><input class="clinical-check" data-ds-exclusive="" id="joint_2_53" type="checkbox" value="None" /> None</label></div>
            </div>
            <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" id="joint_2_54" placeholder="Remarks" rows="9"></textarea></div>
        </div>
    </div>
    <div class="tab-pane fade" id="section3" role="tabpanel" data-section="General Examination" data-disease-section="General Examination">
        <div class="sbody">
            <div class="fld s1"><label class="lbl">Findings</label>
                <div class="checks c4"><label class="chk"><input class="clinical-check" id="joint_3_1" type="checkbox" value="Pallor" /> Pallor</label><label class="chk"><input class="clinical-check" id="joint_3_2" type="checkbox" value="Icterus" /> Icterus</label><label class="chk"><input class="clinical-check" id="joint_3_3" type="checkbox" value="Lymphadenopathy" /> Lymphadenopathy</label><label class="chk"><input class="clinical-check" id="joint_3_4" type="checkbox" value="Tophi" /> Tophi</label><label class="chk"><input class="clinical-check" id="joint_3_5" type="checkbox" value="Rheumatoid nodules" /> Rheumatoid nodules</label><label class="chk"><input class="clinical-check" id="joint_3_6" type="checkbox" value="Psoriatic plaques" /> Psoriatic plaques</label><label class="chk"><input class="clinical-check" id="joint_3_7" type="checkbox" value="Nail changes (pitting)" /> Nail changes (pitting)</label><label class="chk"><input class="clinical-check" id="joint_3_8" type="checkbox" value="Skin rash (malar/butterfly)" /> Skin rash
                        (malar/butterfly)</label><label class="chk"><input class="clinical-check" id="joint_3_9" type="checkbox" value="Subcutaneous nodules" /> Subcutaneous nodules</label><label class="chk"><input class="clinical-check" id="joint_3_10" type="checkbox" value="Heberden's nodes" /> Heberden's nodes</label><label class="chk"><input class="clinical-check" id="joint_3_11" type="checkbox" value="Bouchard's nodes" /> Bouchard's nodes</label><label class="chk"><input class="clinical-check" id="joint_3_12" type="checkbox" value="Gait abnormality" /> Gait
                        abnormality</label><label class="chk"><input class="clinical-check" id="joint_3_13" type="checkbox" value="Muscle wasting" />
                        Muscle wasting</label><label class="chk"><input class="clinical-check" id="joint_3_14" type="checkbox" value="Limb deformity" />
                        Limb deformity</label><label class="chk"><input class="clinical-check" id="joint_3_15" type="checkbox" value="Neurological deficit" /> Neurological deficit</label><label class="chk"><input class="clinical-check" id="joint_3_16" type="checkbox" value="Fever" /> Fever</label><label class="chk"><input class="clinical-check" data-ds-exclusive="" id="joint_3_17" type="checkbox" value="None" /> None</label></div>
            </div>
            <div class="row g4">
                <div class="fld s1"><label class="lbl">Mobility / Function</label><select class="form-control" id="joint_3_18">
                        <option value="">--select--</option>
                        <option value="Independent">Independent</option>
                        <option value="With stick">With stick</option>
                        <option value="Assisted">Assisted</option>
                        <option value="Bedridden">Bedridden</option>
                    </select></div>
                <div class="fld s2"><label class="lbl">Difficulty</label>
                    <div class="checks c2"><label class="chk"><input class="clinical-check" id="joint_3_19" type="checkbox" value="Stairs difficult" /> Stairs difficult</label><label class="chk"><input class="clinical-check" id="joint_3_20" type="checkbox" value="Squatting difficult" /> Squatting difficult</label><label class="chk"><input class="clinical-check" id="joint_3_21" type="checkbox" value="Sitting cross-legged difficult" />
                            Sitting cross-legged difficult</label><label class="chk"><input class="clinical-check" data-ds-exclusive="" id="joint_3_22" type="checkbox" value="None" /> None</label></div>
                </div>
                <div class="fld s1"><label class="lbl">Pain Scale VAS (0–10)</label><select class="form-control" id="joint_3_23">
                        <option value="">--select--</option>
                        <option value="0">0</option>
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                        <option value="6">6</option>
                        <option value="7">7</option>
                        <option value="8">8</option>
                        <option value="9">9</option>
                        <option value="10">10</option>
                    </select></div>
            </div>
            <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" id="joint_3_24" placeholder="Remarks" rows="9"></textarea></div>
        </div>
    </div>
    <div class="tab-pane fade" id="section4" role="tabpanel" data-section="Local / Joint Examination" data-disease-section="Local / Joint Examination">
        <div class="sbody">
            <p class="hint">One tab per affected joint selected in Chief Complaints. Each joint keeps its own findings.
            </p>
            <div class="note" id="ds-jt-empty">Select <b>Affected Joint(s)</b> in Chief Complaints first.</div>
            <div class="tabs" id="ds-jtabs"></div>
            <div class="jpanel hidden" data-joint="Knee">
                <h4 class="sub">Inspection (निरीक्षण)</h4>
                <div class="conds" style="--n:3">
                    <div class="chead">
                        <div class="ch">Swelling (सूजन)</div>
                        <div class="ch">Deformity (विकृति)</div>
                        <div class="ch">Skin changes</div>
                    </div>
                    <div class="cbody">
                        <div data-h="Swelling (सूजन)"><select class="form-control" id="joint_4_1">
                                <option value="">--select--</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select><textarea class="form-control" id="joint_4_2" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Deformity (विकृति)"><select class="form-control" id="joint_4_3">
                                <option value="">--select--</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select><textarea class="form-control" id="joint_4_4" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Skin changes"><select class="form-control" id="joint_4_5">
                                <option value="">--select--</option>
                                <option value="None">None</option>
                                <option value="Erythema">Erythema</option>
                                <option value="Scars">Scars</option>
                                <option value="Sinus">Sinus</option>
                            </select><textarea class="form-control" id="joint_4_6" placeholder="Remarks" rows="3"></textarea></div>
                    </div>
                </div>
                <div class="row g2">
                    <div class="fld s1"><label class="lbl">Deformity Type</label><input class="form-control" id="joint_4_7" placeholder="e.g. Varus / Valgus" type="text" /></div>
                    <div class="fld s1"><label class="lbl">Attitude</label><input class="form-control" id="joint_4_8" placeholder="e.g. Flexed 15°" type="text" /></div>
                </div>
                <h4 class="sub">Palpation (स्पर्श परीक्षण)</h4>
                <div class="conds" style="--n:5">
                    <div class="chead">
                        <div class="ch">Warmth</div>
                        <div class="ch">Tenderness</div>
                        <div class="ch">Effusion</div>
                        <div class="ch">Crepitus</div>
                        <div class="ch">Synovial thickening</div>
                    </div>
                    <div class="cbody">
                        <div data-h="Warmth"><select class="form-control" id="joint_4_9">
                                <option value="">--select--</option>
                                <option value="+ (Present)">+ (Present)</option>
                                <option value="− (Absent)">− (Absent)</option>
                            </select><textarea class="form-control" id="joint_4_10" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Tenderness"><select class="form-control" id="joint_4_11">
                                <option value="">--select--</option>
                                <option value="+ (Present)">+ (Present)</option>
                                <option value="− (Absent)">− (Absent)</option>
                            </select><textarea class="form-control" id="joint_4_12" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Effusion"><select class="form-control" id="joint_4_13">
                                <option value="">--select--</option>
                                <option value="+ (Present)">+ (Present)</option>
                                <option value="− (Absent)">− (Absent)</option>
                            </select><textarea class="form-control" id="joint_4_14" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Crepitus"><select class="form-control" id="joint_4_15">
                                <option value="">--select--</option>
                                <option value="+ (Present)">+ (Present)</option>
                                <option value="− (Absent)">− (Absent)</option>
                            </select><textarea class="form-control" id="joint_4_16" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Synovial thickening"><select class="form-control" id="joint_4_17">
                                <option value="">--select--</option>
                                <option value="+ (Present)">+ (Present)</option>
                                <option value="− (Absent)">− (Absent)</option>
                            </select><textarea class="form-control" id="joint_4_18" placeholder="Remarks" rows="3"></textarea></div>
                    </div>
                </div>
                <div class="fld s1"><label class="lbl">Tenderness Site</label><input class="form-control" id="joint_4_19" placeholder="e.g. Medial joint line" type="text" /></div>
                <h4 class="sub">Measurements (माप)</h4>
                <div class="row g4">
                    <div class="fld s1"><label class="lbl">Circumference (cm)</label><input class="form-control" id="joint_4_20" placeholder="" type="number" /></div>
                    <div class="fld s1"><label class="lbl">Limb length R (cm)</label><input class="form-control" id="joint_4_21" placeholder="" type="number" /></div>
                    <div class="fld s1"><label class="lbl">Limb length L (cm)</label><input class="form-control" id="joint_4_22" placeholder="" type="number" /></div>
                    <div class="fld s1"><label class="lbl">Axis / Alignment</label><input class="form-control" id="joint_4_23" placeholder="" type="text" /></div>
                </div>
                <p class="warn hidden" data-lld=""></p>
                <h4 class="sub">Range of Motion (degrees)</h4>
                <table class="grid-t table table-bordered table-sm">
                    <thead>
                        <tr>
                            <th>Movement</th>
                            <th>Active (R)</th>
                            <th>Active (L)</th>
                            <th>Passive (R)</th>
                            <th>Passive (L)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Flexion</td>
                            <td><input class="form-control" id="joint_4_24" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_25" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_26" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_27" placeholder="°" type="number" /></td>
                        </tr>
                        <tr>
                            <td>Extension</td>
                            <td><input class="form-control" id="joint_4_28" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_29" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_30" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_31" placeholder="°" type="number" /></td>
                        </tr>
                        <tr>
                            <td>Abduction</td>
                            <td><input class="form-control" id="joint_4_32" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_33" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_34" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_35" placeholder="°" type="number" /></td>
                        </tr>
                        <tr>
                            <td>Adduction</td>
                            <td><input class="form-control" id="joint_4_36" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_37" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_38" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_39" placeholder="°" type="number" /></td>
                        </tr>
                        <tr>
                            <td>Rotation (IR/ER)</td>
                            <td><input class="form-control" id="joint_4_40" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_41" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_42" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_43" placeholder="°" type="number" /></td>
                        </tr>
                    </tbody>
                </table>
                <div class="fld s1"><label class="lbl">Special Tests Details</label><textarea class="form-control" id="joint_4_44" placeholder="e.g. McMurray +ve medial" rows="2"></textarea></div>
            </div>
            <div class="jpanel hidden" data-joint="Hip">
                <h4 class="sub">Inspection (निरीक्षण)</h4>
                <div class="conds" style="--n:3">
                    <div class="chead">
                        <div class="ch">Swelling (सूजन)</div>
                        <div class="ch">Deformity (विकृति)</div>
                        <div class="ch">Skin changes</div>
                    </div>
                    <div class="cbody">
                        <div data-h="Swelling (सूजन)"><select class="form-control" id="joint_4_45">
                                <option value="">--select--</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select><textarea class="form-control" id="joint_4_46" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Deformity (विकृति)"><select class="form-control" id="joint_4_47">
                                <option value="">--select--</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select><textarea class="form-control" id="joint_4_48" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Skin changes"><select class="form-control" id="joint_4_49">
                                <option value="">--select--</option>
                                <option value="None">None</option>
                                <option value="Erythema">Erythema</option>
                                <option value="Scars">Scars</option>
                                <option value="Sinus">Sinus</option>
                            </select><textarea class="form-control" id="joint_4_50" placeholder="Remarks" rows="3"></textarea></div>
                    </div>
                </div>
                <div class="row g2">
                    <div class="fld s1"><label class="lbl">Deformity Type</label><input class="form-control" id="joint_4_51" placeholder="e.g. Varus / Valgus" type="text" /></div>
                    <div class="fld s1"><label class="lbl">Attitude</label><input class="form-control" id="joint_4_52" placeholder="e.g. Flexed 15°" type="text" /></div>
                </div>
                <h4 class="sub">Palpation (स्पर्श परीक्षण)</h4>
                <div class="conds" style="--n:5">
                    <div class="chead">
                        <div class="ch">Warmth</div>
                        <div class="ch">Tenderness</div>
                        <div class="ch">Effusion</div>
                        <div class="ch">Crepitus</div>
                        <div class="ch">Synovial thickening</div>
                    </div>
                    <div class="cbody">
                        <div data-h="Warmth"><select class="form-control" id="joint_4_53">
                                <option value="">--select--</option>
                                <option value="+ (Present)">+ (Present)</option>
                                <option value="− (Absent)">− (Absent)</option>
                            </select><textarea class="form-control" id="joint_4_54" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Tenderness"><select class="form-control" id="joint_4_55">
                                <option value="">--select--</option>
                                <option value="+ (Present)">+ (Present)</option>
                                <option value="− (Absent)">− (Absent)</option>
                            </select><textarea class="form-control" id="joint_4_56" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Effusion"><select class="form-control" id="joint_4_57">
                                <option value="">--select--</option>
                                <option value="+ (Present)">+ (Present)</option>
                                <option value="− (Absent)">− (Absent)</option>
                            </select><textarea class="form-control" id="joint_4_58" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Crepitus"><select class="form-control" id="joint_4_59">
                                <option value="">--select--</option>
                                <option value="+ (Present)">+ (Present)</option>
                                <option value="− (Absent)">− (Absent)</option>
                            </select><textarea class="form-control" id="joint_4_60" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Synovial thickening"><select class="form-control" id="joint_4_61">
                                <option value="">--select--</option>
                                <option value="+ (Present)">+ (Present)</option>
                                <option value="− (Absent)">− (Absent)</option>
                            </select><textarea class="form-control" id="joint_4_62" placeholder="Remarks" rows="3"></textarea></div>
                    </div>
                </div>
                <div class="fld s1"><label class="lbl">Tenderness Site</label><input class="form-control" id="joint_4_63" placeholder="e.g. Medial joint line" type="text" /></div>
                <h4 class="sub">Measurements (माप)</h4>
                <div class="row g4">
                    <div class="fld s1"><label class="lbl">Circumference (cm)</label><input class="form-control" id="joint_4_64" placeholder="" type="number" /></div>
                    <div class="fld s1"><label class="lbl">Limb length R (cm)</label><input class="form-control" id="joint_4_65" placeholder="" type="number" /></div>
                    <div class="fld s1"><label class="lbl">Limb length L (cm)</label><input class="form-control" id="joint_4_66" placeholder="" type="number" /></div>
                    <div class="fld s1"><label class="lbl">Axis / Alignment</label><input class="form-control" id="joint_4_67" placeholder="" type="text" /></div>
                </div>
                <p class="warn hidden" data-lld=""></p>
                <h4 class="sub">Range of Motion (degrees)</h4>
                <table class="grid-t table table-bordered table-sm">
                    <thead>
                        <tr>
                            <th>Movement</th>
                            <th>Active (R)</th>
                            <th>Active (L)</th>
                            <th>Passive (R)</th>
                            <th>Passive (L)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Flexion</td>
                            <td><input class="form-control" id="joint_4_68" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_69" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_70" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_71" placeholder="°" type="number" /></td>
                        </tr>
                        <tr>
                            <td>Extension</td>
                            <td><input class="form-control" id="joint_4_72" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_73" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_74" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_75" placeholder="°" type="number" /></td>
                        </tr>
                        <tr>
                            <td>Abduction</td>
                            <td><input class="form-control" id="joint_4_76" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_77" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_78" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_79" placeholder="°" type="number" /></td>
                        </tr>
                        <tr>
                            <td>Adduction</td>
                            <td><input class="form-control" id="joint_4_80" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_81" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_82" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_83" placeholder="°" type="number" /></td>
                        </tr>
                        <tr>
                            <td>Rotation (IR/ER)</td>
                            <td><input class="form-control" id="joint_4_84" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_85" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_86" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_87" placeholder="°" type="number" /></td>
                        </tr>
                    </tbody>
                </table>
                <div class="fld s1"><label class="lbl">Special Tests Details</label><textarea class="form-control" id="joint_4_88" placeholder="e.g. McMurray +ve medial" rows="2"></textarea></div>
            </div>
            <div class="jpanel hidden" data-joint="Shoulder">
                <h4 class="sub">Inspection (निरीक्षण)</h4>
                <div class="conds" style="--n:3">
                    <div class="chead">
                        <div class="ch">Swelling (सूजन)</div>
                        <div class="ch">Deformity (विकृति)</div>
                        <div class="ch">Skin changes</div>
                    </div>
                    <div class="cbody">
                        <div data-h="Swelling (सूजन)"><select class="form-control" id="joint_4_89">
                                <option value="">--select--</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select><textarea class="form-control" id="joint_4_90" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Deformity (विकृति)"><select class="form-control" id="joint_4_91">
                                <option value="">--select--</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select><textarea class="form-control" id="joint_4_92" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Skin changes"><select class="form-control" id="joint_4_93">
                                <option value="">--select--</option>
                                <option value="None">None</option>
                                <option value="Erythema">Erythema</option>
                                <option value="Scars">Scars</option>
                                <option value="Sinus">Sinus</option>
                            </select><textarea class="form-control" id="joint_4_94" placeholder="Remarks" rows="3"></textarea></div>
                    </div>
                </div>
                <div class="row g2">
                    <div class="fld s1"><label class="lbl">Deformity Type</label><input class="form-control" id="joint_4_95" placeholder="e.g. Varus / Valgus" type="text" /></div>
                    <div class="fld s1"><label class="lbl">Attitude</label><input class="form-control" id="joint_4_96" placeholder="e.g. Flexed 15°" type="text" /></div>
                </div>
                <h4 class="sub">Palpation (स्पर्श परीक्षण)</h4>
                <div class="conds" style="--n:5">
                    <div class="chead">
                        <div class="ch">Warmth</div>
                        <div class="ch">Tenderness</div>
                        <div class="ch">Effusion</div>
                        <div class="ch">Crepitus</div>
                        <div class="ch">Synovial thickening</div>
                    </div>
                    <div class="cbody">
                        <div data-h="Warmth"><select class="form-control" id="joint_4_97">
                                <option value="">--select--</option>
                                <option value="+ (Present)">+ (Present)</option>
                                <option value="− (Absent)">− (Absent)</option>
                            </select><textarea class="form-control" id="joint_4_98" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Tenderness"><select class="form-control" id="joint_4_99">
                                <option value="">--select--</option>
                                <option value="+ (Present)">+ (Present)</option>
                                <option value="− (Absent)">− (Absent)</option>
                            </select><textarea class="form-control" id="joint_4_100" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Effusion"><select class="form-control" id="joint_4_101">
                                <option value="">--select--</option>
                                <option value="+ (Present)">+ (Present)</option>
                                <option value="− (Absent)">− (Absent)</option>
                            </select><textarea class="form-control" id="joint_4_102" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Crepitus"><select class="form-control" id="joint_4_103">
                                <option value="">--select--</option>
                                <option value="+ (Present)">+ (Present)</option>
                                <option value="− (Absent)">− (Absent)</option>
                            </select><textarea class="form-control" id="joint_4_104" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Synovial thickening"><select class="form-control" id="joint_4_105">
                                <option value="">--select--</option>
                                <option value="+ (Present)">+ (Present)</option>
                                <option value="− (Absent)">− (Absent)</option>
                            </select><textarea class="form-control" id="joint_4_106" placeholder="Remarks" rows="3"></textarea></div>
                    </div>
                </div>
                <div class="fld s1"><label class="lbl">Tenderness Site</label><input class="form-control" id="joint_4_107" placeholder="e.g. Medial joint line" type="text" /></div>
                <h4 class="sub">Measurements (माप)</h4>
                <div class="row g4">
                    <div class="fld s1"><label class="lbl">Circumference (cm)</label><input class="form-control" id="joint_4_108" placeholder="" type="number" /></div>
                    <div class="fld s1"><label class="lbl">Limb length R (cm)</label><input class="form-control" id="joint_4_109" placeholder="" type="number" /></div>
                    <div class="fld s1"><label class="lbl">Limb length L (cm)</label><input class="form-control" id="joint_4_110" placeholder="" type="number" /></div>
                    <div class="fld s1"><label class="lbl">Axis / Alignment</label><input class="form-control" id="joint_4_111" placeholder="" type="text" /></div>
                </div>
                <p class="warn hidden" data-lld=""></p>
                <h4 class="sub">Range of Motion (degrees)</h4>
                <table class="grid-t table table-bordered table-sm">
                    <thead>
                        <tr>
                            <th>Movement</th>
                            <th>Active (R)</th>
                            <th>Active (L)</th>
                            <th>Passive (R)</th>
                            <th>Passive (L)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Flexion</td>
                            <td><input class="form-control" id="joint_4_112" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_113" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_114" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_115" placeholder="°" type="number" /></td>
                        </tr>
                        <tr>
                            <td>Extension</td>
                            <td><input class="form-control" id="joint_4_116" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_117" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_118" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_119" placeholder="°" type="number" /></td>
                        </tr>
                        <tr>
                            <td>Abduction</td>
                            <td><input class="form-control" id="joint_4_120" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_121" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_122" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_123" placeholder="°" type="number" /></td>
                        </tr>
                        <tr>
                            <td>Adduction</td>
                            <td><input class="form-control" id="joint_4_124" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_125" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_126" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_127" placeholder="°" type="number" /></td>
                        </tr>
                        <tr>
                            <td>Rotation (IR/ER)</td>
                            <td><input class="form-control" id="joint_4_128" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_129" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_130" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_131" placeholder="°" type="number" /></td>
                        </tr>
                    </tbody>
                </table>
                <div class="fld s1"><label class="lbl">Special Tests Details</label><textarea class="form-control" id="joint_4_132" placeholder="e.g. McMurray +ve medial" rows="2"></textarea></div>
            </div>
            <div class="jpanel hidden" data-joint="Elbow">
                <h4 class="sub">Inspection (निरीक्षण)</h4>
                <div class="conds" style="--n:3">
                    <div class="chead">
                        <div class="ch">Swelling (सूजन)</div>
                        <div class="ch">Deformity (विकृति)</div>
                        <div class="ch">Skin changes</div>
                    </div>
                    <div class="cbody">
                        <div data-h="Swelling (सूजन)"><select class="form-control" id="joint_4_133">
                                <option value="">--select--</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select><textarea class="form-control" id="joint_4_134" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Deformity (विकृति)"><select class="form-control" id="joint_4_135">
                                <option value="">--select--</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select><textarea class="form-control" id="joint_4_136" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Skin changes"><select class="form-control" id="joint_4_137">
                                <option value="">--select--</option>
                                <option value="None">None</option>
                                <option value="Erythema">Erythema</option>
                                <option value="Scars">Scars</option>
                                <option value="Sinus">Sinus</option>
                            </select><textarea class="form-control" id="joint_4_138" placeholder="Remarks" rows="3"></textarea></div>
                    </div>
                </div>
                <div class="row g2">
                    <div class="fld s1"><label class="lbl">Deformity Type</label><input class="form-control" id="joint_4_139" placeholder="e.g. Varus / Valgus" type="text" /></div>
                    <div class="fld s1"><label class="lbl">Attitude</label><input class="form-control" id="joint_4_140" placeholder="e.g. Flexed 15°" type="text" /></div>
                </div>
                <h4 class="sub">Palpation (स्पर्श परीक्षण)</h4>
                <div class="conds" style="--n:5">
                    <div class="chead">
                        <div class="ch">Warmth</div>
                        <div class="ch">Tenderness</div>
                        <div class="ch">Effusion</div>
                        <div class="ch">Crepitus</div>
                        <div class="ch">Synovial thickening</div>
                    </div>
                    <div class="cbody">
                        <div data-h="Warmth"><select class="form-control" id="joint_4_141">
                                <option value="">--select--</option>
                                <option value="+ (Present)">+ (Present)</option>
                                <option value="− (Absent)">− (Absent)</option>
                            </select><textarea class="form-control" id="joint_4_142" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Tenderness"><select class="form-control" id="joint_4_143">
                                <option value="">--select--</option>
                                <option value="+ (Present)">+ (Present)</option>
                                <option value="− (Absent)">− (Absent)</option>
                            </select><textarea class="form-control" id="joint_4_144" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Effusion"><select class="form-control" id="joint_4_145">
                                <option value="">--select--</option>
                                <option value="+ (Present)">+ (Present)</option>
                                <option value="− (Absent)">− (Absent)</option>
                            </select><textarea class="form-control" id="joint_4_146" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Crepitus"><select class="form-control" id="joint_4_147">
                                <option value="">--select--</option>
                                <option value="+ (Present)">+ (Present)</option>
                                <option value="− (Absent)">− (Absent)</option>
                            </select><textarea class="form-control" id="joint_4_148" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Synovial thickening"><select class="form-control" id="joint_4_149">
                                <option value="">--select--</option>
                                <option value="+ (Present)">+ (Present)</option>
                                <option value="− (Absent)">− (Absent)</option>
                            </select><textarea class="form-control" id="joint_4_150" placeholder="Remarks" rows="3"></textarea></div>
                    </div>
                </div>
                <div class="fld s1"><label class="lbl">Tenderness Site</label><input class="form-control" id="joint_4_151" placeholder="e.g. Medial joint line" type="text" /></div>
                <h4 class="sub">Measurements (माप)</h4>
                <div class="row g4">
                    <div class="fld s1"><label class="lbl">Circumference (cm)</label><input class="form-control" id="joint_4_152" placeholder="" type="number" /></div>
                    <div class="fld s1"><label class="lbl">Limb length R (cm)</label><input class="form-control" id="joint_4_153" placeholder="" type="number" /></div>
                    <div class="fld s1"><label class="lbl">Limb length L (cm)</label><input class="form-control" id="joint_4_154" placeholder="" type="number" /></div>
                    <div class="fld s1"><label class="lbl">Axis / Alignment</label><input class="form-control" id="joint_4_155" placeholder="" type="text" /></div>
                </div>
                <p class="warn hidden" data-lld=""></p>
                <h4 class="sub">Range of Motion (degrees)</h4>
                <table class="grid-t table table-bordered table-sm">
                    <thead>
                        <tr>
                            <th>Movement</th>
                            <th>Active (R)</th>
                            <th>Active (L)</th>
                            <th>Passive (R)</th>
                            <th>Passive (L)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Flexion</td>
                            <td><input class="form-control" id="joint_4_156" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_157" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_158" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_159" placeholder="°" type="number" /></td>
                        </tr>
                        <tr>
                            <td>Extension</td>
                            <td><input class="form-control" id="joint_4_160" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_161" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_162" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_163" placeholder="°" type="number" /></td>
                        </tr>
                        <tr>
                            <td>Abduction</td>
                            <td><input class="form-control" id="joint_4_164" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_165" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_166" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_167" placeholder="°" type="number" /></td>
                        </tr>
                        <tr>
                            <td>Adduction</td>
                            <td><input class="form-control" id="joint_4_168" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_169" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_170" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_171" placeholder="°" type="number" /></td>
                        </tr>
                        <tr>
                            <td>Rotation (IR/ER)</td>
                            <td><input class="form-control" id="joint_4_172" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_173" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_174" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_175" placeholder="°" type="number" /></td>
                        </tr>
                    </tbody>
                </table>
                <div class="fld s1"><label class="lbl">Special Tests Details</label><textarea class="form-control" id="joint_4_176" placeholder="e.g. McMurray +ve medial" rows="2"></textarea></div>
            </div>
            <div class="jpanel hidden" data-joint="Wrist">
                <h4 class="sub">Inspection (निरीक्षण)</h4>
                <div class="conds" style="--n:3">
                    <div class="chead">
                        <div class="ch">Swelling (सूजन)</div>
                        <div class="ch">Deformity (विकृति)</div>
                        <div class="ch">Skin changes</div>
                    </div>
                    <div class="cbody">
                        <div data-h="Swelling (सूजन)"><select class="form-control" id="joint_4_177">
                                <option value="">--select--</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select><textarea class="form-control" id="joint_4_178" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Deformity (विकृति)"><select class="form-control" id="joint_4_179">
                                <option value="">--select--</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select><textarea class="form-control" id="joint_4_180" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Skin changes"><select class="form-control" id="joint_4_181">
                                <option value="">--select--</option>
                                <option value="None">None</option>
                                <option value="Erythema">Erythema</option>
                                <option value="Scars">Scars</option>
                                <option value="Sinus">Sinus</option>
                            </select><textarea class="form-control" id="joint_4_182" placeholder="Remarks" rows="3"></textarea></div>
                    </div>
                </div>
                <div class="row g2">
                    <div class="fld s1"><label class="lbl">Deformity Type</label><input class="form-control" id="joint_4_183" placeholder="e.g. Varus / Valgus" type="text" /></div>
                    <div class="fld s1"><label class="lbl">Attitude</label><input class="form-control" id="joint_4_184" placeholder="e.g. Flexed 15°" type="text" /></div>
                </div>
                <h4 class="sub">Palpation (स्पर्श परीक्षण)</h4>
                <div class="conds" style="--n:5">
                    <div class="chead">
                        <div class="ch">Warmth</div>
                        <div class="ch">Tenderness</div>
                        <div class="ch">Effusion</div>
                        <div class="ch">Crepitus</div>
                        <div class="ch">Synovial thickening</div>
                    </div>
                    <div class="cbody">
                        <div data-h="Warmth"><select class="form-control" id="joint_4_185">
                                <option value="">--select--</option>
                                <option value="+ (Present)">+ (Present)</option>
                                <option value="− (Absent)">− (Absent)</option>
                            </select><textarea class="form-control" id="joint_4_186" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Tenderness"><select class="form-control" id="joint_4_187">
                                <option value="">--select--</option>
                                <option value="+ (Present)">+ (Present)</option>
                                <option value="− (Absent)">− (Absent)</option>
                            </select><textarea class="form-control" id="joint_4_188" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Effusion"><select class="form-control" id="joint_4_189">
                                <option value="">--select--</option>
                                <option value="+ (Present)">+ (Present)</option>
                                <option value="− (Absent)">− (Absent)</option>
                            </select><textarea class="form-control" id="joint_4_190" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Crepitus"><select class="form-control" id="joint_4_191">
                                <option value="">--select--</option>
                                <option value="+ (Present)">+ (Present)</option>
                                <option value="− (Absent)">− (Absent)</option>
                            </select><textarea class="form-control" id="joint_4_192" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Synovial thickening"><select class="form-control" id="joint_4_193">
                                <option value="">--select--</option>
                                <option value="+ (Present)">+ (Present)</option>
                                <option value="− (Absent)">− (Absent)</option>
                            </select><textarea class="form-control" id="joint_4_194" placeholder="Remarks" rows="3"></textarea></div>
                    </div>
                </div>
                <div class="fld s1"><label class="lbl">Tenderness Site</label><input class="form-control" id="joint_4_195" placeholder="e.g. Medial joint line" type="text" /></div>
                <h4 class="sub">Measurements (माप)</h4>
                <div class="row g4">
                    <div class="fld s1"><label class="lbl">Circumference (cm)</label><input class="form-control" id="joint_4_196" placeholder="" type="number" /></div>
                    <div class="fld s1"><label class="lbl">Limb length R (cm)</label><input class="form-control" id="joint_4_197" placeholder="" type="number" /></div>
                    <div class="fld s1"><label class="lbl">Limb length L (cm)</label><input class="form-control" id="joint_4_198" placeholder="" type="number" /></div>
                    <div class="fld s1"><label class="lbl">Axis / Alignment</label><input class="form-control" id="joint_4_199" placeholder="" type="text" /></div>
                </div>
                <p class="warn hidden" data-lld=""></p>
                <h4 class="sub">Range of Motion (degrees)</h4>
                <table class="grid-t table table-bordered table-sm">
                    <thead>
                        <tr>
                            <th>Movement</th>
                            <th>Active (R)</th>
                            <th>Active (L)</th>
                            <th>Passive (R)</th>
                            <th>Passive (L)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Flexion</td>
                            <td><input class="form-control" id="joint_4_200" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_201" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_202" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_203" placeholder="°" type="number" /></td>
                        </tr>
                        <tr>
                            <td>Extension</td>
                            <td><input class="form-control" id="joint_4_204" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_205" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_206" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_207" placeholder="°" type="number" /></td>
                        </tr>
                        <tr>
                            <td>Abduction</td>
                            <td><input class="form-control" id="joint_4_208" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_209" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_210" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_211" placeholder="°" type="number" /></td>
                        </tr>
                        <tr>
                            <td>Adduction</td>
                            <td><input class="form-control" id="joint_4_212" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_213" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_214" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_215" placeholder="°" type="number" /></td>
                        </tr>
                        <tr>
                            <td>Rotation (IR/ER)</td>
                            <td><input class="form-control" id="joint_4_216" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_217" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_218" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_219" placeholder="°" type="number" /></td>
                        </tr>
                    </tbody>
                </table>
                <div class="fld s1"><label class="lbl">Special Tests Details</label><textarea class="form-control" id="joint_4_220" placeholder="e.g. McMurray +ve medial" rows="2"></textarea></div>
            </div>
            <div class="jpanel hidden" data-joint="Ankle / Foot">
                <h4 class="sub">Inspection (निरीक्षण)</h4>
                <div class="conds" style="--n:3">
                    <div class="chead">
                        <div class="ch">Swelling (सूजन)</div>
                        <div class="ch">Deformity (विकृति)</div>
                        <div class="ch">Skin changes</div>
                    </div>
                    <div class="cbody">
                        <div data-h="Swelling (सूजन)"><select class="form-control" id="joint_4_221">
                                <option value="">--select--</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select><textarea class="form-control" id="joint_4_222" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Deformity (विकृति)"><select class="form-control" id="joint_4_223">
                                <option value="">--select--</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select><textarea class="form-control" id="joint_4_224" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Skin changes"><select class="form-control" id="joint_4_225">
                                <option value="">--select--</option>
                                <option value="None">None</option>
                                <option value="Erythema">Erythema</option>
                                <option value="Scars">Scars</option>
                                <option value="Sinus">Sinus</option>
                            </select><textarea class="form-control" id="joint_4_226" placeholder="Remarks" rows="3"></textarea></div>
                    </div>
                </div>
                <div class="row g2">
                    <div class="fld s1"><label class="lbl">Deformity Type</label><input class="form-control" id="joint_4_227" placeholder="e.g. Varus / Valgus" type="text" /></div>
                    <div class="fld s1"><label class="lbl">Attitude</label><input class="form-control" id="joint_4_228" placeholder="e.g. Flexed 15°" type="text" /></div>
                </div>
                <h4 class="sub">Palpation (स्पर्श परीक्षण)</h4>
                <div class="conds" style="--n:5">
                    <div class="chead">
                        <div class="ch">Warmth</div>
                        <div class="ch">Tenderness</div>
                        <div class="ch">Effusion</div>
                        <div class="ch">Crepitus</div>
                        <div class="ch">Synovial thickening</div>
                    </div>
                    <div class="cbody">
                        <div data-h="Warmth"><select class="form-control" id="joint_4_229">
                                <option value="">--select--</option>
                                <option value="+ (Present)">+ (Present)</option>
                                <option value="− (Absent)">− (Absent)</option>
                            </select><textarea class="form-control" id="joint_4_230" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Tenderness"><select class="form-control" id="joint_4_231">
                                <option value="">--select--</option>
                                <option value="+ (Present)">+ (Present)</option>
                                <option value="− (Absent)">− (Absent)</option>
                            </select><textarea class="form-control" id="joint_4_232" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Effusion"><select class="form-control" id="joint_4_233">
                                <option value="">--select--</option>
                                <option value="+ (Present)">+ (Present)</option>
                                <option value="− (Absent)">− (Absent)</option>
                            </select><textarea class="form-control" id="joint_4_234" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Crepitus"><select class="form-control" id="joint_4_235">
                                <option value="">--select--</option>
                                <option value="+ (Present)">+ (Present)</option>
                                <option value="− (Absent)">− (Absent)</option>
                            </select><textarea class="form-control" id="joint_4_236" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Synovial thickening"><select class="form-control" id="joint_4_237">
                                <option value="">--select--</option>
                                <option value="+ (Present)">+ (Present)</option>
                                <option value="− (Absent)">− (Absent)</option>
                            </select><textarea class="form-control" id="joint_4_238" placeholder="Remarks" rows="3"></textarea></div>
                    </div>
                </div>
                <div class="fld s1"><label class="lbl">Tenderness Site</label><input class="form-control" id="joint_4_239" placeholder="e.g. Medial joint line" type="text" /></div>
                <h4 class="sub">Measurements (माप)</h4>
                <div class="row g4">
                    <div class="fld s1"><label class="lbl">Circumference (cm)</label><input class="form-control" id="joint_4_240" placeholder="" type="number" /></div>
                    <div class="fld s1"><label class="lbl">Limb length R (cm)</label><input class="form-control" id="joint_4_241" placeholder="" type="number" /></div>
                    <div class="fld s1"><label class="lbl">Limb length L (cm)</label><input class="form-control" id="joint_4_242" placeholder="" type="number" /></div>
                    <div class="fld s1"><label class="lbl">Axis / Alignment</label><input class="form-control" id="joint_4_243" placeholder="" type="text" /></div>
                </div>
                <p class="warn hidden" data-lld=""></p>
                <h4 class="sub">Range of Motion (degrees)</h4>
                <table class="grid-t table table-bordered table-sm">
                    <thead>
                        <tr>
                            <th>Movement</th>
                            <th>Active (R)</th>
                            <th>Active (L)</th>
                            <th>Passive (R)</th>
                            <th>Passive (L)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Flexion</td>
                            <td><input class="form-control" id="joint_4_244" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_245" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_246" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_247" placeholder="°" type="number" /></td>
                        </tr>
                        <tr>
                            <td>Extension</td>
                            <td><input class="form-control" id="joint_4_248" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_249" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_250" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_251" placeholder="°" type="number" /></td>
                        </tr>
                        <tr>
                            <td>Abduction</td>
                            <td><input class="form-control" id="joint_4_252" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_253" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_254" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_255" placeholder="°" type="number" /></td>
                        </tr>
                        <tr>
                            <td>Adduction</td>
                            <td><input class="form-control" id="joint_4_256" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_257" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_258" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_259" placeholder="°" type="number" /></td>
                        </tr>
                        <tr>
                            <td>Rotation (IR/ER)</td>
                            <td><input class="form-control" id="joint_4_260" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_261" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_262" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_263" placeholder="°" type="number" /></td>
                        </tr>
                    </tbody>
                </table>
                <div class="fld s1"><label class="lbl">Special Tests Details</label><textarea class="form-control" id="joint_4_264" placeholder="e.g. McMurray +ve medial" rows="2"></textarea></div>
            </div>
            <div class="jpanel hidden" data-joint="Spine (Cervical)">
                <h4 class="sub">Inspection (निरीक्षण)</h4>
                <div class="conds" style="--n:3">
                    <div class="chead">
                        <div class="ch">Swelling (सूजन)</div>
                        <div class="ch">Deformity (विकृति)</div>
                        <div class="ch">Skin changes</div>
                    </div>
                    <div class="cbody">
                        <div data-h="Swelling (सूजन)"><select class="form-control" id="joint_4_265">
                                <option value="">--select--</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select><textarea class="form-control" id="joint_4_266" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Deformity (विकृति)"><select class="form-control" id="joint_4_267">
                                <option value="">--select--</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select><textarea class="form-control" id="joint_4_268" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Skin changes"><select class="form-control" id="joint_4_269">
                                <option value="">--select--</option>
                                <option value="None">None</option>
                                <option value="Erythema">Erythema</option>
                                <option value="Scars">Scars</option>
                                <option value="Sinus">Sinus</option>
                            </select><textarea class="form-control" id="joint_4_270" placeholder="Remarks" rows="3"></textarea></div>
                    </div>
                </div>
                <div class="row g2">
                    <div class="fld s1"><label class="lbl">Deformity Type</label><input class="form-control" id="joint_4_271" placeholder="e.g. Varus / Valgus" type="text" /></div>
                    <div class="fld s1"><label class="lbl">Attitude</label><input class="form-control" id="joint_4_272" placeholder="e.g. Flexed 15°" type="text" /></div>
                </div>
                <h4 class="sub">Palpation (स्पर्श परीक्षण)</h4>
                <div class="conds" style="--n:5">
                    <div class="chead">
                        <div class="ch">Warmth</div>
                        <div class="ch">Tenderness</div>
                        <div class="ch">Effusion</div>
                        <div class="ch">Crepitus</div>
                        <div class="ch">Synovial thickening</div>
                    </div>
                    <div class="cbody">
                        <div data-h="Warmth"><select class="form-control" id="joint_4_273">
                                <option value="">--select--</option>
                                <option value="+ (Present)">+ (Present)</option>
                                <option value="− (Absent)">− (Absent)</option>
                            </select><textarea class="form-control" id="joint_4_274" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Tenderness"><select class="form-control" id="joint_4_275">
                                <option value="">--select--</option>
                                <option value="+ (Present)">+ (Present)</option>
                                <option value="− (Absent)">− (Absent)</option>
                            </select><textarea class="form-control" id="joint_4_276" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Effusion"><select class="form-control" id="joint_4_277">
                                <option value="">--select--</option>
                                <option value="+ (Present)">+ (Present)</option>
                                <option value="− (Absent)">− (Absent)</option>
                            </select><textarea class="form-control" id="joint_4_278" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Crepitus"><select class="form-control" id="joint_4_279">
                                <option value="">--select--</option>
                                <option value="+ (Present)">+ (Present)</option>
                                <option value="− (Absent)">− (Absent)</option>
                            </select><textarea class="form-control" id="joint_4_280" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Synovial thickening"><select class="form-control" id="joint_4_281">
                                <option value="">--select--</option>
                                <option value="+ (Present)">+ (Present)</option>
                                <option value="− (Absent)">− (Absent)</option>
                            </select><textarea class="form-control" id="joint_4_282" placeholder="Remarks" rows="3"></textarea></div>
                    </div>
                </div>
                <div class="fld s1"><label class="lbl">Tenderness Site</label><input class="form-control" id="joint_4_283" placeholder="e.g. Medial joint line" type="text" /></div>
                <h4 class="sub">Measurements (माप)</h4>
                <div class="row g4">
                    <div class="fld s1"><label class="lbl">Circumference (cm)</label><input class="form-control" id="joint_4_284" placeholder="" type="number" /></div>
                    <div class="fld s1"><label class="lbl">Limb length R (cm)</label><input class="form-control" id="joint_4_285" placeholder="" type="number" /></div>
                    <div class="fld s1"><label class="lbl">Limb length L (cm)</label><input class="form-control" id="joint_4_286" placeholder="" type="number" /></div>
                    <div class="fld s1"><label class="lbl">Axis / Alignment</label><input class="form-control" id="joint_4_287" placeholder="" type="text" /></div>
                </div>
                <p class="warn hidden" data-lld=""></p>
                <h4 class="sub">Range of Motion (degrees)</h4>
                <table class="grid-t table table-bordered table-sm">
                    <thead>
                        <tr>
                            <th>Movement</th>
                            <th>Active (R)</th>
                            <th>Active (L)</th>
                            <th>Passive (R)</th>
                            <th>Passive (L)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Flexion</td>
                            <td><input class="form-control" id="joint_4_288" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_289" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_290" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_291" placeholder="°" type="number" /></td>
                        </tr>
                        <tr>
                            <td>Extension</td>
                            <td><input class="form-control" id="joint_4_292" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_293" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_294" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_295" placeholder="°" type="number" /></td>
                        </tr>
                        <tr>
                            <td>Abduction</td>
                            <td><input class="form-control" id="joint_4_296" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_297" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_298" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_299" placeholder="°" type="number" /></td>
                        </tr>
                        <tr>
                            <td>Adduction</td>
                            <td><input class="form-control" id="joint_4_300" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_301" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_302" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_303" placeholder="°" type="number" /></td>
                        </tr>
                        <tr>
                            <td>Rotation (IR/ER)</td>
                            <td><input class="form-control" id="joint_4_304" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_305" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_306" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_307" placeholder="°" type="number" /></td>
                        </tr>
                    </tbody>
                </table>
                <div class="fld s1"><label class="lbl">Special Tests Details</label><textarea class="form-control" id="joint_4_308" placeholder="e.g. McMurray +ve medial" rows="2"></textarea></div>
            </div>
            <div class="jpanel hidden" data-joint="Spine (Lumbar)">
                <h4 class="sub">Inspection (निरीक्षण)</h4>
                <div class="conds" style="--n:3">
                    <div class="chead">
                        <div class="ch">Swelling (सूजन)</div>
                        <div class="ch">Deformity (विकृति)</div>
                        <div class="ch">Skin changes</div>
                    </div>
                    <div class="cbody">
                        <div data-h="Swelling (सूजन)"><select class="form-control" id="joint_4_309">
                                <option value="">--select--</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select><textarea class="form-control" id="joint_4_310" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Deformity (विकृति)"><select class="form-control" id="joint_4_311">
                                <option value="">--select--</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select><textarea class="form-control" id="joint_4_312" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Skin changes"><select class="form-control" id="joint_4_313">
                                <option value="">--select--</option>
                                <option value="None">None</option>
                                <option value="Erythema">Erythema</option>
                                <option value="Scars">Scars</option>
                                <option value="Sinus">Sinus</option>
                            </select><textarea class="form-control" id="joint_4_314" placeholder="Remarks" rows="3"></textarea></div>
                    </div>
                </div>
                <div class="row g2">
                    <div class="fld s1"><label class="lbl">Deformity Type</label><input class="form-control" id="joint_4_315" placeholder="e.g. Varus / Valgus" type="text" /></div>
                    <div class="fld s1"><label class="lbl">Attitude</label><input class="form-control" id="joint_4_316" placeholder="e.g. Flexed 15°" type="text" /></div>
                </div>
                <h4 class="sub">Palpation (स्पर्श परीक्षण)</h4>
                <div class="conds" style="--n:5">
                    <div class="chead">
                        <div class="ch">Warmth</div>
                        <div class="ch">Tenderness</div>
                        <div class="ch">Effusion</div>
                        <div class="ch">Crepitus</div>
                        <div class="ch">Synovial thickening</div>
                    </div>
                    <div class="cbody">
                        <div data-h="Warmth"><select class="form-control" id="joint_4_317">
                                <option value="">--select--</option>
                                <option value="+ (Present)">+ (Present)</option>
                                <option value="− (Absent)">− (Absent)</option>
                            </select><textarea class="form-control" id="joint_4_318" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Tenderness"><select class="form-control" id="joint_4_319">
                                <option value="">--select--</option>
                                <option value="+ (Present)">+ (Present)</option>
                                <option value="− (Absent)">− (Absent)</option>
                            </select><textarea class="form-control" id="joint_4_320" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Effusion"><select class="form-control" id="joint_4_321">
                                <option value="">--select--</option>
                                <option value="+ (Present)">+ (Present)</option>
                                <option value="− (Absent)">− (Absent)</option>
                            </select><textarea class="form-control" id="joint_4_322" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Crepitus"><select class="form-control" id="joint_4_323">
                                <option value="">--select--</option>
                                <option value="+ (Present)">+ (Present)</option>
                                <option value="− (Absent)">− (Absent)</option>
                            </select><textarea class="form-control" id="joint_4_324" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Synovial thickening"><select class="form-control" id="joint_4_325">
                                <option value="">--select--</option>
                                <option value="+ (Present)">+ (Present)</option>
                                <option value="− (Absent)">− (Absent)</option>
                            </select><textarea class="form-control" id="joint_4_326" placeholder="Remarks" rows="3"></textarea></div>
                    </div>
                </div>
                <div class="fld s1"><label class="lbl">Tenderness Site</label><input class="form-control" id="joint_4_327" placeholder="e.g. Medial joint line" type="text" /></div>
                <h4 class="sub">Measurements (माप)</h4>
                <div class="row g4">
                    <div class="fld s1"><label class="lbl">Circumference (cm)</label><input class="form-control" id="joint_4_328" placeholder="" type="number" /></div>
                    <div class="fld s1"><label class="lbl">Limb length R (cm)</label><input class="form-control" id="joint_4_329" placeholder="" type="number" /></div>
                    <div class="fld s1"><label class="lbl">Limb length L (cm)</label><input class="form-control" id="joint_4_330" placeholder="" type="number" /></div>
                    <div class="fld s1"><label class="lbl">Axis / Alignment</label><input class="form-control" id="joint_4_331" placeholder="" type="text" /></div>
                </div>
                <p class="warn hidden" data-lld=""></p>
                <h4 class="sub">Range of Motion (degrees)</h4>
                <table class="grid-t table table-bordered table-sm">
                    <thead>
                        <tr>
                            <th>Movement</th>
                            <th>Active (R)</th>
                            <th>Active (L)</th>
                            <th>Passive (R)</th>
                            <th>Passive (L)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Flexion</td>
                            <td><input class="form-control" id="joint_4_332" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_333" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_334" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_335" placeholder="°" type="number" /></td>
                        </tr>
                        <tr>
                            <td>Extension</td>
                            <td><input class="form-control" id="joint_4_336" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_337" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_338" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_339" placeholder="°" type="number" /></td>
                        </tr>
                        <tr>
                            <td>Abduction</td>
                            <td><input class="form-control" id="joint_4_340" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_341" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_342" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_343" placeholder="°" type="number" /></td>
                        </tr>
                        <tr>
                            <td>Adduction</td>
                            <td><input class="form-control" id="joint_4_344" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_345" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_346" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_347" placeholder="°" type="number" /></td>
                        </tr>
                        <tr>
                            <td>Rotation (IR/ER)</td>
                            <td><input class="form-control" id="joint_4_348" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_349" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_350" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_351" placeholder="°" type="number" /></td>
                        </tr>
                    </tbody>
                </table>
                <div class="fld s1"><label class="lbl">Special Tests Details</label><textarea class="form-control" id="joint_4_352" placeholder="e.g. McMurray +ve medial" rows="2"></textarea></div>
            </div>
            <div class="jpanel hidden" data-joint="Hand / Small joints">
                <h4 class="sub">Inspection (निरीक्षण)</h4>
                <div class="conds" style="--n:3">
                    <div class="chead">
                        <div class="ch">Swelling (सूजन)</div>
                        <div class="ch">Deformity (विकृति)</div>
                        <div class="ch">Skin changes</div>
                    </div>
                    <div class="cbody">
                        <div data-h="Swelling (सूजन)"><select class="form-control" id="joint_4_353">
                                <option value="">--select--</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select><textarea class="form-control" id="joint_4_354" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Deformity (विकृति)"><select class="form-control" id="joint_4_355">
                                <option value="">--select--</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select><textarea class="form-control" id="joint_4_356" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Skin changes"><select class="form-control" id="joint_4_357">
                                <option value="">--select--</option>
                                <option value="None">None</option>
                                <option value="Erythema">Erythema</option>
                                <option value="Scars">Scars</option>
                                <option value="Sinus">Sinus</option>
                            </select><textarea class="form-control" id="joint_4_358" placeholder="Remarks" rows="3"></textarea></div>
                    </div>
                </div>
                <div class="row g2">
                    <div class="fld s1"><label class="lbl">Deformity Type</label><input class="form-control" id="joint_4_359" placeholder="e.g. Varus / Valgus" type="text" /></div>
                    <div class="fld s1"><label class="lbl">Attitude</label><input class="form-control" id="joint_4_360" placeholder="e.g. Flexed 15°" type="text" /></div>
                </div>
                <h4 class="sub">Palpation (स्पर्श परीक्षण)</h4>
                <div class="conds" style="--n:5">
                    <div class="chead">
                        <div class="ch">Warmth</div>
                        <div class="ch">Tenderness</div>
                        <div class="ch">Effusion</div>
                        <div class="ch">Crepitus</div>
                        <div class="ch">Synovial thickening</div>
                    </div>
                    <div class="cbody">
                        <div data-h="Warmth"><select class="form-control" id="joint_4_361">
                                <option value="">--select--</option>
                                <option value="+ (Present)">+ (Present)</option>
                                <option value="− (Absent)">− (Absent)</option>
                            </select><textarea class="form-control" id="joint_4_362" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Tenderness"><select class="form-control" id="joint_4_363">
                                <option value="">--select--</option>
                                <option value="+ (Present)">+ (Present)</option>
                                <option value="− (Absent)">− (Absent)</option>
                            </select><textarea class="form-control" id="joint_4_364" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Effusion"><select class="form-control" id="joint_4_365">
                                <option value="">--select--</option>
                                <option value="+ (Present)">+ (Present)</option>
                                <option value="− (Absent)">− (Absent)</option>
                            </select><textarea class="form-control" id="joint_4_366" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Crepitus"><select class="form-control" id="joint_4_367">
                                <option value="">--select--</option>
                                <option value="+ (Present)">+ (Present)</option>
                                <option value="− (Absent)">− (Absent)</option>
                            </select><textarea class="form-control" id="joint_4_368" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Synovial thickening"><select class="form-control" id="joint_4_369">
                                <option value="">--select--</option>
                                <option value="+ (Present)">+ (Present)</option>
                                <option value="− (Absent)">− (Absent)</option>
                            </select><textarea class="form-control" id="joint_4_370" placeholder="Remarks" rows="3"></textarea></div>
                    </div>
                </div>
                <div class="fld s1"><label class="lbl">Tenderness Site</label><input class="form-control" id="joint_4_371" placeholder="e.g. Medial joint line" type="text" /></div>
                <h4 class="sub">Measurements (माप)</h4>
                <div class="row g4">
                    <div class="fld s1"><label class="lbl">Circumference (cm)</label><input class="form-control" id="joint_4_372" placeholder="" type="number" /></div>
                    <div class="fld s1"><label class="lbl">Limb length R (cm)</label><input class="form-control" id="joint_4_373" placeholder="" type="number" /></div>
                    <div class="fld s1"><label class="lbl">Limb length L (cm)</label><input class="form-control" id="joint_4_374" placeholder="" type="number" /></div>
                    <div class="fld s1"><label class="lbl">Axis / Alignment</label><input class="form-control" id="joint_4_375" placeholder="" type="text" /></div>
                </div>
                <p class="warn hidden" data-lld=""></p>
                <h4 class="sub">Range of Motion (degrees)</h4>
                <table class="grid-t table table-bordered table-sm">
                    <thead>
                        <tr>
                            <th>Movement</th>
                            <th>Active (R)</th>
                            <th>Active (L)</th>
                            <th>Passive (R)</th>
                            <th>Passive (L)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Flexion</td>
                            <td><input class="form-control" id="joint_4_376" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_377" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_378" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_379" placeholder="°" type="number" /></td>
                        </tr>
                        <tr>
                            <td>Extension</td>
                            <td><input class="form-control" id="joint_4_380" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_381" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_382" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_383" placeholder="°" type="number" /></td>
                        </tr>
                        <tr>
                            <td>Abduction</td>
                            <td><input class="form-control" id="joint_4_384" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_385" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_386" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_387" placeholder="°" type="number" /></td>
                        </tr>
                        <tr>
                            <td>Adduction</td>
                            <td><input class="form-control" id="joint_4_388" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_389" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_390" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_391" placeholder="°" type="number" /></td>
                        </tr>
                        <tr>
                            <td>Rotation (IR/ER)</td>
                            <td><input class="form-control" id="joint_4_392" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_393" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_394" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_395" placeholder="°" type="number" /></td>
                        </tr>
                    </tbody>
                </table>
                <div class="fld s1"><label class="lbl">Special Tests Details</label><textarea class="form-control" id="joint_4_396" placeholder="e.g. McMurray +ve medial" rows="2"></textarea></div>
            </div>
            <div class="jpanel hidden" data-joint="SI joint">
                <h4 class="sub">Inspection (निरीक्षण)</h4>
                <div class="conds" style="--n:3">
                    <div class="chead">
                        <div class="ch">Swelling (सूजन)</div>
                        <div class="ch">Deformity (विकृति)</div>
                        <div class="ch">Skin changes</div>
                    </div>
                    <div class="cbody">
                        <div data-h="Swelling (सूजन)"><select class="form-control" id="joint_4_397">
                                <option value="">--select--</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select><textarea class="form-control" id="joint_4_398" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Deformity (विकृति)"><select class="form-control" id="joint_4_399">
                                <option value="">--select--</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select><textarea class="form-control" id="joint_4_400" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Skin changes"><select class="form-control" id="joint_4_401">
                                <option value="">--select--</option>
                                <option value="None">None</option>
                                <option value="Erythema">Erythema</option>
                                <option value="Scars">Scars</option>
                                <option value="Sinus">Sinus</option>
                            </select><textarea class="form-control" id="joint_4_402" placeholder="Remarks" rows="3"></textarea></div>
                    </div>
                </div>
                <div class="row g2">
                    <div class="fld s1"><label class="lbl">Deformity Type</label><input class="form-control" id="joint_4_403" placeholder="e.g. Varus / Valgus" type="text" /></div>
                    <div class="fld s1"><label class="lbl">Attitude</label><input class="form-control" id="joint_4_404" placeholder="e.g. Flexed 15°" type="text" /></div>
                </div>
                <h4 class="sub">Palpation (स्पर्श परीक्षण)</h4>
                <div class="conds" style="--n:5">
                    <div class="chead">
                        <div class="ch">Warmth</div>
                        <div class="ch">Tenderness</div>
                        <div class="ch">Effusion</div>
                        <div class="ch">Crepitus</div>
                        <div class="ch">Synovial thickening</div>
                    </div>
                    <div class="cbody">
                        <div data-h="Warmth"><select class="form-control" id="joint_4_405">
                                <option value="">--select--</option>
                                <option value="+ (Present)">+ (Present)</option>
                                <option value="− (Absent)">− (Absent)</option>
                            </select><textarea class="form-control" id="joint_4_406" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Tenderness"><select class="form-control" id="joint_4_407">
                                <option value="">--select--</option>
                                <option value="+ (Present)">+ (Present)</option>
                                <option value="− (Absent)">− (Absent)</option>
                            </select><textarea class="form-control" id="joint_4_408" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Effusion"><select class="form-control" id="joint_4_409">
                                <option value="">--select--</option>
                                <option value="+ (Present)">+ (Present)</option>
                                <option value="− (Absent)">− (Absent)</option>
                            </select><textarea class="form-control" id="joint_4_410" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Crepitus"><select class="form-control" id="joint_4_411">
                                <option value="">--select--</option>
                                <option value="+ (Present)">+ (Present)</option>
                                <option value="− (Absent)">− (Absent)</option>
                            </select><textarea class="form-control" id="joint_4_412" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Synovial thickening"><select class="form-control" id="joint_4_413">
                                <option value="">--select--</option>
                                <option value="+ (Present)">+ (Present)</option>
                                <option value="− (Absent)">− (Absent)</option>
                            </select><textarea class="form-control" id="joint_4_414" placeholder="Remarks" rows="3"></textarea></div>
                    </div>
                </div>
                <div class="fld s1"><label class="lbl">Tenderness Site</label><input class="form-control" id="joint_4_415" placeholder="e.g. Medial joint line" type="text" /></div>
                <h4 class="sub">Measurements (माप)</h4>
                <div class="row g4">
                    <div class="fld s1"><label class="lbl">Circumference (cm)</label><input class="form-control" id="joint_4_416" placeholder="" type="number" /></div>
                    <div class="fld s1"><label class="lbl">Limb length R (cm)</label><input class="form-control" id="joint_4_417" placeholder="" type="number" /></div>
                    <div class="fld s1"><label class="lbl">Limb length L (cm)</label><input class="form-control" id="joint_4_418" placeholder="" type="number" /></div>
                    <div class="fld s1"><label class="lbl">Axis / Alignment</label><input class="form-control" id="joint_4_419" placeholder="" type="text" /></div>
                </div>
                <p class="warn hidden" data-lld=""></p>
                <h4 class="sub">Range of Motion (degrees)</h4>
                <table class="grid-t table table-bordered table-sm">
                    <thead>
                        <tr>
                            <th>Movement</th>
                            <th>Active (R)</th>
                            <th>Active (L)</th>
                            <th>Passive (R)</th>
                            <th>Passive (L)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Flexion</td>
                            <td><input class="form-control" id="joint_4_420" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_421" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_422" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_423" placeholder="°" type="number" /></td>
                        </tr>
                        <tr>
                            <td>Extension</td>
                            <td><input class="form-control" id="joint_4_424" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_425" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_426" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_427" placeholder="°" type="number" /></td>
                        </tr>
                        <tr>
                            <td>Abduction</td>
                            <td><input class="form-control" id="joint_4_428" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_429" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_430" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_431" placeholder="°" type="number" /></td>
                        </tr>
                        <tr>
                            <td>Adduction</td>
                            <td><input class="form-control" id="joint_4_432" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_433" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_434" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_435" placeholder="°" type="number" /></td>
                        </tr>
                        <tr>
                            <td>Rotation (IR/ER)</td>
                            <td><input class="form-control" id="joint_4_436" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_437" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_438" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_439" placeholder="°" type="number" /></td>
                        </tr>
                    </tbody>
                </table>
                <div class="fld s1"><label class="lbl">Special Tests Details</label><textarea class="form-control" id="joint_4_440" placeholder="e.g. McMurray +ve medial" rows="2"></textarea></div>
            </div>
            <div class="jpanel hidden" data-joint="Other">
                <h4 class="sub">Inspection (निरीक्षण)</h4>
                <div class="conds" style="--n:3">
                    <div class="chead">
                        <div class="ch">Swelling (सूजन)</div>
                        <div class="ch">Deformity (विकृति)</div>
                        <div class="ch">Skin changes</div>
                    </div>
                    <div class="cbody">
                        <div data-h="Swelling (सूजन)"><select class="form-control" id="joint_4_441">
                                <option value="">--select--</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select><textarea class="form-control" id="joint_4_442" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Deformity (विकृति)"><select class="form-control" id="joint_4_443">
                                <option value="">--select--</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select><textarea class="form-control" id="joint_4_444" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Skin changes"><select class="form-control" id="joint_4_445">
                                <option value="">--select--</option>
                                <option value="None">None</option>
                                <option value="Erythema">Erythema</option>
                                <option value="Scars">Scars</option>
                                <option value="Sinus">Sinus</option>
                            </select><textarea class="form-control" id="joint_4_446" placeholder="Remarks" rows="3"></textarea></div>
                    </div>
                </div>
                <div class="row g2">
                    <div class="fld s1"><label class="lbl">Deformity Type</label><input class="form-control" id="joint_4_447" placeholder="e.g. Varus / Valgus" type="text" /></div>
                    <div class="fld s1"><label class="lbl">Attitude</label><input class="form-control" id="joint_4_448" placeholder="e.g. Flexed 15°" type="text" /></div>
                </div>
                <h4 class="sub">Palpation (स्पर्श परीक्षण)</h4>
                <div class="conds" style="--n:5">
                    <div class="chead">
                        <div class="ch">Warmth</div>
                        <div class="ch">Tenderness</div>
                        <div class="ch">Effusion</div>
                        <div class="ch">Crepitus</div>
                        <div class="ch">Synovial thickening</div>
                    </div>
                    <div class="cbody">
                        <div data-h="Warmth"><select class="form-control" id="joint_4_449">
                                <option value="">--select--</option>
                                <option value="+ (Present)">+ (Present)</option>
                                <option value="− (Absent)">− (Absent)</option>
                            </select><textarea class="form-control" id="joint_4_450" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Tenderness"><select class="form-control" id="joint_4_451">
                                <option value="">--select--</option>
                                <option value="+ (Present)">+ (Present)</option>
                                <option value="− (Absent)">− (Absent)</option>
                            </select><textarea class="form-control" id="joint_4_452" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Effusion"><select class="form-control" id="joint_4_453">
                                <option value="">--select--</option>
                                <option value="+ (Present)">+ (Present)</option>
                                <option value="− (Absent)">− (Absent)</option>
                            </select><textarea class="form-control" id="joint_4_454" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Crepitus"><select class="form-control" id="joint_4_455">
                                <option value="">--select--</option>
                                <option value="+ (Present)">+ (Present)</option>
                                <option value="− (Absent)">− (Absent)</option>
                            </select><textarea class="form-control" id="joint_4_456" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Synovial thickening"><select class="form-control" id="joint_4_457">
                                <option value="">--select--</option>
                                <option value="+ (Present)">+ (Present)</option>
                                <option value="− (Absent)">− (Absent)</option>
                            </select><textarea class="form-control" id="joint_4_458" placeholder="Remarks" rows="3"></textarea></div>
                    </div>
                </div>
                <div class="fld s1"><label class="lbl">Tenderness Site</label><input class="form-control" id="joint_4_459" placeholder="e.g. Medial joint line" type="text" /></div>
                <h4 class="sub">Measurements (माप)</h4>
                <div class="row g4">
                    <div class="fld s1"><label class="lbl">Circumference (cm)</label><input class="form-control" id="joint_4_460" placeholder="" type="number" /></div>
                    <div class="fld s1"><label class="lbl">Limb length R (cm)</label><input class="form-control" id="joint_4_461" placeholder="" type="number" /></div>
                    <div class="fld s1"><label class="lbl">Limb length L (cm)</label><input class="form-control" id="joint_4_462" placeholder="" type="number" /></div>
                    <div class="fld s1"><label class="lbl">Axis / Alignment</label><input class="form-control" id="joint_4_463" placeholder="" type="text" /></div>
                </div>
                <p class="warn hidden" data-lld=""></p>
                <h4 class="sub">Range of Motion (degrees)</h4>
                <table class="grid-t table table-bordered table-sm">
                    <thead>
                        <tr>
                            <th>Movement</th>
                            <th>Active (R)</th>
                            <th>Active (L)</th>
                            <th>Passive (R)</th>
                            <th>Passive (L)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Flexion</td>
                            <td><input class="form-control" id="joint_4_464" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_465" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_466" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_467" placeholder="°" type="number" /></td>
                        </tr>
                        <tr>
                            <td>Extension</td>
                            <td><input class="form-control" id="joint_4_468" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_469" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_470" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_471" placeholder="°" type="number" /></td>
                        </tr>
                        <tr>
                            <td>Abduction</td>
                            <td><input class="form-control" id="joint_4_472" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_473" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_474" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_475" placeholder="°" type="number" /></td>
                        </tr>
                        <tr>
                            <td>Adduction</td>
                            <td><input class="form-control" id="joint_4_476" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_477" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_478" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_479" placeholder="°" type="number" /></td>
                        </tr>
                        <tr>
                            <td>Rotation (IR/ER)</td>
                            <td><input class="form-control" id="joint_4_480" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_481" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_482" placeholder="°" type="number" /></td>
                            <td><input class="form-control" id="joint_4_483" placeholder="°" type="number" /></td>
                        </tr>
                    </tbody>
                </table>
                <div class="fld s1"><label class="lbl">Special Tests Details</label><textarea class="form-control" id="joint_4_484" placeholder="e.g. McMurray +ve medial" rows="2"></textarea></div>
            </div>
            <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" id="joint_4_485" placeholder="Remarks" rows="9"></textarea></div>
        </div>
    </div>
    <div class="tab-pane fade" id="section5" role="tabpanel" data-section="Functional Assessment" data-disease-section="Functional Assessment">
        <div class="sbody">
            <div class="row g4">
                <div class="fld s1"><label class="lbl">VAS Score (from General Exam)</label><input class="form-control" id="joint_5_1" placeholder="" readonly="" type="text" /></div>
                <div class="fld s1"><label class="lbl">DAS-28 (ESR)</label><input class="form-control" id="joint_5_2" placeholder="Auto-calculated" readonly="" type="text" /><span class="ds-pill" id="ds-das-cat"></span></div>
                <div class="fld s1"><label class="lbl">WOMAC (0–96)</label><input class="form-control" id="joint_5_3" max="96" min="0" placeholder="" type="number" /></div>
                <div class="fld s1"><label class="lbl">HAQ (0–3)</label><input class="form-control" id="joint_5_4" max="3" min="0" placeholder="" step="0.125" type="number" /></div>
            </div>
            <h4 class="sub">DAS-28 Calculator</h4>
            <div class="row g2">
                <div>
                    <table class="grid-t das-t table table-bordered table-sm">
                        <thead>
                            <tr>
                                <th>Joint</th>
                                <th>R Tender</th>
                                <th>R Swollen</th>
                                <th>L Tender</th>
                                <th>L Swollen</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Shoulder</td>
                                <td><input class="das clinical-check" data-j="R-Shoulder" data-k="T" id="joint_5_5" type="checkbox" /></td>
                                <td><input class="das clinical-check" data-j="R-Shoulder" data-k="S" id="joint_5_6" type="checkbox" /></td>
                                <td><input class="das clinical-check" data-j="L-Shoulder" data-k="T" id="joint_5_7" type="checkbox" /></td>
                                <td><input class="das clinical-check" data-j="L-Shoulder" data-k="S" id="joint_5_8" type="checkbox" /></td>
                            </tr>
                            <tr>
                                <td>Elbow</td>
                                <td><input class="das clinical-check" data-j="R-Elbow" data-k="T" id="joint_5_9" type="checkbox" /></td>
                                <td><input class="das clinical-check" data-j="R-Elbow" data-k="S" id="joint_5_10" type="checkbox" /></td>
                                <td><input class="das clinical-check" data-j="L-Elbow" data-k="T" id="joint_5_11" type="checkbox" /></td>
                                <td><input class="das clinical-check" data-j="L-Elbow" data-k="S" id="joint_5_12" type="checkbox" /></td>
                            </tr>
                            <tr>
                                <td>Wrist</td>
                                <td><input class="das clinical-check" data-j="R-Wrist" data-k="T" id="joint_5_13" type="checkbox" /></td>
                                <td><input class="das clinical-check" data-j="R-Wrist" data-k="S" id="joint_5_14" type="checkbox" /></td>
                                <td><input class="das clinical-check" data-j="L-Wrist" data-k="T" id="joint_5_15" type="checkbox" /></td>
                                <td><input class="das clinical-check" data-j="L-Wrist" data-k="S" id="joint_5_16" type="checkbox" /></td>
                            </tr>
                            <tr>
                                <td>MCP 1</td>
                                <td><input class="das clinical-check" data-j="R-MCP 1" data-k="T" id="joint_5_17" type="checkbox" /></td>
                                <td><input class="das clinical-check" data-j="R-MCP 1" data-k="S" id="joint_5_18" type="checkbox" /></td>
                                <td><input class="das clinical-check" data-j="L-MCP 1" data-k="T" id="joint_5_19" type="checkbox" /></td>
                                <td><input class="das clinical-check" data-j="L-MCP 1" data-k="S" id="joint_5_20" type="checkbox" /></td>
                            </tr>
                            <tr>
                                <td>MCP 2</td>
                                <td><input class="das clinical-check" data-j="R-MCP 2" data-k="T" id="joint_5_21" type="checkbox" /></td>
                                <td><input class="das clinical-check" data-j="R-MCP 2" data-k="S" id="joint_5_22" type="checkbox" /></td>
                                <td><input class="das clinical-check" data-j="L-MCP 2" data-k="T" id="joint_5_23" type="checkbox" /></td>
                                <td><input class="das clinical-check" data-j="L-MCP 2" data-k="S" id="joint_5_24" type="checkbox" /></td>
                            </tr>
                            <tr>
                                <td>MCP 3</td>
                                <td><input class="das clinical-check" data-j="R-MCP 3" data-k="T" id="joint_5_25" type="checkbox" /></td>
                                <td><input class="das clinical-check" data-j="R-MCP 3" data-k="S" id="joint_5_26" type="checkbox" /></td>
                                <td><input class="das clinical-check" data-j="L-MCP 3" data-k="T" id="joint_5_27" type="checkbox" /></td>
                                <td><input class="das clinical-check" data-j="L-MCP 3" data-k="S" id="joint_5_28" type="checkbox" /></td>
                            </tr>
                            <tr>
                                <td>MCP 4</td>
                                <td><input class="das clinical-check" data-j="R-MCP 4" data-k="T" id="joint_5_29" type="checkbox" /></td>
                                <td><input class="das clinical-check" data-j="R-MCP 4" data-k="S" id="joint_5_30" type="checkbox" /></td>
                                <td><input class="das clinical-check" data-j="L-MCP 4" data-k="T" id="joint_5_31" type="checkbox" /></td>
                                <td><input class="das clinical-check" data-j="L-MCP 4" data-k="S" id="joint_5_32" type="checkbox" /></td>
                            </tr>
                            <tr>
                                <td>MCP 5</td>
                                <td><input class="das clinical-check" data-j="R-MCP 5" data-k="T" id="joint_5_33" type="checkbox" /></td>
                                <td><input class="das clinical-check" data-j="R-MCP 5" data-k="S" id="joint_5_34" type="checkbox" /></td>
                                <td><input class="das clinical-check" data-j="L-MCP 5" data-k="T" id="joint_5_35" type="checkbox" /></td>
                                <td><input class="das clinical-check" data-j="L-MCP 5" data-k="S" id="joint_5_36" type="checkbox" /></td>
                            </tr>
                            <tr>
                                <td>PIP 1 (IP thumb)</td>
                                <td><input class="das clinical-check" data-j="R-PIP 1 (IP thumb)" data-k="T" id="joint_5_37" type="checkbox" /></td>
                                <td><input class="das clinical-check" data-j="R-PIP 1 (IP thumb)" data-k="S" id="joint_5_38" type="checkbox" /></td>
                                <td><input class="das clinical-check" data-j="L-PIP 1 (IP thumb)" data-k="T" id="joint_5_39" type="checkbox" /></td>
                                <td><input class="das clinical-check" data-j="L-PIP 1 (IP thumb)" data-k="S" id="joint_5_40" type="checkbox" /></td>
                            </tr>
                            <tr>
                                <td>PIP 2</td>
                                <td><input class="das clinical-check" data-j="R-PIP 2" data-k="T" id="joint_5_41" type="checkbox" /></td>
                                <td><input class="das clinical-check" data-j="R-PIP 2" data-k="S" id="joint_5_42" type="checkbox" /></td>
                                <td><input class="das clinical-check" data-j="L-PIP 2" data-k="T" id="joint_5_43" type="checkbox" /></td>
                                <td><input class="das clinical-check" data-j="L-PIP 2" data-k="S" id="joint_5_44" type="checkbox" /></td>
                            </tr>
                            <tr>
                                <td>PIP 3</td>
                                <td><input class="das clinical-check" data-j="R-PIP 3" data-k="T" id="joint_5_45" type="checkbox" /></td>
                                <td><input class="das clinical-check" data-j="R-PIP 3" data-k="S" id="joint_5_46" type="checkbox" /></td>
                                <td><input class="das clinical-check" data-j="L-PIP 3" data-k="T" id="joint_5_47" type="checkbox" /></td>
                                <td><input class="das clinical-check" data-j="L-PIP 3" data-k="S" id="joint_5_48" type="checkbox" /></td>
                            </tr>
                            <tr>
                                <td>PIP 4</td>
                                <td><input class="das clinical-check" data-j="R-PIP 4" data-k="T" id="joint_5_49" type="checkbox" /></td>
                                <td><input class="das clinical-check" data-j="R-PIP 4" data-k="S" id="joint_5_50" type="checkbox" /></td>
                                <td><input class="das clinical-check" data-j="L-PIP 4" data-k="T" id="joint_5_51" type="checkbox" /></td>
                                <td><input class="das clinical-check" data-j="L-PIP 4" data-k="S" id="joint_5_52" type="checkbox" /></td>
                            </tr>
                            <tr>
                                <td>PIP 5</td>
                                <td><input class="das clinical-check" data-j="R-PIP 5" data-k="T" id="joint_5_53" type="checkbox" /></td>
                                <td><input class="das clinical-check" data-j="R-PIP 5" data-k="S" id="joint_5_54" type="checkbox" /></td>
                                <td><input class="das clinical-check" data-j="L-PIP 5" data-k="T" id="joint_5_55" type="checkbox" /></td>
                                <td><input class="das clinical-check" data-j="L-PIP 5" data-k="S" id="joint_5_56" type="checkbox" /></td>
                            </tr>
                            <tr>
                                <td>Knee</td>
                                <td><input class="das clinical-check" data-j="R-Knee" data-k="T" id="joint_5_57" type="checkbox" /></td>
                                <td><input class="das clinical-check" data-j="R-Knee" data-k="S" id="joint_5_58" type="checkbox" /></td>
                                <td><input class="das clinical-check" data-j="L-Knee" data-k="T" id="joint_5_59" type="checkbox" /></td>
                                <td><input class="das clinical-check" data-j="L-Knee" data-k="S" id="joint_5_60" type="checkbox" /></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div>
                    <div class="row g2">
                        <div class="fld s1"><label class="lbl">Tender Joint Count (TJC)</label><input class="form-control" id="joint_5_61" placeholder="0" readonly="" type="text" /></div>
                        <div class="fld s1"><label class="lbl">Swollen Joint Count (SJC)</label><input class="form-control" id="joint_5_62" placeholder="0" readonly="" type="text" /></div>
                    </div>
                    <div class="fld s1"><label class="lbl">ESR (mm/hr): from Investigations</label><input class="form-control" id="joint_5_63" placeholder="Enter ESR in Investigations" readonly="" type="text" /></div>
                    <div class="fld s1"><label class="lbl">Patient Global Assessment (0–100)</label>
                        <div class="range"><input id="joint_5_64" max="100" min="0" type="range" value="0" /><b id="ds-ptga-v">0</b>
                        </div>
                    </div>
                    <p class="hint">DAS28 = 0.56·√TJC + 0.28·√SJC + 0.70·ln(ESR) + 0.014·PtGA<br />&lt;2.6 Remission · 2.6–3.2
                        Low · 3.2–5.1 Moderate · &gt;5.1 High</p>
                </div>
            </div>
            <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" id="joint_5_65" placeholder="Remarks" rows="9"></textarea></div>
        </div>
    </div>
    <div class="tab-pane fade" id="section6" role="tabpanel" data-section="Ayurveda Assessment" data-disease-section="Ayurveda Assessment">
        <div class="sbody">
            <h4 class="sub">Prakriti &amp; Dosha Analysis</h4>
            <div class="row g4">
                <div class="fld s1"><label class="lbl">Prakriti</label><select class="form-control" id="joint_6_1">
                        <option value="">--select--</option>
                        <option value="Vata">Vata</option>
                        <option value="Pitta">Pitta</option>
                        <option value="Kapha">Kapha</option>
                        <option value="Dwi-doshaja">Dwi-doshaja</option>
                        <option value="Sannipatika">Sannipatika</option>
                    </select></div>
                <div class="fld s1"><label class="lbl">Vikriti (Vitiated)</label>
                    <div class="checks c3"><label class="chk"><input class="clinical-check" id="joint_6_2" type="checkbox" value="Vata" /> Vata</label><label class="chk"><input class="clinical-check" id="joint_6_3" type="checkbox" value="Pitta" />
                            Pitta</label><label class="chk"><input class="clinical-check" id="joint_6_4" type="checkbox" value="Kapha" /> Kapha</label>
                    </div>
                </div>
                <div class="fld s1"><label class="lbl">Agni</label><select class="form-control" id="joint_6_5">
                        <option value="">--select--</option>
                        <option value="Vishama">Vishama</option>
                        <option value="Tikshna">Tikshna</option>
                        <option value="Manda">Manda</option>
                        <option value="Sama">Sama</option>
                    </select></div>
                <div class="fld s1"><label class="lbl">Ama</label><select class="form-control" id="joint_6_6">
                        <option value="">--select--</option>
                        <option value="Ama present">Ama present</option>
                        <option value="Nirama">Nirama</option>
                    </select></div>
            </div>
            <div class="row g4">
                <div class="fld s1"><label class="lbl">Koshta</label><select class="form-control" id="joint_6_7">
                        <option value="">--select--</option>
                        <option value="Krura">Krura</option>
                        <option value="Mrudu">Mrudu</option>
                        <option value="Madhyama">Madhyama</option>
                    </select></div>
                <div class="fld s1"><label class="lbl">Roga / Rogi Bala</label><select class="form-control" id="joint_6_8">
                        <option value="">--select--</option>
                        <option value="Pravara">Pravara</option>
                        <option value="Madhyama">Madhyama</option>
                        <option value="Avara">Avara</option>
                    </select></div>
                <div class="fld s2"><label class="lbl">Srotas</label>
                    <div class="checks c3"><label class="chk"><input class="clinical-check" id="joint_6_9" type="checkbox" value="Asthivaha" /> Asthivaha</label><label class="chk"><input class="clinical-check" id="joint_6_10" type="checkbox" value="Mamsavaha" /> Mamsavaha</label><label class="chk"><input class="clinical-check" id="joint_6_11" type="checkbox" value="Majjavaha" /> Majjavaha</label></div>
                </div>
            </div>
            <div class="fld s1"><label class="lbl">Dushya (Tissues Affected)</label>
                <div class="checks c6"><label class="chk"><input class="clinical-check" id="joint_6_12" type="checkbox" value="Asthi (Bone)" /> Asthi (Bone)</label><label class="chk"><input class="clinical-check" id="joint_6_13" type="checkbox" value="Majja (Marrow)" /> Majja (Marrow)</label><label class="chk"><input class="clinical-check" id="joint_6_14" type="checkbox" value="Snayu (Ligament)" /> Snayu (Ligament)</label><label class="chk"><input class="clinical-check" id="joint_6_15" type="checkbox" value="Mamsa (Muscle)" /> Mamsa (Muscle)</label><label class="chk"><input class="clinical-check" id="joint_6_16" type="checkbox" value="Meda (Fat)" /> Meda (Fat)</label><label class="chk"><input class="clinical-check" id="joint_6_17" type="checkbox" value="Sandhi (Joint)" /> Sandhi (Joint)</label></div>
            </div>
            <div class="fld s1"><label class="lbl">Nidana (Etiology)</label>
                <div class="checks c5"><label class="chk"><input class="clinical-check" id="joint_6_18" type="checkbox" value="Vata prakopa" /> Vata prakopa</label><label class="chk"><input class="clinical-check" id="joint_6_19" type="checkbox" value="Ama dosha" /> Ama dosha</label><label class="chk"><input class="clinical-check" id="joint_6_20" type="checkbox" value="Abhighata (trauma)" /> Abhighata (trauma)</label><label class="chk"><input class="clinical-check" id="joint_6_21" type="checkbox" value="Vyayama ati (overuse)" /> Vyayama ati (overuse)</label><label class="chk"><input class="clinical-check" id="joint_6_22" type="checkbox" value="Jara (degeneration)" /> Jara (degeneration)</label></div>
            </div>
            <div class="row g3">
                <div class="fld s1"><label class="lbl">Samprapti</label><textarea class="form-control" id="joint_6_23" placeholder="" rows="2"></textarea></div>
                <div class="fld s1"><label class="lbl">Nadi Pariksha</label><textarea class="form-control" id="joint_6_24" placeholder="" rows="2"></textarea></div>
                <div class="fld s1"><label class="lbl">Jihva / Netra Pariksha</label><textarea class="form-control" id="joint_6_25" placeholder="" rows="2"></textarea></div>
            </div>
            <h4 class="sub">Sandhi Pariksha (Joint Assessment)</h4>
            <div class="row g3">
                <div class="fld s1"><label class="lbl">Sandhi Shotha</label>
                    <div class="checks c2"><label class="chk"><input class="clinical-check" id="joint_6_26" type="checkbox" value="Snigdha" /> Snigdha</label><label class="chk"><input class="clinical-check" id="joint_6_27" type="checkbox" value="Ruksha" /> Ruksha</label><label class="chk"><input class="clinical-check" id="joint_6_28" type="checkbox" value="Ushna" />
                            Ushna</label><label class="chk"><input class="clinical-check" id="joint_6_29" type="checkbox" value="Sheeta" /> Sheeta</label>
                    </div>
                </div>
                <div class="fld s1"><label class="lbl">Vedana (Pain)</label>
                    <div class="checks c3"><label class="chk"><input class="clinical-check" id="joint_6_30" type="checkbox" value="Chedana" /> Chedana</label><label class="chk"><input class="clinical-check" id="joint_6_31" type="checkbox" value="Bhedana" /> Bhedana</label><label class="chk"><input class="clinical-check" id="joint_6_32" type="checkbox" value="Daha" /> Daha</label><label class="chk"><input class="clinical-check" id="joint_6_33" type="checkbox" value="Toda" />
                            Toda</label><label class="chk"><input class="clinical-check" id="joint_6_34" type="checkbox" value="Grahi" /> Grahi</label></div>
                </div>
                <div class="fld s1"><label class="lbl">Vata Subtype</label>
                    <div class="checks c3"><label class="chk"><input class="clinical-check" id="joint_6_35" type="checkbox" value="Apana" /> Apana</label><label class="chk"><input class="clinical-check" id="joint_6_36" type="checkbox" value="Samana" /> Samana</label><label class="chk"><input class="clinical-check" id="joint_6_37" type="checkbox" value="Vyana" /> Vyana</label><label class="chk"><input class="clinical-check" id="joint_6_38" type="checkbox" value="Prana" />
                            Prana</label><label class="chk"><input class="clinical-check" id="joint_6_39" type="checkbox" value="Udana" /> Udana</label>
                    </div>
                </div>
            </div>
            <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" id="joint_6_40" placeholder="Remarks" rows="9"></textarea></div>
        </div>
    </div>
    <div class="tab-pane fade" id="section7" role="tabpanel" data-section="Investigations" data-disease-section="Investigations">
        <div class="sbody">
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
                        <td><input class="form-control" data-ds-lab="" data-ref="12–17" id="joint_7_1" placeholder="Result" step="any" type="number" /></td>
                        <td>12–17</td>
                        <td><span class="flag" data-flag=""></span></td>
                    </tr>
                    <tr>
                        <td>ESR (mm/hr)</td>
                        <td><input class="form-control" data-ds-lab="" data-ref="&lt;20" id="joint_7_2" placeholder="Result" step="any" type="number" /></td>
                        <td>&lt;20</td>
                        <td><span class="flag" data-flag=""></span></td>
                    </tr>
                    <tr>
                        <td>CRP (mg/L)</td>
                        <td><input class="form-control" data-ds-lab="" data-ref="&lt;6" id="joint_7_3" placeholder="Result" step="any" type="number" /></td>
                        <td>&lt;6</td>
                        <td><span class="flag" data-flag=""></span></td>
                    </tr>
                    <tr>
                        <td>RA Factor (IU/mL)</td>
                        <td><input class="form-control" data-ds-lab="" data-ref="&lt;14" id="joint_7_4" placeholder="Result" step="any" type="number" /></td>
                        <td>&lt;14</td>
                        <td><span class="flag" data-flag=""></span></td>
                    </tr>
                    <tr>
                        <td>Anti-CCP (U/mL)</td>
                        <td><input class="form-control" data-ds-lab="" data-ref="&lt;5" id="joint_7_5" placeholder="Result" step="any" type="number" /></td>
                        <td>&lt;5</td>
                        <td><span class="flag" data-flag=""></span></td>
                    </tr>
                    <tr>
                        <td>ANA</td>
                        <td><select class="form-control" data-ds-lab="" data-ref="Negative" id="joint_7_6">
                                <option value="">--select--</option>
                                <option value="Negative">Negative</option>
                                <option value="Positive">Positive</option>
                            </select></td>
                        <td>Negative</td>
                        <td><span class="flag" data-flag=""></span></td>
                    </tr>
                    <tr>
                        <td>S. Uric Acid (mg/dL)</td>
                        <td><input class="form-control" data-ds-lab="" data-ref="3.5–7.2" id="joint_7_7" placeholder="Result" step="any" type="number" /></td>
                        <td>3.5–7.2</td>
                        <td><span class="flag" data-flag=""></span></td>
                    </tr>
                    <tr>
                        <td>S. Calcium (mg/dL)</td>
                        <td><input class="form-control" data-ds-lab="" data-ref="8.5–10.5" id="joint_7_8" placeholder="Result" step="any" type="number" /></td>
                        <td>8.5–10.5</td>
                        <td><span class="flag" data-flag=""></span></td>
                    </tr>
                    <tr>
                        <td>S. Phosphorus (mg/dL)</td>
                        <td><input class="form-control" data-ds-lab="" data-ref="2.5–4.5" id="joint_7_9" placeholder="Result" step="any" type="number" /></td>
                        <td>2.5–4.5</td>
                        <td><span class="flag" data-flag=""></span></td>
                    </tr>
                    <tr>
                        <td>ALP (U/L)</td>
                        <td><input class="form-control" data-ds-lab="" data-ref="44–147" id="joint_7_10" placeholder="Result" step="any" type="number" /></td>
                        <td>44–147</td>
                        <td><span class="flag" data-flag=""></span></td>
                    </tr>
                    <tr>
                        <td>Vitamin D 25-OH (ng/mL)</td>
                        <td><input class="form-control" data-ds-lab="" data-ref="30–100" id="joint_7_11" placeholder="Result" step="any" type="number" /></td>
                        <td>30–100</td>
                        <td><span class="flag" data-flag=""></span></td>
                    </tr>
                    <tr>
                        <td>HLA-B27</td>
                        <td><select class="form-control" data-ds-lab="" data-ref="Negative" id="joint_7_12">
                                <option value="">--select--</option>
                                <option value="Negative">Negative</option>
                                <option value="Positive">Positive</option>
                            </select></td>
                        <td>Negative</td>
                        <td><span class="flag" data-flag=""></span></td>
                    </tr>
                </tbody>
            </table>
            <div class="row g2">
                <div class="fld s1"><label class="lbl">Imaging</label>
                    <div class="checks c3"><label class="chk"><input class="clinical-check" id="joint_7_13" type="checkbox" value="X-ray (AP/Lat)" /> X-ray (AP/Lat)</label><label class="chk"><input class="clinical-check" id="joint_7_14" type="checkbox" value="MRI Joint" /> MRI Joint</label><label class="chk"><input class="clinical-check" id="joint_7_15" type="checkbox" value="CT Scan" /> CT Scan</label><label class="chk"><input class="clinical-check" id="joint_7_16" type="checkbox" value="USG Joint" /> USG Joint</label><label class="chk"><input class="clinical-check" id="joint_7_17" type="checkbox" value="DEXA Scan" /> DEXA Scan</label><label class="chk"><input class="clinical-check" id="joint_7_18" type="checkbox" value="Bone Scan" /> Bone Scan</label></div>
                </div>
                <div class="fld s1"><label class="lbl">Joint Fluid Analysis</label>
                    <div class="checks c3"><label class="chk"><input class="clinical-check" id="joint_7_19" type="checkbox" value="Aspiration done" /> Aspiration done</label><label class="chk"><input class="clinical-check" id="joint_7_20" type="checkbox" value="Cell count" /> Cell count</label><label class="chk"><input class="clinical-check" id="joint_7_21" type="checkbox" value="Crystal analysis" /> Crystal analysis</label><label class="chk"><input class="clinical-check" id="joint_7_22" type="checkbox" value="Culture / Sensitivity" /> Culture / Sensitivity</label><label class="chk"><input class="clinical-check" id="joint_7_23" type="checkbox" value="Gram stain" /> Gram stain</label><label class="chk"><input class="clinical-check" id="joint_7_24" type="checkbox" value="Viscosity" /> Viscosity</label></div>
                </div>
            </div>
            <div class="row g3">
                <div class="fld s2"><label class="lbl">Synovial Biopsy / Other</label>
                    <div class="checks c4"><label class="chk"><input class="clinical-check" id="joint_7_25" type="checkbox" value="ANCA" /> ANCA</label><label class="chk"><input class="clinical-check" id="joint_7_26" type="checkbox" value="Complement (C3/C4)" /> Complement (C3/C4)</label><label class="chk"><input class="clinical-check" id="joint_7_27" type="checkbox" value="Synovial biopsy" /> Synovial biopsy</label><label class="chk"><input class="clinical-check" id="joint_7_28" type="checkbox" value="Others" /> Others</label></div>
                </div>
                <div class="fld s1"><label class="lbl">Others (specify)</label><input class="form-control" id="joint_7_29" placeholder="" type="text" /></div>
            </div>
            <div class="row g2">
                <div class="fld s1"><label class="lbl">Radiological Grade</label><select class="form-control" id="joint_7_30">
                        <option value="">--select--</option>
                        <option value="I">I</option>
                        <option value="II">II</option>
                        <option value="III">III</option>
                        <option value="IV">IV</option>
                    </select></div>
                <div class="fld s1"><label class="lbl">KL Grade (if OA)</label><select class="form-control" id="joint_7_31">
                        <option value="">--select--</option>
                        <option value="I">I</option>
                        <option value="II">II</option>
                        <option value="III">III</option>
                        <option value="IV">IV</option>
                    </select>
                    <p class="hint" id="ds-kl-hint"></p>
                </div>
            </div>
            <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" id="joint_7_32" placeholder="Remarks" rows="9"></textarea></div>
        </div>
    </div>
    <div class="tab-pane fade" id="section8" role="tabpanel" data-section="Diagnosis" data-disease-section="Diagnosis">
        <div class="sbody">
            <div class="row g2">
                <div class="panel">
                    <h4 class="sub">🌿 Ayurveda Diagnosis</h4>
                    <div class="fld s1"><label class="lbl">Roga (Disease)</label>
                        <div class="checks c2"><label class="chk"><input class="clinical-check" id="joint_8_1" type="checkbox" value="Sandhigata Vata" /> Sandhigata Vata</label><label class="chk"><input class="clinical-check" id="joint_8_2" type="checkbox" value="Amavata" /> Amavata</label><label class="chk"><input class="clinical-check" id="joint_8_3" type="checkbox" value="Vatarakta" /> Vatarakta</label><label class="chk"><input class="clinical-check" id="joint_8_4" type="checkbox" value="Asthigata Vata" /> Asthigata Vata</label><label class="chk"><input class="clinical-check" id="joint_8_5" type="checkbox" value="Kandara Vedana" /> Kandara Vedana</label><label class="chk"><input class="clinical-check" id="joint_8_6" type="checkbox" value="Gridhrasi" /> Gridhrasi</label><label class="chk"><input class="clinical-check" id="joint_8_7" type="checkbox" value="Katigraha" /> Katigraha</label><label class="chk"><input class="clinical-check" id="joint_8_8" type="checkbox" value="Other" /> Other</label></div>
                    </div>
                    <div class="fld s1"><label class="lbl">Roga Nidana</label><input class="form-control" id="joint_8_9" placeholder="" type="text" /></div>
                    <div class="fld s1"><label class="lbl">Upadrava</label><input class="form-control" id="joint_8_10" placeholder="" type="text" />
                    </div>
                    <div class="fld s1"><label class="lbl">Samprapti Ghataka</label><input class="form-control" id="joint_8_11" placeholder="" type="text" /></div>
                    <div class="fld s1"><label class="lbl">Chikitsa Sutra</label><textarea class="form-control" id="joint_8_12" placeholder="" rows="2"></textarea></div>
                </div>
                <div class="panel">
                    <h4 class="sub">⚖ Modern Diagnosis</h4>
                    <div class="fld s1"><label class="lbl">Provisional Diagnosis</label>
                        <div class="checks c2"><label class="chk"><input class="clinical-check" id="joint_8_13" type="checkbox" value="Osteoarthritis" /> Osteoarthritis</label><label class="chk"><input class="clinical-check" id="joint_8_14" type="checkbox" value="RA" /> RA</label><label class="chk"><input class="clinical-check" id="joint_8_15" type="checkbox" value="Gout" /> Gout</label><label class="chk"><input class="clinical-check" id="joint_8_16" type="checkbox" value="Ankylosing Spond." /> Ankylosing Spond.</label><label class="chk"><input class="clinical-check" id="joint_8_17" type="checkbox" value="Psoriatic" /> Psoriatic</label><label class="chk"><input class="clinical-check" id="joint_8_18" type="checkbox" value="Spondylosis / Disc" /> Spondylosis / Disc</label><label class="chk"><input class="clinical-check" id="joint_8_19" type="checkbox" value="Frozen shoulder" /> Frozen
                                shoulder</label><label class="chk"><input class="clinical-check" id="joint_8_20" type="checkbox" value="Other" />
                                Other</label></div>
                    </div>
                    <div class="fld s1"><label class="lbl">Etiology</label>
                        <div class="checks c2"><label class="chk"><input class="clinical-check" id="joint_8_21" type="checkbox" value="OA" /> OA</label><label class="chk"><input class="clinical-check" id="joint_8_22" type="checkbox" value="RA" />
                                RA</label><label class="chk"><input class="clinical-check" id="joint_8_23" type="checkbox" value="Gout" /> Gout</label><label class="chk"><input class="clinical-check" id="joint_8_24" type="checkbox" value="Spondyloarthropathy" />
                                Spondyloarthropathy</label><label class="chk"><input class="clinical-check" id="joint_8_25" type="checkbox" value="Infectious" /> Infectious</label><label class="chk"><input class="clinical-check" id="joint_8_26" type="checkbox" value="Traumatic" /> Traumatic</label></div>
                    </div>
                    <div class="fld s1"><label class="lbl">Differential Diagnosis</label><textarea class="form-control" id="joint_8_27" placeholder="" rows="2"></textarea></div>
                    <div class="fld s1"><label class="lbl">ICD-10 Code</label><input class="form-control" id="joint_8_28" list="ds-icd" placeholder="Type code or disease" type="text" /><datalist id="ds-icd">
                            <option value="M17.9 – Osteoarthritis of knee">
                            <option value="M16.9 – Osteoarthritis of hip">
                            <option value="M19.90 – Osteoarthritis, unspecified site">
                            <option value="M06.9 – Rheumatoid arthritis, unspecified">
                            <option value="M10.9 – Gout, unspecified">
                            <option value="M45 – Ankylosing spondylitis">
                            <option value="L40.5 – Psoriatic arthropathy">
                            <option value="M47.9 – Spondylosis, unspecified">
                            <option value="M51.1 – Lumbar disc disorder with radiculopathy">
                            <option value="M54.3 – Sciatica">
                            <option value="M75.0 – Adhesive capsulitis (frozen shoulder)">
                            <option value="M00.9 – Pyogenic arthritis">
                            <option value="M25.50 – Pain in joint">
                            </option>
                            </option>
                            </option>
                            </option>
                            </option>
                            </option>
                            </option>
                            </option>
                            </option>
                            </option>
                            </option>
                            </option>
                            </option>
                        </datalist></div>
                </div>
            </div>
            <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" id="joint_8_29" placeholder="Remarks" rows="9"></textarea></div>
        </div>
    </div>
    <div class="tab-pane fade" id="section9" role="tabpanel" data-section="Treatment Plan" data-disease-section="Treatment Plan">
        <div class="sbody">
            <div class="row g2">
                <div class="panel">
                    <h4 class="sub">🌿 Ayurveda Treatment Plan</h4>
                    <div class="fld s1"><label class="lbl">Shodhana / Shamana</label>
                        <div class="checks c2"><label class="chk"><input class="clinical-check" id="joint_9_1" type="checkbox" value="Abhyanga" /> Abhyanga</label><label class="chk"><input class="clinical-check" id="joint_9_2" type="checkbox" value="Swedana" /> Swedana</label><label class="chk"><input class="clinical-check" id="joint_9_3" type="checkbox" value="Pinda Sweda" /> Pinda Sweda</label><label class="chk"><input class="clinical-check" id="joint_9_4" type="checkbox" value="Janu Basti" /> Janu Basti</label><label class="chk"><input class="clinical-check" id="joint_9_5" type="checkbox" value="Kati Basti" /> Kati Basti</label><label class="chk"><input class="clinical-check" id="joint_9_6" type="checkbox" value="Greeva Basti" /> Greeva Basti</label><label class="chk"><input class="clinical-check" id="joint_9_7" type="checkbox" value="Sarvanga Dhara" /> Sarvanga Dhara</label><label class="chk"><input class="clinical-check" id="joint_9_8" type="checkbox" value="Patra Pinda Sweda" /> Patra Pinda Sweda</label><label class="chk"><input class="clinical-check" id="joint_9_9" type="checkbox" value="Lekhana Basti" /> Lekhana Basti</label><label class="chk"><input class="clinical-check" id="joint_9_10" type="checkbox" value="Virechana (if Amavata)" /> Virechana (if
                                Amavata)</label><label class="chk"><input class="clinical-check" id="joint_9_11" type="checkbox" value="Shamana Chikitsa" />
                                Shamana Chikitsa</label><label class="chk"><input class="clinical-check" id="joint_9_12" type="checkbox" value="Rasayana" />
                                Rasayana</label></div>
                    </div>
                    <div class="fld s1"><label class="lbl">Internal Medicine</label><textarea class="form-control" id="joint_9_13" placeholder="Medicine, dose, anupana, duration" rows="3"></textarea></div>
                    <div class="fld s1"><label class="lbl">External Applications</label><textarea class="form-control" id="joint_9_14" placeholder="" rows="2"></textarea></div>
                    <div class="fld s1"><label class="lbl">Pathya / Ahara (Diet)</label><textarea class="form-control" id="joint_9_15" placeholder="" rows="2"></textarea></div>
                    <div class="fld s1"><label class="lbl">Apathya (Avoid)</label><textarea class="form-control" id="joint_9_16" placeholder="" rows="2"></textarea></div>
                    <div class="fld s1"><label class="lbl">Vihara / Lifestyle</label><textarea class="form-control" id="joint_9_17" placeholder="" rows="2"></textarea></div>
                </div>
                <div class="panel">
                    <h4 class="sub">⚖ Modern Treatment Plan</h4>
                    <div class="fld s1"><label class="lbl">Pharmacotherapy</label><textarea class="form-control" id="joint_9_18" placeholder="Drug, dose, duration" rows="3"></textarea></div>
                    <div class="fld s1"><label class="lbl">Intervention / Procedure</label>
                        <div class="checks c2"><label class="chk"><input class="clinical-check" id="joint_9_19" type="checkbox" value="Joint aspiration" /> Joint aspiration</label><label class="chk"><input class="clinical-check" id="joint_9_20" type="checkbox" value="Intra-articular injection" /> Intra-articular
                                injection</label><label class="chk"><input class="clinical-check" id="joint_9_21" type="checkbox" value="Arthroscopy" />
                                Arthroscopy</label><label class="chk"><input class="clinical-check" id="joint_9_22" type="checkbox" value="Arthroplasty referral" /> Arthroplasty referral</label><label class="chk"><input class="clinical-check" id="joint_9_23" type="checkbox" value="Physiotherapy" /> Physiotherapy</label><label class="chk"><input class="clinical-check" id="joint_9_24" type="checkbox" value="Splinting / bracing" /> Splinting /
                                bracing</label></div>
                    </div>
                    <div class="fld s1"><label class="lbl">Physiotherapy Plan</label><textarea class="form-control" id="joint_9_25" placeholder="" rows="2"></textarea></div>
                    <div class="fld s1"><label class="lbl">Activity Modification</label><textarea class="form-control" id="joint_9_26" placeholder="" rows="2"></textarea></div>
                    <div class="fld s1"><label class="lbl">Supportive Care</label><textarea class="form-control" id="joint_9_27" placeholder="" rows="2"></textarea></div>
                    <div class="fld s1"><label class="lbl">Dietary Advice</label><textarea class="form-control" id="joint_9_28" placeholder="" rows="2"></textarea></div>
                    <div class="fld s1"><label class="lbl">Lifestyle Advice</label><textarea class="form-control" id="joint_9_29" placeholder="" rows="2"></textarea></div>
                </div>
            </div>
            <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" id="joint_9_30" placeholder="Remarks" rows="9"></textarea></div>
        </div>
    </div>
    <div class="tab-pane fade" id="section10" role="tabpanel" data-section="Advice / Follow-up" data-disease-section="Advice / Follow-up">
        <div class="sbody">
            <h4 class="sub">Red Flags → Refer (खतरे के संकेत)</h4>
            <div class="checks c3"><label class="chk"><input class="clinical-check" id="joint_10_1" type="checkbox" value="Hot swollen joint + fever (septic)" /> Hot swollen joint + fever (septic)</label><label class="chk"><input class="clinical-check" id="joint_10_2" type="checkbox" value="Trauma / Fracture" /> Trauma /
                    Fracture</label><label class="chk"><input class="clinical-check" id="joint_10_3" type="checkbox" value="Cauda equina signs" />
                    Cauda equina signs</label><label class="chk"><input class="clinical-check" id="joint_10_4" type="checkbox" value="Progressive weakness" /> Progressive weakness</label><label class="chk"><input class="clinical-check" id="joint_10_5" type="checkbox" value="Night pain + weight loss" /> Night pain + weight loss</label><label class="chk"><input class="clinical-check" data-ds-exclusive="" id="joint_10_6" type="checkbox" value="None" /> None</label></div>
            <div class="row g3">
                <div class="fld s1"><label class="lbl">Plan</label><select class="form-control" id="joint_10_7">
                        <option value="">--select--</option>
                        <option value="OPD">OPD</option>
                        <option value="IPD">IPD</option>
                        <option value="Refer">Refer</option>
                    </select></div>
                <div class="fld s1"><label class="lbl">Warning Signs Explained</label><select class="form-control" id="joint_10_8">
                        <option value="">--select--</option>
                        <option value="Yes">Yes</option>
                        <option value="No">No</option>
                    </select></div>
                <div class="fld s1"><label class="lbl">Follow-up Date</label><input class="form-control" id="joint_10_9" placeholder="" type="date" /></div>
            </div>
            <div class="row g2">
                <div class="fld s1"><label class="lbl">Diet</label><textarea class="form-control" id="joint_10_10" placeholder="" rows="2"></textarea></div>
                <div class="fld s1"><label class="lbl">Activity</label><textarea class="form-control" id="joint_10_11" placeholder="" rows="2"></textarea></div>
            </div>
            <div class="row g2">
                <div class="fld s1"><label class="lbl">Next Investigations</label><input class="form-control" id="joint_10_12" placeholder="e.g. Repeat ESR, CRP after 4 weeks" type="text" /></div>
                <div class="fld s1"><label class="lbl">Referral</label><input class="form-control" id="joint_10_13" placeholder="e.g. Orthopaedics, Rheumatology" type="text" /></div>
            </div>
            <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" id="joint_10_14" placeholder="Remarks" rows="9"></textarea></div>
        </div>
    </div>
</div><?php include __DIR__ . "/common/footer.php"; ?>