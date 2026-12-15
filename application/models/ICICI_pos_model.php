<?php

require_once(APPPATH . '/libraries/icici_pos/autoload.php');

class ICICI_pos_model extends CI_Model
{
    protected $table = 'icici_pos_machine';

    protected string $baseUrl = ICICI_API_URL;
    protected string $enc_key = ICICI_ENC_KEY;

    private int $aesKeySize = 256;
    protected ?string $clientPublicKey = null;
    protected ?string $clientPrivateKey = null;
    protected ?string $vizpayPublicKey = null;

    protected string $filePath = APPPATH . 'config/icici/';

    // protected string $statusApi = 'CheckStatusV2'; // for UAT
    protected string $statusApi = 'CallbackCheckStatusV2'; // for production

    private function loadPemKeys()
    {
        // Already loaded
        if ($this->clientPrivateKey !== null) {
            return;
        }

        $this->clientPublicKey = $this->formatPemKey($this->loadKey('client_public.pem'), 'PUBLIC');
        $this->clientPrivateKey = $this->formatPemKey($this->loadKey('client_private.pem'), 'PRIVATE');
        $this->vizpayPublicKey = $this->formatPemKey($this->loadKey('vizpay_public.pem'), 'PUBLIC');
    }

    private function loadKey(string $filename): string
    {
        $path = $this->filePath . $filename;

        if (!is_file($path)) {
            throw new RuntimeException("Key file not found: {$path}");
        }

        $contents = file_get_contents($path);

        if ($contents === false || trim($contents) === '') {
            throw new RuntimeException("Unable to read key file: {$path}");
        }

        return $contents;
    }

    private function formatPemKey(string $keyInput, string $keyType = 'PUBLIC'): ?string
    {
        $keyStr = trim($keyInput);
        if ($keyStr === '') {
            return null;
        }

        // 1) Try the input as supplied.
        if ($this->canImport($keyStr, $keyType)) {
            return $keyStr;
        }

        // 2) Strip every known armour line and all whitespace.
        $tags = [
            '-----BEGIN PUBLIC KEY-----',
            '-----END PUBLIC KEY-----',
            '-----BEGIN RSA PUBLIC KEY-----',
            '-----END RSA PUBLIC KEY-----',
            '-----BEGIN RSA PRIVATE KEY-----',
            '-----END RSA PRIVATE KEY-----',
            '-----BEGIN PRIVATE KEY-----',
            '-----END PRIVATE KEY-----',
        ];
        $raw = str_replace($tags, '', $keyStr);
        $raw = preg_replace('/\s+/', '', $raw);
        if ($raw === '' || $raw === null) {
            return null;
        }

        // 3) Re-wrap under each candidate header for the key type.
        $headerSets = $keyType === 'PRIVATE'
            ? [
                ['-----BEGIN RSA PRIVATE KEY-----', '-----END RSA PRIVATE KEY-----'],
                ['-----BEGIN PRIVATE KEY-----', '-----END PRIVATE KEY-----']
            ]
            : [
                ['-----BEGIN PUBLIC KEY-----', '-----END PUBLIC KEY-----'],
                ['-----BEGIN RSA PUBLIC KEY-----', '-----END RSA PUBLIC KEY-----']
            ];

        foreach ($headerSets as [$header, $footer]) {
            $lines = [$header];
            foreach (str_split($raw, 64) as $chunk) {
                $lines[] = $chunk;
            }
            $lines[] = $footer;
            $formatted = implode("\n", $lines);
            if ($this->canImport($formatted, $keyType)) {
                return $formatted;
            }
        }

        throw new RuntimeException('Cannot parse RSA ' . strtolower($keyType) . ' key');
    }

    private function canImport(string $pem, string $keyType): bool
    {
        $res = $keyType === 'PRIVATE'
            ? @openssl_pkey_get_private($pem)
            : @openssl_pkey_get_public($pem);
        return $res !== false;
    }

    public function encryptString(string $data): string
    {
        $cipher = 'AES-128-CTR';
        $ivLength = openssl_cipher_iv_length($cipher);
        $iv = openssl_random_pseudo_bytes($ivLength);
        $encrypted = openssl_encrypt($data, $cipher, $this->enc_key, 0, $iv);
        return rtrim(strtr(base64_encode($iv . $encrypted), '+/', '-_'), '=');
    }

