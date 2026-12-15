<?php 

class DiagnosticServices_model extends CI_Model
{   
    function insertOrUpdateMultiple($dataList = []){
        if (empty($dataList)) return false;
        $columns = array_keys($dataList[0]);
        $valuesArr = [];
        $emptyField = [];
        foreach ($dataList as $row) {
            if(!$row['testCode'] || !$row['itemName'] || !$row['sampleTypeName'] || !$row['price'] ){
                $emptyField[] = $row;
                continue;
            }
            $vals = [];
            foreach ($columns as $col) {
                $vals[] = $this->db->escape($row[$col]);
            }
            $valuesArr[] = "(" . implode(",", $vals) . ")";
        }
        $updates = [];
        foreach ($columns as $col) {
            $updates[] = "$col = VALUES($col)";
        }
        $sql = "INSERT INTO laboratory_test (" . implode(",", $columns) . ") 
                VALUES " . implode(",", $valuesArr) . " 
                ON DUPLICATE KEY UPDATE " . implode(",", $updates);
        $this->db->query($sql);

        $totalRecord = count($dataList);
        $missingRecord = count($emptyField);

        if(!$emptyField && !$missingRecord ){
            return ['status' => true, 'allRecordInserted' => $totalRecord , 'missingRecord' => [], 'message' => 'All records successfully insert or updated.' ]; 
        }else{
            return ['status' => true, 'allRecordInserted' => ($totalRecord - $missingRecord) , 'missingRecord' => $emptyField, 'message' => 'Records were successfully inserted or updated. However, some entries could not be processed due to data inconsistencies or validation issues.']; 
        }
    }

    public function shareReportResult($data){
        if($data['items']){
            $updatedCount = 0;
            foreach($data['items'] as $key => $value){
                $sql = "UPDATE diagnostic_services_patient dsp INNER JOIN diagnostic_services ds 
                                ON ds.id = dsp.diag_service_id SET dsp.file_url = ? WHERE ds.itemId = ? AND dsp.order_id = ? ";
                $orderId = ltrim($data['order_id'], '0');
                $this->db->query($sql, [$value['reportURL'], $value['itemId'], $orderId]);
                $updatedCount += $this->db->affected_rows();
            }
            return [ 'status' => 200, 'message' => 'Report recived successfully', 'Recived_Report' => $updatedCount ];
        }
        return ['status' => 200, 'message' => 'items is required' ];
    }

    public function patientDetals($patientId){
        $GET = $_GET;
        $table = 'appointment';
        if($GET['active'] == 'patient'){
            $table = 'patient as appointment';
        }
        $return = $this->db->select('registration.uhid, registration.patient,appointment.id,registration.contact_number,appointment.branch_id')
                    ->where('appointment.id', $patientId)
                    ->join('registration', 'registration.uhid = appointment.uhid')
                    ->get($table)->row();
        dbError();
        if(!$return){
            show_404();
            die;
        }
        return $return;
    }

    public function alreadySaveReport($POST){
        $return = $this->db->select('diagnostic_services.*')
                        ->join('diagnostic_services', 'diagnostic_services.id = diagnostic_services_patient.diag_service_id')
                        ->where(['patient_id' => $POST['patient_id'], 'uhid' => $POST['uhid'] ])
                        ->where('order_id IS NULL', null, false)
                        ->get('diagnostic_services_patient')
                        ->result_array();
        dbError();
        return $return;
    }
    

    public function getId($id){
        $this->db->select('*'); 
        $this->db->where('rateListId', $id); 
        $query = $this->db->get('diagnostic_service_cities'); 
        return $query->row();
     }

    public function inserts($data){
        $this->db->insert_batch('diagnostic_services', $data);
        return $this->db->affected_rows();
    }

    public function singleItem($where){
        $return = $this->db->where($where)->get('diagnostic_services')->row();
        dbError();
        return $return;
    }

