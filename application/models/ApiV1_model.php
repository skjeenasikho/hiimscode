<?php
defined('BASEPATH') OR exit('No direct script access allowed');   
Class ApiV1_model extends CI_Model {
    
	  /**
     * Get All Data from this method.
     *
     * @return Response
    */
    public function __construct() {
       parent::__construct();
       //$this->load->database();
    }
       
    /**
     * Get All Data from this method.
     *
     * @return Response
    */

    
    function count_token_auth($client_id, $client_secret) {
        $this->db->where('client_id', $client_id);
        $this->db->where('client_secret', $client_secret);
        $count = $this->db->count_all_results('api_tokens');
        return $count;
    }
    
    function UpdateToken($client_id, $client_secret,$data){
       $this->db->where('client_id', $client_id);
       $this->db->where('client_secret', $client_secret);
       $result=$this->db->update('api_tokens',$data);
      	$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
     }
     
       function getDoctorCamps($start_date, $end_date){
           if(!empty($start_date) && !empty($end_date)){
               $this->db->where('camp_date >=', $start_date);
               $this->db->where('camp_date <=', $end_date);
        
           }else {
                $current_date = date('Y-m-d'); 
                $this->db->where('camp_date >=', $current_date); 
            }
        
            $result = $this->db->get('camp_doctors')->result_array();
        
            $db_error = $this->db->error();
            if (!empty($db_error['code'])) {
                echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
                exit;
            }
        
            return $result;
        }

        function getDoctors(){
            $this->db->select('id, branch_id, img_url, emp_id, name, smitfitId, email, group_id, address, city, phone, alt_phone, experience, department, bank_name, account_number, ifsc_code, education, specialization, registeration, attachment, opd_fee, nabh, login_type, otp, otp_expire, manager_id, duty_admin_emp, status, created_at, updated_at');
            $this->db->where('group_id', 3); 
            $this->db->where('status', 'active'); 
            $result = $this->db->get('doctor')->result_array();
            $db_error = $this->db->error();
            if (!empty($db_error['code'])) {
                echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
                exit;
            }
            return $result;
        }

        function CheckSaleforceOrder($sf_order_id) {
            $this->db->where('sf_order_id', $sf_order_id);
            return $this->db->from('orders')->count_all_results();
        }
        
  
}