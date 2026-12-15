<div class="tab-pane fade" data-section="disease-specific-assessment" id="section9" role="tabpanel">
    <style>
        #section9 * {
            box-sizing: border-box
        }

        #section9 .top {
            background: #fff;
            border-bottom: 1px solid #e3e3e3;
            padding: 10px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap
        }

        #section9 .brand {
            font-weight: 700;
            font-size: 20px;
            color: #13163d
        }

        #section9 .brand small {
            color: #2e9e3e;
            font-size: 13px;
            margin-left: 4px
        }

        #section9 .pt {
            font-size: 14px;
            color: #555
        }

        #section9 .wrap {
            max-width: 1400px;
            margin: 18px auto;
            background: #fff;
            box-shadow: 0 1px 4px rgba(0, 0, 0, .12);
            padding: 0 0 20px
        }

        #section9 .viewbar {
            display: flex;
            gap: 8px;
            align-items: center;
            padding: 14px 16px;
            border-bottom: 1px solid #eee;
            flex-wrap: wrap
        }

        #section9 .vbtn {
            border: 1px solid #13163d;
            background: #fff;
            color: #13163d;
            padding: 8px 16px;
            border-radius: 4px;
            font: inherit;
            font-weight: 600;
            cursor: pointer
        }

        #section9 .vbtn.on {
            background: #13163d;
            color: #fff
        }

        #section9 .saved {
            margin-left: auto;
            font-size: 13px;
            color: #2e7d32
        }

        #section9 .alert {
            margin: 12px 16px 0;
            padding: 10px 14px;
            background: #fdecea;
            border: 1px solid #e57373;
            color: #b71c1c;
            border-radius: 4px;
            font-size: 14px
        }

        #section9 .stepnav {
            list-style: none;
            margin: 0;
            padding: 12px 16px;
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            border-bottom: 1px solid #eee
        }

        #section9 .stepnav li {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            border-radius: 4px;
            font-size: 13px;
            color: #777;
            cursor: pointer;
            border: 1px solid #e3e3e3
        }

        #section9 .stepnav li span {
            display: inline-flex;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: #e3e3e3;
            color: #555;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700
        }

        #section9 .stepnav li.cur {
            border-color: #13163d;
            color: #13163d;
            font-weight: 700
        }

        #section9 .stepnav li.cur span {
            background: #13163d;
            color: #fff
        }

        #section9 .stepnav li.done span {
            background: #2e9e3e;
            color: #fff
        }

        #section9 .stepnav li.err span {
            background: #d32f2f;
            color: #fff
        }

        #section9 .bar {
            background: #13163d;
            color: #fff;
            font-weight: 700;
            font-size: 19px;
            padding: 9px 15px;
            margin-top: 16px
        }

        #section9 .sbody {
            padding: 6px 22px 4px
        }

        #section9 .step {
            display: none
        }

        #section9 .step.cur {
            display: block
        }

        #section9 .row {
            display: grid;
            gap: 14px 22px
        }

        #section9 .g2 {
            grid-template-columns: repeat(2, 1fr)
        }

        #section9 .g3 {
            grid-template-columns: repeat(3, 1fr)
        }

        #section9 .g4 {
            grid-template-columns: repeat(4, 1fr)
        }

        #section9 .fld {
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin: 12px 0
        }

        #section9 .s2 {
            grid-column: span 2
        }

        #section9 .s3 {
            grid-column: span 3
        }

        #section9 .lbl {
            color: #7468a8;
            font-size: 18px;
            font-weight: 600
        }

        #section9 .lbl.q {
            color: #333;
            font-size: 17px
        }

        #section9 .lbl small {
            color: #888;
            font-size: 13px;
            font-weight: 500
        }

        #section9 .req {
            color: #e53935;
            margin-left: 2px
        }

        #section9 input[type=text],
        #section9 input[type=number],
        #section9 input[type=date],
        #section9 input[type=tel],
        #section9 select,
        #section9 textarea {
            width: 100%;
            font: inherit;
            font-size: 16px;
            color: #333;
            border: 1px solid #d6d6d6;
            border-radius: 4px;
            padding: 9px 18px;
            background: #fff
        }

        #section9 input[readonly] {
            background: #f7f7f7
        }

        #section9 select {
            appearance: auto;
            padding: 9px 18px
        }

        #section9 textarea {
            resize: vertical
        }

        #section9 input:focus,
        #section9 select:focus,
        #section9 textarea:focus {
            outline: none;
            border-color: #7468a8;
            box-shadow: 0 0 0 2px rgba(116, 104, 168, .15)
        }

        #section9 .invalid {
            border-color: #e53935 !important;
            background: #fff8f8 !important
        }

        #section9 .checks.invalid {
            border: 1px solid #e53935;
            border-radius: 4px;
            padding: 6px
        }

        #section9 .sub {
            color: #13163d;
            font-size: 17px;
            font-weight: 700;
            margin: 22px 0 4px;
            padding-bottom: 6px;
            border-bottom: 2px solid #e8e6f3
        }

        #section9 .checks {
            display: grid;
            gap: 6px 16px
        }

        #section9 .c1 {
            grid-template-columns: 1fr
        }

        #section9 .c2 {
            grid-template-columns: repeat(2, 1fr)
        }

        #section9 .c3 {
            grid-template-columns: repeat(3, 1fr)
        }

        #section9 .c4 {
            grid-template-columns: repeat(4, 1fr)
        }

        #section9 .c5 {
            grid-template-columns: repeat(5, 1fr)
        }

        #section9 .c6 {
            grid-template-columns: repeat(6, 1fr)
        }

        #section9 .chk {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 15px;
            padding: 5px 0;
            cursor: pointer
        }

        #section9 .chk input {
            width: 17px;
            height: 17px;
            accent-color: #13163d
        }

        #section9 .conds {
            margin: 10px 0
        }

        #section9 .chead,
        #section9 .cbody {
            display: grid;
            grid-template-columns: repeat(var(--n), 1fr);
            gap: 16px
        }

        #section9 .chead {
            border-bottom: 1px solid #ddd;
            padding: 10px 6px 10px;
            align-items: end
        }

        #section9 .ch {
            color: #7468a8;
            font-size: 17px;
            font-weight: 600
        }

        #section9 .cbody {
            padding: 8px 6px 0
        }

        #section9 .cbody>div {
            display: flex;
            flex-direction: column;
            gap: 12px
        }

        #section9 .panel {
            border: 1px solid #eee;
            border-radius: 4px;
            padding: 0 16px 8px;
            background: #fcfcfe
        }

        #section9 .grid-t {
            width: 100%;
            border-collapse: collapse;
            margin: 8px 0
        }

        #section9 .grid-t th {
            background: #f1f0f8;
            color: #13163d;
            font-size: 14px;
            padding: 8px;
            border: 1px solid #e3e3e3;
            text-align: left
        }

        #section9 .grid-t td {
            border: 1px solid #e3e3e3;
            padding: 5px 8px;
            font-size: 14px
        }

        #section9 .grid-t td input {
            padding: 6px 10px;
            font-size: 14px
        }

        #section9 .das-t td {
            text-align: center
        }

        #section9 .das-t td:first-child {
            text-align: left
        }

        #section9 .das-t input {
            width: 18px;
            height: 18px;
            accent-color: #d32f2f
        }

        #section9 .das-t input[data-k=S] {
            accent-color: #f57c00
        }

        #section9 .flag {
            font-weight: 700;
            font-size: 13px
        }

        #section9 .flag.hi {
            color: #d32f2f
        }

        #section9 .flag.lo {
            color: #ef6c00
        }

        #section9 .flag.ok {
            color: #2e7d32
        }

        #section9 .ds-pill {
            display: inline-block;
            margin-top: 6px;
            padding: 3px 10px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 700;
            background: #eee;
            color: #666
        }

        #section9 .range {
            display: flex;
            gap: 12px;
            align-items: center
        }

        #section9 .range input {
            flex: 1;
            accent-color: #13163d
        }

        #section9 .hint {
            font-size: 13px;
            color: #777;
            margin: 4px 0
        }

        #section9 .note {
            background: #f6f5fb;
            border: 1px dashed #7468a8;
            border-radius: 4px;
            padding: 10px 14px;
            font-size: 14px;
            margin: 12px 0
        }

        #section9 .warn {
            color: #ef6c00;
            font-weight: 700;
            font-size: 14px
        }

        #section9 .tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin: 10px 0
        }

        #section9 .tabs button {
            font: inherit;
            font-weight: 600;
            padding: 8px 16px;
            border: 1px solid #13163d;
            background: #fff;
            color: #13163d;
            border-radius: 4px 4px 0 0;
            cursor: pointer
        }

        #section9 .tabs button.on {
            background: #13163d;
            color: #fff
        }

        #section9 .actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 18px
        }

        #section9 .btn-next {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
            font: inherit;
            font-size: 17px;
            font-weight: 600;
            padding: 9px 22px;
            border-radius: 3px;
            cursor: pointer
        }

        #section9 .btn-next:hover {
            background: #c3e6cb
        }

        #section9 .btn-prev {
            background: #fff;
            border: 1px solid #ccc;
            color: #555;
            font: inherit;
            font-size: 17px;
            padding: 9px 22px;
            border-radius: 3px;
            cursor: pointer
        }

        #section9 .hidden {
            display: none !important
        }

        #section9 .pt-tag {
            font-size: 11px;
            background: #e8f5e9;
            color: #2e7d32;
            padding: 1px 6px;
            border-radius: 3px;
            margin-left: 6px;
            font-weight: 700
        }

        #section9 #toast {
            position: fixed;
            bottom: 24px;
            left: 50%;
            transform: translateX(-50%);
            background: #13163d;
            color: #fff;
            padding: 10px 20px;
            border-radius: 4px;
            font-size: 14px;
            opacity: 0;
            transition: opacity .2s;
            pointer-events: none;
            z-index: 50
        }

        #section9 #toast.show {
            opacity: 1
        }

        #section9 .modal {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .45);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
            z-index: 40
        }

        #section9 .modal .box {
            background: #fff;
            max-width: 760px;
            width: 100%;
            max-height: 86vh;
            overflow: auto;
            border-radius: 4px
        }

        #section9 .modal table {
            width: 100%;
            border-collapse: collapse;
            margin: 0
        }

        #section9 .modal td {
            padding: 7px 14px;
            border-bottom: 1px solid #eee;
            font-size: 14px;
            vertical-align: top
        }

        #section9 .modal td:first-child {
            color: #7468a8;
            font-weight: 600;
            white-space: nowrap
        }

        @media (max-width:900px) {

            #section9 .g3,
            #section9 .g4,
            #section9 .c4,
            #section9 .c5,
            #section9 .c6 {
                grid-template-columns: repeat(2, 1fr)
            }

            #section9 .chead {
                display: none
            }

            #section9 .cbody {
                grid-template-columns: 1fr
            }

            #section9 .cbody>div::before {
                content: attr(data-h);
                color: #7468a8;
                font-weight: 600
            }
        }

        @media (max-width:560px) {

            #section9 .g2,
            #section9 .g3,
            #section9 .g4,
            #section9 .c2,
            #section9 .c3,
            #section9 .c4,
            #section9 .c5,
            #section9 .c6 {
                grid-template-columns: 1fr
            }

            #section9 .s2,
            #section9 .s3 {
                grid-column: auto
            }
        }

        @media print {

            #section9 .viewbar,
            #section9 .stepnav,
            #section9 .actions,
            #section9 .top {
                display: none
            }

            #section9 .step {
                display: block !important
            }

            #section9 #patient-form {
                display: none !important
            }
        }

        #section9 .big-remarks {
            min-height: 220px;
            font-size: 16px;
            line-height: 1.5
        }

        #section9 .vt {
            color: #13163d;
            font-size: 17px
        }

        #section9 .vitals {
            max-width: 1400px;
            margin: 12px auto 0;
            background: #f1f0f8;
            border: 1px solid #e3e1f0;
            padding: 8px 16px;
            font-size: 14px;
            color: #444;
            display: flex;
            gap: 6px 14px;
            flex-wrap: wrap
        }

        #section9 .vitals span {
            color: #7468a8;
            font-weight: 700
        }

        #section9 .vitals b {
            color: #13163d;
            margin-left: 6px
        }

        #section9 .dpick {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-left: 24px;
            flex-wrap: wrap
        }

        #section9 .dpick label {
            color: #7468a8;
            font-weight: 700;
            font-size: 15px
        }

        #section9 .dpick select {
            width: auto;
            min-width: 240px;
            border: 2px solid #13163d;
            font-weight: 600;
            padding: 7px 14px
        }

        #section9 .tag {
            margin-left: 10px;
            background: #2e9e3e;
            color: #fff;
            font-size: 11px;
            padding: 2px 8px;
            border-radius: 3px;
            vertical-align: middle;
            letter-spacing: .5px
        }

        #section9 .stepnav li.joint {
            border-color: #2e9e3e;
            background: #f1f8f2
        }

        #section9 .stepnav li.joint span {
            background: #c8e6c9;
            color: #1b5e20
        }

        #section9 .stepnav li.joint.cur {
            border-color: #13163d
        }

        #section9 .boxed {
            border: 1px solid #d6d6d6;
            border-radius: 4px;
            padding: 6px 12px;
            background: #fff
        }

        #section9 .dyn td {
            vertical-align: middle
        }

        #section9 .dyn input,
        #section9 .dyn select {
            padding: 7px 10px;
            font-size: 14px
        }

        #section9 .rm {
            border: 1px solid #e0b4b4;
            background: #fff5f5;
            color: #c62828;
            border-radius: 3px;
            cursor: pointer;
            padding: 5px 9px;
            font: inherit
        }

        #section9 .btn-add {
            margin: 6px 0 10px;
            background: #fff;
            border: 1px dashed #13163d;
            color: #13163d;
            font: inherit;
            font-weight: 700;
            padding: 8px 16px;
            border-radius: 3px;
            cursor: pointer
        }

        #section9 .btn-add:hover {
            background: #f1f0f8
        }

        #section9 .dyn .empty td {
            color: #999;
            text-align: center;
            font-size: 14px;
            padding: 12px
        }

        #section9 .stepnav li.joint.done span {
            background: #2e9e3e;
            color: #fff
        }

        #section9 .stepnav li.joint.err span {
            background: #d32f2f;
            color: #fff
        }

        #section9 .modal td.sh {
            background: #13163d;
            color: #fff !important;
            font-weight: 700
        }

        #section9 .dims {
            display: flex;
            align-items: center;
            gap: 6px
        }

        #section9 .dims input {
            flex: 1;
            min-width: 0
        }

        #section9 .dims span {
            color: #7468a8;
            font-weight: 700
        }

        #section9 .lab-t td.lab-multi {
            display: flex;
            gap: 6px
        }

        #section9 .lab-t td.lab-multi input {
            flex: 1;
            min-width: 0
        }

        #section9 .row.g2>.panel {
            margin-top: 8px
        }

        #section9 .row {
            margin-left: 0;
            margin-right: 0;
        }

        #section9 .ds-subsection {
            display: block;
        }

        #section9 [hidden] {
            display: none !important;
        }

        #section9 .bar {
            background: #f4f7f5;
            color: #234b35;
            font-size: 16px;
            border: 1px solid #dce5df;
            border-radius: 4px;
        }

        #section9 .lbl {
            font-size: 14px;
            color: #333;
        }

        #section9 .sbody {
            padding: 8px 12px;
        }

        #section9 .ds-subsection {
            margin-bottom: 16px;
        }

        #section9 .ds-pill {
            display: inline-block;
        }

        #section9 .form-control {
            font-size: 14px;
            padding: 0 12px;
        }

        #section9 .ds-panel {
            overflow-x: auto;
        }

        #section9 .ds-stepnav {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            padding: 10px 0 16px;
        }

        #section9 .ds-stepnav button {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            white-space: normal;
            text-align: left;
        }

        #section9 .ds-stepnav .ds-number {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            width: 23px;
            height: 23px;
            background: rgba(128, 128, 128, .15);
            flex-shrink: 0;
        }
    </style>
    <div class="form-group"><label>Specific Diagnosis Proforma (विशेष रोग प्रोफार्मा):</label><select class="form-control" data-ds-select="">
            <option value="None (General only)">General</option>
            <option value="Joint Disease">Joint Disease</option>
            <option value="Liver Disease">Liver Disease</option>
            <option value="Kidney Disease">Kidney Disease</option>
            <option value="Cancer">Cancer</option>
            <option value="Skin Disease">Skin Disease</option>
        </select></div>
    <div class="ds-stepnav" data-ds-stepnav role="tablist" aria-label="Disease assessment sections" hidden></div>
    <div data-ds-general class="text-muted mb-3">Select a disease to display its assessment.</div>
    <div class="ds-panel" data-ds-panel="joint" hidden>
        <section class="ds-subsection" data-disease="joint" data-title="Chief Complaints">
            <div class="bar">Chief Complaints (मुख्य शिकायतें)<span class="tag">JOINT</span></div>
            <div class="sbody">
                <div class="fld s1"><label class="lbl">Chief Complaints</label>
                    <div class="checks c4"><label class="chk"><input type="checkbox" value="Joint pain (mono/poly)" /> Joint pain (mono/poly)</label><label class="chk"><input type="checkbox" value="Joint swelling" /> Joint swelling</label><label class="chk"><input type="checkbox" value="Morning stiffness" /> Morning stiffness</label><label class="chk"><input type="checkbox" value="Restricted movement" /> Restricted
                            movement</label><label class="chk"><input type="checkbox" value="Joint deformity" /> Joint
                            deformity</label><label class="chk"><input type="checkbox" value="Crepitus" />
                            Crepitus</label><label class="chk"><input type="checkbox" value="Instability / giving way" />
                            Instability / giving way</label><label class="chk"><input type="checkbox" value="Locking of joint" /> Locking of joint</label><label class="chk"><input type="checkbox" value="Redness / warmth" /> Redness / warmth</label><label class="chk"><input type="checkbox" value="Back pain / stiffness" /> Back pain / stiffness</label><label class="chk"><input type="checkbox" value="Muscle wasting" /> Muscle wasting</label><label class="chk"><input type="checkbox" value="Limb length discrepancy" /> Limb length discrepancy</label><label class="chk"><input type="checkbox" value="Trauma / injury" /> Trauma / injury</label><label class="chk"><input type="checkbox" value="Difficulty walking" /> Difficulty walking</label><label class="chk"><input type="checkbox" value="Numbness / tingling" /> Numbness /
                            tingling</label><label class="chk"><input type="checkbox" value="Others" /> Others</label></div>
                </div>
                <div class="fld s1"><label class="lbl">Other complaints</label><input class="form-control" placeholder="Specify other complaints" type="text" /></div>
                <div class="fld s1"><label class="lbl">Affected Joint(s)</label>
                    <div class="checks c4"><label class="chk"><input data-ds-joint-choice="" type="checkbox" value="Knee" /> Knee</label><label class="chk"><input data-ds-joint-choice="" type="checkbox" value="Hip" />
                            Hip</label><label class="chk"><input data-ds-joint-choice="" type="checkbox" value="Shoulder" />
                            Shoulder</label><label class="chk"><input data-ds-joint-choice="" type="checkbox" value="Elbow" />
                            Elbow</label><label class="chk"><input data-ds-joint-choice="" type="checkbox" value="Wrist" /> Wrist</label><label class="chk"><input data-ds-joint-choice="" type="checkbox" value="Ankle / Foot" /> Ankle / Foot</label><label class="chk"><input data-ds-joint-choice="" type="checkbox" value="Spine (Cervical)" /> Spine
                            (Cervical)</label><label class="chk"><input data-ds-joint-choice="" type="checkbox" value="Spine (Lumbar)" /> Spine
                            (Lumbar)</label><label class="chk"><input data-ds-joint-choice="" type="checkbox" value="Hand / Small joints" />
                            Hand / Small joints</label><label class="chk"><input data-ds-joint-choice="" type="checkbox" value="SI joint" /> SI
                            joint</label><label class="chk"><input data-ds-joint-choice="" type="checkbox" value="Other" /> Other</label></div>
                </div>
                <div class="row g3">
                    <div class="fld s1"><label class="lbl">Side</label><select class="form-control">
                            <option value="">--select--</option>
                            <option value="Right">Right</option>
                            <option value="Left">Left</option>
                            <option value="Both">Both</option>
                        </select></div>
                    <div class="fld s1"><label class="lbl">Pattern</label><select class="form-control">
                            <option value="">--select--</option>
                            <option value="Mono">Mono</option>
                            <option value="Oligo">Oligo</option>
                            <option value="Poly">Poly</option>
                        </select></div>
                    <div class="fld s1"><label class="lbl">Distribution</label><select class="form-control">
                            <option value="">--select--</option>
                            <option value="Symmetrical">Symmetrical</option>
                            <option value="Asymmetrical">Asymmetrical</option>
                        </select></div>
                </div>
                <div class="row g3">
                    <div class="fld s1"><label class="lbl">Duration</label><select class="form-control">
                            <option value="">--select--</option>
                            <option value="&lt; 3 months">&lt; 3 months</option>
                            <option value="3 months – 1 year">3 months – 1 year</option>
                            <option value="1 – 5 years">1 – 5 years</option>
                            <option value="&gt; 5 years">&gt; 5 years</option>
                        </select></div>
                    <div class="fld s1"><label class="lbl">Onset</label><select class="form-control">
                            <option value="">--select--</option>
                            <option value="Sudden">Sudden</option>
                            <option value="Gradual">Gradual</option>
                            <option value="Post-traumatic">Post-traumatic</option>
                        </select></div>
                    <div class="fld s1"><label class="lbl">Course</label><select class="form-control">
                            <option value="">--select--</option>
                            <option value="Progressive">Progressive</option>
                            <option value="Episodic">Episodic</option>
                            <option value="Static">Static</option>
                        </select></div>
                </div>
                <div class="fld s1"><label class="lbl">Duration &amp; Details</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                <div class="fld s1"><label class="lbl">Patient's main concern (मरीज़ की सबसे बड़ी तकलीफ़)</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" placeholder="Remarks" rows="9"></textarea></div>

            </div>
        </section>
        <section class="ds-subsection" data-disease="joint" data-title="History">
            <div class="bar">History (इतिहास)<span class="tag">JOINT</span></div>
            <div class="sbody">
                <div class="fld s1"><label class="lbl">HOPI: History of Present Illness</label><textarea class="form-control" placeholder="Onset, progression, previous treatment and response..." rows="3"></textarea></div>
                <div class="row g4">
                    <div class="fld s1"><label class="lbl">Pain Character</label>
                        <div class="checks c2"><label class="chk"><input type="checkbox" value="Aching" /> Aching</label><label class="chk"><input type="checkbox" value="Sharp" /> Sharp</label><label class="chk"><input type="checkbox" value="Burning" /> Burning</label><label class="chk"><input type="checkbox" value="Throbbing" /> Throbbing</label></div>
                    </div>
                    <div class="fld s1"><label class="lbl">Pain Nature</label>
                        <div class="checks c1"><label class="chk"><input type="checkbox" value="Mechanical (activity ↑)" /> Mechanical (activity ↑)</label><label class="chk"><input type="checkbox" value="Inflammatory (rest/night ↑)" />
                                Inflammatory (rest/night ↑)</label><label class="chk"><input type="checkbox" value="Radiating" /> Radiating</label></div>
                    </div>
                    <div class="fld s1"><label class="lbl">Aggravating</label>
                        <div class="checks c2"><label class="chk"><input type="checkbox" value="Activity / stairs" /> Activity / stairs</label><label class="chk"><input type="checkbox" value="Rest" /> Rest</label><label class="chk"><input type="checkbox" value="Night" /> Night</label><label class="chk"><input type="checkbox" value="Morning" /> Morning</label><label class="chk"><input type="checkbox" value="Weather" /> Weather</label></div>
                    </div>
                    <div class="fld s1"><label class="lbl">Morning Stiffness</label><select class="form-control">
                            <option value="">--select--</option>
                            <option value="None">None</option>
                            <option value="&lt; 30 min">&lt; 30 min</option>
                            <option value="30–60 min">30–60 min</option>
                            <option value="&gt; 1 hour">&gt; 1 hour</option>
                        </select><input class="form-control" placeholder="Minutes" type="number" /></div>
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
                        <div data-h="Family H/O RA / OA / Gout (पारिवारिक)"><select class="form-control">
                                <option value="">--select--</option>
                                <option value="None">None</option>
                                <option value="RA">RA</option>
                                <option value="OA">OA</option>
                                <option value="Gout">Gout</option>
                                <option value="Ankylosing Spondylitis">Ankylosing Spondylitis</option>
                                <option value="Yes (type unknown)">Yes (type unknown)</option>
                            </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="H/O Psoriasis (सोरायसिस)"><select class="form-control">
                                <option value="">--select--</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="H/O Urethritis / IBD / Uveitis"><select class="form-control">
                                <option value="">--select--</option>
                                <option value="None">None</option>
                                <option value="Urethritis">Urethritis</option>
                                <option value="IBD">IBD</option>
                                <option value="Uveitis">Uveitis</option>
                            </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Past Surgery / Injury (चोट / ऑपरेशन)"><select class="form-control">
                                <option value="">--select--</option>
                                <option value="None">None</option>
                                <option value="Trauma / injury">Trauma / injury</option>
                                <option value="Fracture">Fracture</option>
                                <option value="Joint replacement">Joint replacement</option>
                                <option value="Arthroscopy">Arthroscopy</option>
                                <option value="Spine surgery">Spine surgery</option>
                            </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Occupation (काम का तरीका)"><select class="form-control">
                                <option value="">--select--</option>
                                <option value="Sitting">Sitting</option>
                                <option value="Standing">Standing</option>
                                <option value="Heavy work">Heavy work</option>
                                <option value="Homemaker">Homemaker</option>
                                <option value="Retired">Retired</option>
                            </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                    </div>
                </div>
                <h4 class="sub">Drug History (दवा इतिहास)</h4>
                <div class="row g4">
                    <div class="fld s3"><label class="lbl">Drugs</label>
                        <div class="checks c4"><label class="chk"><input type="checkbox" value="NSAIDs / Painkillers" /> NSAIDs / Painkillers</label><label class="chk"><input type="checkbox" value="Steroid" /> Steroid</label><label class="chk"><input type="checkbox" value="DMARD (Methotrexate)" /> DMARD (Methotrexate)</label><label class="chk"><input type="checkbox" value="Intra-articular injection" /> Intra-articular injection</label><label class="chk"><input type="checkbox" value="Calcium / Vit D" /> Calcium / Vit D</label><label class="chk"><input type="checkbox" value="Oil / Massage" /> Oil / Massage</label><label class="chk"><input type="checkbox" value="Ayurvedic / Desi" /> Ayurvedic /
                                Desi</label><label class="chk"><input data-ds-exclusive="" type="checkbox" value="None" />
                                None</label></div>
                    </div>
                    <div class="fld s1"><label class="lbl">Duration</label><input class="form-control" placeholder="e.g. NSAIDs 6 months" type="text" /></div>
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
                        <div data-h="Diabetes (मधुमेह)"><select class="form-control">
                                <option value="">--select--</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="HTN (hypertension - उच्च रक्तचाप)"><select class="form-control">
                                <option value="">--select--</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Thyroid (थाइरोइड)"><select class="form-control">
                                <option value="">--select--</option>
                                <option value="No">No</option>
                                <option value="Hypothyroid">Hypothyroid</option>
                                <option value="Hyperthyroid">Hyperthyroid</option>
                            </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Kidney (गुर्दा)"><select class="form-control">
                                <option value="">--select--</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Obesity (मोटापा)"><select class="form-control">
                                <option value="">--select--</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                    </div>
                </div>
                <div class="fld s1"><label class="lbl">Extra-articular Features</label>
                    <div class="checks c5"><label class="chk"><input type="checkbox" value="Skin / Psoriasis" /> Skin / Psoriasis</label><label class="chk"><input type="checkbox" value="Eye" /> Eye</label><label class="chk"><input type="checkbox" value="Oral ulcer" /> Oral ulcer</label><label class="chk"><input type="checkbox" value="Fever" /> Fever</label><label class="chk"><input type="checkbox" value="Weight loss" /> Weight loss</label><label class="chk"><input type="checkbox" value="Fatigue" /> Fatigue</label><label class="chk"><input type="checkbox" value="Numbness / Weakness" /> Numbness /
                            Weakness</label><label class="chk"><input type="checkbox" value="Bladder-bowel change" /> Bladder-bowel change</label><label class="chk"><input data-ds-exclusive="" type="checkbox" value="None" /> None</label></div>
                </div>
                <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" placeholder="Remarks" rows="9"></textarea></div>

            </div>
        </section>
        <section class="ds-subsection" data-disease="joint" data-title="General Examination">
            <div class="bar">General Examination (सामान्य परीक्षण)<span class="tag">JOINT</span></div>
            <div class="sbody">
                <div class="fld s1"><label class="lbl">Findings</label>
                    <div class="checks c4"><label class="chk"><input type="checkbox" value="Pallor" /> Pallor</label><label class="chk"><input type="checkbox" value="Icterus" /> Icterus</label><label class="chk"><input type="checkbox" value="Lymphadenopathy" /> Lymphadenopathy</label><label class="chk"><input type="checkbox" value="Tophi" /> Tophi</label><label class="chk"><input type="checkbox" value="Rheumatoid nodules" /> Rheumatoid nodules</label><label class="chk"><input type="checkbox" value="Psoriatic plaques" /> Psoriatic plaques</label><label class="chk"><input type="checkbox" value="Nail changes (pitting)" /> Nail changes (pitting)</label><label class="chk"><input type="checkbox" value="Skin rash (malar/butterfly)" /> Skin rash
                            (malar/butterfly)</label><label class="chk"><input type="checkbox" value="Subcutaneous nodules" /> Subcutaneous nodules</label><label class="chk"><input type="checkbox" value="Heberden's nodes" /> Heberden's nodes</label><label class="chk"><input type="checkbox" value="Bouchard's nodes" /> Bouchard's nodes</label><label class="chk"><input type="checkbox" value="Gait abnormality" /> Gait
                            abnormality</label><label class="chk"><input type="checkbox" value="Muscle wasting" />
                            Muscle wasting</label><label class="chk"><input type="checkbox" value="Limb deformity" />
                            Limb deformity</label><label class="chk"><input type="checkbox" value="Neurological deficit" /> Neurological deficit</label><label class="chk"><input type="checkbox" value="Fever" /> Fever</label><label class="chk"><input data-ds-exclusive="" type="checkbox" value="None" /> None</label></div>
                </div>
                <div class="row g4">
                    <div class="fld s1"><label class="lbl">Mobility / Function</label><select class="form-control">
                            <option value="">--select--</option>
                            <option value="Independent">Independent</option>
                            <option value="With stick">With stick</option>
                            <option value="Assisted">Assisted</option>
                            <option value="Bedridden">Bedridden</option>
                        </select></div>
                    <div class="fld s2"><label class="lbl">Difficulty</label>
                        <div class="checks c2"><label class="chk"><input type="checkbox" value="Stairs difficult" /> Stairs difficult</label><label class="chk"><input type="checkbox" value="Squatting difficult" /> Squatting difficult</label><label class="chk"><input type="checkbox" value="Sitting cross-legged difficult" />
                                Sitting cross-legged difficult</label><label class="chk"><input data-ds-exclusive="" type="checkbox" value="None" /> None</label></div>
                    </div>
                    <div class="fld s1"><label class="lbl">Pain Scale VAS (0–10)</label><select class="form-control">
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
                <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" placeholder="Remarks" rows="9"></textarea></div>

            </div>
        </section>
        <section class="ds-subsection" data-disease="joint" data-title="Local / Joint Examination">
            <div class="bar">Local / Joint Examination (जोड़ परीक्षण)<span class="tag">JOINT</span></div>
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
                            <div data-h="Swelling (सूजन)"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Deformity (विकृति)"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Skin changes"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="None">None</option>
                                    <option value="Erythema">Erythema</option>
                                    <option value="Scars">Scars</option>
                                    <option value="Sinus">Sinus</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                        </div>
                    </div>
                    <div class="row g2">
                        <div class="fld s1"><label class="lbl">Deformity Type</label><input class="form-control" placeholder="e.g. Varus / Valgus" type="text" /></div>
                        <div class="fld s1"><label class="lbl">Attitude</label><input class="form-control" placeholder="e.g. Flexed 15°" type="text" /></div>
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
                            <div data-h="Warmth"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="+ (Present)">+ (Present)</option>
                                    <option value="− (Absent)">− (Absent)</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Tenderness"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="+ (Present)">+ (Present)</option>
                                    <option value="− (Absent)">− (Absent)</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Effusion"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="+ (Present)">+ (Present)</option>
                                    <option value="− (Absent)">− (Absent)</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Crepitus"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="+ (Present)">+ (Present)</option>
                                    <option value="− (Absent)">− (Absent)</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Synovial thickening"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="+ (Present)">+ (Present)</option>
                                    <option value="− (Absent)">− (Absent)</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                        </div>
                    </div>
                    <div class="fld s1"><label class="lbl">Tenderness Site</label><input class="form-control" placeholder="e.g. Medial joint line" type="text" /></div>
                    <h4 class="sub">Measurements (माप)</h4>
                    <div class="row g4">
                        <div class="fld s1"><label class="lbl">Circumference (cm)</label><input class="form-control" placeholder="" type="number" /></div>
                        <div class="fld s1"><label class="lbl">Limb length R (cm)</label><input class="form-control" placeholder="" type="number" /></div>
                        <div class="fld s1"><label class="lbl">Limb length L (cm)</label><input class="form-control" placeholder="" type="number" /></div>
                        <div class="fld s1"><label class="lbl">Axis / Alignment</label><input class="form-control" placeholder="" type="text" /></div>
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
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                            </tr>
                            <tr>
                                <td>Extension</td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                            </tr>
                            <tr>
                                <td>Abduction</td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                            </tr>
                            <tr>
                                <td>Adduction</td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                            </tr>
                            <tr>
                                <td>Rotation (IR/ER)</td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="fld s1"><label class="lbl">Special Tests Details</label><textarea class="form-control" placeholder="e.g. McMurray +ve medial" rows="2"></textarea></div>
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
                            <div data-h="Swelling (सूजन)"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Deformity (विकृति)"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Skin changes"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="None">None</option>
                                    <option value="Erythema">Erythema</option>
                                    <option value="Scars">Scars</option>
                                    <option value="Sinus">Sinus</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                        </div>
                    </div>
                    <div class="row g2">
                        <div class="fld s1"><label class="lbl">Deformity Type</label><input class="form-control" placeholder="e.g. Varus / Valgus" type="text" /></div>
                        <div class="fld s1"><label class="lbl">Attitude</label><input class="form-control" placeholder="e.g. Flexed 15°" type="text" /></div>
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
                            <div data-h="Warmth"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="+ (Present)">+ (Present)</option>
                                    <option value="− (Absent)">− (Absent)</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Tenderness"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="+ (Present)">+ (Present)</option>
                                    <option value="− (Absent)">− (Absent)</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Effusion"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="+ (Present)">+ (Present)</option>
                                    <option value="− (Absent)">− (Absent)</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Crepitus"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="+ (Present)">+ (Present)</option>
                                    <option value="− (Absent)">− (Absent)</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Synovial thickening"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="+ (Present)">+ (Present)</option>
                                    <option value="− (Absent)">− (Absent)</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                        </div>
                    </div>
                    <div class="fld s1"><label class="lbl">Tenderness Site</label><input class="form-control" placeholder="e.g. Medial joint line" type="text" /></div>
                    <h4 class="sub">Measurements (माप)</h4>
                    <div class="row g4">
                        <div class="fld s1"><label class="lbl">Circumference (cm)</label><input class="form-control" placeholder="" type="number" /></div>
                        <div class="fld s1"><label class="lbl">Limb length R (cm)</label><input class="form-control" placeholder="" type="number" /></div>
                        <div class="fld s1"><label class="lbl">Limb length L (cm)</label><input class="form-control" placeholder="" type="number" /></div>
                        <div class="fld s1"><label class="lbl">Axis / Alignment</label><input class="form-control" placeholder="" type="text" /></div>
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
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                            </tr>
                            <tr>
                                <td>Extension</td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                            </tr>
                            <tr>
                                <td>Abduction</td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                            </tr>
                            <tr>
                                <td>Adduction</td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                            </tr>
                            <tr>
                                <td>Rotation (IR/ER)</td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="fld s1"><label class="lbl">Special Tests Details</label><textarea class="form-control" placeholder="e.g. McMurray +ve medial" rows="2"></textarea></div>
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
                            <div data-h="Swelling (सूजन)"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Deformity (विकृति)"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Skin changes"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="None">None</option>
                                    <option value="Erythema">Erythema</option>
                                    <option value="Scars">Scars</option>
                                    <option value="Sinus">Sinus</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                        </div>
                    </div>
                    <div class="row g2">
                        <div class="fld s1"><label class="lbl">Deformity Type</label><input class="form-control" placeholder="e.g. Varus / Valgus" type="text" /></div>
                        <div class="fld s1"><label class="lbl">Attitude</label><input class="form-control" placeholder="e.g. Flexed 15°" type="text" /></div>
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
                            <div data-h="Warmth"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="+ (Present)">+ (Present)</option>
                                    <option value="− (Absent)">− (Absent)</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Tenderness"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="+ (Present)">+ (Present)</option>
                                    <option value="− (Absent)">− (Absent)</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Effusion"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="+ (Present)">+ (Present)</option>
                                    <option value="− (Absent)">− (Absent)</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Crepitus"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="+ (Present)">+ (Present)</option>
                                    <option value="− (Absent)">− (Absent)</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Synovial thickening"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="+ (Present)">+ (Present)</option>
                                    <option value="− (Absent)">− (Absent)</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                        </div>
                    </div>
                    <div class="fld s1"><label class="lbl">Tenderness Site</label><input class="form-control" placeholder="e.g. Medial joint line" type="text" /></div>
                    <h4 class="sub">Measurements (माप)</h4>
                    <div class="row g4">
                        <div class="fld s1"><label class="lbl">Circumference (cm)</label><input class="form-control" placeholder="" type="number" /></div>
                        <div class="fld s1"><label class="lbl">Limb length R (cm)</label><input class="form-control" placeholder="" type="number" /></div>
                        <div class="fld s1"><label class="lbl">Limb length L (cm)</label><input class="form-control" placeholder="" type="number" /></div>
                        <div class="fld s1"><label class="lbl">Axis / Alignment</label><input class="form-control" placeholder="" type="text" /></div>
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
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                            </tr>
                            <tr>
                                <td>Extension</td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                            </tr>
                            <tr>
                                <td>Abduction</td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                            </tr>
                            <tr>
                                <td>Adduction</td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                            </tr>
                            <tr>
                                <td>Rotation (IR/ER)</td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="fld s1"><label class="lbl">Special Tests Details</label><textarea class="form-control" placeholder="e.g. McMurray +ve medial" rows="2"></textarea></div>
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
                            <div data-h="Swelling (सूजन)"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Deformity (विकृति)"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Skin changes"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="None">None</option>
                                    <option value="Erythema">Erythema</option>
                                    <option value="Scars">Scars</option>
                                    <option value="Sinus">Sinus</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                        </div>
                    </div>
                    <div class="row g2">
                        <div class="fld s1"><label class="lbl">Deformity Type</label><input class="form-control" placeholder="e.g. Varus / Valgus" type="text" /></div>
                        <div class="fld s1"><label class="lbl">Attitude</label><input class="form-control" placeholder="e.g. Flexed 15°" type="text" /></div>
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
                            <div data-h="Warmth"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="+ (Present)">+ (Present)</option>
                                    <option value="− (Absent)">− (Absent)</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Tenderness"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="+ (Present)">+ (Present)</option>
                                    <option value="− (Absent)">− (Absent)</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Effusion"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="+ (Present)">+ (Present)</option>
                                    <option value="− (Absent)">− (Absent)</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Crepitus"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="+ (Present)">+ (Present)</option>
                                    <option value="− (Absent)">− (Absent)</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Synovial thickening"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="+ (Present)">+ (Present)</option>
                                    <option value="− (Absent)">− (Absent)</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                        </div>
                    </div>
                    <div class="fld s1"><label class="lbl">Tenderness Site</label><input class="form-control" placeholder="e.g. Medial joint line" type="text" /></div>
                    <h4 class="sub">Measurements (माप)</h4>
                    <div class="row g4">
                        <div class="fld s1"><label class="lbl">Circumference (cm)</label><input class="form-control" placeholder="" type="number" /></div>
                        <div class="fld s1"><label class="lbl">Limb length R (cm)</label><input class="form-control" placeholder="" type="number" /></div>
                        <div class="fld s1"><label class="lbl">Limb length L (cm)</label><input class="form-control" placeholder="" type="number" /></div>
                        <div class="fld s1"><label class="lbl">Axis / Alignment</label><input class="form-control" placeholder="" type="text" /></div>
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
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                            </tr>
                            <tr>
                                <td>Extension</td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                            </tr>
                            <tr>
                                <td>Abduction</td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                            </tr>
                            <tr>
                                <td>Adduction</td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                            </tr>
                            <tr>
                                <td>Rotation (IR/ER)</td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="fld s1"><label class="lbl">Special Tests Details</label><textarea class="form-control" placeholder="e.g. McMurray +ve medial" rows="2"></textarea></div>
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
                            <div data-h="Swelling (सूजन)"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Deformity (विकृति)"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Skin changes"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="None">None</option>
                                    <option value="Erythema">Erythema</option>
                                    <option value="Scars">Scars</option>
                                    <option value="Sinus">Sinus</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                        </div>
                    </div>
                    <div class="row g2">
                        <div class="fld s1"><label class="lbl">Deformity Type</label><input class="form-control" placeholder="e.g. Varus / Valgus" type="text" /></div>
                        <div class="fld s1"><label class="lbl">Attitude</label><input class="form-control" placeholder="e.g. Flexed 15°" type="text" /></div>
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
                            <div data-h="Warmth"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="+ (Present)">+ (Present)</option>
                                    <option value="− (Absent)">− (Absent)</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Tenderness"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="+ (Present)">+ (Present)</option>
                                    <option value="− (Absent)">− (Absent)</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Effusion"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="+ (Present)">+ (Present)</option>
                                    <option value="− (Absent)">− (Absent)</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Crepitus"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="+ (Present)">+ (Present)</option>
                                    <option value="− (Absent)">− (Absent)</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Synovial thickening"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="+ (Present)">+ (Present)</option>
                                    <option value="− (Absent)">− (Absent)</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                        </div>
                    </div>
                    <div class="fld s1"><label class="lbl">Tenderness Site</label><input class="form-control" placeholder="e.g. Medial joint line" type="text" /></div>
                    <h4 class="sub">Measurements (माप)</h4>
                    <div class="row g4">
                        <div class="fld s1"><label class="lbl">Circumference (cm)</label><input class="form-control" placeholder="" type="number" /></div>
                        <div class="fld s1"><label class="lbl">Limb length R (cm)</label><input class="form-control" placeholder="" type="number" /></div>
                        <div class="fld s1"><label class="lbl">Limb length L (cm)</label><input class="form-control" placeholder="" type="number" /></div>
                        <div class="fld s1"><label class="lbl">Axis / Alignment</label><input class="form-control" placeholder="" type="text" /></div>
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
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                            </tr>
                            <tr>
                                <td>Extension</td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                            </tr>
                            <tr>
                                <td>Abduction</td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                            </tr>
                            <tr>
                                <td>Adduction</td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                            </tr>
                            <tr>
                                <td>Rotation (IR/ER)</td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="fld s1"><label class="lbl">Special Tests Details</label><textarea class="form-control" placeholder="e.g. McMurray +ve medial" rows="2"></textarea></div>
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
                            <div data-h="Swelling (सूजन)"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Deformity (विकृति)"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Skin changes"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="None">None</option>
                                    <option value="Erythema">Erythema</option>
                                    <option value="Scars">Scars</option>
                                    <option value="Sinus">Sinus</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                        </div>
                    </div>
                    <div class="row g2">
                        <div class="fld s1"><label class="lbl">Deformity Type</label><input class="form-control" placeholder="e.g. Varus / Valgus" type="text" /></div>
                        <div class="fld s1"><label class="lbl">Attitude</label><input class="form-control" placeholder="e.g. Flexed 15°" type="text" /></div>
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
                            <div data-h="Warmth"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="+ (Present)">+ (Present)</option>
                                    <option value="− (Absent)">− (Absent)</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Tenderness"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="+ (Present)">+ (Present)</option>
                                    <option value="− (Absent)">− (Absent)</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Effusion"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="+ (Present)">+ (Present)</option>
                                    <option value="− (Absent)">− (Absent)</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Crepitus"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="+ (Present)">+ (Present)</option>
                                    <option value="− (Absent)">− (Absent)</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Synovial thickening"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="+ (Present)">+ (Present)</option>
                                    <option value="− (Absent)">− (Absent)</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                        </div>
                    </div>
                    <div class="fld s1"><label class="lbl">Tenderness Site</label><input class="form-control" placeholder="e.g. Medial joint line" type="text" /></div>
                    <h4 class="sub">Measurements (माप)</h4>
                    <div class="row g4">
                        <div class="fld s1"><label class="lbl">Circumference (cm)</label><input class="form-control" placeholder="" type="number" /></div>
                        <div class="fld s1"><label class="lbl">Limb length R (cm)</label><input class="form-control" placeholder="" type="number" /></div>
                        <div class="fld s1"><label class="lbl">Limb length L (cm)</label><input class="form-control" placeholder="" type="number" /></div>
                        <div class="fld s1"><label class="lbl">Axis / Alignment</label><input class="form-control" placeholder="" type="text" /></div>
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
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                            </tr>
                            <tr>
                                <td>Extension</td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                            </tr>
                            <tr>
                                <td>Abduction</td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                            </tr>
                            <tr>
                                <td>Adduction</td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                            </tr>
                            <tr>
                                <td>Rotation (IR/ER)</td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="fld s1"><label class="lbl">Special Tests Details</label><textarea class="form-control" placeholder="e.g. McMurray +ve medial" rows="2"></textarea></div>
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
                            <div data-h="Swelling (सूजन)"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Deformity (विकृति)"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Skin changes"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="None">None</option>
                                    <option value="Erythema">Erythema</option>
                                    <option value="Scars">Scars</option>
                                    <option value="Sinus">Sinus</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                        </div>
                    </div>
                    <div class="row g2">
                        <div class="fld s1"><label class="lbl">Deformity Type</label><input class="form-control" placeholder="e.g. Varus / Valgus" type="text" /></div>
                        <div class="fld s1"><label class="lbl">Attitude</label><input class="form-control" placeholder="e.g. Flexed 15°" type="text" /></div>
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
                            <div data-h="Warmth"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="+ (Present)">+ (Present)</option>
                                    <option value="− (Absent)">− (Absent)</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Tenderness"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="+ (Present)">+ (Present)</option>
                                    <option value="− (Absent)">− (Absent)</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Effusion"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="+ (Present)">+ (Present)</option>
                                    <option value="− (Absent)">− (Absent)</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Crepitus"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="+ (Present)">+ (Present)</option>
                                    <option value="− (Absent)">− (Absent)</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Synovial thickening"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="+ (Present)">+ (Present)</option>
                                    <option value="− (Absent)">− (Absent)</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                        </div>
                    </div>
                    <div class="fld s1"><label class="lbl">Tenderness Site</label><input class="form-control" placeholder="e.g. Medial joint line" type="text" /></div>
                    <h4 class="sub">Measurements (माप)</h4>
                    <div class="row g4">
                        <div class="fld s1"><label class="lbl">Circumference (cm)</label><input class="form-control" placeholder="" type="number" /></div>
                        <div class="fld s1"><label class="lbl">Limb length R (cm)</label><input class="form-control" placeholder="" type="number" /></div>
                        <div class="fld s1"><label class="lbl">Limb length L (cm)</label><input class="form-control" placeholder="" type="number" /></div>
                        <div class="fld s1"><label class="lbl">Axis / Alignment</label><input class="form-control" placeholder="" type="text" /></div>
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
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                            </tr>
                            <tr>
                                <td>Extension</td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                            </tr>
                            <tr>
                                <td>Abduction</td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                            </tr>
                            <tr>
                                <td>Adduction</td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                            </tr>
                            <tr>
                                <td>Rotation (IR/ER)</td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="fld s1"><label class="lbl">Special Tests Details</label><textarea class="form-control" placeholder="e.g. McMurray +ve medial" rows="2"></textarea></div>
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
                            <div data-h="Swelling (सूजन)"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Deformity (विकृति)"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Skin changes"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="None">None</option>
                                    <option value="Erythema">Erythema</option>
                                    <option value="Scars">Scars</option>
                                    <option value="Sinus">Sinus</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                        </div>
                    </div>
                    <div class="row g2">
                        <div class="fld s1"><label class="lbl">Deformity Type</label><input class="form-control" placeholder="e.g. Varus / Valgus" type="text" /></div>
                        <div class="fld s1"><label class="lbl">Attitude</label><input class="form-control" placeholder="e.g. Flexed 15°" type="text" /></div>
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
                            <div data-h="Warmth"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="+ (Present)">+ (Present)</option>
                                    <option value="− (Absent)">− (Absent)</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Tenderness"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="+ (Present)">+ (Present)</option>
                                    <option value="− (Absent)">− (Absent)</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Effusion"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="+ (Present)">+ (Present)</option>
                                    <option value="− (Absent)">− (Absent)</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Crepitus"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="+ (Present)">+ (Present)</option>
                                    <option value="− (Absent)">− (Absent)</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Synovial thickening"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="+ (Present)">+ (Present)</option>
                                    <option value="− (Absent)">− (Absent)</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                        </div>
                    </div>
                    <div class="fld s1"><label class="lbl">Tenderness Site</label><input class="form-control" placeholder="e.g. Medial joint line" type="text" /></div>
                    <h4 class="sub">Measurements (माप)</h4>
                    <div class="row g4">
                        <div class="fld s1"><label class="lbl">Circumference (cm)</label><input class="form-control" placeholder="" type="number" /></div>
                        <div class="fld s1"><label class="lbl">Limb length R (cm)</label><input class="form-control" placeholder="" type="number" /></div>
                        <div class="fld s1"><label class="lbl">Limb length L (cm)</label><input class="form-control" placeholder="" type="number" /></div>
                        <div class="fld s1"><label class="lbl">Axis / Alignment</label><input class="form-control" placeholder="" type="text" /></div>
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
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                            </tr>
                            <tr>
                                <td>Extension</td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                            </tr>
                            <tr>
                                <td>Abduction</td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                            </tr>
                            <tr>
                                <td>Adduction</td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                            </tr>
                            <tr>
                                <td>Rotation (IR/ER)</td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="fld s1"><label class="lbl">Special Tests Details</label><textarea class="form-control" placeholder="e.g. McMurray +ve medial" rows="2"></textarea></div>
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
                            <div data-h="Swelling (सूजन)"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Deformity (विकृति)"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Skin changes"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="None">None</option>
                                    <option value="Erythema">Erythema</option>
                                    <option value="Scars">Scars</option>
                                    <option value="Sinus">Sinus</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                        </div>
                    </div>
                    <div class="row g2">
                        <div class="fld s1"><label class="lbl">Deformity Type</label><input class="form-control" placeholder="e.g. Varus / Valgus" type="text" /></div>
                        <div class="fld s1"><label class="lbl">Attitude</label><input class="form-control" placeholder="e.g. Flexed 15°" type="text" /></div>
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
                            <div data-h="Warmth"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="+ (Present)">+ (Present)</option>
                                    <option value="− (Absent)">− (Absent)</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Tenderness"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="+ (Present)">+ (Present)</option>
                                    <option value="− (Absent)">− (Absent)</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Effusion"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="+ (Present)">+ (Present)</option>
                                    <option value="− (Absent)">− (Absent)</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Crepitus"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="+ (Present)">+ (Present)</option>
                                    <option value="− (Absent)">− (Absent)</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Synovial thickening"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="+ (Present)">+ (Present)</option>
                                    <option value="− (Absent)">− (Absent)</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                        </div>
                    </div>
                    <div class="fld s1"><label class="lbl">Tenderness Site</label><input class="form-control" placeholder="e.g. Medial joint line" type="text" /></div>
                    <h4 class="sub">Measurements (माप)</h4>
                    <div class="row g4">
                        <div class="fld s1"><label class="lbl">Circumference (cm)</label><input class="form-control" placeholder="" type="number" /></div>
                        <div class="fld s1"><label class="lbl">Limb length R (cm)</label><input class="form-control" placeholder="" type="number" /></div>
                        <div class="fld s1"><label class="lbl">Limb length L (cm)</label><input class="form-control" placeholder="" type="number" /></div>
                        <div class="fld s1"><label class="lbl">Axis / Alignment</label><input class="form-control" placeholder="" type="text" /></div>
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
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                            </tr>
                            <tr>
                                <td>Extension</td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                            </tr>
                            <tr>
                                <td>Abduction</td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                            </tr>
                            <tr>
                                <td>Adduction</td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                            </tr>
                            <tr>
                                <td>Rotation (IR/ER)</td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="fld s1"><label class="lbl">Special Tests Details</label><textarea class="form-control" placeholder="e.g. McMurray +ve medial" rows="2"></textarea></div>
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
                            <div data-h="Swelling (सूजन)"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Deformity (विकृति)"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Skin changes"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="None">None</option>
                                    <option value="Erythema">Erythema</option>
                                    <option value="Scars">Scars</option>
                                    <option value="Sinus">Sinus</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                        </div>
                    </div>
                    <div class="row g2">
                        <div class="fld s1"><label class="lbl">Deformity Type</label><input class="form-control" placeholder="e.g. Varus / Valgus" type="text" /></div>
                        <div class="fld s1"><label class="lbl">Attitude</label><input class="form-control" placeholder="e.g. Flexed 15°" type="text" /></div>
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
                            <div data-h="Warmth"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="+ (Present)">+ (Present)</option>
                                    <option value="− (Absent)">− (Absent)</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Tenderness"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="+ (Present)">+ (Present)</option>
                                    <option value="− (Absent)">− (Absent)</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Effusion"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="+ (Present)">+ (Present)</option>
                                    <option value="− (Absent)">− (Absent)</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Crepitus"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="+ (Present)">+ (Present)</option>
                                    <option value="− (Absent)">− (Absent)</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Synovial thickening"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="+ (Present)">+ (Present)</option>
                                    <option value="− (Absent)">− (Absent)</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                        </div>
                    </div>
                    <div class="fld s1"><label class="lbl">Tenderness Site</label><input class="form-control" placeholder="e.g. Medial joint line" type="text" /></div>
                    <h4 class="sub">Measurements (माप)</h4>
                    <div class="row g4">
                        <div class="fld s1"><label class="lbl">Circumference (cm)</label><input class="form-control" placeholder="" type="number" /></div>
                        <div class="fld s1"><label class="lbl">Limb length R (cm)</label><input class="form-control" placeholder="" type="number" /></div>
                        <div class="fld s1"><label class="lbl">Limb length L (cm)</label><input class="form-control" placeholder="" type="number" /></div>
                        <div class="fld s1"><label class="lbl">Axis / Alignment</label><input class="form-control" placeholder="" type="text" /></div>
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
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                            </tr>
                            <tr>
                                <td>Extension</td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                            </tr>
                            <tr>
                                <td>Abduction</td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                            </tr>
                            <tr>
                                <td>Adduction</td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                            </tr>
                            <tr>
                                <td>Rotation (IR/ER)</td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="fld s1"><label class="lbl">Special Tests Details</label><textarea class="form-control" placeholder="e.g. McMurray +ve medial" rows="2"></textarea></div>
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
                            <div data-h="Swelling (सूजन)"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Deformity (विकृति)"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Skin changes"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="None">None</option>
                                    <option value="Erythema">Erythema</option>
                                    <option value="Scars">Scars</option>
                                    <option value="Sinus">Sinus</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                        </div>
                    </div>
                    <div class="row g2">
                        <div class="fld s1"><label class="lbl">Deformity Type</label><input class="form-control" placeholder="e.g. Varus / Valgus" type="text" /></div>
                        <div class="fld s1"><label class="lbl">Attitude</label><input class="form-control" placeholder="e.g. Flexed 15°" type="text" /></div>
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
                            <div data-h="Warmth"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="+ (Present)">+ (Present)</option>
                                    <option value="− (Absent)">− (Absent)</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Tenderness"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="+ (Present)">+ (Present)</option>
                                    <option value="− (Absent)">− (Absent)</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Effusion"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="+ (Present)">+ (Present)</option>
                                    <option value="− (Absent)">− (Absent)</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Crepitus"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="+ (Present)">+ (Present)</option>
                                    <option value="− (Absent)">− (Absent)</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                            <div data-h="Synovial thickening"><select class="form-control">
                                    <option value="">--select--</option>
                                    <option value="+ (Present)">+ (Present)</option>
                                    <option value="− (Absent)">− (Absent)</option>
                                </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                        </div>
                    </div>
                    <div class="fld s1"><label class="lbl">Tenderness Site</label><input class="form-control" placeholder="e.g. Medial joint line" type="text" /></div>
                    <h4 class="sub">Measurements (माप)</h4>
                    <div class="row g4">
                        <div class="fld s1"><label class="lbl">Circumference (cm)</label><input class="form-control" placeholder="" type="number" /></div>
                        <div class="fld s1"><label class="lbl">Limb length R (cm)</label><input class="form-control" placeholder="" type="number" /></div>
                        <div class="fld s1"><label class="lbl">Limb length L (cm)</label><input class="form-control" placeholder="" type="number" /></div>
                        <div class="fld s1"><label class="lbl">Axis / Alignment</label><input class="form-control" placeholder="" type="text" /></div>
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
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                            </tr>
                            <tr>
                                <td>Extension</td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                            </tr>
                            <tr>
                                <td>Abduction</td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                            </tr>
                            <tr>
                                <td>Adduction</td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                            </tr>
                            <tr>
                                <td>Rotation (IR/ER)</td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                                <td><input class="form-control" placeholder="°" type="number" /></td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="fld s1"><label class="lbl">Special Tests Details</label><textarea class="form-control" placeholder="e.g. McMurray +ve medial" rows="2"></textarea></div>
                </div>
                <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" placeholder="Remarks" rows="9"></textarea></div>

            </div>
        </section>
        <section class="ds-subsection" data-disease="joint" data-title="Functional Assessment">
            <div class="bar">Functional Assessment (कार्यात्मक मूल्यांकन)<span class="tag">JOINT</span></div>
            <div class="sbody">
                <div class="row g4">
                    <div class="fld s1"><label class="lbl">VAS Score (from General Exam)</label><input class="form-control" placeholder="" readonly="" type="text" /></div>
                    <div class="fld s1"><label class="lbl">DAS-28 (ESR)</label><input class="form-control" placeholder="Auto-calculated" readonly="" type="text" /><span class="ds-pill" id="ds-das-cat"></span></div>
                    <div class="fld s1"><label class="lbl">WOMAC (0–96)</label><input class="form-control" max="96" min="0" placeholder="" type="number" /></div>
                    <div class="fld s1"><label class="lbl">HAQ (0–3)</label><input class="form-control" max="3" min="0" placeholder="" step="0.125" type="number" /></div>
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
                                    <td><input class="das" data-j="R-Shoulder" data-k="T" type="checkbox" /></td>
                                    <td><input class="das" data-j="R-Shoulder" data-k="S" type="checkbox" /></td>
                                    <td><input class="das" data-j="L-Shoulder" data-k="T" type="checkbox" /></td>
                                    <td><input class="das" data-j="L-Shoulder" data-k="S" type="checkbox" /></td>
                                </tr>
                                <tr>
                                    <td>Elbow</td>
                                    <td><input class="das" data-j="R-Elbow" data-k="T" type="checkbox" /></td>
                                    <td><input class="das" data-j="R-Elbow" data-k="S" type="checkbox" /></td>
                                    <td><input class="das" data-j="L-Elbow" data-k="T" type="checkbox" /></td>
                                    <td><input class="das" data-j="L-Elbow" data-k="S" type="checkbox" /></td>
                                </tr>
                                <tr>
                                    <td>Wrist</td>
                                    <td><input class="das" data-j="R-Wrist" data-k="T" type="checkbox" /></td>
                                    <td><input class="das" data-j="R-Wrist" data-k="S" type="checkbox" /></td>
                                    <td><input class="das" data-j="L-Wrist" data-k="T" type="checkbox" /></td>
                                    <td><input class="das" data-j="L-Wrist" data-k="S" type="checkbox" /></td>
                                </tr>
                                <tr>
                                    <td>MCP 1</td>
                                    <td><input class="das" data-j="R-MCP 1" data-k="T" type="checkbox" /></td>
                                    <td><input class="das" data-j="R-MCP 1" data-k="S" type="checkbox" /></td>
                                    <td><input class="das" data-j="L-MCP 1" data-k="T" type="checkbox" /></td>
                                    <td><input class="das" data-j="L-MCP 1" data-k="S" type="checkbox" /></td>
                                </tr>
                                <tr>
                                    <td>MCP 2</td>
                                    <td><input class="das" data-j="R-MCP 2" data-k="T" type="checkbox" /></td>
                                    <td><input class="das" data-j="R-MCP 2" data-k="S" type="checkbox" /></td>
                                    <td><input class="das" data-j="L-MCP 2" data-k="T" type="checkbox" /></td>
                                    <td><input class="das" data-j="L-MCP 2" data-k="S" type="checkbox" /></td>
                                </tr>
                                <tr>
                                    <td>MCP 3</td>
                                    <td><input class="das" data-j="R-MCP 3" data-k="T" type="checkbox" /></td>
                                    <td><input class="das" data-j="R-MCP 3" data-k="S" type="checkbox" /></td>
                                    <td><input class="das" data-j="L-MCP 3" data-k="T" type="checkbox" /></td>
                                    <td><input class="das" data-j="L-MCP 3" data-k="S" type="checkbox" /></td>
                                </tr>
                                <tr>
                                    <td>MCP 4</td>
                                    <td><input class="das" data-j="R-MCP 4" data-k="T" type="checkbox" /></td>
                                    <td><input class="das" data-j="R-MCP 4" data-k="S" type="checkbox" /></td>
                                    <td><input class="das" data-j="L-MCP 4" data-k="T" type="checkbox" /></td>
                                    <td><input class="das" data-j="L-MCP 4" data-k="S" type="checkbox" /></td>
                                </tr>
                                <tr>
                                    <td>MCP 5</td>
                                    <td><input class="das" data-j="R-MCP 5" data-k="T" type="checkbox" /></td>
                                    <td><input class="das" data-j="R-MCP 5" data-k="S" type="checkbox" /></td>
                                    <td><input class="das" data-j="L-MCP 5" data-k="T" type="checkbox" /></td>
                                    <td><input class="das" data-j="L-MCP 5" data-k="S" type="checkbox" /></td>
                                </tr>
                                <tr>
                                    <td>PIP 1 (IP thumb)</td>
                                    <td><input class="das" data-j="R-PIP 1 (IP thumb)" data-k="T" type="checkbox" /></td>
                                    <td><input class="das" data-j="R-PIP 1 (IP thumb)" data-k="S" type="checkbox" /></td>
                                    <td><input class="das" data-j="L-PIP 1 (IP thumb)" data-k="T" type="checkbox" /></td>
                                    <td><input class="das" data-j="L-PIP 1 (IP thumb)" data-k="S" type="checkbox" /></td>
                                </tr>
                                <tr>
                                    <td>PIP 2</td>
                                    <td><input class="das" data-j="R-PIP 2" data-k="T" type="checkbox" /></td>
                                    <td><input class="das" data-j="R-PIP 2" data-k="S" type="checkbox" /></td>
                                    <td><input class="das" data-j="L-PIP 2" data-k="T" type="checkbox" /></td>
                                    <td><input class="das" data-j="L-PIP 2" data-k="S" type="checkbox" /></td>
                                </tr>
                                <tr>
                                    <td>PIP 3</td>
                                    <td><input class="das" data-j="R-PIP 3" data-k="T" type="checkbox" /></td>
                                    <td><input class="das" data-j="R-PIP 3" data-k="S" type="checkbox" /></td>
                                    <td><input class="das" data-j="L-PIP 3" data-k="T" type="checkbox" /></td>
                                    <td><input class="das" data-j="L-PIP 3" data-k="S" type="checkbox" /></td>
                                </tr>
                                <tr>
                                    <td>PIP 4</td>
                                    <td><input class="das" data-j="R-PIP 4" data-k="T" type="checkbox" /></td>
                                    <td><input class="das" data-j="R-PIP 4" data-k="S" type="checkbox" /></td>
                                    <td><input class="das" data-j="L-PIP 4" data-k="T" type="checkbox" /></td>
                                    <td><input class="das" data-j="L-PIP 4" data-k="S" type="checkbox" /></td>
                                </tr>
                                <tr>
                                    <td>PIP 5</td>
                                    <td><input class="das" data-j="R-PIP 5" data-k="T" type="checkbox" /></td>
                                    <td><input class="das" data-j="R-PIP 5" data-k="S" type="checkbox" /></td>
                                    <td><input class="das" data-j="L-PIP 5" data-k="T" type="checkbox" /></td>
                                    <td><input class="das" data-j="L-PIP 5" data-k="S" type="checkbox" /></td>
                                </tr>
                                <tr>
                                    <td>Knee</td>
                                    <td><input class="das" data-j="R-Knee" data-k="T" type="checkbox" /></td>
                                    <td><input class="das" data-j="R-Knee" data-k="S" type="checkbox" /></td>
                                    <td><input class="das" data-j="L-Knee" data-k="T" type="checkbox" /></td>
                                    <td><input class="das" data-j="L-Knee" data-k="S" type="checkbox" /></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div>
                        <div class="row g2">
                            <div class="fld s1"><label class="lbl">Tender Joint Count (TJC)</label><input class="form-control" placeholder="0" readonly="" type="text" /></div>
                            <div class="fld s1"><label class="lbl">Swollen Joint Count (SJC)</label><input class="form-control" placeholder="0" readonly="" type="text" /></div>
                        </div>
                        <div class="fld s1"><label class="lbl">ESR (mm/hr): from Investigations</label><input class="form-control" placeholder="Enter ESR in Investigations" readonly="" type="text" /></div>
                        <div class="fld s1"><label class="lbl">Patient Global Assessment (0–100)</label>
                            <div class="range"><input max="100" min="0" type="range" value="0" /><b id="ds-ptga-v">0</b>
                            </div>
                        </div>
                        <p class="hint">DAS28 = 0.56·√TJC + 0.28·√SJC + 0.70·ln(ESR) + 0.014·PtGA<br />&lt;2.6 Remission · 2.6–3.2
                            Low · 3.2–5.1 Moderate · &gt;5.1 High</p>
                    </div>
                </div>
                <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" placeholder="Remarks" rows="9"></textarea></div>

            </div>
        </section>
        <section class="ds-subsection" data-disease="joint" data-title="Ayurveda Assessment">
            <div class="bar">Ayurveda Assessment (आयुर्वेद परीक्षण - Sandhi / Asthi / Snayu Vikara)<span class="tag">JOINT</span></div>
            <div class="sbody">
                <h4 class="sub">Prakriti &amp; Dosha Analysis</h4>
                <div class="row g4">
                    <div class="fld s1"><label class="lbl">Prakriti</label><select class="form-control">
                            <option value="">--select--</option>
                            <option value="Vata">Vata</option>
                            <option value="Pitta">Pitta</option>
                            <option value="Kapha">Kapha</option>
                            <option value="Dwi-doshaja">Dwi-doshaja</option>
                            <option value="Sannipatika">Sannipatika</option>
                        </select></div>
                    <div class="fld s1"><label class="lbl">Vikriti (Vitiated)</label>
                        <div class="checks c3"><label class="chk"><input type="checkbox" value="Vata" /> Vata</label><label class="chk"><input type="checkbox" value="Pitta" />
                                Pitta</label><label class="chk"><input type="checkbox" value="Kapha" /> Kapha</label>
                        </div>
                    </div>
                    <div class="fld s1"><label class="lbl">Agni</label><select class="form-control">
                            <option value="">--select--</option>
                            <option value="Vishama">Vishama</option>
                            <option value="Tikshna">Tikshna</option>
                            <option value="Manda">Manda</option>
                            <option value="Sama">Sama</option>
                        </select></div>
                    <div class="fld s1"><label class="lbl">Ama</label><select class="form-control">
                            <option value="">--select--</option>
                            <option value="Ama present">Ama present</option>
                            <option value="Nirama">Nirama</option>
                        </select></div>
                </div>
                <div class="row g4">
                    <div class="fld s1"><label class="lbl">Koshta</label><select class="form-control">
                            <option value="">--select--</option>
                            <option value="Krura">Krura</option>
                            <option value="Mrudu">Mrudu</option>
                            <option value="Madhyama">Madhyama</option>
                        </select></div>
                    <div class="fld s1"><label class="lbl">Roga / Rogi Bala</label><select class="form-control">
                            <option value="">--select--</option>
                            <option value="Pravara">Pravara</option>
                            <option value="Madhyama">Madhyama</option>
                            <option value="Avara">Avara</option>
                        </select></div>
                    <div class="fld s2"><label class="lbl">Srotas</label>
                        <div class="checks c3"><label class="chk"><input type="checkbox" value="Asthivaha" /> Asthivaha</label><label class="chk"><input type="checkbox" value="Mamsavaha" /> Mamsavaha</label><label class="chk"><input type="checkbox" value="Majjavaha" /> Majjavaha</label></div>
                    </div>
                </div>
                <div class="fld s1"><label class="lbl">Dushya (Tissues Affected)</label>
                    <div class="checks c6"><label class="chk"><input type="checkbox" value="Asthi (Bone)" /> Asthi (Bone)</label><label class="chk"><input type="checkbox" value="Majja (Marrow)" /> Majja (Marrow)</label><label class="chk"><input type="checkbox" value="Snayu (Ligament)" /> Snayu (Ligament)</label><label class="chk"><input type="checkbox" value="Mamsa (Muscle)" /> Mamsa (Muscle)</label><label class="chk"><input type="checkbox" value="Meda (Fat)" /> Meda (Fat)</label><label class="chk"><input type="checkbox" value="Sandhi (Joint)" /> Sandhi (Joint)</label></div>
                </div>
                <div class="fld s1"><label class="lbl">Nidana (Etiology)</label>
                    <div class="checks c5"><label class="chk"><input type="checkbox" value="Vata prakopa" /> Vata prakopa</label><label class="chk"><input type="checkbox" value="Ama dosha" /> Ama dosha</label><label class="chk"><input type="checkbox" value="Abhighata (trauma)" /> Abhighata (trauma)</label><label class="chk"><input type="checkbox" value="Vyayama ati (overuse)" /> Vyayama ati (overuse)</label><label class="chk"><input type="checkbox" value="Jara (degeneration)" /> Jara (degeneration)</label></div>
                </div>
                <div class="row g3">
                    <div class="fld s1"><label class="lbl">Samprapti</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                    <div class="fld s1"><label class="lbl">Nadi Pariksha</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                    <div class="fld s1"><label class="lbl">Jihva / Netra Pariksha</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                </div>
                <h4 class="sub">Sandhi Pariksha (Joint Assessment)</h4>
                <div class="row g3">
                    <div class="fld s1"><label class="lbl">Sandhi Shotha</label>
                        <div class="checks c2"><label class="chk"><input type="checkbox" value="Snigdha" /> Snigdha</label><label class="chk"><input type="checkbox" value="Ruksha" /> Ruksha</label><label class="chk"><input type="checkbox" value="Ushna" />
                                Ushna</label><label class="chk"><input type="checkbox" value="Sheeta" /> Sheeta</label>
                        </div>
                    </div>
                    <div class="fld s1"><label class="lbl">Vedana (Pain)</label>
                        <div class="checks c3"><label class="chk"><input type="checkbox" value="Chedana" /> Chedana</label><label class="chk"><input type="checkbox" value="Bhedana" /> Bhedana</label><label class="chk"><input type="checkbox" value="Daha" /> Daha</label><label class="chk"><input type="checkbox" value="Toda" />
                                Toda</label><label class="chk"><input type="checkbox" value="Grahi" /> Grahi</label></div>
                    </div>
                    <div class="fld s1"><label class="lbl">Vata Subtype</label>
                        <div class="checks c3"><label class="chk"><input type="checkbox" value="Apana" /> Apana</label><label class="chk"><input type="checkbox" value="Samana" /> Samana</label><label class="chk"><input type="checkbox" value="Vyana" /> Vyana</label><label class="chk"><input type="checkbox" value="Prana" />
                                Prana</label><label class="chk"><input type="checkbox" value="Udana" /> Udana</label>
                        </div>
                    </div>
                </div>
                <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" placeholder="Remarks" rows="9"></textarea></div>

            </div>
        </section>
        <section class="ds-subsection" data-disease="joint" data-title="Investigations">
            <div class="bar">Investigations (जाँच)<span class="tag">JOINT</span></div>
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
                            <td><input class="form-control" data-ds-lab="" data-ref="12–17" placeholder="Result" step="any" type="number" /></td>
                            <td>12–17</td>
                            <td><span class="flag" data-flag=""></span></td>
                        </tr>
                        <tr>
                            <td>ESR (mm/hr)</td>
                            <td><input class="form-control" data-ds-lab="" data-ref="&lt;20" placeholder="Result" step="any" type="number" /></td>
                            <td>&lt;20</td>
                            <td><span class="flag" data-flag=""></span></td>
                        </tr>
                        <tr>
                            <td>CRP (mg/L)</td>
                            <td><input class="form-control" data-ds-lab="" data-ref="&lt;6" placeholder="Result" step="any" type="number" /></td>
                            <td>&lt;6</td>
                            <td><span class="flag" data-flag=""></span></td>
                        </tr>
                        <tr>
                            <td>RA Factor (IU/mL)</td>
                            <td><input class="form-control" data-ds-lab="" data-ref="&lt;14" placeholder="Result" step="any" type="number" /></td>
                            <td>&lt;14</td>
                            <td><span class="flag" data-flag=""></span></td>
                        </tr>
                        <tr>
                            <td>Anti-CCP (U/mL)</td>
                            <td><input class="form-control" data-ds-lab="" data-ref="&lt;5" placeholder="Result" step="any" type="number" /></td>
                            <td>&lt;5</td>
                            <td><span class="flag" data-flag=""></span></td>
                        </tr>
                        <tr>
                            <td>ANA</td>
                            <td><select class="form-control" data-ds-lab="" data-ref="Negative">
                                    <option value="">--select--</option>
                                    <option value="Negative">Negative</option>
                                    <option value="Positive">Positive</option>
                                </select></td>
                            <td>Negative</td>
                            <td><span class="flag" data-flag=""></span></td>
                        </tr>
                        <tr>
                            <td>S. Uric Acid (mg/dL)</td>
                            <td><input class="form-control" data-ds-lab="" data-ref="3.5–7.2" placeholder="Result" step="any" type="number" /></td>
                            <td>3.5–7.2</td>
                            <td><span class="flag" data-flag=""></span></td>
                        </tr>
                        <tr>
                            <td>S. Calcium (mg/dL)</td>
                            <td><input class="form-control" data-ds-lab="" data-ref="8.5–10.5" placeholder="Result" step="any" type="number" /></td>
                            <td>8.5–10.5</td>
                            <td><span class="flag" data-flag=""></span></td>
                        </tr>
                        <tr>
                            <td>S. Phosphorus (mg/dL)</td>
                            <td><input class="form-control" data-ds-lab="" data-ref="2.5–4.5" placeholder="Result" step="any" type="number" /></td>
                            <td>2.5–4.5</td>
                            <td><span class="flag" data-flag=""></span></td>
                        </tr>
                        <tr>
                            <td>ALP (U/L)</td>
                            <td><input class="form-control" data-ds-lab="" data-ref="44–147" placeholder="Result" step="any" type="number" /></td>
                            <td>44–147</td>
                            <td><span class="flag" data-flag=""></span></td>
                        </tr>
                        <tr>
                            <td>Vitamin D 25-OH (ng/mL)</td>
                            <td><input class="form-control" data-ds-lab="" data-ref="30–100" placeholder="Result" step="any" type="number" /></td>
                            <td>30–100</td>
                            <td><span class="flag" data-flag=""></span></td>
                        </tr>
                        <tr>
                            <td>HLA-B27</td>
                            <td><select class="form-control" data-ds-lab="" data-ref="Negative">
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
                        <div class="checks c3"><label class="chk"><input type="checkbox" value="X-ray (AP/Lat)" /> X-ray (AP/Lat)</label><label class="chk"><input type="checkbox" value="MRI Joint" /> MRI Joint</label><label class="chk"><input type="checkbox" value="CT Scan" /> CT Scan</label><label class="chk"><input type="checkbox" value="USG Joint" /> USG Joint</label><label class="chk"><input type="checkbox" value="DEXA Scan" /> DEXA Scan</label><label class="chk"><input type="checkbox" value="Bone Scan" /> Bone Scan</label></div>
                    </div>
                    <div class="fld s1"><label class="lbl">Joint Fluid Analysis</label>
                        <div class="checks c3"><label class="chk"><input type="checkbox" value="Aspiration done" /> Aspiration done</label><label class="chk"><input type="checkbox" value="Cell count" /> Cell count</label><label class="chk"><input type="checkbox" value="Crystal analysis" /> Crystal analysis</label><label class="chk"><input type="checkbox" value="Culture / Sensitivity" /> Culture / Sensitivity</label><label class="chk"><input type="checkbox" value="Gram stain" /> Gram stain</label><label class="chk"><input type="checkbox" value="Viscosity" /> Viscosity</label></div>
                    </div>
                </div>
                <div class="row g3">
                    <div class="fld s2"><label class="lbl">Synovial Biopsy / Other</label>
                        <div class="checks c4"><label class="chk"><input type="checkbox" value="ANCA" /> ANCA</label><label class="chk"><input type="checkbox" value="Complement (C3/C4)" /> Complement (C3/C4)</label><label class="chk"><input type="checkbox" value="Synovial biopsy" /> Synovial biopsy</label><label class="chk"><input type="checkbox" value="Others" /> Others</label></div>
                    </div>
                    <div class="fld s1"><label class="lbl">Others (specify)</label><input class="form-control" placeholder="" type="text" /></div>
                </div>
                <div class="row g2">
                    <div class="fld s1"><label class="lbl">Radiological Grade</label><select class="form-control">
                            <option value="">--select--</option>
                            <option value="I">I</option>
                            <option value="II">II</option>
                            <option value="III">III</option>
                            <option value="IV">IV</option>
                        </select></div>
                    <div class="fld s1"><label class="lbl">KL Grade (if OA)</label><select class="form-control">
                            <option value="">--select--</option>
                            <option value="I">I</option>
                            <option value="II">II</option>
                            <option value="III">III</option>
                            <option value="IV">IV</option>
                        </select>
                        <p class="hint" id="ds-kl-hint"></p>
                    </div>
                </div>
                <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" placeholder="Remarks" rows="9"></textarea></div>

            </div>
        </section>
        <section class="ds-subsection" data-disease="joint" data-title="Diagnosis">
            <div class="bar">Diagnosis (निदान)<span class="tag">JOINT</span></div>
            <div class="sbody">
                <div class="row g2">
                    <div class="panel">
                        <h4 class="sub">🌿 Ayurveda Diagnosis</h4>
                        <div class="fld s1"><label class="lbl">Roga (Disease)</label>
                            <div class="checks c2"><label class="chk"><input type="checkbox" value="Sandhigata Vata" /> Sandhigata Vata</label><label class="chk"><input type="checkbox" value="Amavata" /> Amavata</label><label class="chk"><input type="checkbox" value="Vatarakta" /> Vatarakta</label><label class="chk"><input type="checkbox" value="Asthigata Vata" /> Asthigata Vata</label><label class="chk"><input type="checkbox" value="Kandara Vedana" /> Kandara Vedana</label><label class="chk"><input type="checkbox" value="Gridhrasi" /> Gridhrasi</label><label class="chk"><input type="checkbox" value="Katigraha" /> Katigraha</label><label class="chk"><input type="checkbox" value="Other" /> Other</label></div>
                        </div>
                        <div class="fld s1"><label class="lbl">Roga Nidana</label><input class="form-control" placeholder="" type="text" /></div>
                        <div class="fld s1"><label class="lbl">Upadrava</label><input class="form-control" placeholder="" type="text" />
                        </div>
                        <div class="fld s1"><label class="lbl">Samprapti Ghataka</label><input class="form-control" placeholder="" type="text" /></div>
                        <div class="fld s1"><label class="lbl">Chikitsa Sutra</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                    </div>
                    <div class="panel">
                        <h4 class="sub">⚖ Modern Diagnosis</h4>
                        <div class="fld s1"><label class="lbl">Provisional Diagnosis</label>
                            <div class="checks c2"><label class="chk"><input type="checkbox" value="Osteoarthritis" /> Osteoarthritis</label><label class="chk"><input type="checkbox" value="RA" /> RA</label><label class="chk"><input type="checkbox" value="Gout" /> Gout</label><label class="chk"><input type="checkbox" value="Ankylosing Spond." /> Ankylosing Spond.</label><label class="chk"><input type="checkbox" value="Psoriatic" /> Psoriatic</label><label class="chk"><input type="checkbox" value="Spondylosis / Disc" /> Spondylosis / Disc</label><label class="chk"><input type="checkbox" value="Frozen shoulder" /> Frozen
                                    shoulder</label><label class="chk"><input type="checkbox" value="Other" />
                                    Other</label></div>
                        </div>
                        <div class="fld s1"><label class="lbl">Etiology</label>
                            <div class="checks c2"><label class="chk"><input type="checkbox" value="OA" /> OA</label><label class="chk"><input type="checkbox" value="RA" />
                                    RA</label><label class="chk"><input type="checkbox" value="Gout" /> Gout</label><label class="chk"><input type="checkbox" value="Spondyloarthropathy" />
                                    Spondyloarthropathy</label><label class="chk"><input type="checkbox" value="Infectious" /> Infectious</label><label class="chk"><input type="checkbox" value="Traumatic" /> Traumatic</label></div>
                        </div>
                        <div class="fld s1"><label class="lbl">Differential Diagnosis</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                        <div class="fld s1"><label class="lbl">ICD-10 Code</label><input class="form-control" list="ds-icd" placeholder="Type code or disease" type="text" /><datalist id="ds-icd">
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
                <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" placeholder="Remarks" rows="9"></textarea></div>

            </div>
        </section>
        <section class="ds-subsection" data-disease="joint" data-title="Treatment Plan">
            <div class="bar">Treatment Plan (चिकित्सा योजना)<span class="tag">JOINT</span></div>
            <div class="sbody">
                <div class="row g2">
                    <div class="panel">
                        <h4 class="sub">🌿 Ayurveda Treatment Plan</h4>
                        <div class="fld s1"><label class="lbl">Shodhana / Shamana</label>
                            <div class="checks c2"><label class="chk"><input type="checkbox" value="Abhyanga" /> Abhyanga</label><label class="chk"><input type="checkbox" value="Swedana" /> Swedana</label><label class="chk"><input type="checkbox" value="Pinda Sweda" /> Pinda Sweda</label><label class="chk"><input type="checkbox" value="Janu Basti" /> Janu Basti</label><label class="chk"><input type="checkbox" value="Kati Basti" /> Kati Basti</label><label class="chk"><input type="checkbox" value="Greeva Basti" /> Greeva Basti</label><label class="chk"><input type="checkbox" value="Sarvanga Dhara" /> Sarvanga Dhara</label><label class="chk"><input type="checkbox" value="Patra Pinda Sweda" /> Patra Pinda Sweda</label><label class="chk"><input type="checkbox" value="Lekhana Basti" /> Lekhana Basti</label><label class="chk"><input type="checkbox" value="Virechana (if Amavata)" /> Virechana (if
                                    Amavata)</label><label class="chk"><input type="checkbox" value="Shamana Chikitsa" />
                                    Shamana Chikitsa</label><label class="chk"><input type="checkbox" value="Rasayana" />
                                    Rasayana</label></div>
                        </div>
                        <div class="fld s1"><label class="lbl">Internal Medicine</label><textarea class="form-control" placeholder="Medicine, dose, anupana, duration" rows="3"></textarea></div>
                        <div class="fld s1"><label class="lbl">External Applications</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                        <div class="fld s1"><label class="lbl">Pathya / Ahara (Diet)</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                        <div class="fld s1"><label class="lbl">Apathya (Avoid)</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                        <div class="fld s1"><label class="lbl">Vihara / Lifestyle</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                    </div>
                    <div class="panel">
                        <h4 class="sub">⚖ Modern Treatment Plan</h4>
                        <div class="fld s1"><label class="lbl">Pharmacotherapy</label><textarea class="form-control" placeholder="Drug, dose, duration" rows="3"></textarea></div>
                        <div class="fld s1"><label class="lbl">Intervention / Procedure</label>
                            <div class="checks c2"><label class="chk"><input type="checkbox" value="Joint aspiration" /> Joint aspiration</label><label class="chk"><input type="checkbox" value="Intra-articular injection" /> Intra-articular
                                    injection</label><label class="chk"><input type="checkbox" value="Arthroscopy" />
                                    Arthroscopy</label><label class="chk"><input type="checkbox" value="Arthroplasty referral" /> Arthroplasty referral</label><label class="chk"><input type="checkbox" value="Physiotherapy" /> Physiotherapy</label><label class="chk"><input type="checkbox" value="Splinting / bracing" /> Splinting /
                                    bracing</label></div>
                        </div>
                        <div class="fld s1"><label class="lbl">Physiotherapy Plan</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                        <div class="fld s1"><label class="lbl">Activity Modification</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                        <div class="fld s1"><label class="lbl">Supportive Care</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                        <div class="fld s1"><label class="lbl">Dietary Advice</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                        <div class="fld s1"><label class="lbl">Lifestyle Advice</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                    </div>
                </div>
                <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" placeholder="Remarks" rows="9"></textarea></div>

            </div>
        </section>
        <section class="ds-subsection" data-disease="joint" data-title="Advice / Follow-up">
            <div class="bar">Advice / Follow-up (सलाह / फ़ॉलो-अप)<span class="tag">JOINT</span></div>
            <div class="sbody">
                <h4 class="sub">Red Flags → Refer (खतरे के संकेत)</h4>
                <div class="checks c3"><label class="chk"><input type="checkbox" value="Hot swollen joint + fever (septic)" /> Hot swollen joint + fever (septic)</label><label class="chk"><input type="checkbox" value="Trauma / Fracture" /> Trauma /
                        Fracture</label><label class="chk"><input type="checkbox" value="Cauda equina signs" />
                        Cauda equina signs</label><label class="chk"><input type="checkbox" value="Progressive weakness" /> Progressive weakness</label><label class="chk"><input type="checkbox" value="Night pain + weight loss" /> Night pain + weight loss</label><label class="chk"><input data-ds-exclusive="" type="checkbox" value="None" /> None</label></div>
                <div class="row g3">
                    <div class="fld s1"><label class="lbl">Plan</label><select class="form-control">
                            <option value="">--select--</option>
                            <option value="OPD">OPD</option>
                            <option value="IPD">IPD</option>
                            <option value="Refer">Refer</option>
                        </select></div>
                    <div class="fld s1"><label class="lbl">Warning Signs Explained</label><select class="form-control">
                            <option value="">--select--</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select></div>
                    <div class="fld s1"><label class="lbl">Follow-up Date</label><input class="form-control" placeholder="" type="date" /></div>
                </div>
                <div class="row g2">
                    <div class="fld s1"><label class="lbl">Diet</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                    <div class="fld s1"><label class="lbl">Activity</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                </div>
                <div class="row g2">
                    <div class="fld s1"><label class="lbl">Next Investigations</label><input class="form-control" placeholder="e.g. Repeat ESR, CRP after 4 weeks" type="text" /></div>
                    <div class="fld s1"><label class="lbl">Referral</label><input class="form-control" placeholder="e.g. Orthopaedics, Rheumatology" type="text" /></div>
                </div>
                <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" placeholder="Remarks" rows="9"></textarea></div>

            </div>
        </section>
    </div>
    <div class="ds-panel" data-ds-panel="liver" hidden>
        <section class="ds-subsection" data-disease="liver" data-title="Chief Complaints">
            <div class="bar">Chief Complaints (मुख्य शिकायतें)<span class="tag">LIVER</span></div>
            <div class="sbody">
                <div class="fld s1"><label class="lbl">Chief Complaints</label>
                    <div class="checks c4"><label class="chk"><input type="checkbox" value="Jaundice" /> Jaundice</label><label class="chk"><input type="checkbox" value="Abdominal distension" /> Abdominal distension</label><label class="chk"><input type="checkbox" value="Right hypochondrial pain" /> Right hypochondrial pain</label><label class="chk"><input type="checkbox" value="Loss of appetite" /> Loss of appetite</label><label class="chk"><input type="checkbox" value="Nausea / Vomiting" /> Nausea /
                            Vomiting</label><label class="chk"><input type="checkbox" value="Fatigue / Weakness" />
                            Fatigue / Weakness</label><label class="chk"><input type="checkbox" value="Dark urine" />
                            Dark urine</label><label class="chk"><input type="checkbox" value="Pale / clay stools" />
                            Pale / clay stools</label><label class="chk"><input type="checkbox" value="Pruritus (itching)" /> Pruritus (itching)</label><label class="chk"><input type="checkbox" value="Pedal edema" /> Pedal edema</label><label class="chk"><input type="checkbox" value="Hematemesis / Melena" /> Hematemesis / Melena</label><label class="chk"><input type="checkbox" value="Confusion / Altered sensorium" /> Confusion / Altered
                            sensorium</label><label class="chk"><input type="checkbox" value="Weight loss" /> Weight
                            loss</label><label class="chk"><input type="checkbox" value="Fever" /> Fever</label><label class="chk"><input type="checkbox" value="Easy bruising / bleeding" /> Easy bruising /
                            bleeding</label><label class="chk"><input type="checkbox" value="Others" /> Others</label>
                    </div>
                </div>
                <div class="fld s1"><label class="lbl">Other complaints</label><input class="form-control" placeholder="Specify other complaints" type="text" /></div>
                <div class="fld s1"><label class="lbl">Duration &amp; Details</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" placeholder="Remarks" rows="9"></textarea></div>

            </div>
        </section>
        <section class="ds-subsection" data-disease="liver" data-title="History">
            <div class="bar">History (इतिहास)<span class="tag">LIVER</span></div>
            <div class="sbody">
                <div class="fld s1"><label class="lbl">HOPI: History of Present Illness</label><textarea class="form-control" placeholder="" rows="3"></textarea></div>
                <div class="conds" style="--n:2">
                    <div class="chead">
                        <div class="ch">Alcohol History</div>
                        <div class="ch">Blood Transfusion H/O</div>
                    </div>
                    <div class="cbody">
                        <div data-h="Alcohol History"><select class="form-control">
                                <option value="">--select--</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Blood Transfusion H/O"><select class="form-control">
                                <option value="">--select--</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                    </div>
                </div>
                <div class="fld s1"><label class="lbl">Qty/Day &amp; Duration</label><input class="form-control" placeholder="" type="text" /></div>
                <div class="row g2">
                    <div class="fld s1"><label class="lbl">Drug / Herbal H/O</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                    <div class="fld s1"><label class="lbl">Family H/O Liver Disease</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                </div>
                <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" placeholder="Remarks" rows="9"></textarea></div>

            </div>
        </section>
        <section class="ds-subsection" data-disease="liver" data-title="General Examination">
            <div class="bar">General Examination (सामान्य परीक्षण)<span class="tag">LIVER</span></div>
            <div class="sbody">
                <div class="fld s1"><label class="lbl">Findings</label>
                    <div class="checks c4"><label class="chk"><input type="checkbox" value="Icterus (+/−)" /> Icterus (+/−)</label><label class="chk"><input type="checkbox" value="Pallor (+/−)" /> Pallor (+/−)</label><label class="chk"><input type="checkbox" value="Clubbing (+/−)" /> Clubbing (+/−)</label><label class="chk"><input type="checkbox" value="Spider nevi" /> Spider nevi</label><label class="chk"><input type="checkbox" value="Palmar erythema" /> Palmar erythema</label><label class="chk"><input type="checkbox" value="Dupuytren's contracture" />
                            Dupuytren's contracture</label><label class="chk"><input type="checkbox" value="Parotid enlargement" /> Parotid enlargement</label><label class="chk"><input type="checkbox" value="Gynecomastia" /> Gynecomastia</label><label class="chk"><input type="checkbox" value="Ascites (shifting dullness)" /> Ascites (shifting dullness)</label><label class="chk"><input type="checkbox" value="Caput medusae" /> Caput medusae</label><label class="chk"><input type="checkbox" value="Fetor hepaticus" /> Fetor
                            hepaticus</label><label class="chk"><input type="checkbox" value="Asterixis" />
                            Asterixis</label><label class="chk"><input type="checkbox" value="Pedal edema" /> Pedal
                            edema</label><label class="chk"><input type="checkbox" value="Scratch marks / excoriation" /> Scratch marks / excoriation</label><label class="chk"><input type="checkbox" value="Lymphadenopathy" /> Lymphadenopathy</label><label class="chk"><input type="checkbox" value="Cyanosis (−)" /> Cyanosis (−)</label></div>
                </div>
                <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" placeholder="Remarks" rows="9"></textarea></div>

            </div>
        </section>
        <section class="ds-subsection" data-disease="liver" data-title="Systemic Examination — Abdomen / Hepatic">
            <div class="bar">Systemic Examination — Abdomen / Hepatic (उदर परीक्षण)<span class="tag">LIVER</span></div>
            <div class="sbody">
                <div class="fld s1"><label class="lbl">Inspection</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                <h4 class="sub">Liver</h4>
                <div class="fld s1"><label class="lbl">Liver — Size (cm below costal margin)</label><input class="form-control" placeholder="cm" step="any" type="number" /></div>
                <div class="conds" style="--n:4">
                    <div class="chead">
                        <div class="ch">Consistency</div>
                        <div class="ch">Surface</div>
                        <div class="ch">Tenderness</div>
                        <div class="ch">Edge</div>
                    </div>
                    <div class="cbody">
                        <div data-h="Consistency"><select class="form-control">
                                <option value="">--select--</option>
                                <option value="Soft">Soft</option>
                                <option value="Firm">Firm</option>
                                <option value="Hard">Hard</option>
                            </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Surface"><select class="form-control">
                                <option value="">--select--</option>
                                <option value="Smooth">Smooth</option>
                                <option value="Nodular">Nodular</option>
                            </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Tenderness"><select class="form-control">
                                <option value="">--select--</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Edge"><select class="form-control">
                                <option value="">--select--</option>
                                <option value="Sharp">Sharp</option>
                                <option value="Rounded">Rounded</option>
                                <option value="Irregular">Irregular</option>
                            </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                    </div>
                </div>
                <h4 class="sub">Spleen</h4>
                <div class="row g2">
                    <div class="fld s1"><label class="lbl">Spleen</label><select class="form-control">
                            <option value="">--select--</option>
                            <option value="Not palpable">Not palpable</option>
                            <option value="Palpable">Palpable</option>
                        </select></div>
                    <div class="fld s1"><label class="lbl">cm below LCM</label><input class="form-control" placeholder="cm" step="any" type="number" /></div>
                </div>
                <h4 class="sub">Percussion</h4>
                <div class="fld s1"><label class="lbl">Liver span (cm)</label><input class="form-control" placeholder="cm" step="any" type="number" /></div>
                <div class="conds" style="--n:3">
                    <div class="chead">
                        <div class="ch">Shifting dullness</div>
                        <div class="ch">Fluid thrill</div>
                        <div class="ch">Puddle sign</div>
                    </div>
                    <div class="cbody">
                        <div data-h="Shifting dullness"><select class="form-control">
                                <option value="">--select--</option>
                                <option value="Present">Present</option>
                                <option value="Absent">Absent</option>
                            </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Fluid thrill"><select class="form-control">
                                <option value="">--select--</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Puddle sign"><select class="form-control">
                                <option value="">--select--</option>
                                <option value="Positive">Positive</option>
                                <option value="Negative">Negative</option>
                            </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                    </div>
                </div>
                <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" placeholder="Remarks" rows="9"></textarea></div>

            </div>
        </section>
        <section class="ds-subsection" data-disease="liver" data-title="Ayurveda Assessment">
            <div class="bar">Ayurveda Assessment (आयुर्वेद परीक्षण - Yakrit Vikara)<span class="tag">LIVER</span></div>
            <div class="sbody">
                <h4 class="sub">Prakriti &amp; Dosha Analysis</h4>
                <div class="row g4">
                    <div class="fld s1"><label class="lbl">Prakriti</label><select class="form-control">
                            <option value="">--select--</option>
                            <option value="Vata">Vata</option>
                            <option value="Pitta">Pitta</option>
                            <option value="Kapha">Kapha</option>
                            <option value="Dwi-doshaja">Dwi-doshaja</option>
                            <option value="Sannipatika">Sannipatika</option>
                        </select></div>
                    <div class="fld s1"><label class="lbl">Vikriti (Vitiated)</label>
                        <div class="checks c3"><label class="chk"><input type="checkbox" value="Vata" /> Vata</label><label class="chk"><input type="checkbox" value="Pitta" />
                                Pitta</label><label class="chk"><input type="checkbox" value="Kapha" /> Kapha</label>
                        </div>
                    </div>
                    <div class="fld s1"><label class="lbl">Agni</label><select class="form-control">
                            <option value="">--select--</option>
                            <option value="Vishama">Vishama</option>
                            <option value="Tikshna">Tikshna</option>
                            <option value="Manda">Manda</option>
                            <option value="Sama">Sama</option>
                        </select></div>
                    <div class="fld s1"><label class="lbl">Ama</label><select class="form-control">
                            <option value="">--select--</option>
                            <option value="Ama present">Ama present</option>
                            <option value="Nirama">Nirama</option>
                        </select></div>
                </div>
                <div class="row g4">
                    <div class="fld s1"><label class="lbl">Roga / Rogi Bala</label><select class="form-control">
                            <option value="">--select--</option>
                            <option value="Pravara">Pravara</option>
                            <option value="Madhyama">Madhyama</option>
                            <option value="Avara">Avara</option>
                        </select></div>
                    <div class="fld s1"><label class="lbl">Koshta</label><select class="form-control">
                            <option value="">--select--</option>
                            <option value="Krura">Krura</option>
                            <option value="Mrudu">Mrudu</option>
                            <option value="Madhyama">Madhyama</option>
                        </select></div>
                    <div class="fld s2"><label class="lbl">Srotas</label>
                        <div class="checks c3"><label class="chk"><input type="checkbox" value="Yakritvaha" /> Yakritvaha</label><label class="chk"><input type="checkbox" value="Rasavaha" /> Rasavaha</label><label class="chk"><input type="checkbox" value="Raktavaha" /> Raktavaha</label></div>
                    </div>
                </div>
                <div class="fld s1"><label class="lbl">Dushya (Tissues Affected)</label>
                    <div class="checks c5"><label class="chk"><input type="checkbox" value="Rasa" /> Rasa</label><label class="chk"><input type="checkbox" value="Rakta" />
                            Rakta</label><label class="chk"><input type="checkbox" value="Mamsa" />
                            Mamsa</label><label class="chk"><input type="checkbox" value="Meda" /> Meda</label><label class="chk"><input type="checkbox" value="Yakrit (Liver)" /> Yakrit (Liver)</label></div>
                </div>
                <div class="fld s1"><label class="lbl">Nidana (Etiology)</label>
                    <div class="checks c5"><label class="chk"><input type="checkbox" value="Virudhahara" /> Virudhahara</label><label class="chk"><input type="checkbox" value="Madya sevana" /> Madya sevana</label><label class="chk"><input type="checkbox" value="Kshara / Agni" /> Kshara / Agni</label><label class="chk"><input type="checkbox" value="Vidahi dravya" /> Vidahi dravya</label><label class="chk"><input type="checkbox" value="Krimi" /> Krimi</label></div>
                </div>
                <div class="row g3">
                    <div class="fld s1"><label class="lbl">Samprapti</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                    <div class="fld s1"><label class="lbl">Nadi Pariksha</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                    <div class="fld s1"><label class="lbl">Jihva / Netra Pariksha</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                </div>
                <div class="fld s1"><label class="lbl">Mala / Mutra</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" placeholder="Remarks" rows="9"></textarea></div>

            </div>
        </section>
        <section class="ds-subsection" data-disease="liver" data-title="Investigations">
            <div class="bar">Investigations (जाँच)<span class="tag">LIVER</span></div>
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
                            <td><input class="form-control" data-ds-lab="" data-ref="12–17" placeholder="Result" step="any" type="number" /></td>
                            <td>12–17</td>
                            <td><span class="flag" data-flag=""></span> </td>
                        </tr>
                        <tr>
                            <td>T. Bilirubin</td>
                            <td><input class="form-control" data-ds-lab="" data-ref="0.1–1.2" placeholder="Result" step="any" type="number" /></td>
                            <td>0.1–1.2</td>
                            <td><span class="flag" data-flag=""></span> </td>
                        </tr>
                        <tr>
                            <td>D. Bilirubin</td>
                            <td><input class="form-control" data-ds-lab="" data-ref="0.0–0.3" placeholder="Result" step="any" type="number" /></td>
                            <td>0.0–0.3</td>
                            <td><span class="flag" data-flag=""></span> </td>
                        </tr>
                        <tr>
                            <td>SGOT (AST)</td>
                            <td><input class="form-control" data-ds-lab="" data-ref="5–40" placeholder="Result" step="any" type="number" /></td>
                            <td>5–40</td>
                            <td><span class="flag" data-flag=""></span> </td>
                        </tr>
                        <tr>
                            <td>SGPT (ALT)</td>
                            <td><input class="form-control" data-ds-lab="" data-ref="7–56" placeholder="Result" step="any" type="number" /></td>
                            <td>7–56</td>
                            <td><span class="flag" data-flag=""></span> </td>
                        </tr>
                        <tr>
                            <td>ALP</td>
                            <td><input class="form-control" data-ds-lab="" data-ref="44–147" placeholder="Result" step="any" type="number" /></td>
                            <td>44–147</td>
                            <td><span class="flag" data-flag=""></span> </td>
                        </tr>
                        <tr>
                            <td>GGT</td>
                            <td><input class="form-control" data-ds-lab="" data-ref="9–48" placeholder="Result" step="any" type="number" /></td>
                            <td>9–48</td>
                            <td><span class="flag" data-flag=""></span> </td>
                        </tr>
                        <tr>
                            <td>S. Albumin</td>
                            <td><input class="form-control" data-ds-lab="" data-ref="3.5–5.5" placeholder="Result" step="any" type="number" /></td>
                            <td>3.5–5.5</td>
                            <td><span class="flag" data-flag=""></span> </td>
                        </tr>
                        <tr>
                            <td>PT / INR</td>
                            <td><input class="form-control" data-ds-lab="" data-ref="&lt;1.1" placeholder="INR" step="any" type="number" /></td>
                            <td>INR &lt;1.1</td>
                            <td><span class="flag" data-flag=""></span> </td>
                        </tr>
                        <tr>
                            <td>Platelets</td>
                            <td><input class="form-control" data-ds-lab="" data-ref="1.5–4.5" placeholder="Result" step="any" type="number" /></td>
                            <td>1.5–4.5L</td>
                            <td><span class="flag" data-flag=""></span> </td>
                        </tr>
                        <tr>
                            <td>Creatinine</td>
                            <td><input class="form-control" data-ds-lab="" data-ref="0.7–1.3" placeholder="Result" step="any" type="number" /></td>
                            <td>0.7–1.3</td>
                            <td><span class="flag" data-flag=""></span> </td>
                        </tr>
                        <tr>
                            <td>Na⁺ / K⁺</td>
                            <td class="lab-multi"><input class="form-control" data-ds-lab="" data-ref="136–145" placeholder="Na⁺" step="any" type="number" /><input class="form-control" data-ds-lab="" data-ref="3.5–5" placeholder="K⁺" step="any" type="number" />
                            </td>
                            <td>136–145 / 3.5–5</td>
                            <td><span class="flag" data-flag=""></span> <span class="flag" data-flag=""></span>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <div class="row g2">
                    <div class="fld s1"><label class="lbl">Viral Markers</label>
                        <div class="checks c4"><label class="chk"><input type="checkbox" value="HBsAg" /> HBsAg</label><label class="chk"><input type="checkbox" value="Anti-HCV" /> Anti-HCV</label><label class="chk"><input type="checkbox" value="HAV IgM" /> HAV IgM</label><label class="chk"><input type="checkbox" value="HEV IgM" /> HEV IgM</label><label class="chk"><input type="checkbox" value="HDV" /> HDV</label><label class="chk"><input type="checkbox" value="HBV DNA" />
                                HBV DNA</label><label class="chk"><input type="checkbox" value="HCV RNA" /> HCV
                                RNA</label><label class="chk"><input type="checkbox" value="CMV / EBV" /> CMV /
                                EBV</label></div>
                    </div>
                    <div class="fld s1"><label class="lbl">Imaging</label>
                        <div class="checks c3"><label class="chk"><input type="checkbox" value="USG Abdomen" /> USG Abdomen</label><label class="chk"><input type="checkbox" value="CT Abdomen" /> CT Abdomen</label><label class="chk"><input type="checkbox" value="MRI / MRCP" /> MRI / MRCP</label><label class="chk"><input type="checkbox" value="FibroScan" /> FibroScan</label><label class="chk"><input type="checkbox" value="ERCP" /> ERCP</label><label class="chk"><input type="checkbox" value="Liver Biopsy" /> Liver Biopsy</label></div>
                    </div>
                </div>
                <div class="row g3">
                    <div class="fld s2"><label class="lbl">Additional</label>
                        <div class="checks c3"><label class="chk"><input type="checkbox" value="ANA / AMA / ASMA" /> ANA / AMA / ASMA</label><label class="chk"><input type="checkbox" value="Ceruloplasmin" /> Ceruloplasmin</label><label class="chk"><input type="checkbox" value="Iron / Ferritin" /> Iron /
                                Ferritin</label><label class="chk"><input type="checkbox" value="AFP" />
                                AFP</label><label class="chk"><input type="checkbox" value="Ascitic fluid analysis" /> Ascitic fluid analysis</label><label class="chk"><input type="checkbox" value="Others" /> Others</label></div>
                    </div>
                    <div class="fld s1"><label class="lbl">Others (specify)</label><input class="form-control" placeholder="" type="text" /></div>
                </div>
                <div class="row g2">
                    <div class="fld s1"><label class="lbl">Child-Pugh Score</label><select class="form-control">
                            <option value="">--select--</option>
                            <option value="A">A</option>
                            <option value="B">B</option>
                            <option value="C">C</option>
                        </select></div>
                    <div class="fld s1"><label class="lbl">MELD Score</label><input class="form-control" placeholder="" type="text" />
                    </div>
                </div>
                <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" placeholder="Remarks" rows="9"></textarea></div>

            </div>
        </section>
        <section class="ds-subsection" data-disease="liver" data-title="Diagnosis">
            <div class="bar">Diagnosis (निदान)<span class="tag">LIVER</span></div>
            <div class="sbody">
                <div class="row g2">
                    <div class="panel">
                        <h4 class="sub">🌿 Ayurveda Diagnosis</h4>
                        <div class="fld s1"><label class="lbl">Roga Nidana</label><input class="form-control" placeholder="" type="text" /></div>
                        <div class="fld s1"><label class="lbl">Roga (Disease)</label>
                            <div class="checks c2"><label class="chk"><input type="checkbox" value="Kamala" /> Kamala</label><label class="chk"><input type="checkbox" value="Pandu" /> Pandu</label><label class="chk"><input type="checkbox" value="Yakritodara" /> Yakritodara</label><label class="chk"><input type="checkbox" value="Halimaka" /> Halimaka</label></div>
                        </div>
                        <div class="fld s1"><label class="lbl">Any other Dx</label><input class="form-control" placeholder="" type="text" /></div>
                        <div class="fld s1"><label class="lbl">Upadrava</label><input class="form-control" placeholder="" type="text" /></div>
                        <div class="fld s1"><label class="lbl">Samprapti Ghataka</label><input class="form-control" placeholder="" type="text" /></div>
                        <div class="fld s1"><label class="lbl">Chikitsa Sutra</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                    </div>
                    <div class="panel">
                        <h4 class="sub">⚖ Modern Diagnosis</h4>
                        <div class="fld s1"><label class="lbl">Provisional Diagnosis</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                        <div class="fld s1"><label class="lbl">Differential Diagnosis</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                        <div class="fld s1"><label class="lbl">Etiology</label>
                            <div class="checks c2"><label class="chk"><input type="checkbox" value="Viral" /> Viral</label><label class="chk"><input type="checkbox" value="Alcoholic" /> Alcoholic</label><label class="chk"><input type="checkbox" value="NAFLD/NASH" /> NAFLD/NASH</label><label class="chk"><input type="checkbox" value="Autoimmune" /> Autoimmune</label><label class="chk"><input type="checkbox" value="Drug-induced" /> Drug-induced</label></div>
                        </div>
                        <div class="fld s1"><label class="lbl">Stage / Grade</label><input class="form-control" placeholder="" type="text" /></div>
                        <div class="fld s1"><label class="lbl">ICD Code</label><input class="form-control" placeholder="" type="text" />
                        </div>
                    </div>
                </div>
                <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" placeholder="Remarks" rows="9"></textarea></div>

            </div>
        </section>
        <section class="ds-subsection" data-disease="liver" data-title="Treatment Plan">
            <div class="bar">Treatment Plan (चिकित्सा योजना)<span class="tag">LIVER</span></div>
            <div class="sbody">
                <div class="row g2">
                    <div class="panel">
                        <h4 class="sub">🌿 Ayurveda Treatment Plan</h4>
                        <div class="fld s1"><label class="lbl">Shodhana / Shamana</label>
                            <div class="checks c2"><label class="chk"><input type="checkbox" value="Vamana" /> Vamana</label><label class="chk"><input type="checkbox" value="Virechana" /> Virechana</label><label class="chk"><input type="checkbox" value="Basti" /> Basti</label><label class="chk"><input type="checkbox" value="Raktamokshana" /> Raktamokshana</label><label class="chk"><input type="checkbox" value="Shamana Chikitsa" /> Shamana Chikitsa</label><label class="chk"><input type="checkbox" value="Rasayana" /> Rasayana</label></div>
                        </div>
                        <div class="fld s1"><label class="lbl">Internal Medicine</label><textarea class="form-control" placeholder="" rows="3"></textarea></div>
                        <div class="fld s1"><label class="lbl">External Applications</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                        <div class="fld s1"><label class="lbl">Pathya / Ahara (Diet)</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                        <div class="fld s1"><label class="lbl">Apathya (Avoid)</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                        <div class="fld s1"><label class="lbl">Vihara / Lifestyle</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                    </div>
                    <div class="panel">
                        <h4 class="sub">⚖ Modern Treatment Plan</h4>
                        <div class="fld s1"><label class="lbl">Pharmacotherapy</label><textarea class="form-control" placeholder="" rows="3"></textarea></div>
                        <div class="fld s1"><label class="lbl">Intervention / Procedure</label>
                            <div class="checks c2"><label class="chk"><input type="checkbox" value="Paracentesis" /> Paracentesis</label><label class="chk"><input type="checkbox" value="Endoscopy / Banding" /> Endoscopy /
                                    Banding</label><label class="chk"><input type="checkbox" value="TIPS" />
                                    TIPS</label><label class="chk"><input type="checkbox" value="Transplant referral" /> Transplant referral</label></div>
                        </div>
                        <div class="fld s1"><label class="lbl">Supportive Care</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                        <div class="fld s1"><label class="lbl">Dietary Advice</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                        <div class="fld s1"><label class="lbl">Lifestyle Advice</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                    </div>
                </div>
                <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" placeholder="Remarks" rows="9"></textarea></div>

            </div>
        </section>
        <section class="ds-subsection" data-disease="liver" data-title="Advice / Follow-up">
            <div class="bar">Advice / Follow-up (सलाह / फ़ॉलो-अप)<span class="tag">LIVER</span></div>
            <div class="sbody">
                <div class="row g2">
                    <div class="fld s1"><label class="lbl">Warning Signs Explained</label><select class="form-control">
                            <option value="">--select--</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select></div>
                    <div class="fld s1"><label class="lbl">Follow-up Date</label><input class="form-control" placeholder="" type="date" /></div>
                </div>
                <div class="row g2">
                    <div class="fld s1"><label class="lbl">Diet</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                    <div class="fld s1"><label class="lbl">Activity</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                </div>
                <div class="row g2">
                    <div class="fld s1"><label class="lbl">Next Investigations</label><input class="form-control" placeholder="" type="text" /></div>
                    <div class="fld s1"><label class="lbl">Referral</label><input class="form-control" placeholder="" type="text" />
                    </div>
                </div>
                <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" placeholder="Remarks" rows="9"></textarea></div>

            </div>
        </section>
    </div>
    <div class="ds-panel" data-ds-panel="kidney" hidden>
        <section class="ds-subsection" data-disease="kidney" data-title="Chief Complaints">
            <div class="bar">Chief Complaints (मुख्य शिकायतें)<span class="tag">KIDNEY</span></div>
            <div class="sbody">
                <div class="fld s1"><label class="lbl">Chief Complaints</label>
                    <div class="checks c4"><label class="chk"><input type="checkbox" value="Facial / pedal edema" /> Facial / pedal edema</label><label class="chk"><input type="checkbox" value="Frothy urine" /> Frothy urine</label><label class="chk"><input type="checkbox" value="Hematuria" /> Hematuria</label><label class="chk"><input type="checkbox" value="Oliguria / Anuria" /> Oliguria / Anuria</label><label class="chk"><input type="checkbox" value="Dysuria / burning" /> Dysuria / burning</label><label class="chk"><input type="checkbox" value="Flank pain (uni/bilateral)" /> Flank pain
                            (uni/bilateral)</label><label class="chk"><input type="checkbox" value="Nocturia" />
                            Nocturia</label><label class="chk"><input type="checkbox" value="Polyuria" />
                            Polyuria</label><label class="chk"><input type="checkbox" value="Hypertension" />
                            Hypertension</label><label class="chk"><input type="checkbox" value="Fatigue / weakness" />
                            Fatigue / weakness</label><label class="chk"><input type="checkbox" value="Nausea / vomiting" /> Nausea / vomiting</label><label class="chk"><input type="checkbox" value="Breathlessness" /> Breathlessness</label><label class="chk"><input type="checkbox" value="Recurrent UTI" /> Recurrent UTI</label><label class="chk"><input type="checkbox" value="Renal colic" /> Renal colic</label><label class="chk"><input type="checkbox" value="Passage of gravel/stones" /> Passage of gravel/stones</label><label class="chk"><input type="checkbox" value="Others" /> Others</label></div>
                </div>
                <div class="fld s1"><label class="lbl">Other complaints</label><input class="form-control" placeholder="Specify other complaints" type="text" /></div>
                <div class="fld s1"><label class="lbl">Duration &amp; Details</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" placeholder="Remarks" rows="9"></textarea></div>

            </div>
        </section>
        <section class="ds-subsection" data-disease="kidney" data-title="History">
            <div class="bar">History (इतिहास)<span class="tag">KIDNEY</span></div>
            <div class="sbody">
                <div class="fld s1"><label class="lbl">HOPI: History of Present Illness</label><textarea class="form-control" placeholder="" rows="3"></textarea></div>
                <div class="conds" style="--n:3">
                    <div class="chead">
                        <div class="ch">H/O Diabetes Mellitus</div>
                        <div class="ch">H/O Hypertension</div>
                        <div class="ch">H/O Kidney Stones</div>
                    </div>
                    <div class="cbody">
                        <div data-h="H/O Diabetes Mellitus"><select class="form-control">
                                <option value="">--select--</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="H/O Hypertension"><select class="form-control">
                                <option value="">--select--</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="H/O Kidney Stones"><select class="form-control">
                                <option value="">--select--</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                    </div>
                </div>
                <div class="row g2">
                    <div class="fld s1"><label class="lbl">Diabetes — Duration</label><input class="form-control" placeholder="" type="text" /></div>
                    <div class="fld s1"><label class="lbl">Hypertension — Duration</label><input class="form-control" placeholder="" type="text" /></div>
                </div>
                <div class="row g3">
                    <div class="fld s1"><label class="lbl">NSAID / Nephrotoxic drugs</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                    <div class="fld s1"><label class="lbl">Family H/O Renal Disease</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                    <div class="fld s1"><label class="lbl">H/O UTI / Pyelonephritis</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                </div>
                <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" placeholder="Remarks" rows="9"></textarea></div>

            </div>
        </section>
        <section class="ds-subsection" data-disease="kidney" data-title="General Examination">
            <div class="bar">General Examination (सामान्य परीक्षण)<span class="tag">KIDNEY</span></div>
            <div class="sbody">
                <div class="fld s1"><label class="lbl">Findings</label>
                    <div class="checks c4"><label class="chk"><input type="checkbox" value="Pallor (+/−)" /> Pallor (+/−)</label><label class="chk"><input type="checkbox" value="Facial puffiness" /> Facial puffiness</label><label class="chk"><input type="checkbox" value="Pedal edema (pitting/non-pitting)" /> Pedal edema
                            (pitting/non-pitting)</label><label class="chk"><input type="checkbox" value="Generalized anasarca" /> Generalized anasarca</label><label class="chk"><input type="checkbox" value="Jaundice" /> Jaundice</label><label class="chk"><input type="checkbox" value="Skin pigmentation" /> Skin pigmentation</label><label class="chk"><input type="checkbox" value="Uremic frost" /> Uremic frost</label><label class="chk"><input type="checkbox" value="Purpura / petechiae" /> Purpura / petechiae</label><label class="chk"><input type="checkbox" value="Nail changes (leukonychia)" /> Nail changes
                            (leukonychia)</label><label class="chk"><input type="checkbox" value="Kussmaul breathing" /> Kussmaul breathing</label><label class="chk"><input type="checkbox" value="Pericardial rub" /> Pericardial rub</label><label class="chk"><input type="checkbox" value="Raised JVP" /> Raised JVP</label><label class="chk"><input type="checkbox" value="Lymphadenopathy" /> Lymphadenopathy</label><label class="chk"><input type="checkbox" value="Fundus changes" /> Fundus
                            changes</label><label class="chk"><input type="checkbox" value="AV fistula / graft present" /> AV fistula / graft present</label><label class="chk"><input type="checkbox" value="Renal transplant scar" /> Renal transplant scar</label></div>
                </div>
                <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" placeholder="Remarks" rows="9"></textarea></div>

            </div>
        </section>
        <section class="ds-subsection" data-disease="kidney" data-title="Systemic Examination — Renal / Abdomen">
            <div class="bar">Systemic Examination — Renal / Abdomen (गुर्दा परीक्षण)<span class="tag">KIDNEY</span></div>
            <div class="sbody">
                <h4 class="sub">Inspection (निरीक्षण)</h4>
                <div class="conds" style="--n:2">
                    <div class="chead">
                        <div class="ch">Loin asymmetry</div>
                        <div class="ch">Visible mass</div>
                    </div>
                    <div class="cbody">
                        <div data-h="Loin asymmetry"><select class="form-control">
                                <option value="">--select--</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Visible mass"><select class="form-control">
                                <option value="">--select--</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                    </div>
                </div>
                <div class="fld s1"><label class="lbl">Scars</label><input class="form-control" placeholder="" type="text" /></div>
                <h4 class="sub">Palpation (स्पर्श परीक्षण)</h4>
                <div class="row g4">
                    <div class="fld s1"><label class="lbl">Right Kidney</label><select class="form-control">
                            <option value="">--select--</option>
                            <option value="Not palpable">Not palpable</option>
                            <option value="Palpable">Palpable</option>
                        </select></div>
                    <div class="fld s1"><label class="lbl">Right Kidney — Size (cm)</label><input class="form-control" placeholder="cm" step="any" type="number" /></div>
                    <div class="fld s1"><label class="lbl">Left Kidney</label><select class="form-control">
                            <option value="">--select--</option>
                            <option value="Not palpable">Not palpable</option>
                            <option value="Palpable">Palpable</option>
                        </select></div>
                    <div class="fld s1"><label class="lbl">Left Kidney — Size (cm)</label><input class="form-control" placeholder="cm" step="any" type="number" /></div>
                </div>
                <div class="conds" style="--n:4">
                    <div class="chead">
                        <div class="ch">Tenderness</div>
                        <div class="ch">Renal Angle Tenderness — Right</div>
                        <div class="ch">Renal Angle Tenderness — Left</div>
                        <div class="ch">CVA tenderness</div>
                    </div>
                    <div class="cbody">
                        <div data-h="Tenderness"><select class="form-control">
                                <option value="">--select--</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Renal Angle Tenderness — Right"><select class="form-control">
                                <option value="">--select--</option>
                                <option value="+">+</option>
                                <option value="−">−</option>
                            </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Renal Angle Tenderness — Left"><select class="form-control">
                                <option value="">--select--</option>
                                <option value="+">+</option>
                                <option value="−">−</option>
                            </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="CVA tenderness"><select class="form-control">
                                <option value="">--select--</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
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
                        <div data-h="Bladder"><select class="form-control">
                                <option value="">--select--</option>
                                <option value="Not distended">Not distended</option>
                                <option value="Distended — palpable">Distended — palpable</option>
                            </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Suprapubic tenderness"><select class="form-control">
                                <option value="">--select--</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Murphy's punch sign"><select class="form-control">
                                <option value="">--select--</option>
                                <option value="+">+</option>
                                <option value="−">−</option>
                            </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Ballottement"><select class="form-control">
                                <option value="">--select--</option>
                                <option value="+">+</option>
                                <option value="−">−</option>
                            </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                    </div>
                </div>
                <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" placeholder="Remarks" rows="9"></textarea></div>

            </div>
        </section>
        <section class="ds-subsection" data-disease="kidney" data-title="Ayurveda Assessment">
            <div class="bar">Ayurveda Assessment (आयुर्वेद परीक्षण - Vrikka / Mutravaha Srotas)<span class="tag">KIDNEY</span></div>
            <div class="sbody">
                <h4 class="sub">Prakriti &amp; Dosha Analysis</h4>
                <div class="row g4">
                    <div class="fld s1"><label class="lbl">Prakriti</label><select class="form-control">
                            <option value="">--select--</option>
                            <option value="Vata">Vata</option>
                            <option value="Pitta">Pitta</option>
                            <option value="Kapha">Kapha</option>
                            <option value="Dwi-doshaja">Dwi-doshaja</option>
                            <option value="Sannipatika">Sannipatika</option>
                        </select></div>
                    <div class="fld s1"><label class="lbl">Vikriti (Vitiated)</label>
                        <div class="checks c3"><label class="chk"><input type="checkbox" value="Vata" /> Vata</label><label class="chk"><input type="checkbox" value="Pitta" />
                                Pitta</label><label class="chk"><input type="checkbox" value="Kapha" /> Kapha</label>
                        </div>
                    </div>
                    <div class="fld s1"><label class="lbl">Agni</label><select class="form-control">
                            <option value="">--select--</option>
                            <option value="Vishama">Vishama</option>
                            <option value="Tikshna">Tikshna</option>
                            <option value="Manda">Manda</option>
                            <option value="Sama">Sama</option>
                        </select></div>
                    <div class="fld s1"><label class="lbl">Ama</label><select class="form-control">
                            <option value="">--select--</option>
                            <option value="Ama present">Ama present</option>
                            <option value="Nirama">Nirama</option>
                        </select></div>
                </div>
                <div class="row g4">
                    <div class="fld s1"><label class="lbl">Roga / Rogi Bala</label><select class="form-control">
                            <option value="">--select--</option>
                            <option value="Pravara">Pravara</option>
                            <option value="Madhyama">Madhyama</option>
                            <option value="Avara">Avara</option>
                        </select></div>
                    <div class="fld s3"><label class="lbl">Srotas</label>
                        <div class="checks c3"><label class="chk"><input type="checkbox" value="Mutravaha" /> Mutravaha</label><label class="chk"><input type="checkbox" value="Rasavaha" /> Rasavaha</label><label class="chk"><input type="checkbox" value="Raktavaha" /> Raktavaha</label></div>
                    </div>
                </div>
                <div class="fld s1"><label class="lbl">Dushya (Tissues Affected)</label>
                    <div class="checks c6"><label class="chk"><input type="checkbox" value="Rasa" /> Rasa</label><label class="chk"><input type="checkbox" value="Rakta" />
                            Rakta</label><label class="chk"><input type="checkbox" value="Meda" /> Meda</label><label class="chk"><input type="checkbox" value="Mutra (Urine)" /> Mutra (Urine)</label><label class="chk"><input type="checkbox" value="Vrikka (Kidney)" /> Vrikka
                            (Kidney)</label><label class="chk"><input type="checkbox" value="Basti (Bladder)" />
                            Basti (Bladder)</label></div>
                </div>
                <div class="fld s1"><label class="lbl">Nidana (Etiology)</label>
                    <div class="checks c5"><label class="chk"><input type="checkbox" value="Vegavidharana" /> Vegavidharana</label><label class="chk"><input type="checkbox" value="Ati-lavana sevana" /> Ati-lavana sevana</label><label class="chk"><input type="checkbox" value="Ati-ushna / ati-sheeta" /> Ati-ushna / ati-sheeta</label><label class="chk"><input type="checkbox" value="Ati-shrama" /> Ati-shrama</label><label class="chk"><input type="checkbox" value="Krimi" /> Krimi</label></div>
                </div>
                <div class="row g3">
                    <div class="fld s1"><label class="lbl">Samprapti</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                    <div class="fld s1"><label class="lbl">Nadi Pariksha</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                    <div class="fld s1"><label class="lbl">Jihva / Netra Pariksha</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                </div>
                <h4 class="sub">Mutra Pariksha (Urine Exam)</h4>
                <div class="row g4">
                    <div class="fld s1"><label class="lbl">Varna (Colour)</label><input class="form-control" placeholder="" type="text" /></div>
                    <div class="fld s1"><label class="lbl">Pramana (Quantity)</label><input class="form-control" placeholder="" type="text" /></div>
                    <div class="fld s1"><label class="lbl">Vega (Frequency)</label><input class="form-control" placeholder="" type="text" /></div>
                    <div class="fld s1"><label class="lbl">Vegavidharana H/O</label><select class="form-control">
                            <option value="">--select--</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select></div>
                </div>
                <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" placeholder="Remarks" rows="9"></textarea></div>

            </div>
        </section>
        <section class="ds-subsection" data-disease="kidney" data-title="Investigations">
            <div class="bar">Investigations (जाँच)<span class="tag">KIDNEY</span></div>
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
                            <td>S. Creatinine</td>
                            <td><input class="form-control" data-ds-lab="" data-ref="0.7–1.3" placeholder="Result" step="any" type="number" /></td>
                            <td>0.7–1.3 mg/dL</td>
                            <td><span class="flag" data-flag=""></span> </td>
                        </tr>
                        <tr>
                            <td>S. Urea / BUN</td>
                            <td class="lab-multi"><input class="form-control" data-ds-lab="" data-ref="15–40" placeholder="Urea" step="any" type="number" /><input class="form-control" data-ds-lab="" data-ref="7–20" placeholder="BUN" step="any" type="number" />
                            </td>
                            <td>15–40 / 7–20</td>
                            <td><span class="flag" data-flag=""></span> <span class="flag" data-flag=""></span>
                            </td>
                        </tr>
                        <tr>
                            <td>eGFR (mL/min)</td>
                            <td><input class="form-control" data-ds-lab="" data-ref="&gt;90" placeholder="Result" step="any" type="number" /></td>
                            <td>&gt;90</td>
                            <td><span class="flag" data-flag=""></span> </td>
                        </tr>
                        <tr>
                            <td>S. Uric Acid</td>
                            <td><input class="form-control" data-ds-lab="" data-ref="3.5–7.2" placeholder="Result" step="any" type="number" /></td>
                            <td>3.5–7.2</td>
                            <td><span class="flag" data-flag=""></span> </td>
                        </tr>
                        <tr>
                            <td>S. Electrolytes (Na/K)</td>
                            <td class="lab-multi"><input class="form-control" data-ds-lab="" data-ref="136–145" placeholder="Na" step="any" type="number" /><input class="form-control" data-ds-lab="" data-ref="3.5–5" placeholder="K" step="any" type="number" />
                            </td>
                            <td>136–145 / 3.5–5</td>
                            <td><span class="flag" data-flag=""></span> <span class="flag" data-flag=""></span>
                            </td>
                        </tr>
                        <tr>
                            <td>S. Calcium</td>
                            <td><input class="form-control" data-ds-lab="" data-ref="8.5–10.5" placeholder="Result" step="any" type="number" /></td>
                            <td>8.5–10.5</td>
                            <td><span class="flag" data-flag=""></span> </td>
                        </tr>
                        <tr>
                            <td>S. Phosphorus</td>
                            <td><input class="form-control" data-ds-lab="" data-ref="2.5–4.5" placeholder="Result" step="any" type="number" /></td>
                            <td>2.5–4.5</td>
                            <td><span class="flag" data-flag=""></span> </td>
                        </tr>
                        <tr>
                            <td>S. Albumin</td>
                            <td><input class="form-control" data-ds-lab="" data-ref="3.5–5.5" placeholder="Result" step="any" type="number" /></td>
                            <td>3.5–5.5</td>
                            <td><span class="flag" data-flag=""></span> </td>
                        </tr>
                        <tr>
                            <td>HB (g/dL)</td>
                            <td><input class="form-control" data-ds-lab="" data-ref="12–17" placeholder="Result" step="any" type="number" /></td>
                            <td>12–17</td>
                            <td><span class="flag" data-flag=""></span> </td>
                        </tr>
                        <tr>
                            <td>Fasting Glucose</td>
                            <td><input class="form-control" data-ds-lab="" data-ref="70–100" placeholder="Result" step="any" type="number" /></td>
                            <td>70–100</td>
                            <td><span class="flag" data-flag=""></span> </td>
                        </tr>
                        <tr>
                            <td>HbA1c</td>
                            <td><input class="form-control" data-ds-lab="" data-ref="&lt;5.7" placeholder="Result" step="any" type="number" /></td>
                            <td>&lt;5.7%</td>
                            <td><span class="flag" data-flag=""></span> </td>
                        </tr>
                        <tr>
                            <td>Lipid Profile</td>
                            <td><input class="form-control" placeholder="Result" type="text" /></td>
                            <td>—</td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
                <div class="row g2">
                    <div class="fld s1"><label class="lbl">Urine Examination</label>
                        <div class="checks c3"><label class="chk"><input type="checkbox" value="Routine &amp; Microscopy" /> Routine &amp; Microscopy</label><label class="chk"><input type="checkbox" value="24hr Urine Protein" /> 24hr Urine Protein</label><label class="chk"><input type="checkbox" value="Urine ACR / PCR" /> Urine ACR /
                                PCR</label><label class="chk"><input type="checkbox" value="Urine Culture" /> Urine
                                Culture</label><label class="chk"><input type="checkbox" value="Urine Cytology" /> Urine
                                Cytology</label><label class="chk"><input type="checkbox" value="Bence-Jones Protein" />
                                Bence-Jones Protein</label></div>
                    </div>
                    <div class="fld s1"><label class="lbl">Imaging</label>
                        <div class="checks c3"><label class="chk"><input type="checkbox" value="USG KUB" /> USG KUB</label><label class="chk"><input type="checkbox" value="CT KUB (Plain/C+E)" /> CT KUB (Plain/C+E)</label><label class="chk"><input type="checkbox" value="MRI Abdomen" /> MRI Abdomen</label><label class="chk"><input type="checkbox" value="DTPA / DMSA Scan" /> DTPA / DMSA Scan</label><label class="chk"><input type="checkbox" value="IVU" /> IVU</label><label class="chk"><input type="checkbox" value="Renal Angiography" /> Renal Angiography</label></div>
                    </div>
                </div>
                <div class="fld s1"><label class="lbl">Additional / Special</label>
                    <div class="checks c6"><label class="chk"><input type="checkbox" value="ANA / ANCA" /> ANA / ANCA</label><label class="chk"><input type="checkbox" value="Anti-GBM" /> Anti-GBM</label><label class="chk"><input type="checkbox" value="C3 / C4" /> C3 / C4</label><label class="chk"><input type="checkbox" value="SPEP" /> SPEP</label><label class="chk"><input type="checkbox" value="Renal Biopsy" /> Renal Biopsy</label><label class="chk"><input type="checkbox" value="PTH Level" /> PTH Level</label></div>
                </div>
                <div class="row g2">
                    <div class="fld s1"><label class="lbl">CKD Stage</label><select class="form-control">
                            <option value="">--select--</option>
                            <option value="1">1</option>
                            <option value="2">2</option>
                            <option value="3a">3a</option>
                            <option value="3b">3b</option>
                            <option value="4">4</option>
                            <option value="5">5</option>
                        </select></div>
                    <div class="fld s1"><label class="lbl">AKIN / KDIGO</label><input class="form-control" placeholder="" type="text" />
                    </div>
                </div>
                <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" placeholder="Remarks" rows="9"></textarea></div>

            </div>
        </section>
        <section class="ds-subsection" data-disease="kidney" data-title="Diagnosis">
            <div class="bar">Diagnosis (निदान)<span class="tag">KIDNEY</span></div>
            <div class="sbody">
                <div class="row g2">
                    <div class="panel">
                        <h4 class="sub">🌿 Ayurveda Diagnosis</h4>
                        <div class="fld s1"><label class="lbl">Roga Nidana</label><input class="form-control" placeholder="" type="text" /></div>
                        <div class="fld s1"><label class="lbl">Roga (Disease)</label>
                            <div class="checks c2"><label class="chk"><input type="checkbox" value="Mutraghata" /> Mutraghata</label><label class="chk"><input type="checkbox" value="Mutrakrichhra" /> Mutrakrichhra</label><label class="chk"><input type="checkbox" value="Ashmari" /> Ashmari</label><label class="chk"><input type="checkbox" value="Prameha" /> Prameha</label><label class="chk"><input type="checkbox" value="Vrikka Roga" /> Vrikka Roga</label></div>
                        </div>
                        <div class="fld s1"><label class="lbl">Upadrava</label><input class="form-control" placeholder="" type="text" /></div>
                        <div class="fld s1"><label class="lbl">Samprapti Ghataka</label><input class="form-control" placeholder="" type="text" /></div>
                        <div class="fld s1"><label class="lbl">Chikitsa Sutra</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                    </div>
                    <div class="panel">
                        <h4 class="sub">⚖ Modern Diagnosis</h4>
                        <div class="fld s1"><label class="lbl">Provisional Diagnosis</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                        <div class="fld s1"><label class="lbl">Differential Diagnosis</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                        <div class="fld s1"><label class="lbl">Etiology</label>
                            <div class="checks c2"><label class="chk"><input type="checkbox" value="Diabetic" /> Diabetic</label><label class="chk"><input type="checkbox" value="Hypertensive" /> Hypertensive</label><label class="chk"><input type="checkbox" value="Glomerular" /> Glomerular</label><label class="chk"><input type="checkbox" value="Obstructive" /> Obstructive</label><label class="chk"><input type="checkbox" value="Other" /> Other</label></div>
                        </div>
                        <div class="fld s1"><label class="lbl">ICD Code</label><input class="form-control" placeholder="" type="text" />
                        </div>
                    </div>
                </div>
                <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" placeholder="Remarks" rows="9"></textarea></div>

            </div>
        </section>
        <section class="ds-subsection" data-disease="kidney" data-title="Treatment Plan">
            <div class="bar">Treatment Plan (चिकित्सा योजना)<span class="tag">KIDNEY</span></div>
            <div class="sbody">
                <div class="row g2">
                    <div class="panel">
                        <h4 class="sub">🌿 Ayurveda Treatment Plan</h4>
                        <div class="fld s1"><label class="lbl">Shodhana / Shamana</label>
                            <div class="checks c2"><label class="chk"><input type="checkbox" value="Virechana" /> Virechana</label><label class="chk"><input type="checkbox" value="Basti (Kshara/Kwatha)" /> Basti (Kshara/Kwatha)</label><label class="chk"><input type="checkbox" value="Swedana" /> Swedana</label><label class="chk"><input type="checkbox" value="Uttara Basti" /> Uttara
                                    Basti</label><label class="chk"><input type="checkbox" value="Shamana Chikitsa" />
                                    Shamana Chikitsa</label><label class="chk"><input type="checkbox" value="Rasayana" /> Rasayana</label></div>
                        </div>
                        <div class="fld s1"><label class="lbl">Internal Medicine</label><textarea class="form-control" placeholder="" rows="3"></textarea></div>
                        <div class="fld s1"><label class="lbl">External Applications</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                        <div class="fld s1"><label class="lbl">Pathya / Ahara (Diet)</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                        <div class="fld s1"><label class="lbl">Apathya (Avoid)</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                        <div class="fld s1"><label class="lbl">Vihara / Lifestyle</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                    </div>
                    <div class="panel">
                        <h4 class="sub">⚖ Modern Treatment Plan</h4>
                        <div class="fld s1"><label class="lbl">Pharmacotherapy</label><textarea class="form-control" placeholder="" rows="3"></textarea></div>
                        <div class="fld s1"><label class="lbl">Intervention / Procedure</label>
                            <div class="checks c2"><label class="chk"><input type="checkbox" value="Dialysis (HD/PD)" /> Dialysis (HD/PD)</label><label class="chk"><input type="checkbox" value="Transplant evaluation" /> Transplant
                                    evaluation</label><label class="chk"><input type="checkbox" value="Stone removal (ESWL/PCNL)" /> Stone removal (ESWL/PCNL)</label><label class="chk"><input type="checkbox" value="Catheterization" /> Catheterization</label></div>
                        </div>
                        <div class="fld s1"><label class="lbl">BP / DM Management</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                        <div class="fld s1"><label class="lbl">Fluid Restriction</label><select class="form-control">
                                <option value="">--select--</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select></div>
                        <div class="fld s1"><label class="lbl">Supportive Care</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                        <div class="fld s1"><label class="lbl">Dietary Advice</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                        <div class="fld s1"><label class="lbl">Lifestyle Advice</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                    </div>
                </div>
                <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" placeholder="Remarks" rows="9"></textarea></div>

            </div>
        </section>
        <section class="ds-subsection" data-disease="kidney" data-title="Advice / Follow-up">
            <div class="bar">Advice / Follow-up (सलाह / फ़ॉलो-अप)<span class="tag">KIDNEY</span></div>
            <div class="sbody">
                <div class="row g2">
                    <div class="fld s1"><label class="lbl">Warning Signs Explained</label><select class="form-control">
                            <option value="">--select--</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select></div>
                    <div class="fld s1"><label class="lbl">Follow-up Date</label><input class="form-control" placeholder="" type="date" /></div>
                </div>
                <div class="row g2">
                    <div class="fld s1"><label class="lbl">Diet</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                    <div class="fld s1"><label class="lbl">Activity</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                </div>
                <div class="row g2">
                    <div class="fld s1"><label class="lbl">Next Investigations</label><input class="form-control" placeholder="" type="text" /></div>
                    <div class="fld s1"><label class="lbl">Referral</label><input class="form-control" placeholder="" type="text" />
                    </div>
                </div>
                <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" placeholder="Remarks" rows="9"></textarea></div>

            </div>
        </section>
    </div>
    <div class="ds-panel" data-ds-panel="cancer" hidden>
        <section class="ds-subsection" data-disease="cancer" data-title="Chief Complaints">
            <div class="bar">Chief Complaints (मुख्य शिकायतें)<span class="tag">CANCER</span></div>
            <div class="sbody">
                <div class="fld s1"><label class="lbl">Chief Complaints</label>
                    <div class="checks c4"><label class="chk"><input type="checkbox" value="Lump / mass" /> Lump / mass</label><label class="chk"><input type="checkbox" value="Ulcer (non-healing)" /> Ulcer (non-healing)</label><label class="chk"><input type="checkbox" value="Unexplained weight loss" /> Unexplained weight loss</label><label class="chk"><input type="checkbox" value="Persistent pain" /> Persistent pain</label><label class="chk"><input type="checkbox" value="Bleeding" /> Bleeding</label><label class="chk"><input type="checkbox" value="Dysphagia" /> Dysphagia</label><label class="chk"><input type="checkbox" value="Persistent cough / hemoptysis" /> Persistent cough /
                            hemoptysis</label><label class="chk"><input type="checkbox" value="Change in bowel habits" />
                            Change in bowel habits</label><label class="chk"><input type="checkbox" value="Blood in stool / urine" /> Blood in stool / urine</label><label class="chk"><input type="checkbox" value="Fatigue / weakness" /> Fatigue / weakness</label><label class="chk"><input type="checkbox" value="Fever (persistent)" /> Fever
                            (persistent)</label><label class="chk"><input type="checkbox" value="Night sweats" /> Night
                            sweats</label><label class="chk"><input type="checkbox" value="Lymph node enlargement" />
                            Lymph node enlargement</label><label class="chk"><input type="checkbox" value="Skin changes / pigmentation" /> Skin changes / pigmentation</label><label class="chk"><input type="checkbox" value="Hoarseness of voice" /> Hoarseness of voice</label><label class="chk"><input type="checkbox" value="Others" /> Others</label></div>
                </div>
                <div class="fld s1"><label class="lbl">Other complaints</label><input class="form-control" placeholder="Specify other complaints" type="text" /></div>
                <div class="row g2">
                    <div class="fld s1"><label class="lbl">Lump / mass (site)</label><input class="form-control" placeholder="" type="text" /></div>
                    <div class="fld s1"><label class="lbl">Bleeding (site)</label><input class="form-control" placeholder="" type="text" /></div>
                </div>
                <div class="fld s1"><label class="lbl">Duration &amp; Details</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" placeholder="Remarks" rows="9"></textarea></div>

            </div>
        </section>
        <section class="ds-subsection" data-disease="cancer" data-title="History — Risk Factors &amp;amp; Background">
            <div class="bar">History — Risk Factors &amp; Background (इतिहास)<span class="tag">CANCER</span></div>
            <div class="sbody">
                <div class="fld s1"><label class="lbl">HOPI: History of Present Illness</label><textarea class="form-control" placeholder="" rows="3"></textarea></div>
                <h4 class="sub">Risk Factors</h4>
                <div class="conds" style="--n:3">
                    <div class="chead">
                        <div class="ch">Family H/O Cancer</div>
                        <div class="ch">Tobacco</div>
                        <div class="ch">Alcohol</div>
                    </div>
                    <div class="cbody">
                        <div data-h="Family H/O Cancer"><select class="form-control">
                                <option value="">--select--</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Tobacco"><select class="form-control">
                                <option value="">--select--</option>
                                <option value="Smoker">Smoker</option>
                                <option value="Smokeless">Smokeless</option>
                                <option value="Never">Never</option>
                            </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Alcohol"><select class="form-control">
                                <option value="">--select--</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                    </div>
                </div>
                <div class="row g4">
                    <div class="fld s1"><label class="lbl">Relation</label><input class="form-control" placeholder="" type="text" /></div>
                    <div class="fld s1"><label class="lbl">Type</label><input class="form-control" placeholder="" type="text" />
                    </div>
                    <div class="fld s1"><label class="lbl">Pack-years</label><input class="form-control" placeholder="" type="text" /></div>
                    <div class="fld s1"><label class="lbl">Qty/week</label><input class="form-control" placeholder="" type="text" /></div>
                </div>
                <div class="fld s1"><label class="lbl">Occupational Exposure</label><input class="form-control" placeholder="" type="text" /></div>
                <div class="conds" style="--n:3">
                    <div class="chead">
                        <div class="ch">Radiation H/O</div>
                        <div class="ch">Hepatitis B/C / HIV</div>
                        <div class="ch">HPV / H. pylori</div>
                    </div>
                    <div class="cbody">
                        <div data-h="Radiation H/O"><select class="form-control">
                                <option value="">--select--</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Hepatitis B/C / HIV"><select class="form-control">
                                <option value="">--select--</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="HPV / H. pylori"><select class="form-control">
                                <option value="">--select--</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                    </div>
                </div>
                <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" placeholder="Remarks" rows="9"></textarea></div>

            </div>
        </section>
        <section class="ds-subsection" data-disease="cancer" data-title="Local / Tumour Examination">
            <div class="bar">Local / Tumour Examination (ट्यूमर परीक्षण)<span class="tag">CANCER</span></div>
            <div class="sbody">
                <div class="row g4">
                    <div class="fld s1"><label class="lbl">Site</label><input class="form-control" placeholder="" type="text" /></div>
                    <div class="fld s1"><label class="lbl">Size — L (cm)</label><input class="form-control" placeholder="cm" step="any" type="number" /></div>
                    <div class="fld s1"><label class="lbl">Size — W (cm)</label><input class="form-control" placeholder="cm" step="any" type="number" /></div>
                    <div class="fld s1"><label class="lbl">Size — H (cm)</label><input class="form-control" placeholder="cm" step="any" type="number" /></div>
                </div>
                <h4 class="sub">Inspection (निरीक्षण)</h4>
                <div class="conds" style="--n:3">
                    <div class="chead">
                        <div class="ch">Shape</div>
                        <div class="ch">Surface</div>
                        <div class="ch">Skin</div>
                    </div>
                    <div class="cbody">
                        <div data-h="Shape"><select class="form-control">
                                <option value="">--select--</option>
                                <option value="Round">Round</option>
                                <option value="Oval">Oval</option>
                                <option value="Irregular">Irregular</option>
                            </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Surface"><select class="form-control">
                                <option value="">--select--</option>
                                <option value="Smooth">Smooth</option>
                                <option value="Ulcerated">Ulcerated</option>
                                <option value="Cauliflower">Cauliflower</option>
                            </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Skin"><select class="form-control">
                                <option value="">--select--</option>
                                <option value="Normal">Normal</option>
                                <option value="Discolored">Discolored</option>
                                <option value="Fixed">Fixed</option>
                            </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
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
                        <div data-h="Consistency"><select class="form-control">
                                <option value="">--select--</option>
                                <option value="Soft">Soft</option>
                                <option value="Firm">Firm</option>
                                <option value="Hard">Hard</option>
                            </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Mobility"><select class="form-control">
                                <option value="">--select--</option>
                                <option value="Mobile">Mobile</option>
                                <option value="Fixed">Fixed</option>
                            </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Tenderness"><select class="form-control">
                                <option value="">--select--</option>
                                <option value="+">+</option>
                                <option value="−">−</option>
                            </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Temperature"><select class="form-control">
                                <option value="">--select--</option>
                                <option value="Warm">Warm</option>
                                <option value="Normal">Normal</option>
                            </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Margins"><select class="form-control">
                                <option value="">--select--</option>
                                <option value="Well-defined">Well-defined</option>
                                <option value="Ill-defined">Ill-defined</option>
                                <option value="Infiltrative">Infiltrative</option>
                            </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                    </div>
                </div>
                <h4 class="sub">Spread</h4>
                <div class="conds" style="--n:2">
                    <div class="chead">
                        <div class="ch">Regional LN</div>
                        <div class="ch">Distant Mets</div>
                    </div>
                    <div class="cbody">
                        <div data-h="Regional LN"><select class="form-control">
                                <option value="">--select--</option>
                                <option value="Not palpable">Not palpable</option>
                                <option value="Palpable">Palpable</option>
                            </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                        <div data-h="Distant Mets"><select class="form-control">
                                <option value="">--select--</option>
                                <option value="Suspected">Suspected</option>
                                <option value="Not suspected">Not suspected</option>
                            </select><textarea class="form-control" placeholder="Remarks" rows="3"></textarea></div>
                    </div>
                </div>
                <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" placeholder="Remarks" rows="9"></textarea></div>

            </div>
        </section>
        <section class="ds-subsection" data-disease="cancer" data-title="Ayurveda Assessment">
            <div class="bar">Ayurveda Assessment (आयुर्वेद परीक्षण - Arbuda / Granthi / Shopa)<span class="tag">CANCER</span></div>
            <div class="sbody">
                <h4 class="sub">Prakriti &amp; Dosha Analysis</h4>
                <div class="row g4">
                    <div class="fld s1"><label class="lbl">Prakriti</label><select class="form-control">
                            <option value="">--select--</option>
                            <option value="Vata">Vata</option>
                            <option value="Pitta">Pitta</option>
                            <option value="Kapha">Kapha</option>
                            <option value="Dwi-doshaja">Dwi-doshaja</option>
                            <option value="Sannipatika">Sannipatika</option>
                        </select></div>
                    <div class="fld s1"><label class="lbl">Vikriti (Vitiated)</label>
                        <div class="checks c3"><label class="chk"><input type="checkbox" value="Vata" /> Vata</label><label class="chk"><input type="checkbox" value="Pitta" />
                                Pitta</label><label class="chk"><input type="checkbox" value="Kapha" /> Kapha</label>
                        </div>
                    </div>
                    <div class="fld s1"><label class="lbl">Agni</label><select class="form-control">
                            <option value="">--select--</option>
                            <option value="Vishama">Vishama</option>
                            <option value="Tikshna">Tikshna</option>
                            <option value="Manda">Manda</option>
                            <option value="Sama">Sama</option>
                        </select></div>
                    <div class="fld s1"><label class="lbl">Ama</label><select class="form-control">
                            <option value="">--select--</option>
                            <option value="Ama present">Ama present</option>
                            <option value="Nirama">Nirama</option>
                        </select></div>
                </div>
                <div class="row g4">
                    <div class="fld s1"><label class="lbl">Roga / Rogi Bala</label><select class="form-control">
                            <option value="">--select--</option>
                            <option value="Pravara">Pravara</option>
                            <option value="Madhyama">Madhyama</option>
                            <option value="Avara">Avara</option>
                        </select></div>
                    <div class="fld s3"><label class="lbl">Srotas</label>
                        <div class="checks c4"><label class="chk"><input type="checkbox" value="Rasavaha" /> Rasavaha</label><label class="chk"><input type="checkbox" value="Raktavaha" /> Raktavaha</label><label class="chk"><input type="checkbox" value="Mamsavaha" /> Mamsavaha</label><label class="chk"><input type="checkbox" value="Medovaha" /> Medovaha</label></div>
                    </div>
                </div>
                <div class="fld s1"><label class="lbl">Dushya (Tissues Affected)</label>
                    <div class="checks c6"><label class="chk"><input type="checkbox" value="Medo Arbuda" /> Medo Arbuda</label><label class="chk"><input type="checkbox" value="Mamsa Arbuda" /> Mamsa Arbuda</label><label class="chk"><input type="checkbox" value="Rakta Arbuda" /> Rakta Arbuda</label><label class="chk"><input type="checkbox" value="Asthi Arbuda" /> Asthi Arbuda</label><label class="chk"><input type="checkbox" value="Majja Arbuda" /> Majja Arbuda</label><label class="chk"><input type="checkbox" value="Granthi (benign)" /> Granthi (benign)</label></div>
                </div>
                <div class="fld s1"><label class="lbl">Nidana (Etiology)</label>
                    <div class="checks c5"><label class="chk"><input type="checkbox" value="Tridosha vitiation" /> Tridosha vitiation</label><label class="chk"><input type="checkbox" value="Beeja dosha" /> Beeja dosha</label><label class="chk"><input type="checkbox" value="Manasika (mental)" /> Manasika (mental)</label><label class="chk"><input type="checkbox" value="Aharaja (dietary)" /> Aharaja (dietary)</label><label class="chk"><input type="checkbox" value="Vihara (lifestyle)" /> Vihara
                            (lifestyle)</label></div>
                </div>
                <div class="row g3">
                    <div class="fld s1"><label class="lbl">Samprapti</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                    <div class="fld s1"><label class="lbl">Nadi Pariksha</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                    <div class="fld s1"><label class="lbl">Jihva / Netra Pariksha</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                </div>
                <h4 class="sub">Grantha / Arbuda Lakshana</h4>
                <div class="row g3">
                    <div class="fld s1"><label class="lbl">Grantha Guna</label>
                        <div class="checks c2"><label class="chk"><input type="checkbox" value="Sthira" /> Sthira</label><label class="chk"><input type="checkbox" value="Sara" /> Sara</label><label class="chk"><input type="checkbox" value="Mahat" /> Mahat</label><label class="chk"><input type="checkbox" value="Alpam" /> Alpam</label></div>
                    </div>
                    <div class="fld s1"><label class="lbl">Vedana (Pain)</label><select class="form-control">
                            <option value="">--select--</option>
                            <option value="Bahurvedana">Bahurvedana</option>
                            <option value="Alpavedana">Alpavedana</option>
                            <option value="Nirvedana">Nirvedana</option>
                        </select></div>
                    <div class="fld s1"><label class="lbl">Ojas Status (Tridosha &amp; Agni Status)</label><select class="form-control">
                            <option value="">--select--</option>
                            <option value="Depleted">Depleted</option>
                            <option value="Partially depleted">Partially depleted</option>
                            <option value="Normal">Normal</option>
                        </select></div>
                </div>
                <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" placeholder="Remarks" rows="9"></textarea></div>

            </div>
        </section>
        <section class="ds-subsection" data-disease="cancer" data-title="Investigations">
            <div class="bar">Investigations (जाँच)<span class="tag">CANCER</span></div>
            <div class="sbody">
                <h4 class="sub">Histopathology / Biopsy</h4>
                <div class="row g4">
                    <div class="fld s1"><label class="lbl">Biopsy Site</label><input class="form-control" placeholder="" type="text" /></div>
                    <div class="fld s1"><label class="lbl">Histology</label><select class="form-control">
                            <option value="">--select--</option>
                            <option value="Adenocarcinoma">Adenocarcinoma</option>
                            <option value="Squamous cell">Squamous cell</option>
                            <option value="Sarcoma">Sarcoma</option>
                        </select></div>
                    <div class="fld s1"><label class="lbl">Histology (other)</label><input class="form-control" placeholder="" type="text" /></div>
                    <div class="fld s1"><label class="lbl">Grade</label><select class="form-control">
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
                            <td><input class="form-control" data-ds-lab="" data-ref="&lt;5" placeholder="Result" step="any" type="number" /></td>
                            <td>&lt;5 ng/mL</td>
                            <td><span class="flag" data-flag=""></span> </td>
                        </tr>
                        <tr>
                            <td>AFP</td>
                            <td><input class="form-control" data-ds-lab="" data-ref="&lt;10" placeholder="Result" step="any" type="number" /></td>
                            <td>&lt;10 ng/mL</td>
                            <td><span class="flag" data-flag=""></span> </td>
                        </tr>
                        <tr>
                            <td>CA 19-9</td>
                            <td><input class="form-control" data-ds-lab="" data-ref="&lt;37" placeholder="Result" step="any" type="number" /></td>
                            <td>&lt;37 U/mL</td>
                            <td><span class="flag" data-flag=""></span> </td>
                        </tr>
                        <tr>
                            <td>CA 125</td>
                            <td><input class="form-control" data-ds-lab="" data-ref="&lt;35" placeholder="Result" step="any" type="number" /></td>
                            <td>&lt;35 U/mL</td>
                            <td><span class="flag" data-flag=""></span> </td>
                        </tr>
                        <tr>
                            <td>CA 15-3</td>
                            <td><input class="form-control" data-ds-lab="" data-ref="&lt;30" placeholder="Result" step="any" type="number" /></td>
                            <td>&lt;30 U/mL</td>
                            <td><span class="flag" data-flag=""></span> </td>
                        </tr>
                        <tr>
                            <td>PSA</td>
                            <td><input class="form-control" data-ds-lab="" data-ref="&lt;4" placeholder="Result" step="any" type="number" /></td>
                            <td>&lt;4 ng/mL</td>
                            <td><span class="flag" data-flag=""></span> </td>
                        </tr>
                        <tr>
                            <td>β-hCG</td>
                            <td><input class="form-control" data-ds-lab="" data-ref="&lt;5" placeholder="Result" step="any" type="number" /></td>
                            <td>&lt;5 mIU/mL</td>
                            <td><span class="flag" data-flag=""></span> </td>
                        </tr>
                        <tr>
                            <td>Others</td>
                            <td><input class="form-control" placeholder="Test &amp; result" type="text" /></td>
                            <td></td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
                <div class="row g2">
                    <div class="fld s1"><label class="lbl">Imaging</label>
                        <div class="checks c3"><label class="chk"><input type="checkbox" value="CT Chest/Abd/Pelvis" /> CT Chest/Abd/Pelvis</label><label class="chk"><input type="checkbox" value="MRI (site)" /> MRI (site)</label><label class="chk"><input type="checkbox" value="PET-CT" /> PET-CT</label><label class="chk"><input type="checkbox" value="USG" /> USG</label><label class="chk"><input type="checkbox" value="Bone Scan" /> Bone Scan</label><label class="chk"><input type="checkbox" value="Endoscopy / Bronchoscopy" /> Endoscopy / Bronchoscopy</label></div>
                    </div>
                    <div class="fld s1"><label class="lbl">Molecular / IHC</label>
                        <div class="checks c4"><label class="chk"><input type="checkbox" value="ER / PR" /> ER / PR</label><label class="chk"><input type="checkbox" value="HER2" /> HER2</label><label class="chk"><input type="checkbox" value="Ki-67" />
                                Ki-67</label><label class="chk"><input type="checkbox" value="PD-L1" />
                                PD-L1</label><label class="chk"><input type="checkbox" value="EGFR / ALK" /> EGFR /
                                ALK</label><label class="chk"><input type="checkbox" value="MSI / MMR" /> MSI /
                                MMR</label><label class="chk"><input type="checkbox" value="BRCA 1/2" /> BRCA
                                1/2</label><label class="chk"><input type="checkbox" value="Others" /> Others</label>
                        </div>
                    </div>
                </div>
                <div class="fld s1"><label class="lbl">Others (specify)</label><input class="form-control" placeholder="" type="text" /></div>
                <h4 class="sub">TNM Staging</h4>
                <div class="row g4">
                    <div class="fld s1"><label class="lbl">T</label><input class="form-control" placeholder="" type="text" /></div>
                    <div class="fld s1"><label class="lbl">N</label><input class="form-control" placeholder="" type="text" /></div>
                    <div class="fld s1"><label class="lbl">M</label><input class="form-control" placeholder="" type="text" /></div>
                    <div class="fld s1"><label class="lbl">Stage</label><select class="form-control">
                            <option value="">--select--</option>
                            <option value="I">I</option>
                            <option value="II">II</option>
                            <option value="III">III</option>
                            <option value="IV">IV</option>
                        </select></div>
                </div>
                <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" placeholder="Remarks" rows="9"></textarea></div>

            </div>
        </section>
        <section class="ds-subsection" data-disease="cancer" data-title="Treatment Plan">
            <div class="bar">Treatment Plan (चिकित्सा योजना)<span class="tag">CANCER</span></div>
            <div class="sbody">
                <div class="row g2">
                    <div class="panel">
                        <h4 class="sub">🌿 Ayurveda Treatment (Supportive / Palliative)</h4>
                        <div class="fld s1"><label class="lbl">Shodhana / Shamana</label>
                            <div class="checks c2"><label class="chk"><input type="checkbox" value="Shamana Chikitsa" /> Shamana Chikitsa</label><label class="chk"><input type="checkbox" value="Rasayana (immunity)" /> Rasayana (immunity)</label><label class="chk"><input type="checkbox" value="Shodhana (if fit)" /> Shodhana (if
                                    fit)</label><label class="chk"><input type="checkbox" value="Vajikarana" />
                                    Vajikarana</label><label class="chk"><input type="checkbox" value="Manasika Chikitsa" /> Manasika Chikitsa</label><label class="chk"><input type="checkbox" value="Panchakarma (modified)" /> Panchakarma (modified)</label></div>
                        </div>
                        <div class="fld s1"><label class="lbl">Internal Medicine</label><textarea class="form-control" placeholder="" rows="3"></textarea></div>
                        <div class="fld s1"><label class="lbl">External Applications</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                        <div class="fld s1"><label class="lbl">Pathya / Ahara (Diet)</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                        <div class="fld s1"><label class="lbl">Apathya (Avoid)</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                        <div class="fld s1"><label class="lbl">Vihara / Lifestyle</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                        <div class="fld s1"><label class="lbl">Rasayana / Immunomodulators</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                        <div class="fld s1"><label class="lbl">Yoga / Meditation</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                    </div>
                    <div class="panel">
                        <h4 class="sub">⚖ Modern Oncology Treatment</h4>
                        <div class="fld s1"><label class="lbl">Treatment Modality</label>
                            <div class="checks c2"><label class="chk"><input type="checkbox" value="Surgery" /> Surgery</label><label class="chk"><input type="checkbox" value="Chemotherapy" /> Chemotherapy</label><label class="chk"><input type="checkbox" value="Radiotherapy" /> Radiotherapy</label><label class="chk"><input type="checkbox" value="Immunotherapy" />
                                    Immunotherapy</label><label class="chk"><input type="checkbox" value="Targeted Therapy" /> Targeted Therapy</label><label class="chk"><input type="checkbox" value="Hormonal Therapy" /> Hormonal Therapy</label><label class="chk"><input type="checkbox" value="Palliative Care" /> Palliative Care</label><label class="chk"><input type="checkbox" value="Clinical Trial" /> Clinical Trial</label>
                            </div>
                        </div>
                        <div class="fld s1"><label class="lbl">Regimen / Protocol</label><textarea class="form-control" placeholder="" rows="3"></textarea></div>
                        <div class="fld s1"><label class="lbl">Cycle No.</label><input class="form-control" placeholder="" type="text" />
                        </div>
                        <div class="fld s1"><label class="lbl">Supportive Care</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                        <div class="fld s1"><label class="lbl">Pain Management</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                        <div class="fld s1"><label class="lbl">Nutritional Support</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                    </div>
                </div>
                <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" placeholder="Remarks" rows="9"></textarea></div>

            </div>
        </section>
        <section class="ds-subsection" data-disease="cancer" data-title="Advice / Follow-up">
            <div class="bar">Advice / Follow-up (सलाह / फ़ॉलो-अप)<span class="tag">CANCER</span></div>
            <div class="sbody">
                <div class="row g2">
                    <div class="fld s1"><label class="lbl">Warning Signs Explained</label><select class="form-control">
                            <option value="">--select--</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select></div>
                    <div class="fld s1"><label class="lbl">Follow-up Date</label><input class="form-control" placeholder="" type="date" /></div>
                </div>
                <div class="row g2">
                    <div class="fld s1"><label class="lbl">Diet</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                    <div class="fld s1"><label class="lbl">Activity</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                </div>
                <div class="row g2">
                    <div class="fld s1"><label class="lbl">Next Investigations</label><input class="form-control" placeholder="" type="text" /></div>
                    <div class="fld s1"><label class="lbl">Referral</label><input class="form-control" placeholder="" type="text" />
                    </div>
                </div>
                <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" placeholder="Remarks" rows="9"></textarea></div>

            </div>
        </section>
    </div>
    <div class="ds-panel" data-ds-panel="skin" hidden>
        <section class="ds-subsection" data-disease="skin" data-title="Chief Complaints">
            <div class="bar">Chief Complaints (मुख्य शिकायतें)<span class="tag">SKIN</span></div>
            <div class="sbody">
                <div class="fld s1"><label class="lbl">Chief Complaints</label>
                    <div class="checks c4"><label class="chk"><input type="checkbox" value="Rash / eruption" /> Rash / eruption</label><label class="chk"><input type="checkbox" value="Pruritus (itching)" /> Pruritus (itching)</label><label class="chk"><input type="checkbox" value="Scaling / flaking" /> Scaling / flaking</label><label class="chk"><input type="checkbox" value="Discoloration" /> Discoloration</label><label class="chk"><input type="checkbox" value="Vesicles / bullae" /> Vesicles / bullae</label><label class="chk"><input type="checkbox" value="Pustules" /> Pustules</label><label class="chk"><input type="checkbox" value="Ulceration" /> Ulceration</label><label class="chk"><input type="checkbox" value="Nodule / mass" /> Nodule / mass</label><label class="chk"><input type="checkbox" value="Hair loss (alopecia)" /> Hair loss
                            (alopecia)</label><label class="chk"><input type="checkbox" value="Nail changes" /> Nail
                            changes</label><label class="chk"><input type="checkbox" value="Pigmentation changes" />
                            Pigmentation changes</label><label class="chk"><input type="checkbox" value="Depigmentation" /> Depigmentation</label><label class="chk"><input type="checkbox" value="Burning sensation" /> Burning sensation</label><label class="chk"><input type="checkbox" value="Pain at lesion site" /> Pain at lesion site</label><label class="chk"><input type="checkbox" value="Oozing / discharge" /> Oozing / discharge</label><label class="chk"><input type="checkbox" value="Others" /> Others</label></div>
                </div>
                <div class="fld s1"><label class="lbl">Other complaints</label><input class="form-control" placeholder="Specify other complaints" type="text" /></div>
                <div class="fld s1"><label class="lbl">Duration &amp; Details</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" placeholder="Remarks" rows="9"></textarea></div>

            </div>
        </section>
        <section class="ds-subsection" data-disease="skin" data-title="History">
            <div class="bar">History (इतिहास)<span class="tag">SKIN</span></div>
            <div class="sbody">
                <div class="fld s1"><label class="lbl">HOPI (onset, progression)</label><textarea class="form-control" placeholder="" rows="3"></textarea></div>
                <div class="row g3">
                    <div class="fld s1"><label class="lbl">Aggravating Factors</label>
                        <div class="checks c3"><label class="chk"><input type="checkbox" value="Sun" /> Sun</label><label class="chk"><input type="checkbox" value="Heat" /> Heat</label><label class="chk"><input type="checkbox" value="Stress" /> Stress</label><label class="chk"><input type="checkbox" value="Food" /> Food</label><label class="chk"><input type="checkbox" value="Drugs" /> Drugs</label><label class="chk"><input type="checkbox" value="Season" /> Season</label></div>
                    </div>
                    <div class="fld s1"><label class="lbl">Personal H/O Atopy</label>
                        <div class="checks c1"><label class="chk"><input type="checkbox" value="Asthma" /> Asthma</label><label class="chk"><input type="checkbox" value="Allergic rhinitis" /> Allergic rhinitis</label><label class="chk"><input type="checkbox" value="Eczema" /> Eczema</label></div>
                    </div>
                    <div class="fld s1"><label class="lbl">Systemic Symptoms</label>
                        <div class="checks c1"><label class="chk"><input type="checkbox" value="Fever" /> Fever</label><label class="chk"><input type="checkbox" value="Joint pain" /> Joint pain</label><label class="chk"><input type="checkbox" value="Weight loss" /> Weight loss</label></div>
                    </div>
                </div>
                <div class="row g2">
                    <div class="fld s1"><label class="lbl">Previous Treatment</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                    <div class="fld s1"><label class="lbl">Drug Allergies</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                </div>
                <div class="row g2">
                    <div class="fld s1"><label class="lbl">Family H/O Skin Disease</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                    <div class="fld s1"><label class="lbl">Occupation / Exposures</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                </div>
                <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" placeholder="Remarks" rows="9"></textarea></div>

            </div>
        </section>
        <section class="ds-subsection" data-disease="skin" data-title="General Examination">
            <div class="bar">General Examination (सामान्य परीक्षण)<span class="tag">SKIN</span></div>
            <div class="sbody">
                <div class="fld s1"><label class="lbl">Findings</label>
                    <div class="checks c4"><label class="chk"><input type="checkbox" value="Pallor" /> Pallor</label><label class="chk"><input type="checkbox" value="Icterus" /> Icterus</label><label class="chk"><input type="checkbox" value="Lymphadenopathy" /> Lymphadenopathy</label><label class="chk"><input type="checkbox" value="Hepatomegaly" /> Hepatomegaly</label><label class="chk"><input type="checkbox" value="Splenomegaly" /> Splenomegaly</label><label class="chk"><input type="checkbox" value="Joint swelling" /> Joint swelling</label><label class="chk"><input type="checkbox" value="Mucosal lesions" /> Mucosal lesions</label><label class="chk"><input type="checkbox" value="Oral ulcers" /> Oral ulcers</label><label class="chk"><input type="checkbox" value="Genital lesions" /> Genital
                            lesions</label><label class="chk"><input type="checkbox" value="Fever" />
                            Fever</label><label class="chk"><input type="checkbox" value="Clubbing" />
                            Clubbing</label><label class="chk"><input type="checkbox" value="Thyroid enlargement" /> Thyroid enlargement</label><label class="chk"><input type="checkbox" value="Peripheral neuropathy" /> Peripheral neuropathy</label><label class="chk"><input type="checkbox" value="Anaemia signs" /> Anaemia signs</label><label class="chk"><input type="checkbox" value="Generalized edema" /> Generalized
                            edema</label><label class="chk"><input type="checkbox" value="Others" /> Others</label>
                    </div>
                </div>
                <div class="fld s1"><label class="lbl">Others (specify)</label><input class="form-control" placeholder="" type="text" /></div>
                <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" placeholder="Remarks" rows="9"></textarea></div>

            </div>
        </section>
        <section class="ds-subsection" data-disease="skin" data-title="Cutaneous Examination — Lesion Assessment">
            <div class="bar">Cutaneous Examination — Lesion Assessment (त्वचा परीक्षण)<span class="tag">SKIN</span></div>
            <div class="sbody">
                <div class="fld s1"><label class="lbl">Primary Lesion</label>
                    <div class="checks c6"><label class="chk"><input type="checkbox" value="Macule" /> Macule</label><label class="chk"><input type="checkbox" value="Papule" /> Papule</label><label class="chk"><input type="checkbox" value="Nodule" /> Nodule</label><label class="chk"><input type="checkbox" value="Plaque" /> Plaque</label><label class="chk"><input type="checkbox" value="Vesicle" /> Vesicle</label><label class="chk"><input type="checkbox" value="Bulla" /> Bulla</label><label class="chk"><input type="checkbox" value="Pustule" /> Pustule</label><label class="chk"><input type="checkbox" value="Wheal" /> Wheal</label><label class="chk"><input type="checkbox" value="Scale" />
                            Scale</label><label class="chk"><input type="checkbox" value="Crust" />
                            Crust</label><label class="chk"><input type="checkbox" value="Ulcer" />
                            Ulcer</label><label class="chk"><input type="checkbox" value="Fissure" />
                            Fissure</label></div>
                </div>
                <div class="fld s1"><label class="lbl">Secondary Lesion</label>
                    <div class="checks c4"><label class="chk"><input type="checkbox" value="Erosion" /> Erosion</label><label class="chk"><input type="checkbox" value="Excoriation" /> Excoriation</label><label class="chk"><input type="checkbox" value="Lichenification" /> Lichenification</label><label class="chk"><input type="checkbox" value="Scar" /> Scar</label><label class="chk"><input type="checkbox" value="Atrophy" /> Atrophy</label><label class="chk"><input type="checkbox" value="Pigmentation" /> Pigmentation</label><label class="chk"><input type="checkbox" value="Depigmentation" /> Depigmentation</label>
                    </div>
                </div>
                <div class="fld s1"><label class="lbl">Distribution</label>
                    <div class="checks c5"><label class="chk"><input type="checkbox" value="Localized" /> Localized</label><label class="chk"><input type="checkbox" value="Generalized" /> Generalized</label><label class="chk"><input type="checkbox" value="Symmetrical" /> Symmetrical</label><label class="chk"><input type="checkbox" value="Asymmetrical" />
                            Asymmetrical</label><label class="chk"><input type="checkbox" value="Flexural" />
                            Flexural</label><label class="chk"><input type="checkbox" value="Extensor" />
                            Extensor</label><label class="chk"><input type="checkbox" value="Photo-distributed" /> Photo-distributed</label><label class="chk"><input type="checkbox" value="Dermatomal" /> Dermatomal</label><label class="chk"><input type="checkbox" value="Acral" /> Acral</label></div>
                </div>
                <div class="fld s1"><label class="lbl">Sites Involved</label>
                    <div class="checks c5"><label class="chk"><input type="checkbox" value="Scalp" /> Scalp</label><label class="chk"><input type="checkbox" value="Face" />
                            Face</label><label class="chk"><input type="checkbox" value="Trunk" /> Trunk</label><label class="chk"><input type="checkbox" value="Upper limbs" /> Upper limbs</label><label class="chk"><input type="checkbox" value="Lower limbs" /> Lower limbs</label><label class="chk"><input type="checkbox" value="Palms/Soles" /> Palms/Soles</label><label class="chk"><input type="checkbox" value="Genital" /> Genital</label><label class="chk"><input type="checkbox" value="Intertriginous" /> Intertriginous</label><label class="chk"><input type="checkbox" value="Mucosa" /> Mucosa</label></div>
                </div>
                <div class="fld s1"><label class="lbl">Configuration</label>
                    <div class="checks c4"><label class="chk"><input type="checkbox" value="Annular" /> Annular</label><label class="chk"><input type="checkbox" value="Linear" /> Linear</label><label class="chk"><input type="checkbox" value="Grouped" /> Grouped</label><label class="chk"><input type="checkbox" value="Disseminated" /> Disseminated</label><label class="chk"><input type="checkbox" value="Target/Iris" /> Target/Iris</label><label class="chk"><input type="checkbox" value="Polycyclic" /> Polycyclic</label><label class="chk"><input type="checkbox" value="Serpiginous" /> Serpiginous</label>
                    </div>
                </div>
                <div class="fld s1"><label class="lbl">Colour</label>
                    <div class="checks c4"><label class="chk"><input type="checkbox" value="Erythematous" /> Erythematous</label><label class="chk"><input type="checkbox" value="Hyperpigmented" /> Hyperpigmented</label><label class="chk"><input type="checkbox" value="Hypopigmented" /> Hypopigmented</label><label class="chk"><input type="checkbox" value="Flesh coloured" /> Flesh coloured</label><label class="chk"><input type="checkbox" value="Violaceous" /> Violaceous</label><label class="chk"><input type="checkbox" value="Yellow" /> Yellow</label><label class="chk"><input type="checkbox" value="Brown/Black" /> Brown/Black</label></div>
                </div>
                <div class="row g4">
                    <div class="fld s1"><label class="lbl">Size — L (cm)</label><input class="form-control" placeholder="cm" step="any" type="number" /></div>
                    <div class="fld s1"><label class="lbl">Size — W (cm)</label><input class="form-control" placeholder="cm" step="any" type="number" /></div>
                    <div class="fld s1"><label class="lbl">Number</label><input class="form-control" placeholder="" type="number" />
                    </div>
                    <div class="fld s1"><label class="lbl">BSA (%)</label><input class="form-control" placeholder="%" step="any" type="number" /></div>
                </div>
                <div class="fld s1"><label class="lbl">Special Signs</label>
                    <div class="checks c6"><label class="chk"><input type="checkbox" value="Auspitz" /> Auspitz</label><label class="chk"><input type="checkbox" value="Darier" /> Darier</label><label class="chk"><input type="checkbox" value="Nikolsky" /> Nikolsky</label><label class="chk"><input type="checkbox" value="Koebner" /> Koebner</label><label class="chk"><input type="checkbox" value="Wickham striae" /> Wickham striae</label><label class="chk"><input type="checkbox" value="Diascopy" /> Diascopy</label></div>
                </div>
                <div class="fld s1"><label class="lbl">Dermoscopy Findings</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                <div class="row g2">
                    <div class="fld s1"><label class="lbl">Hair Examination</label>
                        <div class="checks c2"><label class="chk"><input type="checkbox" value="Alopecia areata" /> Alopecia areata</label><label class="chk"><input type="checkbox" value="Telogen effluvium" /> Telogen effluvium</label><label class="chk"><input type="checkbox" value="AGA" /> AGA</label><label class="chk"><input type="checkbox" value="Tinea capitis" /> Tinea capitis</label><label class="chk"><input type="checkbox" value="Scarring" /> Scarring</label><label class="chk"><input type="checkbox" value="Normal" /> Normal</label></div>
                    </div>
                    <div class="fld s1"><label class="lbl">Nail Examination</label>
                        <div class="checks c2"><label class="chk"><input type="checkbox" value="Pitting" /> Pitting</label><label class="chk"><input type="checkbox" value="Onycholysis" /> Onycholysis</label><label class="chk"><input type="checkbox" value="Subungual hyperkeratosis" /> Subungual hyperkeratosis</label><label class="chk"><input type="checkbox" value="Oil drop" /> Oil drop</label><label class="chk"><input type="checkbox" value="Leukonychia" /> Leukonychia</label><label class="chk"><input type="checkbox" value="Clubbing" /> Clubbing</label><label class="chk"><input type="checkbox" value="Normal" /> Normal</label></div>
                    </div>
                </div>
                <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" placeholder="Remarks" rows="9"></textarea></div>

            </div>
        </section>
        <section class="ds-subsection" data-disease="skin" data-title="Ayurveda Assessment">
            <div class="bar">Ayurveda Assessment (आयुर्वेद परीक्षण - Twak / Kushtha / Charmaroga)<span class="tag">SKIN</span></div>
            <div class="sbody">
                <h4 class="sub">Prakriti &amp; Dosha Analysis</h4>
                <div class="row g4">
                    <div class="fld s1"><label class="lbl">Prakriti</label><select class="form-control">
                            <option value="">--select--</option>
                            <option value="Vata">Vata</option>
                            <option value="Pitta">Pitta</option>
                            <option value="Kapha">Kapha</option>
                            <option value="Dwi-doshaja">Dwi-doshaja</option>
                            <option value="Sannipatika">Sannipatika</option>
                        </select></div>
                    <div class="fld s1"><label class="lbl">Vikriti (Vitiated)</label>
                        <div class="checks c3"><label class="chk"><input type="checkbox" value="Vata" /> Vata</label><label class="chk"><input type="checkbox" value="Pitta" />
                                Pitta</label><label class="chk"><input type="checkbox" value="Kapha" /> Kapha</label>
                        </div>
                    </div>
                    <div class="fld s1"><label class="lbl">Agni</label><select class="form-control">
                            <option value="">--select--</option>
                            <option value="Vishama">Vishama</option>
                            <option value="Tikshna">Tikshna</option>
                            <option value="Manda">Manda</option>
                            <option value="Sama">Sama</option>
                        </select></div>
                    <div class="fld s1"><label class="lbl">Ama</label><select class="form-control">
                            <option value="">--select--</option>
                            <option value="Ama present">Ama present</option>
                            <option value="Nirama">Nirama</option>
                        </select></div>
                </div>
                <div class="row g4">
                    <div class="fld s1"><label class="lbl">Roga / Rogi Bala</label><select class="form-control">
                            <option value="">--select--</option>
                            <option value="Pravara">Pravara</option>
                            <option value="Madhyama">Madhyama</option>
                            <option value="Avara">Avara</option>
                        </select></div>
                    <div class="fld s3"><label class="lbl">Srotas</label>
                        <div class="checks c3"><label class="chk"><input type="checkbox" value="Rasavaha" /> Rasavaha</label><label class="chk"><input type="checkbox" value="Raktavaha" /> Raktavaha</label><label class="chk"><input type="checkbox" value="Swedavaha" /> Swedavaha</label></div>
                    </div>
                </div>
                <div class="fld s1"><label class="lbl">Dushya (Tissues Affected)</label>
                    <div class="checks c6"><label class="chk"><input type="checkbox" value="Twak (Skin)" /> Twak (Skin)</label><label class="chk"><input type="checkbox" value="Rasa" /> Rasa</label><label class="chk"><input type="checkbox" value="Rakta" />
                            Rakta</label><label class="chk"><input type="checkbox" value="Mamsa" />
                            Mamsa</label><label class="chk"><input type="checkbox" value="Lohita (Blood)" /> Lohita
                            (Blood)</label><label class="chk"><input type="checkbox" value="Ambu (Lymph)" /> Ambu
                            (Lymph)</label></div>
                </div>
                <div class="fld s1"><label class="lbl">Nidana (Etiology)</label>
                    <div class="checks c5"><label class="chk"><input type="checkbox" value="Virudhahara" /> Virudhahara</label><label class="chk"><input type="checkbox" value="Asatmya" /> Asatmya</label><label class="chk"><input type="checkbox" value="Krimi (infection)" /> Krimi (infection)</label><label class="chk"><input type="checkbox" value="Manasika (stress)" /> Manasika (stress)</label><label class="chk"><input type="checkbox" value="Ritu (seasonal)" /> Ritu (seasonal)</label></div>
                </div>
                <div class="row g3">
                    <div class="fld s1"><label class="lbl">Samprapti</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                    <div class="fld s1"><label class="lbl">Nadi Pariksha</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                    <div class="fld s1"><label class="lbl">Jihva / Netra Pariksha</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                </div>
                <h4 class="sub">Kushtha Classification</h4>
                <div class="fld s1"><label class="lbl">Type</label>
                    <div class="checks c4"><label class="chk"><input type="checkbox" value="Kapardichchharda" /> Kapardichchharda</label><label class="chk"><input type="checkbox" value="Kitibha" /> Kitibha</label><label class="chk"><input type="checkbox" value="Sidhma" /> Sidhma</label><label class="chk"><input type="checkbox" value="Pama" /> Pama</label><label class="chk"><input type="checkbox" value="Dadru" /> Dadru</label><label class="chk"><input type="checkbox" value="Visphota" /> Visphota</label><label class="chk"><input type="checkbox" value="Vivarana" /> Vivarana</label><label class="chk"><input type="checkbox" value="Ekakushta" /> Ekakushta</label></div>
                </div>
                <div class="fld s1"><label class="lbl">Twak Pariksha</label>
                    <div class="checks c6"><label class="chk"><input type="checkbox" value="Ruksha" /> Ruksha</label><label class="chk"><input type="checkbox" value="Snigdha" /> Snigdha</label><label class="chk"><input type="checkbox" value="Ushna" /> Ushna</label><label class="chk"><input type="checkbox" value="Sheeta" />
                            Sheeta</label><label class="chk"><input type="checkbox" value="Sthula" />
                            Sthula</label><label class="chk"><input type="checkbox" value="Sukshma" /> Sukshma</label>
                    </div>
                </div>
                <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" placeholder="Remarks" rows="9"></textarea></div>

            </div>
        </section>
        <section class="ds-subsection" data-disease="skin" data-title="Investigations">
            <div class="bar">Investigations (जाँच)<span class="tag">SKIN</span></div>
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
                            <td>CBC</td>
                            <td><input class="form-control" placeholder="Result" type="text" /></td>
                            <td>—</td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>ESR / CRP</td>
                            <td class="lab-multi"><input class="form-control" data-ds-lab="" data-ref="&lt;20" placeholder="ESR" step="any" type="number" /><input class="form-control" data-ds-lab="" data-ref="&lt;6" placeholder="CRP" step="any" type="number" /></td>
                            <td>&lt;20 / &lt;6</td>
                            <td><span class="flag" data-flag=""></span> <span class="flag" data-flag=""></span>
                            </td>
                        </tr>
                        <tr>
                            <td>Total IgE</td>
                            <td><input class="form-control" data-ds-lab="" data-ref="&lt;100" placeholder="Result" step="any" type="number" /></td>
                            <td>&lt;100 IU/mL</td>
                            <td><span class="flag" data-flag=""></span> </td>
                        </tr>
                        <tr>
                            <td>LFT</td>
                            <td><input class="form-control" placeholder="Result" type="text" /></td>
                            <td>—</td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>KFT</td>
                            <td><input class="form-control" placeholder="Result" type="text" /></td>
                            <td>—</td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>Fasting Glucose</td>
                            <td><input class="form-control" data-ds-lab="" data-ref="70–100" placeholder="Result" step="any" type="number" /></td>
                            <td>70–100</td>
                            <td><span class="flag" data-flag=""></span> </td>
                        </tr>
                        <tr>
                            <td>TSH</td>
                            <td><input class="form-control" data-ds-lab="" data-ref="0.4–4.0" placeholder="Result" step="any" type="number" /></td>
                            <td>0.4–4.0</td>
                            <td><span class="flag" data-flag=""></span> </td>
                        </tr>
                        <tr>
                            <td>Vitamin D</td>
                            <td><input class="form-control" data-ds-lab="" data-ref="30–100" placeholder="Result" step="any" type="number" /></td>
                            <td>30–100</td>
                            <td><span class="flag" data-flag=""></span> </td>
                        </tr>
                        <tr>
                            <td>Vitamin B12</td>
                            <td><input class="form-control" data-ds-lab="" data-ref="200–900" placeholder="Result" step="any" type="number" /></td>
                            <td>200–900</td>
                            <td><span class="flag" data-flag=""></span> </td>
                        </tr>
                        <tr>
                            <td>ANA (if indicated)</td>
                            <td><select class="form-control" data-ds-lab="" data-ref="Negative">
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
                        <div class="checks c4"><label class="chk"><input type="checkbox" value="KOH Mount" /> KOH Mount</label><label class="chk"><input type="checkbox" value="Skin Scraping" /> Skin Scraping</label><label class="chk"><input type="checkbox" value="Tzanck Smear" /> Tzanck Smear</label><label class="chk"><input type="checkbox" value="Gram Stain" /> Gram Stain</label><label class="chk"><input type="checkbox" value="Culture &amp; Sensitivity" /> Culture &amp; Sensitivity</label><label class="chk"><input type="checkbox" value="Wood's Lamp" /> Wood's
                                Lamp</label><label class="chk"><input type="checkbox" value="AFB (Leprosy)" /> AFB
                                (Leprosy)</label><label class="chk"><input type="checkbox" value="VDRL / RPR" /> VDRL /
                                RPR</label></div>
                    </div>
                    <div class="fld s1"><label class="lbl">Allergy Testing</label>
                        <div class="checks c2"><label class="chk"><input type="checkbox" value="Patch Test" /> Patch Test</label><label class="chk"><input type="checkbox" value="Prick Test" /> Prick Test</label><label class="chk"><input type="checkbox" value="Specific IgE" /> Specific IgE</label><label class="chk"><input type="checkbox" value="SPT (Food)" /> SPT (Food)</label></div>
                    </div>
                </div>
                <div class="row g3">
                    <div class="fld s2"><label class="lbl">Histopathology / Other</label>
                        <div class="checks c4"><label class="chk"><input type="checkbox" value="Skin Biopsy" /> Skin Biopsy</label><label class="chk"><input type="checkbox" value="Direct Immunofluorescence" /> Direct Immunofluorescence</label><label class="chk"><input type="checkbox" value="ELISA / Serology" /> ELISA / Serology</label><label class="chk"><input type="checkbox" value="Others" /> Others</label></div>
                    </div>
                    <div class="fld s1"><label class="lbl">Others (specify)</label><input class="form-control" placeholder="" type="text" /></div>
                </div>
                <div class="row g2">
                    <div class="fld s1"><label class="lbl">Severity Score</label><select class="form-control">
                            <option value="">--select--</option>
                            <option value="PASI">PASI</option>
                            <option value="SCORAD">SCORAD</option>
                            <option value="DLQI">DLQI</option>
                            <option value="BS">BS</option>
                        </select></div>
                    <div class="fld s1"><label class="lbl">Score Value</label><input class="form-control" placeholder="" type="text" /></div>
                </div>
                <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" placeholder="Remarks" rows="9"></textarea></div>

            </div>
        </section>
        <section class="ds-subsection" data-disease="skin" data-title="Diagnosis">
            <div class="bar">Diagnosis (निदान)<span class="tag">SKIN</span></div>
            <div class="sbody">
                <div class="row g2">
                    <div class="panel">
                        <h4 class="sub">🌿 Ayurveda Diagnosis</h4>
                        <div class="fld s1"><label class="lbl">Roga Nidana</label><input class="form-control" placeholder="" type="text" /></div>
                        <div class="fld s1"><label class="lbl">Roga (Disease)</label>
                            <div class="checks c2"><label class="chk"><input type="checkbox" value="Kushtha" /> Kushtha</label><label class="chk"><input type="checkbox" value="Pama" /> Pama</label><label class="chk"><input type="checkbox" value="Dadru" />
                                    Dadru</label><label class="chk"><input type="checkbox" value="Kitibha" />
                                    Kitibha</label><label class="chk"><input type="checkbox" value="Sidhma" />
                                    Sidhma</label><label class="chk"><input type="checkbox" value="Visphota" />
                                    Visphota</label><label class="chk"><input type="checkbox" value="Vivarana" />
                                    Vivarana</label><label class="chk"><input type="checkbox" value="Charmadala" />
                                    Charmadala</label></div>
                        </div>
                        <div class="fld s1"><label class="lbl">Other</label><input class="form-control" placeholder="" type="text" /></div>
                        <div class="fld s1"><label class="lbl">Kushtha Type</label><select class="form-control">
                                <option value="">--select--</option>
                                <option value="Maha Kushtha (7)">Maha Kushtha (7)</option>
                                <option value="Kshudra Kushtha (11)">Kshudra Kushtha (11)</option>
                            </select></div>
                        <div class="fld s1"><label class="lbl">Upadrava</label><input class="form-control" placeholder="" type="text" /></div>
                        <div class="fld s1"><label class="lbl">Samprapti Ghataka</label><input class="form-control" placeholder="" type="text" /></div>
                        <div class="fld s1"><label class="lbl">Chikitsa Sutra</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                    </div>
                    <div class="panel">
                        <h4 class="sub">⚖ Modern Diagnosis</h4>
                        <div class="fld s1"><label class="lbl">Provisional Diagnosis</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                        <div class="fld s1"><label class="lbl">Differential Diagnosis</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                        <div class="fld s1"><label class="lbl">Etiology</label>
                            <div class="checks c2"><label class="chk"><input type="checkbox" value="Infectious" /> Infectious</label><label class="chk"><input type="checkbox" value="Autoimmune" /> Autoimmune</label><label class="chk"><input type="checkbox" value="Allergic" /> Allergic</label><label class="chk"><input type="checkbox" value="Drug-induced" /> Drug-induced</label><label class="chk"><input type="checkbox" value="Neoplastic" /> Neoplastic</label></div>
                        </div>
                        <div class="fld s1"><label class="lbl">ICD Code</label><input class="form-control" placeholder="" type="text" />
                        </div>
                    </div>
                </div>
                <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" placeholder="Remarks" rows="9"></textarea></div>

            </div>
        </section>
        <section class="ds-subsection" data-disease="skin" data-title="Treatment Plan">
            <div class="bar">Treatment Plan (चिकित्सा योजना)<span class="tag">SKIN</span></div>
            <div class="sbody">
                <div class="row g2">
                    <div class="panel">
                        <h4 class="sub">🌿 Ayurveda Treatment Plan</h4>
                        <div class="fld s1"><label class="lbl">Shodhana / Shamana</label>
                            <div class="checks c2"><label class="chk"><input type="checkbox" value="Vamana" /> Vamana</label><label class="chk"><input type="checkbox" value="Virechana" /> Virechana</label><label class="chk"><input type="checkbox" value="Raktamokshana" /> Raktamokshana</label><label class="chk"><input type="checkbox" value="Lepa (external paste)" /> Lepa (external
                                    paste)</label><label class="chk"><input type="checkbox" value="Abhyanga (oil)" />
                                    Abhyanga (oil)</label><label class="chk"><input type="checkbox" value="Swedana" />
                                    Swedana</label><label class="chk"><input type="checkbox" value="Takra Dhara" />
                                    Takra Dhara</label><label class="chk"><input type="checkbox" value="Kashaya Dhara" /> Kashaya Dhara</label><label class="chk"><input type="checkbox" value="Shamana Chikitsa" /> Shamana Chikitsa</label><label class="chk"><input type="checkbox" value="Rasayana" /> Rasayana</label></div>
                        </div>
                        <div class="fld s1"><label class="lbl">Internal Medicine</label><textarea class="form-control" placeholder="" rows="3"></textarea></div>
                        <div class="fld s1"><label class="lbl">External Applications</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                        <div class="fld s1"><label class="lbl">Pathya / Ahara (Diet)</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                        <div class="fld s1"><label class="lbl">Apathya (Avoid)</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                        <div class="fld s1"><label class="lbl">Vihara / Lifestyle</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                    </div>
                    <div class="panel">
                        <h4 class="sub">⚖ Modern Treatment Plan</h4>
                        <h4 class="sub">Pharmacotherapy (Topical / Systemic)</h4>
                        <div class="fld s1"><label class="lbl">Topical</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                        <div class="fld s1"><label class="lbl">Systemic</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                        <div class="fld s1"><label class="lbl">Procedures</label>
                            <div class="checks c2"><label class="chk"><input type="checkbox" value="Phototherapy (UVB/PUVA)" /> Phototherapy (UVB/PUVA)</label><label class="chk"><input type="checkbox" value="Cryotherapy" />
                                    Cryotherapy</label><label class="chk"><input type="checkbox" value="Electrocautery" /> Electrocautery</label><label class="chk"><input type="checkbox" value="Excision" /> Excision</label><label class="chk"><input type="checkbox" value="Intralesional injection" /> Intralesional injection</label><label class="chk"><input type="checkbox" value="Desensitization" />
                                    Desensitization</label></div>
                        </div>
                        <div class="fld s1"><label class="lbl">Skin Care Advice</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                        <div class="fld s1"><label class="lbl">Sun Protection</label><select class="form-control">
                                <option value="">--select--</option>
                                <option value="Advised">Advised</option>
                                <option value="N/A">N/A</option>
                            </select></div>
                    </div>
                </div>
                <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" placeholder="Remarks" rows="9"></textarea></div>

            </div>
        </section>
        <section class="ds-subsection" data-disease="skin" data-title="Advice / Follow-up">
            <div class="bar">Advice / Follow-up (सलाह / फ़ॉलो-अप)<span class="tag">SKIN</span></div>
            <div class="sbody">
                <div class="row g2">
                    <div class="fld s1"><label class="lbl">Warning Signs Explained</label><select class="form-control">
                            <option value="">--select--</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select></div>
                    <div class="fld s1"><label class="lbl">Follow-up Date</label><input class="form-control" placeholder="" type="date" /></div>
                </div>
                <div class="row g2">
                    <div class="fld s1"><label class="lbl">Diet</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                    <div class="fld s1"><label class="lbl">Activity</label><textarea class="form-control" placeholder="" rows="2"></textarea></div>
                </div>
                <div class="row g2">
                    <div class="fld s1"><label class="lbl">Next Investigations</label><input class="form-control" placeholder="" type="text" /></div>
                    <div class="fld s1"><label class="lbl">Referral</label><input class="form-control" placeholder="" type="text" />
                    </div>
                </div>
                <div class="fld"><label class="lbl">Remarks</label><textarea class="big-remarks form-control" placeholder="Remarks" rows="9"></textarea></div>

            </div>
        </section>
    </div>