    public function decryptString(string $data): string
    {
        $cipher = 'AES-128-CTR';
        $ivLength = openssl_cipher_iv_length($cipher);
        $encryptedData = str_pad(strtr($data, '-_', '+/'), strlen($data) % 4, '=');
        $encryptedData = base64_decode($encryptedData);
        $iv = substr($encryptedData, 0, $ivLength);
        $encrypted = substr($encryptedData, $ivLength);
        $decrypted = openssl_decrypt($encrypted, $cipher, $this->enc_key, 0, $iv);
        return $decrypted;
    }

    public function getMachines()
    {
        $this->db->select([
            'm.id',
            'm.branch_id',
            'm.group_id',
            'm.m_id',
            'm.t_id',
            'm.deviceId',
            'm.status',
            'm.created_at',
            'b.name branch_name',
            'g.name group_name'
        ]);
        $this->db->join("branch b", 'b.id = m.branch_id', 'left');
        $this->db->join("groups g", 'g.id = m.group_id', 'left');
        $this->db->order_by('m.id', 'desc');
        $query = $this->db->get("{$this->table} m");
        $result = $query->result_array();

        foreach ($result as &$row) {
            $row['deviceId'] = $this->decryptString($row['deviceId']);
            $row['m_id']     = $this->decryptString($row['m_id']);
            $row['t_id']     = $this->decryptString($row['t_id']);
        }

        return $result;
    }

    public function getMachineById(int $id)
    {
        $data = $this->db->select('id, branch_id, group_id, deviceId, m_id, t_id')
            ->get_where($this->table, ['id' => $id])
            ->row_array();

        if ($data) {
            $data['deviceId'] = $this->decryptString($data['deviceId']);
            $data['m_id']     = $this->decryptString($data['m_id']);
            $data['t_id']     = $this->decryptString($data['t_id']);
        }

        return $data;
    }

    public function getMachineUsers(int $machineId): array
    {
        $machine = $this->db->select('branch_id, group_id')
            ->get_where($this->table, ['id' => $machineId])
            ->row();

        return $this->db
            ->select([
                'u.id',
                'u.name',
                'COALESCE(m.status, 0) AS machine_status',
            ])
            ->from('users u')
            ->join(
                "{$this->table}_users m",
                'm.user_id = u.id AND m.machine_id = ' . (int)$machineId,
                'left'
            )
            ->where('u.branch_id', $machine->branch_id)
            ->where('u.group_id', $machine->group_id)
            ->where('u.status', 'active')
            ->order_by('m.status', 'DESC')
            ->order_by('u.name', 'ASC')
            ->get()
            ->result_array();
    }

    public function updateMachineUserStatus(int $machineId, int $userId, int $status): bool
    {
        $check = $this->db->get_where("{$this->table}_users", [
            'machine_id' => $machineId,
            'user_id' => $userId,
        ])->row();

        if ($check) {
            $this->db->update("{$this->table}_users", ['status' => $status], ['id' => $check->id]);
            return true;
        }
        // Add user to machine
        return (bool)$this->db->insert("{$this->table}_users", [
            'machine_id' => $machineId,
            'user_id' => $userId,
        ]);
    }

    public function checkMachineExists(array $data): bool
    {
        $rows = $this->db
            ->select('id, m_id, deviceId')
            ->where('branch_id', (int)$data['branch_id'])
            ->where('group_id', (int)$data['group_id'])
            ->get($this->table)
            ->result_array();

        foreach ($rows as $row) {
            if (
                $this->decryptString($row['m_id']) === $data['m_id'] &&
                $this->decryptString($row['deviceId']) === $data['deviceId']
            ) {
                return true;
            }
        }

        return false;
    }

    public function addMachine(array $data): int
    {
        $insdata['branch_id'] = (int)$data['branch_id'];
        $insdata['group_id']  = (int)$data['group_id'];
        $insdata['deviceId']  = $this->encryptString($data['deviceId']);
        $insdata['m_id']      = $this->encryptString($data['m_id']);
        $insdata['t_id']      = $this->encryptString($data['t_id']);
        $insdata['status']    = (int)$data['status'];

        $this->db->insert($this->table, $insdata);
        $insId = (int)$this->db->insert_id();

        $this->addUsersToMachine($insId, $data['user_select'] ?? []);

        return $insId;
    }

    private function addUsersToMachine(int $machineId, array $userIds): bool
    {
        if (empty($userIds) || !is_array($userIds)) {
            return false;
        }

        $data = [];
        foreach ($userIds as $userId) {
            $data[] = [
                'machine_id' => $machineId,
                'user_id' => $userId,
            ];
        }

        return $this->db->insert_batch("{$this->table}_users", $data);
    }

