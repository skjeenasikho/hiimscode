<?php 

/**
 * Author: Amirul Momenin
 * Desc:Package Model
 */
class Salesforce_to_hiims extends CI_Model
{
	protected $Salesforce_to_hiims = 'sales_force_api_token_auth';
	//protected $patient_package = 'patient_package';
	
    function __construct(){
        parent::__construct();
    }


	function save($params) {
		$this->db->from('sales_force_api_token_auth');
		$count = $this->db->count_all_results();
		$params['updatedAt'] = date('Y-m-d H:i:s');
		if ($count >= 1) {
			$this->db->where('id', 1);
			$this->db->update('sales_force_api_token_auth', $params);
		} else {
			$this->db->insert('sales_force_api_token_auth', $params);
			$db_error = $this->db->error();
			if (!empty($db_error['code'])) {
				echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
				exit;
			}
		}
		$query = $this->db->get('sales_force_api_token_auth');
		return $query->row_array();
	}
	
	
	public function get_latest_token() {
		$today = date('Y-m-d');
		$this->db->where('DATE(updatedAt)', $today);
		$this->db->order_by('id', 'DESC');
		$query = $this->db->get('sales_force_api_token_auth', 1);
		$count = $query->num_rows();
		if($count > 0){
			$res= $query->row_array();
			return $res;

		}else{
				$query 		= $this->db->get('sales_force_api_token_auth', 1);
				$result 	= $query->row_array();
				$response 	= salesforcetokencheck($result['client_id'], $result['client_secret'],$result['username'], $result['password'] );

				$responseData = json_decode($response, true);
			if (isset($responseData['access_token'])) {
				$tokenData = [
					'access_token' => $responseData['access_token'],
					'instance_url' => $responseData['instance_url'] ?? null,
					'issued_at'    => $responseData['issued_at'] ?? null,
					'signature'    => $responseData['signature'] ?? null,
					'response_id'  => $responseData['id'] ?? null,
					'token_type'   => $responseData['token_type'] ?? null,
				];
				$res =  $this->save($tokenData);
				return $res;
			}
			
		}
	}

	 /** Get crm master products
	 *@param $id - primary key to get record
	 *
     */

	 function get_hiims_master_products(){
		$this->db->select('mp.*, SUM(inv.quantity) as total');
		$this->db->from('crm_master_products as mp');
		$this->db->join('crm_product_inventory as inv', 'inv.sku = mp.sku', 'right');
		$this->db->where('mp.is_active', 'Y');
		$this->db->where('mp.crone', 'N');
		$this->db->where_in('inv.warehouse_id', ['wh.zrk','ZIRAKPUR.BASEMENT']);
		$this->db->group_by('mp.sku');
		$this->db->limit(100);
		$result = $this->db->get()->result_array();
  		//echo $this->db->last_query();
	    $db_error = $this->db->error();
        if (!empty($db_error['code'])){
           echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
           exit;
        }
        return $result;
       }

	public function get_hiims_order($limit){
      	//$this->db->where('DATE(created_at)', date('Y-m-d'));
		$this->load->database('slave', TRUE);
		$this->db->select('orders.*, patient_invoices.year,patient_invoices.month,patient_invoices.serial_no');
		$this->db->join('patient_invoices', 'patient_invoices.order_id = orders.id', 'left');
      	$this->db->where("DATE(orders.created_at) >", '2026-08-01');
    	$this->db->where('orders.saleforce_crone','no');
        $this->db->where('orders.sell_type','product');
        $this->db->where('orders.order_type','retail');
		$this->db->where('orders.delivery_status','delivered');
		$this->db->order_by('orders.id', 'ASC');
		//$this->db->where('orders.patient_uhid', null);
        $this->db->limit($limit);
        $result = $this->db->get('orders')->result_array();
        echo $this->db->last_query();
		$db_error = $this->db->error();
        if (!empty($db_error['code'])){
           echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
           exit;
        }
        return $result;
    }
    
   public function get_hiims_today_order($limit){
    $this->db->select('orders.*, pi.patient_id, pi.patient_type as patient_data,patient_invoices.year,patient_invoices.month,patient_invoices.serial_no');
    $this->db->from('orders');
    $this->db->join('patient_invoices as pi', 'pi.order_id = orders.id', 'left');
	$this->db->join('patient_invoices', 'patient_invoices.order_id = orders.id', 'left');
    $this->db->where('DATE(orders.created_at)', date('Y-m-d'));
    $this->db->where('orders.saleforce_crone', 'no');
    $this->db->where('orders.sell_type', 'product');
    $this->db->where('orders.order_type', 'retail');
    $this->db->where('orders.delivery_status', 'delivered');
	$this->db->where('orders.patient_uhid !=', null);
    $this->db->limit($limit);

    $result = $this->db->get()->result_array();
    echo $this->db->last_query();
    // Error handling
    $db_error = $this->db->error();
    if (!empty($db_error['code'])) {
        log_message('error', 'Database error in get_hiims_today_order! Code: ' 
            . $db_error['code'] . ' | Message: ' . $db_error['message']);
        return []; // safe empty return instead of exit
    }

    return $result;
   }


	function get_hiims_order_product($order_id){
		$this->db->select('id, prodcode, quantity');
		$this->db->where('order_id', $order_id);
        $result = $this->db->get('order_product')->result_array();
		$db_error = $this->db->error();
        if (!empty($db_error['code'])){
           echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
           exit;
        }
        return $result;
	}

	function add_saleforce_order($params) { 
		if ($params) {
			$result=$this->db->insert('saleforce_order_list', $params);
			$db_error = $this->db->error();
			if (!empty($db_error['code'])) {
				echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
				exit;
			}
			return $this->db->insert_id();
		}
	}

	function add_registration_list($params){

		if ($params) {
			$params['created_at'] = date('Y-m-d H:i:s');
			$result=$this->db->insert('saleforce_registration_list', $params);
			$db_error = $this->db->error();
			if (!empty($db_error['code'])) {
				echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
				exit;
			}
			return $this->db->insert_id();
		}
		
	 }
	function add_prebooking_list($params){

		if ($params) {
			$params['created_at'] = date('Y-m-d H:i:s');
			$result=$this->db->insert('saleforce_pre_booking_list', $params);
			$db_error = $this->db->error();
			if (!empty($db_error['code'])) {
				echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
				exit;
			}
			return $this->db->insert_id();
		}
		
	 }

