<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class SalesForceToken extends CI_Controller {
// construct
public function __construct() {
parent::__construct();

$this->load->helper('url'); 
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library('Customlib');
		//$this->load->library('curl');
		$this->load->helper(array('cookie', 'url')); 
		$this->load->database();  
		$this->load->model('Import_model');
		$this->load->model('Appointment_model');
		$this->load->model('Patient_invoices_model');
		$this->load->model('Kansoft_api_model');
		$this->load->model('Order_model');
		$this->load->model('Salesforce_to_hiims');
            
}

public function inserttoken() {
    $tokenData = $this->Salesforce_to_hiims->get_latest_token();
   
    $response = salesforcetokencheck($tokenData['client_id'], $tokenData['client_secret'],$tokenData['username'], $tokenData['password'] );
   
    $responseData = json_decode($response, true);
    if (isset($responseData['access_token']) && !empty($responseData['access_token'])) {
        $tokenData = [
            'access_token' => $responseData['access_token'],
            'instance_url' => $responseData['instance_url'] ?? null,
            'issued_at'    => $responseData['issued_at'] ?? null,
            'signature'    => $responseData['signature'] ?? null,
            'response_id'  => $responseData['id'] ?? null,
            'token_type'   => $responseData['token_type'] ?? null,
        ];
       $result =  $this->Salesforce_to_hiims->save($tokenData);
    } else {
        echo "<pre> Failed to get token. Response data:\n";
        print_r($responseData);
        echo "</pre>";
    }
}




public function sendresponsetosalesforce(){
    $headers = $this->input->request_headers();
    $tokenData = $this->Salesforce_to_hiims->get_latest_token();

}





}


