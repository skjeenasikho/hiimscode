<?php

 /**
 * Author: Sandeep Kumar
 * Desc:Orders Controller
 *
 */
class Orders extends CI_Controller{
    function __construct(){
        parent::__construct();
        $this->load->helper('url');
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library('Customlib');
		$this->load->helper(array('cookie', 'url'));
		$this->load->database();
		$this->load->model('Logs_model');
		$this->load->model('Order_model');
		$this->load->model('Kansoft_api_model');
		$this->load->model('Warehouse_api_model');
		$this->load->model('Medicine_model');
		$this->load->model('Therapy_model');
		$this->load->model('Branch_model');
		$this->load->model('Patient_invoices_model');
		$this->load->model('Configuration_model');
		$this->load->model(['Wallet_model', 'Arogya_model' ]);
		$this->load->model('Registration_model');
		$this->load->model('Salesforce_to_hiims');
		if(! $this->session->userdata('validated')){
			redirect('admin/login/index');
		}
        $userGroupID=$this->session->userdata('group_id');
		$group=array(1,2,5,7,8,17, VIEWGROUP);
		if (!in_array($userGroupID, $group)) {
			$this->session->set_flashdata('warning', 'No Permission to access this page');
		    redirect('homecontroller/');
		}

    }

    /**
	 * Index Page for this controller.
	 *@param $start - Starting of doctor table's index to get query
	 *
	 */
    function index(){
        $data['branchs'] = $this->Branch_model->get_all_branch();

        $data['order'] = $this->Order_model->get_all_order();
        $data['_view'] = 'admin/order/index';
        $this->load->view('layouts/admin/body',$data);
    }
    
    function all_order_datatable(){
        $branch_id  =   $this->session->userdata('login_branch');
        $userGroupID=$this->session->userdata('group_id');
		$loginUserID = _allSession('id');
		if($branch_id == 0){
			$columns    =   [
				"id",
				"branch",
				"order_no",
				"uhid",
				"customer_name",
				"type",
				"sell_type",
				"payment_mode",
				"order_price",
				"discount",
				'arogya_points',
				"ks_order_id",
				"status",
				"delivery_status",
				"created_at",
				"action"
			];
		}else{
			$columns    = [
							"id",
							"order_no",
							"uhid",
							"customer_name",
							"type",
							"sell_type",
							"payment_mode",
							"order_price",
							"discount",
							'arogya_points',
							"ks_order_id",
							"status",
							"delivery_status",
							"created_at",
							"action",
						  ];
			}
    
     $all_orders 	=  $this->Order_model->get_all_order_datatable($branch_id, $_REQUEST, $columns);
     $requestData 	=  $_REQUEST;
	 $data			=  array();
     $i 			= $requestData['start'];
	 $configArr 	= $this->Configuration_model->get_configuration();

       if( $all_orders['result'] ){

            foreach ($all_orders['result'] as $key => $value) {
				$i++;
                $nestedData['id']               =   $i;
				if($branch_id == 0){
                	$nestedData['branch']       =   $value['branch_name'] ? $value['branch_name']:'';
				}
				$action_btn  					=  '<a href='.site_url('admin/orders/details/'.$value['id']).'  class="action-icon" title="View"> <i class="zmdi zmdi-eye"></i></a>';
				if($value['delivery_status']!='cancelled'){
					$action_btn 				.='<a href="'.site_url('admin/orders/invoice/'.$value['id']).'" target="blank" class="action-icon" title="Print Invoice"> <i class="zmdi zmdi-print"></i></a>';
				}
				if(($value['sell_type'] == 'service') && (($value['patient_admit_type'] == 'ipd') || ($value['patient_admit_type'] == 'day_care'))) { //  && in_array($branch_id, THERAPY_BRANCH)
					$check = $this->db->select('id')->where(['order_id' => $value['id'], 'added_by' => $loginUserID])->get('detailed_bill_downloads')->row_array();
					if(in_array(_allSession('id'), [509]) || !empty($check)) {
						$action_btn 				.='<a href="'.site_url('admin/orders/detailed_invoice/'.$value['id']).'" target="blank" class="action-icon" title="Print Detailed Invoice"> <i class="zmdi zmdi-assignment"></i></a>';
					} else {
						$action_btn 				.='<a href="javascript:;" class="action-icon" title="Print Detailed Invoice" onclick="detailed_popup(' . $value['id'] . ')"> <i class="zmdi zmdi-assignment"></i></a>';
					}
				}

				if($value['sell_type'] ==	'product'){
					$selltype 		= '';
					$invoiceDate   	=	date('Y-m-d', strtotime($value['created_at'].' + '.$configArr['invoice_locked_days'].' days'));
					if($value['order_type']	==	'retail' && $invoiceDate>=date('Y-m-d')){

						if($value['status'] == 1){
							if($value['delivery_status'] == 'delivered'){
								if($value['open'] == 'no'){
								}
							}

						}

					}else{
						$selltype = 'Edit Locked';
					}
					if($value['status'] == 1 && $userGroupID==5){
						if($value['delivery_status']!='RTO'){
							if($value['delivery_status']!='cancelled'){
								$action_btn .= '<a href="'.site_url('admin/orders/refund_order/'.$value['id']).'" target="blank" class="action-icon" title="Refund Product"> <i class="zmdi zmdi-long-arrow-up"></i></a>';
							}
						}
					}

				}
				
				$push_btn = '';
				if($value['delivery_status']!='RTO'){
					
					if($value['delivery_status']!='cancelled'){
						if($value['status']!='1') { 
							$push_btn = '<br><a href="'.site_url('admin/orders/push_order/'.$value['id']).'">Push Again</a>'; 
						}
					}
				}
				
				$paymentMode = json_decode($value['payment'], true);
				
                $nestedData['order_no']         =   $value['id']?$value['id']:'';
                $nestedData['uhid']             =   $value['patient_uhid']?$value['patient_uhid']:'';
                $nestedData['customer_name']    =   $value['customer_name']?$value['customer_name']:'';
                $nestedData['type']             =   $value['order_type']?$value['order_type']:'';
                $nestedData['sell_type']        =   $value['sell_type']?$value['sell_type']:'';
                // $nestedData['payment_mode']     =   ($value['payment_mode']) ? $value['payment_mode'] : ($paymentMode && isset($paymentMode['payment_mode'][0])) ? $paymentMode['payment_mode'][0] : 'N/A';
                

                
                $nestedData['payment_mode'] = (empty($value['payment_mode']) && $paymentMode && isset($paymentMode['payment_mode'][0])) ? $paymentMode['payment_mode'][0] : $value['payment_mode'];

                
                $nestedData['order_price']      =   $value['order_price']?$value['order_price']:'';
                $nestedData['discount']         =   ($value['arogya_points'] > 0)?0:$value['discount'];
                $nestedData['arogya_points']         =   ($value['arogya_points'] > 0)?$value['arogya_points']:0;
                $nestedData['ks_order_id']      =   $value['response_id']?$value['response_id']:'';
				$nestedData['status'] 			=   '<span class="btn ' . ($value['status'] == '1' ? 'btn-success' : 'btn-warning') . '">'. ($value['status'] == '1' ? 'Success' : 'Pending') . '</span>'.$push_btn;
                $nestedData['delivery_status']  =   '<span class="' . (($value['delivery_status'] == 'RTO' || $value['delivery_status'] == 'cancelled') ? 'text-danger' : '') . '">' . ucwords($value['delivery_status']) . '</span>';
                $nestedData['created_at']       =   date("d-m-Y h:i A", strtotime($value['created_at']))?date("d-m-Y h:i A", strtotime($value['created_at'])):'';
                $nestedData['action']           =   $action_btn.$selltype;
                $data[]                         =   $nestedData;
                
            }
        }
        $json_data = array(
            "draw"            => intval( $requestData['draw'] ),
            "recordsTotal"    => $all_orders['totalRecord'],
            "recordsFiltered" => $all_orders['totalRecord'],
            "data"            => $data
        );
        echo json_encode($json_data);
    }
    
