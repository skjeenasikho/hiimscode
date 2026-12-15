<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require APPPATH . '/libraries/REST_Controller.php';

class V2 extends REST_Controller
{
	
    public function __construct($config = "rest")
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE");
        header("Access-Control-Allow-Headers: Content-Type, Content-Length, Accept-Encoding,Authorization");
	    
        parent::__construct();
        $this->load->database();
        $this->load->library('form_validation');
        $this->load->helper(['comman_helper', 'url']);
        $this->load->model('Doctor_model'); 
        $this->load->model('Medicine_model');
        $this->load->model('Warehouse_model');
        $this->load->model('Order_model');
        $this->load->model('Patient_invoices_model');
        
        //$this->load->model('Kansoft_api_model');
        $this->load->model('Logs_model');
        $this->load->model('Branch_model');
        }
    

	public function product_recent_orders_get()
	{
		try {
		    
          	$staticToken = 'ac188d6806d44558b6d537627bc7893d';
            $headers = $this->input->request_headers();
			$companyName = $headers['companyName'];
			if(empty($companyName)){
                $companyName = $headers['Companyname'];
            }
            $headers['Authorization'] = 'Bearer ac188d6806d44558b6d537627bc7893d';
            $token = '';
            if (isset($headers['Authorization'])) {
                $authParts = explode(' ', $headers['Authorization']);
                if (count($authParts) == 2 && strtolower($authParts[0]) === 'bearer') {
                    $token = trim($authParts[1]);
                }
            }
          
            if ($token !== $staticToken) {
                $this->output
                    ->set_content_type('application/json')
                    ->set_status_header(401)
                    ->set_output(json_encode(['error' => 'Unauthorized Token']));
                return;
            }
			
			// Load model
			$this->load->model('Order_model');
            $this->load->model('Branch_model');
            // ✅ Get all branches
           
            $startDate = '2025-11-01 00:00:00';
            $endDate = date('Y-m-d H:i:s'); // now
            if(isset($companyName) && !empty($companyName)){
             $branches = $this->Branch_model->get_all_branch_tally($companyName);    
               $companyTransactions = [];
  
                if (!empty($branches)) {
                    foreach ($branches as $branch) {
                        $branchId    = $branch['id'];
                        $companyName = $branch['company_name'];

                        // ✅ Get branch-wise product orders
                        $orders = $this->Order_model->get_product_orders_by_time_range($startDate, $endDate, $branchId);

                        // ✅ Only include branches that have transactions
                        if (!empty($orders)) {
                            $companyTransactions[] = [
                            //    'companyName'  => $companyName,
                                'Transactions' => $orders
                            ];
                        }
                    }
                }

                // ✅ Final Response
                if (!empty($companyTransactions)) {
                    $response = [
                        'status'  => true,
                        'message' => 'Product Orders list from hiims'
                    ];
                    if (count($companyTransactions) === 1) {
                        $response = array_merge($response, $companyTransactions[0]);
                    } else {
                        // If multiple branches, keep only the first (or handle as needed)
                        // e.g., you can merge all, or return specific one
                        $response = array_merge($response, $companyTransactions[0]);
                    }
                    $this->response($response, REST_Controller::HTTP_OK);
                } else {
                    $this->response([
                        'status'       => false,
                        'message'      => 'No pending product orders found in hiims',
                        'Transactions' => []
                    ], REST_Controller::HTTP_OK);
                }

            

        }else{
               $orders = $this->Order_model->get_product_orders_by_time_range($startDate, $endDate);
                if (!empty($orders)){
                    $this->response([
                        'status'       => true,
                        'message'      => 'Product Orders list from hiims',
                        'Transactions' => $orders
                    ], REST_Controller::HTTP_OK);
                } else {
                    $this->response([
                        'status'       => false,
                        'message'      => 'No pending product orders found in hiims',
                        'Transactions' => []
                    ], REST_Controller::HTTP_OK);
                }
             
        }
        } catch (Exception $e) {
                $this->response([
                    'status'  => false,
                    'message' => $e->getMessage()
                ], $e->getCode() > 0 ? $e->getCode() : REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
            }

	}
	public function service_recent_orders_get()
	{
		try {
			
			$staticToken = 'ac188d6806d44558b6d537627bc7893d';
			
            $headers = $this->input->request_headers();
            $headers['Authorization'] = 'Bearer ac188d6806d44558b6d537627bc7893d';
			$companyName = $headers['companyName'];
			if(empty($companyName)){
                $companyName = $headers['Companyname'];
            }
            $token = '';
            if (isset($headers['Authorization'])) {
                $authParts = explode(' ', $headers['Authorization']);
                if (count($authParts) == 2 && strtolower($authParts[0]) === 'bearer') {
                    $token = trim($authParts[1]);
                }
            }
          
            if ($token !== $staticToken) {
                $this->output
                    ->set_content_type('application/json')
                    ->set_status_header(401)
                    ->set_output(json_encode(['error' => 'Unauthorized Token']));
                return;
            }
			
			// Load model
			$this->load->model('Order_model');
            $this->load->model('Branch_model');
            $startDate = '2025-11-01 00:00:00';
            $endDate = date('Y-m-d H:i:s'); // now
            // ✅ Get all branches
            //$branches = $this->Branch_model->get_all_branch_tally();
            if(isset($companyName) && !empty($companyName)){
            $branches = $this->Branch_model->get_all_branch_tally($companyName);

			
            
            
            $companyTransactions = [];
  
                if (!empty($branches)) {
                    foreach ($branches as $branch) {
                        $branchId    = $branch['id'];
                        $companyName = $branch['company_name'];

                        // ✅ Get branch-wise product orders
                        $orders = $this->Order_model->get_service_orders_by_time_range($startDate, $endDate, $branchId);

                        // ✅ Only include branches that have transactions
                        if (!empty($orders)) {
                            $companyTransactions[] = [
                               // 'companyName'  => $companyName,
                                'Transactions' => $orders
                            ];
                        }
                    }
                }

                // ✅ Final Response
                if (!empty($companyTransactions)) {
                    $response = [
                        'status'  => true,
                        'message' => 'Service Orders from Hiims'
                    ];
                    if (count($companyTransactions) === 1) {
                        $response = array_merge($response, $companyTransactions[0]);
                    } else {
                        // If multiple branches, keep only the first (or handle as needed)
                        // e.g., you can merge all, or return specific one
                        $response = array_merge($response, $companyTransactions[0]);
                    }
                    $this->response($response, REST_Controller::HTTP_OK);
                } else {
                    $this->response([
                        'status'       => false,
                        'message'      => 'No service orders found',
                        'Transactions' => []
                    ], REST_Controller::HTTP_OK);
                }

           
        }else{
             $orders = $this->Order_model->get_service_orders_by_time_range($startDate, $endDate);
             if (!empty($orders)) {
				$this->response([
					'status'       => true,
					'message'      => 'Service Orders from Hiims',
					'Transactions' => $orders
				], REST_Controller::HTTP_OK);
			} else {
				$this->response([
					'status'       => false,
					'message'      => 'No service orders found',
					'Transactions' => []
				], REST_Controller::HTTP_OK);
			}
		
        }
         
        } catch (Exception $e) {
			$this->response([
				'status'  => false,
				'message' => $e->getMessage()
			], $e->getCode() > 0 ? $e->getCode() : REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
		}    
	}
	public function tally_orders_reponse_post()
     {
      try {
         $staticToken = 'ac188d6806d44558b6d537627bc7893d';
         $headers = $this->input->request_headers();
         $token = '';
         if (isset($headers['Authorization'])) {
            $authParts = explode(' ', $headers['Authorization']);
            if (count($authParts) == 2 && strtolower($authParts[0]) === 'bearer') {
                $token = trim($authParts[1]);
            }
         }
         if ($token !== $staticToken) {
            return $this->output
                ->set_content_type('application/json')
                ->set_status_header(401)
                ->set_output(json_encode(['error' => 'Unauthorized Token']));
         }
         // Decode POST body
         $responseData = json_decode(file_get_contents('php://input'), true);
        if (!empty($responseData)) {
            // Save response in DB (optional)
            foreach($responseData['InvoiceResponseData'] as $data){
                $orderID=$data['InvoiceNo'];
                $orderDate = $data['InvoiceDate'];
                $TallyInvoiceId=$data['TallyInvoiceId'];
                $countOrder = $this->db->where(['order_id'=> $orderID, 'tally_invoice_id' => $TallyInvoiceId])->count_all_results('tally_order_response');
                if($countOrder==0){
                  $params=array('order_id'=>$orderID,'tally_invoice_id'=>$TallyInvoiceId,'invoice_date'=>$orderDate,'response'=>json_encode($data));
                  $this->db->insert('tally_order_response',$params);
                }
            }
            
            // Send API response
            $this->response([
                'status'       => true,
                'message'      => 'Tally response received successfully',
                'data'         => $responseData
            ], REST_Controller::HTTP_OK);

        } else {
            $this->response([
                'status'       => false,
                'message'      => 'No response data received from Tally',
                'data'         => []
            ], REST_Controller::HTTP_OK);
        }
    } catch (Exception $e) {
        $this->response([
            'status'  => false,
            'message' => $e->getMessage()
        ], $e->getCode() > 0 ? $e->getCode() : REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
    }
}

   public function hiims_orders_cancel_get()
     {
      try {
         $staticToken = 'ac188d6806d44558b6d537627bc7893d';
         $headers = $this->input->request_headers();
         $token = '';
         if (isset($headers['Authorization'])) {
            $authParts = explode(' ', $headers['Authorization']);
            if (count($authParts) == 2 && strtolower($authParts[0]) === 'bearer') {
                $token = trim($authParts[1]);
            }
         }
         if ($token !== $staticToken) {
            return $this->output
                ->set_content_type('application/json')
                ->set_status_header(401)
                ->set_output(json_encode(['error' => 'Unauthorized Token']));
         }
         // Decode POST body
         $date='2025-11-01';
         //$response = $this->db->select('id, delivery_status as status')->where('DATE(created_at)', $date)->where('response_id IS NOT NULL', null, false)->where_in('delivery_status', ['cancelled', 'returned'])->get('orders')->result_array();
         $response = $this->db->select('orders.id as order_id, orders.delivery_status as status, tally_order_response.tally_invoice_id')->from('orders')
        ->join('tally_order_response', 'tally_order_response.order_id = orders.id', 'right')
        ->where('DATE(orders.created_at)', $date)
        ->where('orders.response_id IS NOT NULL', null, false)
        ->where_in('orders.delivery_status', ['cancelled', 'returned'])
        ->get()
        ->result_array();
         if (!empty($response)) {
            // Send API response
            $this->response([
                'status'       => true,
                'message'      => 'hiims cancelled/returned order list',
                'data'         => $response
            ], REST_Controller::HTTP_OK);
         }else {
            $this->response([
                'status'       => false,
                'message'      => 'No cancel order found',
                'data'         => []
            ], REST_Controller::HTTP_OK);
         }
    } catch (Exception $e) {
        $this->response([
            'status'  => false,
            'message' => $e->getMessage()
        ], $e->getCode() > 0 ? $e->getCode() : REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
    }
}


    function orderUpdate_post($orderId) {
        customLogFile("Hit {$orderId} order id by warehouse");
        try{
            header('Access-Control-Allow-Origin: *');
            header('Access-Control-Allow-Methods: POST');
            header('Content-Type: application/json');
            $raw = file_get_contents('php://input');
            $data = json_decode($raw, true);
            $this->db->insert('meta', ['post_id' => $orderId, 'meta_key' => 'rolbackByHouse', 'meta_value' => $raw ]);
            $orderData = $this->Order_model->get_order($orderId);
            if($orderData){
                $payloadData = isset($data['payload_data'])? json_decode($data['payload_data'], true): '';
                unset($data['payload_data']);
                $updateOrderDetails = $data;
                if($orderData['area_id'] != $updateOrderDetails['area_id'] ){
                    $areaDetails =  $this->db->select('area.name as areaName, pincode, tehsil.name as tehsilName, districts.name as districtName, states.name as stateName')
                            ->join('tehsil', 'tehsil.id = area.tehsil_id')
                            ->join('districts', 'districts.id = tehsil.district_id')
                            ->join('states', 'states.id = districts.state_id')
                            ->where('area.id', $updateOrderDetails['area_id'])
                            ->get('area')->row();
                    $updateOrderDetails = array_merge($updateOrderDetails,  [
                        'state'    => $areaDetails->stateName,
                        'district' => $areaDetails->districtName,
                        'tehsil'   => $areaDetails->tehsilName,
                        'area'     => $areaDetails->areaName,
                        'pin_code' => $areaDetails->pincode,
                        'area_id'  => $updateOrderDetails['area_id'],
                        'area'     => $areaDetails->areaName
                    ]);
                }

                $this->db->trans_begin();
                if($updateOrderDetails['product_update'] == "true" ){
                    $productDetails =  array_column($payloadData['orderProducts'],  'quantity', 'producT_ID'); 
                    $productIds     = array_keys($productDetails);
                    $medicine       = $this->db->select('*')->where_in('product_id', $productIds)
                                        ->get('crm_master_products')->result_array();
                    if($medicine){
                        $orderProductUpdated = [];
                        $totalAmountByMedicine = array_sum(array_column($medicine, 'cost'));
                        $discountPer =  ($updateOrderDetails['discount'] * 100)/($updateOrderDetails['order_price'] + $updateOrderDetails['discount']);
                        $orderProduct = $this->Order_model->get_order_product_detail($orderId);
                        $orderProductIds = array_column($orderProduct, 'id');
                        $this->db->where('order_id', (int)$orderId)->delete('order_product');
                        $invoiceDetails = ['amount_with_tax' => 0, 'amount_without_tax' => 0, 'gst_amount' => 0];
                        foreach($medicine as $key => $value){
                            for( $i = 1; $i <= $productDetails[$value['product_id']]; $i++ ){
                                $discount = round(($value['cost'] * $discountPer)/100, 3);
                                $finalPrice = round($value['cost'] - $discount, 3);
                                $totalGST = number_format( $finalPrice - ( $finalPrice*( 100/(100 + $value['tax_rule_name'] ) ) ), 2, '.','');
                                $orderProductUpdated[] = [
                                    'order_id' => $orderId,
                                    'product_id' => $value['product_id'],
                                    'medicine_id' => $value['id'],
                                    'medicine_name' => $value['name'],
                                    'quantity' => 1,
                                    'unit_price' => $value['cost'],
                                    'price'      => $value['cost'],
                                    'discount'   => $discount,
                                    'final_price' => $finalPrice,
                                    'prodcode'    => $value['sku'],
                                    'hsn_code'    => $value['sku'],
                                    'gst_rate'    => $value['tax_rule_name'],
                                    's_tax'    => $value['tax_rule_name']/2,
                                    'c_tax'    => $value['tax_rule_name']/2, 
                                    'gst_price' => $totalGST??0,
                                    'created_at' => $orderData['created_at']
                                ];
                                $invoiceDetails['amount_with_tax']    += $value['cost'];
                                $invoiceDetails['amount_without_tax'] += $value['cost'] - $totalGST;
                                $invoiceDetails['gst_amount']         += $totalGST;
                            }
                        }

                        if(!$orderProductUpdated){
                            customLogFile("Order Product json is invalid");
                            throw new Exception("Order Product json is invalid");
                        }

                        $this->db->insert_batch('order_product', $orderProductUpdated);
                        $updateOrderDetails = array_merge($updateOrderDetails, [
                            'payload_data' => json_encode($payloadData)
                        ]);
                        
                    }
                }
                unset($updateOrderDetails['product_update']);
                $this->db->where('id', $orderId)->update('orders', $updateOrderDetails);
                $this->db->where('order_id', $orderId)->update('patient_invoices', $invoiceDetails);
                if ($this->db->trans_status() === FALSE) {
                    customLogFile("Database Error Occurred");
                    throw new Exception("Database Error Occurred");
                }
                $this->db->trans_commit();
                $this->orderUpdateInSF($payloadData, $orderId);
                echo json_encode([
                    'status' => 200,
                    'message' => 'order status is updated.'
                ]);
                exit();
            }
            echo json_encode([
                'status' => 404,
                'message' => 'Order Id not found in our system.'
            ]);
            exit();
        } catch (Exception $e) {
            $this->db->trans_rollback();
            echo json_encode([
                    'status' => 500,
                    'message' => $e->getMessage()
                ]);
            customLogFile($e->getMessage());
            log_message('error', $e->getMessage());
            exit();
        }
        
	}

    function orderUpdateInSF($payloadData, $orderId){

        $this->load->model('Salesforce_to_hiims');
        $tokenResult = $this->Salesforce_to_hiims->get_latest_token();
        $token = $tokenResult['access_token'];
        $url = SALESFORCE_API_URL . '/services/apexrest/warehouseservice';
        if (is_array($payloadData)) {
            $payloadData = json_encode($payloadData);
        }
        $headers = [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $token
        ];
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 30,
            CURLOPT_CUSTOMREQUEST  => 'POST',
            CURLOPT_POSTFIELDS     => $payloadData,
            CURLOPT_HTTPHEADER     => $headers,
        ]);
        $response = curl_exec($curl);
        if ($response === false) {
            echo 'Curl Error: ' . curl_error($curl);
        }
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);
        //$this->printCurlCommand($url, "POST", $headers,  $payloadData);
        $this->db->insert('sf_api_logs', ['post_id' => $orderId, 'end_point' => 'rolback_orderUpdate', 'pay_load' => $payloadData, 'error_code' => $httpCode, 'response' =>  $response, 'source' => 'H2S' ]);
    }

    function printCurlCommand($url, $method = 'POST', $headers = [], $body = null)
    {
        $curl = "curl -X {$method}";
        foreach ($headers as $header) {
            $curl .= " -H " . escapeshellarg($header);
        }
        if (!empty($body)) {
            $curl .= " --data " . escapeshellarg($body);
        }
        $curl .= " " . escapeshellarg($url);
        echo $curl;
    }


  
}
