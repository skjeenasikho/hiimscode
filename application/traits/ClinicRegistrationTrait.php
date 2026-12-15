<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Include and use this trait inside the existing Registration controller.
trait ClinicRegistrationTrait
{
    private function clinic_opd_sp_models()
    {
        $this->load->model([
            'Clinic_opd_single_page_model', 'Registration_model', 'Branch_model',
            'Appointment_model', 'Therapy_model', 'Patient_model',
            'Patient_entry_model', 'Userlead_model', 'Configuration_model', 'Logs_model',
        ]);
    }

    private function clinic_opd_sp_date($value)
    {
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', (string) $value);
        if (!$date || $date->format('Y-m-d') !== $value) {
            throw new InvalidArgumentException('Select a valid appointment date.');
        }
        return $date->format('Y-m-d');
    }

    public function single_page_patient_lookup()
    {
        if (!(int) $this->session->userdata('id')) {
            return $this->output->set_status_header(401)
                ->set_content_type('application/json')
                ->set_output(json_encode(['status' => false, 'message' => 'Please sign in.']));
        }
        try {
            $phone = trim((string) $this->input->get('contact_number'));
            // if (!preg_match('/^[6-9][0-9]{9}$/', $phone)) {
            //     throw new InvalidArgumentException('Enter a valid 10 digit contact number.');
            // }
            $date = $this->clinic_opd_sp_date($this->input->get('date_app') ?: date('Y-m-d'));
            $this->clinic_opd_sp_models();
            $patients = $this->Clinic_opd_single_page_model->patients_by_phone($phone, $date);
            $response = [
                'status' => true, 'patients' => $patients,
                'legacy' => $patients ? null
                    : $this->Clinic_opd_single_page_model->legacy_match($phone, $date),
            ];
        } catch (InvalidArgumentException $e) {
            $response = ['status' => false, 'message' => $e->getMessage()];
        }
        return $this->output->set_content_type('application/json')
            ->set_output(json_encode($response));
    }