</div>
<script>
    (function() {
        const root = document.getElementById('section9');
        if (!root) return;
        const pick = root.querySelector('[data-ds-select]');
        const map = {
            'Joint Disease': 'joint',
            'Liver Disease': 'liver',
            'Kidney Disease': 'kidney',
            'Cancer': 'cancer',
            'Skin Disease': 'skin'
        };
        const panels = Array.from(root.querySelectorAll('[data-ds-panel]'));
        const choices = Array.from(root.querySelectorAll('[data-ds-joint-choice]'));
        const joints = Array.from(root.querySelectorAll('.jpanel'));
        const tabs = root.querySelector('#ds-jtabs');
        let active = '';
        let currentDisease = null;
        let currentStep = 0;
        const stepnav = root.querySelector('[data-ds-stepnav]');

        function refreshSteps(disease) {
            if (currentDisease !== disease) {
                currentDisease = disease;
                currentStep = 0;
            }
            const sections = Array.from(root.querySelectorAll('.ds-subsection'));
            const visible = sections.filter(s => s.dataset.disease === disease);
            sections.forEach(s => {
                s.hidden = s !== visible[currentStep];
            });
            stepnav.hidden = !visible.length;
            stepnav.textContent = '';
            visible.forEach((section, i) => {
                const button = document.createElement('button');
                button.type = 'button';
                button.className = 'btn btn-sm ' + (i === currentStep ? 'btn-success' : 'btn-outline-secondary');
                button.setAttribute('role', 'tab');
                button.setAttribute('aria-selected', String(i === currentStep));
                const number = document.createElement('span');
                number.className = 'ds-number';
                number.textContent = i + 1;
                button.appendChild(number);
                button.appendChild(document.createTextNode(section.dataset.title.replace(/&amp;/g, '&')));
                button.addEventListener('click', () => {
                    currentStep = i;
                    refreshSteps(disease);
                    stepnav.children[i].focus();
                });
                stepnav.appendChild(button);
            });
        }

        function refresh() {
            const disease = map[pick.value] || '';
            root.querySelector('[data-ds-general]').hidden = !!disease;
            panels.forEach(p => {
                p.hidden = p.dataset.dsPanel !== disease;
            });
            refreshSteps(disease);
            const selected = choices.filter(c => c.checked).map(c => c.value);
            if (!selected.includes(active)) active = selected[0] || '';
            root.querySelector('#ds-jt-empty').classList.toggle('hidden', selected.length > 0);
            tabs.textContent = '';
            selected.forEach(j => {
                const b = document.createElement('button');
                b.type = 'button';
                b.className = 'btn btn-sm ' + (j === active ? 'btn-success' : 'btn-outline-secondary');
                b.textContent = j;
                b.addEventListener('click', () => {
                    active = j;
                    refresh();
                });
                tabs.appendChild(b);
            });
            joints.forEach(p => {
                p.hidden = p.dataset.joint !== active;
                p.classList.toggle('hidden', p.hidden);
            });
            panels.forEach(p => p.querySelectorAll('input,select,textarea').forEach(el => {
                const j = el.closest('.jpanel');
                el.disabled = p.hidden || (!!j && !selected.includes(j.dataset.joint));
            }));
        }
        pick.addEventListener('change', refresh);
        choices.forEach(c => c.addEventListener('change', refresh));
        root.addEventListener('change', e => {
            const el = e.target;
            if (el.type !== 'checkbox' || !el.checked) return;
            const group = el.closest('.checks');
            if (!group) return;
            group.querySelectorAll('input[type="checkbox"]').forEach(other => {
                if (other !== el && (el.hasAttribute('data-ds-exclusive') || other.hasAttribute('data-ds-exclusive'))) other.checked = false;
            });
        });
        refresh();
    })();
</script>