	function get_all_registration_datatable($branch_id, $request, $columns){
		$requestData = $request;
		$listLimit=date('Y-m-d', strtotime('-1 days'));
		$this->db->select('saleforce_registration_list.parent_uhid, saleforce_registration_list.id,saleforce_registration_list.saleforce_id,saleforce_registration_list.api_source,saleforce_registration_list.status,saleforce_registration_list.created_at,saleforce_registration_list.registration_id,branch.name as branch_name,registration.patient as customer_name,registration.contact_number as customer_number');
		$this->db->join('registration', 'registration.uhid = saleforce_registration_list.parent_uhid', 'LEFT');
		$this->db->join('branch', 'branch.id = registration.branch_id', 'LEFT');

		$date_range         	    = $request['columns'][1]['search']['value'];
		$filter_branch_id   		= $request['columns'][2]['search']['value'];
		$filter_registration_id   	= $request['columns'][3]['search']['value'];
		$filter_uhid   				= $request['columns'][4]['search']['value'];
		$filter_customer_name  	    = $request['columns'][5]['search']['value'];
		$filter_mobile_number  	    = $request['columns'][6]['search']['value'];  
		$filter_saleforce_id  	    = $request['columns'][7]['search']['value'];  
		$filter_api_source  	    = $request['columns'][8]['search']['value'];  
		$filter_status  	    	= $request['columns'][9]['search']['value'];  


		if(!empty($date_range) || !empty($filter_branch_id) || !empty($filter_uhid) || !empty($filter_customer_name) || !empty($filter_mobile_number) || !empty($filter_registration_id) || !empty($filter_api_source)  || !empty($filter_status) || !empty($filter_saleforce_id)){
			if (!empty($date_range)) {
                $date_range = explode(',', $date_range);
                if (isset($date_range[0]) && isset($date_range[1])) {
                    $startDate   = $date_range[0] . ' 00:00:00';
                    $endDate     = $date_range[1] . ' 23:59:59';
					$due_amounts = $this->db->where('saleforce_registration_list.created_at >=', $startDate)->where('saleforce_registration_list.created_at <=', $endDate);
                }
            }

			if(!empty($filter_branch_id)){
				$this->db->where('registration.branch_id', $filter_branch_id);
			}
			if(!empty($filter_registration_id)){
				$this->db->where('registration.id', $filter_registration_id);
			}
			if(!empty($filter_uhid)){
				$this->db->where('saleforce_registration_list.parent_uhid', $filter_uhid);
			}
			if(!empty($filter_customer_name)){
				$this->db->like('registration.patient', $filter_customer_name);
			}
			if(!empty($filter_mobile_number)){
				$this->db->like('registration.contact_number', $filter_mobile_number);
			}

			if(!empty($filter_saleforce_id)){
				$this->db->where('saleforce_registration_list.saleforce_id', $filter_saleforce_id);
			}
			if(!empty($filter_api_source)){
				$this->db->where('saleforce_registration_list.api_source', $filter_api_source);
			}
			
			if(!empty($filter_status)){
				$this->db->where('saleforce_registration_list.status', $filter_status);
			}
			
			
			
		}


		$totalRecordQuery 	= clone $this->db;
		$totalRecord 		= $totalRecordQuery->get('saleforce_registration_list')->num_rows();


		$all_registrations = $this->db->order_by('saleforce_registration_list.id', 'desc')
			->limit($request['length'], $request['start'])
			->get('saleforce_registration_list')
			->result_array();

		//echo $this->db->last_query();die;

		$db_error = $this->db->error();
		
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}