    public function updateMachine(int $id, array $data): bool
    {
        $updateData['branch_id'] = (int)$data['branch_id'];
        $updateData['group_id']  = (int)$data['group_id'];
        $updateData['deviceId']  = $this->encryptString($data['deviceId']);
        $updateData['m_id']      = $this->encryptString($data['m_id']);
        $updateData['t_id']      = $this->encryptString($data['t_id']);

        return (bool)$this->db->update($this->table, $updateData, ['id' => $id]);
    }

    public function check_icici_pos_machine(int $branch_id, int $user_id)
    {
        $this->db->select('m.m_id, m.t_id');
        $this->db->join("{$this->table}_users mu", 'mu.machine_id = m.id AND mu.user_id = ' . $user_id, 'left');
        $this->db->where('m.branch_id', $branch_id);
        $this->db->where('m.status', 1);
        $this->db->where('mu.status', 1);
        $this->db->order_by('m.id', 'desc');
        $query = $this->db->get("{$this->table} m");

        $result = $query->row_array();
        if ($result) {
            $result['mid'] = trim($this->decryptString($result['m_id']));
            $result['tid'] = trim($this->decryptString($result['t_id']));
        }
        return $result;
    }

    public function get_machine_count_by_branch(int $branch_id, int $group_id, int $user_id)
    {
        $this->db->select('m.id');
        $this->db->join("{$this->table}_users mu", 'mu.machine_id = m.id AND mu.user_id = ' . $user_id, 'left');
        $this->db->where('m.branch_id', $branch_id);
        $this->db->where('m.group_id', $group_id);
        $this->db->where('m.status', 1);
        $this->db->where('mu.status', 1);
        $this->db->order_by('m.id', 'desc');
        $query = $this->db->get("{$this->table} m");

        return $query->num_rows();
    }

    public function savePaymentLog(string $transactionId, array $params)
    {
        $this->db->where('requestId', $transactionId);
        $query = $this->db->get("{$this->table}_payment_logs");

        if ($query->num_rows() > 0) {
            $this->db->where('requestId', $transactionId);
            $this->db->update("{$this->table}_payment_logs", $params);
            return $this->db->affected_rows();
        } else {
            $this->db->insert("{$this->table}_payment_logs", $params);
            return $this->db->insert_id();
        }
    }

    private function callApi(string $apiName, array $requestBody, bool $dpop = false)
    {
        $this->loadPemKeys();

        $api = new ICICI();

        $state = [
            'aes_size'           => $this->aesKeySize,
            'api_selected'       => $apiName,
            'base_url'           => ICICI_API_URL,
            'client_private_key' => $this->clientPrivateKey,
            'client_public_key'  => $this->clientPublicKey,
            'vizpay_public_key'  => $this->vizpayPublicKey,
            'source_id'          => ICICI_SOURCE_ID,
            'request_body'       => json_encode($requestBody),
        ];

        if ($dpop) {

            return $api->generateDpop($state);
        } else {

            return $api->sendRequest($state);
        }
    }

    private function parseApiResponse(array $data): array
    {
        if ($data['status'] === false) {
            return [
                'RspCode' => '99',
                'RspDesc' => $data['error'] ?? 'Unknown error',
            ];
        }

        if (
            !$data['result']['success'] ||
            $data['result']['http_code'] != 200 ||
            !empty($data['result']['error'])
        ) {
            return [
                'RspCode' => '99',
                'RspDesc' => $data['result']['error'] ?: 'Unable to communicate with ICICI.',
            ];
        }

        $response = json_decode($data['result']['response_decrypted'], true);

        if (!is_array($response)) {
            return [
                'RspCode' => '99',
                'RspDesc' => 'Invalid response received from ICICI.',
            ];
        }

        return $response;
    }

    public function generateDpop()
    {
        $data = $this->callApi('GenerateToken', [], true);

        return $this->parseApiResponse($data);
    }

    public function generateToken()
    {
        $data = $this->callApi('GenerateToken', [
            'UserName' => ICICI_USERNAME,
            'PassKey'  => ICICI_PASSWORD,
        ]);

        return $this->parseApiResponse($data);
    }