    public function save_single_page_opd()
    {
        if ($this->input->method(true) !== 'POST') {
            show_404();
            return;
        }
        if (!(int) $this->session->userdata('id')) {
            show_error('Please sign in before registering a patient.', 401);
            return;
        }

        $this->clinic_opd_sp_models();
        $post = $this->input->post(null, false);
        unset($post[$this->security->get_csrf_token_name()]);
        $transactionOpen = false;
        $saved = false;
        $newPatient = false;
        $convertedS2h = false;
        $locks = [];
        $uploadedFiles = [];

        try {
            $loginBranch = (int) $this->session->userdata('login_branch');
            $branch = $loginBranch;
            $branch = $branch > 0 ? $branch : (int) ($post['branch_id'] ?? 0);
            if ($branch <= 0 || $branch === 270) {
                throw new InvalidArgumentException('Select the actual OPD branch, not Salesforce branch 270.');
            }
            if (!$this->db->where('id', $branch)->count_all_results('branch')) {
                throw new InvalidArgumentException('Selected branch was not found.');
            }
            if ($loginBranch === 0) {
                $accessible = $this->Branch_model->get_clinic_access_branch_list();
                $allowedBranches = array_map('intval', array_column($accessible, 'id'));
                if (!in_array($branch, $allowedBranches, true)) {
                    throw new InvalidArgumentException('You cannot register patients in this branch.');
                }
            }
            $date = $this->clinic_opd_sp_date($post['date_app'] ?? '');
            if ($date < date('Y-m-d')) {
                throw new InvalidArgumentException('Appointment date cannot be in the past.');
            }
            if (($post['type'] ?? 'opd') !== 'opd') {
                throw new InvalidArgumentException('This page supports OPD appointments only.');
            }
            $id = (int) ($post['existing_registration_id'] ?? 0);
            if ($id < 0) {
                throw new InvalidArgumentException('Invalid patient selection.');
            }
            $phone = trim((string) ($post['contact_number'] ?? ''));
            // if (!preg_match('/^[6-9][0-9]{9}$/', $phone)) {
            //     throw new InvalidArgumentException('Enter a valid 10 digit contact number.');
            // }
            $doctorId = (int) ($post['doctor_id'] ?? 0);
            if ($doctorId <= 0 || !$this->db->where('id', $doctorId)->count_all_results('doctor')) {
                throw new InvalidArgumentException('Select a valid doctor.');
            }
            if (!preg_match('/^(?:[01][0-9]|2[0-3]):[0-5][0-9](?::[0-5][0-9])?$/', (string) ($post['time_slot'] ?? ''))) {
                throw new InvalidArgumentException('Select a valid appointment time.');
            }
            foreach (['patient', 'parent_name', 'gender', 'patient_age', 'pin_code',
                'address', 'occupation', 'patient_type', 'diagnosis', 'height', 'weight',
                'allergies', 'surgeries', 'diet_type', 'blood_pressure', 'sugar_level', 'temperature'] as $field) {
                if (!isset($post[$field]) || !is_scalar($post[$field]) || trim((string) $post[$field]) === '') {
                    throw new InvalidArgumentException(ucwords(str_replace('_', ' ', $field)) . ' is required.');
                }
            }
            if (!is_numeric($post['patient_age']) || $post['patient_age'] < 0 || $post['patient_age'] > 120) {
                throw new InvalidArgumentException('Enter a valid age between 0 and 120.');
            }
            // Serialise new registrations from this handler and branch UHID allocation.
            foreach (['opd-phone-' . hash('sha1', $phone), 'opd-uhid-' . $branch] as $lock) {
                $result = $this->db->query('SELECT GET_LOCK(?, 10) AS acquired', [$lock])->row_array();
                if ((int) ($result['acquired'] ?? 0) !== 1) {
                    throw new RuntimeException('Another registration is being saved. Please try again.');
                }
                $locks[] = $lock;
            }
            $this->db->trans_begin();
            $transactionOpen = true;

            $existing = $id > 0 ? $this->Clinic_opd_single_page_model->lock_registration($id) : [];
            if ($id > 0 && !$existing) {
                throw new InvalidArgumentException('Selected patient was not found.');
            }
            if ($existing && (string) $existing['contact_number'] !== $phone) {
                throw new InvalidArgumentException('Patient selection does not match the contact number. Refresh the patient selection.');
            }
            if ($existing) {
                $eligibility = $this->Clinic_opd_single_page_model->eligibility($existing, $date);
                if (!$eligibility['allowed']) {
                    throw new InvalidArgumentException($eligibility['message']);
                }
            } elseif ($this->db->where('contact_number', $phone)->count_all_results('registration')) {
                throw new InvalidArgumentException('This contact has registered patients. Select a patient above, or use Add New Member.');
            }

            $newPatient = !$existing;
            if ($newPatient && trim((string) ($post['source'] ?? '')) === '') {
                throw new InvalidArgumentException('Lead source is required for a new patient.');
            }
            $savedCard = $existing
                ? $this->Clinic_opd_single_page_model->card_for_patient($existing) : '';
            $canAssignCard = $savedCard === ''
                && strtoupper(trim((string) $post['patient_type'])) === 'NORMAL';
            $submittedCard = trim((string) ($post['jshealth_card_no'] ?? ''));
            if ($canAssignCard && !preg_match('/^[0-9]{12}$/', $submittedCard)) {
                throw new InvalidArgumentException('Enter a valid 12 digit health-card number.');
            }
            if ($newPatient || $canAssignCard) {
                healthCardRequired(array_merge($post, [
                    'uhid' => $existing['uhid'] ?? '', 'phone' => $phone,
                ]));
            }
            if ($existing && !$canAssignCard) {
                unset($post['jshealth_card_no']);
            }
            $post['_assign_existing_card'] = $existing && $canAssignCard;


            $registration = $this->clinic_opd_sp_registration_fields($post);
            $registration['doctor_id'] = $doctorId;
            // Registration origin is retained on a normal revisit.
            $registration['contact_number'] = $existing ? $existing['contact_number'] : $phone;
            unset($registration['jshealth_card_no']);
            $areaId = trim((string) ($post['area'] ?? ''));
            $existingArea = trim((string) ($existing['area'] ?? ''));
            if ($existing && ($areaId === (string) ($existing['area_id'] ?? '') || $areaId === $existingArea)) {
                $registration['area_id'] = $existing['area_id'];
                $registration['area'] = $existingArea;
            } else {
                if ($areaId === '' || !ctype_digit($areaId)) {
                    throw new InvalidArgumentException('Select a valid area.');
                }
                $areaName = $this->Registration_model->get_area_name_by_id($areaId);
                if (!$areaName) {
                    throw new InvalidArgumentException('Selected area was not found.');
                }
                $registration['area_id'] = $areaId;
                $registration['area'] = $areaName;
            }

            $convertedS2h = $existing && (int) $existing['branch_id'] === 270;
            $uhid = $existing['uhid'] ?? '';
            if ($newPatient || $convertedS2h || $uhid === '') {
                $uhid = $this->clinic_opd_sp_uhid($branch);
                $registration['uhid'] = $uhid;
                $registration['branch_id'] = $branch;
            }
            $attachments = $this->clinic_opd_sp_uploads($uploadedFiles);
            if ($attachments) {
                $oldAttachments = !empty($existing['attachment'])
                    ? @unserialize($existing['attachment'], ['allowed_classes' => false]) : [];
                $registration['attachment'] = serialize(array_merge(
                    is_array($oldAttachments) ? $oldAttachments : [], $attachments
                ));
            }
            $loginUser = (int) $this->session->userdata('id');
            $group = (int) $this->session->userdata('group_id');
            $now = date('Y-m-d H:i:s');
            if ($newPatient) {
                $registration['created_at'] = $now;
                $registration['added_by'] = $loginUser;
                $id = $this->Registration_model->add_registration($registration);
                if (!$id) {
                    throw new RuntimeException('Unable to register patient.');
                }
            } elseif (!$this->Registration_model->update_registration($id, $registration)) {
                // Some legacy update methods return NULL; rely on transaction status below.
                if ($this->db->trans_status() === false) {
                    throw new RuntimeException('Unable to update patient details.');
                }
            }
            if ($existing && !empty($existing['uhid']) && $existing['uhid'] !== $uhid) {
                // Retain the same assigned card when replacing a temporary UHID.
                $this->db->where('uhid', $existing['uhid'])
                    ->update('arogya_card_assign', ['uhid' => $uhid]);
            }

            $consultancyId = (int) ($post['consultancy_id'] ?? 0);
            $consultancy = $consultancyId > 0 ? $this->Therapy_model->get_service($consultancyId) : [];
            if ($consultancyId > 0 && !$consultancy) {
                throw new InvalidArgumentException('Selected consultancy service was not found.');
            }
            if ($consultancyId > 0) {
                $fee = max(0, (float) ($consultancy['price'] ?? 0));
            } else {
                $manualFee = $post['doctor_fee'] ?? 0;
                if (!is_numeric($manualFee) || (float) $manualFee < 0) {
                    throw new InvalidArgumentException('Enter a valid non-negative doctor fee.');
                }
                $fee = round((float) $manualFee, 2);
            }
            $appointment = [
                'patient_id' => $id, 'uhid' => $uhid, 'branch_id' => $branch,
                'doctor_id' => $doctorId, 'date_app' => $date,
                'time_slot' => $post['time_slot'],
                'blood_pressure' => html_escape($post['blood_pressure']),
                'sugar_level' => html_escape($post['sugar_level']),
                'temperature' => html_escape($post['temperature']),
                'remark' => html_escape($post['remarks'] ?? ''),
                'diagnosis' => $registration['diagnosis'],
                'patient_panel' => $registration['patient_type'] ?: 'NORMAL',
                'doctor_fee' => $fee, 'added_by' => $loginUser, 'created_at' => $now,
            ];
            // Only write additional clinical columns when they exist in this installation.
            foreach (['sub_diagnosis', 'height', 'weight', 'blood_group', 'allergies',
                'surgeries', 'diet_type', 'pulse', 'spo2'] as $field) {
                if (array_key_exists($field, $registration) && $this->db->field_exists($field, 'appointment')) {
                    $appointment[$field] = $registration[$field];
                }
            }
            $entry = $this->Patient_entry_model->get_pat_entry_opd_contact_exist_with_name_gender(
                $branch, $phone, $registration['patient'], $registration['gender']
            );
            $appointment['token'] = (int) ($entry['opd_token'] ?? 0);
            if ($appointment['token'] <= 0) {
                $appointment['token'] = generate_opd_token(['branch_id' => $branch, 'type' => 'opd_patient']);
            }
            $appointmentId = $this->Appointment_model->add_appointment($appointment);
            if (!$appointmentId) {
                throw new RuntimeException('Unable to create appointment.');
            }
            if (!$newPatient) {
                $this->Registration_model->do_inactive_old_opd_patient(['id' => $appointmentId, 'uhid' => $uhid]);
            }
            $this->Registration_model->add_registration_payment_status([
                'uhid' => $uhid, 'patient_id' => $appointmentId, 'branch_id' => $branch,
                'patient_type' => 'opd', 'added_by' => $loginUser, 'group_id' => $group,
            ]);
            if ($consultancyId > 0 && $fee > 0) {
                $serviceId = $this->Patient_model->add_patient_service([
                    'doctor_id' => $doctorId,
                    'service_category' => $consultancy['category'],
                    'service_subcategory' => $consultancy['sub_category'],
                    'service_id' => $consultancy['id'], 'uhid' => $uhid,
                    'branch_id' => $branch, 'product_id' => $consultancy['product_id'],
                    'service_name' => $consultancy['name'], 'service_price' => $fee,
                    'prodcode' => $consultancy['prodcode'], 'hsn_code' => $consultancy['hsn_code'],
                    'status' => 'completed', 'patient_type' => 'opd',
                    'patient_id' => $appointmentId, 'added_by' => $loginUser, 'group_id' => $group,
                ]);
                if (!$serviceId) {
                    throw new RuntimeException('Unable to add consultancy service.');
                }
            }
            if ($newPatient && !empty($post['source'])) {
                $referral = [
                    'uhid' => $uhid, 'registration_id' => $id,
                    'doctor_id' => html_escape($post['referral_doctor_id'] ?? ''),
                    'referral_name' => html_escape($post['referral_name'] ?? ''),
                    'referral_mobile' => html_escape($post['referral_mobile'] ?? ''),
                    'source' => html_escape($post['source']),
                    'referral_uhid' => $post['referral_uhid'] ?? '',
                ];
                foreach (['source_selected1', 'source_selected2', 'source_selected3'] as $key) {
                    if (!empty($post[$key])) {
                        $referral['source_selected'] = html_escape($post[$key]);
                        break;
                    }
                }
                $this->Registration_model->add_patient_referral($referral);
            }
            $lead = $this->Userlead_model->get_lead_by_uhid($uhid);
            if (!empty($lead['id'])) {
                $this->Userlead_model->update_user_leads($lead['id'], ['status' => 'confirmed']);
            }
            $this->Logs_model->write_logs([
                'branch_id' => $branch, 'uhid' => $uhid,
                'log_title' => $newPatient ? 'Patient Registration' : 'Revisit Patient Appointment',
                'notes' => 'Admin<b> {{ADMIN_USER_NAME}} </b>saved OPD appointment '
                    . (int) $appointmentId . ' for patient UHID ' . html_escape($uhid) . ' on ' . $now,
            ]);
            if ($this->db->trans_status() === false || !$this->db->trans_commit()) {
                throw new RuntimeException('Unable to save patient and appointment.');
            }
            $transactionOpen = false;
            $saved = true;
            foreach ($locks as $lock) {
                $this->db->query('SELECT RELEASE_LOCK(?)', [$lock]);
            }
            $locks = [];

            // External effects happen after commit: a mail/API failure must not recreate the appointment.
            $warnings = $this->clinic_opd_sp_after_save(
                $newPatient, $convertedS2h, $existing, $registration, $appointment,
                $id, $appointmentId, $post
            );
            $message = 'Patient details saved and OPD appointment created. UHID: '
                . $uhid . ', Token: ' . $appointment['token'] . '.';
            if ($warnings) {
                $message .= ' Some integrations need follow-up; see application logs.';
            }
            $this->session->set_flashdata('success', $message);
            $this->session->unset_userdata('clinic_opd_sp_old_input');
            $fileCharges = $registration['patient_type'] !== 'NORMAL'
                && ($post['fileCharges'] ?? 'no') === 'yes';
            if ($fee > 0 || $fileCharges) {
                $redirect = 'clinic/registration/appointment/' . $appointmentId;
                if ($fileCharges) {
                    $redirect .= '?fileCharges=' . rawurlencode($registration['patient_type']);
                }
                redirect($redirect);
            } else {
                redirect('clinic/registration/index');
            }
        } catch (Throwable $e) {
            if ($transactionOpen) {
                $this->db->trans_rollback();
            }
            foreach ($locks as $lock) {
                $this->db->query('SELECT RELEASE_LOCK(?)', [$lock]);
            }
            if (!$saved) {
                foreach ($uploadedFiles as $path) {
                    if (is_file($path)) {
                        unlink($path);
                    }
                }
            }
            log_message('error', 'Single-page OPD: ' . $e->getMessage());
            $this->session->set_flashdata('error', $saved
                ? 'Appointment was saved. Check application logs before retrying.' : $e->getMessage());
            if (!$saved) {
                $this->session->set_flashdata('clinic_opd_sp_old_input', $post);
            }
            redirect('clinic/registration/index');
        }
    }

