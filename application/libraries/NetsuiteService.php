<?php 

defined('BASEPATH') OR exit('No direct script access allowed');

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

class NetsuiteService  {

    protected $baseUrl;       
    protected $consumerKey;   
    protected $consumerSecret;
    protected $token;         
    protected $tokenSecret;   
    protected $realm;
    protected $table;  
    protected $scriptIDs;       
    protected $CI;

    public function __construct(){

        $this->baseUrl = NS_baseUrl; 
        $this->consumerKey = NS_consumerKey; 
        $this->consumerSecret = NS_consumerSecret; 
        $this->token = NS_token; 
        $this->tokenSecret = NS_tokenSecret; 
        $this->realm = NS_realm; 
        $this->scriptIDs = NS_SCRIPT;
        $this->table = 'netsuite_api_logs';
        $this->CI = &get_instance();
        
    }

    public function callNetSuiteApi($script, $deploy, $data = [], $authorization = null){
        $baseUrl = $this->baseUrl;
        $url = "{$baseUrl}/app/site/hosting/restlet.nl";
        $query = http_build_query([
            'script' => $script,
            'deploy' => $deploy
        ]);
        $requestUrl = $url . "?{$query}";
        if (!$authorization) {
            $authorization = $this->generateOAuthHeader($url, $script, $deploy);
        }
        $headers = [
            'Prefer' => 'transient',
            'Content-Type' => 'application/json',
            'Authorization' => $authorization
        ];
        return $this->sendRequest($requestUrl, $headers, $data);
    }

    private function generateOAuthHeader($url, $script, $deploy){
        $consumerKey    = $this->consumerKey;
        $consumerSecret = $this->consumerSecret;
        $token          = $this->token;
        $tokenSecret    = $this->tokenSecret;
        $realm          = $this->realm;

        $nonce = bin2hex(random_bytes(10));
        $timestamp = time();

        $params = [
            'oauth_consumer_key' => $consumerKey,
            'oauth_token' => $token,
            'oauth_signature_method' => 'HMAC-SHA256',
            'oauth_timestamp' => $timestamp,
            'oauth_nonce' => $nonce,
            'oauth_version' => '1.0',
            'script' => $script,
            'deploy' => $deploy
        ];

        ksort($params);

        $baseString = "POST&" . rawurlencode($url) . "&" .
            rawurlencode(http_build_query($params, '', '&', PHP_QUERY_RFC3986));

        $signingKey = rawurlencode($consumerSecret) . '&' . rawurlencode($tokenSecret);

        $signature = base64_encode(hash_hmac('sha256', $baseString, $signingKey, true));

        $oauth = [
            'realm' => $realm,
            'oauth_consumer_key' => $consumerKey,
            'oauth_token' => $token,
            'oauth_signature_method' => 'HMAC-SHA256',
            'oauth_timestamp' => $timestamp,
            'oauth_nonce' => $nonce,
            'oauth_version' => '1.0',
            'oauth_signature' => $signature
        ];

        $header = 'OAuth ';
        $values = [];

        foreach ($oauth as $key => $value) {
            $values[] = $key . '="' . rawurlencode($value) . '"';
        }

        return $header . implode(',', $values);
    }


    private function generateNonce($length = 20){
        return bin2hex(random_bytes($length / 2));
    }

