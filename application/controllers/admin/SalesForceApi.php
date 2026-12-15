<?php
defined('BASEPATH') OR exit('No direct script access allowed');
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
class SalesForceApi extends CI_Controller {
// construct
public function __construct() {
parent::__construct();

$this->load->helper('url'); 
    $this->load->helper('form');
    $this->load->library('session');
    $this->load->library('pagination');
    $this->load->library('Customlib');
    $this->load->model('Configuration_model');
    $this->load->helper(array('cookie', 'url', 'comman_helper'));
    $this->load->database();  
    $this->load->model('Import_model');
    $this->load->model('Appointment_model');
    $this->load->model('Patient_invoices_model');
    $this->load->model('Order_model');
    $this->load->model('Salesforce_to_hiims');
    $this->load->model('Branch_model');
    $this->load->model('Registration_model');
    if(! $this->session->userdata('validated')){
            redirect('admin/login/index');
    }  
}

   public function index(){
        $data['branchs'] = $this->Branch_model->get_all_branch();
        $data['count']  = $this->Salesforce_to_hiims->count_duplicate_null_salesforce_ids();
        
       
        $data['_view'] = 'admin/salesforce_api/registration/index';
        $this->load->view('layouts/admin/body',$data);
    }

    function all_registration_datatable() {
        $branch_id      = $this->session->userdata('login_branch');
        $userGroupID    = $this->session->userdata('group_id');
    
        $columns = [
            0 => "id",
            1 => "branch",
            2 => "registration_id",
            3 => "uhid",
            4 => "customer_name",
            5 => "customer_phone",
            6 => "saleforce_id",
            7 => "api_source",
            8 => "status",
            9 => "created_at",
            10 => "action"
        ];
    
        $all_registrations = $this->Salesforce_to_hiims->get_all_registration_datatable($branch_id, $_REQUEST, $columns);
        $requestData = $_REQUEST;
        $data = array();
        $i = $requestData['start'] + 1;
      
        foreach ($all_registrations['result'] as $value) {
            $i++;
            $repush_btn = '';
            $view = site_url("admin/SalesForceApi/viewRegistration/" . $value['id']);
                if($value['status'] == 'failed'){
                    $repush_btn = '<a href="registration_repush/'.$value['id'].'" class="btn btn-sm btn-danger mr-1" title="Repush Registration" onclick="return confirm(\'Are you sure?\')">Repush</a>';
                }
            $data[] = [
                'id'                => $i,
                'branch'            => $value['branch_name'] ?? '',
                'registration_id'   => $value['registration_id'] ?? '',
                'uhid'              => $value['parent_uhid'] ?? '',
                'customer_name'     => $value['customer_name'] ?? '',
                'customer_phone'    => $value['customer_number'] ?? '',
                'saleforce_id'      => $value['saleforce_id'] ?? '',
                'api_source'        => $value['api_source'] ?? '',
                'status'            => ucfirst($value['status'] ?? ''),
                'created_at'        => date('d-m-Y H:i:s', strtotime($value['created_at'])),
                'action'            => $repush_btn.'<a href="'.$view.'" class="btn btn-sm btn-primary" title="View Registration"><i class="fa fa-eye"></i></a>'
            ];
        }
    
        $json_data = array(
            "draw"            => intval($requestData['draw']),
            "recordsTotal"    => $all_registrations['totalRecord'],
            "recordsFiltered" => $all_registrations['totalRecord'],
            "data"            => $data
        );
    
        echo json_encode($json_data);
    }

    public function prebooking(){
        $data['branchs'] = $this->Branch_model->get_all_branch();
        $data['_view'] = 'admin/salesforce_api/pre_booking/index';
        $this->load->view('layouts/admin/body',$data);
    }