    public function patientAddedReport($patientId, $onlyDetails = false){
        $this->db->select('diagnostic_services.*, dsp.rate as dspRate, dsp.id as dspId');
        if(!$onlyDetails){
            $this->db->select("IF(patient.type IS NULL OR patient.type = '', 'opd', patient.type) AS patientAdmit");
        }
        $this->db->join('diagnostic_services', 'diagnostic_services.id = dsp.diag_service_id');

        if(!$onlyDetails){
            $this->db->join('appointment', 'appointment.id = dsp.patient_id AND dsp.patient_admit = "appointment" ', 'left');
            $this->db->join('patient', 'patient.id = dsp.patient_id AND dsp.patient_admit = "patient"', 'left');
        }
        $this->db->where('dsp.patient_id', $patientId)->where('dsp.order_id IS NULL', null, false );
        $return =   $this->db->get('diagnostic_services_patient as dsp')->result();
        dbError();
        return $return;
    }

    public function itemByIds($column, $array){
        $return = $this->db->where_in($column, $array)->get('diagnostic_services')->result_array();
        dbError();
        return $return;
    }

    public function listing($rateListId){
        if($rateListId){
            $return = $this->db->where('clientId', $rateListId)->get('diagnostic_services')->result();
            dbError();
            return $return;
        }
        return false;
    }

    public function deleteDspAdded($id){
        $return = $this->db->where('order_id IS NULL', null, false)
                    ->where_in('id', $id)->delete('diagnostic_services_patient');
        dbError();
        return $return;
        
    }

