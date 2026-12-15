<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * External User API Library
 * Handles communication with external user management system
 */
class Wifi_user_api {
    
    protected $CI;
    protected $api_base_url;
    protected $api_username;
    protected $api_password;
    protected $timeout;
    
    public function __construct($config = array()) {
        $this->CI =& get_instance();
        $this->CI->load->database();
        
        // Load configuration
       
        $this->api_base_url = 'http://49.249.40.13:10080/24online/service/UserService';
        $this->api_username = 'administrator';
        $this->api_password = 'administrator';
        $this->timeout = 30;
    }
    
    /**
     * Create user in external system
     * 
     * @param int $patient_id Patient ID
     * @param array $user_data User data array
     * @return array Response with status
     */
    public function create_user($patient_id, $user_data = array()) {
        $endpoint = 'createUser';
        $url = $this->api_base_url . '/' . $endpoint . '?Username=' . $this->api_username . '&Password=' . $this->api_password;
        // Prepare API data
        $api_data = $this->prepare_user_data($user_data);
          // Log the request
        $log_id = $this->log_api_request($patient_id, $url, $api_data);
        // Make API call
        $response = $this->make_curl_request($url, 'POST', $api_data);
        // Update log with response
        $this->update_api_log($log_id, $response);
        return $response;
    }
    
    /**
     * Update user in external system
     * 
     * @param int $patient_id Patient ID
     * @param array $user_data User data array
     * @return array Response with status
     */
    public function change_status($patient_id, $user_data = array()) {
        $endpoint = 'changeStatus';
        $url = $this->api_base_url . '/' . $endpoint . '?Username=' . $this->api_username . '&Password=' . $this->api_password;
        $this->update_change_status($patient_id);
        $api_data = $this->prepare_user_data($user_data);
        $response = $this->make_curl_request($url, 'POST', $api_data);
        
        return $response;
    }
    
    /**
     * Update API log with response
     * 
     * @param int $log_id Log ID
     * @param array $response Response array
     * @return bool
     */
    private function update_change_status($patient_id) {
        //$query = $this->db->where('patient_id', $patient_id)->where('status', 'active')->get('api_wifi_user_logs')->row();
    
        $update_data = array('status' => 'deactive');
        $this->CI->db->where('patient_id', $patient_id);
        return $this->CI->db->update('api_wifi_user_logs', $update_data);
    }
    
    /**
     * Prepare user data for API
     * 
     * @param array $user_data Raw user data
     * @return array Formatted API data
     */
    private function prepare_user_data($user_data) {
        //?? $this->generate_password()
        return array(
            'username' => $user_data['username'] ?? '',
            'loginrestrictiontype' => $user_data['loginrestrictiontype'] ?? '',
            'poolname' => $user_data['poolname'] ?? '',
            'networkaddress' => $user_data['networkaddress'] ?? '',
            'zonename' => $user_data['zonename'] ?? '',
            'usertype' => $user_data['usertype'] ?? 'user',
            'accountid' => $user_data['accountid'] ?? '',
            'packagename' => $user_data['packagename'] ?? 'HIIMS-Standard',
            'name' => $user_data['name'] ?? '',
            'password' => $user_data['password'],
            'email' => $user_data['email'] ?? '',
            'macaddress' => $user_data['macaddress'] ?? '',
            'address1' => $user_data['address1'] ?? '',
            'address2' => $user_data['address2'] ?? '',
            'city' => $user_data['city'] ?? '',
            'country' => $user_data['country'] ?? '',
            'state' => $user_data['state'] ?? '',
            'phone' => $user_data['phone'] ?? '',
            'zip' => $user_data['zip'] ?? '',
            'bindToMacStatus' => $user_data['bindToMacStatus'] ?? '',
            'invoicegeneratestatus' => $user_data['invoicegeneratestatus'] ?? '',
            'birthdate' => $user_data['birthdate'] ?? '',
            'active' => $user_data['active'] ?? '',
            'multipleloginlimit' => $user_data['multipleloginlimit'] ?? ''
        );
    }
    
    /**
     * Make cURL request
     * 
     * @param string $url API URL
     * @param string $method HTTP method
     * @param array $data POST data
     * @return array Response array
     */
    private function make_curl_request($url, $method = 'POST', $data = array()) {
        $curl = curl_init();
        
        $curl_options = array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json'
            ),
        );
        
        if (!empty($data)) {
            $curl_options[CURLOPT_POSTFIELDS] = json_encode($data);
        }
        
        curl_setopt_array($curl, $curl_options);
        
        $response = curl_exec($curl);
        $http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $curl_error = curl_error($curl);
        $curl_errno = curl_errno($curl);
        
        curl_close($curl);
        
        // Prepare response array
        $result = array(
            'success' => false,
            'http_code' => $http_code,
            'response' => $response,
            'error' => $curl_error,
            'error_code' => $curl_errno
        );
        
        if ($curl_errno === 0 && $http_code >= 200 && $http_code < 300) {
            $result['success'] = true;
        }
        
        return $result;
    }
    
    /**
     * Log API request to database
     * 
     * @param int $patient_id Patient ID
     * @param string $endpoint API endpoint
     * @param array $request_data Request data
     * @return int Log ID
     */
    private function log_api_request($patient_id, $endpoint, $request_data) {
        $log_data = array(
            'patient_id' => $patient_id,
            'api_endpoint' => $endpoint,
            'request_data' => json_encode($request_data),
            'status' => 'pending',
            'created_at' => date('Y-m-d H:i:s')
        );
        $this->CI->db->insert('api_wifi_user_logs', $log_data);
        return $this->CI->db->insert_id();
    }
    
    /**
     * Update API log with response
     * 
     * @param int $log_id Log ID
     * @param array $response Response array
     * @return bool
     */
    private function update_api_log($log_id, $response) {
        $update_data = array(
            'response_data' => $response['response'],
            'http_code' => $response['http_code'],
            'status' => $response['success'] ? 'success' : 'failed',
            'error_message' => $response['error'] ?? null,
            'updated_at' => date('Y-m-d H:i:s')
        );
        
        $this->CI->db->where('id', $log_id);
        return $this->CI->db->update('api_wifi_user_logs', $update_data);
    }
    
  
    
    /**
     * Get single log by ID
     * 
     * @param int $log_id Log ID
     * @return array Log data
     */
    public function get_log($log_id) {
        $this->CI->db->where('id', $log_id);
        $query = $this->CI->db->get('api_wifi_user_logs');
        
        return $query->row_array();
    }
    
    /**
     * Generate random password
     * 
     * @param int $length Password length
     * @return string Generated password
     */
    private function generate_password($length = 8) {
        $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        return substr(str_shuffle($chars), 0, $length);
    }
    
    /**
     * Retry failed API call
     * 
     * @param int $log_id Log ID
     * @return array Response
     */
    public function retry_failed_request($log_id) {
        $log = $this->get_log($log_id);
        if (empty($log)) {
            return array('success' => false, 'error' => 'Log not found');
        }
        $request_data = json_decode($log['request_data'], true);
        
        $response = $this->make_curl_request($log['api_endpoint'], 'POST', $request_data);
        $this->update_api_log($log_id, $response);
        
        return $response;
    }
}