    private function clinic_opd_sp_registration_fields(array $post)
    {
        $map = [
            'patient' => 'patient', 'doctor_id' => 'doctor_id', 'parent_name' => 'parent_name',
            'gender' => 'gender', 'age' => 'patient_age', 'contact_number' => 'contact_number',
            'whatsapp_no' => 'whatsapp_no', 'email_address' => 'email_address', 'pin_code' => 'pin_code',
            'address' => 'address', 'tehsil' => 'tehsil', 'city' => 'city', 'state' => 'state',
            'country' => 'country', 'marital_status' => 'marital_status', 'aadhar_card_no' => 'aadhar_card_no',
            'occupation' => 'occupation', 'height' => 'height', 'weight' => 'weight',
            'blood_group' => 'bloodgroup', 'allergies' => 'allergies', 'surgeries' => 'surgeries',
            'diet_type' => 'diet_type', 'last_day_full_diet' => 'day_diet',
            'guardian_name' => 'guardian_name', 'guardian_mobile' => 'guardian_mobile',
            'guardian_age' => 'guardian_age', 'guardian_occupation' => 'guardian_occupation',
            'guardian_medical_history' => 'guardian_medical_history', 'guardian_name2' => 'guardian_name2',
            'guardian_mobile2' => 'guardian_mobile2', 'guardian_age2' => 'guardian_age2',
            'guardian_occupation2' => 'guardian_occupation2', 'guardian_medical_history2' => 'guardian_medical_history2',
            'spouse_name' => 'spouse_name', 'spouse_mobile' => 'spouse_mobile', 'spouse_age' => 'spouse_age',
            'spouse_occupation' => 'spouse_occupation', 'spouse_medical_history' => 'spouse_medical_history',
            'family_address' => 'family_address', 'family_city' => 'family_city', 'family_state' => 'family_state',
            'patient_type' => 'patient_type', 'patient_sub_type' => 'patient_sub_type',
            'scheme_type' => 'scheme_type', 'benificiary_id' => 'benificiary_id',
            'insurance_company' => 'insurance_company', 'diagnosis' => 'diagnosis',
            'sub_diagnosis' => 'sub_diagnosis', 'ayush_covered' => 'ayush_covered',
            'pulse' => 'pulse', 'spo2' => 'spo2', 'religion' => 'religion',
            'gst_number' => 'gst_number', 'referral_clinic' => 'referral_clinic',
        ];
        $fields = [];
        foreach ($map as $column => $input) {
            if (array_key_exists($input, $post)) {
                $fields[$column] = html_escape(html_entity_decode((string) $post[$input], ENT_QUOTES, 'UTF-8'));
            }
        }
        $prefix = trim((string) ($post['prefix'] ?? ''));
        $fields['patient'] = html_escape(html_entity_decode(trim($prefix . ' ' . trim($post['patient'])), ENT_QUOTES, 'UTF-8'));
        $addiction = $post['addiction'] ?? [];
        if (!is_array($addiction)) {
            throw new InvalidArgumentException('Invalid addiction selection.');
        }
        foreach ($addiction as &$value) {
            if ($value === 'Other' && !empty($post['addiction_other'])) {
                $value = trim($post['addiction_other']);
            }
        }
        unset($value);
        $fields['addiction'] = serialize($addiction);
        if (isset($post['fileCharges'])) {
            $fields['fileCharges'] = $post['fileCharges'] === 'yes' ? 'yes' : 'no';
        }
        if (($post['religion'] ?? '') === 'Other') {
            $fields['religion'] = html_escape(trim($post['religion_other'] ?? ''));
        }
        $fields['scheme_type'] = html_escape(
            $post['patient_type'] === 'TPA' ? ($post['scheme_type2'] ?? '') : ($post['scheme_type'] ?? '')
        );
        return $fields;
    }

