<?php

class Kra_Model extends CI_Model
{
    public function get_daily_cash_list($branchId, $request, $count = false)
    {
        $this->db->from('daily_cash_deposit dc');
        $this->db->select([
            'dc.id',
            'dc.branch_id',
            'dc.added_by added_by_id',
            'dc.collection',
            'dc.deposit',
            'dc.bank',
            'dc.deposit_datetime',
            'dc.delay_reason',
            'dc.deposit_slip',
            'dc.is_aws',
            'dc.created_at',
            'branch.name as branch_name',
            'a.name added_by'
        ]);
        $this->db->join('branch', 'branch.id = dc.branch_id', 'LEFT');
        $this->db->join('users a', 'a.id = dc.added_by', 'LEFT');

        if ($branchId > 0) {
            $this->db->where('dc.branch_id', $branchId);
        }

        if (!empty($request['date'])) { // date

            $dates = explode(' - ', $request['date']);

            if (count($dates) == 2) {

                $fromDate = date('Y-m-d', strtotime($dates[0]));
                $toDate = date('Y-m-d', strtotime($dates[1]));

                $this->db->where('DATE(dc.deposit_datetime) >=', $fromDate);
                $this->db->where('DATE(dc.deposit_datetime) <=', $toDate);
            }
        }

        if (!empty($request['search_text'])) { // search

            $search = trim($request['search_text']);

            $this->db->group_start();
            $this->db->like('dc.collection', $search);
            $this->db->or_like('dc.deposit', $search);
            $this->db->or_like('dc.bank', $search);
            if ($branchId <= 0) {
                $this->db->or_like('branch.name', $search);
            }
            $this->db->group_end();
        }

        if ($count) {
            return $this->db->count_all_results();
        }

        $this->db->order_by('dc.id', 'DESC');

        if (isset($request['length']) && $request['length'] != -1) {
            $this->db->limit($request['length'], $request['start']);
        }

        return $this->db->get()->result();
    }

    public function grievance_list($branchId, $request, $count = false, $user_id = 0)
    {
        $this->db->from('grievance_resolution_tat tat');
        $this->db->select([
            'tat.id',
            'tat.uhid',
            'tat.branch_id',
            'tat.name',
            'tat.complaint',
            'tat.complaint_datetime',
            // 'tat.concerned_person',
            'tat.concerned_department',
            'tat.resolution_datetime',
            'tat.remarks',
            'tat.status',
            'branch.name as branch_name',
            'tat.added_by added_by_id',
            'c.name as concerned_person',
            'a.name as added_by',
        ]);
        $this->db->join('branch', 'branch.id = tat.branch_id', 'LEFT');
        $this->db->join('users c', 'c.id = tat.concerned_person', 'LEFT');
        $this->db->join('users a', 'a.id = tat.added_by', 'LEFT');

        // if ($branchId > 0) {
        //     $this->db->where('tat.branch_id', $branchId);
        // }
        if ($user_id > 0 && $branchId > 0) {
            $this->db->group_start();
            $this->db->where('tat.concerned_person', $user_id);
            $this->db->or_where('tat.added_by', $user_id);
            $this->db->group_end();
        }

        if (!empty($request['date'])) { // date

            $dates = explode(' - ', $request['date']);

            if (count($dates) == 2) {

                $fromDate = date('Y-m-d', strtotime($dates[0]));
                $toDate = date('Y-m-d', strtotime($dates[1]));

                $this->db->where('DATE(tat.complaint_datetime) >=', $fromDate);
                $this->db->where('DATE(tat.complaint_datetime) <=', $toDate);
            }
        }

        if (!empty($request['search_text'])) { // search

            $search = trim($request['search_text']);

            $this->db->group_start();
            $this->db->like('tat.name', $search);
            $this->db->or_like('tat.uhid', $search);
            $this->db->or_like('c.name', $search);
            $this->db->or_like('a.name', $search);
            if ($branchId <= 0) {
                $this->db->or_like('branch.name', $search);
            }
            $this->db->group_end();
        }

        if ($count) {
            return $this->db->count_all_results();
        }

        $this->db->order_by('tat.id', 'DESC');

        if (isset($request['length']) && $request['length'] != -1) {
            $this->db->limit($request['length'], $request['start']);
        }

        return $this->db->get()->result();
    }