    function all_prebooking_datatable() {
        $branch_id      = $this->session->userdata('login_branch');
        $userGroupID    = $this->session->userdata('group_id');
    
        $columns = [
            0 => "id",
            1 => "branch",
            2 => "booking_id",
            3 => "uhid",
            4 => "customer_name",
            5 => "customer_phone",
            6 => "saleforce_id",
            7 => "api_source",
            8 => "status",
            9 => "created_at",
            10 => "action"
        ];
    
        $all_registrations = $this->Salesforce_to_hiims->get_all_prebooking_datatable($branch_id, $_REQUEST, $columns);
        $requestData = $_REQUEST;
        $data = array();
        $i = $requestData['start'] + 1;
    
        foreach ($all_registrations['result'] as $value) {
             $ee =json_decode($value['payload_data'], true);
            $i++;
            $repush_btn = '';
            $view = site_url("admin/SalesForceApi/viewprebooking/" . $value['id']);
            if($value['status'] == 'failed'){
                $repush_btn = ' <a href="#" class="btn btn-sm btn-danger" title="Repush PrebookingS" onclick="return confirm(\'Are you sure?\')">Repush</a>';
            }
            $data[] = [
                'id'                => $i,
                'branch'            => $value['branch_name'] ?? '',
                'booking_id'        => $value['booking_id'] ?? '',
                'uhid'              => $value['parent_uhid'] ?? '',
                // 'customer_name'     => $value['customer_name'] ?? '',
                // 'customer_phone'    => $value['customer_number'] ?? '',
                'customer_name'     => $ee['patient'] ?? '',
                'customer_phone'    => $ee['contact_number'] ?? '',
                'saleforce_id'      => $value['saleforce_id'] ?? '',
                'api_source'        => $value['api_source'] ?? '',
                'status'            => ucfirst($value['status'] ?? ''),
                'created_at'        => date('d-m-Y H:i:s', strtotime($value['created_at'])),
                'action'            => $repush_btn.' <a href="'.$view.'" class="btn btn-sm btn-primary" title="View Prebooking"><i class="fa fa-eye"></i></a>'
            ];
        }
    
        $json_data = array(
            "draw"            => intval($requestData['draw']),
            "recordsTotal"    => $all_registrations['totalRecord'],
            "recordsFiltered" => $all_registrations['totalRecord'],
            "data"            => $data
        );
    
        echo json_encode($json_data);
    }
    
    public function order(){
        $data['branchs'] = $this->Branch_model->get_all_branch();
        $data['_view'] = 'admin/salesforce_api/order/index';
        $this->load->view('layouts/admin/body',$data);
    }
    function all_order_datatable() {
        $branch_id      = $this->session->userdata('login_branch');
        $userGroupID    = $this->session->userdata('group_id');

       
        $columns = [
            0 => "id",
            1 => "branch",
            2 => "order_id",
            3 => "uhid",
            4 => "customer_name",
            5 => "customer_phone",
            6 => "saleforce_id",
            7 => "api_source",
            8 => "order_type",
            9 => "status",
            10 => "ks_status",
            11 => "created_at",
            12 => "action"
        ];
        $all_orders = $this->Salesforce_to_hiims->get_all_order_datatable($branch_id, $_REQUEST, $columns);
        //pre($all_orders);die;

        $requestData = $_REQUEST;
        $data = array();
        $i = $requestData['start'] + 1;
        foreach ($all_orders['result'] as $value) {
            $i++;
            $repush_btn = '';
            $view = site_url("admin/SalesForceApi/viewOrderlogs/" . $value['id']);
            if($value['status'] == 'failed'){
                $repush_btn = ' <a href="order_repush/'.$value['id'].'" class="btn btn-sm btn-danger" title="Order Repush" onclick="return confirm(\'Are you sure?\')">Repush</a>';
            }
            $base_url = base_url();
            $order_id = '<a href="' . $base_url . 'admin/orders/details/' . $value['order_id'] . '" target="_blank">' . $value['order_id'] . '</a>';

            $payload  = json_decode($value['payload_data'],true);
            $branch_name = '';
            if($payload['branch_id'] == 270){
                $branch_name = 'Saleforce';
            }
            $data[] = [
                'id'                => $i,
                'branch'            => $value['branch_name'] ?? $branch_name,
                'order_id'          => $order_id ?? '',
                'uhid'              => $value['uhid'] ?? '',
                'customer_name'     => $value['customer_name'] ?? $payload['customer_name'],
                'customer_phone'    => $value['order_contact_no'] ? $value['order_contact_no'] :  $payload['contact_no'],
                'saleforce_id'      => $value['saleforce_order_id'] ?? '',
                'api_source'        => $value['source'] ?? '',
                'order_type'        => $value['order_type'] ?? '',
                'status'            => ucfirst($value['status'] ?? ''),
                'ks_status'         => ucfirst($value['message'] ?? ''),
                'created_at'        => date('d-m-Y H:i:s', strtotime($value['created_at'])),
                'action'            => $repush_btn.' <a href="'.$view.'" class="btn btn-sm btn-primary" title="View Order"><i class="fa fa-eye"></i></a>'
            ];
        }
        $json_data = array(
            "draw"            => intval($requestData['draw']),
            "recordsTotal"    => $all_orders['totalRecord'],
            "recordsFiltered" => $all_orders['totalRecord'],
            "data"            => $data
        );
        echo json_encode($json_data);
    }
    public function apilog(){
        $data['end_point'] = $this->Salesforce_to_hiims->get_all_endpoint();
        $data['_view'] = 'admin/salesforce_api/api_log/index';
        $this->load->view('layouts/admin/body',$data);
    }
    function all_apilog_datatable() {
        // ini_set('max_execution_time', 0);
		// ini_set('memory_limit', '-1');
        $columns = [
            0 => "id",
            1 => "end_point",
            2 => "api_source",
            3 => "api_status_code",
            4 => "status",
            5 => "created_at",
            6 => "action"
        ];
        $all_logs = $this->Salesforce_to_hiims->get_all_api_log_datatable($_REQUEST, $columns);
        $requestData = $_REQUEST;
        $data = array();
        $i = $requestData['start'] + 1;
        foreach ($all_logs['result'] as $value) {
            $i++;
            $repush_btn = '';
            $view = site_url("admin/SalesForceApi/view/" . $value['id']);
            $data[] = [
                'id'                => $i,
                'end_point'         => $value['end_point'] ?? '',
                'api_source'        => $value['source'] ?? '',
                'api_status_code'   => $value['error_code'] ?? '',
                'status'            => ucfirst($value['status'] ?? ''),
                'created_at'        => date('d-m-Y H:i:s', strtotime($value['createdAt'])),
               'action' => '<a href="' . $view . '" class="btn btn-sm btn-primary" title="View Order"><i class="fa fa-eye"></i></a>'
            ];
        }
        $json_data = array(
            "draw"            => intval($requestData['draw']),
            "recordsTotal"    => $all_logs['totalRecord'],
            "recordsFiltered" => $all_logs['totalRecord'],
            "data"            => $data
        );
        echo json_encode($json_data);
    }