    function rto_order($id){
		$ch = curl_init();
		$url = WAREHOUSE_API_URL . "/orders/GetDeliveredReturnOrderDetails?orderNo={$id}";
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_HTTPGET, true);
		$headers = [
			"Content-Type: application/json",
		];
		curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
		$response = curl_exec($ch);
		if (curl_errno($ch)) {
			_setAlert('error_flash', curl_error($ch), 1);
		} else {
			My_Model::edit(['response_id' => $id ], 'orders', ['delivery_status' => 'RETURNED']);
			_setAlert('success_flash', "RTO apply succesfully", 1);
		}
		curl_close($ch);
	}


	/**
     * Details doctor
	 * @param $id - primary key to get record
	 *
     */
	function details($id){
        $data['order'] = $this->Order_model->get_order($id);
		$data['id'] = $id;
        $data['_view'] = 'admin/order/details';
        $this->load->view('layouts/admin/body',$data);
	}


	/**
     * Search Order
	 * @param $start - Starting of appointment table's index to get query
     */
	function search(){
		if($this->input->post()){
			$from_date =$this->input->post('from_date');
			$to_date =$this->input->post('to_date');
			$order_number =$this->input->post('order_number');
			$contact_number =$this->input->post('contact_number');
			$branch_id =$this->input->post('branch_id');
			$_SESSION['from_date'] = $from_date;
			$_SESSION['to_date'] = $to_date;
			$_SESSION['order_number'] = $order_number;
			$_SESSION['contact_number'] = $contact_number;
			$_SESSION['branch_id'] = $branch_id;
		}else{
			$key = $_SESSION['key'];
			$from_date = $_SESSION['from_date'];
			$to_date = $_SESSION['to_date'];
			$order_number = $_SESSION['order_number'];
			$contact_number = $_SESSION['contact_number'];
			$branch_id = $_SESSION['branch_id'];
		}

  	    if(!empty($from_date)){
		 $this->db->where('created_at >=', $from_date." 00:00:00");
		 }
		if(!empty($to_date)){
		 $this->db->where('created_at <=', $to_date." 23:59:59");
		 }
		 if(!empty($branch_id)){
		 $this->db->group_start();
		 $this->db->where('branch_id', $branch_id);
		 $this->db->or_where('franchise_id', $branch_id);
		 $this->db->group_end();
	     }
		 if(!empty($order_number)){
		 $this->db->where('id', $order_number);
	     }
		  if(!empty($contact_number)){
		 $this->db->where('contact_no', $contact_number);
	     }

		 $this->db->order_by('id', 'desc');
         $data['order'] = $this->db->get('orders')->result_array();
		 //echo $this->db->last_query(); //die;
		 $db_error = $this->db->error();
		 if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		 }

		$data['from_date'] = $from_date;
		$data['to_date'] = $to_date;
		$data['order_number'] = $order_number;
		$data['contact_number'] = $contact_number;
		$data['branch_id'] = $branch_id;
		$data['_view'] = 'admin/order/index';
        $this->load->view('layouts/admin/body',$data);
	}

	/**
     * get order status
	 * @param $id - primary key to get record
	 *
     */
	function status(){
		$order_id=html_escape($this->input->post('order_id'));
		if($order_id>0){
		  	$data['order_detail'] = $this->Warehouse_api_model->getorderstatus($order_id);
		   
		}
		//print_r($data['order_detail']);
        $data['_view'] = 'admin/order/status_form';
        $this->load->view('layouts/admin/body',$data);
	}


	 /**
	 * retail sale controller to add loose medicine.
	 *@param $start - Starting of doctor table's index to get query
	 *
	 */
    function open_free_medicine(){
		if(isset($_POST) && count($_POST)>0){
		     $branchId=$this->session->userdata('login_branch');
			 $branchDeatil=$this->Branch_model->get_branch($branchId);
		     $selectedMedicineID=html_escape($this->input->post('selected_medicine_id'));
			 $selectedQty=html_escape($this->input->post('selected_qty'));
			 $selectedItemQty=html_escape($this->input->post('item_qty'));
			 if(!empty($selectedMedicineID)){
		      $orderArr1=array();
			   foreach($selectedMedicineID as $key=>$medicineID){
				 $orderArr2=array('medicine_id'=>$medicineID,'quantity'=>$selectedQty[$key],'item_qty'=>$selectedItemQty[$key],'barcode'=>'');
				 $orderArray[]=array_merge($orderArr1, $orderArr2);
			   }
			$order=array();
			$order['branch_id']=$branchId;
            $order['contact_no']=$branchDeatil['phone_number'];
			$order['customer_fname']=$branchDeatil['name'];
			$order['customer_lname']=$branchDeatil['name'];
			$order['address']=$branchDeatil['address'];
			$order['state']=$branchDeatil['state'];
			$order['district']=$branchDeatil['district'];
			$order['tehsil']=$branchDeatil['tehsil'];
			$order['area']=$branchDeatil['area'];
			$order['area_id']=$branchDeatil['area_id'];
			$order['pin_code']=$branchDeatil['pin_code'];
			$order['warehouse_id']=$branchDeatil['branch_id'];
			$order['order_detail']=serialize($orderArray);
			$order['order_type']='retail';
		    $cartorderId = $this->Order_model->add_order_to_cart($order);
			 if($cartorderId>0){
			   $orderId="hiims".date('d')."_".$cartorderId;
               $this->session->set_flashdata('success', 'Product Added successfully| Please Review and Confirm the order');
               redirect('admin/orders/confirm_open_free_medicine/'.$orderId);
			 }
		   }else{
		     $this->session->set_flashdata('warning', 'No Product Added! Please select product to review order');
             redirect('admin/orders/open_free_medicine');
		   }
		 }else{
         $data['_view'] = 'admin/order/open_free_medicine';
         $this->load->view('layouts/admin/body',$data);
		 }
     }


	function confirm_open_free_medicine($order_id){
		$ordID=explode("_",$order_id);
		if($ordID[1]>0){
		  $loginUserID=$this->session->userdata('id');
		  $UserGroupID=$this->session->userdata('group_id');
		  $cartorderId=$ordID[1];
		   if(isset($_POST) && count($_POST) > 0){
			 if($this->input->post('confirm')=="yes"){
			  $cartOrderDetails=$this->Order_model->get_cart_order($cartorderId);
              $branchDetail=$this->Branch_model->get_branch($cartOrderDetails['branch_id']);
			  $kansoftBranchId=$branchDetail['branch_id'];
			  $orderType=$cartOrderDetails['order_type'];
			   $orderDetArr1=array();
			   $orderArr1=array();
			   $orderProductArr=array();
               $totalQty='';
               $totalPrice='';
			   foreach(unserialize($cartOrderDetails['order_detail']) as $orderDetails){
				 $medicineDetails=$this->Medicine_model->get_medicine($orderDetails['medicine_id']);
				 $orderDetArr2=array(
			      "branch_id" =>$cartOrderDetails['branch_id'],
				  "medicine_id" =>$medicineDetails['id'],
				  "product_id" =>$medicineDetails['product_id'],
				  "name" =>$medicineDetails['name'],
				  "prodcode" =>$medicineDetails['prodcode'],
				  "quantity" =>$orderDetails['item_qty'],
				  "remaining_quantity" =>$orderDetails['item_qty']
			    );
			     $freeMedParams[]=array_merge($orderDetArr1, $orderDetArr2);
                $barcode=$orderDetails['barcode'] ? $orderDetails['barcode'] : '';
				$orderArr2=array('producT_ID'=>$medicineDetails['product_id'],'quantity'=>$orderDetails['quantity'],'barcode'=>$barcode);
                $orderArray[]=array_merge($orderArr1, $orderArr2);

			    $totalQty+=$orderDetails['quantity'];
                $totalPrice+=$orderDetails['quantity']*$medicineDetails['price'];
				$productPrice=$orderDetails['quantity']*$medicineDetails['price'];

				$PerItemQty=$orderDetails['item_qty']/$orderDetails['quantity'];
				for($i=1;$i<=$orderDetails['quantity'];$i++){
				 $orderProduct=array('medicine_id'=>$medicineDetails['id'],'product_id'=>$medicineDetails['product_id'],'medicine_name'=>$medicineDetails['name'],'unit_price'=>$medicineDetails['price'],'price'=>$medicineDetails['price'],'quantity'=>1,'item_qty'=>$PerItemQty,'discount'=>$medicineDetails['price'],'final_price'=>0,'barcode'=>$orderDetails['barcode'],'prodcode'=>$medicineDetails['prodcode'],'hsn_code'=>$medicineDetails['hsn_code'],'gst_rate'=>$medicineDetails['gst_rate'],'s_tax'=>$medicineDetails['s_tax'],'c_tax'=>$medicineDetails['c_tax']);
				 $finalOrderProduct[]=array_merge($orderProductArr, $orderProduct);
				}
				if($orderType=='retail'){
				 $dataStock=array("medicine_id"=>$medicineDetails['id'],"qty"=>$orderDetails['quantity'],'type'=>'booked'); 
				 $this->Medicine_model->update_medicine_stock($dataStock);
				}
               }


			  $order=array();
			  $order['branch_id']=$cartOrderDetails['branch_id'];
			  $order['contact_no']=$cartOrderDetails['contact_no'];
			  $order['customer_name']=$cartOrderDetails['customer_fname'];
			  $order['email_address']=$cartOrderDetails['email_address'];
			  $order['address']=$cartOrderDetails['address'];
			  $order['state']=$cartOrderDetails['state'];
			  $order['district']=$cartOrderDetails['district'];
			  $order['tehsil']=$cartOrderDetails['tehsil'];
			  $order['area']=$cartOrderDetails['area'];
			  $order['area_id']=$cartOrderDetails['area_id'];
			  $order['pin_code']=$cartOrderDetails['area_id'];
			  $order['quantity']=$totalQty;
			  $order['order_price']=0;
			  $order['discount']=$totalPrice;
			  $order['warehouse_id']=$kansoftBranchId;
			  $order['order_scheme']=serialize(array(array("schemE_ID" => 598, "quantity" => $totalQty, "price" => $cartOrderDetails['order_price'])));
			  //$order['order_detail']=serialize($orderArray);
			  $order['order_type']='retail';
			  //$order['delivery_status']='delivered';
			  $order['patient_type']=$patientData['patient_type'];
              $order['added_by'] = $loginUserID;
			  $order['group_id'] = $UserGroupID;
              $order['open'] = 'yes';
			  $orderId = $this->Order_model->add_retail_order($order);
			if($orderId){
				//add order invoice start here
				$lastSerialNo=$this->Patient_invoices_model->get_last_payment_invoice();
				$newSerialNo = sprintf("%05d", $lastSerialNo['serial_no']+1);
				$invoice['order_id']=$orderId;
				$invoice['branch_id']=$cartOrderDetails['branch_id'];
				$invoice['patient_name']=$cartOrderDetails['customer_fname'];
				$invoice['patient_location']=$cartOrderDetails['state'];
				$invoice['patient_address']=$cartOrderDetails['address'];
				$invoice['billing_location']=$cartOrderDetails['address'];
				$invoice['company_initials']='JS';
				$invoice['year']=date('Y');
				$invoice['month']=date('m');
				$invoice['serial_no']=$newSerialNo;
				$invoice['payment_type']='product';
				$invoice['payment_status']='paid';
				$invoice['added_by']=$this->session->userdata('id');
				$invoiceID="JS/".date('Y').'/'.date('m').'/'.$newSerialNo;

				$invoice['amount_with_tax']=0;
				$invoice['amount_without_tax']=0;
				$invoice['gst_amount']=0;
				$invoice['patient_type']='free_medicine';
				$newInvoiceID=$this->Patient_invoices_model->add_invoice($invoice);
			    //add order invoice end here
			   $freeMedID=$this->Medicine_model->add_open_free_medicine($freeMedParams);
               if($freeMedID){
			     foreach($finalOrderProduct as $key => $csm)
				 {
				  $finalOrderProduct[$key]['order_id'] = $orderId;
				 }
			     if($finalOrderProduct){
					 $this->Order_model->add_order_product($finalOrderProduct);
				 }

			    $pushOrder = array(
				"SALE_ID" => $orderId,
				"H_AGENT_ID" => "0",
				"Contact_No" => $cartOrderDetails['contact_no'],
				"Customer_FName" => $cartOrderDetails['customer_fname'],
				"Address" => $cartOrderDetails['address'],
				"AREA_ID" => $cartOrderDetails['area_id'],
				"Gender" => 'M',
				"ORDER_PRICE" => 0,
				"DISCOUNT" => $totalPrice,
                "DELIVERY_CHARGES" => 0.0,
				"ORDER_DATE" => date('Y-m-d'),
				"Warehouse_id" => $kansoftBranchId,
				"orderScheme" => array(array("schemE_ID" => 598, "quantity" => $totalQty, "price" => $totalPrice)),
				"orderProducts" => $orderArray,
				"patientType"=>'O',
				);
				$getRetail = $this->Warehouse_api_model->pushretailorder($pushOrder);
				$pushOrderData=json_encode($pushOrder);
				if($getRetail->status==1){
				 $retailOrderStatus=array('payload_data'=>$pushOrderData,'reponse_message'=>$getRetail->message,'response_id'=>$getRetail->data->id,'status'=>$getRetail->status,'delivery_status'=>'delivered');
				 $this->Order_model->update_retail_order_status($orderId,$retailOrderStatus);
				}else{
                 $retailOrderStatus=array('payload_data'=>$pushOrderData,'reponse_message'=>$getRetail->message,'status'=>0,'delivery_status'=>'pending');
				 $this->Order_model->update_retail_order_status($orderId,$retailOrderStatus);
				}
				 $this->Order_model->remove_cart_order($cartorderId);
				 $orderLink=site_url()."admin/orders/details/".$orderId;
				 $this->session->set_flashdata('success', 'Free Medicine added successfully! Click <a href="'.$orderLink.'" target="blank">here</a> to check details');
                 redirect('admin/orders/open_free_medicine');

			   }
			 }
			}
		   }else{
		   $cartOrderDetails=$this->Order_model->get_cart_order($cartorderId);
		   $data['cart_order_id']=$order_id;
		   $data['cartOrderDetails']=$cartOrderDetails;
		   $data['_view'] = 'admin/order/confirm_open_free_medicine';
           $this->load->view('layouts/admin/body',$data);
		   }
		}else{
		 $this->session->set_flashdata('error', 'Invalid cart order id');
         redirect('admin/orders/confirm_open_free_medicine/'.$order_id);
		}

	}

	 /**
	 * Index Page for this controller.
	 *@param $start - Starting of doctor table's index to get query
	 *
	 */
    function create_order($contact=-1){
		 if(isset($_POST) && count($_POST)>0){
		     $POST = $this->input->post();
			 
		     $branchId=$this->input->post('branch_id');
			 $branchDeatil=$this->Branch_model->get_branch($branchId);
		     $selectedMedicineID=html_escape($this->input->post('selected_medicine_id'));
			 $selectedQty=html_escape($this->input->post('selected_qty'));
			 if(!empty($selectedMedicineID)){
		     $orderArr1=array();
			   foreach($selectedMedicineID as $key=>$medicineID){
				 $orderArr2=array('medicine_id'=>$medicineID,'quantity'=>$selectedQty[$key]);
				 $orderArray[]=array_merge($orderArr1, $orderArr2);
			   }
			$order=array();
			$order['branch_id']=$this->input->post('branch_id');
			$order['patient_admit_type']=$this->input->post('patient_admit_type');
			$order['doctor_name']=$this->input->post('doctor_name');
            $order['contact_no']=$this->input->post('phone');
			$order['alternate_no']=$this->input->post('alternate_phone');
			$order['customer_fname']=$this->input->post('first_name');
			$order['customer_lname']=$this->input->post('last_name');
			$order['email_address']=$this->input->post('email');
			$order['address']=$this->input->post('address');
			$order['state']=$this->input->post('state');
			$order['district']=$this->input->post('district');
			$order['tehsil']=$this->input->post('tehsil');
			$order['area']=$this->input->post('area');
			$order['area_id']=$this->input->post('area_id');
			$order['pin_code']=$this->input->post('pin_code');
			$order['gender']=$this->input->post('gender');
			$order['dob']=$this->input->post('dob');
			$order['age']=$this->input->post('age');
			$order['landmark']=$this->input->post('landmark');
            $order['remark']=$this->input->post('remark');
			$order['disposition_remark']=$this->input->post('disposition_remark');
			$order['symptoms']=$this->input->post('symptoms');
			$order['problem']=$this->input->post('problems');
			$order['discount']=$this->input->post('discount') ? $this->input->post('discount') : 0;
			$order['discount_approved_by']=$this->input->post('discount_approved_by');
			$order['delivery_charges']=$this->input->post('delivery_charge') ? $this->input->post('delivery_charge') : 0;
// 			$order['transactionid']=$this->input->post('transaction_id');
// 			$order['payment_mode']=$this->input->post('payment_mode');
// 			$order['payment_method']=$this->input->post('payment_method');
// 			$order['payment_date']=$this->input->post('transation_date');
			$order['warehouse_id']=$branchDeatil['branch_id'];
			$order['order_detail']=serialize($orderArray);
			$order['order_type']=$this->input->post('order_type');
			$order['created_at']=$this->input->post('order_date').' '.$this->input->post('order_time');
			$order['recieve_amount']=$this->input->post('recieved_amount');
			$order['due_amount']=$this->input->post('due_amount');
			if($this->input->post('advance_amount')){
			$order['advance_amount']=$this->input->post('advance_amount');
			}
			if($this->input->post('order_type')=='prepaid'){
			  $order['advance_amount']=$this->input->post('recieved_amount');  
			}
			$areaName=$this->Order_model->get_area_name_by_areaid($order['area_id']);
			 if($areaName){
			  $order['area']=$areaName;
			}
			
			$order['transactionid']=  $POST['payment']['transaction_id'][0]??'';
			$order['payment_mode']=   $POST['payment']['payment_mode'][0]??'';
			$order['payment_method']= $POST['payment']['payment_method'][0]??'';
			$order['payment_date']= (isset($POST['payment']['transaction_date'][0]))?date('Y-m-d', strtotime($POST['payment']['transaction_date'][0])) :'';

			$order['payment'] = ($POST['payment'])? json_encode($POST['payment']):'';

		    $cartorderId = $this->Order_model->add_order_to_cart($order);
			if($cartorderId>0){
			 $orderId="hiims".date('d')."_".$cartorderId;
             $this->session->set_flashdata('success', 'Product Added successfully| Please Review and Confirm the order');
             redirect('admin/orders/confirm_order/'.$orderId);
			}
		  }else{
		     $this->session->set_flashdata('warning', 'No Product Added! Please select product to review order');
             redirect('admin/orders/open_free_medicine');
		  }
		 }else{
		    if(isset($contact) && $contact>0){
			  $branchId=$this->session->userdata('login_branch');
			  $data['contact_number']=$contact;
              $orderDetail=$this->Order_model->get_order_by_contact($branchId,$contact);
			  $data['orderDetail']=$orderDetail;
			  $data['_view'] = 'admin/order/create_order_form';
              $this->load->view('layouts/admin/body',$data);
		    }else{
              $data['_view'] = 'admin/order/create_order_form';
              $this->load->view('layouts/admin/body',$data);
		    }
		 }
    }

	function confirm_order($order_id){
		$ordID=explode("_",$order_id);
		if($ordID[1]>0){
		  $loginUserID=$this->session->userdata('id');
		  $UserGroupID=$this->session->userdata('group_id');
		  $cartorderId=$ordID[1];
		   if(isset($_POST) && count($_POST) > 0){
			 if($this->input->post('confirm')=="yes"){
			  $cartOrderDetails=$this->Order_model->get_cart_order($cartorderId);
			  $producDetails=unserialize($cartOrderDetails['order_detail']);
			  if(!empty($producDetails)){
              $orderType=$cartOrderDetails['order_type'];
              $branchDetail=$this->Branch_model->get_branch($cartOrderDetails['branch_id']);
			  $kansoftBranchId=$branchDetail['branch_id'];
			   $orderDetArr1=array();
			   $orderArr1=array();
			   $orderProductArr=array();
               $totalQty='';
               $totalPrice='';
			   foreach(unserialize($cartOrderDetails['order_detail']) as $orderDetails){
				 $medicineDetails=$this->Medicine_model->get_medicine($orderDetails['medicine_id']);
				 $orderDetArr2=array(
			      "branch_id" =>$cartOrderDetails['branch_id'],
				  "medicine_id" =>$medicineDetails['id'],
				  "product_id" =>$medicineDetails['product_id'],
				  "name" =>$medicineDetails['name'],
				  "prodcode" =>$medicineDetails['prodcode'],
				  "quantity" =>$orderDetails['quantity'],
				  "remaining_quantity" =>$orderDetails['quantity']
			    );
			     $freeMedParams[]=array_merge($orderDetArr1, $orderDetArr2);
                $barcode=$orderDetails['barcode'] ? $orderDetails['barcode'] : '';
				$orderArr2=array('producT_ID'=>$medicineDetails['product_id'],'quantity'=>$orderDetails['quantity'],'barcode'=>$barcode);
                $orderArray[]=array_merge($orderArr1, $orderArr2);
			    $totalQty+=$orderDetails['quantity'];
                $totalPrice+=$orderDetails['quantity']*$medicineDetails['price'];
                $productPrice=$orderDetails['quantity']*$medicineDetails['price'];

			    for($i=1;$i<=$orderDetails['quantity'];$i++){
				 $orderProduct=array('medicine_id'=>$medicineDetails['id'],'product_id'=>$medicineDetails['product_id'],'medicine_name'=>$medicineDetails['name'],'unit_price'=>$medicineDetails['price'],'price'=>$medicineDetails['price'],'quantity'=>1,'barcode'=>$orderDetails['barcode'],'prodcode'=>$medicineDetails['prodcode'],'hsn_code'=>$medicineDetails['hsn_code'],'gst_rate'=>$medicineDetails['gst_rate'],'s_tax'=>$medicineDetails['s_tax'],'c_tax'=>$medicineDetails['c_tax']);
				 $finalOrderProduct[]=array_merge($orderProductArr, $orderProduct);
				}
				
				if($orderType=='retail'){
				 $dataStock=array("medicine_id"=>$medicineDetails['id'],"qty"=>$orderDetails['quantity'],'type'=>'booked'); 
				 $this->Medicine_model->update_medicine_stock($dataStock);
				}

			   }

               $discount=$cartOrderDetails['discount'];
			   $advanceAmount=$cartOrderDetails['advance_amount'];
			   if($advanceAmount>0){
				$recievedAmount=$advanceAmount;
                $totalRec=$discount + $advanceAmount;
				$dueAmount=$totalPrice - $totalRec;
			   }else{
				$recievedAmount = $totalPrice - $discount;
				$dueAmount=0;
			   }
			  $odrerFinalPrice=$totalPrice-$cartOrderDetails['discount'];
			  $odrerFinalPrice = $this->Order_model->number_decimal_format($odrerFinalPrice);
              $order=array();
			  $order['branch_id']=$cartOrderDetails['branch_id'];
			  $order['contact_no']=$cartOrderDetails['contact_no'];
			  $order['patient_admit_type']=$cartOrderDetails['patient_admit_type'];
			  $order['doctor_name']=$cartOrderDetails['doctor_name'];
			  $order['customer_name']=$cartOrderDetails['customer_fname'];
			  $order['email_address']=$cartOrderDetails['email_address'];
			  $order['gender'] = $cartOrderDetails['gender'];
			  $order['age'] = $cartOrderDetails['age'];
			  $order['dob'] = $cartOrderDetails['dob'];
			  $order['address']=$cartOrderDetails['address'];
			  $order['state']=$cartOrderDetails['state'];
			  $order['district']=$cartOrderDetails['district'];
			  $order['tehsil']=$cartOrderDetails['tehsil'];
			  $order['area']=$cartOrderDetails['area'];
			  $order['area_id']=$cartOrderDetails['area_id'];
			  $order['pin_code']=$cartOrderDetails['pin_code'];
			  $order['landmark'] = $cartOrderDetails['landmark'];
			  $order['remark'] = $cartOrderDetails['remark'];
			  $order['quantity'] =  $totalQty;
			  $order['disposition_remark'] = $cartOrderDetails['disposition_remark'];
			  $order['order_price']=$odrerFinalPrice;
			  $order['discount']=$cartOrderDetails['discount'];
			  $order['discount_approved_by']=$cartOrderDetails['discount_approved_by'];
			  $order['advance_amount']=$cartOrderDetails['advance_amount'];
			  $order['recieved_amount']=$recievedAmount;
			  $order['due_amount']=$dueAmount;
			  $order['transactionid']=$cartOrderDetails['transactionid'];
			  $order['payment_mode']=$cartOrderDetails['payment_mode'];
			  $order['payment_method']=$cartOrderDetails['payment_method'];
			  $order['payment_date']=$cartOrderDetails['payment_date'];
			  $order['delivery_charges'] = $cartOrderDetails['delivery_charges'];
			  $order['payment']=$cartOrderDetails['payment'];
			  $order['created_at'] = $cartOrderDetails['created_at'];
			  $order['warehouse_id']=$kansoftBranchId;
			  if($orderType=='retail'){
				$order['order_scheme']=serialize(array(array("schemE_ID" => 598, "quantity" => $totalQty, "price" => $cartOrderDetails['order_price'])));
				$order['delivery_status']='delivered';
			  }
			  //$order['order_detail']=serialize($orderArray);
			  $order['order_type']=$cartOrderDetails['order_type'];
			  $order['patient_type']=$patientData['patient_type'];
			  $order['added_by'] = $loginUserID;
			  $order['group_id'] = $UserGroupID;
              $orderId = $this->Order_model->add_retail_order($order);
			if($orderId){
				$totalTax=0;
				$disPercentage = ($cartOrderDetails['discount'] * 100) / $totalPrice;

				 foreach($finalOrderProduct as $key=>$orderProduct){
                 $finalOrderProduct[$key]['order_id']=$orderId;
				 $discount=($orderProduct['price'] * $disPercentage) / 100;
				 $finalOrderProduct[$key]['discount']=round($discount, 2);
				 $finalPrice=$orderProduct['price']-round($discount, 2);
				 $finalOrderProduct[$key]['final_price']=round($finalPrice, 2);
				 $totalGST= number_format($finalPrice-($finalPrice*(100/(100+$orderProduct['gst_rate']))),2);
				 $finalOrderProduct[$key]['gst_price']=round($totalGST, 2);
				 $totalTax+=$totalGST;
				}
				if($finalOrderProduct){
				  $this->Order_model->add_order_product($finalOrderProduct);
				}

                //add order invoice start here
				$lastSerialNo=$this->Patient_invoices_model->get_last_payment_invoice();
				$newSerialNo = sprintf("%05d", $lastSerialNo['serial_no']+1);
				$invoice['order_id']=$orderId;
				$invoice['branch_id']=$cartOrderDetails['branch_id'];
				$invoice['patient_name']=$cartOrderDetails['customer_fname'];
				$invoice['patient_location']=$cartOrderDetails['state'];
				$invoice['patient_address']=$cartOrderDetails['address'];
				$invoice['billing_location']=$cartOrderDetails['address'];
				$invoice['company_initials']='JS';
				$invoice['year']=date('Y');
				$invoice['month']=date('m');
				$invoice['serial_no']=$newSerialNo;
				$invoice['payment_type']='product';
				$invoice['payment_status']='paid';
				$invoice['added_by']=$this->session->userdata('id');
				$invoiceID="JS/".date('Y').'/'.date('m').'/'.$newSerialNo;

				$invoice['amount_with_tax']=$odrerFinalPrice;
				$invoice['amount_without_tax']=$odrerFinalPrice-$totalTax;
				$invoice['discount']=$cartOrderDetails['discount'];
				$invoice['gst_amount']=$totalTax;
				$invoice['patient_type']='free_medicine';
				$invoice['created']=$cartOrderDetails['created_at'];
				$newInvoiceID=$this->Patient_invoices_model->add_invoice($invoice);
			    //add order invoice end here
				if($cartOrderDetails['due_amount']){
					$dueParams=array(
					"UHID"=>$cartOrderDetails['patient_uhid'],
					"branch_id"=>$cartOrderDetails['branch_id'],
					"contact_number"=>$cartOrderDetails['contact_no'],
					"patient_name"=>$cartOrderDetails['customer_fname'],
					"order_id"=>$orderId,
					"invoice_id"=>$newInvoiceID,
					"order_amount"=>$odrerFinalPrice,
					"recieved_amount"=>$cartOrderDetails['recieve_amount'],
					"due_amount"=>$cartOrderDetails['due_amount'],
					"remark"=>"Order created by pharmacist",
					"added_by" => $loginUserID
					);	
					$this->Order_model->add_patient_due_amount($dueParams);
				   }
				if($cartOrderDetails['patient_admit_type']=='opd'){ $patienType='O'; }elseif($cartOrderDetails['patient_admit_type']=='ipd'){ $patienType='I'; }else{ $patienType='D'; }
			    $pushOrder = array(
				"SALE_ID" => $orderId,
				"H_AGENT_ID" => "0",
				"Contact_No" => $cartOrderDetails['contact_no'],
				"Customer_FName" => $cartOrderDetails['customer_fname'],
				"Address" => $cartOrderDetails['address'],
				"Gender" => $cartOrderDetails['gender'],
				"Age" => $cartOrderDetails['age'],
				"AREA_ID" => $cartOrderDetails['area_id'],
				"Landmark" => $cartOrderDetails['landmark'],
				"Disposition_Remark" => $cartOrderDetails['disposition_remark'],
				"ORDER_PRICE" => ((float)$odrerFinalPrice + (float)$cartOrderDetails['delivery_charges']) ,
				"DISCOUNT" => $cartOrderDetails['discount'],
                "DELIVERY_CHARGES" => $cartOrderDetails['delivery_charges'],
				"AdvanceAmount" => ((float)$cartOrderDetails['advance_amount'] + (float)$cartOrderDetails['delivery_charges']),
				"ORDER_DATE" => date("Y-m-d", strtotime($cartOrderDetails['created_at'])),
				"Warehouse_id" => $kansoftBranchId,
				"patientType"=>$patienType,
				"international" => $cartOrderDetails['pin_code']=='777777'?true:false,
				"orderScheme" => array(array("schemE_ID" => 598, "quantity" => $totalQty, "price" => $totalPrice)),
				"orderProducts" => $orderArray,
				);
				 if($cartOrderDetails['order_type']!='retail' && $cartOrderDetails['discount']>0){
				 $pushOrderData=json_encode($pushOrder);	
                 $retailOrderStatus=array('payload_data'=>$pushOrderData,'reponse_message'=>'Order pending due to discount approval','status'=>0,'delivery_status'=>'pending');
				 $this->Order_model->update_retail_order_status($orderId,$retailOrderStatus);
                 $this->Order_model->remove_cart_order($cartorderId);
				 $orderLink=site_url()."admin/orders/details/".$orderId;
				 $this->session->set_flashdata('warning', 'Order discount pending for approval! Click <a href="'.$orderLink.'" target="blank">here</a> to check details');
                 redirect('admin/orders/create_order');
                }else{
				 $getRetail = $this->Warehouse_api_model->pushcustomerorder($orderType,$pushOrder);
			     $pushOrderData=json_encode($pushOrder);
				 if($getRetail->status==1){
				  if($orderType=='retail'){ $delivery_status='delivered'; }else{ $delivery_status='new'; }
				   $retailOrderStatus=array('payload_data'=>$pushOrderData,'reponse_message'=>$getRetail->message,'response_id'=>$getRetail->data->id,'status'=>$getRetail->status,'delivery_status'=>$delivery_status);
				   $this->Order_model->update_retail_order_status($orderId,$retailOrderStatus);
				  }else{
                  $retailOrderStatus=array('payload_data'=>$pushOrderData,'reponse_message'=>$getRetail->message,'status'=>0,'delivery_status'=>'pending');
				  $this->Order_model->update_retail_order_status($orderId,$retailOrderStatus);
				 }
                }
				 $this->Order_model->remove_cart_order($cartorderId);
				 $orderLink=site_url()."admin/orders/details/".$orderId;
				 $this->session->set_flashdata('success', 'Medicine order created successfully! Click <a href="'.$orderLink.'" target="blank">here</a> to check details');
                 redirect('admin/orders/create_order');

			   }
			   }else{
                $this->session->set_flashdata('error', 'cart item not valid! please try again');
                redirect('admin/orders/confirm_order/'.$order_id);
			  }	
			}
		   }else{
		    $cartOrderDetails=$this->Order_model->get_cart_order($cartorderId);
		    $data['cart_order_id']=$order_id;
		    $data['cartOrderDetails']=$cartOrderDetails;
		    $data['_view'] = 'admin/order/confirm_order';
            $this->load->view('layouts/admin/body',$data);
		   }
		}else{
		 $this->session->set_flashdata('error', 'Invalid cart order id');
         redirect('admin/orders/confirm_order/'.$order_id);
		}

	}

	  function order_medicine_barcode_update(){
		$cart_order_id = html_escape($this->input->post('cart_order_id'));
		$branch_id = html_escape($this->input->post('branch_id'));
		$product_id = html_escape($this->input->post('product_id'));
		$qty = html_escape($this->input->post('qty'));
		$item_qty = html_escape($this->input->post('item_qty'));
        $medicine_id = html_escape($this->input->post('medicine_id'));

		//$barcodeStatus=array();
		$orderArr1=array();
		$itemQty=$item_qty/$qty;
		for($i=1; $i<=$qty;$i++){
		 $barcode =strtoupper(html_escape($this->input->post('barcode_'.$i)));
		 $status=$this->Order_model->order_medicine_barcode_update($branch_id,$product_id,$barcode);
         //$barcodeStatus[$barcode]=$status;
		 $orderArr2=array('medicine_id'=>$medicine_id,'quantity'=>1,'item_qty'=>$itemQty,'barcode'=>$barcode);
		 $orderArray[]=array_merge($orderArr1, $orderArr2);
        }

		$ordID=explode("_",$cart_order_id);
		if($ordID[1]>0){
		  $cartorderId=$ordID[1];
		  $cartOrderDetails=$this->Order_model->get_cart_order($cartorderId);
		  $orderDetails=unserialize($cartOrderDetails['order_detail']);
		  foreach($orderDetails as $key=>$ordDetail){
			if($ordDetail['medicine_id']==$medicine_id){
             unset($orderDetails[$key]);
			 $finalOrderDetails[]=array_merge($orderDetails, $orderArray);
			}
		  }
		  $OrderDetails = array_shift($finalOrderDetails);
          $finalOrderDetail=array('order_detail'=>serialize($OrderDetails));
		  //print_r($finalOrderDetail); die;
		  $this->Order_model->update_cart_order($cartorderId,$finalOrderDetail);
		}
		//if(!empty($barcodeStatus) && $medicine_id>0){
		 //  $dataStock=array("medicine_id"=>$medicine_id,"qty"=>$qty,'type'=>'booked');
	      // $this->Medicine_model->update_medicine_stock($dataStock);
	     //}
		$this->session->set_flashdata('success', "Order Medicine Barcode Status Updated successfully");
	    redirect('admin/orders/confirm_open_free_medicine/'.$cart_order_id);
	}

	function customer_order_medicine_barcode_update(){
		$cart_order_id = html_escape($this->input->post('cart_order_id'));
		$branch_id = html_escape($this->input->post('branch_id'));
		$product_id = html_escape($this->input->post('product_id'));
		$qty = html_escape($this->input->post('qty'));
        $medicine_id = html_escape($this->input->post('medicine_id'));

		//$barcodeStatus=array();
		$orderArr1=array();
		for($i=1; $i<=$qty;$i++){
		 $barcode =strtoupper(html_escape($this->input->post('barcode_'.$i)));
		 $status=$this->Order_model->order_medicine_barcode_update($branch_id,$product_id,$barcode);
         //$barcodeStatus[$barcode]=$status;
		 $orderArr2=array('medicine_id'=>$medicine_id,'quantity'=>1,'barcode'=>$barcode);
		 $orderArray[]=array_merge($orderArr1, $orderArr2);
        }

		$ordID=explode("_",$cart_order_id);
		if($ordID[1]>0){
		  $cartorderId=$ordID[1];
		  $cartOrderDetails=$this->Order_model->get_cart_order($cartorderId);
		  $orderDetails=unserialize($cartOrderDetails['order_detail']);
		  foreach($orderDetails as $key=>$ordDetail){
			if($ordDetail['medicine_id']==$medicine_id){
             unset($orderDetails[$key]);
			 $finalOrderDetails[]=array_merge($orderDetails, $orderArray);
			}
		  }
		  $OrderDetails = array_shift($finalOrderDetails);
          $finalOrderDetail=array('order_detail'=>serialize($OrderDetails));
		  $this->Order_model->update_cart_order($cartorderId,$finalOrderDetail);
		}
		//if(!empty($barcodeStatus) && $medicine_id>0){
		 //  $dataStock=array("medicine_id"=>$medicine_id,"qty"=>$qty,'type'=>'booked');
	      // $this->Medicine_model->update_medicine_stock($dataStock);
	     //}
		$this->session->set_flashdata('success', "Order Medicine Barcode Status Updated successfully");
	    redirect('admin/orders/confirm_order/'.$cart_order_id);
	}


	/**
     * order cancel
	 * @param $id - primary key to get record
	 *
     */
	function cancel($orderid){
		if($orderid>0){
		$cancelOrderId=$orderid;
		$loginUserID=$this->session->userdata('id');
		$cancelRemark = html_escape($this->input->post('cancel_remark'));
     	$orderDetail = $this->Order_model->get_order($orderid);
		
     	if($orderDetail['resale_id']>0){
     	  $cancelOrderId=$orderDetail['resale_id'];  
     	}
		 if(!empty($orderDetail)){
			if($orderDetail['delivery_status']=='cancelled' || $orderDetail['delivery_status']=='RTO'){
			  $deliveryStatus=$orderDetail['delivery_status'];
			  $this->session->set_flashdata('error', 'Error! Order is already '.$deliveryStatus);
              redirect('admin/orders/details/'.$orderid);
			}else{
			 $cancelOrder = $this->Warehouse_api_model->cancelOrder($cancelOrderId);
			  if($cancelOrder->status==1 || $orderDetail['sell_type']=='service'){
			   $invStatusData=array('order_status'=>'cancelled');
			   $this->Patient_invoices_model->update_invoice_by_orderid($orderid,$invStatusData);
			   $OrderData=array('delivery_status'=>'cancelled','delivery_remark'=>$cancelRemark,'cancel_by'=>$loginUserID);
			   $updStatus=$this->Order_model->update_order($orderid,$OrderData);
			   $orderProduct=$this->Order_model->get_order_product_detail($orderid);

			    if( isset($orderDetail['id']) && isset($orderDetail['patient_uhid']) ){
					$where = ['patient_id' => $orderDetail['patient_uhid'], 'order_id' => $orderDetail['id'] ];
					$this->Wallet_model->isOrderDeleteOrCancel($where);
					$this->Arogya_model->isOrderDeleteOrCancel(['uhid' => $orderDetail['patient_uhid'], 
							'order_id' => $orderid ]);
				}

			   if($orderDetail['open']=='yes'){
			     if($updStatus){
				 foreach($orderProduct as $product){
					$getProduct=$this->Medicine_model->get_open_free_medicine($product['medicine_id'],$product['product_id']);
				    $quantity=$getProduct['quantity']-$product['item_qty'];
					$remainingQuantity=$getProduct['remaining_quantity']-$product['item_qty'];
					$openMedArray=array('quantity'=>$quantity,'remaining_quantity'=>$remainingQuantity);
                  	$this->Medicine_model->update_open_free_medicine($getProduct['id'],$openMedArray);
				  }
			     }
			   }else{
				 if($updStatus){
				 foreach($orderProduct as $product){
					if(!empty($product['barcode'])){
                     $this->Order_model->update_cancel_product_barcode($product['product_id'],$product['barcode']);
					}
				  }
			     }
			   }

			   	if(!empty($orderDetail['sf_order_id'])){	
					$this->SaleforceCancelOrder($orderDetail);
				}
				
				
				$this->load->library('NetsuiteService');
				$this->netsuiteservice->serviceReturn(array_merge($orderDetail, ['reason' => $cancelRemark, 'slug' => 'cancel_order']));
			   $this->session->set_flashdata('success', 'Success! Order cancelled successfully');
               redirect('admin/orders/details/'.$orderid);
			  }else{
			   $this->session->set_flashdata('error', 'Error! '.$cancelOrder->errorMessage);
               redirect('admin/orders/details/'.$orderid);
			  }
			}
		 }else{
		  $this->session->set_flashdata('error', 'Error! Order not found');
          redirect('admin/orders/details/'.$orderid);
		 }
		}else{
		 $this->session->set_flashdata('error', 'Invalid Order ID');
         redirect('admin/orders/details/'.$orderid);
		}
	}

