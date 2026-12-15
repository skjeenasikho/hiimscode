<?php

class Invoice_payu_payment_logs_model extends CI_Model
{
    protected $table = 'invoice_payu_payment_logs';
    function __construct(){
            parent::__construct();
        }

    public function attach_order_id($uhid, $p_id, $p_type, $orderId)
    {
        $data = array(
            'order_id' => $orderId
        );
        $this->db->where('uhid', $uhid);
        $this->db->where('reference_id', $p_id);
        $this->db->where('reference_type', $p_type);
        $this->db->where('payment_status', 'success');
        $this->db->group_start();
        $this->db->where('order_id IS NULL', '', false);
        $this->db->or_where('order_id', '');
        $this->db->group_end();
        $this->db->where('DATE(created_at) = CURDATE()', null, false);
        //$this->db->where('created_at >=', date('Y-m-d 00:00:00'));
        //$this->db->where('created_at <=', date('Y-m-d 23:59:59'));

        /** Removed for split payment */
        // $this->db->order_by('id', 'DESC');
        // $this->db->limit(1);

        return $this->db->update($this->table, $data);
    }    
    public function attach_order_id_old($uhid, $p_id, $p_type, $orderId)
    {
        $data = array(
            'order_id' => $orderId
        );
        $this->db->where('uhid', $uhid);
        $this->db->where('reference_id', $p_id);
        $this->db->where('reference_type', $p_type);
        $this->db->where('payment_status', 'success');
        $this->db->where('order_id IS NULL', null, false);
        $this->db->order_by('id', 'DESC');
        $this->db->limit(1);

        return $this->db->update($this->table, $data);
    }

    public function attach_wallet_id($transaction_id, $uhid, $p_id, $p_type, $orderId)
    {
        $data = array(
            'order_id' => $orderId
        );
        $this->db->where('transaction_id', $transaction_id);
        $this->db->where('uhid', $uhid);
        $this->db->where('reference_id', $p_id);
        $this->db->where('reference_type', $p_type);
        $this->db->where('payment_status', 'success');
        $this->db->where('order_id IS NULL', null, false);
        $this->db->order_by('id', 'DESC');
        $this->db->limit(1);

        return $this->db->update($this->table, $data);
    }
}
