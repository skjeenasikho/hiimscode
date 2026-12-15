<script>
    $(function() {
        const form = document.getElementById('registrationfrm');
        const $form = $(form);
        const $phone = $('#register_contact_number2');
        const $patientSelect = $('#revisit_patient');
        const $registrationId = $('#existing_registration_id');
        const $save = $('#regSubmit');
        const $notice = $('#opd_single_page_notice');
        const base = <?= json_encode(base_url(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
        const oldInput = <?= json_encode($opdOldInput ?: new stdClass(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
        let patients = [];
        let xhr = null;
        let pending = false;
        let legacyPending = false;
        let allowed = true;
        let lookupSequence = 0;
        let debounce;
        let submitting = false;

        function notice(message, danger) {
            $notice.text(message || '').toggleClass('alert-danger', !!danger)
                .toggleClass('alert-info', !danger).toggle(!!message);
        }

        function sourceMode(revisit) {
            const $fields = $form.find('[name="source"], [name^="source_selected"], ' +
                '[name="referral_doctor_id"], [name="referral_name"], ' +
                '[name="referral_mobile"], [name="referral_uhid"], [name="referral"]');
            $fields.prop('disabled', revisit);
            $('#source').prop('required', !revisit);
            if (revisit) {
                $('#source_section, #tv, #newspaper, #social_Media, #doctor, ' +
                    '#referral_section_other, #referral_section_other2').hide();
            } else {
                $('#source_section').show();
            }
        }

        function setSelect($field, value, label) {
            value = value === null || value === undefined ? '' : String(value);
            if (value && !$field.find('option').filter(function() {
                    return String(this.value) === value;
                }).length) {
                $field.append(new Option(label || value, value));
            }
            $field.val(value).trigger('change.select2');
        }

        function setField(name, value) {
            const $field = $form.find('[name="' + name + '"]');
            if (!$field.length || $field.is(':file')) return;
            if ($field.is('select')) setSelect($field, value);
            else $field.val(value === null || value === undefined ? '' : value);
        }

        /* function lockCard(patient) {
            $('#jshealth_card_no').val(patient.card || '').prop('readonly', true)
                .prop('required', false).prop('disabled', true);
            $('.jsRequired').text('');
        } */
        function lockCard(patient) {
            const $card = $('#jshealth_card_no');
            const savedCard = String(patient.card || '').trim();
            const patientId = String(patient.pid);

            const patientType = String(
                $('#patient_type').val() || patient.patient_type || ''
            ).trim().toUpperCase();

            const canEnterCard = patientType === 'NORMAL' && savedCard === '';

            // Reset only when switching patients.
            if ($card.data('cardPatientId') !== patientId) {
                $card.val(savedCard);
                $card.data('cardPatientId', patientId);
            }

            if (savedCard !== '') {
                $card.val(savedCard);
            }

            $card
                .prop('readonly', !canEnterCard)
                .prop('disabled', !canEnterCard)
                .prop('required', canEnterCard);

            $('.jsRequired').text(canEnterCard ? '*' : '');
        }

        function renderEligibility(patient) {
            allowed = !patient || !!patient.eligibility.allowed;
            $save.prop('disabled', !allowed || pending);
            notice(patient ? patient.eligibility.message : '', !allowed);
        }

        function fillPatient(patient) {
            $registrationId.val(patient.pid);
            $phone.val(patient.contact_number || '').prop('readonly', true);
            let name = $.trim(patient.patient || '');
            const prefixMatch = name.match(/^(Mr\.?|Mrs\.?|Ms\.?|Master\.?|Baby\.?|Dr\.?)\s+/i);
            if (prefixMatch) {
                const prefix = prefixMatch[1].replace(/\.$/, '');
                setSelect($('#prefix'), prefix);
                name = name.slice(prefixMatch[0].length);
            } else {
                setSelect($('#prefix'), '');
            }
            setField('patient', name);
            const map = {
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
                // diagnosis: 'diagnosis',
                // sub_diagnosis: 'sub_diagnosis',
                height: 'height',
                weight: 'weight',
                bloodgroup: 'blood_group',
                surgeries: 'surgeries',
                diet_type: 'diet_type',
                day_diet: 'last_day_full_diet',
                pulse: 'pulse',
                spo2: 'spo2',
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
                gst_number: 'gst_number'
            };
            Object.keys(map).forEach(function(name) {
                setField(name, patient[map[name]]);
            });
            if(patient?.refresh === true) {
                setTimeout(() => {
                    $('#pin_code').trigger('keyup');
                }, 500);
            } else {
                setSelect($('#patient_area'), patient.area_id || patient.area || '', patient.area || '');
            }
            // The old view sometimes stores serialized allergies. Use its existing parser result.
            setField('allergies', patient.allergies_value);
            const panel = patient.patient_type || '';
            setField('patient_type', panel);
            $('#patient_type').trigger('change');
            setField('patient_sub_type', patient.patient_sub_type);
            setField('scheme_type', patient.scheme_type);
            setField('scheme_type2', patient.scheme_type);
            setField('benificiary_id', patient.benificiary_id);
            setField('insurance_company', patient.insurance_company);
            setField('ayush_covered', patient.ayush_covered);
            setField('height', decodeHtml(patient.height));
            $('#section_patient_type').toggle(panel !== '' && panel !== 'NORMAL' && panel !== 'TPA');
            $('#section_patient_insurance').toggle(panel === 'TPA');
            const religions = $('#religion option').map(function() {
                return this.value;
            }).get();
            if (patient.religion && religions.indexOf(patient.religion) === -1) {
                setField('religion', 'Other');
                $('#religion').trigger('change');
                setField('religion_other', patient.religion);
            } else {
                setField('religion', patient.religion);
                $('#religion').trigger('change');
            }
            const addictions = patient.addiction_values || [];
            const known = [];
            $form.find('[name="addiction[]"]').each(function() {
                known.push(this.value);
                this.checked = addictions.indexOf(this.value) !== -1;
            });
            const custom = addictions.filter(function(value) {
                return known.indexOf(value) === -1;
            });
            if (custom.length) $('#ad_Checkbox5').prop('checked', true);
            $('#ad_Checkbox5').trigger('change');
            setField('addiction_other', custom.join(', '));
            sourceMode(true);
            lockCard(patient);
            renderEligibility(patient);
            $('#linkAddMember').attr('href', base + 'admin/registration/add_member/' + patient.pid);
        }

        function decodeHtml(value) {
            const textarea = document.createElement('textarea');
            textarea.innerHTML = String(value ?? '');
            return textarea.value;
        }

        function legacyLookup(phone) {
            legacyPending = true;
            pending = true;
            $save.prop('disabled', true);

            return $.ajax({
                    url: base + 'admin/ajaxdata/check_register_patient_exist2',
                    type: 'GET',
                    dataType: 'json',
                    data: {
                        contact_number: phone
                    },
                    beforeSend: function() {
                        $('.loaderSection').css('display', 'flex');
                    },
                    complete: function() {
                        $('.loaderSection').css('display', 'none');
                    }
                })
                .done(function(result) {
                    if ($phone.val().trim() !== phone || Array.isArray(result) || !result){
                        patientReferral(result, phone);
                        return;
                    } 

                    if (result.id) {
                        window.location.href = base + 'admin/lead/registration/' + result.id;
                    } else if (result.pre_booking_id) {
                        allowed = false;
                        $save.prop('disabled', true);

                        window.location.href = base
                            + 'admin/prebooking/active_detail/'
                            + encodeURIComponent(result.pre_booking_id);

                        return;
                    } else if (result.opd_token) {
                        setField('patient', result.name || '');
                        setField('patient_age', result.age || '');
                        setField('gender', result.gender || '');
                        setField('address', result.patient_address || '');
                        setField('state', result.patient_state || '');
                    } else if (result.refferral_type === 'referral_by_web') {
                        setField('patient', result.name || '');
                        setField('email_address', result.email || '');
                        setField('gender', result.gender || '');
                    }
                })
                .fail(function() {
                    allowed = false;
                    notice('Lead lookup failed. Retry before registering a new patient.', true);
                })
                .always(function() {
                    legacyPending = false;
                    pending = false;
                    $save.prop('disabled', !allowed);
                });
        }

        const patientReferral = (result, number) => {
			$('select[name=referral_name]').children().remove();
			$('input[name=referral_uhid]').remove();
			$('input[name=referral_mobile]').val('');
		  	if(!result || result == null){
				$('#source, #patient') .val('');
				$.ajax({
					url: `<?= base_url('arogya/patientRefferalWeb') ?>`,
					method: 'POST',
					beforeSend: function() {
						$('.loaderSection').css({'display': 'flex'});
					},
					data: {number: number},
					success: function(response) {
						if (!response || response.trim() === '') {
							console.log('Response is empty');
							return;
						}
						let details = JSON.parse(response);
						if(details?.status){
							$('#source') .val('patient_referral');
							$('#referral_section_other, #referral_section_other2').show();
							$('input[name=referral_mobile]').prop('readonly', true);
							let referral_mobile = document.getElementById('referral_mobile');
							referral_mobile.value = details.by_phone;
							$("#patient").val(details?.name);
							checkIsPatientLoyal(referral_mobile)
						}
					},
					error: function(jqXHR, textStatus, errorThrown) {
						console.log(textStatus, errorThrown);
					},
					complete: function(){
						$('.loaderSection').css({'display': 'none'});
					}

				})
			}
	    }

        function lookup(preserveEdits, restore) {
            const phone = $phone.val().trim();
            if (!/^[1-9][0-9]{9,}$/.test(phone)) return;
            const sequence = ++lookupSequence;
            if (xhr) xhr.abort();
            pending = true;
            $save.prop('disabled', true);
            const oldId = restore ? String(restore.existing_registration_id || '') : String($registrationId.val());
            xhr = $.ajax({
                url: base + 'admin/registration/single_page_patient_lookup',
                type: 'GET',
                dataType: 'json',
                data: {
                    contact_number: phone,
                    date_app: $('#date_app').val()
                },
                beforeSend: function() {
                    $('.loaderSection').css('display', 'flex');
                }
            }).done(function(response) {
                if (sequence !== lookupSequence) return;
                if (!response.status) {
                    allowed = false;
                    notice(response.message || 'Unable to look up patient.', true);
                    return;
                }
                patients = response.patients || [];
                $patientSelect.empty().append(new Option('-- Select Patient --', ''));
                patients.forEach(function(patient) {
                    const label = patient.patient + ' (' + (patient.uhid || 'Temporary UHID') + ')' +
                        (patient.eligibility.allowed ? '' : ' — Not eligible');
                    $patientSelect.append(new Option(label, patient.pid));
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
                    if ((Number(selected.branch_id) === 270) && !restore && !preserveEdits) {
                        window.location.href = base + 'admin/registration/patient/' + selected.pid;
                        return;
                    }
                    if (preserveEdits && String(selected.pid) === String($registrationId.val())) {
                        renderEligibility(selected);
                    } else {
                        fillPatient(selected);
                    }
                    if (restore) restoreFields(restore);
                } else {
                    $registrationId.val('');
                    allowed = true;
                    sourceMode(false);
                    notice('', false);
                    if (restore) restoreFields(restore);
                    else legacyLookup(phone);
                }
            }).fail(function(_, status) {
                if (status === 'abort' || sequence !== lookupSequence) return;
                allowed = false;
                notice('Patient lookup failed. Please retry before saving.', true);
            }).always(function() {
                if (sequence !== lookupSequence) return;
                pending = legacyPending;
                $save.prop('disabled', !allowed || pending);
                if (!legacyPending) {
                    $('.loaderSection').css('display', 'none');
                }
            });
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
            const panel = values.patient_type || '';
            $('#section_patient_type').toggle(panel !== '' && panel !== 'NORMAL' && panel !== 'TPA');
            $('#section_patient_insurance').toggle(panel === 'TPA');
            $('#patient_type').trigger('change');
            if (!$registrationId.val()) setField('jshealth_card_no', values.jshealth_card_no || '');
        }

        $patientSelect.on('change', function() {
            const patient = patients.find(function(p) {
                return String(p.pid) === String($patientSelect.val());
            });
            if (!patient) {
                allowed = false;
                $save.prop('disabled', true);
                $registrationId.val('');
                return;
            }
            if (Number(patient.branch_id) === 270) {
                window.location.href = base + 'admin/registration/patient/' + patient.pid;
                return;
            }
            fillPatient(patient);
        });

        $phone.on('input', function() {
            clearTimeout(debounce);
            ++lookupSequence;
            if (xhr) xhr.abort();
            pending = false;
            allowed = false;
            $save.prop('disabled', true);
            $registrationId.val('');
            $('#revisit_patient_div').hide();
            const phone = this.value.trim();
            $("#phone_error").text('');

            // if (phone !== '' && !/^[6-9]/.test(phone)) {
            //     $("#phone_error").text("Number must start with 6, 7, 8 or 9.");
            // } else 
            if (/^[1-9][0-9]{9,}$/.test(phone)) {
                debounce = setTimeout(function() {
                    lookup(false);
                }, 300);
            } else if (phone.length > 0 && phone.length < 10) {
                debounce = setTimeout(function() {
                    $("#phone_error").text("Enter a valid number.");
                }, 800);
            }
        });
        $('#date_app').on('change', function() {
            lookup(true);
        });

        $form.on('submit', function(event) {
            if (pending || !allowed || submitting) {
                event.preventDefault();
                $('.hiims-loader').hide();
                if (!submitting) notice('Wait for the patient eligibility check before saving.', true);
                return;
            }
            if (!form.checkValidity()) {
                event.preventDefault();
                $('.hiims-loader').hide();
                form.reportValidity();
                return;
            }
            submitting = true;
            $save.prop('disabled', true);
        });

        $('#patient_type').on('change.opdSinglePage', function() {
            if ($registrationId.val()) {
                const patient = patients.find(function(p) {
                    return String(p.pid) === String($registrationId.val());
                });
                if (patient) lockCard(patient);
            }
        });
        sourceMode(false);
        if (oldInput.contact_number) {
            $phone.val(oldInput.contact_number);
            lookup(false, oldInput);
        } else if (/^[1-9][0-9]{9,}$/.test($phone.val().trim())) {
            lookup(false);
        }
    });
    
    $('#date_app').datepicker('option', 'onSelect', function() {
        lookup(true);
    });
</script>