    function registration_repush($id){
        $tokenResult = $this->Salesforce_to_hiims->get_latest_token();
        $token= $tokenResult['access_token'];
		$apiUrl= $tokenResult['instance_url']."/services/data/v62.0/sobjects/Account"; 
        if(!empty($token)) {
          $method= "POST";
          $getRegistration = $this->Salesforce_to_hiims->get_registration_data($id);
          $payloadData=json_decode($getRegistration['payload_data']);
          $response = SaleForceApiRequest($payloadData, $token, $apiUrl, $method);
          if($response['http_code'] == 200 || $response['http_code'] == 201) {
            $data = json_decode($response['body'], true);
            $dataarr = [
                'saleforce_id'    => $data['id'],
                'message' => 'Account created successfully',
                'status' => 'success',
            ];
            $this->Salesforce_to_hiims->update_saleforce_registration($id,$dataarr);
            $regParams=[
                'saleforce_registrationid' => $data['id'],
                'saleforce_crone' => 'yes'
            ];
            $this->Registration_model->update_registration($getRegistration['registration_id'],$regParams);
            $ip_address =  $this->input->ip_address();
            $logData = [
                'post_id' => $id,
                'end_point' => 'create_account',
                'pay_load'  => json_encode($payloadData),
                'response'  => $response['body'],
                'ip_address'=> $ip_address,
                'source'    => 'H2S',
                'status'    => 'success',
                'error_code'=> $response['http_code']
            ];
            checkSfApiLogs($logData);
            $this->session->set_flashdata('success', 'Account created successfully .');
            redirect('admin/SalesForceApi/index');
            exit();
          }else{
            $ip_address =  $this->input->ip_address();
            $logData = [
                'post_id' => $id,
                'end_point' => 'create_account',
                'pay_load'  => json_encode($payloadData),
                'response'  => $response['body'],
                'ip_address'=> $ip_address,
                'source'    => 'H2S',
                'status'    => 'failed',
                'error_code'=> $response['http_code']
            ];
            checkSfApiLogs($logData);
            $this->session->set_flashdata('success', 'Registration failed! Kindly repush.');
            redirect('admin/SalesForceApi/index');
            exit();
        }

        }else{
        echo "No Token Found";
        }

    }


