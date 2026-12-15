<?php

/**
 * Author: Amirul Momenin
 * Desc:Paytm Pos Machine Model
 */

//  		error_reporting(E_ALL);
// ini_set('display_errors', 1);
class Razarpay_pos_machine_model extends CI_Model
{
	protected $razarpay_pos_machine = 'razarpay_pos_machine';
	
    function __construct(){
        parent::__construct();
    }
	
	function save($params){
        $this->db->insert('razarpay_pos_machine',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }

    function machione_user_save($machine_id, $users) {
        if (empty($machine_id)) {
            echo 'Invalid parameter: machine_id is required.';
            exit;
        }
    
        if (empty($users) || !is_array($users)) {
            echo 'Invalid parameter: users should be a non-empty array.';
            exit;
        }
    
        // Step 1: Fetch existing users for the machine
        $this->db->select('id, user_id');
        $this->db->from('razarpay_pos_machine_users');
        $this->db->where('machine_id', $machine_id);
        $existing_users = $this->db->get()->result_array();
    
        // Create arrays for comparison
        $existing_user_ids = array_column($existing_users, 'user_id', 'id');
        $existing_ids = array_keys($existing_user_ids); // IDs of existing records
        $existing_user_ids_only = array_values($existing_user_ids); // User IDs of existing records
    
        // Step 2: Insert or update users
        $inserted_ids = [];
        foreach ($users as $user) {
            if (in_array($user, $existing_user_ids_only)) {
                // Record already exists; update timestamp (if needed)
                $this->db->where('machine_id', $machine_id);
                $this->db->where('user_id', $user);
                $this->db->update('razarpay_pos_machine_users', [
                    'created_at' => date('Y-m-d H:i:s') // Example of an update, modify as needed
                ]);
            } else {
                // Insert new record
                $this->db->insert('razarpay_pos_machine_users', [
                    'machine_id' => $machine_id,
                    'user_id' => $user
                ]);
                $id = $this->db->insert_id();
                $inserted_ids[] = $id;
            }
        }
    
        // Step 3: Delete records not in the provided users array
        $users_to_delete = array_diff($existing_user_ids_only, $users);
        if (!empty($users_to_delete)) {
            $this->db->where('machine_id', $machine_id);
            $this->db->where_in('user_id', $users_to_delete);
            $this->db->delete('razarpay_pos_machine_users');
        }
    
        // Return inserted IDs for reference
        return $inserted_ids;
    }
    
    
    
    public function get_by_razarpay_tid($razarpayTid){
        return $this->db->where('razarpayTid', $razarpayTid)->get('razarpay_pos_machine')->row();
    }
    
    public function get_by_razarpay_username($username){
        return $this->db->where('username', $username)->get('razarpay_pos_machine')->row();
    }

    public function get_by_razarpay_deviceid($deviceid){
        return $this->db->where('deviceId', $deviceid)->get('razarpay_pos_machine')->row();
    }

    
    
    public function get_all_pos_machine()
    {
        $this->db->select('a.*,b.name as group_name,c.name as branch_name');
        $this->db->from('razarpay_pos_machine a'); 
        $this->db->join('groups b', 'b.id=a.group_id', 'left');
        $this->db->join('branch c', 'c.id=a.branch_id', 'left');
        $this->db->order_by('a.id','asc');         
        $query = $this->db->get(); 
        if($query->num_rows() != 0)
        {
            return $query->result_array();
        }
        else
        {
            return false;
        }
    }
    
    public function count_all_pos_machine(){
        $this->db->from('razarpay_pos_machine');
        $count = $this->db->count_all_results();
        $db_error = $this->db->error();
        if (!empty($db_error['code'])){
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
    
        return $count;
    }
    
    public function get_mechine($id){
        $result = $this->db->get_where('razarpay_pos_machine',array('id'=>$id))->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    } 
    
    public function stringEncrypt($data, $key)
   {
      $cipher = 'AES-128-CTR';
      $ivLength = openssl_cipher_iv_length($cipher);
      $iv = openssl_random_pseudo_bytes($ivLength);
      $encrypted = openssl_encrypt($data, $cipher, $key, 0, $iv);
      return rtrim(strtr(base64_encode($iv . $encrypted), '+/', '-_'), '=');
   }
   public function stringDecrypt($encryptedData, $key)
   {
      $cipher = 'AES-128-CTR';
      $ivLength = openssl_cipher_iv_length($cipher);
      $encryptedData = str_pad(strtr($encryptedData, '-_', '+/'), strlen($encryptedData) % 4, '=');
      $encryptedData = base64_decode($encryptedData);
      $iv = substr($encryptedData, 0, $ivLength);
      $encrypted = substr($encryptedData, $ivLength);
      $decrypted = openssl_decrypt($encrypted, $cipher, $key, 0, $iv);
      return $decrypted;
   }
    
   public function update($params, $id) {
        $this->db->where('id', $id); 
        $this->db->update('razarpay_pos_machine', $params); 
    
        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
    
        return $this->db->affected_rows(); 
    }
    
    public function razarpayUserNameExists($username)
    {
        $this->db->where('username', $username);
        return $this->db->count_all_results('razarpay_pos_machine') > 0;
    }
    
    public function razarpayTidExists($razarpayTid)
    {
        $this->db->where('razarpayTid', $razarpayTid);
        return $this->db->count_all_results('razarpay_pos_machine') > 0;
    }

    public function razarpayDeviceIdExists($deviceId)
    {
        $this->db->where('deviceId', $deviceId);
        return $this->db->count_all_results('razarpay_pos_machine') > 0;
    }
    
    public function get_mechine_count_by_branch($branch_id, $group_id, $user_id) {
        $this->db->select('COUNT(DISTINCT rpm.id) AS machine_count');
        $this->db->from('razarpay_pos_machine rpm');
        $this->db->join('razarpay_pos_machine_users rpms', 'rpm.id = rpms.machine_id');
        $this->db->where('rpm.branch_id', $branch_id);
        $this->db->where('rpm.group_id', $group_id);
        $this->db->where('rpm.status', 'active');
        $this->db->where('rpms.user_id', $user_id);
        
        $query = $this->db->get();
        $db_error = $this->db->error();
        
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
        
        $result = $query->row_array();
        return $result['machine_count'] ?? 0;
    }
    
    
    public function get_machine_users_with_details($machine_id) {
        $this->db->select('razarpay_pos_machine_users.id as machine_user_id, razarpay_pos_machine_users.machine_id,razarpay_pos_machine_users.user_id as m_uid, razarpay_pos_machine_users.created_at as machine_created_at, users.id as user_id, users.name, users.email, users.phone, users.status');
        $this->db->from('razarpay_pos_machine_users');
        $this->db->join('users', 'razarpay_pos_machine_users.user_id = users.id', 'inner');
        $this->db->where('razarpay_pos_machine_users.machine_id', $machine_id); 
        $this->db->where('users.status', 'active'); 
        $query = $this->db->get();
    
        if ($query->num_rows() > 0) {
            return $query->result_array(); 
        } else {
            return []; 
        }
    }

    public function get_users_by_group_and_branch($branch_id,$group_id){
		$this->db->select('id, name');
		$this->db->where('branch_id', $branch_id);
		$this->db->where('group_id', $group_id);
        $this->db->where('status', 'active'); 
		$this->db->order_by('id', 'desc');
		$result = $this->db->get('users')->result_array();
		if($result) {
			return $result;
		}
		
	}


    public function savePaymentLog($p2pRequestId, $params)
    {
        $this->db->where('p2pRequestId', $p2pRequestId);
        $query = $this->db->get('razarpay_pos_payment_logs');
    
        if ($query->num_rows() > 0) {
            $this->db->where('p2pRequestId', $p2pRequestId);
            $this->db->update('razarpay_pos_payment_logs', $params);
            return $this->db->affected_rows();
        } else {
            $this->db->insert('razarpay_pos_payment_logs', $params);
            return $this->db->insert_id();
        }
    }

    public function getpayment_logs($appointment_id, $branch_id, $payment_type) {
        $this->db->where('appointment_id', $appointment_id);
        $this->db->where('branch_id', $branch_id);
        $this->db->where('payment_type', $payment_type);
        $this->db->order_by('id', 'DESC'); 
        // $this->db->limit(1); 
        $query = $this->db->get('razarpay_pos_payment_logs');
        // return $query->row();
        return $query->result();
    }

    public function updatepaymentorder($p2pRequestId,$order_id,$payment_payload){
        $payload = json_decode($payment_payload,true);
        $this->db->where('p2pRequestId', $p2pRequestId);
        $query = $this->db->get('razarpay_pos_payment_logs');
    
        if ($query->num_rows() > 0) {
            $this->db->where('p2pRequestId', $p2pRequestId);
            $this->db->update('razarpay_pos_payment_logs', ['order_id'=>$order_id,'payload'=>$payment_payload,'txnId'=>$payload['txnId'],'payment_status'=>$payload['abstractPaymentStatus']]);
            return $this->db->affected_rows();
        } 
    }

    public function updatemultiplepaymentorder($payloads, $order_id){

        if(empty($payloads) || !is_array($payloads)){
            return false;
        }

        foreach($payloads as $payload){

            /*
            DOUBLE JSON FIX
            */

            if(is_string($payload)){

                $payload = json_decode(
                    $payload,
                    true
                );
            }

            if(empty($payload['p2pRequestId'])) {
                continue;
            }

            $update = [
                'order_id'       => $order_id
            ];

            $this->db->where(
                    'p2pRequestId',
                    $payload['p2pRequestId']
                )
                ->update(
                    'razarpay_pos_payment_logs',
                    $update
                );
        }

        return true;
    }
    
    public function get_last_payment($appointment_id, $branch_id){
        $this->db->where('appointment_id', $appointment_id);
        $this->db->where('branch_id', $branch_id);
        $this->db->order_by('id', 'DESC'); 
        $this->db->limit(1); 
        $query = $this->db->get('razarpay_pos_payment_logs');
        return $query->row();
    }
    public function history_logs($session, $request){
      
        $this->db->select('razarpay_pos_payment_logs.*, registration.patient, users.name, groups.name as gname, branch.name as bname', );
        $this->db->from('razarpay_pos_payment_logs');
        $this->db->join('registration', 'razarpay_pos_payment_logs.patient_uhid = registration.uhid' );
        $this->db->join('users', 'razarpay_pos_payment_logs.user_id = users.id' );
        $this->db->join('branch', 'razarpay_pos_payment_logs.branch_id = branch.id' );
        $this->db->join('groups', 'razarpay_pos_payment_logs.group_id = groups.id' );

        
		if( $session['login_branch']  >  0){
			$this->db->where('appointment.branch_id', $session['login_branch']);
		}
       
        if( !empty($request['columns'][3]['search']['value'] ) ){
			$this->db->where('razarpay_pos_payment_logs.patient_uhid LIKE', "{$request['columns'][3]['search']['value']}%");
		}elseif(!empty($request['columns'][2]['search']['value'])){
            $this->db->where('registration.patient  LIKE', "{$request['columns'][2]['search']['value']}%");
        }elseif(!empty($request['columns'][4]['search']['value'])){
            $this->db->where('razarpay_pos_payment_logs.amount   LIKE', "{$request['columns'][4]['search']['value']}%");
        }elseif(!empty($request['columns'][5]['search']['value'])){
            $this->db->where('razarpay_pos_payment_logs.txnId   LIKE', "{$request['columns'][5]['search']['value']}%");
        }
        if( !empty($request['columns'][10]['search']['value'] ) ){
            $explodeDate = explode('__',$request['columns'][10]['search']['value']);
            $startDate = $explodeDate[0];
            $endDate = $explodeDate[1];
            $this->db->where('razarpay_pos_payment_logs.created_at >=', date('Y-m-d 00:00:00', strtotime($startDate)))
                            ->where('razarpay_pos_payment_logs.created_at <=', date('Y-m-d 23:59:59', strtotime($endDate)));
        }else{
            $this->db->where('razarpay_pos_payment_logs.created_at >=', date('Y-m-d 00:00:00', strtotime('-30 days')))
                            ->where('razarpay_pos_payment_logs.created_at <=', date('Y-m-d 23:59:59'));
        }

        if( !empty($request['columns'][1]['search']['value'] ) ){
			$this->db->where('razarpay_pos_payment_logs.branch_id', $request['columns'][1]['search']['value']);
		}

    }
     public function count_logs($session, $request){
            $this->history_logs($session, $request);
            return $this->db->count_all_results();
        }

    public function listing_history_logs($session, $request){
 
        $this->history_logs($session, $request);
        return $this->db->order_by('razarpay_pos_payment_logs.created_at', 'desc')
		->limit($request['length'], $request['start'])->get()->result();
    }
    
    public function payload_view($id){
        $payloadid = $id;
        $this->db->select('razarpay_pos_payment_logs.*,registration.patient, users.name, groups.name as gname, branch.name as bname',);
        $this->db->from('razarpay_pos_payment_logs');
        $this->db->join('registration', 'razarpay_pos_payment_logs.patient_uhid = registration.uhid' );
        $this->db->join('users', 'razarpay_pos_payment_logs.user_id = users.id' );
        $this->db->join('branch', 'razarpay_pos_payment_logs.branch_id = branch.id' );
        $this->db->join('groups', 'razarpay_pos_payment_logs.group_id = groups.id' );
        $this->db->where('razarpay_pos_payment_logs.id', $payloadid); 
        $query = $this->db->get();  
         return $query->row();

    }

    public function get_payment($p2pRequestId){

        $this->db->where('p2pRequestId ', $p2pRequestId);
        $query = $this->db->get('razarpay_pos_payment_logs');
        return $query->row();
    }

    /** Multiple Payments */
    public function getDonePayments($id, $type, $status, $extra_status = '', $patient_type = '') { // payments not done
        $this->db->select('p2pRequestId, amount, txnId, payload, rrNumber, paymentCardBrand, paymentCardType, paymentMode, wallet_formdata');
        $this->db->where('appointment_id', $id);
        $this->db->where('payment_type', $type);
        if ($patient_type) {
            $this->db->where('patient_type', $patient_type);
        }
        $this->db->group_start();
        $this->db->where('payment_status', $status);
        if($extra_status != '') {
            $this->db->or_where('payment_status', $extra_status);
        }
        $this->db->group_end();

        // Only recent successful payments
        if (strtoupper($status) == 'SUCCESS') {
            $this->db->where('created_at >=', date('Y-m-d H:i:s', strtotime('-12 hours')));
        }

        $this->db->group_start();
        $this->db->where('order_id IS NULL', '', false);
        $this->db->or_where('order_id', '');
        $this->db->group_end();
        $query = $this->db->get('razarpay_pos_payment_logs');
        
        return $query->result_array();
    }

    public function check_initiated_payment_status($payments, $branch_id)
    {
        foreach($payments as $val) {

            if(!empty($val['amount']) && ($val['amount'] > 0) && (!empty($val['p2pRequestId'])))
            {
                $this->db->select('id, branch_id, group_id, razarpayTid, deviceId,status');
                $this->db->where('branch_id', $branch_id);
                $this->db->where('status', 'active');
                $query 		= $this->db->get('razarpay_pos_machine');
                $result 	= $query->result_array();
                $count 		= $query->num_rows(); 

                if($count > 0)
                {
                    try {
                        $razarpayTid = $this->stringDecrypt($result[0]['razarpayTid'], 'hiims_tid_2025@');

                        if($result[0]['id'] > 61) {
                            $APP_KEY = RAZARPAY_POS_MACHINE_API_KEY_1;
                        } else {
                            $APP_KEY = RAZARPAY_POS_MACHINE_API_KEY;
                        }

                        $payload = [
                            "appKey"              		=> $APP_KEY,
                            "username"              	=> $razarpayTid,
                            "origP2pRequestId"			=> $val['p2pRequestId']
                        ];

                        $url = RAZARPAY_POS_MACHINE_STATUS_API;

                        $ch = curl_init($url);
                        curl_setopt($ch, CURLOPT_POST, 1);
                        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
                        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); 
                        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
                        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
                        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json')); 

                        $response = curl_exec($ch);
                        if ($response === false) {
                            continue;
                        }
                        $jsonResponse 			= json_decode($response, true);

                        $params = [];
                        $params['txnId'] 			= $jsonResponse['txnId'] ?? '';
                        $params['payment_status'] 	= $jsonResponse['abstractPaymentStatus'] ?? '';
                        $params['rrNumber'] 	    = $jsonResponse['rrNumber'] ?? '';
                        $params['paymentCardBrand'] = $jsonResponse['paymentCardBrand'] ?? '';
                        $params['paymentCardType'] 	= $jsonResponse['paymentCardType'] ?? '';
                        $params['paymentMode'] 	    = $jsonResponse['paymentMode'] ?? '';
                        $params['payload'] 			= $response ? $response : '';

                        $this->savePaymentLog($val['p2pRequestId'], $params);



                    } catch (Exception $e) {
                        continue;
                    }
                }
            }

        }
    }

    public function split_payment_methods($payment, $ref_id, $slug) {
        customLogFile([
            'ref_id' => $ref_id,
            'slug_type' => $slug,
            'json' => $payment
        ], 'logs/logs-split-payment');

        if(empty($payment) || !is_array($payment) || empty($ref_id) || empty($slug)) {
            return [];
        }

        $ins_array = [];
        foreach($payment['payment_mode'] as $key => $val) {
            if(empty($payment['amount'][$key]) || $payment['amount'][$key] <= 0 || empty($payment['payment_mode'][$key] ?? '')) {
                continue;
            }

            if($payment['payment_method'][$key] == 'Other') {
                $payment['payment_method'][$key] = $payment['other_method'][$key] ?? '';
            }

            $ins_array[] = [
                'ref_id' => $ref_id,
                'slug' => $slug,
                'payment_mode' => $payment['payment_mode'][$key] ?? '',
                'payment_method' => $payment['payment_method'][$key] ?? '',
                'transactionid' => $payment['transaction_id'][$key] ?? '',
                'rrNumber' => $payment['rrNumber'][$key] ?? '',
                'rzp_card_type' => $payment['paymentCardBrand'][$key] ?? '',
                'rzp_card_brand' => (isset($payment['paymentCardType'][$key]) && (empty($payment['paymentCardType'][$key]) || $payment['paymentCardType'][$key] == 'UNKNOWN')) ? '' : $payment['paymentCardType'][$key],
                'rzp_payment_mode' => $payment['paymentMode'][$key] ?? '',
                'amount' => $payment['amount'][$key] ?? '',
            ];
        }

        if(!empty($ins_array)) {
            $this->db->insert_batch('split_payment_methods', $ins_array);
        }

        return true;
    }

}
