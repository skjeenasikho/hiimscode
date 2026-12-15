<script>
    $(function() {
        const form = document.getElementById('registrationfrm');
        const $form = $(form);
        const $phone = $('#register_contact_number2');
        const $patientSelect = $('#revisit_patient');
        const $registrationId = $('#existing_registration_id');
        const $save = $('#regSubmit');
        const $notice = $('#clinic_opd_notice');
        const base = <?= json_encode(base_url(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
        const oldInput = <?= json_encode($clinicOpdOldInput ?: new stdClass(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
        let patients = [];
        let xhr = null;
        let sequence = 0;
        let pending = false;
        let allowed = false;
        let submitting = false;
        let navigating = false;
        let debounce;

        function decodeHtml(value) {
            const element = document.createElement('textarea');
            element.innerHTML = String(value === null || value === undefined ? '' : value);
            return element.value;
        }

        function notice(message, danger) {
            $notice.text(message || '').toggleClass('alert-danger', !!danger)
                .toggleClass('alert-info', !danger).toggle(!!message);
        }

        function updateSave() {
            $save.prop('disabled', pending || !allowed || submitting || navigating);
        }

        function setLoading(value) {
            pending = value;
            $('.loaderSection').css('display', value ? 'flex' : 'none');
            updateSave();
        }

        function setSelect($field, value, label) {
            value = decodeHtml(value);
            if (value && !$field.find('option').filter(function() {
                    return String(this.value) === value;
                }).length) {
                $field.append(new Option(decodeHtml(label || value), value));
            }
            $field.val(value).trigger('change.select2');
        }

        function setField(name, value) {
            const $field = $form.find('[name="' + name + '"]');
            if (!$field.length || $field.is(':file')) return;
            if ($field.is('select')) setSelect($field, value);
            else if ($field.is(':radio')) {
                $field.each(function() {
                    this.checked = String(this.value) === String(value);
                });
            } else $field.val(decodeHtml(value));
        }

        function sourceMode(revisit) {
            $form.find('[name="source"], [name^="source_selected"], [name="referral_doctor_id"], ' +
                '[name="referral_name"], [name="referral_mobile"], [name="referral_uhid"], ' +
                '[name="referral"]').prop('disabled', revisit);
            $('#source').prop('required', !revisit);
            if (revisit) {
                $('#source_section, #tv, #newspaper, #social_Media, #doctor, ' +
                    '#referral_section_other, #referral_section_other2').hide();
            } else $('#source_section').show();
        }

        function selectedPatient() {
            return patients.find(function(p) {
                return String(p.pid) === String($registrationId.val());
            });
        }

        function syncCard(patient, resetValue) {
            const $card = $('#jshealth_card_no');
            const saved = String(patient.card || '').trim();
            const panel = String($('#patient_type').val() || patient.patient_type || '').trim().toUpperCase();
            const editable = saved === '' && panel === 'NORMAL';
            if (resetValue || saved !== '') $card.val(saved);
            $card.prop('readonly', !editable).prop('disabled', !editable).prop('required', editable);
            $('.jsRequired').text(editable ? '*' : '');
        }

        function renderEligibility(patient) {
            allowed = !!patient.eligibility.allowed;
            notice(patient.eligibility.message, !allowed);
            updateSave();
        }

        function fillPatient(patient) {
            $registrationId.val(patient.pid);
            $phone.val(patient.contact_number).prop('readonly', true);
            const mapping = {
                patient: 'patient',
                parent_name: 'parent_name',
                gender: 'gender',
                patient_age: 'age',
                aadhar_card_no: 'aadhar_card_no',
                pin_code: 'pin_code',
                country: 'country',
                state: 'state',
                city: 'city',
                tehsil: 'tehsil',
                address: 'address',
                email_address: 'email_address',
                marital_status: 'marital_status',
                occupation: 'occupation',
                whatsapp_no: 'whatsapp_no',
                height: 'height',
                weight: 'weight',
                bloodgroup: 'blood_group',
                surgeries: 'surgeries',
                diet_type: 'diet_type',
                day_diet: 'last_day_full_diet',
                pulse: 'pulse',
                spo2: 'spo2',
                // diagnosis: 'diagnosis',
                // sub_diagnosis: 'sub_diagnosis',
                guardian_name: 'guardian_name',
                guardian_mobile: 'guardian_mobile',
                guardian_age: 'guardian_age',
                guardian_occupation: 'guardian_occupation',
                guardian_medical_history: 'guardian_medical_history',
                guardian_name2: 'guardian_name2',
                guardian_mobile2: 'guardian_mobile2',
                guardian_age2: 'guardian_age2',
                guardian_occupation2: 'guardian_occupation2',
                guardian_medical_history2: 'guardian_medical_history2',
                spouse_name: 'spouse_name',
                spouse_mobile: 'spouse_mobile',
                spouse_age: 'spouse_age',
                spouse_occupation: 'spouse_occupation',
                spouse_medical_history: 'spouse_medical_history',
                family_address: 'family_address',
                family_city: 'family_city',
                family_state: 'family_state',
                gst_number: 'gst_number',
                referral_clinic: 'referral_clinic'
            };
            Object.keys(mapping).forEach(function(name) {
                setField(name, patient[mapping[name]]);
            });
            if(patient?.refresh === true) {
                setTimeout(() => {
                    $('#pin_code').trigger('keyup');
                }, 500);
            } else {
                setSelect($('#patient_area'), patient.area_id || patient.area || '', patient.area || '');
            }
            setField('allergies', patient.allergies_value);
            ['blood_pressure', 'sugar_level', 'temperature', 'remarks'].forEach(function(name) {
                setField(name, '');
            });
            $('#copyContact2').prop('checked', false);
            const panel = patient.patient_type || '';
            setField('patient_type', panel);
            $('#patient_type').trigger('change');
            setField('patient_sub_type', patient.patient_sub_type);
            setField('scheme_type', patient.scheme_type);
            setField('scheme_type2', patient.scheme_type);
            setField('benificiary_id', patient.benificiary_id);
            setField('insurance_company', patient.insurance_company);
            setField('ayush_covered', patient.ayush_covered);
            // File charges are a choice for this visit, not an automatic repeat charge.
            setField('fileCharges', 'no');
            const religion = decodeHtml(patient.religion || '');
            const religionExists = $('#religion option').filter(function() {
                return this.value === religion;
            }).length;
            setField('religion', religion && !religionExists ? 'Other' : religion);
            $('#religion').trigger('change');
            if (religion && !religionExists) setField('religion_other', religion);
            const addictions = patient.addiction_values || [];
            const known = [];
            $form.find('[name="addiction[]"]').each(function() {
                known.push(this.value);
                this.checked = addictions.indexOf(this.value) !== -1;
            });
            const other = addictions.filter(function(v) {
                return known.indexOf(v) === -1;
            });
            if (other.length) $('#ad_Checkbox5').prop('checked', true);
            $('#ad_Checkbox5').trigger('change');
            setField('addiction_other', other.join(', '));
            sourceMode(true);
            syncCard(patient, true);
            renderEligibility(patient);
            $('#linkAddMember').attr('href', base + 'clinic/registration/add_member/' + patient.pid);
        }

        function applyLegacy(result) {
            if (!result) return;
            if (result.kind === 'lead') {
                navigating = true;
                window.location.href = base + 'clinic/lead/registration/' + result.id;
            } else if (result.kind === 'unlinked_prebooking') {
                allowed = false;
                notice('Prebooking found but its registration is missing. Check the registration link before proceeding.', true);
            } else if (result.kind === 'entry') {
                const entry = result.entry;
                setField('patient', entry.name);
                setField('patient_age', entry.age);
                setField('gender', entry.gender);
                setField('address', entry.patient_address);
                setField('state', entry.patient_state);
            }
        }

        function restoreFields(values) {
            Object.keys(values).forEach(function(name) {
                if (['addiction', 'jshealth_card_no', 'existing_registration_id', 'revisit_patient_id'].indexOf(name) !== -1) return;
                setField(name, values[name]);
            });
            if (Array.isArray(values.addiction)) {
                $form.find('[name="addiction[]"]').each(function() {
                    this.checked = values.addiction.indexOf(this.value) !== -1;
                });
                $('#ad_Checkbox5').trigger('change');
                setField('addiction_other', values.addiction_other || '');
            }
            $('#patient_type').trigger('change');
            if (!$('#jshealth_card_no').prop('disabled')) setField('jshealth_card_no', values.jshealth_card_no || '');
        }

        function lookup(preserveEdits, restore) {
            const phone = $phone.val().trim();
            if (!/^[1-9][0-9]{9,}$/.test(phone)) return;
            const requestSequence = ++sequence;
            if (xhr) xhr.abort();
            const oldId = String(restore ? restore.existing_registration_id || '' : $registrationId.val());
            xhr = $.ajax({
                url: base + 'clinic/registration/single_page_patient_lookup',
                method: 'GET',
                dataType: 'json',
                data: {
                    contact_number: phone,
                    date_app: $('#date_app').val()
                },
                beforeSend: function() {
                    setLoading(true);
                }
            }).done(function(response) {
                if (requestSequence !== sequence) return;
                if (!response.status) {
                    allowed = false;
                    notice(response.message || 'Unable to look up patient.', true);
                    return;
                }
                patients = response.patients || [];
                $patientSelect.empty().append(new Option('-- Select Patient --', ''));
                patients.forEach(function(p) {
                    $patientSelect.append(new Option(decodeHtml(p.patient) + ' (' + (p.uhid || 'Temporary UHID') + ')' +
                        (p.eligibility.allowed ? '' : ' — Not eligible'), p.pid));
                });
                $('#revisit_patient_div').toggle(patients.length > 0);
                if (patients.length) {
                    const selected = patients.find(function(p) {
                            return String(p.pid) === oldId;
                        }) ||
                        patients.find(function(p) {
                            return Number(p.branch_id) !== 270 && p.eligibility.allowed;
                        }) ||
                        patients.find(function(p) {
                            return Number(p.branch_id) !== 270;
                        }) ||
                        (patients.length === 1 ? patients[0] : null);
                    if (!selected) {
                        allowed = false;
                        notice('Select the patient to continue with their prebooking.', false);
                        return;
                    }
                    $patientSelect.val(String(selected.pid));
                    if (Number(selected.branch_id) === 270 && !restore && !preserveEdits) {
                        navigating = true;
                        window.location.href = base + 'clinic/registration/patient/' + selected.pid;
                        return;
                    }
                    if (preserveEdits && String(selected.pid) === String($registrationId.val())) {
                        renderEligibility(selected);
                    } else fillPatient(selected);
                    if (restore) restoreFields(restore);
                } else {
                    $registrationId.val('');
                    allowed = true;
                    sourceMode(false);
                    notice('', false);
                    if (restore) restoreFields(restore);
                    else applyLegacy(response.legacy);
                }
            }).fail(function(_, status) {
                if (status === 'abort' || requestSequence !== sequence) return;
                allowed = false;
                notice('Patient lookup failed. Retry before saving.', true);
            }).always(function() {
                if (requestSequence === sequence) setLoading(false);
            });
        }

        $patientSelect.on('change', function() {
            const patient = patients.find(function(p) {
                return String(p.pid) === String($patientSelect.val());
            });
            if (!patient) {
                allowed = false;
                $registrationId.val('');
                updateSave();
                return;
            }
            if (Number(patient.branch_id) === 270) {
                navigating = true;
                updateSave();
                window.location.href = base + 'clinic/registration/patient/' + patient.pid;
            } else fillPatient(patient);
        });

        $phone.on('input', function() {
            clearTimeout(debounce);
            ++sequence;
            if (xhr) xhr.abort();
            allowed = false;
            setLoading(false);
            $registrationId.val('');
            $('#revisit_patient_div').hide();
            $('#phone_error').text('');
            if ($('#copyContact2').is(':checked')) $('#whatsapp_no').val(this.value);
            const phone = this.value.trim();
            // if (phone && !/^[6-9]/.test(phone)) {
            //     $('#phone_error').text('Number must start with 6, 7, 8 or 9.');
            // } else 
            if (/^[1-9][0-9]{9,}$/.test(phone)) {
                debounce = setTimeout(function() {
                    lookup(false);
                }, 300);
            } else if (phone.length > 0 && phone.length < 10) {
                debounce = setTimeout(function() {
                    $('#phone_error').text('Enter a valid number.');
                }, 800);
            }
        });
        $('#copyContact2').on('change', function() {
            $('#whatsapp_no').val(this.checked ? $phone.val() : '');
        });
        $('#date_app').on('change', function() {
            lookup(true);
        });

        $('#patient_type').on('change.clinicSinglePage', function() {
            const panel = String($(this).val() || '').toUpperCase();
            $('#section_patient_type').toggle(panel !== '' && panel !== 'NORMAL' && panel !== 'TPA');
            $('#section_patient_insurance').toggle(panel === 'TPA');
            $('#patient_sub_type, #scheme_type, #benificiary_id').prop('required', panel !== '' && panel !== 'NORMAL' && panel !== 'TPA');
            const patient = selectedPatient();
            if (patient) syncCard(patient, false);
        });

        $form.on('submit', function(event) {
            if (pending || !allowed || submitting || navigating) {
                event.preventDefault();
                $('.hiims-loader').hide();
                if (!submitting && !navigating) notice('Complete the patient eligibility check before saving.', true);
                return;
            }
            const $card = $('#jshealth_card_no');
            if (!$card.prop('disabled') && $card.val() && !/^[0-9]{12}$/.test($card.val().trim())) {
                event.preventDefault();
                $('.hiims-loader').hide();
                notice('Enter a valid 12 digit health-card number.', true);
                $card.trigger('focus');
                return;
            }
            if (!form.checkValidity()) {
                event.preventDefault();
                $('.hiims-loader').hide();
                form.reportValidity();
                return;
            }
            submitting = true;
            updateSave();
            $('.hiims-loader').show();
        });

        sourceMode(false);
        updateSave();
        if (oldInput.contact_number) {
            $phone.val(oldInput.contact_number);
            if (oldInput.date_app) $('#date_app').val(oldInput.date_app);
            lookup(false, oldInput);
        } else if (/^[1-9][0-9]{9,}$/.test($phone.val().trim())) lookup(false);
    });
    
    $('#date_app').datepicker('option', 'onSelect', function() {
        lookup(true);
    });
</script>