/**
     * failed order push again
	 * @param $id - primary key to get record
	 *
     */
	function push_order($orderid){
		if($orderid>0){
		$orderDetail = $this->Order_model->get_order($orderid);
		if(!empty($orderDetail)){
			if($orderDetail['status']==0){
			 $data['order_id']=$orderid;
		     $data['OrderDetails']=$orderDetail;
			 $data['_view'] = 'admin/order/repush_order';
		     $this->load->view('layouts/admin/body',$data);
			}else{
             $this->session->set_flashdata('success', 'Success! Order already created');
             redirect('admin/orders/push_order/'.$orderid);
			}
		 }else{
		  $this->session->set_flashdata('error', 'Error! Order not found');
          redirect('admin/orders/push_order/'.$orderid);
		 }

		}else{
		 $this->session->set_flashdata('error', 'Invalid Order ID');
         redirect('admin/orders/push_order/'.$orderid);
		}
	}

	function order_push_again($orderid){
		if($orderid>0){
		$pustOrderId=$orderid;
		$orderDetail = $this->Order_model->get_order($pustOrderId);
		if(!empty($orderDetail)){
			if($orderDetail['status']==""){
				$getRetail = $this->Warehouse_api_model->pushExistOrderAgain($orderDetail);
				$this->load->library('NetsuiteService');
				$netSuiteOrderLogs = $this->netsuiteservice->getNetsuiteOrderId($orderDetail);
			 	if($getRetail->status==1){
					if($netSuiteOrderLogs){
						$this->netsuiteservice->invoiceCreationRepush(['order' => $netSuiteOrderLogs, 'slug' => 'repush_product', 
															'sync' => 1] );
					}
				    $orderType=$orderDetail['order_type'];
				    if($orderType=='retail'){ $delivery_status='delivered'; }else{ $delivery_status='new'; }
				  	$retailOrderStatus=array('reponse_message'=>$getRetail->message,'response_id'=>$getRetail->data->id,'status'=>$getRetail->status,'delivery_status'=>$delivery_status);
					$this->Order_model->update_retail_order_status($pustOrderId,$retailOrderStatus);
					$this->session->set_flashdata('success', 'Success! Order generated successfully');
					redirect('admin/orders/index');
				}elseif($getRetail->data->id>0){
					$orderType=$orderDetail['order_type'];
					if($orderType=='retail'){ $delivery_status='delivered'; }else{ $delivery_status='new'; }
					$retailOrderStatus=array('reponse_message'=>$getRetail->message,'response_id'=>$getRetail->data->id,'status'=>1,'delivery_status'=>$delivery_status);
					$this->Order_model->update_retail_order_status($pustOrderId,$retailOrderStatus);
					if($netSuiteOrderLogs){
						$this->netsuiteservice->invoiceCreationRepush(['order' => $netSuiteOrderLogs, 'slug' => 'repush_product', 
															'sync' => 1, 'netsuiteLogId' => $netSuiteOrderId ] );
					}
				  $this->session->set_flashdata('success', 'Success! Order generated successfully');
                  redirect('admin/orders/index');
				}else{
                  $retailOrderStatus=array('reponse_message'=>$getRetail->message,'status'=>0,'delivery_status'=>'pending');
				  $this->Order_model->update_retail_order_status($pustOrderId,$retailOrderStatus);
				  $this->session->set_flashdata('error', 'Error! '.$getRetail->errorMessage);
                  redirect('admin/orders/push_order/'.$pustOrderId);
				}

			}else{
             $this->session->set_flashdata('success', 'Success! Order already created');
             redirect('admin/orders/push_order/'.$pustOrderId);
			}
		 }else{
		  $this->session->set_flashdata('error', 'Error! Order not found');
          redirect('admin/orders/push_order/'.$pustOrderId);
		 }

		}else{
		 $this->session->set_flashdata('error', 'Invalid Order ID');
         redirect('admin/orders/push_order/'.$orderid);
		}

	}

	function invoice($orderid=-1){
		   if($orderid>0){
		    $invoiceDetail = $this->Order_model->get_order_invoice($orderid);
			$invoiceSrNumber=$invoiceDetail['company_initials'].'/'.$invoiceDetail['year'].'/'.$invoiceDetail['month'].'/'.$invoiceDetail['serial_no'];
			//$patientTPA = false;
			$showExpiryDate = false;
			$showBatchNo = false;
			// if($invoiceDetail['patientTPA'] == "TPA (Private Insurance)"){ 
			// 	$patientTPA = true;	
			// }
			  $totalGST = 0;
			$amountAmount = 0;
			$combinedMedicines = [];
			$branch_id = isset($invoiceDetail['branch_id']) ? $invoiceDetail['branch_id'] : null;
			foreach ($invoiceDetail['invoiceProduct'] as $medicine) {
					if ($medicine['status'] !== 'returned') {
						$medicineId = $medicine['medicine_id'];

						// if ((!empty($medicine['expiry_date']) && $medicine['expiry_date'] != '0000-00-00') || !empty($medicine['batch_no'])) {
						// 	$patientTPA = true; // Set if any medicine has both values
						// }
						if (!empty($medicine['expiry_date']) && $medicine['expiry_date'] != '0000-00-00') {
								$showExpiryDate = true;
						}
						if (!empty($medicine['batch_no'])) {
								$showBatchNo = true;
						}

						if (!isset($combinedMedicines[$medicineId])) {

							if($branch_id == 212){
								$medicine['gst_rate'] = 0;
							}
							$combinedMedicines[$medicineId] = [
								'quantity' => 0,
								'unit_price' => $medicine['unit_price'],
								'discount' => 0,
								'gst_rate' => $medicine['gst_rate'],
								'status'   => $medicine['status'],
								'hsn_code' => $medicine['hsn_code'],
								'batch_no' => $medicine['batch_no'],
								'expiry_date' => $medicine['expiry_date'],
								'medicine_name' => $medicine['medicine_name'],
							];
						}
						$combinedMedicines[$medicineId]['quantity'] += $medicine['quantity'];
						$combinedMedicines[$medicineId]['discount'] += $medicine['discount'];
					}
				}

			foreach ($combinedMedicines as $medicine) {
					$totalAmount = $medicine['quantity'] * $medicine['unit_price'];
					$amountAfterDisc = $totalAmount - $medicine['discount'];
					if($branch_id == 212){
							$medicine['gst_rate'] = 0;
					}
					// Calculate GST portion from GST-inclusive amount
					$gstPart = $amountAfterDisc - ($amountAfterDisc * (100 / (100 + $medicine['gst_rate'])));
					//$totalGST+= number_format($amountAfterDisc-($amountAfterDisc*(100/(100+$medicine['gst_rate']))),2);
					$totalGST += round($gstPart, 2);
					$amountAmount += $amountAfterDisc;
				}	
			
			//   foreach($invoiceDetail['invoiceProduct'] as $Medicine){  
			//     if($Medicine['status']!='returned'){
			//        $totalAmount=$Medicine['quantity']*$Medicine['unit_price'];
			//        $amountAtferDisc=$totalAmount-$Medicine['discount'];
			//        $totalGST+= number_format($amountAtferDisc-($amountAtferDisc*(100/(100+$Medicine['gst_rate']))),2);
			//        $amountAmount+=$amountAtferDisc;
        	//     } 
			//    }

			
			// if(__superAdmin()){
			// 		var_dump($amountAmount);
			// 		var_dump($totalGST);
			// 		die('kkk1');
			// 	}

			
			$amountAmount = ($amountAmount > 0 )? $amountAmount: 0;

			$invoiceTotalinWord = $this->Order_model->convert_number_to_word(trim($amountAmount));  
			//$gstTotalinWord = $this->Order_model->convert_number_to_word(trim($amountAmount-$totalGST));
			$gstTotalinWord = $this->Order_model->convert_number_to_word(trim($totalGST));
		    //echo "<pre>"; print_r($invoiceDetail);
		    //die;
		   // get the HTML
			ob_start();
			//include(APPPATH.'views/admin/order/order_invoice.php');
			if($invoiceDetail['payment_type']=='product'){
			 if($branch_id == 212){	
					include(APPPATH.'views/admin/order/product_invoice_nogst.php');
				}else{
					include(APPPATH.'views/admin/order/product_invoice.php');	
				}
			}else{
			 if($branch_id == 212){
					include(APPPATH.'views/admin/order/service_invoice_nogst.php');   
				}else{
					include(APPPATH.'views/admin/order/service_invoice.php');   
				}   
			}
			$html = ob_get_clean();
			include(APPPATH."third_party/mpdf60/mpdf.php");
			$mpdf=new mPDF('','A4');
			//$mpdf=new mPDF('c','A4','','',32,25,27,25,16,13);
			//$mpdf->mirrorMargins = true;
		    $mpdf->SetDisplayMode('fullpage');
			//==============================================================
			$mpdf->autoScriptToLang = true;
			$mpdf->baseScript = 1;	// Use values in classes/ucdn.php  1 = LATIN
			$mpdf->autoVietnamese = true;
			$mpdf->autoArabic = true;
			$mpdf->autoLangToFont = true;
			$mpdf->setAutoBottomMargin = 'stretch';
			$stylesheet = file_get_contents(APPPATH."third_party/mpdf60/lang2fonts.css");
			$mpdf->WriteHTML($stylesheet,1);
			$mpdf->WriteHTML($html);
			//$mpdf->AddPage();
			$mpdf->Output($filePath);
			$mpdf->Output();
			//$mpdf->Output( $filePath,'S');
			exit;
		   }
	}

	public function get_detailed_bill() {
		$id = $this->input->post('id');
		if(!$id) {
			_setAlert('error_flash', 'Bill id not found', 1);
		}
		
		$ins = [
			'order_id' 	=> $id,
			'remarks'  	=> html_escape(trim($this->input->post('remarks'))),
			'branch_id' => getBranch(),
			'added_by'  => _allSession('id'),
			'group_id'  => _allSession('group_id'),
		];

		$this->db->insert('detailed_bill_downloads', $ins);

		redirect('admin/orders/detailed_invoice/' . $id);
	}

	function detailed_invoice($orderid=-1) {
		$loginUserID = _allSession('id');
		if($loginUserID != 509) {
			$check = $this->db->select('id')->where(['order_id' => $orderid, 'added_by' => $loginUserID])->get('detailed_bill_downloads')->row_array();
			if(empty($check)) {
				show_404();
			}
		}

		if($orderid > 0) {
		    // $invoiceDetail = $this->Order_model->get_order_detailed_invoice($orderid);
		    $invoiceDetail = $this->Order_model->get_order_detailed_invoice_test($orderid);

			

			// pre($invoiceDetail);exit;
			$invoiceSrNumber = $invoiceDetail['company_initials'].'/'.$invoiceDetail['year'].'/'.$invoiceDetail['month'].'/'.$invoiceDetail['serial_no'];
			
			$showExpiryDate = false;
			$showBatchNo = false;
			$totalGST = 0;
			$amountAmount = 0;
			$combinedMedicines = [];
			$branch_id = isset($invoiceDetail['branch_id']) ? $invoiceDetail['branch_id'] : null;
			foreach ($invoiceDetail['invoiceProduct'] as $medicine) {
				if ($medicine['status'] !== 'returned') {
					// $medicineId = $medicine['medicine_id'];
					$medicineId = $medicine['medicine_id'] . '_' . !empty($medicine['inner_services']);

					if (!empty($medicine['expiry_date']) && $medicine['expiry_date'] != '0000-00-00') {
						$showExpiryDate = true;
					}
					if (!empty($medicine['batch_no'])) {
						$showBatchNo = true;
					}

					if (!isset($combinedMedicines[$medicineId])) {

						if($branch_id == 212) {
							$medicine['gst_rate'] = 0;
						}

						$combinedMedicines[$medicineId] = [
							'quantity' => 0,
							'unit_price' => $medicine['unit_price'],
							'discount' => 0,
							'gst_rate' => $medicine['gst_rate'],
							'status'   => $medicine['status'],
							'hsn_code' => $medicine['hsn_code'],
							'batch_no' => $medicine['batch_no'],
							'expiry_date' => $medicine['expiry_date'],
							'medicine_name' => $medicine['medicine_name'],
						];
					}

					$combinedMedicines[$medicineId]['quantity'] += $medicine['quantity'];
					$combinedMedicines[$medicineId]['discount'] += $medicine['discount'];
					$combinedMedicines[$medicineId]['inner_services'] = $medicine['inner_services'];
				}
			}

			foreach ($combinedMedicines as $medicine) {
				$totalAmount = $medicine['quantity'] * $medicine['unit_price'];
				$amountAfterDisc = $totalAmount - $medicine['discount'];
				if($branch_id == 212) {
					$medicine['gst_rate'] = 0;
				}
				// Calculate GST portion from GST-inclusive amount
				$gstPart = $amountAfterDisc - ($amountAfterDisc * (100 / (100 + $medicine['gst_rate'])));
				$totalGST += round($gstPart, 2);
				$amountAmount += $amountAfterDisc;
			}	
			
			$invoiceTotalinWord = $this->Order_model->convert_number_to_word(trim($amountAmount));  
			$gstTotalinWord = $this->Order_model->convert_number_to_word(trim($totalGST));
		    
			//pre($combinedMedicines); die;
		   	// get the HTML
			ob_start();
			include(APPPATH . 'views/admin/order/detailed_service_invoice.php');

			$html = ob_get_clean();
			include(APPPATH . "third_party/mpdf60/mpdf.php");
			$mpdf=new mPDF('','A4');
		    $mpdf->SetDisplayMode('fullpage');
			//==============================================================
			$mpdf->autoScriptToLang = true;
			$mpdf->baseScript = 1;	// Use values in classes/ucdn.php  1 = LATIN
			$mpdf->autoVietnamese = true;
			$mpdf->autoArabic = true;
			$mpdf->autoLangToFont = true;
			$mpdf->setAutoBottomMargin = 'stretch';
			$stylesheet = file_get_contents(APPPATH."third_party/mpdf60/lang2fonts.css");
			$mpdf->WriteHTML($stylesheet,1);
			$mpdf->WriteHTML($html);
			$mpdf->Output($filePath);
			$mpdf->Output();
			exit;
		}
	}

	function detailed_invoice_test($orderid=-1) {
		$loginUserID = _allSession('id');
		if($loginUserID != 509) {
			$check = $this->db->select('id')->where(['order_id' => $orderid, 'added_by' => $loginUserID])->get('detailed_bill_downloads')->row_array();
			if(empty($check)) {
				show_404();
			}
		}

		if($orderid > 0) {
		    $invoiceDetail = $this->Order_model->get_order_detailed_invoice_test($orderid);
			

			// pre($invoiceDetail);exit;
			$invoiceSrNumber = $invoiceDetail['company_initials'].'/'.$invoiceDetail['year'].'/'.$invoiceDetail['month'].'/'.$invoiceDetail['serial_no'];
			
			$showExpiryDate = false;
			$showBatchNo = false;
			$totalGST = 0;
			$amountAmount = 0;
			$combinedMedicines = [];
			$branch_id = isset($invoiceDetail['branch_id']) ? $invoiceDetail['branch_id'] : null;
			foreach ($invoiceDetail['invoiceProduct'] as $medicine) {
				if ($medicine['status'] !== 'returned') {
					$medicineId = $medicine['medicine_id'] . '_' . !empty($medicine['inner_services']);

					if (!empty($medicine['expiry_date']) && $medicine['expiry_date'] != '0000-00-00') {
						$showExpiryDate = true;
					}
					if (!empty($medicine['batch_no'])) {
						$showBatchNo = true;
					}

					if (!isset($combinedMedicines[$medicineId])) {

						if($branch_id == 212) {
							$medicine['gst_rate'] = 0;
						}

						$combinedMedicines[$medicineId] = [
							'quantity' => 0,
							'unit_price' => $medicine['unit_price'],
							'discount' => 0,
							'gst_rate' => $medicine['gst_rate'],
							'status'   => $medicine['status'],
							'hsn_code' => $medicine['hsn_code'],
							'batch_no' => $medicine['batch_no'],
							'expiry_date' => $medicine['expiry_date'],
							'medicine_name' => $medicine['medicine_name'],
						];
					}

					$combinedMedicines[$medicineId]['quantity'] += $medicine['quantity'];
					$combinedMedicines[$medicineId]['discount'] += $medicine['discount'];
					$combinedMedicines[$medicineId]['inner_services'] = $medicine['inner_services'];
				}
			}

			foreach ($combinedMedicines as $medicine) {
				$totalAmount = $medicine['quantity'] * $medicine['unit_price'];
				$amountAfterDisc = $totalAmount - $medicine['discount'];
				if($branch_id == 212) {
					$medicine['gst_rate'] = 0;
				}
				// Calculate GST portion from GST-inclusive amount
				$gstPart = $amountAfterDisc - ($amountAfterDisc * (100 / (100 + $medicine['gst_rate'])));
				$totalGST += round($gstPart, 2);
				$amountAmount += $amountAfterDisc;
			}	
			
			$invoiceTotalinWord = $this->Order_model->convert_number_to_word(trim($amountAmount));  
			$gstTotalinWord = $this->Order_model->convert_number_to_word(trim($totalGST));
		    
		   	// get the HTML
			ob_start();
			include(APPPATH . 'views/admin/order/detailed_service_invoice.php');

			$html = ob_get_clean();
			include(APPPATH . "third_party/mpdf60/mpdf.php");
			$mpdf=new mPDF('','A4');
		    $mpdf->SetDisplayMode('fullpage');
			//==============================================================
			$mpdf->autoScriptToLang = true;
			$mpdf->baseScript = 1;	// Use values in classes/ucdn.php  1 = LATIN
			$mpdf->autoVietnamese = true;
			$mpdf->autoArabic = true;
			$mpdf->autoLangToFont = true;
			$mpdf->setAutoBottomMargin = 'stretch';
			$stylesheet = file_get_contents(APPPATH."third_party/mpdf60/lang2fonts.css");
			$mpdf->WriteHTML($stylesheet,1);
			$mpdf->WriteHTML($html);
			$mpdf->Output($filePath);
			$mpdf->Output();
			exit;
		}
	}

		function patient_invoice($orderid=-1){
		   if($orderid>0){
		    $invoiceDetail = $this->Order_model->get_patient_order_invoice($orderid);
			$invoiceSrNumber=$invoiceDetail['company_initials'].'/'.$invoiceDetail['year'].'/'.$invoiceDetail['month'].'/'.$invoiceDetail['serial_no'];
		    //die;
		   // get the HTML
			ob_start();
			include(APPPATH.'views/admin/order/patient_order_invoice.php');
			$html = ob_get_clean();
			include(APPPATH."third_party/mpdf60/mpdf.php");
			$mpdf=new mPDF('','A4');
			//$mpdf=new mPDF('c','A4','','',32,25,27,25,16,13);
			//$mpdf->mirrorMargins = true;
		    $mpdf->SetDisplayMode('fullpage');
			//==============================================================
			$mpdf->autoScriptToLang = true;
			$mpdf->baseScript = 1;	// Use values in classes/ucdn.php  1 = LATIN
			$mpdf->autoVietnamese = true;
			$mpdf->autoArabic = true;
			$mpdf->autoLangToFont = true;
			$mpdf->setAutoBottomMargin = 'stretch';
			$stylesheet = file_get_contents(APPPATH."third_party/mpdf60/lang2fonts.css");
			$mpdf->WriteHTML($stylesheet,1);
			$mpdf->WriteHTML($html);
			//$mpdf->AddPage();
			$mpdf->Output($filePath);
			$mpdf->Output();
			//$mpdf->Output( $filePath,'S');
			exit;
		   }
	}

	function draftBill(){
		$GET = htmlEscape($_GET);
		$where = [];
		if(isset($GET['order_id'])){
			$where = ['draft_billing.order_id' => decrypt($GET['order_id'])];
		}
		if(isset($GET['draft_id'])){
			$where = ['draft_billing.id' => decrypt($GET['draft_id'])];
		}
		$invoiceDetail = $this->Order_model->draftInvoicePdf($where);
		if(!$invoiceDetail){
			_setAlert('error_flash', 'No draft bill found for this patient ID.', 1);
		}
		ob_start();
		include(APPPATH.'views/admin/order/draft_billing_invoice.php');	
		$html = ob_get_clean();
		include(APPPATH."third_party/mpdf60/mpdf.php");
		$mpdf=new mPDF('','A4');
		//$mpdf=new mPDF('c','A4','','',32,25,27,25,16,13);
		//$mpdf->mirrorMargins = true;
		$mpdf->SetDisplayMode('fullpage');
		//==============================================================
		$mpdf->autoScriptToLang = true;
		$mpdf->baseScript = 1;	// Use values in classes/ucdn.php  1 = LATIN
		$mpdf->autoVietnamese = true;
		$mpdf->autoArabic = true;
		$mpdf->autoLangToFont = true;
		$mpdf->setAutoBottomMargin = 'stretch';
		$stylesheet = file_get_contents(APPPATH."third_party/mpdf60/lang2fonts.css");
		$mpdf->WriteHTML($stylesheet,1);
		$mpdf->WriteHTML($html);
		//$mpdf->AddPage();
		$mpdf->Output($filePath);
		$mpdf->Output();
		//$mpdf->Output( $filePath,'S');
		exit;
	}


	function edit_order($order_id){
            if(isset($_POST) && count($_POST) > 0){
			$orderData = $this->Order_model->get_order($order_id);
			$removeMedicine=array_filter(html_escape($this->input->post('remove_medicine')));
			$addMedicineID=html_escape($this->input->post('selected_medicine_id'));
			$addMedicineQty=html_escape($this->input->post('selected_qty'));
			if(empty($addMedicineQty)){
			  $orderProduct = $this->Order_model->get_order_product_detail($order_id);
			  if(count($removeMedicine)==count($orderProduct)){
				$this->session->set_flashdata('error', 'Error! You can not remove all items from order! please cancel this oreder');	
			    redirect('admin/orders/edit_order/'.$order_id);  
			   }
			}
			if(!empty($addMedicineID)){
			 $addMedicineArray=array();
			 $m=1;
			 foreach($addMedicineID as $key=>$addMedicine){
				$quantity=$addMedicineQty[$key];
				for($i=1;$i<=$quantity;$i++){
				$addMedicineArray2['id']=$m.$i;
				$addMedicineArray2['medicine_id']=$addMedicine;
				$addMedicineArray2['barcode']=0;
				$addMedicineArray2['operation']='A';
				$finalAddProduct[]=array_merge($addMedicineArray, $addMedicineArray2);
			  }
			  $m++;
			 }
			}else{ $finalAddProduct=array(); }
			if(!empty($removeMedicine)){
			 //print_r($finalAddProduct);
			 $remMedicineArray=array();
			 foreach($removeMedicine as $remMed){
				$orderProduct = $this->Order_model->get_order_product_byid($remMed);
				$remMedicineArray2['remove_id']=$orderProduct['id'];
				$remMedicineArray2['product_id']=$orderProduct['product_id'];
				$remMedicineArray2['barcode']=$orderProduct['barcode'];
				$remMedicineArray2['operation']='R';
				$finalUpdateProduct[]=array_merge($remMedicineArray, $remMedicineArray2);
			 }
			}else{ $finalUpdateProduct=array(); }
			$finalAddRemProduct=array_merge($finalAddProduct, $finalUpdateProduct);
			  if(!empty($finalAddRemProduct)){
				$order=array();
				$order['sales_id']=$orderData['id'];
				$order['branch_id']=$orderData['branch_id'];
				$order['customer_fname']=$orderData['customer_name'];
				$order['contact_no']=$orderData['contact_no'];
				$order['order_detail']=serialize($finalAddRemProduct);
				$order['order_type']=$orderData['order_type'];
				//echo "<pre>"; print_r($order); die;
				$cartorderId = $this->Order_model->add_order_to_cart($order);
				  if($cartorderId>0){
				   $orderId="hiims".date('d')."_".$cartorderId;
				   $this->session->set_flashdata('success', 'Please Review and Confirm the updated order');
				   redirect('admin/orders/confirm_edit_order/'.$orderId);
				  }
			   }else{
				$this->session->set_flashdata('error', 'Error! You must remove/add items from order');
			    redirect('admin/orders/edit_order/'.$order_id);
			   }
			}else{
			 $orderData = $this->Order_model->get_order($order_id);
			 $configArr = $this->Configuration_model->get_configuration();
			 $invoiceDate=date('Y-m-d', strtotime($orderData['created_at'].' + '.$configArr['invoice_locked_days'].' days'));
			 if($orderData['order_type']=='retail' && $invoiceDate>=date('Y-m-d')){
			  $data['order'] = $orderData;
			  $data['id'] = $id;
			  $data['_view'] = 'admin/order/edit_order';
			  $this->load->view('layouts/admin/body',$data);
			 }else{
			  $this->session->set_flashdata('error', 'Error! Only Retail Order can update upto 7 days');
			  redirect('admin/orders/index');
			 }
			}

	}

	function confirm_edit_order($order_id){
		$ordID=explode("_",$order_id);
		if($ordID[1]>0){
		  $loginUserID=$this->session->userdata('id');
		  $UserGroupID=$this->session->userdata('group_id');
		  $cartorderId=$ordID[1];
		  if(isset($_POST) && count($_POST) > 0){
			if($this->input->post('confirm')=="yes"){
			 $cartOrderDetails=$this->Order_model->get_cart_order($cartorderId);
			 $branchID=$cartOrderDetails['branch_id'];
			 $orderID=$cartOrderDetails['sales_id'];
			 $orderDetails = $this->Order_model->get_order($orderID);
			  $payablePrice=$this->input->post('payablePrice');
			 $totalPayablePrice = $payablePrice + $orderDetails['order_price'];
			 $totalCalPayablePrice = $payablePrice + $orderDetails['order_price'] + $orderDetails['discount'];
			 $newDiscount=$this->input->post('discount');
             $disPercentage = $newDiscount / $totalCalPayablePrice*100;

			 $updateParam=array(
			 'order_id'=>$orderID,
			 'transactionid'=>$this->input->post('transaction_id'),
			 'payment_mode'=>$this->input->post('payment_mode'),
			 'payment_method'=>$this->input->post('payment_method'),
			 'payment_date'=>$this->input->post('transation_date')
			 );
			  $recieved_quantity='';
			  $new_quantity='';
			  $orderArr1=array();
			  $gst_price='';
			  foreach(unserialize($cartOrderDetails['order_detail']) as $cartOrder){
				   if($cartOrder['operation']=='A'){
					 $new_quantity+=1;
					 $addProdBarcode=$cartOrder['barcode'] ? $cartOrder['barcode'] : '';
					 $medicineDetails=$this->Medicine_model->get_medicine($cartOrder['medicine_id']);
					 $totalGST= number_format($medicineDetails['price']-($medicineDetails['price']*(100/(100+$medicineDetails['gst_rate']))),2);
				     $gst_price=round($totalGST, 2);
				 	 $orderProduct=array('order_id'=>$orderID,'medicine_id'=>$cartOrder['medicine_id'],'product_id'=>$medicineDetails['product_id'],'medicine_name'=>$medicineDetails['name'],'unit_price'=>$medicineDetails['price'],'price'=>$medicineDetails['price'],'quantity'=>1,'barcode'=>$addProdBarcode,'prodcode'=>$medicineDetails['prodcode'],'hsn_code'=>$medicineDetails['hsn_code'],'gst_rate'=>$medicineDetails['gst_rate'],'s_tax'=>$medicineDetails['s_tax'],'c_tax'=>$medicineDetails['c_tax'],'gst_price'=>$gst_price);
					 $this->Order_model->add_updated_order_product($orderProduct);
					 $orderArr2=array('Product_ID'=>$medicineDetails['product_id'],'barcode'=>$addProdBarcode,'operation'=>'A');
                     $orderUpdateArray[]=array_merge($orderArr1, $orderArr2);
				   }elseif($cartOrder['operation']=='R'){
					$recieved_quantity+=1;
					$remove_id=$cartOrder['remove_id'];
					$productData=array('status'=>'returned');
					$this->Order_model->update_order_product($remove_id,$productData);
					 $addRemBarcode=$cartOrder['barcode'] ? $cartOrder['barcode'] : '';
					 $orderArr2=array('Product_ID'=>$cartOrder['product_id'],'barcode'=>$addRemBarcode,'operation'=>'R');
                     $orderUpdateArray[]=array_merge($orderArr1, $orderArr2);
				   }

			   }

			   if($newDiscount!=$orderDetails['discount']){
			     $updateParam['discount']=$newDiscount-$orderDetails['discount'];
				 $newPushDiscount=$newDiscount;
			    }else{
				 $updateParam['discount']=0;
				 $newPushDiscount=0;
			    }

				//update order to kensoft
			    $pushUpadateOrder = array(
				"SALE_ID" => $orderID,
			    "Product" => $orderUpdateArray,
				);
				if($newPushDiscount>0){
				 $pushUpadateOrder['Discount']=$newPushDiscount;
				}

			   //insert data to update order table
			   $pushOrderData=json_encode($pushUpadateOrder);

			   if($payablePrice>0){
                $updateParam['recieved_amount']=$payablePrice;
			   }else{
                $updateParam['refunded_amount']=abs($payablePrice);
			   }
               $updateParam['recieved_quantity']=$recieved_quantity;
               $updateParam['new_quantity']=$new_quantity;
               $updateParam['payload_data']=$pushOrderData;
               $updateParam['added_by'] = $loginUserID;
			   $updOrder=$this->Order_model->add_detail_to_updated_order($updateParam);
			   if($updOrder){
				   if($newDiscount!=$orderDetails['discount']){
			         $discountDiff=$newDiscount-$orderDetails['discount'];
				     $totalPayablePrice=$totalPayablePrice-$discountDiff;
			         }

				  $ordUpdateArr=array('order_price'=>$totalPayablePrice,'discount'=>$newDiscount,'recieved_amount'=>$totalPayablePrice);
				  $ordUpdate=$this->Order_model->update_order($orderID,$ordUpdateArr);
				  if($ordUpdate){
				  $updQuantity=0;
				  $newOrdProduct=$this->Order_model->get_order_product_detail($orderID);
				    foreach($newOrdProduct as $newProduct){
					   if($newProduct['status']!='returned'){
						  $updQuantity+=1;
						  $discount=($disPercentage / 100) * $newProduct['price'];
				          $medFinalPrice=$newProduct['price'] - $discount;
						  $prodUpdateArr=array('discount'=>round($discount,2),'final_price'=>round($medFinalPrice,2));
						  $this->Order_model->update_order_product($newProduct['id'],$prodUpdateArr);
                       }
				    }
					 $updateQty=array('quantity'=>$updQuantity);
					 $ordUpdate=$this->Order_model->update_order($orderID,$updateQty);
				  }
			   }

			   //update order to warehouse
			    $getPushDetails = $this->Warehouse_api_model->updatecustomerorder($branchID,$pushOrderData);
			   if($getPushDetails->status==1){
				 $orderUpdateStatus=array('reponse_message'=>$getPushDetails->message,'response_data'=>serialize($getPushDetails->data),'status'=>$getPushDetails->status);
				 $this->Order_model->update_order_push_status($orderID,$orderUpdateStatus);
				}else{
                 $orderUpdateStatus=array('reponse_message'=>$getPushDetails->message,'response_data'=>serialize($getPushDetails->data),'status'=>0);
				 $this->Order_model->update_order_push_status($orderID,$orderUpdateStatus);
				}
			   //remove order from cart table
               $this->Order_model->remove_cart_order($cartorderId);

				$this->session->set_flashdata('success', 'Success! Order updated successfully');
                redirect('admin/orders/index/');
			}
		  }else{
		    $cartOrderDetails=$this->Order_model->get_cart_order($cartorderId);
			$orderDetails = $this->Order_model->get_order($cartOrderDetails['sales_id']);
		    $data['cart_order_id']=$order_id;
			$data['orderDetails']=$orderDetails;
		    $data['cartOrderDetails']=$cartOrderDetails;
		    $data['_view'] = 'admin/order/confirm_edit_order';
            $this->load->view('layouts/admin/body',$data);
		   }
		}else{
		 $this->session->set_flashdata('error', 'Invalid cart order id');
         redirect('admin/orders/confirm_order/'.$order_id);
		}

	}


	function customer_update_order_medicine_barcode(){
		$cart_order_id = html_escape($this->input->post('cart_order_id'));
		$branch_id = html_escape($this->input->post('branch_id'));
		$product_id = html_escape($this->input->post('product_id'));
	    $medicine_id = html_escape($this->input->post('medicine_id'));
      	$sales_id = html_escape($this->input->post('sales_id'));
        $loopid = html_escape($this->input->post('loopid'));
		//$barcodeStatus=array();
		$barcode =strtoupper(html_escape($this->input->post('barcode')));
		$status=$this->Order_model->update_order_medicine_barcode_update($branch_id,$product_id,$barcode,$sales_id);
        //$barcodeStatus[$barcode]=$status;
		$ordID=explode("_",$cart_order_id);
		if($ordID[1]>0){
		  $cartorderId=$ordID[1];
		  $cartOrderDetails=$this->Order_model->get_cart_order($cartorderId);
		  $orderDetails=unserialize($cartOrderDetails['order_detail']);

		  foreach($orderDetails as $key=>$ordDetail){
			if($ordDetail['id']==$loopid){
			   $orderDetails[$key]['barcode']=$barcode;
        	}
		  }
		  $serDetails=(serialize($orderDetails));
		  $finalOrderDetail=array('order_detail'=>$serDetails);
		 $this->Order_model->update_cart_order($cartorderId,$finalOrderDetail);
		}

		$this->session->set_flashdata('success', "Order Medicine Barcode Status Updated successfully");
	    redirect('admin/orders/confirm_edit_order/'.$cart_order_id);
	}

