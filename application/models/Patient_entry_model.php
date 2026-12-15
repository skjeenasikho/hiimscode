<?php

class Patient_entry_model extends CI_Model
{
	protected $patient_entry = 'patient_entry';

    function __construct(){
        parent::__construct();
        $this->load->helper('opd'); 
    }
    
    
    function get_pat_entry_token_exist($branchId){
        $this->db->select('DATE_FORMAT(created_at ,"%d") as date_app,token');
        $this->db->where('branch_id',$branchId);
        $this->db->order_by('id', 'desc');
		$this->db->limit(1);
        $result = $this->db->get('patient_entry')->row_array();
        //echo $this->db->last_query();
        return $result;
    }
    
    function get_patient_entries($branchId,$dates){
        $date = new DateTime("now");
        $for_date = $date->format('Y/m/d ');
        if($branchId){
            $this->db->where('branch_id',$branchId);
        }
        if($dates){
            $this->db->where('DATE_FORMAT(created_at,"%Y-%m-%d")',$dates);
        }elseif($for_date){
            $this->db->where('DATE_FORMAT(created_at,"%Y/%m/%d")',$for_date); 
        }
       
        $this->db->order_by('id','desc');
        $result = $this->db->get('patient_entry')->result_array();
        //echo $this->db->last_query();
        return $result;
    }
    
    function get_patient_entries_by_id($id){
        $this->db->where('id',$id);
        $result = $this->db->get('patient_entry')->row_array();
        //echo $this->db->last_query();
        return $result;
    }
    
    public function did_delete_row($id){
        $this -> db -> where('id', $id);
        $data = $this -> db -> delete('patient_entry');
        return $data;
    }

    function get_pat_entry_opd_token_exist($branchId,$type){
        $this->db->select('DATE_FORMAT(created_at ,"%d") as date_app,opd_token');
        $this->db->where('branch_id',$branchId);
        $this->db->where('type', $type); // case-insensitive match
        $this->db->order_by('id', 'desc');
		$this->db->limit(1);
        $result = $this->db->get('patient_entry')->row_array();
        //echo $this->db->last_query();
        return $result;
    }

    public function get_pat_entry_opd_contact_exist($branchId, $contactNo)
    {
        // today’s date (YYYY‑MM‑DD)
        $today = date('Y-m-d');

        $this->db
            ->select('opd_token')
            ->from('patient_entry')
            ->where('branch_id',  $branchId)
            ->where('contact_no', $contactNo)
            ->where('DATE(created_at)', $today)
            ->order_by('id', 'DESC')
            ->limit(1);

        $row = $this->db->get()->row_array();

        // if nothing found, return a zero-token bundle
        if (empty($row)) {
            return [
                'opd_token' => 0,
            ];
        }

        return $row;
    }
    public function get_pat_entry_opd_contact_exist_with_name_gender($branchId, $contactNo, $name, $gender)
    {
        // today's date (YYYY-MM-DD)
        $today = date('Y-m-d');
        $cleanInputName = removeTitleFromName($name);
        // Fetch all records for this contact number today
        $this->db
            ->select('opd_token, name, gender')
            ->from('patient_entry')
            ->where('branch_id', $branchId)
            ->where('contact_no', $contactNo)
            ->where('DATE(created_at)', $today)
            ->order_by('id', 'DESC');

        $rows = $this->db->get()->result_array();

        if (empty($rows)) {
            // No entries found
            return [
                'opd_token' => 0,
            ];
        }

        // If multiple entries, match name and gender
        foreach ($rows as $row) {


            $assignedTokens = get_tokens_for_today_by_contact($branchId, $contactNo);

            if (!empty($row['opd_token']) && !in_array($row['opd_token'], $assignedTokens)) {
                return [
                    'opd_token' => $row['opd_token'],
                ];
            }
            

        //     $cleanDbName = removeTitleFromName($row['name']);
    
        //     // Both cleaned names
        //     $dbNameClean = strtolower(trim($cleanDbName));
        //     $inputNameClean = strtolower(trim($cleanInputName));
        //     //echo $gender."  new   ";
        //     //dd($row['gender']);
        // if ($dbNameClean === $inputNameClean &&  strcasecmp(trim($row['gender']), trim($gender)) === 0) {
        //         // Name and gender matched
        //         return [
        //             'opd_token' => $row['opd_token'],
        //         ];
        //     }
        }

        // If no match found even after checking name and gender
        return [
            'opd_token' => 0,
        ];
    }
	
	public function insert_patientEntry($data) {
        return $this->db->insert('patient_entry', $data);
    }

    
}