    private function clinic_opd_sp_uhid($branch)
    {
        $last = (string) $this->Registration_model->get_branch_last_uhid($branch);
        $code = (string) $this->Branch_model->get_branch_code($branch);
        if ($code === '') {
            throw new RuntimeException('Branch UHID code is missing.');
        }
        $year = date('Y');
        $number = 1;
        if (substr($last, 0, strlen($code)) === $code && substr($last, -4) === $year) {
            $suffix = substr($last, strlen($code), -4);
            if (ctype_digit($suffix)) {
                $number = (int) $suffix + 1;
            }
        }
        $uhid = $code . sprintf('%02d', $number) . $year;
        if ($this->db->where('uhid', $uhid)->count_all_results('registration')) {
            throw new RuntimeException('UHID allocation conflict. Please retry.');
        }
        return $uhid;
    }

    private function clinic_opd_sp_uploads(&$uploadedFiles)
    {
        $attachments = [];
        if (empty($_FILES['attachment']['name']) || !is_array($_FILES['attachment']['name'])) {
            return $attachments;
        }
        $this->load->library('upload');
        foreach ($_FILES['attachment']['name'] as $i => $name) {
            if ($name === '') {
                continue;
            }
            foreach (['name', 'type', 'tmp_name', 'error', 'size'] as $key) {
                $_FILES['opd_attachment'][$key] = $_FILES['attachment'][$key][$i];
            }
            $this->upload->initialize([
                'upload_path' => './public/uploads/images/patient',
                'allowed_types' => 'jpg|jpeg|png|pdf', 'max_size' => 2048, 'encrypt_name' => true,
            ]);
            if (!$this->upload->do_upload('opd_attachment')) {
                throw new InvalidArgumentException(strip_tags($this->upload->display_errors()));
            }
            $file = $this->upload->data();
            $uploadedFiles[] = $file['full_path'];
            $attachments[] = 'uploads/images/patient/' . $file['file_name'];
        }
        unset($_FILES['opd_attachment']);
        return $attachments;
    }