/*Add refund order and products*/

function refund_order($order_id){
	$orderData = $this->Order_model->get_order($order_id);
	$loginUserID=$this->session->userdata('id');
 	if ($orderData) {
	$data['order'] = $orderData;
	$data['id'] = $id;
	$data['_view'] = 'admin/order/refund_order';
	$this->load->view('layouts/admin/body',$data);
	  if($_SERVER['REQUEST_METHOD'] == 'POST'){
		$fetch_refund_ord = $this->Order_model->refund_order_exist($order_id);
		if(!empty($fetch_refund_ord)){ 
	       $this->session->set_flashdata('error', 'Error! This order has already been returned today. The same order cannot be returned more than once in a day.');
           redirect('admin/orders/refund_order/'.$order_id);
		   exit;
	     } 
		//pre($orderData);die;
		$fetch_order_product = $this->Order_model->fetch_order_product($order_id);
	    $fetch_OdProduct = $this->Order_model->orderProduct($order_id);
		$arogyaAllDetails = $this->Arogya_model->refundToArogyaDetails($orderData, $_POST);
		$ks_order_id = $this->input->post("ks_response_id");
		$returnBranchID = $this->input->post("return_branch_id");
		$returnRequestID=$this->input->post("return_request_id");
		if($orderData['response_id']>80000000){
		$getRefundDetails = $this->Warehouse_api_model->getrefundorderdetail($ks_order_id,$orderData['branch_id']);	 
		//$getRefundDetails->status=1;
	    if($getRefundDetails->status==1){
		 $customer_Id=$getRefundDetails->data->customer_Id;
		 $ksOrderID=$getRefundDetails->data->order_id;
		 $ksProductList=$getRefundDetails->data->productList;
		 $peod_id = $this->input->post("prod_id");
		 $refund_price = $_POST['refund_price'];
		 $remarks = $_POST['remarks'];
		 /* Data store in refund Product TABLE */
		 $returnProductArr=array();
		  $dataId=array();
		  $orderDetailId=array();
		  $orderProduct = [];
          foreach($peod_id as $rowData){ 
    		    $order_prod = $this->Order_model->get_order_product_byid($rowData);
				$orderProduct[] = $order_prod;
    		    $rtProductID=$order_prod['product_id'];
    		     $rtID=$order_prod['id'];
    			 //$getKsProduct = array_intersect_key($ksProductList, array(array("product_Id" => $rtProductID)));
    			 foreach($ksProductList as $ksProduct){
    			       if(!in_array($rtID, $dataId) && !in_array($ksProduct->order_Detail_Id, $orderDetailId)){
    			       if($ksProduct->product_Id==$rtProductID && $ksProduct->status=='active'){
    				      $productCondition=$this->input->post("condition_$rowData");
    					  $productName=$ksProduct->product_Name;
    					  $pcp=$ksProduct->pcp;
    					  $productBarcode=$ksProduct->product_Barcode;
    					  $orderDetailID=$ksProduct->order_Detail_Id;
    					  $finalReturnProduct[]=array('product_Id'=>$rtProductID,'qty'=>1,'product_Name'=>$productName,'pcp'=>$pcp,'product_Barcode'=>$productBarcode,'order_Detail_Id'=>$orderDetailID,'condition'=>$productCondition);
    					  //$finalReturnProduct[]=array_merge($returnProductArr, $returnProduct);
    					  $dataId[]=$rtID;
    					  $orderDetailId[]=$ksProduct->order_Detail_Id;
    					  //break;
    				      //echo $rtProductID;
    				   }
    			    }
    			 }
    		 }

			$refundAmountToPatient = $refund_price;
			if(isset($arogyaAllDetails['refund_arogya'])){
				$refundAmountToPatient = $refundAmountToPatient - $arogyaAllDetails['refund_arogya'];
			}
			 
        if(!empty($finalReturnProduct)){
			$returnOrder = array(
				"customer_Id" => $customer_Id,
				"order_id" => $ksOrderID,
				"delcharge" => $orderData['delivery_charges'],
				"discount" => $orderData['discount'],
				"orderPrice" => $orderData['order_price'],
				"warehouse_ID" => $orderData['warehouse_id'],
				"refund_AMOUNT" => $refundAmountToPatient,
				"remark" => html_escape($remarks),
				"returnBranchID" => $returnBranchID,
				"returnRequestID" => $returnRequestID,
				"productList" => $finalReturnProduct,
				);
			$refundOrderLogs["payload_data"] = json_encode($returnOrder);
			$refundOrderLogs["order_id"] = $fetch_order_product['id'];	
			$logsId=$this->Order_model->add_refund_order_logs($refundOrderLogs);
			$getReturnData = $this->Warehouse_api_model->pushdeliveredreturn($returnOrder,$returnBranchID);	 
		   if($getReturnData->message=='Success'){
		  	 /*Data store in refund_order TABLE */
			 $getReturnData->status = 'success';
			 $this->Order_model->update_refund_order_logs($logsId,$getReturnData);
			 $add_refund_order["payload_data"] = json_encode($returnOrder);
			 $add_refund_order["order_id"] = $fetch_order_product['id'];
			 $add_refund_order["customer_name"] = $fetch_order_product['customer_name'];
			 $add_refund_order["address"] = $fetch_order_product['address'];
			 $add_refund_order["gender"] = $fetch_order_product['gender'];
			 $add_refund_order["order_price"] = $fetch_order_product['order_price'];
			 $add_refund_order["discount"] = $fetch_order_product['discount'];
			 $add_refund_order["remarks"] = $remarks;
			 $add_refund_order["response_message"] = 'success';
			 $add_refund_order["refund_price"] = $refundAmountToPatient;
			 $add_refund_order["added_by"] = $loginUserID;
			 $add_refund_order['return_branch_id']=$returnBranchID;
			 $add_refund_order['return_request_id']=$returnRequestID;
			 $response2 = $this->Order_model->add_refund_order_data($add_refund_order);
			 if($response2){
				foreach($peod_id as $rowData){ 
				$refund_product =$this->Order_model->refund_product_exist($rowData);
				if(!$refund_product['order_product_id']) {
					$order_prod = $this->Order_model->get_order_product_byid($rowData);
					$walletInvoiceParms['beforeAmount'] += $order_prod['price'];
					$walletInvoiceParms['afterAmount'] += $order_prod['final_price'];
					$productCondition=$this->input->post("condition_$rowData");
					$formArray["products_id"] = $order_prod['product_id'];
					$formArray["order_product_id"] = $rowData;
					$formArray["orders_id"] = $this->input->post("order_id");
					$formArray["product_condition"]=$productCondition;
					$response= $this->Order_model->add_refund_data($formArray);
					if($productCondition=='GOOD'){
					$this->Medicine_model->refund_order_stock_update($returnBranchID,$order_prod['product_id']);
					}
					$total+=1;
					}
				}
				if($total) {
				$add_refund_order_qty = $total + $_POST['refund_qty'];
				$this->Order_model->update_refund_quantity($response2,$add_refund_order_qty);
				}
			    /*Wallet amount credit function */
				if($orderData['arogya_points'] > 0){
					$this->Arogya_model->refundToArogya($arogyaAllDetails);
				}else{
					$this->Wallet_model->refundToWallet($add_refund_order,$walletInvoiceParms);
				}
				$this->load->library('NetsuiteService');
				$this->netsuiteservice->serviceReturn(array_merge($orderData, ['reason' => $cancelRemark, 
													'POST' => $_POST, 'slug' => 'rto']));
		         $this->session->set_flashdata('success', 'Order return successfully');
				 return redirect('admin/orders/refundListing');
			 }
		   }else{
			$getReturnData->status ='pending';
			$this->Order_model->update_refund_order_logs($logsId,$getReturnData);
			  $this->session->set_flashdata('error', 'Error! Order return failed! The order may have already been returned. Please check your return list');
	          redirect('admin/orders/refund_order/'.$order_id);
		   }
		}else{
			$this->session->set_flashdata('error', 'Error!! Order return failed! try again');
	        redirect('admin/orders/refund_order/'.$order_id);
		}
	  }else{
			$this->session->set_flashdata('error', 'Error! Order not found!');
	        redirect('admin/orders/refund_order/'.$order_id);
		}
	 }else{
	      // KS order return start
	     $peod_id = $this->input->post("prod_id");
		 $refund_price = $_POST['refund_price'];
		 $remarks = $_POST['remarks'];
		 /* Data store in refund Product TABLE */
		 $returnProductArr=array();
		  $barcode=array();
		  foreach($peod_id as $rowData){ 
		    $order_prod = $this->Order_model->get_order_product_byid($rowData);
		    $rtProductID=$order_prod['product_id'];
			  $productCondition=$this->input->post("condition_$rowData");
			  $productName=$order_prod['medicine_name'];
			  $pcp=$order_prod['price'];
			  $productBarcode=$order_prod['barcode'];
			  $returnProduct=array('product_Id'=>$rtProductID,'qty'=>1,'product_Name'=>$productName,'pcp'=>$pcp,'product_Barcode'=>$productBarcode,'condition'=>$productCondition);
			  $finalReturnProduct[]=array_merge($returnProductArr, $returnProduct);
			  $barcode[]=$ksProduct->product_Barcode;
			  //break;
			  //echo $rtProductID;
		 }  
	    if(!empty($finalReturnProduct)){
			$returnOrder = array(
				"customer_Id" => $orderData['patient_uhid'],
				"order_id" => $orderData['id'],
				"delcharge" => $orderData['delivery_charges'],
				"discount" => $orderData['discount'],
				"orderPrice" => $orderData['order_price'],
				"warehouse_ID" => $orderData['warehouse_id'],
				"refund_AMOUNT" => $refund_price,
				"remark" => $remarks,
				"response_id" => $orderData['response_id'],
				"returnBranchID" => $returnBranchID,
				"returnRequestID" => $returnRequestID,
				"productList" => $finalReturnProduct,
				);
		    $payload = json_decode($orderData['payload_data'], true);
            $payloadData = $payload;
		    $oldFinalReturn=array('order'=>$payloadData,'return_order'=>$returnOrder);
		    $oldFinalReturn = json_encode($oldFinalReturn);
		    $getReturnData = $this->Warehouse_api_model->pushdeliveredreturnold($oldFinalReturn,$returnBranchID);
		   if($getReturnData->message=='Success'){
		   foreach($peod_id as $rowData){ 
		     $refund_product =$this->Order_model->refund_product_exist($rowData);
			 if(!$refund_product['order_product_id']) {
			    $order_prod = $this->Order_model->get_order_product_byid($rowData);
			    $walletInvoiceParms['beforeAmount'] += $order_prod['price'];
			    $walletInvoiceParms['afterAmount'] += $order_prod['final_price'];
			
		        $productCondition=$this->input->post("condition_$rowData");
		  	    $formArray["products_id"] = $order_prod['product_id'];
			    $formArray["order_product_id"] = $rowData;
			    $formArray["orders_id"] = $this->input->post("order_id");
			    $formArray["product_condition"]=$productCondition;
			 	$response= $this->Order_model->add_refund_data($formArray);
			 	if($productCondition=='GOOD'){
			 	 $this->Medicine_model->refund_order_stock_update($returnBranchID,$order_prod['product_id']);
			 	}
				$total+=1;
				}
		     }
		     if($total) {
			  $add_refund_order["qty"] = $total + $_POST['refund_qty'] ;
		     }
			 /*Data store in refund_order TABLE */
			 $add_refund_order["payload_data"] = json_encode($returnOrder);
			 $add_refund_order["order_id"] = $fetch_order_product['id'];
			 $add_refund_order["customer_name"] = $fetch_order_product['customer_name'];
			 $add_refund_order["address"] = $fetch_order_product['address'];
			 $add_refund_order["gender"] = $fetch_order_product['gender'];
			 $add_refund_order["order_price"] = $fetch_order_product['order_price'];
			 $add_refund_order["discount"] = $fetch_order_product['discount'];
			 $add_refund_order["remarks"] = $remarks;
			 $add_refund_order["response_message"] = 'success';
			 $add_refund_order["refund_price"] = $refund_price;
			 $add_refund_order["added_by"] = $loginUserID;
			 $add_refund_order["return_branch_id"] = $returnBranchID;
			 $add_refund_order['return_request_id']=$returnRequestID;
			 $response2 = $this->Order_model->add_refund_order_data($add_refund_order);
			 if($response2){
			    /*Wallet amount credit function */
				if($orderData['arogya_points'] > 0){
					$this->Arogya_model->refundToArogya($arogyaAllDetails);
				}else{
					$this->Wallet_model->refundToWallet($add_refund_order,$walletInvoiceParms);
				}
		         $this->session->set_flashdata('success', 'Order return successfully');
				 return redirect('admin/orders/refundListing');
			 }
		   }else{
			  $this->session->set_flashdata('error', 'Error! Order return failed! try again');
	          redirect('admin/orders/refund_order/'.$order_id);
		   }
		}else{
			$this->session->set_flashdata('error', 'Error! Order return failed! try again');
	        redirect('admin/orders/refund_order/'.$order_id);
		}
		///KS order return end
	   }	
	 }
   }else{
	$this->session->set_flashdata('error', 'Error! Only Retail Order can update upto 7 days');
	redirect('admin/orders/refund_order/'.$order_id);
   }

}



