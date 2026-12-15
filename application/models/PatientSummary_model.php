<?php

class PatientSummary_model extends CI_Model
{
    public function registration_details(string $uhid)
    {
        return $this->db->select([
            'b.name branch_name',
            'reg.uhid',
            'reg.patient name',
            'reg.parent_name',
            'reg.gender',
            'reg.age',
            'reg.contact_number',
            'reg.whatsapp_no',
            'reg.email_address',
            'reg.pin_code',
            'reg.address',
            'reg.area',
            'reg.tehsil',
            'reg.city',
            'reg.state',
            'reg.country',
            'reg.marital_status',
            'reg.aadhar_card_no',
            'reg.occupation',
            'reg.height',
            'reg.weight',
            'reg.blood_group',
            'reg.allergies',
            'reg.surgeries',
            'reg.diet_type',
            'reg.patient_type',
            'reg.patient_sub_type',
            'reg.status',
            'reg.created_at registration_date'
        ])->join('branch b', 'b.id = reg.branch_id', 'left')
            ->where(['reg.uhid' => $uhid])
            ->get('registration reg')->row_array();
    }

    public function patient_referral(string $uhid)
    {
        return $this->db->select([
            'ref.source',
            'ref.source_selected',
            'ref.referral_name',
            'ref.referral_mobile',
            'd.name doctor_name',
        ])->join('doctor d', 'd.id = ref.doctor_id', 'left')
            ->where(['ref.uhid' => $uhid])
            ->get('patient_referral ref')->row_array();
    }

    public function opd_listing(string $uhid)
    {
        return $this->db->select([
            'ap.id',
            'ap.doctor_fee',
            'ap.date_app appointment_date',
            'ap.time_slot appointment_time',
            'ap.status',
            'ap.blood_pressure',
            'ap.sugar_level',
            'ap.temperature',
            'ap.pre_booking',
            'ap.created_at',
            'ap.remark',
            'ap.patient_panel',
            'dia.name diagnosis',
            'd.name doctor_name',
            'b.name branch_name',
        ])->join('doctor d', 'd.id = ap.doctor_id', 'left')
            ->join('branch b', 'b.id = ap.branch_id', 'left')
            ->join('diagnosis dia', 'dia.id = ap.diagnosis', 'left')
            ->where(['ap.uhid' => $uhid])
            ->get('appointment ap')->result_array();
    }

    public function ipd_listing(string $uhid)
    {
        return $this->db->select([
            'p.id',
            'p.status',
            'p.created_at',
            'p.remark',
            'p.patient_panel',
            'dia.name diagnosis',
            'd.name doctor_name',
            'b.name branch_name',
            'pp.package_name',
            'pp.package_price',
            'pp.start_date',
            'pp.end_date',
            'pp.total_days',
            'pp.total_package_price',
            'pp.remark',
            'floor.floor',
            'room.room_type room',
            'beds.bed_number bed',
            'nurse.name',
            'pr.attendant_name',
            'pr.attendant_contact',
            'pd.discharge_date',
        ])->join('doctor d', 'd.id = p.doctor_id', 'left')
            ->join('branch b', 'b.id = p.branch_id', 'left')
            ->join('diagnosis dia', 'dia.id = p.diagnosis', 'left')
            ->join('patient_package pp', 'pp.patient_id = p.id', 'left')
            ->join('patient_room pr', 'pr.patient_id = p.id', 'left')
            ->join('floor', 'floor.id = pr.floor_id', 'left')
            ->join('room', 'room.id = pr.room_id', 'left')
            ->join('beds', 'beds.id = pr.bed_number', 'left')
            ->join('nurse', 'nurse.id = pr.room_attendant_id', 'left')
            ->join('patient_discharge pd', 'pd.patient_id = p.id', 'left')
            ->where([
                'p.uhid' => $uhid,
                'p.type' => 'ipd',
                // 'pp.status' => 'active',
                // 'pr.status' => 'active'
            ])
            ->get('patient p')->result_array();
    }

    public function day_care_listing(string $uhid)
    {
        return $this->db->select([
            'p.id',
            'p.status',
            'p.created_at',
            'p.remark',
            'p.patient_panel',
            'dia.name diagnosis',
            'd.name doctor_name',
            'b.name branch_name',
            'pp.package_name',
            'pp.package_price',
            'pp.start_date',
            'pp.end_date',
            'pp.total_days',
            'pp.remark',
        ])->join('doctor d', 'd.id = p.doctor_id', 'left')
            ->join('branch b', 'b.id = p.branch_id', 'left')
            ->join('diagnosis dia', 'dia.id = p.diagnosis', 'left')
            ->join('patient_package pp', 'pp.patient_id = p.id', 'left')
            ->where([
                'p.uhid' => $uhid,
                'p.type' => 'day_care',
                'pp.status' => 'active'
            ])
            ->get('patient p')->result_array();
    }

    public function order_listing(string $uhid)
    {
        $data = $this->db->select([
            'o.id',
            'b.name branch_name',
            'o.contact_no',
            'o.patient_admit_type',
            'o.customer_name',
            'o.email_address',
            'o.address',
            'o.landmark',
            'o.state',
            'o.district',
            'o.tehsil',
            'o.area',
            'o.pin_code',
            'o.order_price',
            'o.recieved_amount',
            'o.payment_date',
            'o.sell_type',
            'o.order_type',
            'o.patient_type',
            'o.delivery_status',
            'o.return_status',
            'o.payment',
            'o.created_at',
        ])->join('branch b', 'b.id = o.branch_id', 'left')
            ->where(['o.patient_uhid' => $uhid])
            ->get('orders o')->result_array();

        foreach ($data as &$row) {
            $row['order_products'] = $this->db->select([
                'op.medicine_name',
                'op.unit_price',
                'op.price',
                'op.quantity',
                'op.final_price',
                'op.prodcode',
                'op.hsn_code',
                'op.gst_rate',
                'op.gst_price',
            ])->where('order_id', $row['id'])
                ->get('order_product op')->result_array();
        }

        return $data;
    }

    public function wallet_health_points(string $uhid)
    {
        $data['wallet_amount'] = $this->db->select([
            'remaning_amount remaining_amount'
        ])->where(['patient_id' => $uhid])
            ->get('patient_wallet')->row_array();

        $data['health_points'] = $this->db->select([
            'coins'
        ])->where(['uhid' => $uhid])
            ->get('arogya_patient_points')->row_array();

        return $data;
    }

    public function points_listing(string $uhid) {
        return $this->db->select([
            'b.name branch_name',
            'h.coins',
            'h.slug_type',
            'h.entry',
            'h.created_at',
        ])->join('branch b', 'b.id = h.branch_id', 'left')
        ->where(['uhid' => $uhid])
        ->get('arogya_point_transaction h')->result_array();
    }
}