    private function clinic_opd_sp_after_save($newPatient, $convertedS2h, $existing, $registration,
        $appointment, $registrationId, $appointmentId, $post)
    {
        $warnings = [];
        $run = static function ($name, $callback) use (&$warnings) {
            try {
                $callback();
            } catch (Throwable $e) {
                $warnings[] = $name;
                log_message('error', 'Saved OPD integration [' . $name . ']: ' . $e->getMessage());
            }
        };
        $patient = array_merge($existing ?: [], $registration, ['uhid' => $appointment['uhid']]);
        if ($newPatient || !empty($post['_assign_existing_card'])) {
            if (!empty($post['jshealth_card_no']) && in_array($appointment['patient_panel'], assignByPanel())) {
                $run('health card', function () use ($post, $appointment, $registrationId, $appointmentId, $newPatient, $patient) {
                    addOrUpdate($this, ['coins' => 0, 'patient' => [
                        'uhid' => $appointment['uhid'], 'contact_number' => $patient['contact_number'],
                    ]]);
                    mapArogyCardWithPatient([
                        'card_number' => $post['jshealth_card_no'], 'uhid' => $appointment['uhid'],
                        'phone' => $patient['contact_number'],
                        'patient_id' => $newPatient ? $registrationId : $appointmentId,
                    ]);
                });
            }
        }
        if ($newPatient) {
            $run('Salesforce registration', function () use ($patient, $registrationId, $appointment) {
                $this->SaleforcePushRegisterationData($patient, $registrationId, $appointment['uhid']);
            });
            if (!empty($post['referral_uhid'])) {
                $run('referral points', function () use ($registrationId, $patient, $appointment) {
                    arogyaPointTransaction([
                        'order_id' => $registrationId, 'slug_type' => 'consultant', 'order_price' => 500,
                        'sell_type' => 'service', 'registration_id' => $registrationId,
                        'patient' => ['uhid' => $appointment['uhid'], 'contact_number' => $patient['contact_number']],
                    ]);
                });
            }
        } elseif ($convertedS2h) {
            $run('Salesforce UHID conversion', function () use ($registrationId) {
                $this->SaleforceUpdateUhidOrder($registrationId);
            });
        }
        $run('NetSuite', function () use ($patient, $appointment, $appointmentId, $newPatient, $convertedS2h) {
            $this->load->library('NetsuiteService');
            $this->netsuiteservice->customerCreation(array_merge($patient, $appointment, [
                'patient_id' => $appointmentId, 'consultancy_fee' => $appointment['doctor_fee'],
                'visit_date' => $appointment['date_app'], 'slug' => $newPatient ? 'registration' : 'revisit',
                'isSaleForce' => $convertedS2h, 'sync' => 1,
            ]));
        });
        $run('patient notifications', function () use ($patient, $appointment, $newPatient) {
            $configuration = $this->Configuration_model->get_configuration();
            if (($configuration['sms'] ?? '') !== 'on') {
                return;
            }
            $uhid = $appointment['uhid'];
            $token = $appointment['token'];
            $message = "Your registration has been done. UHID No. $uhid and Token No. $token. Please wait for your number - Jeena Sikho HiiMS";
            $this->sendsmslib->sendSmsHiims($patient['contact_number'], $message, '1777178713667400790', 'HIIMSH');
            if ($newPatient && !empty($patient['whatsapp_no'])) {
                $this->whatsappmessages->SendWhatsAppMessage([
                    'type' => 'template', 'to' => ['91' . $patient['whatsapp_no']],
                    'content' => ['template_name' => 'patient_register', 'language' => 'en',
                        'params' => [$patient['patient'], $uhid, $token], 'tt1' => 'PID'],
                ]);
            }
        });
        return $warnings;
    }
}