/* Listing for REfund order and Prices */
function refundListing(){
  $re = $this->Order_model->display_refund_order();
  $data['refund'] = $re;
  $data['_view'] = 'admin/order/refundlisting';
  $this->load->view('layouts/admin/body',$data);
 }

/* Listing for refund product */
function refundProducts($orderId){
  $re = $this->Order_model->display_refund_product($orderId);
  $data['productArr'] = $re;
  $data['_view'] = 'admin/order/refund_product';
  $this->load->view('layouts/admin/body',$data);
}


 /**
	 * create service order function for this controller.
	 *@param $start - Starting of doctor table's index to get query
	 *
	 */
    function create_service_order($contact=-1){
		 if(isset($_POST) && count($_POST)>0){
		     $branchId=$this->input->post('branch_id');
			 $branchDeatil=$this->Branch_model->get_branch($branchId);
		     $selectedMedicineID=html_escape($this->input->post('selected_medicine_id'));
			 $selectedQty=html_escape($this->input->post('selected_qty'));
		     $orderArr1=array();
			   foreach($selectedMedicineID as $key=>$medicineID){
				 $orderArr2=array('medicine_id'=>$medicineID,'quantity'=>$selectedQty[$key]);
				 $orderArray[]=array_merge($orderArr1, $orderArr2);
			   }
			$order=array();
			$order['branch_id']=$this->input->post('branch_id');
			$order['patient_admit_type']=$this->input->post('patient_admit_type');
			$order['doctor_name']=$this->input->post('doctor_name');
            $order['contact_no']=$this->input->post('phone');
			$order['alternate_no']=$this->input->post('alternate_phone');
			$order['customer_fname']=$this->input->post('first_name');
			$order['customer_lname']=$this->input->post('last_name');
			$order['email_address']=$this->input->post('email');
			$order['address']=$this->input->post('address');
			$order['state']=$this->input->post('state');
			$order['district']=$this->input->post('district');
			$order['tehsil']=$this->input->post('tehsil');
			$order['area']=$this->input->post('area');
			$order['area_id']=$this->input->post('area_id');
			$order['pin_code']=$this->input->post('pin_code');
			$order['gender']=$this->input->post('gender');
			$order['dob']=$this->input->post('dob');
			$order['age']=$this->input->post('age');
			$order['landmark']=$this->input->post('landmark');
            $order['remark']=$this->input->post('remark');
			$order['disposition_remark']=$this->input->post('disposition_remark');
			$order['symptoms']=$this->input->post('symptoms');
			$order['problem']=$this->input->post('problems');
			$order['discount']=$this->input->post('discount') ? $this->input->post('discount') : 0;
			$order['discount_approved_by']=$this->input->post('discount_approved_by');
			$order['delivery_charges']=0;
			$order['transactionid']=$this->input->post('transaction_id');
			$order['payment_mode']=$this->input->post('payment_mode');
			$order['payment_method']=$this->input->post('payment_method');
			$order['payment_date']=$this->input->post('transation_date');
			$order['warehouse_id']=$branchDeatil['branch_id'];
			$order['order_detail']=serialize($orderArray);
			$order['order_type']='retail';
			$order['created_at']=$this->input->post('order_date').' '.$this->input->post('order_time');


			$areaName=$this->Order_model->get_area_name_by_areaid($order['area_id']);
			 if($areaName){
			  $order['area']=$areaName;
			}

		    $cartorderId = $this->Order_model->add_order_to_cart($order);
			if($cartorderId>0){
			 $orderId="hiims".date('d')."_".$cartorderId;
             $this->session->set_flashdata('success', 'Service Added successfully| Please Review and Confirm the order');
             redirect('admin/orders/confirm_service_order/'.$orderId);
			}
		 }else{
		    if(isset($contact) && $contact>0){
			  $branchId=$this->session->userdata('login_branch');
			  $data['contact_number']=$contact;
              $orderDetail=$this->Order_model->get_order_by_contact($branchId,$contact);
			  $data['orderDetail']=$orderDetail;
			  $data['_view'] = 'admin/order/create_service_order_form';
              $this->load->view('layouts/admin/body',$data);
		    }else{
              $data['_view'] = 'admin/order/create_service_order_form';
              $this->load->view('layouts/admin/body',$data);
		    }
		 }
    }

	function confirm_service_order($order_id){
		$ordID=explode("_",$order_id);
		if($ordID[1]>0){
		  $loginUserID=$this->session->userdata('id');
		  $UserGroupID=$this->session->userdata('group_id');
		   $cartorderId=$ordID[1];
		   if(isset($_POST) && count($_POST) > 0){
			 if($this->input->post('confirm')=="yes"){
			  $cartOrderDetails=$this->Order_model->get_cart_order($cartorderId);
              $orderType=$cartOrderDetails['order_type'];
              $branchDetail=$this->Branch_model->get_branch($cartOrderDetails['branch_id']);
			  $kansoftBranchId=$branchDetail['branch_id'];
			   $orderDetArr1=array();
			   $orderArr1=array();
			   $orderProductArr=array();
               $totalQty='';
               $totalPrice='';
			   foreach(unserialize($cartOrderDetails['order_detail']) as $orderDetails){
				$medicineDetails=$this->Therapy_model->get_service($orderDetails['medicine_id']);
				$orderArr2=array('producT_ID'=>$medicineDetails['product_id'],'quantity'=>$orderDetails['quantity'],'barcode'=>"");
                $orderArray[]=array_merge($orderArr1, $orderArr2);
			    $totalQty+=$orderDetails['quantity'];
                $totalPrice+=$orderDetails['quantity']*$medicineDetails['price'];
                $productPrice=$orderDetails['quantity']*$medicineDetails['price'];

			    for($i=1;$i<=$orderDetails['quantity'];$i++){
				 $orderProduct=array('medicine_id'=>$medicineDetails['id'],'product_id'=>$medicineDetails['product_id'],'medicine_name'=>$medicineDetails['name'],'unit_price'=>$medicineDetails['price'],'price'=>$medicineDetails['price'],'quantity'=>1,'barcode'=>"",'prodcode'=>$medicineDetails['prodcode'],'hsn_code'=>$medicineDetails['hsn_code'],'gst_rate'=>$medicineDetails['gst_rate'],'s_tax'=>$medicineDetails['s_tax'],'c_tax'=>$medicineDetails['c_tax']);
				 $finalOrderProduct[]=array_merge($orderProductArr, $orderProduct);
				}

			   }

			  $dueAmount=0;
			  $recievedAmount = $totalPrice - $cartOrderDetails['discount'];
			  $odrerFinalPrice=$totalPrice-$cartOrderDetails['discount'];
			  $odrerFinalPrice = $this->Order_model->number_decimal_format($odrerFinalPrice);
              $order=array();
			  $order['branch_id']=$cartOrderDetails['branch_id'];
			  $order['contact_no']=$cartOrderDetails['contact_no'];
			  $order['patient_admit_type']=$cartOrderDetails['patient_admit_type'];
			  $order['doctor_name']=$cartOrderDetails['doctor_name'];
			  $order['customer_name']=$cartOrderDetails['customer_fname'];
			  $order['email_address']=$cartOrderDetails['email_address'];
			  $order['gender'] = $cartOrderDetails['gender'];
			  $order['age'] = $cartOrderDetails['age'];
			  $order['dob'] = $cartOrderDetails['dob'];
			  $order['address']=$cartOrderDetails['address'];
			  $order['state']=$cartOrderDetails['state'];
			  $order['district']=$cartOrderDetails['district'];
			  $order['tehsil']=$cartOrderDetails['tehsil'];
			  $order['area']=$cartOrderDetails['area'];
			  $order['area_id']=$cartOrderDetails['area_id'];
			  $order['pin_code']=$cartOrderDetails['pin_code'];
			  $order['landmark'] = $cartOrderDetails['landmark'];
			  $order['remark'] = $cartOrderDetails['remark'];
			  $order['quantity'] =  $totalQty;
			  $order['disposition_remark'] = $cartOrderDetails['disposition_remark'];
			  $order['order_price']=$odrerFinalPrice;
			  $order['discount']=$cartOrderDetails['discount'];
			  $order['discount_approved_by']=$cartOrderDetails['discount_approved_by'];
			  $order['advance_amount']=$cartOrderDetails['advance_amount'];
			  $order['recieved_amount']=$recievedAmount;
			  $order['due_amount']=$dueAmount;
			  $order['transactionid']=$cartOrderDetails['transactionid'];
			  $order['payment_mode']=$cartOrderDetails['payment_mode'];
			  $order['payment_method']=$cartOrderDetails['payment_method'];
			  $order['payment_date']=$cartOrderDetails['payment_date'];
			  $order['delivery_charges'] = $cartOrderDetails['delivery_charges'];
			  $order['created_at'] = $cartOrderDetails['created_at'];
			  $order['warehouse_id']=$kansoftBranchId;
			  $order['sell_type']='service';
			  if($orderType=='retail'){
				$order['order_scheme']=serialize(array(array("schemE_ID" => 598, "quantity" => $totalQty, "price" => $cartOrderDetails['order_price'])));
				$order['delivery_status']='delivered';
			  }
			  //$order['order_detail']=serialize($orderArray);
			  $order['order_type']=$cartOrderDetails['order_type'];
			  $order['patient_type']=$patientData['patient_type'];
			  $order['added_by'] = $loginUserID;
			  $order['group_id'] = $UserGroupID;
              $orderId = $this->Order_model->add_retail_order($order);
			if($orderId){
				$totalTax=0;
				$disPercentage = ($cartOrderDetails['discount'] * 100) / $totalPrice;

				 foreach($finalOrderProduct as $key=>$orderProduct){
                 $finalOrderProduct[$key]['order_id']=$orderId;
				 $discount=($orderProduct['price'] * $disPercentage) / 100;
				 $finalOrderProduct[$key]['discount']=round($discount, 2);
				 $finalPrice=$orderProduct['price']-round($discount, 2);
				 $finalOrderProduct[$key]['final_price']=round($finalPrice, 2);
				 $totalGST= number_format($finalPrice-($finalPrice*(100/(100+$orderProduct['gst_rate']))),2);
				 $finalOrderProduct[$key]['gst_price']=round($totalGST, 2);
				 $totalTax+=$totalGST;
				}
				if($finalOrderProduct){
				  $this->Order_model->add_order_product($finalOrderProduct);
				}

                //add order invoice start here
				$lastSerialNo=$this->Patient_invoices_model->get_last_payment_invoice();
				$newSerialNo = sprintf("%05d", $lastSerialNo['serial_no']+1);
				$invoice['order_id']=$orderId;
				$invoice['branch_id']=$cartOrderDetails['branch_id'];
				$invoice['patient_name']=$cartOrderDetails['customer_fname'];
				$invoice['patient_location']=$cartOrderDetails['state'];
				$invoice['patient_address']=$cartOrderDetails['address'];
				$invoice['billing_location']=$cartOrderDetails['address'];
				$invoice['company_initials']='JS';
				$invoice['year']=date('Y');
				$invoice['month']=date('m');
				$invoice['serial_no']=$newSerialNo;
				$invoice['payment_type']='product';
				$invoice['payment_status']='paid';
				$invoice['added_by']=$this->session->userdata('id');
				$invoiceID="JS/".date('Y').'/'.date('m').'/'.$newSerialNo;

				$invoice['amount_with_tax']=$odrerFinalPrice;
				$invoice['amount_without_tax']=$odrerFinalPrice-$totalTax;
				$invoice['discount']=$cartOrderDetails['discount'];
				$invoice['gst_amount']=$totalTax;
				$invoice['patient_type']='free_medicine';
				$newInvoiceID=$this->Patient_invoices_model->add_invoice($invoice);
			    //add order invoice end here

				if($cartOrderDetails['patient_admit_type']=='opd'){ $patienType='O'; }elseif($cartOrderDetails['patient_admit_type']=='ipd'){ $patienType='I'; }else{ $patienType='D'; }
			    $pushOrder = array(
				"SALE_ID" => $orderId,
				"H_AGENT_ID" => "0",
				"Contact_No" => $cartOrderDetails['contact_no'],
				"Customer_FName" => $cartOrderDetails['customer_fname'],
				"Address" => $cartOrderDetails['address'],
				"Gender" => $cartOrderDetails['gender'],
				"Age" => $cartOrderDetails['age'],
				"AREA_ID" => $cartOrderDetails['area_id'],
				"Landmark" => $cartOrderDetails['landmark'],
				"Disposition_Remark" => $cartOrderDetails['disposition_remark'],
				"ORDER_PRICE" => $odrerFinalPrice,
				"DISCOUNT" => $cartOrderDetails['discount'],
                "DELIVERY_CHARGES" => $cartOrderDetails['delivery_charges'],
				"AdvanceAmount" => $cartOrderDetails['advance_amount'],
				"ORDER_DATE" => date("Y-m-d", strtotime($cartOrderDetails['created_at'])),
				"Warehouse_id" => $kansoftBranchId,
				"patientType"=>$patienType,
				"orderScheme" => array(array("schemE_ID" => 598, "quantity" => $totalQty, "price" => $totalPrice)),
				"orderProducts" => $orderArray,
				);
                $getRetail = $this->Warehouse_api_model->pushcustomerorder($orderType,$pushOrder);
				$pushOrderData=json_encode($pushOrder);
				if($getRetail->status==1){
					//service order no need push to warehouse
					 //$this->Warehouse_api_model->pushcustomerorder($orderType,$pushOrder);
				  if($orderType=='retail'){ $delivery_status='delivered'; }else{ $delivery_status='new'; }
				 $retailOrderStatus=array('payload_data'=>$pushOrderData,'reponse_message'=>$getRetail->message,'response_id'=>$getRetail->data->id,'status'=>$getRetail->status,'delivery_status'=>$delivery_status);
				 $this->Order_model->update_retail_order_status($orderId,$retailOrderStatus);
				}else{
                 $retailOrderStatus=array('payload_data'=>$pushOrderData,'reponse_message'=>$getRetail->message,'status'=>0,'delivery_status'=>'pending');
				 $this->Order_model->update_retail_order_status($orderId,$retailOrderStatus);
				}
				 $this->Order_model->remove_cart_order($cartorderId);
				 $orderLink=site_url()."admin/orders/details/".$orderId;
				 $this->session->set_flashdata('success', 'Service order ceated successfully! Click <a href="'.$orderLink.'" target="blank">here</a> to check details');
                 redirect('admin/orders/create_service_order');


			 }
			}
		   }else{
		    $cartOrderDetails=$this->Order_model->get_cart_order($cartorderId);
		    $data['cart_order_id']=$order_id;
		    $data['cartOrderDetails']=$cartOrderDetails;
		    $data['_view'] = 'admin/order/confirm_service_order';
            $this->load->view('layouts/admin/body',$data);
		   }
		}else{
		 $this->session->set_flashdata('error', 'Invalid cart order id');
         redirect('admin/orders/confirm_service_order/'.$order_id);
		}

	}