		return [
			'result' => $all_registrations,
			'totalRecord' => $totalRecord
		];
	}
	


	function get_all_prebooking_datatable($branch_id, $request, $columns){
		$requestData = $request;
		$listLimit=date('Y-m-d', strtotime('-1 days'));
		$this->db->select('saleforce_pre_booking_list.*,branch.name as branch_name,pre_booking.patient as customer_name,pre_booking.contact_number as customer_number');
		$this->db->join('pre_booking', 'pre_booking.uhid = saleforce_pre_booking_list.parent_uhid', 'LEFT');
		$this->db->join('branch', 'branch.id = pre_booking.branch_id', 'LEFT');

		$date_range         	    = $request['columns'][1]['search']['value'];
		$filter_branch_id   		= $request['columns'][2]['search']['value'];
		$filter_registration_id   	= $request['columns'][3]['search']['value'];
		$filter_uhid   				= $request['columns'][4]['search']['value'];
		$filter_customer_name  	    = $request['columns'][5]['search']['value'];
		$filter_mobile_number  	    = $request['columns'][6]['search']['value'];  
		$filter_saleforce_id  	    = $request['columns'][7]['search']['value'];  
		$filter_api_source  	    = $request['columns'][8]['search']['value'];  
		$filter_status  	    	= $request['columns'][9]['search']['value'];  


		if(!empty($date_range) || !empty($filter_branch_id) || !empty($filter_uhid) || !empty($filter_customer_name) || !empty($filter_mobile_number) || !empty($filter_registration_id) || !empty($filter_api_source)  || !empty($filter_status) || !empty($filter_saleforce_id)){
			if (!empty($date_range)) {
                $date_range = explode(',', $date_range);
                if (isset($date_range[0]) && isset($date_range[1])) {
                    $startDate   = $date_range[0] . ' 00:00:00';
                    $endDate     = $date_range[1] . ' 23:59:59';
					$due_amounts = $this->db->where('saleforce_pre_booking_list.created_at >=', $startDate)->where('saleforce_pre_booking_list.created_at <=', $endDate);
                }
            }

			if(!empty($filter_branch_id)){
				$this->db->where('pre_booking.branch_id', $filter_branch_id);
			}
			if(!empty($filter_registration_id)){
				$this->db->where('pre_booking.id', $filter_registration_id);
			}
			if(!empty($filter_uhid)){
				$this->db->where('pre_booking.patient_uhid', $filter_uhid);
			}
			if(!empty($filter_customer_name)){
				$this->db->like('pre_booking.patient', $filter_customer_name);
			}
			if(!empty($filter_mobile_number)){
				$this->db->like('pre_booking.contact_number', $filter_mobile_number);
			}

			if(!empty($filter_saleforce_id)){
				$this->db->where('saleforce_pre_booking_list.saleforce_id', $filter_saleforce_id);
			}
			if(!empty($filter_api_source)){
				$this->db->where('saleforce_pre_booking_list.api_source', $filter_api_source);
			}
			
			if(!empty($filter_status)){
				$this->db->where('saleforce_pre_booking_list.status', $filter_status);
			}
			
			
			
		}


		$totalRecordQuery 	= clone $this->db;
		$totalRecord 		= $totalRecordQuery->get('saleforce_pre_booking_list')->num_rows();


		$all_prebooking = $this->db->order_by('id', 'desc')
			->limit($request['length'], $request['start'])
			->get('saleforce_pre_booking_list')
			->result_array();


		//echo $this->db->last_query();die;

		$db_error = $this->db->error();
		
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}

		return [
			'result' => $all_prebooking,
			'totalRecord' => $totalRecord
		];
	}

	function get_all_order_datatable($branch_id, $request, $columns){
		$requestData = $request;
		$listLimit=date('Y-m-d', strtotime('-1 days'));
		$this->db->select('saleforce_order_list.id,saleforce_order_list.message,saleforce_order_list.order_id,saleforce_order_list.contact_number as order_contact_no,saleforce_order_list.saleforce_order_id,saleforce_order_list.source,saleforce_order_list.order_type,saleforce_order_list.created_at ,saleforce_order_list.status,branch.name as branch_name,registration.patient as customer_name,registration.uhid,registration.contact_number as customer_number');
		$this->db->join('registration', 'registration.uhid = saleforce_order_list.uhid', 'LEFT');
		$this->db->join('branch', 'branch.id = registration.branch_id', 'LEFT');

		$date_range         	    = $request['columns'][1]['search']['value'];
		$filter_branch_id   		= $request['columns'][2]['search']['value'];
		$filter_uhid   				= $request['columns'][3]['search']['value'];
		$filter_customer_name  	    = $request['columns'][4]['search']['value'];
		$filter_mobile_number  	    = $request['columns'][5]['search']['value'];  
		$filter_saleforce_id  	    = $request['columns'][6]['search']['value'];  
		$filter_api_source  	    = $request['columns'][7]['search']['value'];  
		$filter_status  	    	= $request['columns'][8]['search']['value'];  
		$filter_order_id  	    	= $request['columns'][9]['search']['value'];  


		if(!empty($date_range) || !empty($filter_branch_id) || !empty($filter_uhid) || !empty($filter_customer_name) || !empty($filter_mobile_number) || !empty($filter_registration_id) || !empty($filter_api_source)  || !empty($filter_status) || !empty($filter_saleforce_id) || !empty($filter_order_id)){
			if (!empty($date_range)) {
                $date_range = explode(',', $date_range);
                if (isset($date_range[0]) && isset($date_range[1])) {
                    $startDate   = $date_range[0] . ' 00:00:00';
                    $endDate     = $date_range[1] . ' 23:59:59';
					$due_amounts = $this->db->where('saleforce_order_list.created_at >=', $startDate)->where('saleforce_order_list.created_at <=', $endDate);
                }
            }

			if(!empty($filter_branch_id)){
				$this->db->where('registration.branch_id', $filter_branch_id);
			}
			if(!empty($filter_order_id)){
				$this->db->where('saleforce_order_list.order_id', $filter_order_id);
			}
			if(!empty($filter_uhid)){
				$this->db->where('registration.uhid', $filter_uhid);
			}
			if(!empty($filter_customer_name)){
				$this->db->like('registration.patient', $filter_customer_name);
			}
			if(!empty($filter_mobile_number)){
				$this->db->like('saleforce_order_list.contact_number', $filter_mobile_number);
			}

			if(!empty($filter_saleforce_id)){
				$this->db->where('saleforce_order_list.saleforce_order_id', $filter_saleforce_id);
			}
			if(!empty($filter_api_source)){
				$this->db->where('saleforce_order_list.source', $filter_api_source);
			}
			
			if(!empty($filter_status)){
				$this->db->where('saleforce_order_list.status', $filter_status);
			}
			if(!empty($filter_order_type)){
				$this->db->where('saleforce_order_list.order_type', $filter_order_type);
			}
		}


		$totalRecordQuery 	= clone $this->db;
		$totalRecord 		= $totalRecordQuery->get('saleforce_order_list')->num_rows();

		$all_orders = $this->db->order_by('id', 'desc')
			->limit($request['length'], $request['start'])
			->get('saleforce_order_list')
			->result_array();
		//echo $this->db->last_query();die;
		$db_error = $this->db->error();
		
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}

		return [
			'result' => $all_orders,
			'totalRecord' => $totalRecord
		];
	}

	function get_all_api_log_datatable($request, $columns){
		$requestData = $request;
		$listLimit=date('Y-m-d', strtotime('-1 days'));
		$this->db->select('sf_api_logs.*');
		$columns = [
            0 => "id",
            1 => "end_point",
            2 => "api_source",
            3 => "api_status_code",
            4 => "status",
            5 => "created_at",
            6 => "action"
        ];
		$date_range         	    = $request['columns'][1]['search']['value'];
		$filter_end_point   		= $request['columns'][2]['search']['value'];
		$filter_api_source  	    = $request['columns'][3]['search']['value'];  
		$filter_api_status_code  	= $request['columns'][4]['search']['value'];  
		$filter_status  	    	= $request['columns'][5]['search']['value'];  


		if(!empty($date_range) || !empty($filter_end_point) || !empty($filter_api_source) || !empty($filter_api_status_code) || !empty($filter_status) ){
			if (!empty($date_range)) {
                $date_range = explode(',', $date_range);
                if (isset($date_range[0]) && isset($date_range[1])) {
                    $startDate   = $date_range[0] . ' 00:00:00';
                    $endDate     = $date_range[1] . ' 23:59:59';
					$due_amounts = $this->db->where('sf_api_logs.createdAt >=', $startDate)->where('sf_api_logs.createdAt <=', $endDate);
                }
            }

			if(!empty($filter_end_point)){
				$this->db->where('sf_api_logs.end_point', $filter_end_point);
			}
			
			if(!empty($filter_api_source)){
				$this->db->where('sf_api_logs.source', $filter_api_source);
			}
			
			if(!empty($filter_status)){
				$this->db->where('sf_api_logs.status', $filter_status);
			}
			if(!empty($filter_api_status_code)){
				$this->db->where('sf_api_logs.error_code', $filter_api_status_code);
			}
			
		}


		$totalRecordQuery 	= clone $this->db;
		$totalRecord 		= $totalRecordQuery->count_all_results('sf_api_logs');


		$all_api_logs = $this->db->order_by('id', 'desc')
			->limit($request['length'], $request['start'])
			->get('sf_api_logs')
			->result_array();


		$db_error = $this->db->error();
		
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}

		return [
			'result' => $all_api_logs,
			'totalRecord' => $totalRecord
		];
	}

	function get_all_endpoint() {
		$this->db->select('end_point');
		$this->db->from('sf_api_logs');
		$this->db->group_by('end_point'); 
		$this->db->order_by('end_point', 'ASC'); 
		$query = $this->db->get();
	
		return $query->result_array(); 
	}

	public function get_registration_data($id){
		$this->db->where('id', $id);
        $result = $this->db->get('saleforce_registration_list')->row_array();
		$db_error = $this->db->error();
        if (!empty($db_error['code'])){
           echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
           exit;
        }
        return $result;
	}

   public function update_saleforce_registration($id,$params){
	$this->db->where('id',$id);
	$status = $this->db->update('saleforce_registration_list',$params);
   }

   function get_order_data($id){
	 $this->db->where('id', $id);
        $result = $this->db->get('saleforce_order_list')->row_array();
		$db_error = $this->db->error();
        if (!empty($db_error['code'])){
           echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
           exit;
        }
        return $result;
   }

   public function update_saleforce_order($id,$params){
	$this->db->where('id',$id);
	$status = $this->db->update('saleforce_order_list',$params);
   }


   public function get_all_logs_by_id($id){
	$this->db->where('id', $id);
        $result = $this->db->get('sf_api_logs')->row_array();
		$db_error = $this->db->error();
        if (!empty($db_error['code'])){
           echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
           exit;
        }
        return $result;

   }
   public function get_all_registration_by_id($id){
    $this->db->select('saleforce_registration_list.*, registration.patient as name, registration.contact_number as number, branch.name as bname, sf_api_logs.response as s_message ');
    $this->db->from('saleforce_registration_list');
    $this->db->join('registration', 'registration.uhid = saleforce_registration_list.parent_uhid', 'left');
    $this->db->join('sf_api_logs', 'sf_api_logs.post_id = saleforce_registration_list.id', 'left');
	$this->db->join('branch', 'branch.id = registration.branch_id', 'LEFT');
    $this->db->where('saleforce_registration_list.id', $id);

    $result = $this->db->get()->row_array();

    $db_error = $this->db->error();
    if (!empty($db_error['code'])){
        echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
        exit;
    }

    return $result;
}