    public function pushTxnV2(string $mid, string $tid, $amount, string $appointment_id)
    {
        $data = $this->callApi('PushTxnV2', [
            'mid'          => $mid,
            'tid'          => $tid,
            'tran_type'    => 0, // 1 CARD, 16 UPI Sale 
            'amount'       => $amount,
            'tip'          => '',
            'bill_no'      => $appointment_id,
            'erp_tran_id'  => strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 12)),
        ]);

        // customLogFile([
        //     'mid'          => $mid,
        //     'tid'          => $tid,
        //     'tran_type'    => 0, // 1 CARD, 16 UPI Sale 
        //     'amount'       => $amount,
        //     'tip'          => '',
        //     'bill_no'      => $appointment_id,
        //     'erp_tran_id'  => strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 12)),
        // ], 'logs/zzz-');

        return $this->parseApiResponse($data);
    }

    // public function pushTxnV2WithToken(string $mid, string $tid, $amount, string $appointment_id)
    // {
    //     // Generate dpop first
    //     $this->generateDpop();

    //     // Generate token first
    //     $token = $this->generateToken();

    //     // pre($token);exit;
    //     if ($token['RspCode'] !== '00') {
    //         return $token; // Return token error directly
    //     }

    //     // Push transaction
    //     return $this->pushTxnV2($mid, $tid, $amount, $appointment_id);
    // }

    public function pushTxnV2WithToken(string $mid, string $tid, $amount, string $appointment_id)
    {
        // First attempt (uses cache)
        $response = $this->pushTxnV2($mid, $tid, $amount, $appointment_id);

        if (!$this->shouldRefreshCredentials($response)) {
            return $response;
        }

        // Clear caches
        $this->delete_cache_icici('icici_ec_private_key_pem.pem');
        $this->delete_cache_icici('icici_token.cache');

        // Fresh DPoP
        // $this->generateDpop();

        // Fresh Token
        $token = $this->generateToken();
        if (($token['RspCode'] ?? '99') !== '00') {
            return $token;
        }

        // Retry once
        return $this->pushTxnV2($mid, $tid, $amount, $appointment_id);
    }

    private function shouldRefreshCredentials(array $response): bool
    {
        $desc = strtolower($response['RspDesc'] ?? '');

        if (($response['RspCode'] ?? '') === '00') {
            return false;
        }

        $keywords = [
            'token',
            'bearer',
            'unauthorized',
            'authorization',
            'expired',
            'invalid token',
            'dpop',
            'proof',
            'jkt'
        ];

        foreach ($keywords as $keyword) {
            if (strpos($desc, $keyword) !== false) {
                return true;
            }
        }

        return false;
    }

    function delete_cache_icici(string $file): bool
    {
        $path = APPPATH . 'cache/' . $file;

        if (file_exists($path)) {
            return unlink($path);
        }

        return true;
    }

    public function getTxnStatusV2(string $mid, string $tid, string $txnId, string $billNo)
    {
        $data = $this->callApi($this->statusApi, [
            "mid"           => $mid,
            "tid"           => $tid,
            "tran_type"     => 0, // 0 all
            "bill_no"       => $billNo,
            "erp_tran_id"   => $txnId,
        ]);

        return $this->parseApiResponse($data);
    }

    public function updatemultiplepaymentorder($payloads, $order_id)
    {
        if (empty($payloads) || !is_array($payloads)) {
            return false;
        }

        foreach ($payloads as $payload) {

            /* DOUBLE JSON FIX */
            if (is_string($payload)) {
                $payload = json_decode($payload, true);
            }

            if (empty($payload['ErpTranId'])) {
                continue;
            }

            $update = ['order_id' => $order_id];

            $this->db->where('requestId', $payload['ErpTranId'])
                ->update("{$this->table}_payment_logs", $update);
        }

        return true;
    }

    public function check_payment_status($requestId, $appointment_id, $payment_type, $patient_type)
    {
        return $this->db->select('requestId ErpTranId, txnId, rrNumber, paymentCardBrand, paymentMode, abstractPaymentStatus, created_at')
            ->where([
                'requestId'      => $requestId,
                'appointment_id' => $appointment_id,
                'payment_type'   => $payment_type,
                'patient_type'   => $patient_type
            ])->get('icici_pos_machine_payment_logs')->row_array();
    }

    public function refreshTxnStatus($branch_id, $user_id, $requestId, $appointment_id)
    {
        $check = $this->check_icici_pos_machine($branch_id, $user_id);
        if (empty($check)) {
            return ['abstractPaymentStatus' => 'FAILED', 'text' => 'Machine Check'];
        }

        try {
            $iciciMid = $check['mid'];
            $iciciTid = $check['tid'];

            $res = $this->getTxnStatusV2($iciciMid, $iciciTid, $requestId, $appointment_id);

            if (!isset($res['RspCode']) && !isset($res['ResponseCode'])) {
                return ['abstractPaymentStatus' => 'FAILED', 'text' => $res];
            }

            $res['ErpTranId'] = $requestId;
            $rspData = $res['RspData'] ?? $res;
            $params = [];

            if ($this->statusApi === 'CheckStatusV2') {

                $tranTypes = [
                    'UNKNOWN', 'SALE', 'VOID', 'REVERSAL', 'REFUND',
                    'PREAUTH', 'AUTHCOMPLETION', 'CASH', 'RKI', 'SETTLEMENT',
                    'ADD_MONEY', 'BALANCE_UPDATE', 'BALANCE_ENQUIRY', 'EMI_SALE',
                    'EMI_VOID', 'OFFLINE_SALE', 'UPI_SALE', 'UPI_SQR',
                    'UPI_DQR_CANCEL', 'BRANDEMI_SALE', 'BRANDEMI_VOID', 'DQR_ON_BILL'
                ];

                $params['txnId']            = $rspData['Tran_Id'] ?? '';
                $params['payment_status']   = $rspData['ResponseDesc'] ?? '';
                $params['rrNumber']         = $rspData['RRN'] ?? '';
                $params['paymentCardBrand'] = '';
                $params['paymentMode']      = $tranTypes[$rspData['tran_type'] ?? 0] ?? '';
            } else {

                $params['amount']            = $rspData['SaleAmt'] ?? 0;
                $params['txnId']             = $rspData['TranId'] ?? '';
                $params['rrNumber']          = $rspData['RRN'] ?? '';
                $params['paymentCardBrand']  = $rspData['CrdType'] ?? '';
                $params['paymentMode']       = $rspData['TranType'] ?? 'UNKNOWN';
                $params['payment_status']    = $rspData['TxnStatus'] ?? '';

                $rspData['Tran_Id']          = $rspData['TranId'] ?? '';
            }

            $params['payload'] = json_encode($res);

            $status = strtolower(trim($params['payment_status']));

            if (
                strpos($status, 'cancel') !== false ||
                strpos($status, 'timeout') !== false ||
                strpos($status, 'declin') !== false ||
                strpos($status, 'fail') !== false ||
				strpos($status, 'another card') !== false ||
				strpos($status, 'reversed') !== false
            ) {
                $params['abstractPaymentStatus'] = $rspData['abstractPaymentStatus'] = 'FAILED';
            } elseif (
                strpos($status, 'approved') !== false ||
                strpos($status, 'complete') !== false ||
                strpos($status, 'success') !== false
            ) {
                $params['abstractPaymentStatus'] = $rspData['abstractPaymentStatus'] = 'SUCCESS';
            } else {
                $code = trim($rspData['ResponseCode'] ?? $res['RspCode'] ?? '');

                // Fallback to ResponseCode
                switch ($code) {
                    case '00':
                        $params['abstractPaymentStatus'] = $rspData['abstractPaymentStatus'] = 'SUCCESS';
                        break;

                    case '01': // Pending
                        $params['abstractPaymentStatus'] = $rspData['abstractPaymentStatus'] = 'PROCESSING';
                        break;
                        
                    case '02': // Failed -- new status Pending -- new status Failed (20-08-2026)
                    case '03': // Cancelled
                    case '05': // Timeout
                        $params['abstractPaymentStatus'] = $rspData['abstractPaymentStatus'] = 'FAILED';
                        break;

                    default:
                        $params['abstractPaymentStatus'] = $rspData['abstractPaymentStatus'] = 'PROCESSING';
                        break;
                }
            }

            // Save payment log
            $this->savePaymentLog($requestId, $params);

            return $rspData;
        } catch (Exception $e) {
            return ['abstractPaymentStatus' => 'FAILED', 'text' => $e->getMessage()];
        }
    }

    /** Multiple Payments */
    public function getDonePayments($id, $type, $status, $extra_status = '', $patient_type = '') // payments not done
    {
        $this->db->select('requestId, billNo, amount, txnId, payload, rrNumber,
            paymentCardBrand, paymentMode, wallet_formdata, appointment_id');
        $this->db->where('appointment_id', $id);
        $this->db->where('payment_type', $type);
        if ($patient_type) {
            $this->db->where('patient_type', $patient_type);
        }
        $this->db->group_start();
        $this->db->where('abstractPaymentStatus', $status);
        if ($extra_status != '') {
            $this->db->or_where('abstractPaymentStatus', $extra_status);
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
        $query = $this->db->get("{$this->table}_payment_logs");

        return $query->result_array();
    }

    public function check_initiated_payment_status($payments, $branch_id)
    {
        foreach ($payments as $val) {

            if (!empty($val['amount']) && ($val['amount'] > 0) && (!empty($val['requestId']))) {
                $this->db->select('id, branch_id, group_id, m_id, t_id, deviceId');
                $this->db->where('branch_id', $branch_id);
                $this->db->where('status', 1);
                $this->db->order_by('id', "DESC");
                $query      = $this->db->get("{$this->table}");
                $result     = $query->row_array();

                if (!empty($result)) {
                    try {
                        $m_id = $this->decryptString($result['m_id']);
                        $t_id = $this->decryptString($result['t_id']);

                        // Generate dpop first
                        // $this->generateDpop();

                        // Generate token first
                        $token = $this->generateToken();

                        if ($token['RspCode'] !== '00') {
                            return $token; // Return token error directly
                        }

                        $jsonResponse = $this->getTxnStatusV2($m_id, $t_id, $val['requestId'], $val['billNo']);

                        $jsonResponse['ErpTranId'] = $val['requestId'];

                        $params = [];

                        if ($this->statusApi === 'CheckStatusV2') {

                            $tranTypes = [
                                'UNKNOWN', 'SALE', 'VOID', 'REVERSAL', 'REFUND',
                                'PREAUTH', 'AUTHCOMPLETION', 'CASH', 'RKI', 'SETTLEMENT',
                                'ADD_MONEY', 'BALANCE_UPDATE', 'BALANCE_ENQUIRY', 'EMI_SALE',
                                'EMI_VOID', 'OFFLINE_SALE', 'UPI_SALE', 'UPI_SQR',
                                'UPI_DQR_CANCEL', 'BRANDEMI_SALE', 'BRANDEMI_VOID', 'DQR_ON_BILL'
                            ];

                            $params['txnId']            = $jsonResponse['Tran_Id'] ?? '';
                            $params['payment_status']   = $jsonResponse['ResponseDesc'] ?? '';
                            $params['rrNumber']         = $jsonResponse['RRN'] ?? '';
                            $params['paymentCardBrand'] = '';
                            $params['paymentMode']      = $tranTypes[$jsonResponse['tran_type'] ?? 0] ?? '';
                        } else {

                            $params['txnId']            = $jsonResponse['RspData']['TranId'] ?? '';
                            $params['payment_status']   = $jsonResponse['RspData']['TxnStatus'] ?? '';
                            $params['rrNumber']         = $jsonResponse['RspData']['RRN'] ?? '';
                            $params['paymentCardBrand'] = $jsonResponse['RspData']['CrdType'] ?? '';
                            $params['paymentMode']      = $jsonResponse['RspData']['TranType'] ?? 'UNKNOWN';

                            $jsonResponse['Tran_Id']    = $jsonResponse['RspData']['TranId'] ?? '';
                        }

                        $params['payload'] = json_encode($jsonResponse);

                        $status = strtolower(trim($params['payment_status'] ?? ''));

                        if (
                            strpos($status, 'cancel') !== false ||
                            strpos($status, 'timeout') !== false ||
                            strpos($status, 'declin') !== false ||
                            strpos($status, 'fail') !== false
                        ) {
                            $params['abstractPaymentStatus'] = 'FAILED';
                        } elseif (
                            strpos($status, 'approved') !== false ||
                            strpos($status, 'complete') !== false ||
                            strpos($status, 'success') !== false
                        ) {
                            $params['abstractPaymentStatus'] = 'SUCCESS';
                        } else {
                            $code = trim($jsonResponse['ResponseCode'] ?? $jsonResponse['RspCode'] ?? '');

                            // Fallback to ResponseCode
                            switch ($code) {
                                case '00':
                                    $params['abstractPaymentStatus'] = 'SUCCESS';
                                    break;

                                case '02': // Failed -- new status Pending -- new status Failed (20-08-2026)
                                case '03': // Cancelled
                                case '05': // Timeout
                                    $params['abstractPaymentStatus'] = 'FAILED';
                                    break;

                                default:
                                    $params['abstractPaymentStatus'] = 'PROCESSING';
                                    break;
                            }
                        }

                        $this->savePaymentLog($val['requestId'], $params);
                    } catch (Exception $e) {
                        continue;
                    }
                }
            }
        }
    }
}
