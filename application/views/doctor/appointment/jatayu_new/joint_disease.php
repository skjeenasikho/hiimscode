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
                
            </div>
            <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" id="joint_3_24" placeholder="Remarks" rows="9"></textarea></div>
        </div>
    </div>
    <div class="tab-pane fade" id="section4" role="tabpanel" data-section="Local / Joint Examination" data-disease-section="Local / Joint Examination">
        <div class="card-content row">
            <input type="hidden" id="gender" value="<?= html_escape($patient['gender']) ?>" data-progress-ignore>
            <h3 class="subsection-title col-md-12 mx-3">Pain Assessment</h3>
            <div class="form-group col-md-5"><label for="painSite">Pain Site</label><input class="form-control" id="painSite" name="painSite" placeholder="e.g. Lower back, right knee..." type="text" /></div>
            <div class="form-group col-md-7">
                <div class="pills-group"><label class="pills-group-label">Pain Scale (0–10)</label>
                    <small style="color:var(--text-secondary);font-size:12px;">Score 10 — Worst possible pain</small>
                    <div class="pills-container">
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
                        <label for="painLocationNotes" style="font-weight: 600;">Pain Location Notes</label><textarea class="form-control" id="painLocationNotes" name="painLocationNotes" placeholder="e.g. Lower back (L4-L5), right knee lateral..."></textarea>
                    </div>
                </div>
                <input id="painMarks" type="hidden" name="painMarks" value="[]" />
            </div>
        </div>
    </div>
    <div class="tab-pane fade" id="section5" role="tabpanel" data-section="Functional Assessment" data-disease-section="Functional Assessment">
        <div class="sbody">
            <div class="row g4">
                <div class="fld s1"><label class="lbl">VAS Score (from Pain Assessment)</label><input class="form-control" id="joint_5_1" placeholder="" readonly="" type="text" /></div>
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
                    <div class="fld s1"><label class="lbl">ESR (mm/hr): from Investigations</label><input class="form-control" id="joint_5_63" data-das-esr="true" placeholder="Enter ESR in Investigations" readonly="" type="text" /></div>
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
<script>
(function () {
    const section = document.getElementById('section4');
    const vas = document.getElementById('joint_5_1');
    function syncVAS() {
        const selected = section.querySelector('.pill[data-group="painScale"].selected');
        const value = selected ? selected.dataset.value : '';
        if (vas && vas.value !== value) {
            vas.value = value;
            vas.dispatchEvent(new Event('change', {bubbles:true}));
        }
        return value;
    }
    const observer = new MutationObserver(syncVAS);
    section.querySelectorAll('.pill[data-group="painScale"]').forEach(function (pill) {
        observer.observe(pill, {attributes:true, attributeFilter:['class']});
    });
    syncVAS();
    // Preserve the existing disease payload and add the shared pain data.
    const original = window.getClinicalPayload;
    if (typeof original === 'function') {
        window.getClinicalPayload = function () {
            const scale = syncVAS();
            const payload = original.apply(this, arguments);
            const markers = JSON.parse(document.getElementById('painMarks').value || '[]');
            if (!Array.isArray(markers)) throw new Error('Invalid pain mapping');
            const entry = (payload.diseaseAssessment || []).find(function (item) {
                return item.section === 'Local / Joint Examination';
            });
            if (!entry) throw new Error('Joint examination payload section missing');
            entry.fields = (entry.fields || []).filter(function (field) {
                return !['gender','painSite','painLocationNotes','painMarks','painScale'].includes(field.id);
            });
            entry.pain = {
                site: document.getElementById('painSite').value.trim(),
                scale: scale === '' ? null : Number(scale),
                locationNotes: document.getElementById('painLocationNotes').value.trim()
            };
            entry.painMapping = markers;
            return payload;
        };
    }
})();
</script>
