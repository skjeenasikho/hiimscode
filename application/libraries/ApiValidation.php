<?php
class ApiValidation {
    private $rawData;
    private $db;
    private $CI;
    private $errors = [];

    public function __construct($db = null) {
        $this->rawData = json_decode(file_get_contents('php://input'), true) ?? [];
        //$this->CI->router->fetch_class();
        $this->CI = &get_instance();
        $this->CI->load->model('Salesforce_to_hiims');
        if ($db === null) {
            $ci = &get_instance();
            $this->db = $ci->db;
        } else {
            $this->db = $db;
        }
    }

    public function validate($rules) {
        foreach ($rules as $key => $validations) {
            $value = $this->rawData[$key] ?? null;
            
           
            foreach ($validations as $type => $param) {
          

                
                switch ($type) {
                    
                    case 'required':
                        if (empty($value)) {
                            $this->addError($key, $param);
                            
                        }
                        break;

                    case 'email':
                        if (!filter_var($value, FILTER_VALIDATE_EMAIL) && !empty($value)) {
                            $this->addError($key, $param);
                            
                        }
                        break;

                    case 'numeric':
                        if (!is_numeric($value) && !empty($value)) {
                           // pre($param); die;
                            $this->addError($key, $param);
                            
                        }
                        break;

                    case 'min_length':
                        if (strlen($value) < $param['value'] && !empty($value)) {
                           
                            $this->addError($key, $param['message']);
                          
                          // pre($param['message']); die;
                        }
                        break;
    
                    case 'max_length':
                        if (strlen($value) > $param['value'] && !empty($value)) {
                            $this->addError($key, $param['message']);
                            
                        }
                        break;
                    case 'date':
                        $date = DateTime::createFromFormat($param['format'], $value);
                        if (!$date || $date->format($param['format']) !== $value) {
                            $this->addError($key, $param['message']);
                            
                        }
                        break;
                    
                    case 'time':
                        if (!preg_match("/^(?:[01]\d|2[0-3]):[0-5]\d:[0-5]\d$/", $value)) {
                            $this->addError($key, $param['message']);
                            
                        }
                        break;
                    case 'appointment_time':
                            if (!preg_match("/^(?:[01]\d|2[0-3]):[0-5]\d:[0-5]\d$|^(0?[1-9]|1[0-2]):[0-5]\d (AM|PM)$/i", $value)) {
                                $this->addError($key, $param['message']);
                                
                            }
                        break;
                    case 'dob':
                        $dob = DateTime::createFromFormat('Y-m-d', $value);
                        $currentDate = new DateTime();
                        if (!$dob || $dob->format('Y-m-d') !== $value) {
                            $age= 'Invalid date of birth format. Use YYYY-MM-DD';
                            $this->addError($key, $age);
                            
                        } elseif ($dob > $currentDate) {
                            $this->addError($key, $param);
                            
                        } 
                    break;
                    case 'selected_medicine':
                        if (!is_array($value)) {
                            $error = 'Invalid format. Expected an object with Product IDs.';
                            $this->addError($key, $error);
                            
                        } else {
                            foreach ($value as $medicine_id => $medicine_data) {
                                if (!is_numeric($medicine_id)) {
                                    $this->addError("$key.$medicine_id", "Invalid Product ID.");
                                    
                                }
                                if (!isset($medicine_data['qty']) || !is_numeric($medicine_data['qty']) || $medicine_data['qty'] <= 0) {
                                    $this->addError("$key.$medicine_id.qty", "Quantity for Product ID $medicine_id must be a valid number greater than 0.");
                                    
                                }

                                $query = $this->db->query("
                                SELECT COUNT(id) as count, product_id ,sku
                                FROM crm_master_products 
                                WHERE product_id = ?", [$medicine_id]);
                                $result = $query->row();
                        
                                if ($result && $result->count == 0) {
                                    $this->addError("$key.$medicine_id", "Product ID $medicine_id does not exist.");
                                    
                                }else{
                                    $queryWare = $this->db->query("
                                                SELECT warehouse_id, SUM(quantity) AS total_quantity 
                                                FROM crm_product_inventory 
                                                WHERE sku = ? 
                                                GROUP BY warehouse_id
                                            ", [$result->sku]);
                                    $warehouseResults = $queryWare->result_array();

                                    $grandTotal = 0;
                                    foreach ($warehouseResults as $warehouse) {
                                        $grandTotal += $warehouse['total_quantity'];
                                    }
                                    
                                    if($grandTotal == 0) {
                                        //$this->addError("$key.$medicine_id.stock", "No stock available for Product ID $medicine_id with SKU {$result->sku}.");
                                        
                                    }
                                }
                            }
                        }
                    break;
                    case 'date_range':
                        $start_date = $this->rawData['start_date'] ?? null;
                        $end_date = $this->rawData['end_date'] ?? null;
                        if (!empty($start_date) && empty($end_date)) {
                            $this->addError('end_date', 'End date is required');
                            
                        }
                        break;

                    case 'exists':
                        if (!empty($param['table']) && !empty($param['column'])) {
                            $query = $this->db->query("SELECT COUNT(*) as count FROM {$param['table']} WHERE {$param['column']} = ?", [$value]);
                            $result = $query->row(); 
                        
                            if ($result && $result->count == 0) { 
                                $this->addError($key, $param['message']);
                                
                            }
                        }
                        
                        break;
                    case 'reg_exists':
                        if (!empty($param['table']) && !empty($param['column'])) {
                            $columns = explode('|', $param['column']);
                            $whereClauses = [];
                            $bindings = [];

                            foreach ($columns as $col) {
                                $whereClauses[] = "{$col} = ?";
                                $bindings[] = $value;
                            }

                            $whereSql = implode(' OR ', $whereClauses);
                            $query = $this->db->query("SELECT COUNT(*) as count FROM {$param['table']} WHERE {$whereSql}", $bindings);
                            $result = $query->row();

                            if ($result && $result->count == 0) {
                                $this->addError($key, $param['message']);
                            }
                        }
                    break;

                    case 'duplicate_exists':
                        if (!empty($param['table']) && !empty($param['column'])) {
                            $columns = explode('|', $param['column']);
                            $whereClauses = [];
                            $bindings = [];
                            foreach ($columns as $col) {
                                $whereClauses[] = "{$col} = ?";
                                $bindings[] = $value;
                            }
                            $whereSql = implode(' OR ', $whereClauses);
                            $query = $this->db->query("SELECT COUNT(*) as count FROM {$param['table']} WHERE {$whereSql}", $bindings);
                            $result = $query->row();
                            if ($result && $result->count > 0) {
                                $this->addError($key, $param['message']);
                            }
                        }
                    break;
                    case 'in_list':
                        if (is_array($value)) {
                            foreach ($value as $val) {
                                if (!in_array($val, $param['values'])) {
                                    $this->addError($key, $param['message']);
                                    
                                    break; // Stop checking if an invalid value is found
                                }
                            }
                        } else {
                            if (!in_array($value, $param['values'])) {
                                $this->addError($key, $param['message']);
                                
                            }
                        }
                        break;
                    case 'is_advance':
                        if (isset($this->rawData['order_type']) && $this->rawData['order_type'] === 'advance_amount') {
                            $advanceAmount = $this->rawData['advance_amount'] ?? null;
                            if (empty($advanceAmount)) {
                                $this->addError('advance_amount', $param);
                                
                            } elseif (!is_numeric($advanceAmount)) {
                                $this->addError('advance_amount', $param);
                                
                            }
                        }
                        break;
                        case 'payment':
                            if (!is_array($value)) {
                                $this->addError($key, "Payment information must be an object.");
                                
                            } else {
                                if (empty($value['payment_mode'])) {
                                    $this->addError("$key.payment_mode", "Payment mode is required.");
                                    
                                }
                                if (empty($value['payment_method'])) {
                                    $this->addError("$key.payment_method", "Payment method is required.");
                                    
                                }
                                if (empty($value['transaction_id'])) {
                                    $this->addError("$key.transaction_id", "Transaction ID is required.");
                                    
                                }
                                // Validate amount
                                if (!isset($value['amount']) || !is_numeric($value['amount']) || $value['amount'] <= 0) {
                                    $this->addError("$key.amount", "Amount must be a valid number greater than 0.");
                                    
                                }
                                if (empty($value['transaction_date'])) {
                                    $this->addError("$key.transaction_date", "Transaction date is required.");
                                    
                                } else {
                                    $date = DateTime::createFromFormat('d-m-Y', $value['transaction_date']);
                                    if (!$date || $date->format('d-m-Y') !== $value['transaction_date']) {
                                        $this->addError("$key.transaction_date", "Transaction date must be in dd-mm-YYYY format.");
                                        
                                    }
                                }
                            }
                            break;

                            case 'diagnosis_exists':
                                if (!empty($param['table']) && !empty($param['column'])) {
                                    $query = $this->db->query(
                                        "SELECT COUNT(*) as count FROM {$param['table']} WHERE {$param['column']} = ? AND parent_id = 0", 
                                        [$value]
                                    );
                                    $result = $query->row(); 
                                
                                    if ($result && $result->count == 0) { 
                                        $this->addError($key, $param['message']);
                                        
                                    }
                                }
                                
                            break;
                }
            }
        }

        

        if (!empty($this->errors)) {
            $this->errorlogs(json_encode($this->errors));
            $this->sendError();
        }

    }

    public function errorlogs($error) {
        $headers = $this->CI->input->request_headers(); // fixed
        $rawData = json_decode(file_get_contents('php://input'), true);
      
    
        $ip_address = !empty($headers['X-Forwarded-For']) 
            ? $headers['X-Forwarded-For'] 
            : $this->CI->input->ip_address(); // fixed


            $endpoints = $this->CI->uri->uri_string();
            $endpoint = preg_replace('#^V1/#i', '', $endpoints); 
           // pre($endpoint); die;
          if($endpoint == 'create_order'){

           // print_r($rawData);  die;
            $dataarr = [   
						 
						'uhid'                  => $rawData['patient_uhid'] ? $rawData['patient_uhid']  : null,
						'saleforce_order_id' 	=> $rawData['sf_order_id'],
						'contact_number'        => $rawData['phone'],
						'payload_data'          => json_encode($rawData, true), 
						'message'	            => $error,
						'order_type'            => $rawData['order_type'],
						'source'               => "S2H",
						'status	'     	        => 'failed',
					];
				 
					$lid = $this->CI->Salesforce_to_hiims->add_saleforce_order($dataarr);
          }

          if($endpoint == 'add_registration'){
                         $dataarr = [   
										 
										'saleforce_id' 	=> $rawData['source_uuid'],
										'api_source' 	=> "S2H",
										'registration_id' => '',
										'message'	    =>  $error,
										'payload_data'  => json_encode($rawData, true),
										'status	'     	=> 'failed',
									];
				 
					$lid = $this->CI->Salesforce_to_hiims->add_registration_list($dataarr);
          }
             if($endpoint == 'add_prebooking'){
                       $dataarr = [   
								'branch_id'     => $rawData['branch_id'],
								"saleforce_id"  => $rawData['source_uuid'],
								'payload_data'  => json_encode($rawData, true),
								'api_source' 	=> "S2H",
								'booking_id'    => '',
								'message'	    =>  $error,
								'status	'     	=> 'failed',
							];
				 
					$lid = $this->CI->Salesforce_to_hiims->add_prebooking_list($dataarr);
          }


             
        $logData = [
            'end_point'  => $endpoint,
            'response'   =>   $error,
            'pay_load'   => json_encode($rawData, true),
            'ip_address' => $ip_address,
            'source'     => 'S2H',
            'status'     => 'failed',
            'error_code' => REST_Controller::HTTP_BAD_REQUEST
        ];
       // pre($logData); die;
     
    
        checkSfApiLogs($logData);
    }

    private function addError($key, $message) {
        $this->errors[$key] = $message;
       // pre($this->errors[$key]); die;
        
    }

    private function sendError() {
        echo json_encode([
            'status' => false,
            'errors' => $this->errors
        ]);
        http_response_code(200);
        exit;
    }
    
    
    

    
    
    
}
