(function ($) {
    const form = $('#clinicalForm');

    const multi = new Set([
        'allergy',
        'mentalHealth',
        'gastro',
        'respiratory',
        'cardiac',
        'nervous',
        'urinary',
        'painCharacteristics',
        'radiology',
        'laboratory',
        'viral'
    ]);

    function group(k) {
        return form.find('.pill').filter(function () {
            return this.dataset.group === k;
        });
    }

    function choose(k, values) {
        group(k).each(function () {
            let on = values.includes(this.dataset.value);
            $(this).toggleClass('selected', on).attr('aria-pressed', String(on));
        });
    }

    function selected(k) {
        return group(k).filter('.selected').map(function () {
            return this.dataset.value;
        }).get();
    }
    form.on('click', '.pill', function () {
        let k = this.dataset.group,
            v = this.dataset.value,
            a = selected(k);
        if (!multi.has(k)) a = a.includes(v) ? [] : [v];
        else if (a.includes(v)) a = a.filter(x => x !== v);
        else {
            if (/^(nil|none)$/i.test(v)) a = [];
            else a = a.filter(x => !/^(nil|none)$/i.test(x));
            if (k === 'gastro' && v === 'Constipation') a = a.filter(x => x !== 'Loose Stool');
            if (k === 'gastro' && v === 'Loose Stool') a = a.filter(x => x !== 'Constipation');
            a.push(v);
        }
        choose(k, a);
        group(k).removeClass('ai-filled');
        update();
    });

    function applicable(el) {
        return !el.disabled && (!el.closest('#gynaecFields') || $('#gender').val() === 'Female');
    }

    function update() {

        let sum = 0;
        let complete = 0;

        const tabs = form.find('.nav-tabs .nav-link');
        const totalSections = tabs.length;

        const isFemale = $('#gender').val() === 'Female';

        $('#gynaecFields').toggle(isFemale);

        $('#gynaecNA')
            .toggleClass('hidden', isFemale)
            .text('Not applicable / gender not selected');

        function isFilled(el) {

            if (el.disabled) return false;

            if (el.type === 'checkbox' || el.type === 'radio') {
                return el.checked;
            }

            const value = $(el).val();

            if (Array.isArray(value)) {
                return value.length > 0 && el.checkValidity();
            }

            return value != null &&
                String(value).trim() !== '' &&
                el.checkValidity();
        }

        tabs.each(function () {

            const tab = $(this);
            const section = form.find(tab.attr('href'));

            let total = 0;
            let filled = 0;

            const seen = new Set();

            // Normal fields and pill groups
            section.find(
                'input:not([type="hidden"]), textarea, select, .pill'
            ).each(function () {

                // Exclude non-applicable fields
                if (!applicable(this)) return;

                // Tables are calculated separately
                if (this.closest('table') && !this.closest('.disease-form')) return;

                // Exclude patient identity and system fields
                if (this.id === 'gender') return;

                if (this.disabled) return;

                if (this.closest('[data-progress-ignore]')) return;

                if (this.type === 'checkbox' || this.type === 'radio') {
                    const container = this.closest('.checks') || this.closest('.fld') || this;
                    if (seen.has(container)) return;
                    seen.add(container); total++;
                    if (container.matches('input') ? container.checked : container.querySelector('input:checked')) filled++;
                    return;
                }
                // Count each pill group only once
                if (this.matches('.pill')) {

                    const key = this.dataset.group;

                    if (!key || seen.has(key)) return;

                    seen.add(key);

                    total++;

                    if (selected(key).length > 0) {
                        filled++;
                    }

                } else {

                    total++;

                    if (isFilled(this)) {
                        filled++;
                    }
                }
            });

            // Medicine and Panchkarma tables
            section.find('table.medicine-table').each(function () {

                total++;

                const rows = $(this).find('tbody tr').toArray();

                let startedRows = 0;
                let completedRows = 0;

                rows.forEach(function (row) {

                    const fields = $(row)
                        .find('input[data-field], select[data-field], textarea[data-field]')
                        .toArray()
                        .filter(el => !el.disabled);

                    if (!fields.length) return;

                    // Ignore completely empty rows
                    if (!fields.some(isFilled)) return;

                    startedRows++;

                    // All fields in the row must be filled
                    if (fields.every(isFilled)) {
                        completedRows++;
                    }
                });

                // Table contributes a maximum of one progress unit
                if (startedRows > 0) {
                    filled += completedRows / startedRows;
                }
            });

            // Pain mapping
            const painField = section.find('#painMarks');

            if (painField.length) {

                total++;

                try {

                    const painMarks = JSON.parse(
                        painField.val() || '[]'
                    );

                    if (Array.isArray(painMarks) && painMarks.length > 0) {
                        filled++;
                    }

                } catch (error) {
                    console.warn('Invalid pain mapping JSON');
                }
            }

            // Individual section progress
            const isComplete = total > 0 && filled === total;

            const pct = total ?
                Math.min(
                    isComplete ? 100 : 99,
                    Math.round(filled * 100 / total)
                ) :
                0;

            sum += pct;

            if (isComplete) {
                complete++;
            }

            tab.toggleClass('done', isComplete);

            tab.find('.progress-bar')
                .css('width', pct + '%')
                .attr('aria-valuenow', pct);

            tab.find('.pct').text(pct + '%');

        });

        // Overall progress
        const overall = totalSections ?
            Math.min(
                complete === totalSections ? 100 : 99,
                Math.round(sum / totalSections)
            ) :
            0;

        $('#overall').text(overall + '%');

        $('#overallBar')
            .css('width', overall + '%')
            .attr('aria-valuenow', overall);

        $('#sectionsCompleteCount').text(
            complete + ' of ' + totalSections + ' sections complete'
        );
    }
    form.on('input change', 'input,textarea,select', function () {
        $(this).removeClass('ai-filled');
        update();
    });
    const prescriptionTables = '#treatmentMedicineTable, #panchkarmaTable';
    const rowTemplates = new Map();
    function cleanRow(row) {

        row.find('.select2-container').remove();

        row.find('[data-select2-id]')
            .removeAttr('data-select2-id');

        row.find('select')
            .removeClass('select2-hidden-accessible initSelect2')
            .removeAttr('id tabindex aria-hidden onchange')
            .val('');

        row.find('input, textarea').val('');

        row.find('.ai-filled').removeClass('ai-filled');

        return row;
    }
    function initPrescriptionSelects(row) {

        // Do not initialize Select2 during restoration
        if (window.HIIMS_RESTORING) return;

        if (typeof $.fn.select2 !== 'function') return;

        row.find(
            'select[data-field="medicine"], select[data-field="therapy"]'
        ).each(function () {

            const select = $(this);

            if (select.data('select2')) return;

            // Preserve native selected value
            const selectedValue = this.value;

            select.siblings('.select2-container').remove();

            select
                .removeClass('select2-hidden-accessible')
                .removeAttr('data-select2-id tabindex aria-hidden');

            select.find('[data-select2-id]')
                .removeAttr('data-select2-id');

            select.select2({
                width: '100%'
            });

            // Restore selection after initialization
            select.val(selectedValue).trigger('change.select2');

        });
    }
    window.initClinicalPrescriptionSelects = initPrescriptionSelects;

    form.find(prescriptionTables).each(function () {
        const table = $(this);
        const first = table.find('tbody tr:first');
        rowTemplates.set(this.id, cleanRow(first.clone(false, false)));
        table.find('select').removeAttr('onchange');
        initPrescriptionSelects(table);
    });
    function addPrescriptionRow(table) {
        const template = rowTemplates.get(table.attr('id'));
        if (!template || !template.length) throw new Error('Missing prescription row template');
        const row = cleanRow(template.clone(false, false));
        if (table.attr('id') === 'treatmentMedicineTable') row.find('[data-field="qty"]').html('<option value="">--Select--</option>');
        table.find('tbody').append(row);
        initPrescriptionSelects(row);
        update();
        return row[0];
    }
    window.addClinicalPrescriptionRow = id => addPrescriptionRow(form.find('#' + id));
    form.on('change', '#treatmentMedicineTable [data-field="medicine"]', function () {
        const qty = $(this).closest('tr').find('[data-field="qty"]');
        const max = Math.min(15, Math.max(0, Number(this.selectedOptions[0]?.getAttribute('qty')) || 0));
        qty.empty().append(new Option('--Select--', ''));
        for (let n = 1; n <= max; n++) qty.append(new Option(String(n), String(n)));
        update();
    });
    form.on('click', '.add-row-btn', function () {
        let table = $(this).closest('.form-group').find('table');
        if (rowTemplates.has(table.attr('id'))) {
            addPrescriptionRow(table);
        } else {

            // Existing functionality for other medicine tables
            let tr = $('<tr>');

            ['name', 'dosage', 'frequency', 'timing', 'duration']
                .forEach(k => {
                    tr.append($('<td>').append($('<input>', {
                        class: 'form-control',
                        type: 'text',
                        'data-field': k,
                        placeholder: k
                    })));
                });

            tr.append(
                '<td><button type="button" class="btn btn-sm btn-outline-danger">Delete</button></td>'
            );

            table.find('tbody').append(tr);
        }

        update();
    });
    form.on('click', 'table tbody button', function () {
        if ($(this).text().trim().toLowerCase() !== 'delete') return;
        const row = $(this).closest('tr');
        const table = row.closest('table');
        row.find('select').each(function () { if ($(this).data('select2')) $(this).select2('destroy'); });
        row.remove();
        if (rowTemplates.has(table.attr('id')) && !table.find('tbody tr').length) addPrescriptionRow(table);
        update();
    });

    function showSection(index) {

        const links = form.find('.nav-tabs .nav-link');

        if (index < 0 || index >= links.length) return;

        const link = links.eq(index);
        const target = link.attr('href');

        // Reset navigation
        links.removeClass('active')
            .attr('aria-selected', 'false');

        // Hide all sections
        form.find('.tab-pane').removeClass('show active');

        // Activate selected section
        link.addClass('active')
            .attr('aria-selected', 'true');

        form.find(target).addClass('show active');

        // Update navigation buttons
        $('#prev').prop('disabled', index === 0);
        $('#next').prop('disabled', index === links.length - 1);

        // Initialize Select2 in active section
        form.find(target).find('.initSelect2').each(function () {

            if (!$(this).hasClass('select2-hidden-accessible')) {
                $(this).select2({
                    width: '100%'
                });
            }
        });

        update();
    }

    function move(n) {

        const links = form.find('.nav-tabs .nav-link');

        const index = links.index(links.filter('.active'));

        showSection(index + n);

        // Scroll to the top of the clinical form
        $('html, body').stop(true).animate({
            scrollTop: form.offset().top - 80
        }, 300);
    }

    $('#prev').on('click', function () {
        move(-1);
    });

    $('#next').on('click', function () {
        move(1);
    });

    // Direct tab click
    form.on('click', '.nav-tabs .nav-link', function (e) {

        e.preventDefault();
        e.stopPropagation();

        const links = form.find('.nav-tabs .nav-link');

        showSection(links.index(this));
    });

    showSection(0);

    let marks = [];
    let markType = 'pain';

    const painColors = {
        pain: '#ef4444',
        swelling: '#f59e0b',
        numbness: '#3b82f6'
    };

    function generateMarkId() {
        return Date.now().toString(36) +
            Math.random().toString(36).substring(2, 10);
    }

    // Select marker type
    $('.pain-mark-type').on('click', function () {

        const type = Object.keys(painColors).find(
            key => this.classList.contains(key)
        );

        if (!type) return;

        markType = type;

        $('.pain-mark-type').removeClass('active');
        $(this).addClass('active');
    });

    // Sync hidden field
    function syncMarks() {

        $('#painMarks')
            .val(JSON.stringify(marks))
            .trigger('change');

        $('.pain-count').text(
            marks.length + ' marks placed'
        );
    }

    // Render all markers
    function renderPainMarks() {

        $('.pain-overlay .mark').remove();

        marks.forEach(function (mark) {

            const overlay = document.querySelector(
                '.pain-image-container[data-view="' +
                mark.view +
                '"] .pain-overlay'
            );

            if (!overlay) return;

            const marker = document.createElement('span');

            marker.className = mark.source === 'ai' ?
                'mark ai-mark' :
                'mark';

            marker.dataset.id = mark.id;

            marker.style.left = mark.xPercent + '%';
            marker.style.top = mark.yPercent + '%';

            marker.style.backgroundColor =
                painColors[mark.markerType];

            const painLabels = {
                pain: 'Pain / Tenderness',
                swelling: 'Swelling',
                numbness: 'Numbness'
            };

            marker.title =
                painLabels[mark.markerType] +
                (mark.notes ? ' - ' + mark.notes : '') +
                (mark.source === 'ai' ? ' (AI suggested)' : '');

            overlay.appendChild(marker);

        });

        syncMarks();
    }

    // Common function for manual and AI marking
    function addPainMark(data, source = 'manual') {

        if (!data || typeof data !== 'object') {
            return false;
        }

        const view = String(data.view || '').toLowerCase();

        let type = String(
            data.markerType || data.type || ''
        ).trim().toLowerCase();

        // Combine pain and tenderness into one marker type
        if (['tenderness', 'pain/tenderness', 'pain / tenderness'].includes(type)) {
            type = 'pain';
        }

        const rawX = data.xPercent ?? data.xPct ?? data.x;
        const rawY = data.yPercent ?? data.yPct ?? data.y;

        if (
            rawX == null || rawX === '' ||
            rawY == null || rawY === '' ||
            !['string', 'number'].includes(typeof rawX) ||
            !['string', 'number'].includes(typeof rawY)
        ) {
            return false;
        }

        const x = Number(rawX);
        const y = Number(rawY);

        if (
            !['front', 'back'].includes(view) ||
            !Object.prototype.hasOwnProperty.call(painColors, type) ||
            !Number.isFinite(x) ||
            !Number.isFinite(y) ||
            x < 0 || x > 100 ||
            y < 0 || y > 100
        ) {
            return false;
        }

        // Prevent duplicate AI markers
        const exists = marks.some(function (mark) {

            return mark.view === view &&
                mark.markerType === type &&
                Math.abs(mark.xPercent - x) < 1 &&
                Math.abs(mark.yPercent - y) < 1;

        });

        if (exists) return false;

        marks.push({
            id: generateMarkId(),
            view: view,
            markerType: type,
            xPercent: Number(x.toFixed(2)),
            yPercent: Number(y.toFixed(2)),
            bodyZone: data.bodyZone || '',
            bodyHalf: data.bodyHalf || '',
            bodyVertical: data.bodyVertical || '',
            bilateralSymmetry: data.bilateralSymmetry === true,
            notes: typeof data.notes === 'string' ? data.notes : '',
            source: source,
            bodyCode: data.bodyCode ?? null,
            bodyRegion: data.bodyRegion || '',
        });

        return true;
    }

    // Manual click marking
    $('.pain-overlay').on('click', function (e) {

        const existingMarker = e.target.closest('.mark');

        // Remove existing marker
        if (existingMarker) {

            const id = existingMarker.dataset.id;

            marks = marks.filter(mark => mark.id !== id);

            renderPainMarks();

            return;
        }

        const rect = this.getBoundingClientRect();

        if (!rect.width || !rect.height) return;

        const xPercent =
            ((e.clientX - rect.left) / rect.width) * 100;

        const yPercent =
            ((e.clientY - rect.top) / rect.height) * 100;

        const view = $(this)
            .closest('.pain-image-container')
            .data('view');

        addPainMark({
            view: view,
            markerType: markType,
            xPercent: xPercent,
            yPercent: yPercent
        });

        renderPainMarks();

    });

    // Clear all markers
    $('.pain-clear-all').on('click', function () {

        marks = [];

        renderPainMarks();

    });

    window.restoreClinicalPainMarks = function (saved) {
        if (!Array.isArray(saved)) throw new Error('Invalid saved markers');
        marks = saved.map(m => {
            if (!['front', 'back'].includes(m.view) || !Object.prototype.hasOwnProperty.call(painColors, m.markerType) || m.xPercent == null || m.yPercent == null || !Number.isFinite(Number(m.xPercent)) || !Number.isFinite(Number(m.yPercent)) || Number(m.xPercent) < 0 || Number(m.xPercent) > 100 || Number(m.yPercent) < 0 || Number(m.yPercent) > 100) throw new Error('Invalid saved marker');
            return { ...m, id: m.id || generateMarkId() };
        });
        renderPainMarks();
    };
    window.refreshClinicalProgress = update;
    // Public function for Jatayu AI
    window.applyJatayuPainMapping = function (painMapping) {

        if (!Array.isArray(painMapping)) return 0;

        let added = 0;

        painMapping.forEach(function (mark) {

            if (addPainMark(mark, 'ai')) {
                added++;
            }

        });

        renderPainMarks();

        return added;
    };

    // Restore previously saved markers
    try {

        const savedMarks = JSON.parse(
            $('#painMarks').val() || '[]'
        );

        if (Array.isArray(savedMarks)) {

            savedMarks.forEach(function (mark) {

                addPainMark(
                    mark,
                    mark.source === 'ai' ? 'ai' : 'manual'
                );

            });

        }

    } catch (error) {
        console.error('Invalid saved pain mapping');
    }

    renderPainMarks();

    $('.pain-svg-wrapper svg').click(function (e) {
        if (e.target.classList.contains('mark')) {
            marks = marks.filter(m => m.id !== e.target.dataset.id);
            e.target.remove();
            syncMarks();
            return;
        }
        let pt = this.createSVGPoint();
        pt.x = e.clientX;
        pt.y = e.clientY;
        pt = pt.matrixTransform(this.getScreenCTM().inverse());
        let id = String(Date.now()) + Math.random();
        let c = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
        for (let [k, v] of Object.entries({
            cx: pt.x,
            cy: pt.y,
            r: 5,
            fill: {
                pain: '#dc3545',
                swelling: '#ffc107',
                numbness: '#007bff'
            }[markType],
            class: 'mark',
            'data-id': id
        })) c.setAttribute(k, v);
        this.appendChild(c);
        marks.push({
            id,
            view: this.id === 'painMappingFront' ? 'front' : 'back',
            x: pt.x / 2,
            y: pt.y / 3,
            type: markType
        });
        syncMarks();
    });
    $('.pain-clear-all').click(() => {
        marks = [];
        $('.mark').remove();
        syncMarks();
    });
    window.applyJatayuData = function (data) {
        let applied = 0;
        Object.entries(data || {}).forEach(([k, v]) => {
            if (v == null || v === '') return;
            let g = group(k);
            if (g.length) {
                if (!applicable(g[0])) return;
                if (selected(k).length) return;
                let values = Array.isArray(v) ? v : [v];
                let valid = g.map(function () {
                    return this.dataset.value;
                }).get();
                let matches = values.map(x => valid.find(y => y.toLowerCase() === String(x).toLowerCase())).filter(x => x !== undefined);
                if (matches.length !== values.length || (!multi.has(k) && matches.length !== 1) || (matches.length > 1 && matches.some(x => /^(nil|none)$/i.test(x))) || (k === 'gastro' && matches.includes('Constipation') && matches.includes('Loose Stool'))) return;
                choose(k, matches);
                g.filter('.selected').addClass('ai-filled');
                applied++;
                return;
            }
            let el = document.getElementById(k);
            if (!el || !form[0].contains(el) || !el.matches('input:not([type=hidden]),textarea,select') || !applicable(el) || el.value.trim() || typeof v === 'object') return;
            el.value = String(v);
            if (!el.value || !el.checkValidity()) {
                el.value = '';
                return;
            }
            $(el).addClass('ai-filled');
            applied++;
        });
        update();
        $('#aiStatus').text(applied + ' fields suggested by AI. Review highlighted values.');
    };
    window.getJatayuData = function () {
        let out = {};
        form.find('input[id],textarea[id],select[id]').not('#jatayu_payload').not('#section9 :input').each(function () {
            if (applicable(this) && !this.closest('table') && !this.closest('.disease-form')) out[this.id] = this.value;
        });
        form.find('.pill').each(function () {
            if (applicable(this)) out[this.dataset.group] = multi.has(this.dataset.group) ? selected(this.dataset.group) : (selected(this.dataset.group)[0] || '');
        });
        form.find('table.medicine-table').each(function () {
            out[this.id] = $(this).find('tbody tr').map(function () {
                let r = {};
                $(this).find('input[data-field], select[data-field], textarea[data-field]').each(function () {
                    r[this.dataset.field] = this.value;
                });
                return r;
            }).get().filter(r => Object.values(r).some(Boolean));
        });
        return out;
    };

    $('#btnSaveContinueClinical').on('click', function () {

        const errors = validateClinicalForm();

        if (errors.length > 0) {

            const firstError = errors[0];

            // Navigate to first invalid section
            showSection(firstError.sectionIndex);

            // Prepare validation messages
            const wrapper = $('<div>', {
                class: 'text-left'
            });

            let previousSection = '';

            errors.forEach(function (error) {

                if (previousSection !== error.sectionName) {

                    $('<div>', {
                        class: 'font-weight-bold text-danger mt-2'
                    })
                        .text(error.sectionName)
                        .appendTo(wrapper);

                    previousSection = error.sectionName;
                }

                $('<div>', {
                    class: 'small mb-1'
                })
                    .text('• ' + error.message)
                    .appendTo(wrapper);
            });

            Swal.fire({
                icon: 'warning',
                title: 'Incomplete Assessment',
                html: wrapper.html(),
                confirmButtonText: 'Complete Required Fields',
                width: 650
            }).then(function () {

                const element = $(firstError.element);

                if (element.length) {

                    element[0].scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });

                    if (element.hasClass('pills-container')) {

                        element.find('.pill').first().trigger('focus');

                    } else if (
                        element.hasClass('select2-hidden-accessible')
                    ) {

                        element.next('.select2-container')
                            .find('.select2-selection')
                            .trigger('focus');

                    } else {

                        element.trigger('focus');
                    }
                }
            });

            return;
        }

        // // All sections successfully validated
        // const data = window.getJatayuData();

        // // Trigger backend save integration
        // // form.trigger('jatayu:save', [data, false]);

        // console.log('Clinical Assessment Form Data:', data);

        // console.log('JSON Payload:', JSON.stringify(data, null, 2));


        submitClinicalAssessment('completed');

    });

    $('#btnSaveDraft').on('click', function () {

        submitClinicalAssessment('draft');

    });

    function validateClinicalForm() {

        const errors = [];

        const links = form.find('.nav-tabs .nav-link');

        // Reset previous validation
        form.find('.is-invalid').removeClass('is-invalid');
        links.removeClass('section-invalid');

        function addError(section, element, message) {

            $(element).addClass('is-invalid');

            const sectionId = '#' + section.attr('id');

            const tab = links.filter(function () {
                return $(this).attr('href') === sectionId;
            });

            tab.addClass('section-invalid');

            errors.push({
                sectionIndex: links.index(tab),
                sectionName: tab.find('.step-label').text().trim(),
                element: element,
                message: message
            });
        }

        function getFieldLabel(el) {

            const label = form.find('label').filter(function () {
                return el.id && this.htmlFor === el.id;
            }).first();

            return label.text().replace(/\*/g, '').trim() ||
                el.getAttribute('data-label') ||
                el.getAttribute('placeholder') ||
                el.name ||
                'Required field';
        }

        function hasValue(el) {

            const value = $(el).val();

            if (Array.isArray(value)) {
                return value.length > 0;
            }

            return value != null && String(value).trim() !== '';
        }

        links.each(function () {

            const section = form.find($(this).attr('href'));

            // 1. Validate standard required fields
            section.find('input, textarea, select').each(function () {

                if (this.disabled) return;

                if (!applicable(this)) return;

                if (this.type === 'hidden') return;

                // Table validation handled separately
                if (this.closest('table') && !this.closest('.disease-form')) return;

                const label = getFieldLabel(this);

                if (this.required && !hasValue(this)) {

                    addError(
                        section,
                        this,
                        label + ' is required.'
                    );

                    return;
                }

                // Validate minlength, maxlength, pattern, min, max etc.
                if (hasValue(this) && !this.checkValidity()) {

                    addError(
                        section,
                        this,
                        label + ': ' + this.validationMessage
                    );

                    return;
                }

                // Explicit minlength validation for AI-filled values
                if (
                    hasValue(this) &&
                    this.minLength > 0 &&
                    String(this.value).trim().length < this.minLength
                ) {

                    addError(
                        section,
                        this,
                        label + ' must contain at least ' +
                        this.minLength + ' characters.'
                    );
                }
            });

            // 2. Validate required pill groups
            section.find(
                '.pills-container[data-required="true"]'
            ).each(function () {

                if (!applicable(this)) return;

                const container = $(this);

                const label = container.attr('data-label') ||
                    'Please select an option';

                if (!container.find('.pill.selected').length) {

                    addError(
                        section,
                        this,
                        label + ' is required.'
                    );
                }
            });

            // 3. Validate Medicine and Panchkarma rows
            section.find('table.medicine-table').each(function () {

                const table = $(this);

                const tableName = table.attr('id') === 'panchkarmaTable' ?
                    'Panchkarma Therapies' :
                    'Prescribed Medicines';

                table.find('tbody tr').each(function (rowIndex) {

                    const fields = $(this).find(
                        'input[data-field], select[data-field], textarea[data-field]'
                    ).toArray().filter(el => !el.disabled);

                    // Ignore completely empty rows
                    if (!fields.some(hasValue)) return;

                    // Validate all fields in a started row
                    fields.forEach(function (el) {

                        const fieldName = $(el)
                            .closest('table')
                            .find('thead th')
                            .eq($(el).closest('td').index())
                            .text()
                            .trim();

                        if (!hasValue(el) || !el.checkValidity()) {

                            addError(
                                section,
                                el,
                                tableName +
                                ' - Row ' + (rowIndex + 1) +
                                ': ' + fieldName +
                                ' is required or invalid.'
                            );
                        }
                    });
                });
            });
        });

        return errors;
    }

    form.on('input change', 'input, textarea, select', function () {

        const value = $(this).val();

        if (
            value != null &&
            String(value).trim() !== '' &&
            this.checkValidity()
        ) {
            $(this).removeClass('is-invalid');
        }
    });

    form.on('click', '.pill', function () {

        const container = $(this).closest('.pills-container');

        if (container.find('.pill.selected').length) {
            container.removeClass('is-invalid');
        }
    });


    function submitClinicalAssessment(saveType) {

        try {

            if (window.HIIMS_RESTORE_FAILED) throw new Error("Saved data could not be fully restored. Reload before saving.");
            const payload = window.getClinicalPayload();

            payload.formType = form
                .find('[name="iaf_form"]')
                .val();

            $('#jatayu_payload').val(
                JSON.stringify(payload)
            );

            $('#save_type').val(saveType);

            $('#btnSaveContinueClinical, #btnSaveDraft')
                .prop('disabled', true);

            if (saveType === 'draft') {

                $('#btnSaveDraft').text('Saving Draft...');

            } else {

                $('#btnSaveContinueClinical').text('Saving...');

            }

            HTMLFormElement.prototype.submit.call(form[0]);

        } catch (error) {

            $('#btnSaveContinueClinical, #btnSaveDraft')
                .prop('disabled', false);

            $('#btnSaveContinueClinical')
                .text('Save & Continue');

            $('#btnSaveDraft')
                .text('Save Draft');

            Swal.fire({
                icon: 'error',
                title: 'Unable to save assessment',
                text: error.message
            });

        }
    }

    update();
})(jQuery);

const addQtyByProduct = (event) => {
    let currentId = event.id;
    let selected = event.options.selectedIndex;
    let selectMedicine = event.options[selected].value;
    if (selected > 0) {

        let initSelect2 = document.querySelectorAll('.initSelect2');

        for (let i = 0; i < (initSelect2.length); i++) {
            if (currentId !== initSelect2[i].id && initSelect2[i].value == selectMedicine) {
                $(event).val(null);
                Swal.fire({
                    icon: "error",
                    title: "Oops...",
                    text: "Therapy already exist."
                });
                $(event).val(null).trigger('change');
                return false;
            }
        }

        if (typeof event.options[selected] !== 'undefined') {
            let qty = event.options[selected].getAttribute('qty');
            let select = event.parentElement.nextElementSibling.querySelector('select');
            select.innerHTML = '';
            if (qty > 15) {
                qty = 15
            }
            var optSelect = document.createElement('option');
            optSelect.value = '';
            optSelect.innerHTML = '--Select--';
            select.appendChild(optSelect);

            for (let i = 1; i <= qty; i++) {
                var opt = document.createElement('option');
                opt.value = i;
                opt.innerHTML = i;
                select.appendChild(opt);
            }
        }
    }
}