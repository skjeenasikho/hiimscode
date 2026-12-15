<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);
class Netsuiteapi extends CI_Controller{

    function __construct(){
        parent::__construct();
        $this->load->library('NetsuiteService');
    }

    function v1(){
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);
        $response = $this->netsuiteservice->customerCreation($data, 'hiims-registration');
        pre($response);die;
    }

    function v2(){
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);
        customLogFile($data, 'logs/netsuite-');
        $script   = 1401;
        $response = $this->netsuiteservice->customerCreation($data);
        $insert   = [
            'uhid'   => $data['uhid'], 'script' => $script,
            'request' => $data, 'response' => $response,
            'status'  => $response['response']['status']??'NULL'
        ];
        customLogFile($insert, 'logs/netsuite-');
        pre($response);
        // $insertId = $this->CI->db->insert($this->table, $insert);
        // return $insertId;
    }

    

}