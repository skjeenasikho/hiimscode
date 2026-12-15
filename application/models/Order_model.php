    <?php

/**
 * Author: Sandeep Kumar
 * Desc: Development
 */
class Order_model extends CI_Model
{
	protected $orders = 'orders';

    function __construct(){
        parent::__construct();
    }

    /** Get all order list
	 *
     */
    function get_all_order(){
		$listLimit=date('Y-m-d', strtotime('-1 days'));
		$branchId=$this->session->userdata('login_branch');
		$this->db->select('orders.*,branch.name as branch_name,order_update.order_id as update_order_id,order_update.status as update_status');
		$this->db->join('branch', 'branch.id=orders.branch_id', 'LEFT');
		$this->db->join('order_update', 'order_update.order_id=orders.id', 'LEFT');
	   if($branchId>0){
		 $this->db->group_start();
		 $this->db->where('orders.branch_id', $branchId);
		 $this->db->or_where('orders.franchise_id', $branchId);
		 $this->db->group_end();
		 $this->db->where('orders.created_at >',$listLimit.' 23:59:59');
       }else{
        $adminLimite = date('Y-m-d',strtotime('-1 days'));
		$this->db->where('orders.created_at >',$adminLimite.' 23:59:59');
		}
        $this->db->order_by('orders.id', 'desc');
        $this->db->group_by('orders.id');
        $result = $this->db->get('orders')->result_array();
				//echo $this->db->last_query(); //die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
    
    function get_all_order_datatable($branch_id, $request, $columns){
		$requestData = $request;
		$listLimit=date('Y-m-d', strtotime('-1 days'));
		$this->db->select('orders.*,branch.name as branch_name,order_update.order_id as update_order_id,order_update.status as update_status');
		$this->db->join('branch', 'branch.id=orders.branch_id', 'LEFT');
		$this->db->join('order_update', 'order_update.order_id=orders.id', 'LEFT');
		$date_range         	    = $request['columns'][1]['search']['value'];
		$filter_branch_id   		= $request['columns'][2]['search']['value'];
		$filter_uhid   	    		= $request['columns'][3]['search']['value'];
		$filter_customer_name  	    = $request['columns'][4]['search']['value'];
		$filter_mobile_number  	    = $request['columns'][5]['search']['value'];  
		$filter_order_id  	        = $request['columns'][6]['search']['value'];  
		$filter_ks_order_id  	    = $request['columns'][7]['search']['value'];
		$filter_status  	    	= $request['columns'][8]['search']['value'];  
		$filter_delivery_status  	= $request['columns'][9]['search']['value'];  


		if(!empty($date_range) || !empty($filter_branch_id) || !empty($filter_uhid) || !empty($filter_customer_name) || !empty($filter_mobile_number) || !empty($patient_type) || !empty($filter_order_id) || !empty($filter_ks_order_id) || !empty($filter_delivery_status) || !empty($filter_status)){
			if (!empty($date_range)) {
                $date_range = explode(',', $date_range);
                if (isset($date_range[0]) && isset($date_range[1])) {
                    $startDate   = $date_range[0] . ' 00:00:00';
                    $endDate     = $date_range[1] . ' 23:59:59';
					$due_amounts = $this->db->where('orders.created_at >=', $startDate)->where('orders.created_at <=', $endDate);
                }
            }

			if(!empty($filter_branch_id)){
				$this->db->where('orders.branch_id', $filter_branch_id);
			}
			if(!empty($filter_uhid)){
				$this->db->where('orders.patient_uhid', $filter_uhid);
			}
			if(!empty($filter_customer_name)){
				$this->db->like('orders.customer_name', $filter_customer_name);
			}
			if(!empty($filter_mobile_number)){
				$this->db->like('orders.contact_no', $filter_mobile_number);
			}

			if(!empty($filter_order_id)){
				$this->db->where('orders.id', $filter_order_id);
			}
			if(!empty($filter_ks_order_id)){
				$this->db->where('orders.response_id', $filter_ks_order_id);
			}
			
			if(!empty($filter_status)){
				if($filter_status == 2){
					$status = 0;
				}else{
					$status = 1;
				}
				$this->db->where('orders.status', $status);
			}
			if(!empty($filter_delivery_status)){
				$this->db->where('orders.delivery_status', $filter_delivery_status);
			}
			
			if($branch_id>0){
			    $this->db->where('orders.branch_id', $branch_id);
				$this->db->or_where('orders.franchise_id', $branch_id);
			}
		}else{
			if($branch_id>0){
				$this->db->group_start();
				$this->db->where('orders.branch_id', $branch_id);
				$this->db->or_where('orders.franchise_id', $branch_id);
				$this->db->group_end();
				$this->db->where('orders.created_at >',$listLimit.' 23:59:59');
		   }else{
				$adminLimite = date('Y-m-d',strtotime('-1 days'));
				$this->db->where('orders.created_at >',$adminLimite.' 23:59:59');
			}
		}
	   
       // $this->db->order_by('orders.id', 'desc');

	   		
			
		

		$totalRecordQuery 	= clone $this->db;
		$totalRecord 		= $totalRecordQuery->get('orders')->num_rows();

		$orders = $this->db->order_by($columns[$request['order'][0]['column']], $request['order'][0]['dir'])
			->limit($request['length'], $request['start'])
			->get('orders')
			->result_array();

		//echo $this->db->last_query();die;

		$db_error = $this->db->error();
		
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}

		return [
			'result' => $orders,
			'totalRecord' => $totalRecord
		];
	}
    /** Get retail order list
	 *
     */
    function get_retail_order(){
		$branchId=$this->session->userdata('login_branch');
		if($branchId>0){
		  $this->db->where('branch_id', $branchId);
		}
		$this->db->where('order_type', 'retail');
        $this->db->order_by('id', 'desc');
        $result = $this->db->get('orders')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	   /** Get order by id
	 *@param $id - primary key to get record
	 *
     */
    function get_order($id){
		$result = $this->db->select('orders.*, walletInvoice.after_discount_amount')->from('orders')
				->join("(SELECT order_id, after_discount_amount FROM patient_wallet_invoices WHERE transaction = 0) as 	walletInvoice", "walletInvoice.order_id = orders.id", 'left')
				->where(['id'=>$id])->get()->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	  /** function to add new order
	 *@param $params - data set to add record
	 *
     */
    function add_retail_order($params){
        $this->db->insert('orders',$params);
        $order_id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $order_id;
    }

	/** function to update retail order status
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_retail_order_status($id,$params){
        $this->db->where('id',$id);
        $status = $this->db->update('orders',$params);
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }

	 /** Get all failed order list
	 *
     */
    function get_all_failed_order($branch_id){
		$this->db->where('order_type', 'retail');
	    $this->db->where('status !=', '1');
	    $this->db->where('delivery_status !=', 'cancelled');
        $this->db->where('branch_id', $branch_id);
        $this->db->order_by('id', 'desc');
        $result = $this->db->get('orders')->result_array();
    	$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	  /** function to add new order to cart
	 *@param $params - data set to add record
	 *
     */
    function add_order_to_cart($params){
        $this->db->insert('cart_orders',$params);
        $cart_order_id = $this->db->insert_id();
		//$this->db->last_query(); die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $cart_order_id;
    }

	function get_cart_order($orderId){
		$this->db->where('id', $orderId);
        $result = $this->db->get('cart_orders')->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	public function get_address_detail_by_areaid($areaid){
	    $this->db->select('area.*, tehsil.name as tehsil_name,districts.id as district_id,districts.name as districts_name,states.id as state_id,states.name as state_name,country.country as country_name');
	    $this->db->join('tehsil', 'tehsil.id=area.tehsil_id', 'left');
		$this->db->join('districts', 'districts.id=tehsil.district_id', 'left');
		$this->db->join('states', 'states.id=districts.state_id', 'left');
		$this->db->join('country', 'country.id=states.country_id', 'left');
		$this->db->where('area.id', $areaid);
		$this->db->order_by('id', 'asc');
   	    $addressArr = $this->db->get('area')->row_array();
		 if(!empty($addressArr)){

		   return $addressArr;
		 }else{
		  return false;
		 }
    }

		/** function to update patient medicine barcode status
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
	function order_medicine_barcode_update($branch_id,$product_id,$barcode){
		$this->db->where('branch_id',$branch_id);
		$this->db->where('product_id',$product_id);
		$this->db->where('barcode',$barcode);
		$this->db->where('status','active');
		$params=array('status'=>'inactive','patient_medicine_id'=>0);
        $result = $this->db->update('medicine_barcode_detail',$params);
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		if($this->db->affected_rows() > 0){
		   $status='success';
		}else{
		   $status='failed';
		}
		return $status;

	}

		/** function to update retail order status
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function remove_cart_order($id){
        $this->db->where('id',$id);
        $result = $this->db->delete('cart_orders');
		//echo $this->db->last_query(); die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

   	/** function to update retail order status
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_cart_order($cartorderId,$finalOrderDetail){
        $this->db->where('id',$cartorderId);
        $status = $this->db->update('cart_orders',$finalOrderDetail);
		//echo $this->db->last_query(); die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }

		   /** Get order by contact number and branch id
	 *@param $id - primary key to get record
	 *
     */
    function get_order_by_contact($branchId,$contact){
	    $this->db->where('branch_id', $branchId);
        $this->db->where('contact_no', $contact);
        $this->db->order_by('id', 'desc');
        $result = $this->db->get('orders')->result_array();
	    $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	  /** function to add new order
	 *@param $params - data set to add record
	 *
     */
    function add_order_product($params){
	    $this->db->insert_batch('order_product',$params);
        $order_id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $order_id;
    }


function get_order_product_detail($orderid){
	    $this->db->where('order_id', $orderid);
        $this->db->order_by('id', 'asc');
        $result = $this->db->get('order_product')->result_array();
		//echo  $this->db->last_query(); die;
	    $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
 }

	 /** Get all area name by area id
	 *
     */
	 function get_area_name_by_areaid($areaId){
	    $this->db->select('name');
		$this->db->where('id',$areaId);
	    $result = $this->db->get('area')->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result['name'];
	}


	  	/** function to update retail order status
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_order($orderId,$OrderData){
        $this->db->where('id',$orderId);
        $status = $this->db->update('orders',$OrderData);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }

	function get_order_invoice($orderid){
		$this->db->select('patient_invoices.*, orders.order_price, orders.discount,orders.patient_uhid, orders.advance_amount,orders.gender as Ogender, orders.recieved_amount, orders.contact_no as dierect_contact,orders.quantity,orders.address as client_address, branch.name as branch_name, branch.address as branch_address, branch.state as branch_state, branch.district as branch_district, branch.tehsil as branch_tehsil, branch.area as brach_area, branch.pin_code as branch_pincode, branch.gst_number, branch.state_code, branch.bank_name, branch.acc_no, branch.ifsc_code, branch.firm_name, registration.gender, registration.benificiary_id, registration.parent_name, registration.address as patient_address, registration.area as patient_area, registration.tehsil as patient_tehsil, registration.city as patient_city, registration.patient as pat_name,registration.state as patient_state, registration.pin_code as patient_pin_code,registration.contact_number as contactNo,registration.gst_number as patientGSTNumber,registration.patient_type as patientTPA, arogya_points');
	    $this->db->join('orders', 'orders.id=patient_invoices.order_id', 'LEFT');
		$this->db->join('branch', 'branch.id=patient_invoices.branch_id', 'LEFT');
		$this->db->join('registration', 'registration.uhid=patient_invoices.uhid', 'LEFT');
		$this->db->where('patient_invoices.order_id', $orderid);
		$this->db->order_by('patient_invoices.id', 'decs');
   	    $InvoiceArr = $this->db->get('patient_invoices')->row_array();
		$productDetail=$this->get_order_product_detail($orderid);
        $InvoiceArr['invoiceProduct']=$productDetail;
		//echo $this->db->last_query();
		 if(!empty($InvoiceArr)){
		   return $InvoiceArr;
		 }else{
		  return false;
		 }
	}

	function get_order_detailed_invoice($orderid) {
		$this->db->select('patient_invoices.*, orders.order_price, orders.discount,orders.patient_uhid, orders.advance_amount,orders.gender as Ogender, orders.recieved_amount, orders.contact_no as dierect_contact,orders.quantity,orders.address as client_address, branch.name as branch_name, branch.address as branch_address, branch.state as branch_state, branch.district as branch_district, branch.tehsil as branch_tehsil, branch.area as brach_area, branch.pin_code as branch_pincode, branch.gst_number, branch.state_code, branch.bank_name, branch.acc_no, branch.ifsc_code, branch.firm_name, registration.gender, registration.benificiary_id, registration.parent_name, registration.address as patient_address, registration.area as patient_area, registration.tehsil as patient_tehsil, registration.city as patient_city, registration.patient as pat_name,registration.state as patient_state, registration.pin_code as patient_pin_code,registration.contact_number as contactNo,registration.gst_number as patientGSTNumber,registration.patient_type as patientTPA, arogya_points');
	    $this->db->join('orders', 'orders.id=patient_invoices.order_id', 'LEFT');
		$this->db->join('branch', 'branch.id=patient_invoices.branch_id', 'LEFT');
		$this->db->join('registration', 'registration.uhid=patient_invoices.uhid', 'LEFT');
		$this->db->where('patient_invoices.order_id', $orderid);
		$this->db->order_by('patient_invoices.id', 'decs');
   	    $InvoiceArr = $this->db->get('patient_invoices')->row_array();

		

		$productDetail=$this->get_order_product_detailed($orderid);
        $InvoiceArr['invoiceProduct']=$productDetail;
		//echo $this->db->last_query();
		if(!empty($InvoiceArr)){
		return $InvoiceArr;
		}else{
		return false;
		}
	}

	function get_order_product_detailed($orderid) {

		$this->db->where('order_id', $orderid);
		$this->db->order_by('id', 'asc');
		$orderProducts = $this->db->get('order_product')->result_array();

		// if(__superAdmin()){

		// 	//pre($orderProducts);
			
		// 	$productId = array_values(array_unique(array_column($orderProducts, 'product_id')));
		// 	$this->db->select('included_services')->where('order_id', $orderid)
		// 		->where_in('product_id', $productId)
		// 		->where('track', 0)
		// 		->where('added_to_bill', 1)
		// 		->where('status', 'completed');
		// 	$services = $this->db->get('patient_services')->result_array();


		// 	$includeServices = [];
		// 	foreach($services as $key => $value){
		// 		$ids = explode(',', $value['included_services']);
		// 		foreach($ids as $child){
		// 			$includeServices[$child] = $child;
		// 		}
		// 	}

		// 	$includeServices = array_values($includeServices);
		// 	$this->db->select('id, service_name, service_price, COUNT(id) AS qty, order_id, product_id', false);
		// 	$this->db->where_in("id", $includeServices);
		// 	$this->db->group_by(['service_name', 'service_price']);
		// 	$inner_services = $this->db->get('patient_services')->result_array();

		// 	pre($orderProducts);
		// 	pre($inner_services);

		// 	die;

		// }


		foreach ($orderProducts as &$product) {

			$this->db->where('order_id', $orderid)
				->where('product_id', $product['product_id'])
				->where('track', 0)
				->where('added_to_bill', 1)
				->where('status', 'completed');
			$services = $this->db->get('patient_services')->row_array();
			if(empty($services)) {
				continue;
			}

			$this->db->select('id, service_name, service_price, COUNT(id) AS qty', false);
			$this->db->where("id IN ({$services['included_services']})", null, false);
			$this->db->group_by(['service_name', 'service_price']);

			$product['inner_services'] = $this->db->get('patient_services')->result_array();
		}

		
		
		return $orderProducts;
	}

	function get_order_detailed_invoice_test($orderid) {
		$this->db->select('patient_invoices.*, orders.order_price, orders.discount,orders.patient_uhid, orders.advance_amount,orders.gender as Ogender, orders.recieved_amount, orders.contact_no as dierect_contact,orders.quantity,orders.address as client_address, branch.name as branch_name, branch.address as branch_address, branch.state as branch_state, branch.district as branch_district, branch.tehsil as branch_tehsil, branch.area as brach_area, branch.pin_code as branch_pincode, branch.gst_number, branch.state_code, branch.bank_name, branch.acc_no, branch.ifsc_code, branch.firm_name, registration.gender, registration.benificiary_id, registration.parent_name, registration.address as patient_address, registration.area as patient_area, registration.tehsil as patient_tehsil, registration.city as patient_city, registration.patient as pat_name,registration.state as patient_state, registration.pin_code as patient_pin_code,registration.contact_number as contactNo,registration.gst_number as patientGSTNumber,registration.patient_type as patientTPA, arogya_points');
	    $this->db->join('orders', 'orders.id=patient_invoices.order_id', 'LEFT');
		$this->db->join('branch', 'branch.id=patient_invoices.branch_id', 'LEFT');
		$this->db->join('registration', 'registration.uhid=patient_invoices.uhid', 'LEFT');
		$this->db->where('patient_invoices.order_id', $orderid);
		$this->db->order_by('patient_invoices.id', 'decs');
   	    $InvoiceArr = $this->db->get('patient_invoices')->row_array();

		

		$productDetail=$this->get_order_product_detailed_test($orderid);
        $InvoiceArr['invoiceProduct']=$productDetail;
		//echo $this->db->last_query();
		if(!empty($InvoiceArr)){
		return $InvoiceArr;
		}else{
		return false;
		}
	}

	function get_order_product_detailed_test($orderid)
	{
		$this->db->where('order_id', $orderid);
		$this->db->order_by('id', 'asc');
		$orderProducts = $this->db->get('order_product')->result_array();

		$serviceRows = [];
		$serviceCounter = [];

		foreach ($orderProducts as &$product) {
			$product['inner_services'] = [];

			$key = $product['product_id'] . '_' .
				number_format((float) $product['unit_price'], 2, '.', '');

			// Fetch matching split parents once per product and price.
			if (!isset($serviceRows[$key])) {
				$this->db->where('order_id', $orderid)
					->where('product_id', $product['product_id'])
					->where('service_price', $product['unit_price'])
					->where('track', 0)
					->where('added_to_bill', 1)
					->where('status', 'completed')
					->where('included_services IS NOT NULL', null, false)
					->where('included_services !=', '')
					->order_by('id', 'asc');

				$serviceRows[$key] = $this->db
					->get('patient_services')
					->result_array();

				$serviceCounter[$key] = 0;
			}

			// All matching split parents have already been assigned.
			if ($serviceCounter[$key] >= count($serviceRows[$key])) {
				continue;
			}

			$services = $serviceRows[$key][$serviceCounter[$key]];
			$serviceCounter[$key]++;

			$includedIds = array_values(array_filter(
				array_map('intval', explode(',', $services['included_services'])),
				function ($id) {
					return $id > 0;
				}
			));

			if (empty($includedIds)) {
				continue;
			}

			$this->db->select(
				'MIN(id) AS id, service_name, service_price, COUNT(id) AS qty',
				false
			);
			$this->db->where_in('id', $includedIds);
			$this->db->group_by(['service_name', 'service_price']);

			$product['inner_services'] = $this->db
				->get('patient_services')
				->result_array();
		}

		unset($product);

		return $orderProducts;
	}

		function get_patient_order_invoice($orderid){
		$this->db->select('patient_invoices.*, orders.order_price, orders.discount, orders.advance_amount, orders.recieved_amount,branch.name as branch_name, branch.address as branch_address, branch.state as branch_state, branch.district as branch_district, branch.tehsil as branch_tehsil, branch.area as brach_area, branch.pin_code as branch_pincode');
	    $this->db->join('orders', 'orders.id=patient_invoices.order_id', 'LEFT');
		$this->db->join('branch', 'branch.id=patient_invoices.branch_id', 'LEFT');
		$this->db->where('patient_invoices.order_id', $orderid);
		$this->db->order_by('patient_invoices.id', 'decs');
   	    $InvoiceArr = $this->db->get('patient_invoices')->row_array();
		$productDetail=$this->get_patietn_invoice_with_product($orderid);
        $InvoiceArr['invoiceProduct']=$productDetail;
		//echo $this->db->last_query();
		 if(!empty($InvoiceArr)){
		   return $InvoiceArr;
		 }else{
		  return false;
		 }
	}

	 /** function to get invoice details and its product details
	 *@param $params - data set to add record
	 *
     */
	function get_patietn_invoice_with_product($orderid){
	    $this->db->select('patient_invoices.*, medicine.medicine_id, medicine.product_id,medicine.medicine_name,medicine.price_with_gst,medicine.price_without_gst,medicine.qty,medicine.total_with_gst,medicine.total_without_gst,medicine.gst_rate,medicine.gst_price,medicine.discount,medicine.hsn_code, medicine.medicine_type');
        $this->db->join('patient_medicine as medicine', 'medicine.invoice_id=patient_invoices.id', 'LEFT');
		$this->db->where('patient_invoices.order_id',$orderid);
		$this->db->where('patient_invoices.payment_type','product');
	    $result = $this->db->get('patient_invoices')->result_array();
		//echo "<pre>";
		//print_r($result);
		//die('zxzx');
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;

	}

function get_order_product_byid($id){
	    $this->db->where('id', $id);
        $this->db->order_by('id', 'DESC');
        $result = $this->db->get('order_product')->row_array();
	    $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
 }

 		/** function to update patient medicine barcode status
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
	function update_order_medicine_barcode_update($branch_id,$product_id,$barcode,$sales_id){
		$this->db->where('branch_id',$branch_id);
		$this->db->where('product_id',$product_id);
		$this->db->where('barcode',$barcode);
		$this->db->where('status','active');
		$params=array('status'=>'inactive','patient_medicine_id'=>0,'order_id'=>$sales_id);
        $result = $this->db->update('medicine_barcode_detail',$params);
		//echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		if($this->db->affected_rows() > 0){
		   $status='success';
		}else{
		   $status='failed';
		}
		return $status;

	}

		  	/** function to update retail order status
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_order_product($id,$productData){
        $this->db->where('id',$id);
	    $status = $this->db->update('order_product',$productData);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }

 	  /** function to add new new product with order update
	 *@param $params - data set to add record
	 *
     */
    function add_updated_order_product($params){
	    $this->db->insert('order_product',$params);
        $order_id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $order_id;
    }

	 	  /** function to add new order
	 *@param $params - data set to add record
	 *
     */
    function add_detail_to_updated_order($params){
	    $this->db->insert('order_update',$params);
        $order_id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $order_id;
    }


	  	/** function to update retail order status
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_order_push_status($orderId,$OrderData){
        $this->db->where('order_id',$orderId);
        $status = $this->db->update('order_update',$OrderData);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }
   /** Get order and update order details by id
	 *@param $id - primary key to get record
	 *
     */
    function get_update_order_detail($orderid){
		$this->db->where('order_id',$orderid);
    	$result = $this->db->get('order_update')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

/* if orderid and productid exist  */
function refund_product_exist($id)
{
	$this->db->where('order_product_id', $id);
	$result = $this->db->get('refund_product')->row_array();
	$db_error = $this->db->error();
	if (!empty($db_error['code'])){
		echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
		exit;
	}
	return $result;

}

function refund_order_exist($orderid)
{
	$this->db->where('order_id', $orderid);
	$this->db->where('created_at >=', date('Y-m-d 00:00:00'));
    $this->db->where('created_at <=', date('Y-m-d 23:59:59'));
	$result = $this->db->get('refund_order')->row_array();
	$db_error = $this->db->error();
	if (!empty($db_error['code'])){
		echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
		exit;
	}
	return $result;

}
/* END orderid and productid exist */

/* if order productid exist  */
function orderProduct($id)
{
	$this->db->where('order_id', $id);
	$result = $this->db->get('order_product')->row_array();
	$db_error = $this->db->error();
	if (!empty($db_error['code'])){
		echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
		exit;
	}
	return $result;

}
/*Get order data*/
	function fetch_order_product($id){
		$this->db->where('id', $id);
	    $result = $this->db->get('orders')->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}
/*END Get order data*/
/*Add refund Product */
	function add_refund_data($data){
		$this->db->insert('refund_product',$data);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return true;
	}
/*End Add refund Product */
/*Add refund order */
	function add_refund_order_data($data){
		$this->db->insert('refund_order',$data);
		$order_id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $order_id;
	}
/*End Add refund order */
/* Listing for REfund order and Prices */
	function display_refund_order(){
	   	$branch_id=$this->session->userdata('login_branch');
		$listLimit=date('Y-m-d', strtotime('-4 month'));
		$this->db->select ('refund_order.*,branch.name as order_branch,retBranch.name as return_branch');
		$this->db->join('orders', 'orders.id = refund_order.order_id', 'LEFT');
		$this->db->join('branch', 'branch.id = orders.branch_id', 'LEFT');
		$this->db->join('branch as retBranch', 'retBranch.id = refund_order.return_branch_id', 'LEFT');
		if($branch_id>0){
		   $this->db->where("COALESCE(NULLIF(refund_order.return_branch_id, 0), orders.branch_id) = {$this->db->escape($branch_id)}", NULL, FALSE);
		 //$this->db->where('orders.branch_id', $branch_id);
		}
		$this->db->where('refund_order.created_at >',$listLimit.' 23:59:59');
		$this->db->order_by('refund_order.id', 'desc');
		$query = $this->db->get('refund_order')->result();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $query;
	}
/* END Listing for REfund order and Prices */

/* Listing for refund product */
	function display_refund_product($orderid)
	{
		$this->db->join('order_product as op', 'op.order_id = refund_product.orders_id', 'LEFT');
		$this->db->where('refund_product.orders_id', $orderid);
		$this->db->where('op.product_id = refund_product.products_id');
		$this->db->group_by('refund_product.id');
		$result = $this->db->get('refund_product')->result();
		// echo $this->db->last_query();die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;

	}

/* END Listing for refund product */

	function update_refund_order($orderId,$OrderData){
		$this->db->where('order_id',$orderId);
		$status = $this->db->update('refund_order',$OrderData);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
	}
	function update_refund_products($orderId,$OrderData){
		$this->db->where('orders_id',$orderId);
		$status = $this->db->update('refund_product',$OrderData);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
	}

	function update_cancel_product_barcode($product_id,$barcode){
		$this->db->where('product_id',$product_id);
		$this->db->where('barcode',$barcode);
		$updData=array('status'=>'active','patient_medicine_id'=>'0','order_id'=>'0');
		$status = $this->db->update('medicine_barcode_detail',$updData);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
	}

		/*Get order data*/
	function fetch_order_patient_uhid($uhid){
		$this->db->where('patient_uhid', $uhid);
        $this->db->where('status !=', '2');
		$this->db->where('delivery_status !=', 'cancelled');
	    $result = $this->db->get('orders')->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

	function convert_number_to_word($number){
        $giga = floor($number / 100000);
        // Millions (giga)
        $number -= $giga * 100000;
        $kilo = floor($number / 1000);
        // Thousands (kilo)
        $number -= $kilo * 1000;
        $hecto = floor($number / 100);
        // Hundreds (hecto)
        $number -= $hecto * 100;
        $deca = floor($number / 10);
        // Tens (deca)
        $n = $number % 10;
        // Ones
        $result = "";
        if ($giga)
        {
            $result .= $this->convert_number_to_word($giga) .  " Lac";
        }
        if ($kilo)
        {
            $result .= (empty($result) ? "" : " ") .$this->convert_number_to_word($kilo) . " Thousand";
        }
        if ($hecto)
        {
            $result .= (empty($result) ? "" : " ") .$this->convert_number_to_word($hecto) . " Hundred";
        }
        $ones = array("", "One", "Two", "Three", "Four", "Five", "Six", "Seven", "Eight", "Nine", "Ten", "Eleven", "Twelve", "Thirteen", "Fourteen", "Fifteen", "Sixteen", "Seventeen", "Eightteen", "Nineteen");
        $tens = array("", "", "Twenty", "Thirty", "Fourty", "Fifty", "Sixty", "Seventy", "Eigthy", "Ninety");
        if ($deca || $n) {
            if (!empty($result))
            {
                $result .= " and ";
            }
            if ($deca < 2)
            {
                $result .= $ones[$deca * 10 + $n];
            } else {
                $result .= $tens[$deca];
                if ($n)
                {
                    $result .= "-" . $ones[$n];
                }
            }
        }
        if (empty($result))
        {
            $result = "zero";
        }
        return $result;
    }
	
		/** function to delete pending order
	 *@param $id - primary key to delete record
	 *
     */
    function delete_pending_order($order_id){
        $this->db->query('SET FOREIGN_KEY_CHECKS=0');
        //$status=$this->db->delete('orders',array('id'=>$order_id,'delivery_status'=>'pending'));
		$status = $this->db->where('id', $order_id)->update('orders', ['delivery_status' => 'cancelled','cancel_by'=>$loginUserID,'delivery_remark'=>'pending order deleted']);
		if($status){
		//$this->db->delete('order_product',array('order_id'=>$order_id));
		//$this->db->delete('patient_invoices',array('order_id'=>$order_id));
		$this->db->where('order_id', $order_id)->update('patient_invoices', ['order_status' => 'cancelled',]);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		$this->db->query('SET FOREIGN_KEY_CHECKS=1');
		return 'yes';
		}else{
		return 'no'; 	
		}
    }
	
		/** function to delete pending patient product
	 *@param $id - primary key to delete record
	 *
     */
    function delete_pending_order_patient_product($order_id){
        $status = $this->db->delete('patient_medicine',array('order_id'=>$order_id));
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }
	
			/** function to delete pending patient service
	 *@param $id - primary key to delete record
	 *
     */
    function delete_pending_order_patient_service($order_id){
        $status = $this->db->delete('patient_services',array('order_id'=>$order_id));
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }
	
   /** Get all pending order list
	 *
     */
    function get_all_pending_order(){
		$branchId=$this->session->userdata('login_branch');
		$this->db->select('orders.*,branch.name as branch_name,order_update.order_id as update_order_id,order_update.status as update_status');
		$this->db->join('branch', 'branch.id=orders.branch_id', 'LEFT');
        $this->db->join('order_update', 'order_update.order_id=orders.id', 'LEFT');		
		if($branchId>0){
		  $this->db->where('orders.branch_id', $branchId);
	     }
		$this->db->where('orders.delivery_status', 'pending');
	    $this->db->order_by('orders.id', 'desc');
        $result = $this->db->get('orders')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
    
    	   /** Get get_non delivered cod order list
	 *
     */
    function get_non_delivered_cod_order(){
		$this->db->select('id, branch_id, response_id, delivery_status');
		$this->db->where('delivery_status !=', 'cancelled');
        $this->db->where('delivery_status !=', 'delivered');		
		$this->db->where('order_type !=', 'retail');
        $this->db->where('sell_type', 'product');
        $this->db->order_by('id', 'desc');
        $result = $this->db->get('orders')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
	 function get_patient_due_amount_datatable($branch_id, $request, $columns){
			$requestData = $request;
			$this->db->select('patient_due_amount.*, branch.name as branch_name, users.name as added_by_name');
			$this->db->join('branch', 'branch.id=patient_due_amount.branch_id', 'LEFT');
			$this->db->join('users', 'users.id=patient_due_amount.added_by', 'LEFT');		
			//$listLimit=date('Y-m-d', strtotime('-1 month'));
			 if($branch_id > 0){
			  $this->db->where('patient_due_amount.branch_id', $branch_id);
			 }
			//$this->db->where('patient_due_amount.created_at >',$listLimit.' 23:59:59');	
			//$result = $this->db->get('patient_due_amount')->result_array();

			$date_range         		= $request['columns'][1]['search']['value'];
			$filter_branch_id   		= $request['columns'][2]['search']['value'];
			$filter_uhid   	    		= $request['columns'][3]['search']['value'];
			$filter_customer_name  	    = $request['columns'][4]['search']['value'];
			$filter_mobile_number  	    = $request['columns'][5]['search']['value'];  
			$filter_order_id  	        = $request['columns'][6]['search']['value'];  
			$filter_status       	    = $request['columns'][7]['search']['value'];  
			$filter_order_amount  	    = $request['columns'][8]['search']['value'];  
			$filter_patient_panel  	    = $request['columns'][9]['search']['value'];  
			 if (!empty($date_range)) {
                $date_range = explode(',', $date_range);
                if (isset($date_range[0]) && isset($date_range[1])) {
                    $startDate   = $date_range[0] . ' 00:00:00';
                    $endDate     = $date_range[1] . ' 23:59:59';
					$due_amounts = $this->db->where('patient_due_amount.created_at >=', $startDate)->where('patient_due_amount.created_at <=', $endDate);
                }
            }

			if(!empty($filter_branch_id)){
				$this->db->where('patient_due_amount.branch_id', $filter_branch_id);
			}
			if(!empty($filter_uhid)){
				$this->db->where('patient_due_amount.uhid', $filter_uhid);
			}
			if(!empty($filter_customer_name)){
				$this->db->like('patient_due_amount.patient_name', $filter_customer_name);
			}
			if(!empty($filter_mobile_number)){
				$this->db->like('patient_due_amount.contact_number', $filter_mobile_number);
			}

			if(!empty($filter_order_id)){
				$this->db->where('patient_due_amount.order_id', $filter_order_id);
			}
			if(!empty($filter_status)){
				$this->db->where('patient_due_amount.status', $filter_status);
			}
			if(!empty($filter_order_amount)){
				$this->db->where('patient_due_amount.order_amount', $filter_order_amount);
			}
			if(!empty($filter_patient_panel)){
				$this->db->where('patient_due_amount.patient_panel LIKE', "{$filter_patient_panel}%");
			}

			$totalRecordQuery 	= clone $this->db;

			$totalRecord 		= $totalRecordQuery->count_all_results('patient_due_amount');

			$due_amounts = $this->db->order_by($columns[$request['order'][0]['column']], $request['order'][0]['dir'])
				->limit($request['length'], $request['start'])
				->get('patient_due_amount')
				->result_array();

			$db_error = $this->db->error();
			
			if (!empty($db_error['code'])) {
				echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
				exit;
			}

			return [
				'result' => $due_amounts,
				'totalRecord' => $totalRecord
			];


			

		}
    	/*get patient due amount */
		function get_patient_due_amount(){
			$this->db->select('patient_due_amount.*, branch.name as branch_name, users.name as added_by_name');
			$this->db->join('branch', 'branch.id=patient_due_amount.branch_id', 'LEFT');
			$this->db->join('users', 'users.id=patient_due_amount.added_by', 'LEFT');		
			$listLimit=date('Y-m-d', strtotime('-1 month'));
			$branchId=$this->session->userdata('login_branch');
			 if($branchId>0){
			  $this->db->where('patient_due_amount.branch_id', $branchId);
			 }
			$this->db->where('patient_due_amount.created_at >',$listLimit.' 23:59:59');
			$this->db->where('patient_due_amount.status', 'pending');		
			$this->db->order_by('patient_due_amount.id', 'ASC');
			$result = $this->db->get('patient_due_amount')->result_array();
			//echo $this->db->last_query();
			$db_error = $this->db->error();
			if (!empty($db_error['code'])){
				echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
				exit;
			}
			return $result;
		}
	
		/*Add patient due amount */
		function add_patient_due_amount($data){
			$this->db->insert('patient_due_amount',$data);
			$db_error = $this->db->error();
			if (!empty($db_error['code'])){
				echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
				exit;
			}
			return true;
		}
		
		function update_patient_due_amount($id,$params){
			$this->db->where('id',$id);
			$status = $this->db->update('patient_due_amount',$params);
			$db_error = $this->db->error();
			if (!empty($db_error['code'])){
				echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
				exit;
			}
			return $status;
		}
		
			   /** Get get due amount by id
		 *
		 */
		function get_due_amount_byid($id){
			$this->db->where('id', $id);
			$this->db->order_by('id', 'desc');
			$result = $this->db->get('patient_due_amount')->row_array();
			$db_error = $this->db->error();
			if (!empty($db_error['code'])){
				echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
				exit;
			}
			return $result;
		}
	   
	    function show_due_amount_by_contact($contact){
		   $this->db->select('contact_number,due_amount, SUM(due_amount) as t');
		   $this->db->where('contact_number',$contact);
		   $this->db->where('status','pending');
		   $result= $this->db->get('patient_due_amount')->row_array();
		   return $result;
	    }
	    
	 function number_decimal_format($number){
		if(is_numeric($number) and floor($number)!=$number){
		//decimal detected
		$explode=explode('.',$number);
		$first_no=$explode['0'];
		$second_no=$explode['1'];
		$get_only_two=substr($second_no,0,2);
		$final_no=$first_no.'.'.$get_only_two;
		$final_no=($final_no*1);
		}else{
		//normal
		$final_no=$number;
		}
		return $final_no;
    }
    
     /** function to delete pending order
	 *@param $id - primary key to delete record
	 *
     */
    function delete_failed_order($order_id){
        $status=$this->db->delete('orders',array('id'=>$order_id));
		if($status){
		$this->db->delete('order_product',array('order_id'=>$order_id));
		$this->db->delete('patient_invoices',array('order_id'=>$order_id));
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return 'yes';
		}else{
		return 'no'; 	
		}
    }
    
    //get all crone pending status
        function get_all_crone_pending_order(){
        $this->db->select('orders.id,orders.payload_data,branch.branch_user,branch.user_password');
        $this->db->join('branch', 'branch.id=orders.branch_id', 'LEFT');
	    $this->db->where('orders.status !=', '1');
	    $this->db->where('orders.delivery_status !=', 'cancelled');
	    $this->db->where('orders.crone', 'no');
        $this->db->limit(15);  
        $result = $this->db->get('orders')->result_array();
    	$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
    
      function get_patient_all_order_invoice_list($uhid){
	    $this->db->where('patient_uhid',$uhid);	
	  	$this->db->where('delivery_status !=','cancelled');
	    $this->db->order_by('id', 'desc');	
		$result = $this->db->get('orders')->result_array();
		//echo $this->db->last_query(); 
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
    
        	 /** Get all failed order list
	 *
     */
    function get_all_queue_order(){
        $this->db->where('order_type', 'retail');
	    $this->db->where('status !=', '1');
	    $this->db->where('response_id', NULL);
	    $this->db->where('discount', 0);
	    //$this->db->where('reponse_message', NULL);
	    $this->db->order_by('id', 'desc');
	     $this->db->limit(1); 
        $result = $this->db->get('orders')->result_array();
    	$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	public function get_product_orders_by_time_range($startTime, $endTime, $branchId = null)
	{
		// Step 1: Fetch all delivered orders within time range
		$this->db->select('orders.*,patient_invoices.gst_amount as gst_amount,registration.gst_number,registration.country,branch.state as branch_state,branch.branch_user as company_name');
		$this->db->from('orders');
		$this->db->join('registration', 'registration.uhid=orders.patient_uhid', 'LEFT');
		$this->db->join('patient_invoices', 'patient_invoices.order_id = orders.id AND patient_invoices.branch_id = orders.branch_id', 'INNER'); 
		$this->db->join('branch', 'branch.id = orders.branch_id', 'INNER');
		// LEFT JOIN to tally_order_response, we'll filter out any order that has a matching row
    	$this->db->join('tally_order_response', 'tally_order_response.order_id = orders.id', 'LEFT');

		$this->db->where('orders.created_at >=', $startTime);
		$this->db->where('orders.created_at <=', $endTime);
		$this->db->where('orders.delivery_status', 'delivered');
		$this->db->where('orders.sell_type', 'product');
		$this->db->where('tally_order_response.order_id IS NULL', null, false);
		if (!empty($branchId)) {
        	$this->db->where('orders.branch_id', $branchId);
    	}
		$this->db->order_by('orders.created_at', 'ASC');
		$this->db->limit(500);  
		$orders = $this->db->get()->result_array();

		if (empty($orders)) {
			return [];
		}

		// Step 2: Collect order IDs
		$orderIds = array_column($orders, 'id');

		// Step 3: Fetch order products for those orders
		$this->db->select('order_product.*, medicine.gst_rate as med_gst_rate, medicine.hsn_code as med_hsn_code,medicine.stock_group, medicine.stock_unit, medicine.c_tax as med_c_tax, medicine.s_tax as med_s_tax, orders.branch_id,orders.order_type,orders.state  as orders_state,branch.state as branch_state');
		$this->db->from('order_product');
		$this->db->join('orders', 'orders.id = order_product.order_id', 'INNER'); 
		$this->db->join('branch', 'branch.id = orders.branch_id', 'INNER'); 
        $this->db->join(
                'medicine',
                'medicine.product_id = order_product.product_id AND medicine.branch_id = orders.branch_id',
                'LEFT'
            );
		$this->db->where_in('order_id', $orderIds);
		$orderProducts = $this->db->get()->result_array();

		// Step 4: Group products by order_id
		$groupedProducts = [];
		$groupctax = [];
		$orderGSTTotals = [];
		foreach ($orderProducts as $product) {

				 if ($product['status'] !== 'returned') {

					$orderId = $product['order_id'];  // ✅ identify the order

					// initialize GST total for this order if not set
					if (!isset($orderGSTTotals[$orderId])) {
						$orderGSTTotals[$orderId] = 0;
					}

					$totalAmount = $product['quantity'] * $product['unit_price'];
					$amountAfterDisc = $totalAmount - $product['discount'];

					// set GST to 0 for branch 212
					if ($product['branch_id'] == 212) {
						$product['gst_rate'] = 0;
					}


					

						$gst_rate = $product['gst_rate'];
                        $totalGST = $amountAfterDisc - ($amountAfterDisc * (100 / (100 + $gst_rate)));
                        

					
					$orderGSTTotals[$orderId] += number_format($totalGST, 2);
				}
			
			$unit_price  = (float)($product['unit_price'] ?? 0) ;
			$totalAmount=$product['quantity']*$product['unit_price'];
			$amountAtferDisc=$totalAmount-$product['discount'];
			$gst_rate = $product['gst_rate'];
			$totalGST = $amountAtferDisc - ($amountAtferDisc * (100 / (100 + $gst_rate)));
			$totalFinalAmount = $amountAtferDisc - $totalGST;
           
			$groupedProducts[$product['order_id']][] = [
				'ItemSalesAllocation' => 'Item Sale',
				'ItemName'            => $product['medicine_name'] ?? '',
				'ItemCode'            => $product['prodcode'] ?? '',
				'ItemGroup'           => $product['stock_group'] ?? '',
				'ItemUOM'             => $product['stock_unit'] ?? '',
				'ItemHSN'             => $product['med_hsn_code'] ?? '',
				'GSTRate'             => ($product['med_gst_rate'] ?? 0),
				'GodownName'          => $product['godown_name'] ?? '',
				'BatchName'           => $product['batch_no'] ?? '',
				'Qty'                 => (int)($product['quantity'] ?? 0),
				'Rate'                => (number_format($unit_price,2) ?? 0),
				'Discount'            => (number_format($product['discount'],2) ?? 0),
				'Amount'              => (number_format($totalFinalAmount,2) ?? 0),
			];
		}
        // Step 5: Prepare final transactions array
		$transactions = [];
		foreach ($orders as $order) {
			$orderId = $order['id'];
            $state = ucwords(strtolower($order['state']));
			
			$transaction = [
				'DocumentType'          => $order['order_type'] ?? '',
				'DocumentNo'            => $order['id'] ?? '',
				'DocumentDate'          => !empty($order['created_at']) ? date('d-m-Y', strtotime($order['created_at'])) : '',
				'Reference_Orginal_No'  => $order['Reference_Orginal_No'] ?? '',
				'Reference_Orginal_Date'=> $order['Reference_Orginal_Date'] ?? '',
				'CompanyName'           => $order['company_name'] ?? '',
				'PartyName'             => $order['customer_name'] ?? '',
				'PartyCode'             => $order['patient_uhid'] ?? '',
				'Addressline1'          => $order['address'] ?? '',
				'Addressline2'          => $order['landmark'] ?? '',
				'Addressline3'          => $order['tehsil'] ?? '',
				'Addressline4'          => $order['area'] ?? '',
				'Addressline5'          => $order['district'] ?? '',
				'Country'               => $order['country'] ?? '',
				'State'                 => $state ?? '',
				'PlaceofSupply'         => $state ?? '',
				'PinCode'               => $order['pin_code'] ?? '',
				'GSTIN'                 => $order['gst_number'] ?? '',
				'Narration'             => $order['Narration'] ?? '',
				'InvoiceAmt'            => (number_format($order['order_price'],2) ?? 0),
				'InventoryDetails'      => $groupedProducts[$orderId] ?? [],
				'AccountingDetails'     => []
			];
				
				$gst_amount = isset($orderGSTTotals[$orderId]) ? (float)$orderGSTTotals[$orderId] : 0.0;
				

				
				
				// 2. Push CGST or IGST based on type
				if ($order['order_type'] == 'retail') {
					$transaction['AccountingDetails'][] = [
						'LedgerName'  => 'CGST',
						'LedgerGroup' => 'Duties & Taxes',
						'Amount'      => (number_format($gst_amount/2,2) ?? 0),
					];
					$transaction['AccountingDetails'][] = [
						'LedgerName'  => 'SGST',
						'LedgerGroup' => 'Duties & Taxes',
						'Amount'      => (number_format($gst_amount/2,2) ?? 0),
					];
				} else {

					if($order['state'] == $order['branch_state']){
						$transaction['AccountingDetails'][] = [
						'LedgerName'  => 'CGST',
						'LedgerGroup' => 'Duties & Taxes',
						'Amount'      => (number_format($gst_amount/2,2) ?? 0),
					];
					$transaction['AccountingDetails'][] = [
						'LedgerName'  => 'SGST',
						'LedgerGroup' => 'Duties & Taxes',
						'Amount'      => (number_format($gst_amount/2,2) ?? 0),
					];

					}else{
						$transaction['AccountingDetails'][] = [
						'LedgerName'  => 'IGST',
						'LedgerGroup' => 'Duties & Taxes',
						'Amount'      => (number_format($gst_amount/2,2) ?? 0),
					];
					}
					
				}
				
			$transactions[] = $transaction;	
		}
		

		return $transactions;
	}
    public function get_service_orders_by_time_range_old($startTime, $endTime)
	{
		// Step 1: Fetch all delivered orders within time range
		$this->db->select('orders.*,registration.gst_number,registration.country');
		$this->db->from('orders');
		$this->db->join('registration', 'registration.uhid=orders.patient_uhid', 'LEFT');
		$this->db->where('orders.created_at >=', $startTime);
		$this->db->where('orders.created_at <=', $endTime);
		$this->db->where('orders.delivery_status', 'delivered');
		$this->db->where('orders.sell_type', 'service');
		$this->db->limit(1); 
		$orders = $this->db->get()->result_array();

		if (empty($orders)) {
			return [];
		}
		

		// Step 2: Collect order IDs
		$orderIds = array_column($orders, 'id');
		
		$this->db->select('order_product.*, services.category, services.sub_category')
            ->from('order_product')
            ->join(
                'orders',
                "orders.id = order_product.order_id 
                 AND orders.sell_type = 'service' 
                 AND orders.delivery_status != 'cancelled'",
                'inner'
            )
            ->join(
                'services',
                "services.product_id = order_product.product_id 
                 AND services.branch_id = orders.branch_id",
                'inner'
            )
            ->where_in('order_product.order_id', $orderIds)
			->group_start()
				->where('services.price', 300)
				->or_where('services.price', 500)
			->group_end();
        $orderServices = $this->db->get()->result_array();
        
        // Step 3: Group services by order
        $groupedServices = [];
        foreach ($orderServices as $service) {
            if ($service['category'] == 'CONSULTANCY' || $service['sub_category'] == 'CONSULTANCY-1') {
                $groupedServices[$service['order_id']][] = [
                    'LedgerName' => 'Consultancy Sales',
                ];
            } else {
                $groupedServices[$service['order_id']][] = [
                    'LedgerName' => 'Panchakarma Services',
                ];
            }
        }
		
		// Step 2: Prepare final transactions array
		$transactions = [];
		foreach ($orders as $order) {
		    $orderId = $order['id'];
		    $state = ucwords(strtolower($order['state']));
			$transactions[] = [
				'DocumentType'          => $order['order_type'] ?? '',
				'DocumentNo'            => $order['id'] ?? '',
				'DocumentDate'          => !empty($order['created_at']) ? date('d-m-Y', strtotime($order['created_at'])) : '',
				'Reference_Orginal_No'  => '',
				'Reference_Orginal_Date'=> '',
				'PartyName'             => $order['customer_name'] ?? '',
				'PartyCode'             => $order['patient_uhid'] ?? '',
				'Addressline1'          => $order['address'] ?? '',
				'Addressline2'          => $order['landmark'] ?? '',
				'Addressline3'          => $order['tehsil'] ?? '',
				'Addressline4'          => $order['area'] ?? '',
				'Addressline5'          => $order['district'] ?? '',
				'Country'               => $order['country'] ?? '',
				'State'                 => $state ?? '',
				'PlaceofSupply'         => $state ?? '',
				'PinCode'               => $order['pin_code'] ?? '',
				'GSTIN'                 => $order['gst_number'] ?? '',
				'Narration'             => $order['Narration'] ?? '',
				'InvoiceAmt'            => (float)(number_format($order['order_price'],2) ?? 0),
				'AccountingDetails'     => [
					'LedgerName'  => $groupedServices[$orderId][0]['LedgerName'] ??'',
					'LedgerGroup' => $order['DocumentType'] ?? '',
					'Amount'      => (number_format($order['order_price'],2) ?? 0),
				]
			];
		}

		return $transactions;
	}
	public function get_service_orders_by_time_range($startTime, $endTime, $branchId = null)
	{
		$this->db->select('
			orders.id as order_id,
			orders.order_type,
			orders.created_at,
			orders.customer_name,
			orders.patient_uhid,
			orders.address,
			orders.landmark,
			orders.tehsil,
			orders.area,
			orders.district,
			orders.state,
			orders.pin_code,
			branch.branch_user as company_name,
			orders.order_price as final_price,
			registration.gst_number,
			registration.country,
			services.category,
			services.sub_category,
			services.price
		');
		$this->db->from('orders');
		$this->db->join('branch', 'branch.id = orders.branch_id', 'INNER');
		$this->db->join('registration', 'registration.uhid = orders.patient_uhid', 'left');
		$this->db->join('order_product', 'orders.id = order_product.order_id', 'inner');
		$this->db->join('tally_order_response', 'tally_order_response.order_id = orders.id', 'LEFT');
		$this->db->join(
			'services',
			"services.product_id = order_product.product_id 
			AND services.branch_id = orders.branch_id",
			'inner'
		);
		$this->db->where('orders.created_at >=', $startTime);
		$this->db->where('orders.created_at <=', $endTime);
		$this->db->where('orders.delivery_status', 'delivered');
		$this->db->where('tally_order_response.order_id IS NULL', null, false);
		$this->db->where('orders.sell_type', 'service');
		$this->db->group_start()
        ->group_start()
            ->where_in('services.category', ['CONSULTANCY'])
            ->group_start()
                ->where_in('services.price', [300, 500])
            ->group_end()
        ->group_end()
			->or_group_start()
				->where_not_in('services.category', ['CONSULTANCY'])
			->group_end()
    	->group_end();
		 if (!empty($branchId)) {
        	$this->db->where('orders.branch_id', $branchId);
    	}
		$this->db->order_by('orders.created_at', 'ASC');
        $this->db->limit(500); 
		$result = $this->db->get()->result_array();

		if (empty($result)) {
			return [];
		}

		// Group services per order
		$groupedServices = [];
		foreach ($result as $row) {
			$ledgerName = ($row['category'] === 'CONSULTANCY' || $row['sub_category'] === 'CONSULTANCY-1')
				? 'Consultancy Sales'
				: 'Panchakarma Services';
			$amount = isset($row['final_price']) ? round((float)$row['final_price'], 2) : 0.0;
			$groupedServices[$row['order_id']] = [
				'LedgerName'  => $ledgerName,
				'LedgerCode' => '',
				'Amount'      =>  $amount,
			];
		}

		// Prepare transactions
		$transactions = [];
		foreach ($result as $row) {
			$orderId = $row['order_id'];
			$state   = ucwords(strtolower($row['state']));
			$amount = isset($row['final_price']) ? round((float)$row['final_price'], 2) : 0.0;
            $ledgerName = ($row['category'] === 'CONSULTANCY' || $row['sub_category'] === 'CONSULTANCY-1')
				? 'Consultancy Sales'
				: 'Panchakarma Services';
			$transactions[$orderId] = [
				'DocumentType'          => $ledgerName ?? '',
				'DocumentNo'            => $row['order_id'] ?? '',
				'DocumentDate'          => !empty($row['created_at']) ? date('d-m-Y', strtotime($row['created_at'])) : '',
				'Reference_Orginal_No'  => '',
				'Reference_Orginal_Date'=> '',
				'CompanyName'			=> $row['company_name'] ?? '',
				'PartyName'             => $row['customer_name'] ?? '',
				'PartyCode'             => $row['patient_uhid'] ?? '',
				'Addressline1'          => $row['address'] ?? '',
				'Addressline2'          => $row['landmark'] ?? '',
				'Addressline3'          => $row['tehsil'] ?? '',
				'Addressline4'          => $row['area'] ?? '',
				'Addressline5'          => $row['district'] ?? '',
				'Country'               => $row['country'] ?? '',
				'State'                 => $state ?? '',
				'PlaceofSupply'         => $state ?? '',
				'PinCode'               => $row['pin_code'] ?? '',
				'GSTIN'                 => $row['gst_number'] ?? '',
				'Narration'             => '',
				'InvoiceAmt'            => $amount,
				'CGSTAmount'			=>  0.0,
      			'SGSTAmount'			=>  0.0,
      			'IGSTAmount'			=>  0.0,
				'AccountingDetails'     => $groupedServices[$orderId] ?? [],
			];
		}
        //(float)(number_format($row['final_price'], 2) ?? 0)
		return array_values($transactions); // reindex
	}  

	function draftInvoicePdf($where){
		$this->db->select('draft_billing.*, branch.name as branch_name, branch.address as branch_address, branch.state as branch_state, branch.district as branch_district, branch.tehsil as branch_tehsil, branch.area as brach_area, branch.pin_code as branch_pincode, branch.gst_number, branch.state_code, branch.bank_name, branch.acc_no, branch.ifsc_code, branch.firm_name, registration.gender, registration.benificiary_id, registration.parent_name, registration.address as patient_address, registration.area as patient_area, registration.tehsil as patient_tehsil, registration.city as patient_city, registration.patient as pat_name,registration.state as patient_state, registration.pin_code as patient_pin_code,registration.contact_number as contactNo,registration.gst_number as patientGSTNumber,registration.patient_type as patientTPA');
		$this->db->join('branch', 'branch.id=draft_billing.branch_id', 'LEFT');
		$this->db->join('registration', 'registration.uhid=draft_billing.patient_uhid', 'LEFT');
		$result = $this->db->where($where)->get('draft_billing')->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

	function get_sf_order($id) {
        $this->db->where('id', $id);
        $this->db->where('api_source', 'S2H');
         $this->db->where("sf_order_id IS NOT NULL", null, false); // Raw condition
    
        $result = $this->db->get('orders')->row_array();
    
        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
    
        return $result;
    }
	  /** function to add new order
	 *@param $params - data set to add record
	 *
     */
    function add_tpa_invoice_medicine($params){
	    $this->db->insert_batch('tpa_invoice_medicine',$params);
        $order_id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $order_id;
    }

	function get_tpa_invoice($invoiceid){
		$this->db->select('patient_invoices.*, orders.order_price, orders.discount,orders.patient_uhid, orders.advance_amount,orders.gender as Ogender, orders.recieved_amount, orders.contact_no as dierect_contact,orders.quantity,orders.address as client_address, branch.name as branch_name, branch.address as branch_address, branch.state as branch_state, branch.district as branch_district, branch.tehsil as branch_tehsil, branch.area as brach_area, branch.pin_code as branch_pincode, branch.gst_number, branch.state_code, branch.bank_name, branch.acc_no, branch.ifsc_code, branch.firm_name, registration.gender, registration.benificiary_id, registration.parent_name, registration.address as patient_address, registration.area as patient_area, registration.tehsil as patient_tehsil, registration.city as patient_city, registration.patient as pat_name,registration.state as patient_state, registration.pin_code as patient_pin_code,registration.contact_number as contactNo,registration.gst_number as patientGSTNumber,registration.patient_type as patientTPA');
	    $this->db->join('orders', 'orders.id=patient_invoices.order_id', 'LEFT');
		$this->db->join('branch', 'branch.id=patient_invoices.branch_id', 'LEFT');
		$this->db->join('registration', 'registration.uhid=patient_invoices.uhid', 'LEFT');
		$this->db->where('patient_invoices.id', $invoiceid);
		$this->db->order_by('patient_invoices.id', 'decs');
   	    $InvoiceArr = $this->db->get('patient_invoices')->row_array();
		$productDetail=$this->get_tpa_invoice_product_detail($invoiceid);
        $InvoiceArr['invoiceProduct']=$productDetail;
		//echo $this->db->last_query();
		 if(!empty($InvoiceArr)){
		   return $InvoiceArr;
		 }else{
		  return false;
		 }
	}
	function get_tpa_invoice_product_detail($invoiceid){
	    $this->db->where('invoice_id', $invoiceid);
        $this->db->order_by('id', 'asc');
        $result = $this->db->get('tpa_invoice_medicine')->result_array();
		//echo  $this->db->last_query(); die;
	    $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	public function delete_tpa_invoice_medicine($invoice_id)
	{
		if (!$invoice_id) {
			return false; // ensure invoice_id is provided
		}

		$this->db->where('invoice_id', $invoice_id);
		$this->db->delete('tpa_invoice_medicine');

		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}

		return $this->db->affected_rows(); // returns number of deleted rows
	}

	function get_draft_services(){
	    $branchId = $this->session->userdata('login_branch');
	    $startDate = date('Y-m-d 00:00:00', strtotime('-30 days'));
        $this->db->select('
            patient_services.uhid,
            patient_services.patient_type,
            SUM(patient_services.service_price) as draft_amount,
            branch.name as branch_name,
            patient_wallet.remaning_amount as advance_amount,
            registration.patient as patient_name
        ');
        $this->db->join('branch', 'branch.id = patient_services.branch_id', 'LEFT');
        $this->db->join('patient_wallet', 'patient_wallet.patient_id = patient_services.uhid', 'LEFT');
        $this->db->join('registration', 'registration.uhid = patient_services.uhid', 'LEFT');
        $this->db->join('patient', 'patient.id = patient_services.patient_id', 'LEFT');
        if ($branchId > 0) {
            $this->db->where('patient_services.branch_id', $branchId);
        }
        $this->db->where('patient.status', 'active');
        $this->db->where('patient_services.order_id IS NULL', null, false);
        $this->db->where('patient_services.status', 'completed');
        $this->db->where('patient_services.created_at >=', $startDate);
        $this->db->where('patient_services.created_at <=', date('Y-m-d') . " 23:59:59");
        $this->db->group_by('patient_services.uhid');
        $result = $this->db->get('patient_services')->result_array();
       	$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}
	
		function get_draft_service_export(){
	    $branchId = $this->session->userdata('login_branch');
	    $startDate = date('Y-m-d 00:00:00', strtotime('-30 days'));
        $this->db->select('
            patient_services.uhid,
            patient_services.patient_type,
            SUM(patient_services.service_price) as draft_amount,
            branch.name as branch_name,
            patient_wallet.remaning_amount as advance_amount,
            registration.patient as patient_name
        ');
        $this->db->join('branch', 'branch.id = patient_services.branch_id', 'LEFT');
        $this->db->join('patient_wallet', 'patient_wallet.patient_id = patient_services.uhid', 'LEFT');
        $this->db->join('registration', 'registration.uhid = patient_services.uhid', 'LEFT');
        $this->db->join('patient', 'patient.id = patient_services.patient_id', 'LEFT');
        if ($branchId > 0) {
            $this->db->where('patient_services.branch_id', $branchId);
        }
        $this->db->where('patient.status', 'active');
        $this->db->where('patient_services.order_id IS NULL', null, false);
        $this->db->where('patient_services.status', 'completed');
        $this->db->where('patient_services.created_at >=', $startDate);
        $this->db->where('patient_services.created_at <=', date('Y-m-d') . " 23:59:59");
        $this->db->group_by('patient_services.uhid');
        $result = $this->db->get('patient_services')->result_array();
	    //echo $this->db->last_query();
	   	$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}

		    /** Get retail sale refund order list
	 *
     */
    function get_order_for_return($params){
        $this->db->select('orders.*, branch.name as branch_name');
	    $this->db->join('branch', 'branch.id=orders.branch_id', 'left');
		if($params['order_id']){
		  $this->db->where('orders.id', $params['order_id']);
		}
		if($params['uhid']){
		  $this->db->where('orders.patient_uhid', $params['uhid']);
		}
		if($params['contact_no']){
		  $this->db->where('orders.contact_no', $params['contact_no']);
		}
		$this->db->where('orders.order_type', 'retail');
		$this->db->where('orders.sell_type', 'product');
        $this->db->order_by('orders.id', 'DESC');
        $result = $this->db->get('orders')->result_array();
        //echo $this->db->last_query();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
    
       function get_refund_order_detail($id=-1){
        $this->db->select('refund_order.*, branch.name as branch_name,branch.firm_name, branch.address as branch_address,branch.tehsil as branch_tehsil,branch.district as branch_district,branch.pin_code as branch_pincode,orders.patient_uhid,orders.branch_id');
        //$this->db->join('branch', 'branch.id=refund_order.return_branch_id', 'left');
        $this->db->join('orders', 'orders.id=refund_order.order_id', 'left');
        $this->db->join('branch','branch.id = COALESCE(NULLIF(refund_order.return_branch_id, 0), orders.branch_id)','left', FALSE);
        $this->db->where('refund_order.id', $id);
        $result = $this->db->get('refund_order')->row_array();
		$productDetail=$this->get_refund_order_product_detail($result);
        $result['invoiceProduct']=$productDetail;
		//echo $this->db->last_query();
		 if(!empty($result)){
		   return $result;
		 }else{
		  return false;
		 }
    }
    
    function get_refund_order_product_detail($result){
         $this->db->select('refund_product.*, order_product.medicine_name,order_product.final_price, order_product.prodcode,order_product.hsn_code');
        $this->db->join('order_product', 'order_product.id=refund_product.order_product_id', 'left');
        $createdDate = date('Y-m-d', strtotime($result['created_at']));
        $this->db->where('refund_product.orders_id', $result['order_id']);
	    $this->db->where('refund_product.created_at >=', $createdDate. ' 00:00:00');
		$this->db->where('refund_product.created_at <=', $createdDate. ' 23:59:59');
        $this->db->order_by('id', 'asc');
        $refundResult = $this->db->get('refund_product')->result_array();
		//echo  $this->db->last_query(); die;
	    $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $refundResult;
    }
    function update_refund_quantity($id,$add_refund_order_qty){
       $OrderQtyArray = ['qty' => $add_refund_order_qty];
       	$this->db->where('id',$id);
		$status = $this->db->update('refund_order',$OrderQtyArray);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
   }

      function add_refund_order_logs($refundOrderLogs){
        $this->db->insert('refund_order_logs',$refundOrderLogs);
        $logsId = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $logsId;
   }
   
   function update_refund_order_logs($id,$response){
        $OrderQtyArray = ['status' => $response->status,'response'=>json_encode($response)];
       	$this->db->where('id',$id);
		$status = $this->db->update('refund_order_logs',$OrderQtyArray);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
   }
}