    function order_repush($id){
        $tokenResult = $this->Salesforce_to_hiims->get_latest_token();
        $token= $tokenResult['access_token'];
		$apiUrl= $tokenResult['instance_url']."/services/apexrest/createorder"; 
        if(!empty($token)) {
          $method= "POST";
          $getOrder = $this->Salesforce_to_hiims->get_order_data($id);
          if($getOrder){
          $payloadData=json_decode($getOrder['payload_data']);
          $response = SaleForceApiRequest($payloadData, $token, $apiUrl, $method);
          if($response['http_code'] == 200 || $response['http_code'] == 201) {
            $data = json_decode($response['body'], true);
            $dataarr = [
                'saleforce_order_id'    => $data['orderId'],
                'message' => 'Order created successfully',
                'status' => 'success',
            ];
            
            $this->Salesforce_to_hiims->update_saleforce_order($id,$dataarr);
            $ordParams=['sf_order_id' => $data['orderId'],'saleforce_crone'=>'yes'];
            $this->Order_model->update_order($getOrder['order_id'],$ordParams);
            $ip_address =  $this->input->ip_address();
            $logData = [
                'post_id' => $id,
                'end_point' => 'create_order',
                'pay_load'  => json_encode($payloadData),
                'response'  => $response['body'],
                'ip_address'=> $ip_address,
                'source'    => 'H2S',
                'status'    => 'success',
                'error_code'=> $response['http_code']
            ];
            checkSfApiLogs($logData);
            $this->session->set_flashdata('success', 'Order pushed successfully .');
            redirect('admin/SalesForceApi/order');
          }else{
            $dataarr = [
                'saleforce_order_id'    => $data['orderId'],
                'message' => $response['body'],
                'status' => 'failed',
            ];
            
            $this->Salesforce_to_hiims->update_saleforce_order($id,$dataarr);
            $ip_address =  $this->input->ip_address();
            $logData = [
                'post_id' => $id,
                'end_point' => 'create_order',
                'pay_load'  => json_encode($payloadData),
                'response'  => $response['body'],
                'ip_address'=> $ip_address,
                'source'    => 'H2S',
                'status'    => 'failed',
                'error_code'=> $response['http_code']
            ];
            checkSfApiLogs($logData);
            $this->session->set_flashdata('error', 'Order push failed! Kindly repush.');
            redirect('admin/SalesForceApi/order');
         }
        }else{
         echo "No Order Found";
        }

        }else{
        echo "No Token Found";
        }

    }

    public function view($id)
    {
        $data['log'] = $this->Salesforce_to_hiims->get_all_logs_by_id($id);
        $data['_view']      = 'admin/salesforce_api/api_log/view';
        $this->load->view('layouts/admin/body',$data);

    }

    public function viewRegistration($id){
        $data['log'] = $this->Salesforce_to_hiims->get_all_registration_by_id($id);
        $data['_view']      = 'admin/salesforce_api/registration/viewRegistration';
        $this->load->view('layouts/admin/body',$data);

    }
    public function viewPrebooking($id){
       
        $data['log'] = $this->Salesforce_to_hiims->get_all_prebooking_by_id($id);
       // pre($data['log']); die;
        $data['_view']      = 'admin/salesforce_api/pre_booking/viewprebooking';
        $this->load->view('layouts/admin/body',$data);

    }
    public function viewOrderlogs($id){
       
        $data['log'] = $this->Salesforce_to_hiims->get_all_order_by_id($id);
       // pre($data['log']); die;
        $data['_view']      = 'admin/salesforce_api/order/viewOrder';
        $this->load->view('layouts/admin/body',$data);

    }
    
    //     public function delete() {
    //     $this->load->database();
    //     $sql = "
    //         DELETE FROM saleforce_registration_list
    //         WHERE id IN (
    //             SELECT id FROM (
    //                 SELECT id
    //                 FROM saleforce_registration_list
    //                 WHERE parent_uhid IN (
    //                     SELECT parent_uhid
    //                     FROM saleforce_registration_list
    //                     WHERE saleforce_id IS NULL
    //                     GROUP BY parent_uhid
    //                     HAVING COUNT(*) > 1
    //                 )
    //                 AND saleforce_id IS NULL
    //             ) AS temp
    //         )
    //     ";
    
    
    //   $delete =  $this->db->query($sql);

    //   if ($delete) {
    //         redirect('admin/SalesForceApi/index');
    //     } 
       
    // }
    

     public function order_registration_update(){
        
        $data['registrations'] = $this->Salesforce_to_hiims->get_failed_registration_on_salesforce();
        $data['_view']      = 'admin/salesforce_api/order_registration_update/index';
        $this->load->view('layouts/admin/body',$data);

    }

    public function get_registration_detail(){
        $registration_id = $this->input->post('registration_id');
        $detail          = $this->Salesforce_to_hiims->get_registration_detail($registration_id);
         $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode([
            'status' => true,
            'data' => $detail
        ]));

    }

    public function apply_area_id(){
        $registration_id = $this->input->post('registration_id');
        $area_id         = $this->input->post('area_id');
        $detail          = $this->Salesforce_to_hiims->get_registration_detail($registration_id);
        $check_reg       = $this->Registration_model->get_patient_registration($registration_id);
        if ($check_reg['id'] == $registration_id) {
		    $result = $this->Salesforce_to_hiims->update_registration_order($detail, $area_id);
            $response = [
                'status' => true,
                'message' => 'Area ID applied successfully.',
                'data' => $result
            ];
        } else {
            $response = [
                'status' => false,
                'message' => 'Invalid registration ID.'
            ];
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));

    }
    
    
}

