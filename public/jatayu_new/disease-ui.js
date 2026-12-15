(function () {
    const root = document.querySelector('.disease-form'); if (!root) return;
    const norm = v => String(v ?? '').trim().toLowerCase().replace(/\s+/g, ' ');
    const get = (o, p) => p.split('.').reduce((v, k) => v?.[k], o);
    const values = v => (Array.isArray(v) ? v : [v]).map(x => typeof x === 'object' && x !== null ? x.complaint ?? x.type ?? x.name ?? x.text : x).filter(x => typeof x === 'string' || typeof x === 'number').map(String).filter(x => x.trim());
    const mappings = {
        'HOPI: History of Present Illness': ['patientPresentation.hpi'],
        'HOPI (onset, progression)': ['patientPresentation.hpi'],
        'Chief Complaints': ['patientPresentation.chiefComplaint', 'patientPresentation.symptoms'],
        'Pain Scale VAS (0–10)': ['physicalExamination.pain.scale'],
        'VAS Score (from General Exam)': ['physicalExamination.pain.scale'],
        'Affected Joint(s)': ['physicalExamination.pain.site'],
        'Pain Character': ['physicalExamination.pain.characteristics'],
        'Prakriti': ['physicalExamination.asthaVidhaPariksha.overallPrakriti'],
        'Nadi Pariksha': ['physicalExamination.asthaVidhaPariksha.pulse'],
        'Nail Examination': ['physicalExamination.asthaVidhaPariksha.nails'],
        'Provisional Diagnosis': ['investigations.diagnosis.provisional'],
        'Imaging': ['investigations.radiology.findings'],
        'Pathya / Ahara (Diet)': ['treatmentPlan.diet'],
        'Dietary Advice': ['treatmentPlan.diet'],
        'Vihara / Lifestyle': ['treatmentPlan.lifestyle'],
        'Lifestyle Advice': ['treatmentPlan.lifestyle'],
        'Yoga / Meditation': ['treatmentPlan.yogaPranayama'],
        'Follow-up Date': ['progressMonitoring.followUpDate']
    };
    const choices = Array.from(root.querySelectorAll('[data-ds-joint-choice]')); const joints = Array.from(root.querySelectorAll('.jpanel')); let active = '';
    function refresh() { const selected = choices.filter(e => e.checked).map(e => e.value); if (!selected.includes(active)) active = selected[0] || ''; const tabs = root.querySelector('#ds-jtabs'); if (!tabs) return; tabs.textContent = ''; root.querySelector('#ds-jt-empty')?.classList.toggle('hidden', !!selected.length); selected.forEach(v => { const b = document.createElement('button'); b.type = 'button'; b.className = 'btn btn-sm ' + (v === active ? 'btn-success' : 'btn-outline-secondary'); b.textContent = v; b.onclick = () => { active = v; refresh(); }; tabs.appendChild(b); }); joints.forEach(p => { p.hidden = p.dataset.joint !== active; p.classList.toggle('hidden', p.hidden); p.querySelectorAll('input,select,textarea').forEach(e => e.disabled = !selected.includes(p.dataset.joint)); }); }
    root.addEventListener('change', e => { const el = e.target; if (el.type === 'checkbox' && el.checked) { el.closest('.checks')?.querySelectorAll('input[type=checkbox]').forEach(other => { if (other !== el && (el.hasAttribute('data-ds-exclusive') || other.hasAttribute('data-ds-exclusive'))) other.checked = false; }); } if (el.hasAttribute('data-ds-joint-choice')) refresh(); }); refresh();
    window.applyDiseaseSummary = function (summary) { let count = 0; root.querySelectorAll('.fld').forEach(field => { const label = field.querySelector('.lbl')?.textContent.trim(); const paths = mappings[label]; if (!paths) return; const incoming = paths.flatMap(p => values(get(summary, p))); if (!incoming.length) return; const controls = Array.from(field.querySelectorAll('input,select,textarea')).filter(e => !e.disabled); if (controls.some(e => ['checkbox', 'radio'].includes(e.type) ? e.checked : e.value.trim())) return; controls.forEach(el => { if (['checkbox', 'radio'].includes(el.type)) { if (!incoming.some(v => norm(v) === norm(el.value))) return; el.checked = true; } else if (el.tagName === 'SELECT') { const opt = Array.from(el.options).find(o => o.value && incoming.some(v => norm(v) === norm(o.value))); if (!opt) return; el.value = opt.value; } else { if (controls.length !== 1) return; el.value = el.type === 'date' ? incoming[0].slice(0, 10) : incoming.join('\n'); if (!el.value || !el.checkValidity()) { el.value = ''; return; } } el.classList.add('ai-filled'); el.closest('.chk')?.classList.add('ai-filled'); count++; el.dispatchEvent(new Event('change', { bubbles: true })); }); }); document.getElementById('aiStatus').textContent = count + ' disease fields suggested by AI. Review highlighted values.'; };
    function updateDAS28() {

        const section = document.getElementById('section5');

        if (!section || !document.getElementById('joint_5_2')) {
            return;
        }

        // Count checked tender joints
        const tjc = section.querySelectorAll(
            '.das[data-k="T"]:checked'
        ).length;

        // Count checked swollen joints
        const sjc = section.querySelectorAll(
            '.das[data-k="S"]:checked'
        ).length;

        // Update readonly fields
        $('#joint_5_61').val(tjc);
        $('#joint_5_62').val(sjc);

        // Always retrieve ESR from Investigations
        const esrValue = $('#joint_7_2').val() ?? '';

        $('#joint_5_63').val(esrValue);

        const esr = esrValue.trim() === ''
            ? NaN
            : Number(esrValue);

        // Patient Global Assessment
        const ptga = Number($('#joint_5_64').val());

        $('#ds-ptga-v').text(ptga);

        // ESR is required for DAS28 calculation
        if (
            !Number.isFinite(esr) ||
            esr <= 0 ||
            !Number.isFinite(ptga) ||
            ptga < 0 ||
            ptga > 100
        ) {

            $('#joint_5_2').val('');
            $('#ds-das-cat').text('');

            return;
        }

        // DAS28 ESR formula
        const score =
            (0.56 * Math.sqrt(tjc)) +
            (0.28 * Math.sqrt(sjc)) +
            (0.70 * Math.log(esr)) +
            (0.014 * ptga);

        let category = '';

        if (score < 2.6) {
            category = 'Remission';
        } else if (score <= 3.2) {
            category = 'Low';
        } else if (score <= 5.1) {
            category = 'Moderate';
        } else {
            category = 'High';
        }

        $('#joint_5_2').val(score.toFixed(2));

        $('#ds-das-cat')
            .text(category)
            .removeClass('text-success text-warning text-danger')
            .addClass(
                score <= 3.2
                    ? 'text-success'
                    : score <= 5.1
                        ? 'text-warning'
                        : 'text-danger'
            );
    }

    window.updateDAS28 = updateDAS28;

    $(document).on(
        'input change',
        '#section5 .das, #joint_5_64, #joint_7_2',
        function () {

            updateDAS28();

            window.refreshClinicalProgress?.();

        }
    );

    $(document).on('input change', '#joint_5_64', function (e) {

        if (e.originalEvent?.isTrusted) {
            this.dataset.userEdited = 'true';
        }

    });
})();