/**
     * failed order delete from hiims 
	 * @param $id - primary key to get record
	 *
     */
	function delete_order($orderid){
		if($orderid>0){
		$orderDetail = $this->Order_model->get_order($orderid); 
		if(!empty($orderDetail)){
			if(!empty($orderDetail['delivery_status']=='pending')){
				
				$delStatus=$this->Order_model->delete_pending_order($orderid);
				if($delStatus=='yes'){
				  if(!empty($orderDetail['patient_uhid'])){	
					 //if(!empty($orderDetail['sell_type']=='product')){
					 // $this->Order_model->delete_pending_order_patient_product($orderid); 
					 //}
					 //if(!empty($orderDetail['sell_type']=='service')){
					 // $this->Order_model->delete_pending_order_patient_service($orderid); 
					 //}
					if( isset($orderDetail['id']) && isset($orderDetail['patient_uhid']) ){
						$where = ['patient_id' => $orderDetail['patient_uhid'], 'order_id' => $orderDetail['id'] ];
						$this->Wallet_model->isOrderDeleteOrCancel($where);
					}
					if(!empty($orderDetail['sf_order_id'])){	

						$this->SaleforceCancelOrder($orderDetail);
					}

					

				   }
			   //Admin logs start
				 $todayDate=date('Y-m-d h:i:s');
				 $orderID=$orderDetail['id'];
				 $branchId=$orderDetail['branch_id'];
				 $udih=$orderDetail['patient_uhid'] ? $orderDetail['patient_uhid'] : 0;
				 $patientName=$orderDetail['customer_name'];
				 $conatcNumber=$orderDetail['contact_no'];
				 $notes="Admin<b> {{ADMIN_USER_NAME}} </b>has been Deleted Pending Order with order id:-{$orderID} and Patient with uhid:-{$udih} and patient name:- {$patientName} and contact no:- {$conatcNumber} on Date:- {$todayDate}";
				 $logData=array('branch_id'=>$branchId,'uhid'=>$udih,'log_title'=>'Pending Order Deleted','notes'=>$notes);
				 $this->Logs_model->write_logs($logData);
				 //admin logs end
				 $this->load->library('NetsuiteService');
				 $this->netsuiteservice->serviceReturn(array_merge($orderDetail, ['slug' => 'delete_order']));	
				 $this->session->set_flashdata('success', "Order $orderid deleted successfully!");
				 redirect('admin/orders/index');
			   }else{
				 $this->session->set_flashdata('error', 'Error! Error Occured'); 
                 redirect('admin/orders/push_order/'.$orderid);   
			   }
			 }else{
              $this->session->set_flashdata('error', 'Error! Order delivery status is not found'); 
              redirect('admin/orders/push_order/'.$orderid);
			 }				 
		 
		 }else{
		  $this->session->set_flashdata('error', 'Error! Order not found'); 
          redirect('admin/orders/push_order/'.$orderid);	
		 }
	 
		}else{
		 $this->session->set_flashdata('error', 'Invalid Order ID'); 
         redirect('admin/orders/push_order/'.$orderid);			
		}		
	}
	
	/**
	 * Pending Order Page for this controller.
	 *@param $start - Starting of order table's index to get query
	 *
	 */
    function pending(){ 
        $data['order'] = $this->Order_model->get_all_pending_order();	
        $data['_view'] = 'admin/order/pending';
        $this->load->view('layouts/admin/body',$data);
    }
	function due_amount(){ 
	    $data['branchs'] = $this->Branch_model->get_all_branch();
        //$data['due_amount'] = $this->Order_model->get_patient_due_amount();	
        $data['_view'] = 'admin/order/due_amount';
        $this->load->view('layouts/admin/body',$data);
		
    }
    
    function due_amount_datatable(){
		$branch_id 	=	$this->session->userdata('login_branch');
		$columns 	= 	[ "id", "uhid", "customer_name", "patient_panel", "contact_number", "order_id", 
							"invoice_id", 	"order_amount", "recieved_amount", "due_amt", "paid_amt", 
							"balance_amt",	"remark", "created_at", "added_by", "action" ];
		if(!$branch_id){
			array_splice($columns, array_search('uhid', $columns)  , 0, 'branch');
		}
		
		$due_amounts =  $this->Order_model->get_patient_due_amount_datatable($branch_id, $_REQUEST, $columns);	
		$requestData = $_REQUEST;
		$data        = array();
		$i 		  = $requestData['start'];
		if( $due_amounts['result'] ){

				foreach ($due_amounts['result'] as $key => $value) {
					$i++; 
					
					if($value['status']=='pending'){ 
						$balanceAmount	=	$value['due_amount']-$value['deposit_amount'];
						if( !in_array(_allSession('group_id'), [VIEWGROUP])){
							$action = "<input type='hidden' id='due_amount_{$value['id']}' value='{$balanceAmount}'><a href='#' id='{$value['id']}' class='action-icon' data-toggle='modal' data-target='#dueAmountPaymentModal' onclick='dueAmountPaymentConfirm(this)' patient_panel='{$value['patient_panel']}' title='Add Payment'><i class='zmdi zmdi-edit'></i></a>";
						}
					}else{
						$action 		= "<span class='text-success'>Completed</span>";
					}	
					$balance 			= $value['due_amount'] - $value['deposit_amount'];
					
					$nestedData['id'] 				=	$i;
					if($branch_id == 0){
						$nestedData['branch'] 	    =	$value['branch_name']?$value['branch_name']:'';
					}
					$nestedData['uhid'] 			=	$value['uhid']?$value['uhid']:'';
					$nestedData['customer_name'] 	=	$value['patient_name']?$value['patient_name']:'';
					$nestedData['patient_panel'] 	=	$value['patient_panel']?$value['patient_panel']:'';
					$nestedData['contact_number'] 	=	$value['contact_number']?$value['contact_number']:'';
					$nestedData['order_id'] 		=	$value['order_id']?$value['order_id']:'';
					$nestedData['invoice_id'] 		=	$value['invoice_id']?$value['invoice_id']:'';
					$nestedData['order_amount'] 	=	$value['order_amount']?$value['order_amount']:'';
					$nestedData['recieved_amount'] 	=	$value['recieved_amount']?$value['recieved_amount']:'';
					$nestedData['due_amt'] 			=	$value['due_amount']?$value['due_amount']:'';
					$nestedData['paid_amt'] 		=	$value['deposit_amount']?$value['deposit_amount']:'';
					$nestedData['balance_amt'] 		=	$balance ? $balance:''; 
					$nestedData['remark'] 			=	$value['remark'] ? $value['remark']:''; 
					$nestedData['created_at'] 		=	date("d-m-Y h:i A", strtotime($value['created_at']))?date("d-m-Y h:i A", strtotime($value['created_at'])):''; 
					$nestedData['added_by'] 		=	$value['added_by_name']?$value['added_by_name']:''; 
					$nestedData['action'] 			=	$action??''; 
					$data[]           				=   $nestedData;
					
				}
			}


			$json_data = array(
				"draw"            => intval( $requestData['draw'] ),
				"recordsTotal"    => $due_amounts['totalRecord'],
				"recordsFiltered" => $due_amounts['totalRecord'],
				"data"            => $data
			);

			echo json_encode($json_data);
	}
	
	/**
     * Search patient
	 * @param $start - Starting of patient table's index to get query
     */
	function due_amount_search(){
		if($this->input->post()){			
			$this->session->unset_userdata('branch_id');
			$this->session->unset_userdata('uhid');
			$this->session->unset_userdata('contact_number');
			$this->session->unset_userdata('order_number');
		
			$branch_id=$this->session->userdata('login_branch');
			$_SESSION['branch_id'] = $branch_id;

			$uhid =$this->input->post('uhid');
			$_SESSION['uhid'] = $uhid;
		
		    $contact_number =$this->input->post('contact_number');
			$_SESSION['contact_number'] = $contact_number;
			
			$order_number =$this->input->post('order_number');
			$_SESSION['order_number'] = $order_number;
			
		}else{
			$branch_id = $_SESSION['branch_id'];
			$uhid = $_SESSION['uhid'];
			$contact_number = $_SESSION['contact_number'];
			$order_number = $_SESSION['order_number'];
		}

         $this->db->select('patient_due_amount.*, branch.name as branch_name,users.name as added_by_name');
         $this->db->join('branch', 'branch.id=patient_due_amount.branch_id', 'LEFT');
         $this->db->join('users', 'users.id=patient_due_amount.added_by', 'LEFT');
	    if(!empty($branch_id)){
         $this->db->where('patient_due_amount.branch_id', $branch_id);
		}
	    if(!empty($uhid)){
         $this->db->where('patient_due_amount.uhid', $uhid);
		}
		if(!empty($contact_number)){
         $this->db->where('patient_due_amount.contact_number', $contact_number);
		}
	    if(!empty($order_number)){
         $this->db->where('patient_due_amount.order_id', $order_number);
		} 
		$this->db->order_by('patient_due_amount.id', 'asc');
        $data['due_amount'] = $this->db->get('patient_due_amount')->result_array();
		//echo $this->db->last_query(); die;
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
        $data['branch_id'] = $branch_id;
		$data['uhid'] = $uhid;
		$data['contact_number'] = $contact_number;		
		$data['order_number'] = $order_number;
		$data['_view'] = 'admin/order/due_amount';
        $this->load->view('layouts/admin/body',$data);
	}
	 
	function due_amount_payment_deposit(){
       	$dueAmountID = $this->input->post('due_amount_id');
	   	$balanceAmount = $this->input->post('balance_amount');
	   	$dueDeposit =$this->input->post('due_amount');
	   	if($dueDeposit <= $balanceAmount){
			$dueDetail=$this->Order_model->get_due_amount_byid($dueAmountID);
			$depositAmount=$dueDetail['deposit_amount'];
			$totalDueAmount=$dueDetail['due_amount']; 		
			$totalDeposit=$depositAmount+$dueDeposit;
			if($totalDueAmount==$totalDeposit){
				$params=array('deposit_amount'=>$totalDeposit,'status'=>'completed');	
			}else{
				$params=array('deposit_amount'=>$totalDeposit); 
			}
			if(isset($_POST['transaction']) && $_POST['transaction']){
				
				$_POST['transaction_date'] = date('Y-m-d', strtotime($_POST['transaction_date']));
				$params = array_merge($params, ['status' => 'completed'], array_intersect_key($_POST, array_flip(['transaction', 'transaction_date', 'remark'])));
			}	
			$therapyStatus=$this->Order_model->update_patient_due_amount($dueAmountID,$params);
			//echo $this->db->last_query(); die;
			$this->session->set_flashdata('success', 'Success! due amount added successfully');
        	redirect('admin/orders/due_amount');
	   }else{
		$this->session->set_flashdata('error', 'Error! Please check enter amount');
        redirect('admin/orders/due_amount');    
	   }
	}	
	
    public function check_contact_info(){
        $contact_number = $this->input->post('phone');
        $this->db->select('contact_number');
        $this->db->where('contact_number',$contact_number);
        $result = $this->db->get('patient_due_amount')->row_array();
        return json_encode($result);
    }
    
  public function sale_repunch($orderID){
    $UserGroupID=$this->session->userdata('group_id');
	if($UserGroupID==1 && $orderID>0){
	if(isset($_POST) && count($_POST) > 0){

	 $order_id = html_escape($this->input->post('order_id'));	
     $contactNumber = html_escape($this->input->post('contact_number'));
	 $cancelRemark = html_escape($this->input->post('cancel_remark'));
	 $orderDetail = $this->Order_model->get_order($order_id);
	 if($contactNumber!=$orderDetail['contact_no']){
	   $cancelOrder = $this->Warehouse_api_model->resaleCancelOrder($orderDetail['branch_id'],$order_id);	
	  if($cancelOrder){
		$this->Warehouse_api_model->resaleCancelOrder($orderDetail['branch_id'],$order_id);
	       $newOrderID=$orderDetail['id']."999";
		   $payloadData=json_decode($orderDetail['payload_data']);
		   $payloadData->SALE_ID=$newOrderID;
		   $payloadData->Contact_No=$contactNumber;
		   $getRetail = $this->Warehouse_api_model->resalePushretailorder($orderDetail['branch_id'],$payloadData);
	       $pushOrderData=json_encode($payloadData);
		   $regDetail = $this->Registration_model->get_patient_registration_by_uhid($orderDetail['patient_uhid']);
		   //print_r($regDetail);
		   $regParams=array('contact_number'=>$contactNumber);
		   $regDetail = $this->Registration_model->update_registration($regDetail['id'],$regParams);
		   //echo "<pre>";
		   //print_r($getRetail);
		    if($getRetail->status==1){
			   $retailOrderStatus=array('contact_no'=>$contactNumber,'payload_data'=>$pushOrderData,'reponse_message'=>$getRetail->message,'response_id'=>$getRetail->data->id,'status'=>$getRetail->status,'remark'=>$cancelRemark,'resale_id'=>$newOrderID,'last_contact'=>$orderDetail['contact_no']);
			   $this->Order_model->update_retail_order_status($order_id,$retailOrderStatus);
		        //repunch order logs save
		        $todayDate=date('Y-m-d h:i:s');
			    $notes="Admin <b>{{ADMIN_USER_NAME}}</b> has been repunch order id:-<b>{$order_id}</b> new order id:-<b>{$newOrderID}</b> and old KS reponse ID:-{$orderDetail['response_id']} and new KS response ID:-<b>{$getRetail->data->id}</b> on Date:- {$todayDate}";
		        $logData=array('branch_id'=>$orderDetail['branch_id'],'uhid'=>$orderDetail['patient_uhid'],'log_title'=>'Order Re-punch with new contact Number','notes'=>$notes);
		        $this->Logs_model->write_logs($logData);
			 }else{
               $retailOrderStatus=array('contact_no'=>$contactNumber,'payload_data'=>$pushOrderData,'reponse_message'=>$getRetail->message,'status'=>0,'delivery_status'=>'pending','remark'=>$cancelRemark,'resale_id'=>$newOrderID,'last_contact'=>$orderDetail['contact_no']);
			   $this->Order_model->update_retail_order_status($order_id,$retailOrderStatus);
			   //repunch order logs save
			    $todayDate=date('Y-m-d h:i:s');
			    $notes="Admin <b>{{ADMIN_USER_NAME}}</b> has been repunch order id:-<b>{$order_id}</b> new order id:-<b>{$newOrderID}</b> and old KS reponse ID:-{$orderDetail['response_id']} and new KS response ID:-<b>{$getRetail->data->id}</b> on Date:- {$todayDate}";
		        $logData=array('branch_id'=>$orderDetail['branch_id'],'uhid'=>$orderDetail['patient_uhid'],'log_title'=>'Order Re-punch with new contact Number','notes'=>$notes);
		        $this->Logs_model->write_logs($logData);
		     
			 }
			 //print_r($retailOrderStatus);
			 $this->session->set_flashdata('success', "Order Re-punch successfully! New Order ID $newOrderID");
             redirect('admin/orders/details/'.$order_id);
		  }else{
           $this->session->set_flashdata('error', "Error! $cancelOrder->errorMessage");
           redirect('admin/orders/details/'.$order_id);
		  }	
    	}else{
    	   $this->session->set_flashdata('error', "Error! Contact Number Should be different ");
               redirect('admin/orders/sale_repunch/'.$order_id); 
    	}
	  }else{			
	   $loginUserID=$this->session->userdata('id');
	   //$cancelRemark = html_escape($this->input->post('cancel_remark'));
 	   $data['orderDetail'] = $this->Order_model->get_order($orderID);
	    if(!empty($data['orderDetail'])){
         $data['orderProduct']=$this->Order_model->get_order_product_detail($orderID);  	    
	     $data['_view'] = 'admin/order/sale_repunch';
         $this->load->view('layouts/admin/body',$data);
        }else{
	     $this->session->set_flashdata('error', 'Error! Order not found');
         redirect('admin/orders/details/'.$orderID);
	   }
	  }
 	 }else{
	  $this->session->set_flashdata('error', 'Error! Order not found OR No Premission to access');
      redirect('admin/orders/details/'.$orderID);
	 }
   }
   
   /**
     * failed order delete from hiims 
	 * @param $id - primary key to get record
	 *
     */
	function delete_failed_order($orderid){
		if($orderid>0){
		$orderDetail = $this->Order_model->get_order($orderid); 
		
		if(!empty($orderDetail)){
			 if(!empty($orderDetail['delivery_status']=='')){
			    $delStatus=$this->Order_model->delete_failed_order($orderid);
				if($delStatus=='yes'){
				  if(!empty($orderDetail['patient_uhid'])){	
					 if(!empty($orderDetail['sell_type']=='product')){
					  $this->Order_model->delete_pending_order_patient_product($orderid); 
					 }
					 if(!empty($orderDetail['sell_type']=='service')){
					  $this->Order_model->delete_pending_order_patient_service($orderid); 
					 }
				   }
			   	 $this->session->set_flashdata('success', "Order $orderid deleted successfully!");
				 redirect('admin/orders/index');
			   }else{
				 $this->session->set_flashdata('error', 'Error! Error Occured'); 
                 redirect('admin/orders/push_order/'.$orderid);   
			   }
			 }else{
              $this->session->set_flashdata('error', 'Error! Order delivery status is not found'); 
              redirect('admin/orders/push_order/'.$orderid);
			 }				 
		 
		 }else{
		  $this->session->set_flashdata('error', 'Error! Order not found'); 
          redirect('admin/orders/push_order/'.$orderid);	
		 }
	 
		}else{
		 $this->session->set_flashdata('error', 'Invalid Order ID'); 
         redirect('admin/orders/push_order/'.$orderid);			
		}		
	}
	
	function SaleforceCancelOrder($orderDetail){
		$tokenUrl 	 = $this->Salesforce_to_hiims->get_latest_token();
		//pre($orderDetail);die;

		if(!empty($tokenUrl['access_token'])){
      
			$array = [
				"HimsOrderID__c" => $orderDetail['id']  ,
				"Courier_Status__c" => "cancelled",
				"status" => "cancelled"
			];
		
          $method = 'PATCH';
		  $url =  SALESFORCE_API_URL . '/services/data/v63.0/sobjects/Order/'. $orderDetail['sf_order_id'];
		 
		  

		  $result = SaleForceApiRequest($array, $tokenUrl['access_token'],  $url, $method);
		  $ip_address = !empty($headers['X-Forwarded-For']) ? $headers['X-Forwarded-For'] : $this->input->ip_address();
		  //pre($ip_address); die;

		  if($result['http_code'] == 204){
			$dataarr = [   
						'order_id' 	            => $orderDetail['id'],
						'uhid'                  => $orderDetail['patient_uhid'],
						'saleforce_order_id' 	=> $orderDetail['sf_order_id'],
						'contact_number'        => $orderDetail['contact_no'],
						'payload_data'          => json_encode($array, true), 
						'message'	            => 'order cancelled',
						'order_type'            => $orderDetail['order_type'],
						 'source'               => "S2H",
						'status	'     	        => 'success',
					];
					$lid = $this->Salesforce_to_hiims->add_saleforce_order($dataarr);
					$logData = [
							'end_point'  => 'update_order_status', 
							'post_id'  => $lid, 
							'pay_load'  => json_encode($array, true),
							'response'   => 'order cancelled',
							'ip_address' => $ip_address,
							'source'     => 'S2H',  
							'status'     => 'success',  
							'error_code' => $result['http_code'] 
						]; 
					checkSfApiLogs($logData);

		  }else{
             
			$dataarr = [   
						'order_id' 	            => $orderDetail['id'],
						'uhid'                  => $orderDetail['patient_uhid'],
						'saleforce_order_id' 	=> $orderDetail['sf_order_id'],
						'contact_number'        => $orderDetail['contact_no'],
						'payload_data'          => json_encode($array, true), 
						'message'	            => $result['body'],
						'order_type'            => $orderDetail['order_type'],
						 'source'               => "S2H",
						'status	'     	        => 'success',
					];
					//pre($dataarr); die;
					$lid = $this->Salesforce_to_hiims->add_saleforce_order($dataarr);
					$logData = [
							'end_point'  => 'update_order_status', 
							'post_id'  => $lid, 
							'pay_load'  => json_encode($array, true),
							'response'   => $result['body'],
							'ip_address' => $ip_address,
							'source'     => 'S2H',  
							'status'     => 'failed',  
							'error_code' => $result['http_code'] 
						]; 
						checkSfApiLogs($logData);

		  }

		}else{
			echo'No Token Found';
		}
		
	}