public function get_all_order_by_id($id){
	$this->db->select('saleforce_order_list.*, registration.patient as name, registration.contact_number as number, branch.name as bname  ');
    $this->db->from('saleforce_order_list');
    $this->db->join('registration', 'registration.uhid = saleforce_order_list.uhid', 'left');
	$this->db->join('branch', 'branch.id = registration.branch_id', 'LEFT');
    $this->db->where('saleforce_order_list.id', $id);

    $result = $this->db->get()->row_array();

    $db_error = $this->db->error();
    if (!empty($db_error['code'])){
        echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
        exit;
    }

    return $result;

}
public function get_all_prebooking_by_id($id){
	$this->db->select('saleforce_pre_booking_list.*, registration.patient as name, registration.contact_number as number, branch.name as bname  ');
    $this->db->from('saleforce_pre_booking_list');
    $this->db->join('registration', 'registration.uhid = saleforce_pre_booking_list.parent_uhid', 'left');
	$this->db->join('branch', 'branch.id = registration.branch_id', 'LEFT');
    $this->db->where('saleforce_pre_booking_list.id', $id);

    $result = $this->db->get()->row_array();

    $db_error = $this->db->error();
    if (!empty($db_error['code'])){
        echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
        exit;
    }

    return $result;

}

function updateCroneStatuscrmProduct($id){
  $this->db->where('id', $id)->update('crm_master_products', array('crone' => 'Y')); 
}
function updateProductMasterCorneStatus(){
   $this->db->update('crm_master_products', array('crone' => 'N'));
}

function get_old_patient_registration($limit){
	$this->db->where("DATE(created_at) >", '2024-10-01');
	$this->db->where('saleforce_crone', 'no');
    $this->db->where('saleforce_registrationid', null);
	$this->db->limit($limit);
	//$this->db->limit(10);
	$this->db->order_by('id', 'acs');
    $result = $this->db->get('registration')->result_array();
	//echo $this->db->last_query();
	$db_error = $this->db->error();
	if (!empty($db_error['code'])){
		echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
		exit;
	}
	return $result;
} 

public function count_duplicate_null_salesforce_ids() {
	$sql = "
        SELECT COUNT(*) as count
        FROM saleforce_registration_list AS a
        WHERE a.saleforce_id IS NULL
          AND a.parent_uhid IN (
            SELECT parent_uhid
            FROM saleforce_registration_list
            GROUP BY parent_uhid
            HAVING COUNT(*) > 1
               AND SUM(CASE WHEN saleforce_id IS NOT NULL THEN 1 ELSE 0 END) > 0
        );
    ";

    $query = $this->db->query($sql);
    return $query->row()->count; 

}

function save_qr($params){
	$this->db->insert('sf_payu_dbqr',$params);
	$id = $this->db->insert_id();
	$db_error = $this->db->error();
	if (!empty($db_error['code'])){
		echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
		exit;
	}
	return $id;
}

 public function get_order_detail($sf_order_id) {
	$this->db->where('api_source','S2H');
	$this->db->where('sf_order_id',$sf_order_id);
	$result = $this->db->get('orders')->row_array();
	$db_error = $this->db->error();
	if (!empty($db_error['code'])){
		echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
		exit;
	}
	return $result;
 }