    public function sendRequest($requestUrl, $headers, $data){
        try {
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $requestUrl);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 120);
            $formattedHeaders = [];
            foreach ($headers as $key => $value) {
                $formattedHeaders[] = $key . ': ' . $value;
            }
            curl_setopt($ch, CURLOPT_HTTPHEADER, $formattedHeaders);
            $response = curl_exec($ch);
            if (curl_errno($ch)) {
                throw new Exception(curl_error($ch));
            }
            $statusCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            return [
                'status'   => $statusCode,
                'response' => json_decode($response, true),
                'raw'      => $response
            ];
        } catch (Exception $e) {
            return [
                'status'   => 500,
                'response' => null,
                'raw'      => $e->getMessage()
            ];
        }
    }

    public function isBranchFranchise(){
        return [
                '11', '36', '42', '43', '54', '55', '65', '71', '73', '74', 
                '75', '76', '77', '79', '80', '81', '82', '87', '88', '89', 
                '95', '99', '100', '106', '111', '112', '113', '115', '116', '117', 
                '120', '122', '124', '127', '128', '130', '139', '141', '142', '144', 
                '145', '151', '160', '162', '163', '167', '169', '172', '177', '178', 
                '182', '183', '186', '187', '190', '191', '193', '195', '197', '199', 
                '201', '202', '203', '207', '214', '277', '280', '157', '33'
        ];
    }

    public function customerTypeRequest($POST){

        $json  = [  "uhid"           =>  $POST['uhid'],
                    "patient_id"     =>  $POST['patient_id'],
                    "customer_name"  =>  $POST['patient'],
                    "contact_number" =>  $POST['contact_number'],
                    "email_address"  =>  (isset($POST['email_address']) && filter_var(trim($POST['email_address']), FILTER_VALIDATE_EMAIL))? 
                                                        trim($POST['email_address']): '',
                    "address"        =>  $POST['address'],
                    "city"           =>  $POST['city'],
                    "state"          =>  $POST['state'],
                    "pincode"        =>  $POST['pin_code'],
                    "marital_status" =>  $POST['marital_status']??'',
                    "occupation"     =>  $POST['occupation'],
                    "parent_name"    =>  $POST['parent_name'],
                    "gender"         =>  $POST['gender'],
                    "age"            =>  $POST['age'],
                    "tehsil"         =>  $POST['tehsil']??'',
                    "country"        =>  $POST['country'],
                    "area"           =>  $POST['area'],
                    "patient_type"    =>   $POST['patient_type'],
                    "consultancy_fee"  =>  $POST['consultancy_fee']??'',
                    "jshealth_card_no" =>  $POST['jshealth_card_no']??'',
                    "aadhar_card_no"   =>  $POST['aadhar_card_no']??'',
                    "visit_date"       =>  date('d/m/Y', strtotime($POST['visit_date'])),
                    "location_id"      =>  $POST['branch_id']
                ];
                
        if(isset($POST['s_uhid']) && $POST['s_uhid'] && !$POST['uhid']){
            unset($json['uhid'], $json['consultancy_fee'], $json['jshealth_card_no'], $json['aadhar_card_no'], $json['marital_status']);
        } elseif( isset($POST['s_uhid']) && $POST['s_uhid'] && $POST['uhid'] && (isset($POST['isSaleForce']) && $salesForcePatient)){
            unset($json['consultancy_fee'], $json['jshealth_card_no'], $json['aadhar_card_no'], $json['marital_status']);
            $json['salesforce_id'] = $POST['s_uhid'];
        }
        return $json;
    }
    
    public function customerCreation($POST){
        if(in_array($POST['branch_id'], $this->isBranchFranchise())) return false;
        customLogFile($POST, 'logs/netsuite-');
        $data = $this->customerTypeRequest($POST);
        $script = $this->scriptIDs['customerCreation'];
        $response = $this->callNetSuiteApi($script, 1, $data, $authorization = null);
        $insert   = [
            'uhid'   => $data['uhid']??'--', 'script' => $script,
            'slug'   => $POST['slug']??'--',
            'sync'    => 1,
            'primary_id' => $data['patient_id'],
            'request' => json_encode($data), 'response' => json_encode($response),
            'status'  => $response['response']['status']??''
        ];
        customLogFile($insert, 'logs/netsuite-');
        $insertId = $this->CI->db->insert($this->table, $insert);
        return $insertId;
    }

    public function walletDepositeCreation($data){
        if(in_array($data['branch_id'], $this->isBranchFranchise())) return false;
        customLogFile($data, 'logs/netsuite-');
        $script = $this->scriptIDs['walletDepositeCreation'];
        $POST = [
            "uhid" => $data['uhid'],
            "wallet_amount" => $data['deposit'],
            "wallet_ref_no" => $data['wallet_id'],
            "wallet_date" => date('Y-m-d'),
            "location_id" => $data['branch_id'],
            "payment_mode" => $data['payment_method']??''
        ];

        $response = $this->callNetSuiteApi($script, 1, $POST, $authorization = null);
        $insert   = [
            'uhid'   => $data['uhid'], 'script' => $script,
            'slug'   => $data['slug'],
            'primary_id' => $data['wallet_id'],
            'request' => json_encode($POST), 'response' => json_encode($response),
            'status'  => $response['response']['status']??'NULL'
        ];
        customLogFile($insert, 'logs/netsuite-');
        $insertId = $this->CI->db->insert($this->table, $insert);
        return $insertId;
    }

    public function invoiceCreation($data){
        if(in_array($data['order']['branch_id'], $this->isBranchFranchise())) return false;
        $items = $payment_modes = $services = [];
        if(isset($data['payment'])){
            $payment = json_decode($order['payment'], true);
            if($payment){
                $payment_modes = [];
                for($i = 0; $i < count($payment['payment_method']); $i++ ){
                    if(isset($payment['payment_method'][$i]) && $payment['payment_method'][$i] ){
                        $payment_modes[] = [
                            'mode' => ucfirst($payment['payment_method'][$i]),
                            'amount' => $payment['amount'][$i]
                        ];
                    }
                }
            }
        } else {
            $payment_modes = [
                [
                    'mode' => ucfirst($data['order']['payment_method'] ?? ($data['order']['payment_mode'] ?? '')),
                    'amount' => $data['order']['recieved_amount'] ?? 0
                ]
            ];
        }
        $invoice = [
            'uhid'                  => $data['order']['patient_uhid']??'',
            'hiims_order_id'        => $data['order']['order_id']??'',
            'location_id'           => $data['order']['branch_id']??'',
            'hiims_invoice_number'  => ($data['invoice']['company_initials'].'/'.$data['invoice']['year'].'/'.$data['invoice']['month'].'/'.$data['invoice']['serial_no'])??'',
            'package_info'          => '',
            'order_status_values'   => '',
            'payment_method'        => ucfirst($data['order']['payment_method'] ?? ($data['order']['payment_mode'] ?? '')), 
            'order_status'          => ucfirst($data['order']['order_type']??''),
            'patient_id'            => $data['invoice']['patient_id']??'',
            'patient_type'          => strtoupper(($data['order']['patient_admit_type']??'OPD')),
            'delivery_date'         => date('d/m/Y', strtotime($data['order']['created_at'])),
            'address'               => $data['order']['address']??'',
            'addr2'                 => $data['order']['area']??'',
            'city'                  => $data['order']['tehsil']??'',
            'pincode'               => $data['order']['pin_code']??'',
            'state'                 => $data['order']['state']??'',
            'country'               => 'India',
            'delivery_charge'       => $data['order']['delivery_charges'],
            'payment_modes'         => $payment_modes
        ];
        if(isset($data['PatientService'])){
            if(isset($data['PatientService'][0])){
                $services = [];
                foreach($data['PatientService'] as $key => $value){
                    $services[$value['prodcode']]['prodcode'] = $value['prodcode'];
                    $services[$value['prodcode']]['quantity'] += $value['quantity'];
                    $services[$value['prodcode']]['price']    = $value['price'];
                    $services[$value['prodcode']]['gst_rate'] = $value['gst_rate'];
                    $services[$value['prodcode']]['discount'] += $value['discount'];
                    $services[$value['prodcode']]['hsn_code'] = $value['hsn_code']??'';
                }
            } else {
                $services[] = $data['PatientService'];
            }
        }
        if(!empty($services)){
            foreach($services as $value){
                $items[] = [
                        "item_code" => $value['prodcode']??'',
                        "quantity"  =>  $value['quantity']??1,
                        "rate"      => ($value['price'])??'',
                        "gst_rate"  => $value['gst_rate']??0,
                        "discount"  => $value['discount']? round($value['discount'], 3):0,
                        "hsn_code"  => $value['hsn_code']??'',
                ];   
            }
            $invoice['items'] = $items;
        }
        customLogFile($invoice, 'logs/netsuite-');
        $script = $this->scriptIDs['invoiceCreation'];
        $insert   = [
            'uhid'   => $invoice['uhid'], 'script' => $script,
            'slug'   => $data['slug'],
            'primary_id' => $invoice['hiims_order_id'],
            'request' => json_encode($invoice),
            'sync'    => $data['sync']??0
        ];
        if($data['sync']){
            $response = $this->callNetSuiteApi($script, 1, $invoice, $authorization = null);
            $update   = ['sync' => $data['sync'], 'response' => json_encode($response), 'status'  => $response['response']['status']??'NULL'];
            $insert = array_merge($insert, $update);
            if(isset($data['netsuiteLogId'])){
                $affected = $this->CI->db->where('id', $data['netsuiteLogId'])->update('netsuite_api_logs',$update);    
                customLogFile($insert, 'logs/netsuite-');
                return $affected;
            }
            $this->CI->db->insert($this->table, $insert);
            $insertId = $this->CI->db->insert_id();
            return $insertId;
        }else{
            $this->CI->db->insert($this->table, $insert);
            $insertId = $this->CI->db->insert_id();
            return $insertId;
        }

    }

    public function orderItems($data){
        $orderItems = [];
        $this->CI->db->select('*');            
        if(in_array($data['slug'], ['delete_order', 'cancel_order'] )){
                $this->CI->db->where(['order_id' => $data['id'] ]);    
        }else{
            $this->CI->db->where_in('id', $data['POST']['prod_id']);    
        }

        $items = $this->CI->db->get('order_product')->result();
            
        if($items){
            foreach($items as $key => $value){
                $orderItems[$value->prodcode]['item_code']            = $value->prodcode;
                $orderItems[$value->prodcode]['quantity']             += 1;
                $orderItems[$value->prodcode]['damaged_qty']          = 0;
                $orderItems[$value->prodcode]['refund_percent']       = 100;
                $orderItems[$value->prodcode]['reason']               = ($data['slug'] == 'delete_order' )
                                                                            ?'Delete Order': ($data['reason']??($data['POST']['remarks']??'No reason'));
                $orderItems[$value->prodcode]['condition_of_product'] = $data['POST']['condition_' . ($items['id'] ?? '')] ?? 'Good';
            }
        }
        if($orderItems){
            $orderItems = array_values($orderItems);
        }
        return $orderItems;
    }

    public function serviceReturn($data){
        customLogFile($data, 'logs/netsuite-');
        $items = $this->orderItems($data);
        $script = $this->scriptIDs['serviceReturn'];
        $POST = [
            "hiims_order_id" => $data['id']??0,
            "items" => $items
        ];

        $response = $this->callNetSuiteApi($script, 1, $POST, $authorization = null);
        $insert   = [
            'uhid'   => $data['patient_uhid'], 'script' => $script,
            'slug'   => $data['slug'],
            'primary_id' => $POST['hiims_order_id'],
            'request' => json_encode($POST), 'response' => json_encode($response),
            'status'  => $response['response']['status']??'NULL'
        ];
        customLogFile($insert, 'logs/netsuite-');
        $insertId = $this->CI->db->insert($this->table, $insert);
        return $insertId;
    }

    public function getNetsuiteOrderId($POST){
        if($POST['id']){
            return $this->CI->db->where(['primary_id' => $POST['id'] ])->get('netsuite_api_logs')->row_array();
        }
    }

    public function invoiceCreationRepush($POST){
        $script = $this->scriptIDs['invoiceCreationRepush'];
        if(isset($POST['order']['id'])){
            if($json = json_decode($POST['order']['request'], true)){
                $response = $this->callNetSuiteApi($script, 1, $json, $authorization = null);
                $update   = ['sync' => $POST['sync'], 'response' => json_encode($response), 'status'  => $response['response']['status']??'NULL'];
                $affected = $this->CI->db->where('id', $POST['order']['id'])->update('netsuite_api_logs',$update);  
                $insert = array_merge($POST['order'], $update);
                customLogFile($insert, 'logs/netsuite-');  
            }
        }   
    }

}