    public function grievance_view($id)
    {
        $this->db->select('tat.id, tat.branch_id, tat.uhid, tat.name, tat.complaint, tat.complaint_datetime, tat.concerned_person concerned_person_id, users.name concerned_person, tat.concerned_department, tat.resolution_datetime, tat.remarks');
        $this->db->join('users', 'users.id = tat.concerned_person');
        $this->db->where('tat.id', $id);
        $query = $this->db->get('grievance_resolution_tat tat');

        return $query->row();
    }

    public function licenses_noc_list($branchId, $request, $count = false)
    {
        $this->db->from('license_noc_renewals noc');
        $this->db->select([
            'noc.id',
            // 'noc.type',
            'noc.number',
            'noc.issued_by',
            'noc.expiry_date',
            'noc.remarks',
            'noc.status',
            'branch.name branch_name',
            'types.title type'
        ]);
        $this->db->join('branch', 'branch.id = noc.branch_id', 'LEFT');
        $this->db->join('license_noc_types types', 'types.id = noc.type', 'LEFT');

        if ($branchId > 0) {
            $this->db->where('noc.branch_id', $branchId);
        }

        if (!empty($request['date'])) { // date

            $dates = explode(' - ', $request['date']);

            if (count($dates) == 2) {

                $fromDate = date('Y-m-d', strtotime($dates[0]));
                $toDate = date('Y-m-d', strtotime($dates[1]));

                $this->db->where('DATE(noc.created_at) >=', $fromDate);
                $this->db->where('DATE(noc.created_at) <=', $toDate);
            }
        }

        if (!empty($request['search_text'])) { // search

            $search = trim($request['search_text']);

            $this->db->group_start();
            $this->db->like('types.title', $search);
            $this->db->or_like('noc.number', $search);
            $this->db->or_like('noc.issued_by', $search);
            $this->db->or_like('noc.expiry_date', $search);
            $this->db->or_like('noc.status', $search);
            if ($branchId <= 0) {
                $this->db->or_like('branch.name', $search);
            }
            $this->db->group_end();
        }

        if ($count) {
            return $this->db->count_all_results();
        }

        $this->db->order_by('noc.id', 'DESC');

        if (isset($request['length']) && $request['length'] != -1) {
            $this->db->limit($request['length'], $request['start']);
        }

        return $this->db->get()->result();
    }

    public function licenses_noc_view($id)
    {
        $this->db->select('noc.id, noc.branch_id, noc.type, noc.number, noc.issued_by,
                noc.issued_date, noc.expiry_date, noc.remarks, noc.status');
        $this->db->where('noc.id', $id);
        $query = $this->db->get('license_noc_renewals noc');

        return $query->row();
    }

    public function licenses_noc_types_list($request, $count)
    {
        $this->db->from('license_noc_types noc');
        $this->db->select([
            'noc.id',
            'noc.title',
            'noc.status'
        ]);

        if (!empty($request['search_text'])) { // search

            $search = trim($request['search_text']);

            $this->db->like('noc.title', $search);
        }

        if ($count) {
            return $this->db->count_all_results();
        }

        $this->db->order_by('noc.id', 'DESC');

        if (isset($request['length']) && $request['length'] != -1) {
            $this->db->limit($request['length'], $request['start']);
        }

        return $this->db->get()->result();
    }

    public function dueLicenses()
    {
        $branchId = getBranch();
        $today = date('Y-m-d');

        // allowed alert days
        $days = [15, 30, 45, 60, 75, 90];

        $this->db->select('id, expiry_date');
        $this->db->where('branch_id', $branchId);

        // only fetch relevant range (max 90 days ahead)
        $this->db->where('expiry_date >=', $today);
        $this->db->where('expiry_date <=', date('Y-m-d', strtotime('+90 days')));

        $rows = $this->db->get('license_noc_renewals')->result_array();

        if (empty($rows)) {
            return ['status' => false, 'message' => ''];
        }

        $matchedIds = [];
        $bestMatch = null;

        foreach ($rows as $row) {

            $daysLeft = (strtotime($row['expiry_date']) - strtotime($today)) / 86400;
            $daysLeft = (int)$daysLeft;

            if (in_array($daysLeft, $days)) {

                $matchedIds[] = $row['id'];

                // keep highest priority alert (15 > 30 > ...)
                if ($bestMatch === null || $daysLeft < $bestMatch) {
                    $bestMatch = $daysLeft;
                }
            }
        }

        if (empty($matchedIds)) {
            return ['status' => false, 'message' => ''];
        }

        $this->db->where_in('id', $matchedIds)
            ->update('license_noc_renewals', [
                'status' => 'pending'
            ]);

        return [
            'status'  => true,
            'message' => "License/NOC is due in {$bestMatch} days"
        ];
    }
}