public function get_order($id) {
	$this->db->where('id',$id);
	$result = $this->db->get('orders')->row_array();
	$db_error = $this->db->error();
	if (!empty($db_error['code'])){
		echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
		exit;
	}
	return $result;
 }
 
 public function get_data() {
    $startDate = '2025-05-05';
    $endDate = date('Y-m-d');
    $this->db->where('source', 'S2H');
    $this->db->where('end_point', 'add_registration');
    $this->db->where('error_code', '200');
     $this->db->where('status', 'success');
    $this->db->where('DATE(createdAt) >=', $startDate);
    $this->db->where('DATE(createdAt) <=', $endDate);
    $result = $this->db->get('sf_api_logs')->result_array();
    $db_error = $this->db->error();
    if (!empty($db_error['code'])) {
        echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
        exit;
    }
    return $result;
}

public function get_hiims_old_service_order($limit){
   $this->db->select('orders.*, patient_invoices.year,patient_invoices.month,patient_invoices.serial_no,services.category as service_category,services.sub_category as service_sub_category');
   $this->db->join('patient_invoices', 'patient_invoices.order_id = orders.id', 'left');
   $this->db->join('order_product', 'order_product.order_id=orders.id', 'LEFT');
   $this->db->join('services', 'services.product_id = order_product.product_id AND services.branch_id = orders.branch_id', 'LEFT');
   $this->db->where("DATE(orders.created_at) >", '2026-06-01');
   $this->db->where('orders.saleforce_crone','no');
   $this->db->where('orders.sell_type','service');
   $this->db->where('orders.delivery_status','delivered');
   $this->db->order_by('id', 'acs');
   $this->db->limit($limit);
   //$this->db->limit(50);
   $result = $this->db->get('orders')->result_array();
   $db_error = $this->db->error();
   if (!empty($db_error['code'])){
	 echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
	 exit;
   }
   return $result;
 }

 	public function get_hiims_today_service_order($limit){
    	$this->db->select('orders.*, pi.patient_id, pi.patient_type as patient_data,pi.year,pi.month,pi.serial_no,services.category as service_category,services.sub_category as service_sub_category');
		$this->db->from('orders');
		$this->db->join('patient_invoices as pi', 'pi.order_id = orders.id', 'left');
		$this->db->join('order_product', 'order_product.order_id=orders.id', 'LEFT');
        $this->db->join('services', 'services.product_id = order_product.product_id AND services.branch_id = orders.branch_id', 'LEFT');
		$this->db->where('DATE(orders.created_at)', date('Y-m-d'));
		$this->db->where('orders.saleforce_crone', 'no');
		$this->db->where('orders.sell_type', 'service');
		$this->db->where('orders.order_type', 'retail');
		$this->db->where('orders.delivery_status', 'delivered');
		$this->db->limit($limit);
		$result = $this->db->get()->result_array();
		$db_error = $this->db->error();
        if (!empty($db_error['code'])){
           echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
           exit;
        }
        return $result;

    }


	public function get_hiims_order_byid($id){
      	//$this->db->where('DATE(created_at)', date('Y-m-d'));
      	$this->db->where("id", $id);
        $result = $this->db->get('orders')->result_array();
		$db_error = $this->db->error();
        if (!empty($db_error['code'])){
           echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
           exit;
        }
        return $result;
    }
	public function get_failed_registration_on_salesforce() {
		$this->db->select('registration_id');
		$this->db->from('saleforce_registration_list');
		$this->db->where('api_source', 'H2S');
		$this->db->where('status', 'failed');

		// Write subquery manually
		$this->db->where("registration_id NOT IN (SELECT registration_id FROM saleforce_registration_list WHERE status = 'success')", NULL, FALSE);
		$this->db->group_by('registration_id');

		$query = $this->db->get();
		$result = $query->result_array();

		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}

		return $result;
	}
	


	public function get_registration_detail($registration_id) {
		// First, get the registration record
		$this->db->select('registration.*, sf_api_logs.response,sf_api_logs.id as sf_id, saleforce_registration_list.registration_id as rlist_id,sf_api_logs.createdAt as created_date');
		$this->db->from('registration');
		$this->db->join('saleforce_registration_list', 'saleforce_registration_list.registration_id = registration.id', 'left');
		$this->db->join('sf_api_logs', 'sf_api_logs.post_id = saleforce_registration_list.id', 'left');
		$this->db->where('registration.id', $registration_id);
		$this->db->where('sf_api_logs.end_point', 'create-account');
		$registrationQuery = $this->db->get();
		
		// Error handling
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			log_message('error', 'Database error [' . $db_error['code'] . ']: ' . $db_error['message']);
			show_error('A database error occurred. Please try again later.');
			return;
		}

		$registration = $registrationQuery->row_array();

		if (empty($registration)) {
			return []; 
		}

		if (!empty($registration['response']) && strpos($registration['response'], 'not found for field Area_Id__c') !== false) {
        	$pincode = $registration['pin_code'];

			if (!empty($pincode)) {
				// Get area details based on pin code
				$this->db->select('*');
				$this->db->from('area');
				$this->db->where('pincode', $pincode);
				$areaQuery = $this->db->get();

				$areaData = $areaQuery->result_array();
				$registration['area_by_pincode'] = $areaData;
			}
    	}

		// Now fetch all orders where contact_no or patient_uhid match
		$this->db->select('*');
		$this->db->from('orders');
		$this->db->where('contact_no', $registration['contact_number']);
		$this->db->or_where('patient_uhid', $registration['uhid']);
		//$this->db->limit(1);
		$ordersQuery = $this->db->get();

		$orders = $ordersQuery->result_array();

		// Merge orders into registration
		$registration['orders'] = $orders;

		return $registration;
	}

	public function update_registration_order($data, $area_id) {
		$registration_updated = false;
		$order_updated_count  = 0;

		$registration_id = $data['id'];
        
		if (!empty($data['orders']) && is_array($data['orders'])) {

			
			foreach ($data['orders'] as $order) {
				if($data['area_id'] == $order['area_id']){
					if (empty($order['sf_order_id'])) {
						$this->db->where('id', $order['id']);
						$this->db->update('orders', [
							'area_id'         => $area_id,
							'saleforce_crone' => 'no',
							'api_source'      => null
						]);
						$order_updated_count++;
					}
				}
			}
		}

		if (empty($data['saleforce_registrationid'])) {
			$this->db->where('id', $registration_id);
			$this->db->update('registration', ['area_id' => $area_id]);
			$registration_updated = true;
		}

		
		

		$failedLogData = $this->getfailedRecord($registration_id);
		if (!empty($failedLogData) && is_array($failedLogData)) {
			 foreach($failedLogData as $item){
				if(!empty($item['registration_id'])){
					$this->db->where('registration_id', $registration_id);
					$this->db->where('status', 'failed');
					$this->db->delete('saleforce_registration_list');
				}
				if(!empty($item['s_logid'])){
					$this->db->where('id', $item['s_logid']);
					$this->db->where('status', 'failed');
					$this->db->delete('sf_api_logs');
				}
			 }
		}


		return [
			'registration_updated' => $registration_updated,
			'orders_updated'       => $order_updated_count
		];
	}


	public function getfailedRecord($registration_id) {
		$this->db->select('saleforce_registration_list.registration_id, sf_api_logs.id as s_logid, sf_api_logs.status, sf_api_logs.end_point');
		$this->db->from('saleforce_registration_list');
		$this->db->join('sf_api_logs', 'sf_api_logs.post_id = saleforce_registration_list.id', 'left');
		$this->db->where('saleforce_registration_list.registration_id', $registration_id);
		$this->db->where('sf_api_logs.status', 'failed');
		$this->db->where('saleforce_registration_list.status', 'failed');

		return $this->db->get()->result_array();
	}


	public function get_hiims_order_treatment_type(){
		$this->load->database('slave', TRUE);
	    $this->db->select('orders.id, orders.sf_order_id, patient.patient_id, patient.type as patient_type, appointment.id as app_patient_id');
        $this->db->from('orders');
        $this->db->join('patient_invoices as pi', 'pi.order_id = orders.id', 'left');
        $this->db->join('patient', 'patient.id = pi.patient_id', 'left');
        $this->db->join('appointment', 'appointment.id = pi.patient_id', 'left');
        $this->db->join('salesforce_treatment_type as stt', 'stt.order_id = orders.id', 'left'); // fixed 'order.id' typo
        $this->db->where("DATE(orders.created_at) >", '2024-10-01');
		$this->db->where("DATE(orders.created_at) <", '2025-07-25');
        $this->db->where('orders.saleforce_crone', 'yes');
        $this->db->where('orders.sell_type', 'product');
        // $this->db->where('orders.order_type', 'retail');
        $this->db->where('orders.delivery_status', 'delivered');
        $this->db->where('pi.patient_type !=', 'free_medicine');
        $this->db->where('stt.order_id IS NULL');
        $this->db->limit(50);
        $result = $this->db->get()->result_array();

		$db_error = $this->db->error();
        if (!empty($db_error['code'])){
           echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
           exit;
        }
        return $result;
    }

   public function addOrderTratmentType($params){
     	$this->db->insert('salesforce_treatment_type',$params);
	    $id = $this->db->insert_id();
	    $db_error = $this->db->error();
	    if(!empty($db_error['code'])){
		 echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
		 exit;
	    }
  	    return $id; 
      }

	  public function get_hiims_patient_discharge_list(){
        $this->load->database('slave', TRUE);
	    $this->db->select('patient_discharge.id, patient_discharge.uhid, patient_discharge.created_at,registration.saleforce_registrationid');
        $this->db->from('patient_discharge');
        $this->db->join('registration', 'registration.uhid = patient_discharge.uhid', 'left');
      	//$this->db->where("DATE(patient_discharge.created_at)", date('Y-m-d'));
		$this->db->where("DATE(patient_discharge.created_at) >", '2026-10-01');
		$this->db->where("patient_discharge.saleforce_cron", 'no');
		$this->db->where("registration.saleforce_registrationid !=", '');
        $this->db->limit(300);
        $result = $this->db->get()->result_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
        if (!empty($db_error['code'])){
           echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
           exit;
        }
        return $result;

	  }

	  function update_discharge_crone($id){
		$this->db->where('id', $id)->update('patient_discharge', array('saleforce_cron' => 'yes')); 
	  }


	function get_all_orders_status($limit = null){
		$this->db->from('orders');
		$this->db->where("DATE(created_at) >", '2024-10-01');
		//$this->db->where("DATE(created_at) >=", '2024-12-01');
    	//$this->db->where("DATE(created_at) <=", '2024-12-31');
		$this->db->where('response_id !=', '');
		$this->db->where('sf_order_id !=', '');

		$count = $this->db->count_all_results('', false); 

		$this->db->select('id, response_id, sf_order_id, delivery_status');
		if (!empty($limit)) {
			$this->db->limit($limit);
		}
		$this->db->order_by('id', 'asc');
		$result = $this->db->get()->result_array();

		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}

		return [
			'total' => $count,
			'data'  => $result
		];
	}

	public function get_order_verify_data($limit = null, $type = 'salesforce'){
		if ($type === 'salesforce') {
			$this->db->where('old_saleforce_order_status IS NULL', null, false);
		} elseif ($type === 'kansoft') {
			$this->db->where('old_kansoft_order_status IS NULL', null, false);
		} else {
			return [];
		}



		if (!empty($limit)) {
			$this->db->limit((int) $limit);
		}

		$result = $this->db->get('order_status_verify')->result_array();

		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			log_message('error', 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message']);
			return [];
		}

		return $result;
	}

  	/** function to update retail order status
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_hiims_order($orderId,$OrderData){
        $this->db->where('id',$orderId);
		$this->db->where('saleforce_crone !=','yes');
        $status = $this->db->update('orders',$OrderData);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }

/** Hiims to SF patient data synch 
	 * Get Today appointment
	 */
     function get_today_opd_list(){
         $logsUHID = $this->db->select('uhid')->get_where('sf_account_update_logs',array('section'=>'opd','created_date'=>date('Y-m-d')))->result_array();
         $uhidList = array_column($logsUHID, 'uhid');
         //get today appointment data
       	$this->db->select('appointment.*,branch.name as branch_name,doctor.name as doctor_name,doctor.emp_id as d_emp_id,dig.name as diagnosis_name,
	  	                  reg.patient,reg.gender,reg.age,reg.pin_code,reg.city,reg.state,reg.country,reg.occupation,reg.jshealth_card_no,reg.created_at as registration_date,
	  	                  reg.saleforce_registrationid, pi.order_id as opd_order_id,pi.amount_with_tax as opd_orderPrice,pi.created as opd_order_date');
		$this->db->join('branch', 'branch.id=appointment.branch_id', 'left');
		$this->db->join('doctor', 'doctor.id=appointment.doctor_id', 'left');
		$this->db->join('diagnosis as dig', 'dig.id=appointment.diagnosis', 'left');
		$this->db->join('registration as reg', 'reg.uhid=appointment.uhid', 'left');
		$this->db->join('patient_invoices as pi', "pi.patient_id = appointment.patient_id AND pi.patient_type = 'opd' AND pi.amount_with_tax IN (300, 500)",'left');
	    if(!empty($uhidList)){
	    $this->db->where_not_in('appointment.uhid', $uhidList);
	    }
	    $this->db->where('reg.saleforce_registrationid IS NOT NULL', NULL, FALSE);
	    $this->db->where('appointment.date_app', date('Y-m-d', strtotime('-1 day')));
	    $this->db->order_by('appointment.id', 'DESC');
        $this->db->limit(50);
	    $result = $this->db->get('appointment')->result_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
    
    function patientHealthCardJourney($uhid = ""){
        if($uhid){
            $this->db->select("
                aca.uhid, 
                aca.card, 
                aca.assign_date, 
                SUM(CASE WHEN apt.entry = 'credit' THEN apt.coins ELSE 0 END) as earn, 
                MAX(CASE WHEN apt.entry = 'credit' THEN apt.created_at END) AS earn_last_date,

                SUM(CASE WHEN apt.entry = 'debit' AND apt.slug_type != 'expired_to' THEN apt.coins ELSE 0 END) as redeem, 
                MAX(CASE WHEN apt.entry = 'debit' AND apt.slug_type != 'expired_to' THEN apt.created_at END) AS redeem_last_date,

                SUM(CASE WHEN apt.entry = 'debit' AND apt.slug_type = 'expired_to' THEN apt.coins ELSE 0 END) as expired,
                MAX(CASE WHEN apt.entry = 'debit' AND apt.slug_type = 'expired_to' THEN apt.created_at END) AS expired_last_date,

                SUM(CASE WHEN apt.entry = 'credit' AND apt.slug_type = 'radiology_to' THEN apt.coins ELSE 0 END) as chandan_lab_coins, 

                MAX(CASE WHEN apt.entry = 'credit' THEN apt.slug_type END) AS Source_of_point_earn,
                MAX(CASE WHEN apt.entry = 'debit' AND apt.slug_type != 'expired_to' THEN apt.slug_type END) AS Source_of_point_redeem,
                
                SUM(
                    CASE
                        WHEN entry='credit' THEN coins
                        WHEN entry='debit' THEN -coins
                        ELSE 0
                    END
                ) AS balance,
                apt.order_id as last_redeem_order_id
            ");
            $this->db->from('arogya_card_assign as aca');
            $this->db->join('arogya_point_transaction as apt', 'apt.uhid = aca.uhid', 'left');
            $this->db->where('aca.uhid', $uhid);
            $this->db->group_by('aca.uhid');
            $result = $this->db->get()->row_array();
            return $result;
            
        }

    }
    
    function get_active_ipd_daycare_list(){
        $logsUHID = $this->db->select('uhid')->get_where('sf_account_update_logs',array('section'=>'ipd','created_date'=>date('Y-m-d')))->result_array();
        $uhidList = array_column($logsUHID, 'uhid');
      
        $listLimit=date('Y-m-d'.' 00:00:00', strtotime('-30 days'));
	  	$this->db->select('patient.*,doctor.name as doctor_name,doctor.emp_id as d_emp_id,dig.name as diagnosis_name,
	  	                  ppk.package_name,ppk.total_days,prm.room_id,room.room_type,reg.jshealth_card_no,reg.created_at as registration_date,
	  	                  reg.saleforce_registrationid,app.created_at as opd_date');
		$this->db->join('doctor', 'doctor.id=patient.doctor_id', 'left');
		$this->db->join('diagnosis as dig', 'dig.id=patient.diagnosis', 'left');
		$this->db->join('patient_package as ppk', 'ppk.patient_id=patient.id', 'left');
		$this->db->join('patient_room as prm', 'prm.patient_id=patient.id', 'left');
		$this->db->join('room', 'room.id=prm.room_id', 'left');
		$this->db->join('registration as reg', 'reg.uhid=patient.uhid', 'left');
		$this->db->join('appointment as app', 'app.id=patient.patient_opd_id', 'left');
		 if(!empty($uhidList)){
	    $this->db->where_not_in('patient.uhid', $uhidList);
	    }
	    $this->db->where('reg.saleforce_registrationid IS NOT NULL', NULL, FALSE);
		$this->db->where('patient.created_at >',$listLimit);
		$this->db->where('patient.status','active');
		$this->db->order_by('patient.id', 'DESC');
        $this->db->limit(30);
	    $result = $this->db->get('patient')->result_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
    
    function get_patient_total_sales($uhid=-1){
      // 1. Get latest invoice details
       $this->db->select('pinv.id, branch.name AS branch_name, doctor.name AS doctor_name, doctor.emp_id AS d_emp_id,pinv.created as bill_date,
        pinv.order_id,patient_wallet.remaning_amount as wallet_balance, orders.advance_amount,orders.payment_mode,orders.payment_method,orders.transactionid,
        orders.payment_date,orders.discount_approved_by');
        $this->db->from('patient_invoices as pinv');
        $this->db->join('patient', 'patient.id = pinv.patient_id', 'left');
        $this->db->join('doctor', 'doctor.id = patient.doctor_id', 'left');
        $this->db->join('branch', 'branch.id = pinv.branch_id', 'left');
        $this->db->join('patient_wallet', 'patient_wallet.patient_id = pinv.uhid', 'left');
        $this->db->join('orders', 'orders.id = pinv.order_id', 'left');
        $this->db->where("(pinv.order_status IS NULL OR pinv.order_status <> 'cancelled')", NULL, FALSE);
        $this->db->where('pinv.uhid', $uhid);
        $this->db->order_by('pinv.id', 'DESC');
        $this->db->limit(1);
        $latest = $this->db->get()->row_array();
        
        // 2. Get sums across all matching invoices
        $this->db->select("
            SUM(CASE WHEN payment_type = 'service' THEN amount_with_tax ELSE 0 END) AS service_amount,
            SUM(CASE WHEN payment_type = 'product' THEN amount_with_tax ELSE 0 END) AS product_amount,
            SUM(discount) AS total_discount
        ");
        $this->db->from('patient_invoices');
        $this->db->where("(order_status IS NULL OR order_status <> 'cancelled')", NULL, FALSE);
        $this->db->where('uhid', $uhid);
        $sums = $this->db->get()->row_array();
        
        $result = array_merge($sums, $latest);
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
    
    function patientSSPackageDetail($uhid = ""){
        if($uhid){
            $package = $this->db->select("pwp.type as Shuddhi_Sankalp__c, pw.patient_type as Package_Type__c, pw.pending as Pending_Amount__c, pwp.discount as Discount__c, pw.payment_method as Payment_Method__c, pw.created_at as Join_Date__c, IF(pw.status = 1, 'active', 'inactive') as Status__c")
                    ->select("SUM(deposit) as Total_Amount__c")
                    ->select("MAX(pwin.order_id) as Order_Id__c")
                    ->select("IF(pwr.id IS NOT NULL, 'Yes', 'No') AS Is_Refund__c, CASE WHEN pwr.status = 0 THEN 'REQUEST' WHEN pwr.status = 1 THEN 'APPROVED' END as Refund_Status__c, pwr.reason as Refund_Reason__c ")
                    ->select("pwr.refund_amount as Refund_Amount__c, pw.staff_code as Staff_Name_Employee_Code__c, pw.expire as ExpireDate__c")
                    ->join('patient_wallet_installment as pwi', 'pwi.wallet_id = pw.id')
                    ->join('patient_wallet_package as pwp', 'pwp.id = pw.package_id')
                    ->join('patient_wallet_invoices as pwin', 'pwin.patient_wallet_id = pw.id', 'left')
                    ->join('patient_wallet_refund as pwr', 'pwr.patient_wallet_id = pw.id', 'left')
                    ->join('patient_wallet_package_codes as pwpc', 'pwpc.package_id = pw.package_id', 'left')
                    ->where('pw.patient_id', $uhid)
                    ->where('pwpc.type', 'ssp')
                    ->where('pw.status', '1')
                    ->order_by('pw.id', 'desc')
                    ->get('patient_wallet as pw')
                    ->row_array();
            return $package; 
        }

    }

    function patientMMBPackageDetail($uhid = ""){
        if($uhid){
            $package = $this->db->select("pwp.type as cgm__c, pw.pending as CGM_Pending_Amount__c, pwp.discount as CGM_Discount__c, pw.payment_method as CGM_Payment_Method__c, pw.created_at as CGM_Join_Date__c, IF(pw.status = 1, 'active', 'inactive') as CGM_Status__c")
                    ->select("SUM(deposit) as CGM_Total_Amount__c")
                    ->select("MAX(pwin.order_id) as CGM_Order_Id__c")
                    ->select("IF(pwr.id IS NOT NULL, 'Yes', 'No') AS CGM_Is_Refund__c, CASE WHEN pwr.status = 0 THEN 'REQUEST' WHEN pwr.status = 1 THEN 'APPROVED' END as CGM_Refund_Status__c, pwr.reason as CGM_Refund_Reason__c ")
                    ->select("pwr.refund_amount as CGM_Refund_Amount__c, pw.staff_code as Staff_Name_Employee_Code__c, pw.expire as CGM_Expiry_Date__c, '9000' as CGM_Service_Amount__c ")
                    ->select("pwi.deposit as CGM_Amount_Paid__c")
                    ->join('patient_wallet_installment as pwi', 'pwi.wallet_id = pw.id')
                    ->join('patient_wallet_package as pwp', 'pwp.id = pw.package_id')
                    ->join('patient_wallet_invoices as pwin', 'pwin.patient_wallet_id = pw.id', 'left')
                    ->join('patient_wallet_refund as pwr', 'pwr.patient_wallet_id = pw.id', 'left')
                    ->join('patient_wallet_package_codes as pwpc', 'pwpc.package_id = pw.package_id', 'left')
                    ->where('pw.patient_id', $uhid)
                    ->where('pwpc.type', 'mmb')
                    ->where('pw.status', '1')
                    ->order_by('pw.id', 'desc')
                    ->get('patient_wallet as pw')
                    ->row_array();
            return $package;
        }

    }
    
   function addSFAccountLogs($params){
    $this->db->insert('sf_account_update_logs',$params);
    $id = $this->db->insert_id();
	$db_error = $this->db->error();
	if (!empty($db_error['code'])){
		echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
		exit;
	}
	return $id;
    }

    function get_discharge_patient_list(){
        $logsUHID = $this->db->select('uhid')->get_where('sf_account_update_logs',array('section'=>'discharge','created_date'=>date('Y-m-d')))->result_array();
        $uhidList = array_column($logsUHID, 'uhid');
      
        $listLimit=date('Y-m-d'.' 00:00:00', strtotime('-5 days'));
	  	$this->db->select('patient_discharge.uhid,patient_discharge.discharge_date,reg.saleforce_registrationid');
	  	$this->db->join('registration as reg', 'reg.uhid=patient_discharge.uhid', 'left');
		 if(!empty($uhidList)){
	    $this->db->where_not_in('patient_discharge.uhid', $uhidList);
	    }
		$this->db->where('reg.saleforce_registrationid IS NOT NULL', NULL, FALSE);
	 	$this->db->where('patient_discharge.created_at >',$listLimit);
	 	$this->db->order_by('patient_discharge.id', 'DESC');
        $this->db->limit(30);
	    $result = $this->db->get('patient_discharge')->result_array();
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }


}
?>