function orderpushagain(){
		$orderIds = array('3617654');



		foreach($orderIds as $orderid){
		if($orderid>0){
		$pustOrderId=$orderid;
		$orderDetail = $this->Order_model->get_order($pustOrderId);
		//print_r($orderDetail); die;
		if(!empty($orderDetail)){
			 //$getRetail = $this->Kansoft_api_model->pushExistOrderAgain($orderDetail);
			    $getRetail = $this->Warehouse_api_model->pushExistOrderAgain($orderDetail);
			    //pre($getRetail); die;
			 	if($getRetail->status==1){
			 	  $orderType=$orderDetail['order_type'];
				  if($orderType=='retail'){ $delivery_status='delivered'; }else{ $delivery_status='new'; }
				  $retailOrderStatus=array('reponse_message'=>$getRetail->message,'response_id'=>$getRetail->data->id,'status'=>$getRetail->status,'delivery_status'=>$delivery_status);
				  $this->Order_model->update_retail_order_status($pustOrderId,$retailOrderStatus);
				  echo $pustOrderId."Order generated successfully <br>";
                  
				}elseif($getRetail->data->id>0){
				  $orderType=$orderDetail['order_type'];
				  if($orderType=='retail'){ $delivery_status='delivered'; }else{ $delivery_status='new'; }
				  $retailOrderStatus=array('reponse_message'=>$getRetail->message,'response_id'=>$getRetail->data->id,'status'=>1,'delivery_status'=>$delivery_status);
				  $this->Order_model->update_retail_order_status($pustOrderId,$retailOrderStatus);
				  echo $pustOrderId."Order generated successfully<br>";
            	}else{
                  $retailOrderStatus=array('reponse_message'=>$getRetail->message,'status'=>0,'delivery_status'=>'pending');
				  $this->Order_model->update_retail_order_status($pustOrderId,$retailOrderStatus);
				  echo  $pustOrderId."Error! ".$getRetail->errorMessage."<br>";
        		}

		 }else{ echo 'Error! Order not found';
		  $this->session->set_flashdata('error', 'Error! Order not found');
          //redirect('admin/orders/orderpushagain');
		 }

		}else{ echo  'Invalid Order ID';
		 $this->session->set_flashdata('error', 'Invalid Order ID');
         //redirect('admin/orders/orderpushagain/');
		}
		}
	}
	
		function draft_services(){
	    $data['unbilledData']=$this->Order_model->get_draft_services();
	    $data['_view'] = 'admin/order/draft_services';
        $this->load->view('layouts/admin/body',$data);
	}
	
		    /**
     * Export branch
	 * @param $export_type - CSV or PDF type
     */
	function draft_service_export($export_type='CSV'){
	  if($export_type=='CSV'){
		   // file name
		   $filename = 'unbilled_service_'.date('Ymd').'.csv';
		   header("Content-Description: File Transfer");
		   header("Content-Disposition: attachment; filename=$filename");
		   header("Content-Type: application/csv; ");
		   // get data
		   $branchData = $this->Order_model->get_draft_service_export();
		   // file creation
		   $file = fopen('php://output', 'w');
		   $header = array("Patient UHId","Name","Patient Type","Advance Amount","Draft Amount","Balance Amount");
		   fputcsv($file, $header);
		   foreach ($branchData as $key=>$line){
		        $row = array(
                        $line['uhid'],
                        $line['patient_name'],
                        $line['patient_type'],
                        $line['advance_amount'],
                        $line['draft_amount'],
                        $line['advance_amount']-$line['draft_amount']
                    );
    
			 fputcsv($file,$row);
		   }
		   fclose($file);
		   exit;
	  }

	}

 // order refund to other branch
 function otherBranchRefundOrder(){ 
	 if($_SERVER['REQUEST_METHOD'] == 'POST'){
         $dataarr = [   
					'order_id' 	            => html_escape(trim($this->input->post('order_id'))),
					'uhid'                  => html_escape(trim($this->input->post('uhid'))),
					'contact_number'        => html_escape(trim($this->input->post('contact_no')))
				   ];
	   $order=$this->Order_model->get_order_for_return($dataarr);	  
	  }
	 if (!in_array($this->session->userdata('group_id'), [5, 16])){
        $this->session->set_flashdata('error', 'You have no permission to access this page');
		$data['order']='';
	    $this->load->view('layouts/admin/body',$data);
		$this->session->set_flashdata('error','');
        }else{	 
        $data['order']=$order;
        $data['_view'] = 'admin/order/otherBrancRefundOrder';
        $this->load->view('layouts/admin/body',$data);
		}
    }
 // other branch refund item invoice
	function refundInvoice($refundID=-1){
		   if($refundID>0){
		    $invoiceDetail = $this->Order_model->get_refund_order_detail($refundID);
			$invoiceTotalinWord = $this->Order_model->convert_number_to_word(trim($invoiceDetail['refund_price']));  
		    //echo "<pre>"; print_r($invoiceDetail);
		    //die;
		   // get the HTML
			ob_start();
			include(APPPATH.'views/admin/order/refund_order_invoice.php');
		
			$html = ob_get_clean();
			include(APPPATH."third_party/mpdf60/mpdf.php");
			$mpdf=new mPDF('','A4');
			//$mpdf=new mPDF('c','A4','','',32,25,27,25,16,13);
			//$mpdf->mirrorMargins = true;
		    $mpdf->SetDisplayMode('fullpage');
			//==============================================================
			$mpdf->autoScriptToLang = true;
			$mpdf->baseScript = 1;	// Use values in classes/ucdn.php  1 = LATIN
			$mpdf->autoVietnamese = true;
			$mpdf->autoArabic = true;
			$mpdf->autoLangToFont = true;
			$mpdf->setAutoBottomMargin = 'stretch';
			$stylesheet = file_get_contents(APPPATH."third_party/mpdf60/lang2fonts.css");
			$mpdf->WriteHTML($stylesheet,1);
			$mpdf->WriteHTML($html);
			//$mpdf->AddPage();
			$mpdf->Output($filePath);
			$mpdf->Output();
			//$mpdf->Output( $filePath,'S');
			exit;
		   }
	}	

	function stockDetails()
	{
		$id = (int) $this->input->get('id') ?: 0;

		if ($id <= 0) {
			echo '<div class="modal-dialog">
					<div class="modal-content">
						<div class="alert alert-danger h5 mb-0">
							Details not found!
						</div>
						<div class="modal-footer justify-content-end">
							<button type="button" class="btn btn-secondary text-light" data-dismiss="modal">Cancel</button>
						</div>
					</div>
				</div>';
			exit;
		}

		$check = $this->db
			->select('branch_id, sf_order_number, id')
			->get_where('orders', ['response_id' => $id])
			->row_array();

		if (empty($check)) {
			echo '<div class="modal-dialog">
					<div class="modal-content">
						<div class="alert alert-danger h5 mb-0">
							Details not found!
						</div>
						<div class="modal-footer justify-content-end">
							<button type="button" class="btn btn-secondary text-light" data-dismiss="modal">Cancel</button>
						</div>
					</div>
				</div>';
			exit;
		}

		$type = !empty($check['sf_order_number']) ? 'salesforce' : 'branch';

		$data = $this->Warehouse_api_model->getOrderInventorylog(
			$id,
			$check['branch_id'],
			$type
		);

		if (empty($data) || empty($data['data'])) {
			echo '<div class="modal-dialog">
					<div class="modal-content">
						<div class="alert alert-danger h5 mb-0">
							Details not found!
						</div>
						<div class="modal-footer justify-content-end">
							<button type="button" class="btn btn-secondary text-light" data-dismiss="modal">Cancel</button>
						</div>
					</div>
				</div>';
			exit;
		}

		if($check['id'] == 4492423) {
			$hhh = '<div class="alert alert-danger" role="alert">
						<strong>Note:</strong> Due to system malfunction stock is mismatched. Stock data is Manually adjusting.
					</div>';
		}

		$html = '<div class="modal-dialog modal-xl">
					<div class="modal-content">

						<div class="modal-header">
							<h5 class="modal-title">Stock Details</h5>
							<button type="button" class="close" data-dismiss="modal">
								<span>&times;</span>
							</button>
						</div>

						<div class="modal-body">
						<div class="alert alert-warning" role="alert">
								<strong>Note:</strong> Currently, only stock changes for created and cancelled orders are shown.
								Stock changes for Return to Origin (RTO) orders will be <b>coming soon</b> for new orders.
							</div>
							' . $hhh . '
							<div class="table-responsive">
								<table class="table table-striped table-bordered mb-0">
									<thead>
										<tr>
											<th>#</th>
											<th>Product Name</th>
											<th>Order Qty</th>
											<th>Before Qty</th>
											<th>After Qty</th>
											<th>Action Type</th>
											<th>Created On</th>
										</tr>
									</thead>
									<tbody>';

									foreach ($data['data'] as $key => $row) {

										$productName = $row['product']['name'] ?? 'N/A';
										$orderQty    = $row['quantity_changed'] ?? 0;
										$beforeQty   = $row['quantity_before'] ?? 0;
										$afterQty    = $row['quantity_after'] ?? 0;
										$action_type    = $row['action_type'] ?? 'UNKNOWN';

										$createdAt = !empty($row['created_at'])
											? date('d-m-Y h:i A', strtotime($row['created_at']))
											: 'N/A';

										$html .= '<tr>
													<td>' . ($key + 1) . '</td>
													<td>' . html_escape($productName) . '</td>
													<td>' . $orderQty . '</td>
													<td>' . $beforeQty . '</td>
													<td>' . $afterQty . '</td>
													<td>' . $action_type . '</td>
													<td>' . $createdAt . '</td>
												</tr>';
									}

		$html .= '			</tbody>
								</table>
							</div>
						</div>

						<div class="modal-footer justify-content-end">
							<button type="button"
									class="btn btn-secondary text-light"
									data-dismiss="modal">
								Close
							</button>
						</div>

					</div>
				</div>';

		echo $html;
		exit;
	}
	
}
//End of Order controller
