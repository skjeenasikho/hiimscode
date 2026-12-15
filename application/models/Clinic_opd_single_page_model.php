<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Clinic_opd_single_page_model extends CI_Model
{
    public function patients_by_phone($phone, $date)
    {
        $rows = $this->db->where('contact_number', $phone)
            ->order_by('id', 'DESC')->get('registration')->result_array();

        foreach ($rows as &$row) {
            $row['pid'] = (int) $row['id'];
            $row['card'] = $this->card_for_patient($row);
            $row['addiction_values'] = $this->decode_list($row['addiction'] ?? '');
            $allergies = @unserialize((string) ($row['allergies'] ?? ''), ['allowed_classes' => false]);
            $row['allergies_value'] = is_array($allergies)
                ? (count($allergies) ? 'yes' : 'no')
                : (is_string($allergies) ? $allergies : ($row['allergies'] ?? ''));
            $row['eligibility'] = $this->eligibility($row, $date);
            $checkArea = $this->areaValid($row['area_id']);
            if(empty($checkArea)) {
                $row['refresh'] = true;
            }
        }
        unset($row);
        return $rows;
    }


    public function card_for_patient(array $patient)
    {
        $card = trim($this->card_for_uhid($patient['uhid'] ?? ''));
        return $card !== '' ? $card : trim((string) ($patient['jshealth_card_no'] ?? ''));
    }

    public function legacy_match($phone, $date)
    {
        $lead = $this->db->select('id')->where('contact_number', $phone)
            ->where('status', 'active')->get('user_leads')->row_array();
        if ($lead) {
            return ['kind' => 'lead', 'id' => (int) $lead['id']];
        }
        $prebooking = $this->db->select('id')->where('contact_number', $phone)
            ->where('status', 'active')->get('pre_booking')->row_array();
        if ($prebooking) {
            // This is not a registration.id. Do not navigate using it as one.
            return ['kind' => 'unlinked_prebooking'];
        }
        $nextDate = (new DateTimeImmutable($date))->modify('+1 day')->format('Y-m-d');
        $entry = $this->db->select('name, age, gender, patient_state, patient_address, opd_token')
            ->where('contact_no', $phone)->where('type', 'opd_patient')
            ->where('created_at >=', $date . ' 00:00:00')
            ->where('created_at <', $nextDate . ' 00:00:00')
            ->order_by('id', 'DESC')->limit(1)->get('patient_entry')->row_array();
        return $entry ? ['kind' => 'entry', 'entry' => $entry] : null;
    }

    public function card_for_uhid($uhid)
    {
        if ($uhid === null || $uhid === '') {
            return '';
        }
        $card = $this->db->select('card')->where('uhid', $uhid)
            ->get('arogya_card_assign')->row_array();
        return (string) ($card['card'] ?? '');
    }

    private function decode_list($value)
    {
        if (is_array($value)) {
            return $value;
        }
        $decoded = @unserialize((string) $value, ['allowed_classes' => false]);
        return is_array($decoded) ? array_values($decoded) : [];
    }

    private function patient_identity($patient)
    {
        $this->db->group_start()->where('patient_id', (int) $patient['id']);
        if (!empty($patient['uhid'])) {
            $this->db->or_where('uhid', $patient['uhid']);
        }
        $this->db->group_end();
    }

    public function eligibility($patient, $date)
    {
        // These checks intentionally have no branch restriction.
        $this->patient_identity($patient);
        $admission = $this->db->select('id, type, branch_id')
            ->where('status', 'active')->limit(1)->get('patient')->row_array();
        if ($admission) {
            return [
                'allowed' => false,
                'message' => 'Patient has an active ' . strtoupper($admission['type'])
                    . ' admission. Discharge is required before an OPD revisit.',
            ];
        }

        $nextDate = (new DateTimeImmutable($date))->modify('+1 day')->format('Y-m-d');
        $this->patient_identity($patient);
        $appointment = $this->db->select('id, branch_id')
            ->where('date_app >=', $date)->where('date_app <', $nextDate)->where('status', 'active')
            ->limit(1)->get('appointment')->row_array();
        if ($appointment) {
            return [
                'allowed' => false,
                'message' => 'An OPD appointment already exists for ' . $date
                    . '. Same-date revisits are not allowed in any branch.',
            ];
        }
        return ['allowed' => true, 'message' => ''];
    }

    public function lock_registration($id)
    {
        return $this->db->query(
            'SELECT * FROM registration WHERE id = ? FOR UPDATE', [(int) $id]
        )->row_array();
    }

    public function areaValid($id)
    {
        return $this->db->select('id')->get_where('area', ['id' => $id])->row_array();
    }
}
