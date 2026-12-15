<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Patient_attendant_model extends CI_Model
{
    protected $table = 'patient_attendant';

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Insert attendant row
     * @param array $data
     * @return int|false Insert ID on success, false on error
     */
    public function insert_attendant($data = [])
    {
        
        if (empty($data) || empty($data['patient_id']) || empty($data['name'])) {
            return false;
        }

        // Allowed keys to prevent accidental insertion of other fields
        $allowed = [
            'patient_id', 'uhid', 'branch_id', 'name', 'age', 'gender',
            'address','relation','contact_number', 'added_by', 'created_at', 'updated_at'
        ];

        $insert = [];
        foreach ($allowed as $k) {
            if (array_key_exists($k, $data)) {
                $insert[$k] = $data[$k];
            }
        }
        $this->db->trans_start();
        $this->db->insert($this->table, $insert);
        // Get insert ID before completing transaction
        $insert_id = $this->db->insert_id();
        $this->db->trans_complete();
        if ($this->db->trans_status() === FALSE) {
            return false;
        }
        // Return the last inserted ID
        return (int) $insert_id;
    }

    /**
     * Optional helper: get attendants for a patient
     */
    public function get_by_patient($patient_id)
    {
        return $this->db
            ->where('patient_id', (int)$patient_id)
            ->order_by('id', 'DESC')
            ->get($this->table)
            ->row_array();
    }

    /**
     * Optional helper: delete attendant
     */
    public function delete_attendant($id)
    {
        if (empty($id)) return false;
        return $this->db->where('id', (int)$id)->delete($this->table);
    }

       /**
     * Return attendants for a patient
     * @param int $patient_id
     * @param int|null $limit optional limit
     * @return array
     */
    public function get_by_patient_new($patient_id, $limit = null)
    {
        if (empty($patient_id)) return [];

        $this->db->where('patient_id', (int)$patient_id);
        // optionally filter by branch/uhid if required
        $this->db->order_by('id', 'DESC');
        if (!empty($limit)) $this->db->limit((int)$limit);

        return $this->db->get($this->table)->result_array();
    }
    public function update_attendant($id, $data = [])
    {
        if (empty($id) || empty($data)) return false;
        $this->db->where('id', (int)$id);
        return $this->db->update($this->table, $data);
    }
    public function get_by_id($id)
    {
        if (empty($id)) return null;
        return $this->db->where('id', (int)$id)->get($this->table)->row_array();
    }
     public function get_by_patient_attendant($patient_id)
    {
        return $this->db
            ->where('patient_id', (int)$patient_id)
            ->order_by('id', 'DESC')
            ->get($this->table)
            ->result_array();
    }
    
}
