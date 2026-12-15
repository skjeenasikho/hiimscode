<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Clinical_assessment_model extends CI_Model
{
    protected $table = 'clinical_assessment';

    protected $medicineTable = 'clinical_assessment_medicines';

    protected $therapyTable = 'clinical_assessment_therapies';

    protected $historyTable = 'clinical_assessment_history';

    protected $aiTable = 'clinical_assessment_ai_response';

    protected $jatayuConfigTable = 'doctor_jatayu_config';

    // ==========================================
    // MAIN SAVE FUNCTION
    // ==========================================

    public function saveAssessment(array $context, array $payload)
    {
        $dbDebug = $this->db->db_debug;

        $this->db->db_debug = FALSE;

        $this->db->trans_begin();

        try {

            $now = date('Y-m-d H:i:s');

            $formType = $context['form_type'];

            // Prepare clinical assessment
            $assessment = $this->prepareAssessment($context, $payload);

            // Validate and prepare prescription rows
            $medicines = $this->prepareMedicines($payload['updatedPrescribedMedicines'] ?? [], $context['branch_id']);

            $therapies = $this->prepareTherapies($payload['therapies'] ?? [], $context['branch_id']);

            // ==================================
            // LOCK EXISTING ASSESSMENT
            // ==================================

            $query = $this->db->query(
                "SELECT *
                 FROM {$this->table}
                 WHERE patient_type = ?
                 AND visit_id = ?
                 AND form_type = ?
                 FOR UPDATE",
                [
                    $context['patient_type'],
                    $context['visit_id'],
                    $formType
                ]
            );

            $this->checkQuery($query);

            $existing = $query->row_array();

            $data = [
                'registration_id' => $context['registration_id'],

                'visit_id' => $context['visit_id'],

                'patient_type' => $context['patient_type'],

                'uhid' => $context['uhid'],

                'branch_id' => $context['branch_id'],

                'doctor_id' => $context['doctor_id'],

                'form_type' => $formType,

                'chief_complaint' => $assessment['chief_complaint'],

                'provisional_diagnosis' => $assessment['provisional_diagnosis'],

                'final_diagnosis' => $assessment['final_diagnosis'],

                'assessment_json' => $this->encodeJson($assessment['data']),

                'recommended_care_type' => $assessment['recommended_care_type'],

                'follow_up_date' => $assessment['follow_up_date'],

                'schema_version' => 1,

                'status' => $context['status'],

                'completed_at' => $context['status'] === 'completed' ? $now : NULL
            ];

            // ==================================
            // UPDATE EXISTING ASSESSMENT
            // ==================================

            if (!empty($existing)) {

                if (
                    (int) $existing['branch_id'] !== $context['branch_id'] ||
                    (int) $existing['registration_id'] !== $context['registration_id']
                ) {
                    throw new DomainException('Assessment context mismatch');
                }

                if (
                    $context['assessment_id'] !== (int) $existing['id'] ||
                    $context['revision'] !== (int) $existing['revision']
                ) {
                    throw new DomainException('Assessment already exists or has been updated. Please reload the saved assessment.', 409);
                }

                if (
                    $existing['status'] === 'completed' &&
                    $context['status'] === 'draft'
                ) {
                    throw new DomainException('Completed assessment cannot be converted to draft.');
                }

                $assessmentId = (int) $existing['id'];

                // Save previous version
                $this->saveHistory($existing, $context['doctor_id']);

                $data['revision'] = (int) $existing['revision'] + 1;

                $data['updated_by'] = $context['doctor_id'];

                $data['updated_at'] = $now;

                $this->checkQuery(
                    $this->db
                        ->where('id', $assessmentId)
                        ->where(
                            'revision',
                            $context['revision']
                        )
                        ->update($this->table, $data)
                );

                if ($this->db->affected_rows() !== 1) {
                    throw new DomainException('Assessment revision conflict.', 409);
                }

                // Remove old prescription rows
                $this->checkQuery(
                    $this->db
                        ->where(
                            'assessment_id',
                            $assessmentId
                        )
                        ->delete($this->medicineTable)
                );

                $this->checkQuery(
                    $this->db
                        ->where(
                            'assessment_id',
                            $assessmentId
                        )
                        ->delete($this->therapyTable)
                );
            } else {

                // ==============================
                // INSERT NEW ASSESSMENT
                // ==============================

                if (
                    $context['assessment_id'] !== 0 ||
                    $context['revision'] !== 0
                ) {
                    throw new DomainException('Assessment no longer exists.', 409);
                }

                $data['revision'] = 1;

                $data['created_by'] = $context['doctor_id'];

                $data['created_at'] = $now;

                $this->checkQuery(
                    $this->db->insert(
                        $this->table,
                        $data
                    )
                );

                $assessmentId =
                    (int) $this->db->insert_id();

                if ($assessmentId <= 0) {
                    throw new RuntimeException('Unable to create assessment');
                }
            }

            // ==================================
            // SAVE MEDICINES
            // ==================================

            foreach ($medicines as &$medicine) {

                $medicine['assessment_id'] = $assessmentId;

                $medicine['created_at'] = $now;
            }

            unset($medicine);

            if (!empty($medicines)) {

                $this->checkQuery(
                    $this->db->insert_batch(
                        $this->medicineTable,
                        $medicines
                    )
                );
            }

            // ==================================
            // SAVE THERAPIES
            // ==================================

            foreach ($therapies as &$therapy) {

                $therapy['assessment_id'] = $assessmentId;

                $therapy['created_at'] = $now;
            }

            unset($therapy);

            if (!empty($therapies)) {

                $this->checkQuery(
                    $this->db->insert_batch(
                        $this->therapyTable,
                        $therapies
                    )
                );
            }

            /** AI Response */
            if (
                $context['status'] === 'completed' &&
                !empty($context['ai_response_id'])
            ) {

                $this->checkQuery(

                    $this->consumeAiResponse(
                        $context['ai_response_id'],
                        $assessmentId,
                        $context
                    )

                );

                if ($this->db->affected_rows() !== 1) {

                    throw new DomainException(
                        'Invalid or already consumed AI response.',
                        409
                    );
                }
            }

            // Mark appointment as checked by doctor
            if (
                $context['status'] === 'completed' &&
                $context['patient_type'] === 'opd'
            ) {

                $this->checkQuery(
                    $this->db
                        ->set('doctor_checked', 'yes')
                        ->where('id', $context['visit_id'])
                        ->update('appointment')
                );
            }

            // ==================================
            // COMMIT
            // ==================================

            if ($this->db->trans_status() === FALSE) {

                throw new RuntimeException('Clinical assessment transaction failed');
            }

            if (!$this->db->trans_commit()) {

                throw new RuntimeException('Unable to commit assessment');
            }

            return [
                'status'        => TRUE,
                'assessment_id' => $assessmentId,
                'revision'      => $data['revision'],
                'message'       => 'Assessment saved successfully'
            ];
        } catch (DomainException $e) {

            $this->db->trans_rollback();

            return [
                'status' => FALSE,
                'message' => $e->getMessage(),
                'http_code' =>
                $e->getCode() === 409 ? 409 : 400
            ];
        } catch (Throwable $e) {

            $this->db->trans_rollback();

            log_message(
                'error',
                'Clinical assessment save failed. Visit: ' .
                    $context['visit_id'] .
                    ', error code: ' .
                    $e->getCode()
            );

            return [
                'status' => FALSE,
                'message' => 'Unable to save clinical assessment.',
                'http_code' => 500
            ];
        } finally {

            $this->db->db_debug = $dbDebug;
        }
    }


    // ==========================================
    // PREPARE GENERAL / DISEASE ASSESSMENT
    // ==========================================

    protected function prepareAssessment(array $context, array $payload)
    {
        $chiefComplaint = NULL;
        $provisionalDiagnosis = NULL;
        $finalDiagnosis = NULL;
        $followUpDate = NULL;

        $formType = $context['form_type'];

        if ($formType === 'general') {

            $assessment = $payload['updatedResponse'] ?? NULL;

            if (!is_array($assessment) || empty($assessment)) {
                throw new DomainException('General assessment data is missing.');
            }

            $allowedSections = [
                'patientPresentation',
                'medications',
                'systemicReview',
                'specializedHistory',
                'physicalExamination',
                'investigations',
                'treatmentPlan'
            ];

            $assessment = array_intersect_key($assessment, array_flip($allowedSections));

            $chiefComplaint = $this->toText($assessment['patientPresentation']['chiefComplaint'] ?? []);

            $provisionalDiagnosis = $this->toText($assessment['investigations']['diagnosis']['provisional'] ?? NULL);

            $finalDiagnosis = $this->toText($assessment['investigations']['diagnosis']['final'] ?? NULL);

            // Prescription table is authoritative
            unset($assessment['treatmentPlan']['prescribedMedicines']);

            $this->validatePainMapping($assessment['physicalExamination']['painMapping'] ?? []);

            $this->validatePainScale($assessment['physicalExamination']['pain']['scale'] ?? NULL);
        } else {

            $assessment = $payload['diseaseAssessment'] ?? NULL;

            if (!is_array($assessment) || empty($assessment)) {
                throw new DomainException('Disease assessment data is missing.');
            }

            $assessment = $this->validateDiseaseAssessment($assessment, $formType);

            // Searchable summary fields
            $complaints = [];

            foreach ($assessment as $section) {

                foreach ($section['fields'] as $field) {

                    $label = strtolower(trim($field['label']));

                    if ($label === 'chief complaints') {

                        $complaints[] = $this->toText($field['value']);
                    }

                    if ($label === 'provisional diagnosis') {

                        $provisionalDiagnosis = $this->toText($field['value']);
                    }

                    if ($label === 'final diagnosis') {

                        $finalDiagnosis = $this->toText($field['value']);
                    }

                    if ($label === 'follow-up date') {

                        $followUpDate = $this->validateDate($field['value']);
                    }
                }
            }

            $chiefComplaint = implode(
                ', ',
                array_unique(
                    array_filter($complaints)
                )
            );
        }

        $careType = $payload['recommendedCareType'] ?? '';

        if (!in_array($careType, ['', 'followup', 'ipd', 'daycare'], TRUE)) {

            throw new DomainException('Invalid recommended care type.');
        }

        // Prevent empty completed assessment
        if (
            $context['status'] === 'completed' &&
            !$this->hasClinicalValue($assessment)
        ) {

            throw new DomainException('Clinical assessment cannot be empty.');
        }

        $transcript = $payload['doctorNotesTranscript'] ?? '';

        if (
            !is_string($transcript) ||
            strlen($transcript) > 1048576
        ) {
            throw new DomainException(
                'Invalid consultation transcript.'
            );
        }

        return [
            'chief_complaint' => $chiefComplaint ?: NULL,

            'provisional_diagnosis' => $provisionalDiagnosis ?: NULL,

            'final_diagnosis' => $finalDiagnosis ?: NULL,

            'recommended_care_type' => $careType ?: NULL,

            'follow_up_date' => $followUpDate,

            // Save patient/doctor snapshot for preview
            'data' => [

                'formType' => $formType,

                'patientInfo' => [
                    'registrationId' => $context['registration_id'],

                    'appointmentId' => $context['visit_id'],

                    'uhid' => $context['uhid'],

                    'patientName' => $context['patient']['patient_name'],

                    'gender' => $context['patient']['gender'],

                    'age' => $context['patient']['age']
                ],

                'doctorInfo' => [
                    'doctorId' => $context['doctor_id'],

                    'doctorName' => $context['doctor_name']
                ],

                'doctorNotesTranscript' => $transcript,

                'assessment' => $assessment
            ]
        ];
    }


    // ==========================================
    // DISEASE STRUCTURE VALIDATION
    // ==========================================

    protected function validateDiseaseAssessment(array $sections, $formType)
    {
        $prefixes = [
            'joint_disease'  => 'joint_',
            'liver_disease'  => 'liver_',
            'kidney_disease' => 'kidney_',
            'cancer'        => 'cancer_',
            'skin_disease'  => 'skin_'
        ];

        $sectionCounts = [
            'joint_disease'  => 10,
            'liver_disease'  => 9,
            'kidney_disease' => 9,
            'cancer'        => 7,
            'skin_disease'  => 9
        ];

        if (count($sections) !== $sectionCounts[$formType]) {

            throw new DomainException('Invalid assessment section count.');
        }

        $commonIds = [
            'painSite',
            'painScale',
            'painLocationNotes',
            'painCharacteristics',
            'viral',
            'viralRemarks'
        ];

        $output = [];

        foreach ($sections as $section) {

            if (
                !is_array($section) ||
                !isset($section['section']) ||
                !is_string($section['section']) ||
                !isset($section['fields']) ||
                !is_array($section['fields'])
            ) {
                throw new DomainException('Invalid disease assessment section.');
            }

            $fields = [];
            $seen = [];

            foreach ($section['fields'] as $field) {

                if (
                    !is_array($field) ||
                    !isset($field['id'], $field['label']) ||
                    !is_string($field['id']) ||
                    !is_string($field['label']) ||
                    !array_key_exists('value', $field)
                ) {

                    throw new DomainException('Invalid disease assessment field.');
                }

                $id = $field['id'];

                if (
                    strpos($id, $prefixes[$formType]) !== 0 &&
                    !in_array($id, $commonIds, TRUE)
                ) {

                    throw new DomainException('Invalid disease field identifier.');
                }

                $joint = $field['joint'] ?? NULL;

                if (
                    $joint !== NULL &&
                    !is_string($joint)
                ) {

                    throw new DomainException('Invalid joint identifier.');
                }

                $uniqueKey = $id . '|' . $joint;

                if (isset($seen[$uniqueKey])) {

                    throw new DomainException('Duplicate assessment field.');
                }

                $seen[$uniqueKey] = TRUE;

                $value = $field['value'];

                if (is_array($value)) {

                    foreach ($value as $item) {

                        if (!is_scalar($item)) {

                            throw new DomainException('Invalid multiple selection.');
                        }
                    }
                } elseif (
                    !is_scalar($value) &&
                    $value !== NULL
                ) {

                    throw new DomainException('Invalid assessment field value.');
                }

                $fields[] = [
                    'id'    => $id,
                    'label' => trim($field['label']),
                    'joint' => $joint,
                    'value' => $value
                ];
            }

            $row = [
                'section' => trim($section['section']),
                'fields'  => $fields
            ];

            if (isset($section['pain'])) {

                if (
                    $formType !== 'joint_disease' ||
                    !is_array($section['pain'])
                ) {

                    throw new DomainException('Invalid pain assessment.');
                }

                $this->validatePainScale($section['pain']['scale'] ?? NULL);

                $row['pain'] = [
                    'site' => $this->toText($section['pain']['site'] ?? ''),

                    'scale' => $section['pain']['scale'] ?? NULL,

                    'locationNotes' => $this->toText($section['pain']['locationNotes'] ?? '')
                ];
            }

            if (isset($section['painMapping'])) {

                if ($formType !== 'joint_disease') {

                    throw new DomainException('Unexpected pain mapping.');
                }

                $this->validatePainMapping($section['painMapping']);

                $row['painMapping'] = $section['painMapping'];
            }

            $output[] = $row;
        }

        return $output;
    }


    // ==========================================
    // PREPARE MEDICINES
    // ==========================================

    protected function prepareMedicines($medicines, $branchId)
    {
        if (!is_array($medicines)) {

            throw new DomainException('Invalid medicine data.');
        }

        $output = [];

        foreach ($medicines as $row) {

            if (!is_array($row)) {

                throw new DomainException('Invalid medicine row.');
            }

            $medicineId = $this->positiveInteger($row['medicineId'] ?? NULL, 'Medicine ID');

            $quantity = $this->positiveInteger($row['quantity'] ?? NULL, 'Medicine quantity');

            $duration = $this->positiveInteger($row['durationAmount'] ?? NULL, 'Medicine duration');

            $medicine = $this->db
                ->select('id, name')
                ->where('id', $medicineId)
                ->where('branch_id', $branchId)
                ->where('is_active', 'Y')
                ->get('medicine')
                ->row_array();

            if (empty($medicine)) {

                throw new DomainException('Selected medicine is unavailable.');
            }

            $dosage = $this->toText($row['medicineDosage'] ?? '');

            $frequency = $this->toText($row['medicineFrequency'] ?? '');

            if (
                empty($dosage) ||
                empty($frequency) ||
                strlen($dosage) > 100 ||
                strlen($frequency) > 100
            ) {

                throw new DomainException('Invalid medicine dosage or frequency.');
            }

            $output[] = [
                'medicine_id'   => $medicineId,

                // Always use DB name
                'medicine_name' => $medicine['name'],

                'quantity'      => $quantity,
                'dosage'        => $dosage,
                'frequency'     => $frequency,
                'duration'      => $duration,
                'duration_unit' => 'DAY',

                'timing' => NULL,
                'remarks' => NULL
            ];
        }

        return $output;
    }


    // ==========================================
    // PREPARE PANCHKARMA THERAPIES
    // ==========================================

    protected function prepareTherapies($therapies, $branchId)
    {
        if (!is_array($therapies)) {

            throw new DomainException('Invalid therapy data.');
        }

        $output = [];

        foreach ($therapies as $row) {

            if (!is_array($row)) {

                throw new DomainException('Invalid therapy row.');
            }

            $therapyId = $this->positiveInteger($row['therapyId'] ?? NULL, 'Therapy ID');

            $quantity = $this->positiveInteger($row['therapySessions'] ?? NULL, 'Therapy sessions');

            $therapistId = $this->positiveInteger($row['therapistId'] ?? NULL, 'Therapist ID');

            $therapy = $this->db
                ->select('id, name')
                ->where('id', $therapyId)
                ->where('branch_id', $branchId)
                ->where('sub_category !=', 'Consultancy')
                ->get('services')
                ->row_array();

            if (empty($therapy)) {

                throw new DomainException('Selected therapy is unavailable.');
            }

            $therapist = $this->db
                ->select('id, name')
                ->where('id', $therapistId)
                ->where('branch_id', $branchId)
                ->where_in('group_id', [9, 20])
                ->get('users')
                ->row_array();

            if (empty($therapist)) {

                throw new DomainException('Invalid therapist selection.');
            }

            $output[] = [
                'therapy_id' => $therapyId,

                'therapy_name' => $therapy['name'],

                'quantity' => $quantity,

                'therapist_id' => $therapistId,

                'therapist_name' => $therapist['name'],

                'remarks' => NULL
            ];
        }

        return $output;
    }


    // ==========================================
    // SAVE PREVIOUS REVISION
    // ==========================================

    protected function saveHistory(array $assessment, $doctorId)
    {
        $assessmentId = (int) $assessment['id'];

        $medicines = $this->db
            ->where('assessment_id', $assessmentId)
            ->get($this->medicineTable)
            ->result_array();

        $therapies = $this->db
            ->where('assessment_id', $assessmentId)
            ->get($this->therapyTable)
            ->result_array();

        $assessment['assessment_json'] = json_decode(
            $assessment['assessment_json'],
            TRUE,
            512,
            JSON_THROW_ON_ERROR
        );

        $snapshot = [
            'assessment' => $assessment,
            'medicines'  => $medicines,
            'therapies'  => $therapies
        ];

        $this->checkQuery(
            $this->db->insert(
                $this->historyTable,
                [
                    'assessment_id' => $assessmentId,

                    'revision' => (int) $assessment['revision'],

                    'snapshot_json' => $this->encodeJson($snapshot),

                    'changed_by' => $doctorId,

                    'created_at' => date('Y-m-d H:i:s')
                ]
            )
        );
    }


    // ==========================================
    // PAIN MARKER VALIDATION
    // ==========================================

    protected function validatePainMapping($markers)
    {
        if (!is_array($markers)) {

            throw new DomainException('Invalid pain mapping.');
        }

        foreach ($markers as $marker) {

            if (
                !is_array($marker) ||

                !in_array(
                    $marker['view'] ?? '',
                    ['front', 'back'],
                    TRUE
                ) ||

                !in_array(
                    $marker['markerType'] ?? '',
                    ['pain', 'swelling', 'numbness'],
                    TRUE
                )
            ) {

                throw new DomainException('Invalid pain marker type or view.');
            }

            foreach (['xPercent', 'yPercent'] as $key) {

                $value = $marker[$key] ?? NULL;

                if (
                    !is_numeric($value) ||
                    $value < 0 ||
                    $value > 100
                ) {

                    throw new DomainException('Invalid pain marker coordinates.');
                }
            }
        }
    }


    protected function validatePainScale($value)
    {
        if ($value === NULL || $value === '') {
            return;
        }

        if (
            filter_var(
                $value,
                FILTER_VALIDATE_INT
            ) === FALSE ||
            $value < 0 ||
            $value > 10
        ) {

            throw new DomainException('Pain scale must be between 0 and 10.');
        }
    }


    // ==========================================
    // HELPERS
    // ==========================================

    protected function positiveInteger($value, $label)
    {
        $number = filter_var(
            $value,
            FILTER_VALIDATE_INT,
            [
                'options' => [
                    'min_range' => 1,
                    'max_range' => 2147483647
                ]
            ]
        );

        if ($number === FALSE) {

            throw new DomainException($label . ' is invalid.');
        }

        return $number;
    }


    protected function validateDate($value)
    {
        if ($value === NULL || $value === '') {
            return NULL;
        }

        if (!is_string($value)) {

            throw new DomainException('Invalid date.');
        }

        $date = DateTimeImmutable::createFromFormat(
            '!Y-m-d',
            $value
        );

        if (
            !$date ||
            $date->format('Y-m-d') !== $value
        ) {

            throw new DomainException('Invalid follow-up date.');
        }

        return $value;
    }


    protected function toText($value)
    {
        if (is_array($value)) {

            $output = [];

            foreach ($value as $item) {

                if (is_array($item)) {

                    $item = $item['complaint']
                        ?? $item['name']
                        ?? $item['text']
                        ?? '';
                }

                if (is_scalar($item)) {
                    $output[] = trim((string) $item);
                }
            }

            return implode(
                "\n",
                array_filter($output, 'strlen')
            );
        }

        return is_scalar($value)
            ? trim((string) $value)
            : '';
    }


    protected function hasClinicalValue($value)
    {
        if (is_array($value)) {

            foreach ($value as $key => $item) {

                if (in_array(
                    $key,
                    ['id', 'label', 'section', 'joint'],
                    TRUE
                )) {
                    continue;
                }

                if ($this->hasClinicalValue($item)) {
                    return TRUE;
                }
            }

            return FALSE;
        }

        return $value !== NULL &&
            $value !== '';
    }


    protected function encodeJson($data)
    {
        return json_encode(
            $data,
            JSON_UNESCAPED_UNICODE |
                JSON_UNESCAPED_SLASHES |
                JSON_THROW_ON_ERROR
        );
    }


    protected function checkQuery($result)
    {
        if ($result === FALSE) {

            $error = $this->db->error();

            if ((int) $error['code'] === 1062) {

                throw new DomainException('Assessment already exists. Please reload.', 409);
            }

            throw new RuntimeException('Database operation failed.', (int) $error['code']);
        }
    }

    public function getPreviewAssessment($id, $branch, $doctor)
    {
        return $this->db->where('visit_id', $id)->where('branch_id', $branch)
            ->get($this->table)->row_array();
    }

    public function getPreviewMedicines($id)
    {
        return $this->db->where('assessment_id', $id)->order_by('id')->get($this->medicineTable)->result_array();
    }

    public function getPreviewTherapies($id)
    {
        return $this->db->where('assessment_id', $id)->order_by('id')->get($this->therapyTable)->result_array();
    }

    public function preparePreviewSections($type, array $data)
    {
        $out = [];
        if ($type === 'general') {
            $titles = [
                'patientPresentation' => 'Patient Presentation',
                'medications' => 'Medications & History',
                'systemicReview' => 'Systemic Review',
                'specializedHistory' => 'Specialized History',
                'physicalExamination' => 'Physical Examination',
                'investigations' => 'Investigations & Diagnosis',
                'treatmentPlan' => 'Treatment Plan'
            ];
            foreach ($titles as $key => $title) {
                $part = $data[$key] ?? [];
                if (!is_array($part)) continue;

                $pain = $part['pain'] ?? [];
                $marks = $part['painMapping'] ?? [];
                unset($part['painMapping']);
                $out[] = [
                    'section' => $title,
                    'fields' => $this->flattenPreview($part),
                    'painMapping' => $marks
                ];
            }
            return $out;
        }
        $map = json_decode(file_get_contents(APPPATH . 'views/doctor/appointment/jatayu_new/preview/field_labels.json'), TRUE) ?: [];
        foreach ($data as $section) {
            $groups = [];
            foreach ($section['fields'] ?? [] as $field) {
                $id = $field['id'] ?? '';
                $def = $map[$id] ?? [];
                $label = $def['label'] ?? $field['label'] ?? $id;
                $joint = $field['joint'] ?? '';
                if ($joint !== '') $def['subsection'] = $joint . (!empty($def['subsection']) ? ' - ' . $def['subsection'] : '');
                $key = $joint . '|' . (($def['control'] ?? '') === 'checkboxGroup' ? ($def['group'] ?? $id) : $id);
                $values = $this->previewValues($field['value'] ?? NULL);
                if (!$values) continue;
                if (!isset($groups[$key])) $groups[$key] = ['label' => $label, 'values' => [], 'parents' => !empty($def['subsection']) ? [$def['subsection']] : []];
                $groups[$key]['values'] = array_merge($groups[$key]['values'], $values);
            }
            $out[] = [
                'section' => $section['section'] ?? 'Assessment',
                'fields' => array_merge(
                    array_values($groups),
                    $this->flattenPreview($section['pain'] ?? [], ['Pain'])
                ),
                'painMapping' => $section['painMapping'] ?? []
            ];
        }
        return $out;
    }

    protected function previewValues($value)
    {
        if ($value === NULL || $value === '' || $value === []) return [];
        if (!is_array($value)) return [is_bool($value) ? ($value ? 'Yes' : 'No') : (string)$value];
        $out = [];
        foreach ($value as $item) {
            if (is_array($item)) $item = $item['complaint'] ?? $item['type'] ?? $item['name'] ?? $item['text'] ?? json_encode($item, JSON_UNESCAPED_UNICODE);
            $out = array_merge($out, $this->previewValues($item));
        }
        return $out;
    }

    protected function flattenPreview(array $data, $parents = [])
    {
        $out = [];
        $order = [
            'chiefComplaint',
            'symptoms',
            'hpi',
            'socialHistory',
            'pastMedicalHistory',
            'familyHistory',
            'currentMedication',
            'diabetes',
            'bloodPressure',
            'thyroid',
            'allergy',
            'status',
            'yearsIfDiabetic',
            'types',
            'details',
            'anxietyDetails',
            'depressionDetails',
            'sleepDetails',
            'stressLevel',
            'balanceMobility',
            'pain',
            'asthaVidhaPariksha',
            'site',
            'scale',
            'locationNotes',
            'diagnosis',
            'provisional',
            'final',
            'radiology',
            'findings',
            'laboratory',
            'tests',
            'testsPrescribed',
            'remarks',
            'notes',
            'doctorNotes'
        ];
        $ordered = array_intersect_key(array_flip($order), $data);
        $data = array_replace($ordered, $data);
        foreach ($data as $key => $value) {
            if ($value === NULL || $value === '' || $value === []) continue;
            $names = [
                'hpi' => 'History of Present Illness',
                'sleepDetails' => 'Sleep Quality',
                'anxietyDetails' => 'Anxiety',
                'depressionDetails' => 'Depression',
                'scale' => 'Pain Scale (0-10)',
                'viral' => 'Viral Infection',
                'viralRemarks' => 'Viral Infection Remarks'
            ];
            $label = $names[$key] ?? ucfirst(preg_replace('/(?<!^)[A-Z]/', ' $0', str_replace('_', ' ', $key)));

            if (is_array($value) && array_keys($value) !== range(0, count($value) - 1)) {
                $out = array_merge($out, $this->flattenPreview($value, array_merge($parents, [$label])));
            } else {
                $out[] = [
                    'label' => $label,
                    'values' => $this->previewValues($value),
                    'parents' => $parents
                ];
            }
        }
        return $out;
    }

    public function saveAiResponse(array $data)
    {
        $dbDebug = $this->db->db_debug;
        $this->db->db_debug = FALSE;

        try {

            $inserted = $this->db->insert(
                $this->aiTable,
                $data
            );

            if ($inserted) {
                return (int) $this->db->insert_id();
            }

            $error = $this->db->error();

            // Duplicate recording request
            if ((int) $error['code'] === 1062) {

                $existing = $this->db
                    ->select('id, response_json')
                    ->where('visit_id', $data['visit_id'])
                    ->where('patient_type', $data['patient_type'])
                    ->where('form_type', $data['form_type'])
                    ->where('recording_id', $data['recording_id'])
                    ->where('branch_id', $data['branch_id'])
                    ->where('doctor_id', $data['doctor_id'])
                    ->where('registration_id', $data['registration_id'])
                    ->get($this->aiTable);

                if (!$existing) {
                    return FALSE;
                }

                $row = $existing->row_array();

                if (
                    !empty($row) &&
                    json_decode($row['response_json'], TRUE) ==
                    json_decode($data['response_json'], TRUE)
                ) {
                    return (int) $row['id'];
                }
            }

            return FALSE;
        } finally {

            $this->db->db_debug = $dbDebug;
        }
    }

    public function getPendingAiResponse($visitId, $patientType, $formType, $branchId, $doctorId)
    {
        return $this->db
            ->where('visit_id', $visitId)
            ->where('patient_type', $patientType)
            ->where('form_type', $formType)
            ->where('branch_id', $branchId)
            ->where('doctor_id', $doctorId)
            ->where('is_consumed', 0)
            ->order_by('id', 'DESC')
            ->limit(1)
            ->get($this->aiTable)
            ->row_array();
    }

    public function consumeAiResponse($responseId, $assessmentId, array $context)
    {
        return $this->db
            ->where('id', $responseId)
            ->where('visit_id', $context['visit_id'])
            ->where('registration_id', $context['registration_id'])
            ->where('patient_type', $context['patient_type'])
            ->where('form_type', $context['form_type'])
            ->where('branch_id', $context['branch_id'])
            ->where('doctor_id', $context['doctor_id'])
            ->where('is_consumed', 0)
            ->update($this->aiTable, [
                'assessment_id' => $assessmentId,
                'is_consumed'   => 1,
                'consumed_at'   => date('Y-m-d H:i:s')
            ]);
    }

    // ==========================================
    // DOCTOR JATAYU CONFIGURATION
    // ==========================================

    protected function encryptionKey()
    {
        $this->config->load('jatayu', TRUE);

        $config = $this->config->item('jatayu');

        $key = $config['encryption_key'] ?? '';

        if (
            !is_string($key) ||
            strlen($key) !== 64 ||
            !ctype_xdigit($key)
        ) {
            throw new RuntimeException('Jatayu encryption key unavailable');
        }

        return hex2bin($key);
    }


    // ==========================================
    // COMMON ENCRYPTION PARAMETERS
    // ==========================================

    protected function jatayuEncryptionParams()
    {
        $this->load->library('encryption');

        $key = $this->encryptionKey();

        return [
            'cipher' => 'aes-256',
            'mode'   => 'cbc',
            'key'    => $key,

            'raw_data' => FALSE,

            'hmac_digest' => 'sha256',

            'hmac_key' => hash_hmac(
                'sha256',
                'jatayu-password-authentication',
                $key,
                TRUE
            )
        ];
    }


    // ==========================================
    // GET DOCTOR CONFIGURATION
    // ==========================================

    public function getConfig($doctorId)
    {
        return $this->db
            ->where('doctor_id', (int) $doctorId)
            ->get($this->jatayuConfigTable)
            ->row_array();
    }


    // ==========================================
    // GET ACTIVE DOCTOR CONFIGURATION
    // ==========================================

    public function getActiveConfig($doctorId)
    {
        return $this->db
            ->where('doctor_id', (int) $doctorId)
            ->where('is_active', 1)
            ->get($this->jatayuConfigTable)
            ->row_array();
    }


    // ==========================================
    // ENCRYPT JATAYU PASSWORD
    // ==========================================

    protected function encryptPassword($password)
    {
        $params = $this->jatayuEncryptionParams();

        $encrypted = $this->encryption->encrypt($password, $params);

        if ($encrypted === FALSE) {

            throw new RuntimeException('Unable to encrypt Jatayu password');
        }

        return $encrypted;
    }


    // ==========================================
    // DECRYPT JATAYU PASSWORD
    // ==========================================

    public function decryptPassword($encryptedPassword)
    {
        $params = $this->jatayuEncryptionParams();

        $password = $this->encryption->decrypt($encryptedPassword, $params);

        if ($password === FALSE) {

            throw new RuntimeException('Unable to decrypt Jatayu credentials');
        }

        return $password;
    }


    // ==========================================
    // SAVE / UPDATE DOCTOR CONFIGURATION
    // ==========================================

    public function saveConfig($doctorId, $email, $password, $isActive, $addedBy)
    {
        $doctorId = (int) $doctorId;

        $email = strtolower(trim($email));

        $addedBy = (int) $addedBy;

        $now = date('Y-m-d H:i:s');

        if (
            $doctorId <= 0 ||
            $addedBy <= 0 ||
            !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            strlen($email) > 190
        ) {
            throw new DomainException('Invalid doctor, email or administrator');
        }

        // Validate active status
        if (!in_array($isActive, [0, 1, '0', '1', TRUE, FALSE], TRUE)) {

            throw new DomainException('Invalid configuration status');
        }

        // Validate doctor
        $doctor = $this->db
            ->select('id')
            ->where('id', $doctorId)
            ->get('doctor')
            ->row_array();

        if (empty($doctor)) {

            throw new DomainException('Doctor not found');
        }

        // Check existing configuration
        $existing = $this->getConfig($doctorId);

        // Prevent assigning same account to multiple doctors
        $duplicate = $this->db
            ->select('id')
            ->where('email', $email)
            ->where('doctor_id !=', $doctorId)
            ->get($this->jatayuConfigTable)
            ->row_array();

        if (!empty($duplicate)) {

            throw new DomainException('Jatayu account already assigned to another doctor');
        }

        $data = [
            'doctor_id' => $doctorId,
            'email'     => $email,
            'is_active' => (int) $isActive
        ];

        // Encrypt only when a new password is provided
        if (is_string($password) && $password !== '') {

            $data['password_encrypted'] =
                $this->encryptPassword($password);
        } elseif (
            empty($existing) ||
            $existing['email'] !== $email
        ) {

            throw new DomainException('Jatayu password is required');
        }

        // ==========================================
        // UPDATE EXISTING CONFIGURATION
        // ==========================================

        if (!empty($existing)) {

            $data['updated_by'] = $addedBy;

            $data['updated_at'] = $now;

            return $this->db
                ->where('id', $existing['id'])
                ->update($this->jatayuConfigTable, $data);
        }

        // ==========================================
        // INSERT NEW CONFIGURATION
        // ==========================================

        $data['created_by'] = $addedBy;

        $data['created_at'] = $now;

        return $this->db->insert($this->jatayuConfigTable, $data);
    }

    public function test($password)
    {
        $encrypted = $this->encryptPassword($password);

        $decrypted = $this->decryptPassword($encrypted);

        return [
            'encrypted' => $encrypted,
            'decrypted' => $decrypted,
            'verified'  => $password === $decrypted
        ];
    }
}
