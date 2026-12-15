<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Payu_whatsapp_qr_payment_model extends CI_Model
{
    protected $table = 'payu_whatsapp_qr_payment';

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Save WhatsApp QR payment log
     * @param array $data
     * @return int|bool
     */
    public function save_qr_whatsapp_log($data = array())
    {
        if (empty($data) || empty($data['transaction_id'])) {
            return false;
        }

        // Prevent duplicate transaction_id
        $query = $this->db
            ->select('id')
            ->from($this->table)
            ->where('transaction_id', $data['transaction_id'])
            ->limit(1)
            ->get();

        if ($query->num_rows() > 0) {
            return $query->row()->id;
        }

        if (!isset($data['created_at'])) {
            $data['created_at'] = date('Y-m-d H:i:s');
        }

        $this->db->insert($this->table, $data);

        return $this->db->insert_id();
    }

    /**
     * Update payment status by transaction id
     */
    public function update_status($transaction_id, $status, $payu_response = null)
    {
        $update = array(
            'status'     => $status,
            'updated_at' => date('Y-m-d H:i:s')
        );

        if ($payu_response !== null) {
            $update['payu_response'] = $payu_response;
        }

        return $this->db
            ->where('transaction_id', $transaction_id)
            ->update($this->table, $update);
    }

    /**
     * Get all pending QR payments by UHID
     */
     public function get_pending_by_uhid($uhid, $reference_type, $reference_id)
    {
        $todayStart = date('Y-m-d 00:00:00');
        $todayEnd   = date('Y-m-d 23:59:59');
        return $this->db
            ->from($this->table)
            ->where('uhid', $uhid)
            ->where('reference_type', $reference_type)
            ->where('reference_id', $reference_id)
            ->where_in('status', array('SENT', 'PENDING'))
              ->where('created_at >=', $todayStart)
            ->where('created_at <=', $todayEnd)
           // ->where('DATE(created_at) <=', date('Y-m-d'), FALSE)
            ->order_by('created_at', 'ASC')
            ->get()
            ->result_array();
    }

    /**
     * Ignore other QR payments after success
     */
    public function ignore_other_transactions($uhid, $success_transaction_id)
    {
        return $this->db
            ->where('uhid', $uhid)
            ->where('transaction_id !=', $success_transaction_id)
            ->where_in('status', array('SENT', 'PENDING'))
            ->update($this->table, array(
                'status'     => 'IGNORED',
                'updated_at' => date('Y-m-d H:i:s')
            ));
    }
    public function get_active_qr_codes($uhid, $payment_type, $reference_id = null)
    {
        $this->db->select('transaction_id, qr_image');
        $this->db->where('uhid', $uhid);
        $this->db->where('payment_type', $payment_type);
        $this->db->where('status', 'SENT'); // Only get active ones
        
        if (!empty($reference_id)) {
            $this->db->where('reference_id', $reference_id);
        }
        
        $query = $this->db->get('payu_whatsapp_qr_payment');
        return $query->result_array();
    }
    public function deactivate_previous_qr_codes($uhid, $payment_type, $reference_id = null)
    {
        $this->db->where('uhid', $uhid);
        $this->db->where('payment_type', $payment_type);
        $this->db->where('status', 'SENT'); // Only deactivate pending ones
        
        // Optional: Also match reference_id if provided
        if (!empty($reference_id)) {
            $this->db->where('reference_id', $reference_id);
        }
        
        $data = [
            'status' => 'DEACTIVATED',
            'deactivated_at' => date('Y-m-d H:i:s'),
            'deactivation_reason' => 'New QR code generated'
        ];
        
        return $this->db->update('payu_whatsapp_qr_payment', $data); // Update table name as needed
    }

    /** Multiple Payments */
    public function getDonePayments($reference_id, $reference_type, $status, $extra_status = '') {
        
        $this->db->select('transaction_id, payment_status, payu_payload, amount, wallet_formdata');
        $this->db->where('reference_id', $reference_id);
        $this->db->where('reference_type', $reference_type);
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
        $query = $this->db->get('invoice_payu_payment_logs');
        
        return $query->result_array();
    }

    public function checkPayUPendingStatus($payments)
    {
        foreach($payments as $payment){

            if(empty($payment['transaction_id'])){
                continue;
            }

            $status =
                $this->verifyPayUPayment(
                    $payment['transaction_id']
                );

            if(empty($status)){
                continue;
            }

            $update=[];

            $update['payu_payload']=
                json_encode(
                    $status['payload']
                );

            $update['payment_status']=
                strtolower(
                    $status[
                        'payment_status'
                    ]
                );

            $update['updated_at']=
                date('Y-m-d H:i:s');

            $this->db
                ->where(
                    'transaction_id',
                    $payment['transaction_id']
                )
                ->update(
                    'invoice_payu_payment_logs',
                    $update
                );
        }
    }

    private function verifyPayUPayment($txnid)
    {
        $key  = 'GkvTXccH';
        $salt = 'BsaYwV1QIT';

        $command = 'verify_payment';

        $hash_string =
            $key.'|'.$command.'|'.$txnid.'|'.$salt;

        $hash = strtolower(
            hash(
                'sha512',
                $hash_string
            )
        );

        $postData = http_build_query([
            'key'     => $key,
            'command' => $command,
            'hash'    => $hash,
            'var1'    => $txnid
        ]);

        $ch = curl_init(
            'https://info.payu.in/merchant/postservice.php?form=2'
        );

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $postData,
            CURLOPT_HTTPHEADER     => [
                'Content-Type: application/x-www-form-urlencoded'
            ],
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_TIMEOUT        => 30,
            CURLOPT_FOLLOWLOCATION => false
        ]);

        $response  = curl_exec($ch);
        $httpCode  = curl_getinfo(
            $ch,
            CURLINFO_HTTP_CODE
        );
        $curlError = curl_error($ch);

        curl_close($ch);

        /*
        ------------------------
        CURL / Empty response
        ------------------------
        */

        if(
            $response === false
            || empty($response)
        ){
            return [
                'payment_status' => 'PENDING',
                'payload' => [
                    'curl_error'=>$curlError,
                    'http_code'=>$httpCode
                ]
            ];
        }

        /*
        ------------------------
        Decode JSON
        ------------------------
        */

        $payuResponse =
            json_decode($response,true);

        if(
            json_last_error()
            !== JSON_ERROR_NONE
        ){
            return [
                'payment_status'=>'PENDING',
                'payload'=>$response
            ];
        }

        /*
        ------------------------
        Default
        ------------------------
        */

        $paymentStatus='PENDING';

        /*
        ------------------------
        Success Response
        ------------------------
        */

        if(
            !empty($payuResponse['status'])
            &&
            $payuResponse['status']==1
        ){

            if(
                !empty(
                    $payuResponse[
                        'transaction_details'
                    ]
                )
            ){

                $txnDetails =
                    $payuResponse[
                        'transaction_details'
                    ];

                $transactionDetails=null;

                /*
                Handle both formats
                */

                if(
                    isset(
                        $txnDetails['txnid']
                    )
                ){
                    $transactionDetails=
                        $txnDetails;
                }
                elseif(
                    isset(
                        $txnDetails[$txnid]
                    )
                ){
                    $transactionDetails=
                        $txnDetails[$txnid];
                }

                if(
                    !empty(
                        $transactionDetails['status']
                    )
                ){

                    $status =
                        strtolower(
                            $transactionDetails[
                                'status'
                            ]
                        );

                    if(
                        $status=='success'
                    ){
                        $paymentStatus=
                            'SUCCESS';
                    }
                    elseif(
                        in_array(
                            $status,
                            ['failure','failed']
                        )
                    ){
                        $paymentStatus=
                            'FAILED';
                    }
                    elseif(
                        $status=='pending'
                    ){
                        $paymentStatus=
                            'PENDING';
                    }
                    else{
                        $paymentStatus=
                            strtoupper(
                                $status
                            );
                    }
                }
            }
        }
        elseif(
            !empty($payuResponse['status'])
            &&
            $payuResponse['status']==0
        ){
            $paymentStatus='NOT_FOUND';
        }

        return [
            'payment_status'=>$paymentStatus,
            'payload'=>$payuResponse
        ];
    }
}