    public function orderDetails($id){
        $return = $this->db
                    ->select("
                        dso.*,
                        dspAgg.dspDetails,
                        dspayAgg.dspayDetails,
                        registration.patient as patientName,
                        registration.state as patientState,
                        registration.city as patientCity,
                        registration.address as patientAddress,
                        registration.pin_code as patientPincode,
                        branch.name as branchName,
                        branch.tehsil,
                        branch.district,
                        branch.state,
                        branch.gst_number,
                        branch.state_code
                    ")
                    ->join("(SELECT dsp.order_id, 
                                JSON_ARRAYAGG(
                                    JSON_OBJECT(
                                        'id',dsp.id,
                                        'diag_service_id',dsp.diag_service_id,
                                        'diag_service_name',dsp.diag_service_name,
                                        'rate',dsp.rate,
                                        'grpName',ds.grpName,
                                        'subCatName',ds.subCatName
                                    )
                                ) AS dspDetails 
                                FROM diagnostic_services_patient dsp INNER JOIN diagnostic_services ds ON ds.id=dsp.diag_service_id where dsp.order_id = '{$id}' GROUP BY dsp.order_id) AS dspAgg",'dspAgg.order_id=dso.id','LEFT')
                    ->join("(SELECT order_id, 
                                    JSON_ARRAYAGG(JSON_OBJECT('mode',mode,'method',method,'amount',amount,'transaction',transaction)) AS dspayDetails 
                                    FROM diagnostic_service_payments where order_id = '{$id}' GROUP BY order_id) AS dspayAgg",'dspayAgg.order_id=dso.id','LEFT')
                    ->join('registration','registration.uhid = dso.uhid','inner')
                    ->join('branch','branch.id = dso.branch_id','inner')
                    
                    ->where('dso.id', $id)
                    ->group_by('dso.id')
                    ->get('diagnostic_service_orders as dso')
                    ->row_array();
        dbError();
        return $return;
    }

    function viewPatientReport($id){
        $return = $this->db
                    ->select("
                        dsp.*,
                        diagnostic_services.grpName,
                        diagnostic_services.subCatName,
                        dso.uhid,
                        registration.patient as patientName,
                        registration.state as patientState,
                        registration.city as patientCity,
                        branch.name as branchName,
                        branch.tehsil,
                        branch.district,
                        branch.state,
                        dso.payment_status,
                        IF(diagnostic_service_cancel.patient_report_id IS NULL, 0, 1) AS is_cancelled
                    ")
                    ->join('diagnostic_service_orders as dso','dsp.order_id = dso.id','inner')
                    ->join('registration','registration.uhid = dso.uhid','inner')
                    ->join('branch','branch.id = dso.branch_id','inner')
                    ->join('diagnostic_services','diagnostic_services.id = dsp.diag_service_id','inner')
                    ->join('diagnostic_service_cancel','diagnostic_service_cancel.patient_report_id = dsp.id','left')
                    ->where('dsp.order_id', $id)
                    ->get('diagnostic_services_patient as dsp')
                    ->result_array();
        dbError();
        return $return;
    }

    function cancelReportDetails($param){
        $return = $this->db->select('SUM(dsc.rate) as totalAmount, COUNT(dsc.order_id) as total_report, dsc.remark, users.name as cancelByName, dsc.created_at')
                    ->join('users', 'users.id = dsc.cancel_by')
                    ->where('dsc.order_id', $param['order_id'])
                    ->group_by('dsc.order_id')
                    ->get('diagnostic_service_cancel as dsc')
                    ->row_array();
        dbError();
        return $return;
    }

    function patientReportInvoice($id){
        $return = $this->db
                    ->select("dso.*, diagnostic_service_api_logs.status_code, diagnostic_service_api_logs.api, diagnostic_service_api_logs.response_body, totalCancelReport, diagnostic_service_api_logs.request_body")
                    ->join('diagnostic_service_api_logs', 'diagnostic_service_api_logs.order_id = dso.id', 'LEFT')
                    ->join("(SELECT order_id, COUNT(order_id) as totalCancelReport FROM diagnostic_service_cancel GROUP BY order_id) as dsc", 'dsc.order_id = dso.id', 'LEFT')
                    ->where('dso.uhid', $id)
                    ->group_by('dso.id')
                    ->get('diagnostic_service_orders as dso')
                    ->result_array();
        dbError();
        return $return;
    }

    function getOrders($session, $request){
		$this->db = $this->load->database('slave', TRUE);
		$this->db->select('dso.*, registration.patient as patientName, branch.name as branchName')
						->from('diagnostic_service_orders as dso')
						->join('registration', 'registration.uhid=dso.uhid', 'LEFT')
						->join('branch', 'branch.id=dso.branch_id', 'LEFT');
                        // ->join('(SELECT order_id, GROUP_CONCAT(method SEPARATOR " | ") AS dspmethod  FROM diagnostic_service_payments GROUP BY order_id) as diagnostic_service_payments', 'diagnostic_service_payments.order_id=dso.id', 'LEFT');
		if( getBranch()  >  0){
			$this->db->where('dso.branch_id', getBranch());
		}

		if( !empty($request['columns'][2]['search']['value'] ) ){
            $searchValue = $request['columns'][2]['search']['value'] ?? '';
            $searchValue = ltrim($searchValue, '0');
			$this->db->where('dso.id LIKE', "{$searchValue}%");
		}elseif(!empty($request['columns'][3]['search']['value'] )){
			$this->db->where('dso.uhid LIKE', "{$request['columns'][3]['search']['value']}%");
		}elseif(!empty($request['columns'][4]['search']['value'] )){
			$this->db->where('registration.patient LIKE', "{$request['columns'][4]['search']['value']}%");
		}else{
			if( !empty($request['columns'][7]['search']['value'] ) ){
				$explodeDate = explode('__',$request['columns'][7]['search']['value']);
				$startDate = $explodeDate[0];
				$endDate = $explodeDate[1];
				$this->db->where('dso.created_at >=', date('Y-m-d 00:00:00', strtotime($startDate)))
								->where('dso.created_at <=', date('Y-m-d 23:59:59', strtotime($endDate)));
			}else{
				$this->db->where('dso.created_at >=', date('Y-m-d 00:00:00', strtotime('-7 days')))
								->where('dso.created_at <=', date('Y-m-d 23:59:59'));
			}
		}
		if( !empty($request['columns'][1]['search']['value'] ) ){
			$this->db->where('branch.id', $request['columns'][1]['search']['value']);
		}

	}

	function orderCountRecord($session, $request){
		$this->getOrders($session, $request);
		return $this->db->count_all_results();
	}

	function orderListing($session, $request){
		$this->getOrders($session, $request);
		$return = $this->db->order_by('dso.id', 'desc')
        ->group_by('dso.id')
		->limit($request['length'], $request['start'])->get()->result_array();
        customLogFile($this->db->last_query());
        return $return;

	}

    function jsCardWithRegistration($POST){
        $retutrn = $this->db->select('contact_number, patient, email_address, age, address,
                                        gender, age, state, city, tehsil, area, arogya_card_assign.card')
                    ->join('arogya_card_assign', 'registration.uhid = arogya_card_assign.uhid', 'LEFT')
                    ->where('registration.uhid', $POST['uhid'])
                    ->get('registration')
                    ->row();
        dbError();
        return $retutrn;

    }

    function labCityCode(){
        $return = $this->db->select('rateListId, rateListName')
                    ->where('status', 1)
                    ->get('diagnostic_service_cities')->result();
        dbError();
        return $return;

    }

    function serviceListing($array){
        $return =  $this->db->select("product_id as itemId, name as itemName, category as grpName, prodcode as subCatName, price as rate, CONCAT(id,'__', prodcode) as id")
                        ->where('branch_id', getBranch())
                        ->where_in('product_id', $array)
                        ->get('services')
                        ->result();
        dbError();
        return $return;

    }

    function addedServicesInDiagnostic($array){
        $return =  $this->db->select("product_id as itemId, name as itemName, category as grpName, prodcode as subCatName, price as rate, id")
                            ->where('branch_id', getBranch())
                            ->where_in('id', $array['id'])
                            ->where_in('prodcode', $array['prodcode'])
                            ->get('services')
                            ->result_array();
        dbError();
        return $return;
    }

    function diagnosticServiceSummary($POST, $count = 0){
		$startDate = date('Y-m-d 00:00:00',strtotime($POST['start_date']));
        $endDate   = date('Y-m-d 23:59:59', strtotime($POST['end_date']));
		if( (isset($POST['report_date']) && $POST['report_date'] == 'today') || (isset($POST['date_range']) && $POST['date_range'] == 'today') ){
            $startDate = date('Y-m-d 00:00:00');
            $endDate   = date('Y-m-d 23:59:59');
        }elseif( (isset($POST['report_date']) && $POST['report_date'] == 'yesterday') || (isset($POST['date_range']) && $POST['date_range'] == 'yesterday')){
            $startDate = date('Y-m-d 00:00:00',strtotime('-1 days'));
            $endDate   = date('Y-m-d 23:59:59', strtotime('-1 days'));
        }

        $this->db->select('diagnostic_service_orders.*');
		if(!$count){
			$this->db->select('branch.name as branchName, branch.branch_name as new_branch_name, branch.branch_code_new as branch_code, branch.state as branch_state, registration.patient, payment, users.name as addedByName');
			$this->db->join('branch', 'branch.id = diagnostic_service_orders.branch_id')
                    ->join('registration', 'registration.uhid = diagnostic_service_orders.uhid')
                    ->join('users', 'users.id = diagnostic_service_orders.added_by')
                    ->join("(SELECT order_id,
                                    GROUP_CONCAT(
                                        CONCAT(method, ' : ', amount)
                                        ORDER BY dsp.id SEPARATOR '| '
                                    ) AS payment
                                FROM diagnostic_service_payments dsp
                                GROUP BY order_id) AS dsp",
                            'dsp.order_id = diagnostic_service_orders.id'
                        );
		}

		$this->db->group_start()
			->where('diagnostic_service_orders.created_at >=', $startDate)
			->where('diagnostic_service_orders.created_at <=', $endDate)
		->group_end();

		if($POST['branch_id'] > 0){
			$this->db->where('diagnostic_service_orders.branch_id', $POST['branch_id']);
		}
		if(!$count){
			$return = $this->db->get('diagnostic_service_orders')->result();
		}else{
			$return = $this->db->count_all_results('diagnostic_service_orders');
		}
		dbError();
		return $return;
	}

    function chandanMapedList(){
        $return = $this->db->select('diagnostic_service_center.*, diagnostic_service_activation.branch_id')
                    ->join('diagnostic_service_activation', 'diagnostic_service_activation.client_id = diagnostic_service_center.ClientId', 'left')
                    ->where('diagnostic_service_center.isActive', 'Y')
                    ->get('diagnostic_service_center')
                    ->result();
        dbError();
		return $return;
    }

    function reportByIds($param){
        $return = $this->db->select('diagnostic_services_patient.*, diagnostic_services.itemId')
                    ->join('diagnostic_services', 'diagnostic_services.id = diagnostic_services_patient.diag_service_id')
                    ->where_in('diagnostic_services_patient.id', $param['id'])
                    ->where("NOT EXISTS (
                                SELECT 1 
                                FROM diagnostic_service_cancel dsc 
                                WHERE dsc.patient_report_id = diagnostic_services_patient.id
                                LIMIT 1
                            )", null, false)
                    ->get('diagnostic_services_patient')
                    ->result();
        dbError();
        return $return;
    }

    public function cancelItemByChandan($param){
        $itemId = array_column($param['testBookingItems'], 'itemId');
        $return = $this->db->select('dsp.*, diagnostic_services.itemId')
                    ->join('diagnostic_services_patient as dsp', 'dsp.order_id = dso.id')
                    ->join('diagnostic_services', 'diagnostic_services.id = dsp.diag_service_id')
                    ->where("NOT EXISTS (
                                SELECT 1 
                                FROM diagnostic_service_cancel dsc 
                                WHERE dsc.patient_report_id = dsp.id
                                LIMIT 1
                            )", null, false)
                    ->where(['dso.id' => $param['order_id'] ])
                    ->where_in('diagnostic_services.itemId', $itemId)
                    ->get('diagnostic_service_orders as dso')
                    ->result();
        dbError();
        return $return;
    }

    function updatedOrderInPatient($udatedIds, $orderId){
        $return = $this->db->where_in('id', $udatedIds)
                    ->where('order_id IS NULL', null, false)
                    ->update('diagnostic_services_patient', ['order_id' => $orderId ]);
        dbError();
        return $return;
    }

    function patientActiveAdmit($data){
        extract($data);
        $sql = "SELECT * FROM ((SELECT 'appointment' AS active, appointment.id, appointment.branch_id, appointment.uhid, appointment.created_at, registration.patient_type, registration.contact_number FROM registration INNER JOIN appointment ON appointment.uhid = registration.uhid WHERE registration.uhid = ? ORDER BY appointment.created_at DESC LIMIT 1  ) UNION ALL
                (SELECT 'patient' AS active, patient.id, patient.branch_id, patient.uhid, patient.created_at, registration.patient_type, registration.contact_number FROM registration INNER JOIN patient ON patient.uhid = registration.uhid 
                    WHERE registration.uhid = ? ORDER BY patient.created_at DESC LIMIT 1 )) as chandanPatient
                ORDER BY created_at DESC LIMIT 1";
        $return = $this->db->query($sql, [$uhid, $uhid])->row();
        dbError();
        return $return;
    }

    function existClientId($POST){
        $return = $this->db->select('branch.name, branch.id as branch_id')
                    ->join('branch', 'branch.id = dsa.branch_id', 'inner')
                    ->where(['dsa.status' => 1, 'dsa.client_id' => $POST['clientId']])
                    ->get('diagnostic_service_activation as dsa')
                    ->row();
        dbError();
        return $return;
    }


    function itemListById($POST){
        $itemId = array_column($POST['testBookingItems'], 'itemId');
        $return = $this->db->select('*')
                    ->where(['clientId' => $POST['clientId']])
                    ->where_in('itemId', $itemId)
                    ->get('diagnostic_services')
                    ->result();
        dbError();
        return $return;
    }

    function patientDetails($where){
        $return = $this->db->select('uhid, patient as name, parent_name, gender, age, contact_number, pin_code, address, state, tehsil, city')
                    ->where($where)
                    ->where('uhid IS NOT NULL', null, false)
                    ->get('registration')
                    ->result();
        dbError();
        return $return;
    }
}