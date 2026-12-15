<?php

/**
 * Author: Avinash Kumar
 * Desc:Vopd Controller
 *
 */
class Vopd extends CI_Controller
{
	public $validExtension;
	function __construct()
	{
		parent::__construct();
		$this->load->helper('url');
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library('Customlib');
		$this->load->library('sendsmslib');
		$this->load->library('Shorturl');
		$this->load->library('videosdklib');
		$this->load->helper(array('cookie', 'url'));
		$this->load->database();
		$this->load->model('Branch_model');
		$this->load->model('Logs_model');
		$this->load->model('Prebooking_model');
		$this->load->model('Patient_model');
		$this->load->model('Registration_model');
		$this->load->model('Appointment_model');
		$this->load->model('Video_model');
		$this->load->model('Package_model');
		$this->load->model('Payment_model');
		$this->load->model('Configuration_model');
		$this->load->model('Consultancy_fees_model');
		$this->load->model('Patient_invoices_model');
		$this->load->model('Medicine_model');
		$this->load->model('Order_model');
		$this->load->model('Kansoft_api_model');
		$this->load->model('AgentDialerAccess_model');

		if (!$this->session->userdata('validated')) {
			redirect('team/login/index');
		}

		$userGroupID = $this->session->userdata('group_id');
		$group       = [10, 11, 12, 14, 19];

		if (!in_array($userGroupID, $group)) {
			$this->session->set_flashdata('warning', 'No Permission to access this page');
			redirect('team');
		}
		$this->validExtension = ['application/pdf', 'image/png', 'image/jpeg', 'image/jpeg'];
	}

	/**
	 * pre booking Page for this controller.
	 *@param $start - Starting of Prebooking table's index to get query
	 *
	 */

	function index()
	{

		$request            = $_GET;
		$data['prebooking'] = $this->Video_model->get_agent_prebooking_video($request);
		$data['_view']      = 'team/video/index';
		$this->load->view('layouts/team/body', $data);
	}


	function vopd_status()
	{
		$request            = $_GET;
		$data['prebooking'] = $this->Video_model->get_dashboard_vopd_status($request);
		$data['_view']      = 'team/video/index';
		$this->load->view('layouts/team/body', $data);
	}


	function vopd_paymant_unpaid()
	{
		$request            = $_GET;
		$data['prebooking'] = $this->Video_model->get_agent_prebooking_video_status_unpaid($request);
		$data['_view']      = 'team/video/payment_unpaid';
		$this->load->view('layouts/team/body', $data);
	}


	function vopd_paymant_paid()
	{
		$request            = $_GET;
		$data['prebooking'] = $this->Video_model->get_agent_prebooking_video_status_paid($request);
		$data['_view']      = 'team/video/payment_paid';
		$this->load->view('layouts/team/body', $data);
	}

	function ajax_data()
	{
		// print_r(array('name'=>'singh')); die;
		$post          = $_REQUEST;
		$columns       = [
			'0' => 'pre_registration.id',
			'1' => 'pre_registration.patient',
			'2' => 'video_payment.Price',
			'4' => 'pre_registration.contact_number',
			'5' => 'pre_registration.gender',
			'7' => 'doctor.name',
			'8' => 'video_payment.status',
			'9' => 'video.video_status',
			'10' => 'pre_registration.created_at',
		];

		$limit         = isset($post['length']) ? $post['length'] : 10;
		$start         = isset($post['start']) ? $post['start'] : 0;
		$order         = isset($post['order']) ? $columns[$post['order'][0]['column']] : 'pre_registration.id';

		$dir           = isset($post['order']) ? $post['order'][0]['dir'] : 'desc';
		$search        = isset($post['search']) ? $post['search']['value'] : '';
		$totalData     = count($this->Video_model->get_agent_prebooking_video($post));
		$data          = [];
		$totalFiltered = $totalData;


		if ($search) {
			$videoAppointments = $this->Video_model->search_agent_prebooking_video($post, $limit, $start, $order, $dir, $search);
			$totalFiltered     = count($videoAppointments);
		} else {
			$videoAppointments = $this->Video_model->get_agent_prebooking_video($post, $limit, $start, $order, $dir, $search);
		}

		foreach ($videoAppointments as $appointment) {
			$nestedData['id']               = $appointment['video_id'];
			$nestedData['name']             = $appointment['patient'];
			$nestedData['amount']           = $appointment['Price'];
			$nestedData['report']           = $appointment['patient_report'];
			$mobnum                         = $appointment['contact_number'];

			for ($i = 0; $i < 5; $i++) {
				$mobnum = substr_replace($mobnum, "*", $i, 1);
			}

			$nestedData['phone_number']      = $mobnum;
			$nestedData['gender']            = $appointment['gender'];
			$nestedData['disease']           = $appointment['diagnosis'];

			if ($appointment['date_app']) {
				$appointmentDate = $appointment['date_app'] . ' ' . $appointment['time_slot'];
			} else {
				$appointmentDate =  'Pending';
			}
			$nestedData['data_time']          = $appointmentDate;
			$nestedData['expert_name']        = $appointment['doctor_name'];
			$nestedData['payment_status']     = ucfirst($appointment['payment_status']);
			$nestedData['status']             = $appointment['video_status'];
			$nestedData['created_at']         = date('m-d-Y', strtotime($appointment['created_at']));
			$nestedData['appointment_id']     = $appointment['id'];
			$nestedData['created_by']         = $appointment['added_by_user'];
			$nestedData['index']              = '';
			$data[]                           = $nestedData;
		}

		$json_data = [
			"draw"            => intval(isset($post['draw']) ? $post['draw'] : 1),
			"recordsTotal"    => intval($totalData),
			"recordsFiltered" => intval($totalFiltered),
			"data"            => $data
		];

		echo json_encode($json_data);
	}

	/**
	 * pre booking Page for this controller.
	 *@param $start - Starting of Prebooking table's index to get query
	 *
	 */
	function create()
	{

		$data['_view'] = 'team/video/create';
		if ($this->session->userdata['group_id'] == 19) {
			redirect('/team/vopd');
		}

		$data['fees'] = $this->Consultancy_fees_model->get_consultancy_fees();

		$this->load->view('layouts/team/body', $data);
	}

	function create_order($contact = -1)
	{
		if (isset($_POST) && count($_POST) > 0) {
			$branchId = $this->input->post('branch_id');
			$branchDeatil = $this->Branch_model->get_branch($branchId);
			$selectedMedicineID = html_escape($this->input->post('selected_medicine_id'));
			$selectedQty = html_escape($this->input->post('selected_qty'));
			$orderArr1 = array();
			foreach ($selectedMedicineID as $key => $medicineID) {
				$orderArr2 = array('medicine_id' => $medicineID, 'quantity' => $selectedQty[$key]);
				$orderArray[] = array_merge($orderArr1, $orderArr2);
			}
			$order = array();
			$order['branch_id'] = $this->input->post('branch_id');
			$order['patient_admit_type'] = $this->input->post('patient_admit_type');
			$order['doctor_name'] = $this->input->post('doctor_name');
			$order['contact_no'] = $this->input->post('phone');
			$order['alternate_no'] = $this->input->post('alternate_phone');
			$order['customer_fname'] = $this->input->post('first_name');
			$order['customer_lname'] = $this->input->post('last_name');
			$order['email_address'] = $this->input->post('email');
			$order['address'] = $this->input->post('address');
			$order['state'] = $this->input->post('state');
			$order['district'] = $this->input->post('district');
			$order['tehsil'] = $this->input->post('tehsil');
			$order['area'] = $this->input->post('area');
			$order['area_id'] = $this->input->post('area_id');
			$order['pin_code'] = $this->input->post('pin_code');
			$order['gender'] = $this->input->post('gender');
			$order['dob'] = $this->input->post('dob');
			$order['age'] = $this->input->post('age');
			$order['landmark'] = $this->input->post('landmark');
			$order['remark'] = $this->input->post('remark');
			$order['disposition_remark'] = $this->input->post('disposition_remark');
			$order['symptoms'] = $this->input->post('symptoms');
			$order['problem'] = $this->input->post('problems');
			$order['discount'] = $this->input->post('discount') ? $this->input->post('discount') : 0;
			$order['discount_approved_by'] = $this->input->post('discount_approved_by');
			$order['delivery_charges'] = $this->input->post('delivery_charge') ? $this->input->post('delivery_charge') : 0;
			$order['transactionid'] = $this->input->post('transaction_id');
			$order['payment_mode'] = $this->input->post('payment_mode');
			$order['payment_method'] = $this->input->post('payment_method');
			$order['payment_date'] = $this->input->post('transation_date');
			$order['warehouse_id'] = $branchDeatil['branch_id'];
			$order['order_detail'] = serialize($orderArray);
			$order['order_type'] = $this->input->post('order_type');
			$order['created_at'] = $this->input->post('order_date') . ' ' . $this->input->post('order_time');

			if ($this->input->post('advance_amount')) {
				$order['advance_amount'] = $this->input->post('advance_amount');
			}

			$areaName = $this->Order_model->get_area_name_by_areaid($order['area_id']);
			if ($areaName) {
				$order['area'] = $areaName;
			}

			$cartorderId = $this->Order_model->add_order_to_cart($order);
			if ($cartorderId > 0) {
				$orderId = "hiims" . date('d') . "_" . $cartorderId;
				$this->session->set_flashdata('success', 'Product Added successfully| Please Review and Confirm the order');
				redirect('team/vopd/confirm_order/' . $orderId);
			}
		} else {
			if (isset($contact) && $contact > 0) {
				$branchId = $this->session->userdata('login_branch');
				$data['contact_number'] = $contact;
				$orderDetail = $this->Order_model->get_order_by_contact($branchId, $contact);
				$data['orderDetail'] = $orderDetail;
				$data['_view'] = 'team/video/create_order_form';
				$this->load->view('layouts/team/body', $data);
			} else {
				$data['_view'] = 'team/video/create_order_form';
				$this->load->view('layouts/team/body', $data);
			}
		}
	}

	function confirm_order($order_id)
	{

		$ordID = explode("_", $order_id);
		if ($ordID[1] > 0) {
			$loginUserID = $this->session->userdata('id');
			$UserGroupID = $this->session->userdata('group_id');
			$cartorderId = $ordID[1];
			if (isset($_POST) && count($_POST) > 0) {

				if ($this->input->post('confirm') == "yes") {
					$cartOrderDetails = $this->Order_model->get_cart_order($cartorderId);
					// print('<pre>');
					// print_r($cartOrderDetails);
					// print('</pre>'); die;
					$orderType = $cartOrderDetails['order_type'];
					$branchDetail = $this->Branch_model->get_branch($cartOrderDetails['branch_id']);
					$kansoftBranchId = $branchDetail['branch_id'] ?? '';
					$orderDetArr1 = array();
					$orderArr1 = array();
					$orderProductArr = array();
					$totalQty = 0;
					$totalPrice = 0;
					$cartOrder = unserialize($cartOrderDetails['order_detail']);

					// print('<pre>');
					// print_r($cartOrder);
					// print('</pre>');
					// echo "<br><hr><br>";
					if ($cartOrder && count($cartOrder) > 0) {
						foreach ($cartOrder as $orderDetails) {
							$medicineDetails = $this->Medicine_model->get_medicine($orderDetails['medicine_id']);

							$orderDetArr2 = array(
								"branch_id" => $cartOrderDetails['branch_id'] ?? '',
								"medicine_id" => $medicineDetails['id'] ?? '',
								"product_id" => $medicineDetails['product_id'] ?? '',
								"name" => $medicineDetails['name'] ?? '',
								"prodcode" => $medicineDetails['prodcode'] ?? '',
								"quantity" => $orderDetails['item_qty'] ?? '',
								"remaining_quantity" => $orderDetails['item_qty'] ?? ''
							);
							$freeMedParams[] = array_merge($orderDetArr1, $orderDetArr2);

							$orderArr2 = array('producT_ID' => $medicineDetails['product_id'] ?? '', 'quantity' => $orderDetails['quantity'] ?? '', 'barcode' => $orderDetails['barcode'] ?? '');
							$orderArray[] = array_merge($orderArr1, $orderArr2);
							// print('<pre>');
							// print_r($medicineDetails);
							// print('</pre>');
							// echo "<br><hr><br>medicine Details <br>"; //die;
							$totalQty += $orderDetails['quantity'] ?? 0;
							// $totalPrice += $orderDetails['quantity'] ?? 0 * $medicineDetails['price'] ?? 0;
							if($orderDetails['quantity']) {
								$totalPrice += $orderDetails['quantity']*$medicineDetails['price'];
							} else {
								$totalPrice += $medicineDetails['price'];
							}
							$productPrice = $orderDetails['quantity'] ?? 0 * $medicineDetails['price'] ?? 0;

							// echo "quantity: ".$orderDetails['quantity']." medicine: ".$medicineDetails['price'];
							for ($i = 1; $i <= $orderDetails['quantity']; $i++) {
								$orderProduct = array('medicine_id' => $medicineDetails['id'], 'product_id' => $medicineDetails['product_id'], 'medicine_name' => $medicineDetails['name'], 'unit_price' => $medicineDetails['price'], 'price' => $medicineDetails['price'], 'quantity' => 1, 'barcode' => $orderDetails['barcode'], 'prodcode' => $medicineDetails['prodcode'], 'hsn_code' => $medicineDetails['hsn_code'], 'gst_rate' => $medicineDetails['gst_rate'], 's_tax' => $medicineDetails['s_tax'], 'c_tax' => $medicineDetails['c_tax']);
								$finalOrderProduct[] = array_merge($orderProductArr, $orderProduct);
							}
						}
					}


					$discount = $cartOrderDetails['discount'];
					$advanceAmount = $cartOrderDetails['advance_amount'];
					// echo "<br>total price: ".$totalPrice."<br>";
					if ($advanceAmount > 0) {
						$recievedAmount = $advanceAmount;
						$totalRec = $discount + $advanceAmount;
						$dueAmount = $totalPrice - $totalRec;
					} else {
						$recievedAmount = $totalPrice - $discount;
						$dueAmount = 0;
					}
					$odrerFinalPrice = $totalPrice - $cartOrderDetails['discount'];
					// echo "<br>order final price: ".$totalPrice."<br>";
					// echo "<br>Received amount: ".$recievedAmount."<br>";
					// die;
					$order = array();
					$order['branch_id'] = $cartOrderDetails['branch_id'];
					$order['contact_no'] = $cartOrderDetails['contact_no'];
					$order['patient_admit_type'] = $cartOrderDetails['patient_admit_type'];
					$order['doctor_name'] = $cartOrderDetails['doctor_name'];
					$order['customer_name'] = $cartOrderDetails['customer_fname'];
					$order['email_address'] = $cartOrderDetails['email_address'];
					$order['gender'] = $cartOrderDetails['gender'];
					$order['age'] = $cartOrderDetails['age'];
					$order['dob'] = $cartOrderDetails['dob'];
					$order['address'] = $cartOrderDetails['address'];
					$order['state'] = $cartOrderDetails['state'];
					$order['district'] = $cartOrderDetails['district'];
					$order['tehsil'] = $cartOrderDetails['tehsil'];
					$order['area'] = $cartOrderDetails['area'];
					$order['area_id'] = $cartOrderDetails['area_id'];
					$order['pin_code'] = $cartOrderDetails['pin_code'];
					$order['landmark'] = $cartOrderDetails['landmark'];
					$order['remark'] = $cartOrderDetails['remark'];
					$order['quantity'] =  $totalQty;
					$order['disposition_remark'] = $cartOrderDetails['disposition_remark'];
					$order['order_price'] = $odrerFinalPrice;
					$order['discount'] = $cartOrderDetails['discount'];
					$order['discount_approved_by'] = $cartOrderDetails['discount_approved_by'];
					$order['advance_amount'] = $cartOrderDetails['advance_amount'];
					$order['recieved_amount'] = $recievedAmount;
					$order['due_amount'] = $dueAmount;
					$order['transactionid'] = $cartOrderDetails['transactionid'];
					$order['payment_mode'] = $cartOrderDetails['payment_mode'];
					$order['payment_method'] = $cartOrderDetails['payment_method'];
					$order['payment_date'] = $cartOrderDetails['payment_date'];
					$order['delivery_charges'] = $cartOrderDetails['delivery_charges'];
					$order['created_at'] = $cartOrderDetails['created_at'];
					$order['warehouse_id'] = $kansoftBranchId;
					if ($orderType == 'retail') {
						$order['order_scheme'] = serialize(array(array("schemE_ID" => 598, "quantity" => $totalQty, "price" => $cartOrderDetails['order_price'])));
						$order['delivery_status'] = 'delivered';
					}
					$order['order_detail']=serialize($orderArray);
					$order['order_type'] = $cartOrderDetails['order_type'];
					$order['patient_type'] = $patientData['patient_type'] ?? '';
					$order['added_by'] = $loginUserID;
					$order['group_id'] = $UserGroupID;

					$orderId = $this->Order_model->add_retail_order($order);
					if ($orderId) {
						$totalTax = 0;
						$disPercentage = $totalPrice != 0 ?  ($cartOrderDetails['discount'] * 100) / $totalPrice : 0;

						foreach ($finalOrderProduct as $key => $orderProduct) {
							$finalOrderProduct[$key]['order_id'] = $orderId;
							$discount = ($orderProduct['price'] * $disPercentage) / 100;
							$finalOrderProduct[$key]['discount'] = round($discount, 2);
							$finalPrice = $orderProduct['price'] - round($discount, 2);
							$finalOrderProduct[$key]['final_price'] = round($finalPrice, 2);
							$totalGST = $finalPrice * ($orderProduct['gst_rate'] / 100);
							$finalOrderProduct[$key]['gst_price'] = round($totalGST, 2);
							$totalTax += $totalGST;
						}
						if ($finalOrderProduct) {
							$this->Order_model->add_order_product($finalOrderProduct);
						}

						//add order invoice start here
						$lastSerialNo = $this->Patient_invoices_model->get_last_payment_invoice();
						$newSerialNo = sprintf("%05d", $lastSerialNo['serial_no'] + 1);
						$invoice['order_id'] = $orderId;
						$invoice['branch_id'] = $cartOrderDetails['branch_id'];
						$invoice['patient_name'] = $cartOrderDetails['customer_fname'];
						$invoice['patient_location'] = $cartOrderDetails['state'];
						$invoice['patient_address'] = $cartOrderDetails['address'];
						$invoice['billing_location'] = $cartOrderDetails['address'];
						$invoice['company_initials'] = 'JS';
						$invoice['year'] = date('Y');
						$invoice['month'] = date('m');
						$invoice['serial_no'] = $newSerialNo;
						$invoice['payment_type'] = 'product';
						$invoice['payment_status'] = 'paid';
						$invoice['added_by'] = $this->session->userdata('id');
						$invoiceID = "JS/" . date('Y') . '/' . date('m') . '/' . $newSerialNo;

						$invoice['amount_with_tax'] = $totalPrice;
						$invoice['amount_without_tax'] = $totalPrice - $totalTax;
						$invoice['gst_amount'] = $totalTax;
						$invoice['patient_type'] = 'free_medicine';
						$newInvoiceID = $this->Patient_invoices_model->add_invoice($invoice);
						//add order invoice end here
						// echo "SALE_ID: ".$orderId." H_AGENT_ID: 0"." Contact_No: ".$cartOrderDetails['contact_no']." Customer_FName: ". $cartOrderDetails['customer_fname']." Address: ". $cartOrderDetails['address']." Gender: ". $cartOrderDetails['gender']." Age: ".$cartOrderDetails['age']." AREA_ID: ".$cartOrderDetails['area_id']."<br>";
						// echo " Landmark: ".$cartOrderDetails['landmark']." Disposition_Remark: ".$cartOrderDetails['disposition_remark']." ORDER_PRICE: ".$odrerFinalPrice." DISCOUNT: ".$cartOrderDetails['discount']." DELIVERY_CHARGES: ".$cartOrderDetails['delivery_charges']." AdvanceAmount: ".$cartOrderDetails['advance_amount']."<br>";
						// echo " ORDER_DATE: ".date("Y-m-d", strtotime($cartOrderDetails['created_at']))." Warehouse_id: 0 "." quantity: ".$totalQty." price: ".$totalPrice;
						// die;
						// "orderScheme: ".array(array("schemE_ID" => 598, "quantity" => $totalQty, "price" => $totalPrice)),
						// "orderProducts: ".$orderArray;
						$getOrderType = $this->input->post('order_type');
						if($getOrderType == "advance_amount") {
							$setAdvanceAmount = $this->input->post('order_advance_payment');
						} else {
							$setAdvanceAmount = $cartOrderDetails['advance_amount'];
						}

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
							"AdvanceAmount" => $setAdvanceAmount,
							"ORDER_DATE" => date("Y-m-d", strtotime($cartOrderDetails['created_at'])),
							"Warehouse_id" => 0,
							"orderScheme" => array(array("schemE_ID" => 598, "quantity" => $totalQty, "price" => $totalPrice)),
							"orderProducts" => $orderArray,
							"Problems" => $cartOrderDetails['problem'],
    					"SYMPTOMS" => $cartOrderDetails['symptoms'],
						);
						$getRetail = $this->Kansoft_api_model->pushcustomerorder($orderType, $pushOrder);
						// echo json_encode($getRetail, JSON_PRETTY_PRINT); die;
						$pushOrderData = json_encode($pushOrder);
						if ($getRetail->status == 1) {
							if ($orderType == 'retail') {
								$delivery_status = 'delivered';
							} else {
								$delivery_status = 'new';
							}
							$retailOrderStatus = array('payload_data' => $pushOrderData, 'reponse_message' => $getRetail->message, 'response_id' => $getRetail->data->id, 'status' => $getRetail->status, 'delivery_status' => $delivery_status);
							$this->Order_model->update_retail_order_status($orderId, $retailOrderStatus);
						} else {
							$retailOrderStatus = array('payload_data' => $pushOrderData, 'reponse_message' => $getRetail->message, 'status' => 0, 'delivery_status' => 'pending');
							$this->Order_model->update_retail_order_status($orderId, $retailOrderStatus);
						}
						$this->Order_model->remove_cart_order($cartorderId);
						$this->session->set_flashdata('success', 'Add Medicine successfully!');
						redirect('team/vopd/create');
					}
				}
			} else {
				$cartOrderDetails = $this->Order_model->get_cart_order($cartorderId);
				$data['cart_order_id'] = $order_id;
				$data['cartOrderDetails'] = $cartOrderDetails;
				$data['_view'] = 'team/video/confirm_order';
				$this->load->view('layouts/team/body', $data);
			}
		} else {
			$this->session->set_flashdata('error', 'Invalid cart order id');
			redirect('team/video/confirm_order/' . $order_id);
		}
	}
	/**
	 * store the booking detail for vopd for this controller.
	 *
	 */
	function store()
	{
		$loginUserID = $this->session->userdata('id');
		$UserGroupID = $this->session->userdata('group_id');
		// echo html_escape($this->input->post('followup_checked')); die;
		if (isset($_POST) && count($_POST) > 0) {
			if(!empty($this->input->post('date_app'))) {
				$getAppointmentDate = html_escape($this->input->post('date_app'));
			} else {
				$getAppointmentDate = null;
			}

			if(!empty($this->input->post('time_slot'))) {
				$getAppointmentTime = $this->input->post('time_slot');
			}

			if ($_POST['lead_type'] == 'vopd') {
				if($_POST['followup_checked'] != 'followup') {
					$alreadyVopd = $this->Video_model->check_vopd_already_status($_POST['contact_number'], 'closed');
					// print('<pre>');
					// print_r($alreadyVopd);
					// print('</pre>'); die;
					if ($alreadyVopd) {
						$this->session->set_flashdata('warning', 'Video Consultation is already Open');
						redirect('team/vopd/create');
					}
				}

				$whatsAppNu = html_escape($this->input->post('whatsapp_no'));
				if ($this->input->post('same_as_contact')) {
					$whatsAppNu = html_escape($this->input->post('contact_number'));
				}
				$amount = !empty($this->input->post('advance_payment')) ? $this->input->post('advance_payment') : $this->input->post('advance_payment_himms');

				$params = array(
					'branch_id' => html_escape($this->input->post('branch_id')),
					'prefix' => html_escape($this->input->post('prefix')),
					'patient' => html_escape($this->input->post('patient')),
					'doctor_id' => html_escape($this->input->post('doctor_id')) ?? 0,
					'parent_name' => html_escape($this->input->post('parent_name')),
					'gender' => html_escape($this->input->post('gender')),
					'age' => html_escape($this->input->post('patient_age')),
					'contact_number' => html_escape($this->input->post('contact_number')),
					'whatsapp_no'       => $whatsAppNu,
					'alternate_number' => html_escape($this->input->post('alternate_number')),
					'email_address' => html_escape($this->input->post('email_address')),
					'pin_code' => html_escape($this->input->post('pin_code')),
					'address' => html_escape($this->input->post('address')),
					'area_id' => html_escape($this->input->post('area')),
					'tehsil' => html_escape($this->input->post('tehsil')),
					'city' => html_escape($this->input->post('city')),
					'state' => html_escape($this->input->post('state')),
					'country' => html_escape($this->input->post('country')),
					'marital_status' => html_escape($this->input->post('marital_status')),
					'addiction' => serialize($this->input->post('addiction')),
					'patient_type' => html_escape($this->input->post('patient_type')),
					'patient_sub_type' => html_escape($this->input->post('patient_sub_type')),
					'benificiary_id' => html_escape($this->input->post('benificiary_id')),
					'insurance_company' => html_escape($this->input->post('insurance_company')),
					'ayush_covered' => html_escape($this->input->post('ayush_covered')),
					'added_by'	=> $loginUserID,
					'blood_group' => html_escape($this->input->post('blood_group')),
					'allergies' => html_escape($this->input->post('allergies')),
					'surgeries' => html_escape($this->input->post('surgeries')),
					'diet_type' => html_escape($this->input->post('diet_type')),
					'height' => html_escape($this->input->post('height')),
					'weight' => html_escape($this->input->post('weight')),
					'symptoms' => html_escape($this->input->post('symptoms')),
					'problems' => html_escape($this->input->post('problems')),
					'landmark' => html_escape($this->input->post('landmark')),
					'referral' => html_escape($this->input->post('referral')),
					'diagnosis' => html_escape($this->input->post('patient_diagnosis')),
					'appointment_date' => $getAppointmentDate,
					'appointment_time' => $getAppointmentTime,
					'remark' => html_escape($this->input->post('remark')),
					'reffer_to_opd_type' => html_escape($this->input->post('reffer_to_opd_type')),
				);
				$success = '';
				$params['lead_type'] = html_escape($this->input->post('lead_type'));
				if ($this->input->post('referral') == 'yes') {

					$params['doctor_id'] = html_escape($this->input->post('referral_doctor_id'));
					$params['referral_name'] = html_escape($this->input->post('referral_name'));
					$params['referral_mobile'] = html_escape($this->input->post('referral_mobile'));
					$params['source'] = html_escape($this->input->post('source'));

					$source_selected1 = html_escape($this->input->post('source_selected1'));
					$source_selected2 = html_escape($this->input->post('source_selected2'));
					$source_selected3 = html_escape($this->input->post('source_selected3'));
					if (!empty($source_selected1)) {
						$params['source_selected'] = $source_selected1;
					} elseif (!empty($source_selected2)) {
						$params['source_selected'] = $source_selected2;
					} elseif (!empty($source_selected3)) {
						$params['source_selected'] = $source_selected3;
					}
				}
				$areaName = $this->Registration_model->get_area_name_by_id($params['area_id']);
				if ($areaName) {
					$params['area'] = $areaName;
				}

				if($_POST['followup_checked'] == 'followup') {
						$params['himms_booking_followup_checked'] = $this->input->post('followup_checked');
						$params['himms_booking_followup_date'] = $this->input->post('followup_date');
						$params['himms_booking_followup_time'] = $this->input->post('followup_time');
				}

				$registration_id = $this->Video_model->add_pre_registration($params);
				if ($registration_id) {
					//Admin logs start
					$type        = 'vdc';
					$todayDate   = date('Y-m-d h:i:s');
					$patientId   = $udih;

					$patientName = $params['patient'];
					$branchId    = $params['branch_id'];
					$notes       = "Admin<b> {{ADMIN_USER_NAME}} </b>has been Pre Booking the vopd with Patient UHID ID:-{$params['id']} and patient name:- {$patientName} on Date:- {$todayDate}";
					$logData     = array('branch_id' => $branchId, 'log_title' => 'Patient Video Pre Booking', 'notes' => $notes);

					$this->Logs_model->write_logs($logData);
					//admin logs end
					// $lastUhid=$this->Video_model->get_video_last_uhid($params['branch_id']);
				  //   $uhidYear=substr($lastUhid, -4);
					//  if($uhidYear==date('Y')){
					//   $branchCode=substr($lastUhid,0,4);
					// 	$vopdCode = 'VOPD';
					//   $uhidNo=substr($lastUhid,4, -4)+1;
	        //           $UHIDNo = sprintf("%02d", $uhidNo);
					//   $udih=$vopdCode.date('Y').$UHIDNo;
					//  }else{
					//   // $branchCode=$this->Branch_model->get_branch_code($params['branch_id']);
					// 	$vopdCode = 'VOPD';
					//   $udih=$vopdCode.date('Y')."01";
				  //    }

					$patient = [
						'branch_id'     => $branchId,
						'patient_id'    => $registration_id,
						'doctor_id'     => 0,
						'remark'        => html_escape($this->input->post('remark')),
						'type'          => $type,
						'added_by'   	=> $loginUserID,
						'group_id'      => $UserGroupID,
						'uhid'          => 'test',
						'status'	    => 'inactive',
						'pre_booking'	=> 'yes',
						'video_status'	=> 'open',
					];


					$patientDiagnosis = html_escape($this->input->post('patient_diagnosis'));

					if ($patientDiagnosis == 'OTHERS') {
						$patient['diagnosis'] = html_escape($this->input->post('diagnosis_other'));
					} else {
						$patient['diagnosis'] = $patientDiagnosis;
					}

					if (empty($patient['remark'])) {
						$patient['remark'] = "Pre Booking";
					}

					if($_POST['lead_type'] == 'vopd' && $_POST['followup_checked'] != 'followup') {
					$patient['patient_url'] = $this->shorturl->generateShortUrl(base_url() . 'patient/detail/' . $registration_id);
					$patient_id             = $this->Video_model->add_video($patient);

					if ($patient_id) {
						// if ($pkgid) {
						$encodePid   = base64_encode($registration_id);
						$paymentLink = VOPD_WEB_URL . '/patient/prebooking/' . str_replace('=', '', $encodePid);
						$shortLink   = $this->shorturl->generateShortUrl($paymentLink);
						$shortLink   = $shortLink ? $shortLink : '';
						$price       = html_escape($this->input->post('expert'));
						$url         = $patient['patient_url'];

						$history = [
							'user_id'  => $loginUserID,
							'text'     => 'Created',
							'video_id' => $patient_id,
						];

						$this->Video_model->add_history($history);

						$remarkHistory = [
							'user_id'  => $loginUserID,
							'text'     => html_escape($this->input->post('remark')),
							'video_id' => $patient_id,
						];
						$this->Video_model->add_remarks_history($remarkHistory);

						if (html_escape($this->input->post('amountselection')) == 'custom') {
							$price = html_escape($this->input->post('amount'));
						} else if(html_escape($this->input->post('amountselection')) == 'standard') {
							$price = 500;
						}

						$amtParams   = [
							'uhid'           => 'test',
							'video_id'       => $patient_id,
							'Price'          => $price,
							'status'	     => 'unpaid',
							'patient_type'   => 'vdc',
							'pre_booking'	 => 'yes',
							'payment_url'    => $shortLink,
							'added_by'	     => $loginUserID,
							'group_id'       => $UserGroupID,
							'expire_date'    => date("Y-m-d H:i:s", strtotime('+30 Days')),
						];

						$payment = $this->Video_model->add_video_payment($amtParams);

						if ($payment) {
							$configArr = $this->Configuration_model->get_configuration();
							if ($configArr['sms'] == 'on') {
								$setDate = date("Y-m-d"); //echo $setDate; die;
								$message="Your Video Consultation is booked with us at $setDate. Please confirm your address to click on the link $url. Thanks Team Hiims";
							  $mobile = $params['contact_number'];
							  $tempId=1007608928999689381;
							  $sender = 'HIIMSH';
							  $this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);

								$smsParams = [
										'title' => 'VOPD Booking',
										'user_id' => $loginUserID,
										'text' => $message,
										'video_id' => $patient_id,
										'pre_registration_id' => $registration_id,
									];

									$this->Video_model->add_sms_history($smsParams);
							}
						}
						// }
					}
				}

				if($_POST['lead_type'] == 'vopd' || $_POST['followup_checked'] == 'followup') {
					$getAgentData = $this->Video_model->get_agent_data($loginUserID);
					// print('<pre>');
					// print_r($getAgentData);
					// print('</pre>'); die;
					if($getAgentData) {
						$hAgentID = $getAgentData['email'];
					} else {
						$hAgentID = "";
					}
					$getGender = html_escape($this->input->post('gender'));
					if($getGender == "Male") {
							$gender = "Male";
					} else {
							$gender = "Female";
					}

					$pushOrder = array(
						"incoming_No" => html_escape($this->input->post('contact_number')),
						"contact_No" => html_escape($this->input->post('contact_number')),
						"alternate_No" => html_escape($this->input->post('alternate_number')),
						"customer_FName" => html_escape($this->input->post('patient')),
						"customer_LName" => "",
						"email" => html_escape($this->input->post('email_address')),
						"address" => html_escape($this->input->post('address')),
						"landmark" => html_escape($this->input->post('landmark')),
						"areA_ID" => html_escape($this->input->post('area')),
						"gender" => $gender,
						"disposition_ID" => html_escape($this->input->post('branch_clinic_disposition_2')),
						"remarks" => html_escape($this->input->post('remark')),
						"h_AGENT_ID" => $hAgentID,
						"dob" => "",
						"salE_ID" => 0,
						"height" => html_escape($this->input->post('height')),
						"weight" => html_escape($this->input->post('weight')),
						"age" => html_escape($this->input->post('patient_age')),
						"problems" => html_escape($this->input->post('problems')),
						"symptoms" => html_escape($this->input->post('symptoms'))
					);
					// print('<pre>');
					// print_r($pushOrder);
					// print('</pre>'); die;
					$himmsBooking = $this->Kansoft_api_model->push_hiims_booking($pushOrder);
					// echo json_encode($himmsBooking); die;
					$data = json_encode($himmsBooking);
					$data = json_decode($data);
					$kensoftApiMessage = $data->message;
					if($kensoftApiMessage == "Clinic Visit Already exists") {
						$getApiError = "<p style='color:red;'>Clinic Visit Want Already exists</p>";
					} else {
						$getApiError = "<p style='color:green;'>Clinic Visit Want Added Successfully</p>";
					}
				}

					$this->session->set_flashdata('success', 'Patient Video Consultation with Enquiry No: '.$registration_id.' Added Successfully<br>'.$getApiError);
					redirect('team/vopd');
				}
			} elseif ($_POST['lead_type'] == 'order') {

				// echo "check validation"; die;
							$alreadyOrderExists = $this->Video_model->check_order_status_delivered($_POST['contact_number'], 'delivered');
							if ($alreadyOrderExists) {
				        $this->session->set_flashdata('warning', 'Order already Created');
				        redirect('team/vopd/create');
				      }

							$branchId = $this->input->post('branch_id');
							$branchDeatil = $this->Branch_model->get_branch($branchId);
							$selectedMedicineID = html_escape($this->input->post('selected_medicine_id'));
							$selectedQty = html_escape($this->input->post('selected_qty'));
							$whatsAppNu = html_escape($this->input->post('whatsapp_no'));


							if ($this->input->post('same_as_contact')) {
								$whatsAppNu = html_escape($this->input->post('contact_number'));
							}
							$orderArr1 = array();
							foreach ($selectedMedicineID as $key => $medicineID) {
								$orderArr2 = array('medicine_id' => $medicineID, 'quantity' => $selectedQty[$key]);
								$orderArray[] = array_merge($orderArr1, $orderArr2);
							}

							if(!empty($this->input->post('order_date'))) {
								$createdAt = $this->input->post('order_date') . ' ' . $this->input->post('order_time');
							} else {
								$createdAt = date("Y-m-d H:i:s", strtotime(date("Y-m-d H:i:s")));
							}

							$order = array();
							$order['branch_id'] = $this->input->post('branch_id');
							$order['patient_admit_type'] = $this->input->post('patient_admit_type');
							$order['doctor_name'] = $this->input->post('doctor_name');
							$order['contact_no'] = $this->input->post('contact_number');
							$order['alternate_no'] = $this->input->post('alternate_number');
							$order['customer_fname'] = html_escape($this->input->post('prefix')) . ' ' . html_escape($this->input->post('patient'));
							$order['email_address'] = $this->input->post('email_address');
							$order['address'] = $this->input->post('address');
							$order['state'] = $this->input->post('state');
							$order['district'] = $this->input->post('district');
							$order['tehsil'] = $this->input->post('tehsil');
							$order['area'] = $this->input->post('area');
							$order['area_id'] = $this->input->post('area');
							$order['pin_code'] = $this->input->post('pin_code');
							$order['gender'] = $this->input->post('gender');
							$order['dob'] = $this->input->post('dob');
							$order['age'] = $this->input->post('patient_age');
							$order['landmark'] = $this->input->post('landmark');
							$order['remark'] = $this->input->post('remark');
							$order['disposition_remark'] = $this->input->post('disposition_remark');
							$order['symptoms'] = $this->input->post('symptoms');
							$order['problem'] = $this->input->post('problems');
							$order['discount'] = $this->input->post('discount') ? $this->input->post('discount') : 0;
							$order['order_price'] = $this->input->post('order_total');
							$order['discount_approved_by'] = $this->input->post('discount_approved_by');
							$order['delivery_charges'] = $this->input->post('delivery_charge') ? $this->input->post('delivery_charge') : 0;
							$order['transactionid'] = $this->input->post('transaction_id');
							$order['payment_mode'] = $this->input->post('payment_mode');
							$order['payment_method'] = $this->input->post('payment_method');
							$order['payment_date'] = $this->input->post('transation_date');
							$order['warehouse_id'] = $branchDeatil['branch_id'];
							$order['order_detail'] = serialize($orderArray);
							$order['order_type'] = $this->input->post('order_type') ?? 'cod';
							$order['created_at'] = $createdAt;

							if($this->input->post('order_type') == "advance_amount") {
								$order['advance_amount'] = $this->input->post('order_advance_payment');
							}

							$areaName = $this->Order_model->get_area_name_by_areaid($order['area']);
							if ($areaName) {
								$order['area'] = $areaName;
							}

							$cartorderId = $this->Order_model->add_order_to_cart($order);
							if ($cartorderId > 0) {
								$orderId = "hiims" . date('d') . "_" . $cartorderId;
								$this->session->set_flashdata('success', 'Product Added successfully| Please Review and Confirm the order');
								redirect('team/vopd/confirm_order/' . $orderId);
							}
			} else {
				$checkGreaterthan60Days = $this->Video_model->get_exist_lead_patient_registration_or_greater_than_60_days($_POST['contact_number']);
				// print('<pre>');
				// print_r($checkGreaterthan60Days);
				// print('</pre>'); //die;
				if($checkGreaterthan60Days['himms_booking_followup_checked'] != 'followup' || $checkGreaterthan60Days['reffer_to_opd_type'] != 'clinic_address_given') {
					// print('<pre>');
					// print_r($checkGreaterthan60Days);
					// print('</pre>'); die;
					$patient_registration_date = $checkGreaterthan60Days['created_at'];
					$appointment_date = $checkGreaterthan60Days['appointment_date'];
					if(!empty($patient_registration_date)) {
						$getpatientDate = date('Y-m-d', strtotime($patient_registration_date));
					} else {
						// $getpatientDate = $appointment_date;
						$getpatientDate = date('Y-m-d', strtotime($patient_registration_date));
					}
					// echo "<br>patient: ".$patient_registration_date."<br>"; die;
					$to_date = time(); // Input your date here e.g. strtotime("2014-01-02")
					// $to_date = strtotime(date('y-m-d'));
					if($checkGreaterthan60Days['lead_type'] == "himms" || $checkGreaterthan60Days['lead_type'] == "clinic") {
						$from_date = strtotime($getpatientDate);
					} else {
						$from_date = date('Y-m-d', strtotime('-60 days'));
					}
				} else {
					// echo "nott"; die;
				}
				// $from_date = strtotime($getpatientDate); //strtotime("2023-05-25");
				$day_diff = $to_date - $from_date;
				$countDays = floor($day_diff/(60*60*24));
				$followup = html_escape($this->input->post('followup_checked'));
				$getEnquiry = html_escape($this->input->post('lead_type'));
				// echo "<br>".$countDays; die;
				if($followup || $getEnquiry=="Enquiry" || $getEnquiry=="Followup" || ($this->input->post('lead_type') == "clinic" && $this->input->post('reffer_to_opd_type') == "clinic_address_given") || ($this->input->post('lead_type') == "himms" && $this->input->post('himms_booking_followup_checked') == "followup") || ($this->input->post('lead_type') == "himms" && $this->input->post('type') == "cure@72_hrs") || $this->input->post('lead_type') == "himmsHome") {

				} else {
					if($countDays<=60) {
						$patientType = array('ipd','day_care','Hiims OPD','Government OPD','Clinic OPD');

						// $patientType[] = $this->input->post('reffer_to_opd_type');
						// $patientType[] = $this->input->post('type');

						$alreadyExists = $this->Video_model->check_patient_already_exist_status($_POST['contact_number'], $patientType, $followup);
						// echo $alreadyExists; die;
						// $alreadyExists = $this->Video_model->check_patient_already_status($_POST['contact_number'], $patientType);
						// die;
						if ($alreadyExists) {
							$this->session->set_flashdata('warning', 'Patient Pre Booking already added');
							redirect('team/vopd/create');
						}
						// $this->session->set_flashdata('warning', 'Patient Pre Booking already added or lass than 60 days');
						// redirect('team/vopd/create');
					}
				}



				$whatsAppNu = html_escape($this->input->post('whatsapp_no'));
				if ($this->input->post('same_as_contact')) {
					$whatsAppNu = html_escape($this->input->post('contact_number'));
				}
				$amount = !empty($this->input->post('advance_payment')) ? $this->input->post('advance_payment') : $this->input->post('advance_payment_himms');
				// if($this->input->post('lead_type') == "himms" && $this->input->post('followup_checked') != "followup") {
				if(($this->input->post('lead_type') == "himms" && $this->input->post('followup_checked') != "followup") || ($this->input->post('lead_type') == "clinic" && $this->input->post('reffer_to_opd_type') != "clinic_address_given" && $this->input->post('followup_checked') != "followup")) {
					$paymentMethod = null;
					$paymentStatus = 'unpaid';
					$paymentMode = null;
				} else if($this->input->post('lead_type') == "himms" && $this->input->post('followup_checked') == "followup") {
					$paymentMethod = null;
					$paymentStatus = null;
					$paymentMode = null;
				} else if($this->input->post('lead_type') == "clinic" && $this->input->post('followup_checked') == "followup") {
					$paymentMethod = null;
					$paymentStatus = null;
					$paymentMode = null;
				} else if($this->input->post('lead_type') == "clinic" && $this->input->post('reffer_to_opd_type') == "clinic_address_given") {
					$paymentMethod = null;
					$paymentStatus = null;
					$paymentMode = null;
				} else {
					$paymentMethod = null;
					$paymentStatus = null;
					$paymentMode = null;
				}

				if(!empty($_POST['reffer_to_opd_type'])) {
					$refferToOpdType = html_escape($this->input->post('reffer_to_opd_type'));
				} else {
					$refferToOpdType = null;
				}

				if(!empty($this->input->post('date_app'))) {
					$getAppointmentDate = html_escape($this->input->post('date_app'));
				} else {
					$getAppointmentDate = null;
				}
				$getAppointmentTime = html_escape($this->input->post('time_slot'));

				$params = array(
					'branch_id' => html_escape($this->input->post('branch_id')),
					'clinic_branch_id' => html_escape($this->input->post('clinic_branch')),
					'prefix' => html_escape($this->input->post('prefix')),
					'patient' => html_escape($this->input->post('patient')),
					'doctor_id' => html_escape($this->input->post('doctor_id')) ?? 0,
					'parent_name' => html_escape($this->input->post('parent_name')),
					'gender' => html_escape($this->input->post('gender')),
					'age' => html_escape($this->input->post('patient_age')),
					'contact_number' => html_escape($this->input->post('contact_number')),
					'whatsapp_no'       => $whatsAppNu,
					'alternate_number'       => html_escape($this->input->post('alternate_number')),
					'email_address' => html_escape($this->input->post('email_address')),
					'pin_code' => html_escape($this->input->post('pin_code')),
					'address' => html_escape($this->input->post('address')),
					'area_id' => html_escape($this->input->post('area')),
					'tehsil' => html_escape($this->input->post('tehsil')),
					'city' => html_escape($this->input->post('city')),
					'state' => html_escape($this->input->post('state')),
					'country' => html_escape($this->input->post('country')),
					'marital_status' => html_escape($this->input->post('marital_status')),
					'addiction' => serialize($this->input->post('addiction')),
					'patient_type' => html_escape($this->input->post('patient_type')),
					'patient_sub_type' => html_escape($this->input->post('patient_sub_type')),
					'benificiary_id' => html_escape($this->input->post('benificiary_id')),
					'insurance_company' => html_escape($this->input->post('insurance_company')),
					'ayush_covered' => html_escape($this->input->post('ayush_covered')),
					'added_by'	=> $loginUserID,
					'blood_group' => html_escape($this->input->post('blood_group')),
					'allergies' => html_escape($this->input->post('allergies')),
					'surgeries' => html_escape($this->input->post('surgeries')),
					'diet_type' => html_escape($this->input->post('diet_type')),
					'height' => html_escape($this->input->post('height')),
					'weight' => html_escape($this->input->post('weight')),
					'symptoms' => html_escape($this->input->post('symptoms')),
					'problems' => html_escape($this->input->post('problems')),
					'landmark' => html_escape($this->input->post('landmark')),
					'referral' => html_escape($this->input->post('referral')),
					'diagnosis' => html_escape($this->input->post('patient_diagnosis')),
					'appointment_date' => $getAppointmentDate,
					'appointment_time' => $getAppointmentTime,
					'remark' => html_escape($this->input->post('remark')),
					'price' => $amount,
					'reffer_to_opd_type' => $refferToOpdType,
					'mode'	=> $paymentMode,
					'payment_method' => $paymentMethod,
					'payment_status'	=> $paymentStatus,
				);
				$success = '';
				$params['lead_type'] = html_escape($this->input->post('lead_type'));
				if ($_POST['lead_type'] == 'himms') {
					$params['booking_type'] =  html_escape($this->input->post('type'));
					$getFollowupChecked = html_escape($this->input->post('followup_checked'));
					if($getFollowupChecked == "followup") {
						$params['himms_booking_followup_checked'] = html_escape($this->input->post('followup_checked'));
						$params['himms_booking_followup_date'] = html_escape($this->input->post('followup_date'));
						$params['himms_booking_followup_time'] = html_escape($this->input->post('followup_time'));
					}

				} elseif ($_POST['lead_type'] == 'clinic') {
					$params['booking_type'] =  html_escape($this->input->post('reffer_to_opd_type'));
					$getFollowupChecked = html_escape($this->input->post('followup_checked'));
					if($getFollowupChecked == "followup") {
						$params['himms_booking_followup_checked'] = html_escape($this->input->post('followup_checked'));
						$params['himms_booking_followup_date'] = html_escape($this->input->post('followup_date'));
						$params['himms_booking_followup_time'] = html_escape($this->input->post('followup_time'));
					}
					// $success = 'Refer to Opd Added Successfully';
				} elseif ($_POST['lead_type'] == 'clinic' && $_POST['reffer_to_opd_type'] == "clinic_address_given") {
						//$success = 'Address Successfully sent.';
				} elseif ($_POST['lead_type'] == 'himmsHome') {
					// $success = 'Refer to himms@home Added Successfully';
					$params['booking_type'] =  'Himms@home';
				} elseif ($_POST['lead_type'] == 'Enquiry' || $_POST['lead_type'] == 'Followup') {
					$success = '' . $_POST['lead_type'] . ' Added Successfully';

					$enqtype = $_POST['lead_type'] == 'Enquiry' ? html_escape($this->input->post('enquiry_type')) : html_escape($this->input->post('followup_type'));
					$followupType = $this->input->post('followup_type');
					if ($_POST['lead_type'] == 'Enquiry') {
						$followTypeDecideLater = 0;
					} else {
						$followTypeDecideLater = 0;
						$followTypeCallBack = 0;
					}

					$params['enquiry_type'] = $enqtype;
					$params['follow_type_decide_later'] = $followTypeDecideLater;
					$followupType = $this->input->post('followup_type');
					if ($followupType == "Decide Later") {
						$followTypeDecideLater = 1; // 1==decided later
						if(!empty($this->input->post('decide_later_date'))) { $decideLaterDate = $this->input->post('decide_later_date'); }
						if(!empty($this->input->post('decide_later_time'))) { $decideLaterTime = $this->input->post('decide_later_time'); }
					} else if ($followupType == "Call Back") {
						$followTypeDecideLater = 2; // 2==call back
						if(!empty($this->input->post('call_back_date'))) { $callBackDate = $this->input->post('call_back_date'); }
						if(!empty($this->input->post('call_back_time'))) { $callBackTime = $this->input->post('call_back_time'); }
					} else {
						$followTypeDecideLater = 0;
						$followTypeCallBack = 0;
					}
					$params['decide_later_date'] = $decideLaterDate;
					$params['decide_later_time'] = $decideLaterTime;
					$params['call_back_date'] = $callBackDate;
					$params['call_back_time'] = $callBackTime;
				}

				if ($this->input->post('referral') == 'yes') {

					$params['doctor_id'] = html_escape($this->input->post('referral_doctor_id'));
					$params['referral_name'] = html_escape($this->input->post('referral_name'));
					$params['referral_mobile'] = html_escape($this->input->post('referral_mobile'));
					$params['source'] = html_escape($this->input->post('source'));

					$source_selected1 = html_escape($this->input->post('source_selected1'));
					$source_selected2 = html_escape($this->input->post('source_selected2'));
					$source_selected3 = html_escape($this->input->post('source_selected3'));
					if (!empty($source_selected1)) {
						$params['source_selected'] = $source_selected1;
					} elseif (!empty($source_selected2)) {
						$params['source_selected'] = $source_selected2;
					} elseif (!empty($source_selected3)) {
						$params['source_selected'] = $source_selected3;
					}
				}
				$areaName = $this->Registration_model->get_area_name_by_id($params['area_id']);
				if ($areaName) {
					$params['area'] = $areaName;
				}
				if (isset($_POST['package_id']) && !empty($_POST['package_id'])) {
					$params['package_id'] = $_POST['package_id'];
					$params['package_start_date'] = $_POST['start_date'];
					$params['package_end_date'] = $_POST['end_date'];
				}
				$registration_id = $this->Video_model->add_pre_registration($params);

				if($registration_id) {
					if ($_POST['lead_type'] == 'himms') {
					  $success = 'Refer to himms with Enquiry No: '.$registration_id.' Added Successfully';
					} elseif ($_POST['lead_type'] == 'clinic') {
					  $success = 'Refer to Opd with Enquiry No: '.$registration_id.' Added Successfully';
					} elseif ($_POST['lead_type'] == 'himmsHome') {
					  $success = 'Refer to himms@home with Enquiry No: '.$registration_id.' Added Successfully';
					} elseif ($_POST['lead_type'] == 'clinic' && $_POST['reffer_to_opd_type'] == "clinic_address_given") {
							$success = 'Address Successfully sent.';
					} elseif ($_POST['lead_type'] == 'Enquiry' || $_POST['lead_type'] == 'Followup') {
					  $success = '' . $_POST['lead_type'] . ' with Enquiry No: '.$registration_id.' Added Successfully';
					}
				}

				if($registration_id && $_POST['lead_type'] == 'himms' ||  $_POST['followup_checked'] == 'followup') {
						$getAgentData = $this->Video_model->get_agent_data($loginUserID);
						if($getAgentData) {
							$hAgentID = $getAgentData['email'];
						} else {
							$hAgentID = "";
						}
						$getGender = html_escape($this->input->post('gender'));
						if($getGender == "Male") {
								$gender = "Male";
						} else {
								$gender = "Female";
						}

						$pushOrder = array(
							"incoming_No" => html_escape($this->input->post('contact_number')),
							"contact_No" => html_escape($this->input->post('contact_number')),
							"alternate_No" => html_escape($this->input->post('alternate_number')),
							"customer_FName" => html_escape($this->input->post('patient')),
							"customer_LName" => "",
							"email" => html_escape($this->input->post('email_address')),
							"address" => html_escape($this->input->post('address')),
							"landmark" => html_escape($this->input->post('landmark')),
							"areA_ID" => html_escape($this->input->post('area')),
							"gender" => $gender,
							"disposition_ID" => html_escape($this->input->post('branch_clinic_disposition_2')),
							"remarks" => html_escape($this->input->post('remark')),
							"h_AGENT_ID" => $hAgentID,
							"dob" => "",
							"salE_ID" => 0,
							"height" => html_escape($this->input->post('height')),
							"weight" => html_escape($this->input->post('weight')),
							"age" => html_escape($this->input->post('patient_age')),
							"problems" => html_escape($this->input->post('problems')),
							"symptoms" => html_escape($this->input->post('symptoms'))
						);
						$himmsBooking = $this->Kansoft_api_model->push_hiims_booking($pushOrder);
						// echo json_encode($himmsBooking); die;
						$data = json_encode($himmsBooking);
						$data = json_decode($data);
						$kensoftApiMessage = $data->message;
						if($kensoftApiMessage == "Clinic Visit Already exists") {
							$getApiError = "<p style='color:red;'>Clinic Visit Want Already exists</p>";
						} else {
							$getApiError = "";
						}
						// echo json_encode($himmsBooking); die;
				} else if($registration_id && ($_POST['lead_type']=="clinic" || $_POST['followup_checked'] == 'followup') && $_POST['reffer_to_opd_type'] != "clinic_address_given") {
					// echo "clinic: ".$_POST['lead_type']; die;
					$getAgentData = $this->Video_model->get_agent_data($loginUserID);
					if($getAgentData) {
						$hAgentID = $getAgentData['email'];
					} else {
						$hAgentID = "";
					}
					$getGender = html_escape($this->input->post('gender'));
					if($getGender == "Male") {
							$gender = "Male";
					} else {
							$gender = "Female";
					}

					$pushOrder = array(
						"incoming_No" => html_escape($this->input->post('contact_number')),
						"contact_No" => html_escape($this->input->post('contact_number')),
						"alternate_No" => html_escape($this->input->post('alternate_number')),
						"customer_FName" => html_escape($this->input->post('patient')),
						"customer_LName" => "",
						"email" => html_escape($this->input->post('email_address')),
						"address" => html_escape($this->input->post('address')),
						"landmark" => html_escape($this->input->post('landmark')),
						"areA_ID" => html_escape($this->input->post('area')),
						"gender" => $gender,
						"disposition_ID" => html_escape($this->input->post('branch_clinic_disposition_2')),
						"remarks" => html_escape($this->input->post('remark')),
						"h_AGENT_ID" => $hAgentID,
						"dob" => "",
						"salE_ID" => 0,
						"height" => html_escape($this->input->post('height')),
						"weight" => html_escape($this->input->post('weight')),
						"age" => html_escape($this->input->post('patient_age')),
						"problems" => html_escape($this->input->post('problems')),
						"symptoms" => html_escape($this->input->post('symptoms'))
					);
					$himmsBooking = $this->Kansoft_api_model->push_hiims_booking($pushOrder);
					// echo json_encode($himmsBooking); die;
					$data = json_encode($himmsBooking);
					$data = json_decode($data);
					$kensoftApiMessage = $data->message;
					if($kensoftApiMessage == "Clinic Visit Already exists") {
						$getApiError = "<p style='color:red;'>Clinic Visit Want Already exists</p>";
					} else {
						$getApiError = "";
					}
				}

				if ($registration_id && empty($this->input->post('advance_payment')) && $this->input->post('lead_type') == "himms" && $this->input->post('type') != "cure@72_hrs") {
					// echo "advance payment: ".$this->input->post('advance_payment')."<br>";
					// echo "without advanced payment"; die;
						$configArr = $this->Configuration_model->get_configuration();
						if ($configArr['sms'] == 'on') {
							$setDate = date("Y-m-d"); //echo $setDate; die;
							$bookingDate = $getAppointmentDate." ".$getAppointmentTime;
							$message="Thank you for booking your HiiMS appointment with us. with appointmet ID $registration_id on $getAppointmentDate at $getAppointmentTime. So please show your appointment ID at the reception desk on reaching the hospital.";
							$mobile = $params['contact_number'];
							$tempId=1007493303418083944;
							$sender = 'HIIMSH';
							$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);

							$smsParams = [
								'title' => 'HiiMS Booking (without Advance payment)',
								'user_id' => $loginUserID,
								'text' => $message,
								'pre_registration_id' => $registration_id,
							];

							$this->Video_model->add_sms_history($smsParams);
						}
				} else if ($registration_id && (!empty($this->input->post('advance_payment')) || !empty($this->input->post('advance_payment_himms')))) {
					// echo "with advanced payment : ".$this->input->post('advance_payment'); die;
					$encodePid = base64_encode($registration_id);
					$frontWebUrl = 'https://web.hiims.in';
					// $frontWebUrl = 'http://localhost/webhiims';
					$paymentLink=$frontWebUrl.'/patient/pre_registration/'.str_replace('=', '', $encodePid);
					// $paymentLink = FRONT_WEB_URL . '/patient/prehimmsbooking/' . str_replace('=', '', $encodePid);
					$shortLink = $this->shorturl->generateShortUrl($paymentLink);
					$shortLink = $shortLink ? $shortLink : '';

					$amtParams = array(
					 'uhid' => 'PRE',
	 				 'pre_booking_id' => $registration_id,
	 				 'title' => "Pre Booking Amount",
	 				 'price' => $amount,
	 				 'status'	=> 'unpaid',
	 				 'mode'	=> null,
	 				 'payment_method' => null,
	 				 'remark' => 'Pre Booking',
	 				 'patient_type' => html_escape($this->input->post('type')),
	 				 'pre_booking' => 'yes',
					 'payment_url' => $shortLink,
	 				 'added_by'	=> $loginUserID,
	 				 'group_id' => $UserGroupID,
	 				 'expire_date' => date("Y-m-d H:i:s", strtotime('+24 hours')),
					);

					$payment = $this->Payment_model->add_patient_payment($amtParams);
					$amtParams = array(
						'payment_url' => $shortLink,
					);
					$payment = $this->Video_model->update_pre_registration($registration_id, $amtParams);
					if ($payment) {
						$configArr = $this->Configuration_model->get_configuration();
						if ($configArr['sms'] == 'on') {
							$setDate = date("Y-m-d"); //echo $setDate; die;
							$bookingDate = $getAppointmentDate." ".$getAppointmentTime;
							$amountAndShortLink = $amount." ".$shortLink;
							$message="Thank you for booking your Hiims appointment with us. Your appointment is confirmed with appointment ID $registration_id on $bookingDate. So please process the advance payment Rs $amountAndShortLink for confirm the booking. Thanks team Hiims";
							$mobile = $params['contact_number'];
							$tempId=1007986847639013938;
							$sender = 'HIIMSH';
							$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);

							$smsParams = [
								'title' => 'HiiMS Booking (with Advance payment)',
								'user_id' => $loginUserID,
								'text' => $message,
								'pre_registration_id' => $registration_id,
							];

							$this->Video_model->add_sms_history($smsParams);
						}
					}
				} else if($registration_id && $this->input->post('lead_type') == "clinic" && $this->input->post('reffer_to_opd_type') != "clinic_address_given" && $this->input->post('followup_checked') != "followup") {
					// echo $this->input->post('lead_type'); die;
					if(!empty($this->input->post('clinic_branch'))) {
						$branchID = $this->input->post('clinic_branch');
					} else {
						$branchID = $this->input->post('branch_id');
					}

					$setBranchName = $this->Video_model->get_branch_byid($branchID);
					$getBranchName = $setBranchName['name'];
					$getBranchAddress =	$this->Video_model->get_branch_address_from_sms_tabel($branchID);

					$configArr = $this->Configuration_model->get_configuration();
					if ($configArr['sms'] == 'on') {
						$setDate = date("Y-m-d"); //echo $setDate; die;
						$message="You have been referred to OPD by our experts. We will get in touch with you to schedule an OPD appointment soon. Thanks Team Hiims";
						$mobile = $params['contact_number'];
						$tempId=1007070788230648838;
						$sender = 'HIIMSH';
						$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);

						$smsParams = [
							'title' => 'Refer to OPD',
							'user_id' => $loginUserID,
							'text' => $message,
							'pre_registration_id' => $registration_id,
						];

						$this->Video_model->add_sms_history($smsParams);

						if(!empty($getBranchAddress['content'])) {
						  // print('<pre>');
						  // print_r($getBranchAddress);
						  // print('</pre>'); die;
						  $getSmsMessage = $getBranchAddress['content'];
						  $getSmsTemplateId = $getBranchAddress['template_id'];
						  $configArr = $this->Configuration_model->get_configuration();

						    $message=$getSmsMessage;
						    $mobile = $params['contact_number'];
						    $tempId=$getSmsTemplateId;
						    $sender = 'SHUDHI';
						    $this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);


						}
					}
				} else if($registration_id && $this->input->post('lead_type') == "himms" && $this->input->post('type') == "cure@72_hrs" && $this->input->post('followup_checked') != "followup") {
					// echo $this->input->post('type'); die;
					// $configArr = $this->Configuration_model->get_configuration();
					// if ($configArr['sms'] == 'on') {
					// 	$setDate = date("Y-m-d"); //echo $setDate; die;
					// 	$message="You have been referred to OPD by our experts. We will get in touch with you to schedule an OPD appointment soon. Thanks Team Hiims";
					// 	$mobile = 7888604798; //$params['contact_number'];
					// 	$tempId=1007070788230648838;
					// 	$sender = 'HIIMSH';
					// 	$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
					//
					// 	$smsParams = [
					// 		'title' => 'Refer to OPD',
					// 		'user_id' => $loginUserID,
					// 		'text' => $message,
					// 		'pre_registration_id' => $registration_id,
					// 	];
					//
					// 	$this->Video_model->add_sms_history($smsParams);
					// }
				} else if($registration_id && $this->input->post('lead_type') == "clinic" && $this->input->post('reffer_to_opd_type') == "clinic_address_given") {
					$branchID = $this->input->post('clinic_branch');
					$setBranchName = $this->Video_model->get_branch_byid($branchID);
					$getBranchName = $setBranchName['name'];
					$getBranchAddress =	$this->Video_model->get_branch_address_from_sms_tabel($branchID);
					if(!empty($getBranchAddress['content'])) {
						// print('<pre>');
						// print_r($getBranchAddress);
						// print('</pre>'); die;
						$getSmsMessage = $getBranchAddress['content'];
						$getSmsTemplateId = $getBranchAddress['template_id'];
						$configArr = $this->Configuration_model->get_configuration();
						if ($configArr['sms'] == 'on') {
							$message=$getSmsMessage;
							$mobile = $params['contact_number'];
							$tempId=$getSmsTemplateId;
							$sender = 'SHUDHI';
							$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);

							$smsParams = [
								'title' => 'Clinic address Given',
								'user_id' => $loginUserID,
								'text' => $message,
								'pre_registration_id' => $registration_id,
							];

							$this->Video_model->add_sms_history($smsParams);

							// $message="We are glad to see you have booked an OPD appointment with us. Our clinic's address is $getBranchName. Please reach on time. Thanks Team Hiims.";
							// $mobile = $params['contact_number'];
							// $tempId=1007246611912635590;
							// $sender = 'HIIMSH';
							// $this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
						}
					}
				} else if($registration_id && $this->input->post('lead_type') == "Enquiry") {
						// echo "enquiry type"; die;
						$configArr = $this->Configuration_model->get_configuration();
						if ($configArr['sms'] == 'on') {
							$setDate = date("Y-m-d"); //echo $setDate; die;
							$message="Thank you for contacting us. Our team has received your enquiry and will get back to you soon. Watch: jsl1.in/Al0EC Thanks Team Hiims.";
							$mobile = $params['contact_number'];
							$tempId=1007609047125914607;
							$sender = 'HIIMSH';
							$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);

							$smsParams = [
								'title' => 'Enquiry Creation',
								'user_id' => $loginUserID,
								'text' => $message,
								'pre_registration_id' => $registration_id,
							];

							$this->Video_model->add_sms_history($smsParams);
						}
				} else if($registration_id && $this->input->post('lead_type') == "Followup") {
					$configArr = $this->Configuration_model->get_configuration();
					if ($configArr['sms'] == 'on') {
						$setDate = date("Y-m-d"); //echo $setDate; die;
						$message="We hope you are doing well. On your request our team has created a follow-up appointment for you. Watch: jsl1.in/Al0EC\r\n";
						$mobile = $params['contact_number'];
						$tempId=1007341353533486459;
						$sender = 'HIIMSH';
						$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);

						$smsParams = [
							'title' => 'Follwup creation',
							'user_id' => $loginUserID,
							'text' => $message,
							'pre_registration_id' => $registration_id,
						];

						$this->Video_model->add_sms_history($smsParams);
					}
				} else if($registration_id && $_POST['lead_type'] == 'clinic' ||  $_POST['followup_checked'] == 'followup') {
					// echo "working: ".$_POST['lead_type']; die;
					$getAgentData = $this->Video_model->get_agent_data($loginUserID);
					// print('<pre>');
					// print_r($getAgentData);
					// print('</pre>'); die;
					if($getAgentData) {
						$hAgentID = $getAgentData['email'];
					} else {
						$hAgentID = "";
					}

					$getGender = html_escape($this->input->post('gender'));
					if($getGender == "Male") {
							$gender = "Male";
					} else {
							$gender = "Female";
					}

					$pushOrder = array(
						"incoming_No" => html_escape($this->input->post('contact_number')),
						"contact_No" => html_escape($this->input->post('contact_number')),
						"alternate_No" => html_escape($this->input->post('alternate_number')),
						"customer_FName" => html_escape($this->input->post('patient')),
						"customer_LName" => "",
						"email" => html_escape($this->input->post('email_address')),
						"address" => html_escape($this->input->post('address')),
						"landmark" => html_escape($this->input->post('landmark')),
						"areA_ID" => html_escape($this->input->post('area')),
						"gender" => $gender,
						"disposition_ID" => html_escape($this->input->post('branch_clinic_disposition_2')),
						"remarks" => html_escape($this->input->post('remark')),
						"h_AGENT_ID" => $hAgentID,
						"dob" => "",
						"salE_ID" => 0,
						"height" => html_escape($this->input->post('height')),
						"weight" => html_escape($this->input->post('weight')),
						"age" => html_escape($this->input->post('patient_age')),
						"problems" => html_escape($this->input->post('problems')),
						"symptoms" => html_escape($this->input->post('symptoms'))
					);

					$himmsBooking = $this->Kansoft_api_model->push_hiims_booking($pushOrder);
					// echo json_encode($himmsBooking); die;
					$data = json_encode($himmsBooking);
					$data = json_decode($data);
					$kensoftApiMessage = $data->message;
					if($kensoftApiMessage == "Clinic Visit Already exists") {
						$getApiError = "<p style='color:red;'>Clinic Visit Want Already exists</p>";
					} else {
						$getApiError = "";
					}
				}
				$this->session->set_flashdata('success', $success."<br>".$getApiError);
				redirect('team/vopd/create');
			}
		}
		redirect('team/vopd');
	}

	/**
	 * Edit video
	 * @param $id - primary key to get record
	 *
	 */

	function test()
	{
		$configArr = $this->Configuration_model->get_configuration();
		// echo "<PRE>";
		// print_r($configArr);
		// die;
		// if ($configArr['sms'] == 'on') {

		$currency = 'INR';
		$totalAmount = 1;
		$message = 'Shuddhi Clinic Address, SCO-12 Kalgidhar Kalka Shimla, Highway, Baltana, City\Village: Zirakpur,Punjab,Near K Area,LightPointMap: bit.ly/3dX68EL Call: 9914850101 01762531531';
		$mobile = 7888604798; //8580831760;
		$tempId = 1007158081068881020;
		$sender = 'SHUDHI';
		$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
		// }
		die('dfsfd');
	}
	function get_clinic_pincode()
	{

		if (isset($_GET['pincode'])) {
			// $branch = $this->Video_model->get_branch_list($_GET);
			$branch = $this->Video_model->get_show_to_agent_branch_list($_GET);
			echo  json_encode($branch);
		} else if (isset($_GET['branch_id'])) {
			$data['branch'] = $this->Video_model->get_branch_byid($_GET['branch_id']);
			$data['services'] = unserialize($data['branch']['services']) ?? [];
			$data['branchTiming'] = $this->Video_model->get_branch_timing_byid($_GET['branch_id']);
			echo  json_encode($data);
		} else if (isset($_GET['district'])) {

			$curl = curl_init();

			curl_setopt_array($curl, array(
				CURLOPT_URL => 'https://bodyshudhi.com/admin/API/Clinics/getstatesbycountryid',
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_ENCODING => '',
				CURLOPT_MAXREDIRS => 10,
				CURLOPT_TIMEOUT => 0,
				CURLOPT_FOLLOWLOCATION => true,
				CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
				CURLOPT_CUSTOMREQUEST => 'GET',
			));

			$response = curl_exec($curl);

			curl_close($curl);
			echo $response;
		} else if (isset($_GET['district_id'])) {


			$curl = curl_init();

			curl_setopt_array($curl, array(
				CURLOPT_URL => 'https://bodyshudhi.com/admin/API/Clinics/getdistrictsbystateid',
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_ENCODING => '',
				CURLOPT_MAXREDIRS => 10,
				CURLOPT_TIMEOUT => 0,
				CURLOPT_FOLLOWLOCATION => true,
				CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
				CURLOPT_CUSTOMREQUEST => 'POST',
				CURLOPT_POSTFIELDS => '{"id":' . $_GET['district_id'] . '}',
				CURLOPT_HTTPHEADER => array(
					'Content-Type: application/json'
				),
			));

			$response = curl_exec($curl);

			curl_close($curl);
			echo $response;
		} else if (isset($_GET['state_ids'])) {



			$curl = curl_init();

			curl_setopt_array($curl, array(
				CURLOPT_URL => 'https://bodyshudhi.com/admin/API/Clinics/getclinicsbydistrict',
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_ENCODING => '',
				CURLOPT_MAXREDIRS => 10,
				CURLOPT_TIMEOUT => 0,
				CURLOPT_FOLLOWLOCATION => true,
				CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
				CURLOPT_CUSTOMREQUEST => 'POST',
				CURLOPT_POSTFIELDS => '{"district":' . $_GET['state_ids'] . ',"state":' . $_GET['district_ids'] . '}',
				CURLOPT_HTTPHEADER => array(
					'Content-Type: application/json'
				),
			));

			$response = curl_exec($curl);

			curl_close($curl);
			echo $response;
		}
	}

	function get_pincode_from_bodyshudhi() {
	$curl = curl_init();
	$getPinCode = $_GET['pincode'];
	curl_setopt_array($curl, array(
		CURLOPT_URL => 'https://bodyshudhi.com/admin/API/Clinics/getclinicsbypincode',
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_ENCODING => '',
		CURLOPT_MAXREDIRS => 10,
		CURLOPT_TIMEOUT => 0,
		CURLOPT_FOLLOWLOCATION => true,
		CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		CURLOPT_CUSTOMREQUEST => 'POST',
		CURLOPT_POSTFIELDS => '{"pincode":' . $getPinCode . '}',
		CURLOPT_HTTPHEADER => array(
			'Content-Type: application/json'
		),
	));

	$response = curl_exec($curl);
	curl_close($curl);
	// echo $response;
	$json = json_decode($response);
	$firstArray = null;
	foreach($json as $key=>$val) {
		// $data[$key] = $val;
		$firstArray = $val;
		$id = $firstArray->id;
		$pincode = $firstArray->pincode;
		$clinicid = $firstArray->uuid;
		$email = $firstArray->contact_email;
		$name = $firstArray->name;
		$state = $firstArray->state->name;
		$stateId = $firstArray->state_id;
		$district = $firstArray->district->name;
		$districtID = $firstArray->district_id;
		$country = $firstArray->country->name;
		break;
	}
	// echo "jj: ".$pincode;
	$setPincode = array('pincode' => $pincode);
	foreach($setPincode as $pincodekey => $pincodeVal) {
		// echo "pp: ".$pincodeVal;
		$this->db->select('branch.*');
		$this->db->where('branch.pin_code', $pincodeVal);
		$result = $this->db->get('branch')->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
	}
	// print_r($result);
	$resultData = array('id' => $result['id'], 'branch_name' => $result['name'], 'district_from_db' => $result['district'], 'pin_code_from_db' => $result['pin_code'], 'status' => $result['status'], 'show_to_agent' => $result['show_to_agent']);
	$apiData = array('api_id' => $id, 'pincode' => $pincode, 'name' => $name, 'clinicid' => $clinicid, 'state' => $state, 'state_id' => $stateId, 'district' => $district, 'district_id' => $districtID, 'country' => $country);
	$unionMerge = array_merge($resultData, $apiData);
	// $unionMerge = $resultData + $apiData;
	echo json_encode(array($unionMerge)); //die;

	// echo json_encode(array(array('id' => $id, 'pincode' => $pincode, 'name' => $name, 'clinicid' => $clinicid, 'state' => $state, 'state_id' => $stateId, 'district' => $district, 'district_id' => $districtID, 'country' => $country)));
}


function get_pincode_from_bodyshudhi_2() {
	$curl = curl_init();
	$getPinCode = $_GET['pincode'];
	curl_setopt_array($curl, array(
		CURLOPT_URL => 'https://bodyshudhi.com/admin/API/Clinics/getclinicsbypincode',
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_ENCODING => '',
		CURLOPT_MAXREDIRS => 10,
		CURLOPT_TIMEOUT => 0,
		CURLOPT_FOLLOWLOCATION => true,
		CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		CURLOPT_CUSTOMREQUEST => 'POST',
		CURLOPT_POSTFIELDS => '{"pincode":' . $getPinCode . '}',
		CURLOPT_HTTPHEADER => array(
			'Content-Type: application/json'
		),
	));

	$response = curl_exec($curl);
	curl_close($curl);
	// echo $response;
	$json = json_decode($response);
	$firstArray = null;
	foreach($json as $key=>$val) {
		// $data[$key] = $val;
		$firstArray = $val;
		$id = $firstArray->id;
		$pincode = $firstArray->pincode;
		$clinicid = $firstArray->uuid;
		$email = $firstArray->contact_email;
		$name = $firstArray->name;
		$state = $firstArray->state->name;
		$stateId = $firstArray->state_id;
		$district = $firstArray->district->name;
		$districtID = $firstArray->district_id;
		$country = $firstArray->country->name;
		break;
	}
	// echo "jj: ".$pincode;
	$setPincode = array('pincode' => $pincode);
	$this->db->select('branch.*');
	$this->db->where('branch.pin_code', $pincode);
	$result = $this->db->get('branch')->result_array();
	$db_error = $this->db->error();
	if (!empty($db_error['code'])) {
		echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
		exit;
	}
	// print_r($result);
	$apiData = array('api_id' => $id, 'pincode' => $pincode, 'name' => $name, 'clinicid' => $clinicid, 'state' => $state, 'state_id' => $stateId, 'district' => $district, 'district_id' => $districtID, 'country' => $country);
	$apiData1 = array();
	foreach($result as $pincodekey => $pincodeVal) {
		// echo "pp: ".$pincodeVal;
		// $this->db->select('branch.*');
		// $this->db->where('branch.pin_code', $pincodeVal);
		// $result = $this->db->get('branch')->row_array();
		// $db_error = $this->db->error();
		// if (!empty($db_error['code'])) {
		// 	echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
		// 	exit;
		// }
		// $data[$pincodekey] = $pincodeVal;
		$pincodeVal['api_id'] = $id;
		$pincodeVal['clinicid'] = $clinicid;
		$pincodeVal['pincode'] = $pincode;
		$pincodeVal['api_name'] = $name;
		$pincodeVal['state'] = $state;
		$pincodeVal['state_id'] = $stateId;
		$pincodeVal['api_district'] = $district;
		$pincodeVal['district_id'] = $districtID;
		$pincodeVal['country'] = $country;
		// $pid[$pincodekey] = $pincodeVal['id'];
		// $pname[$pincodekey] = $pincodeVal['name'];
		array_push($apiData1, $pincodeVal);
	}
	// $data = array('pid' => $pid, 'pname' => $pname);
	// print_r($apiData1); die;
	// $resultData = array('id' => $result['id'], 'branch_name' => $result['name'], 'district_from_db' => $result['district'], 'pin_code_from_db' => $result['pin_code'], 'status' => $result['status'], 'show_to_agent' => $result['show_to_agent']);
	// $apiData = array('api_id' => $id, 'pincode' => $pincode, 'name' => $name, 'clinicid' => $clinicid, 'state' => $state, 'state_id' => $stateId, 'district' => $district, 'district_id' => $districtID, 'country' => $country);
	// $unionMerge = array_merge($resultData, $apiData);
	// $unionMerge = $resultData + $apiData;
	echo json_encode($apiData1); //die;

	// echo json_encode(array(array('id' => $id, 'pincode' => $pincode, 'name' => $name, 'clinicid' => $clinicid, 'state' => $state, 'state_id' => $stateId, 'district' => $district, 'district_id' => $districtID, 'country' => $country)));
}


	function edit($patient_id = -1)
	{
		$userGroupID     = $this->session->userdata('group_id');
		$data['patient'] = $this->Video_model->get_prebooking_video_detail($patient_id);

		$view = "team/video/edit";

		if ($userGroupID == 19) {
			$view = "team/video/payment_approve";
		};
		if ($userGroupID == 11) {
			$view = "team/video/doctor_assign";
		};

		$data['_view'] = $view;

		$this->load->view('layouts/team/body', $data);
	}
	/**
	 * update video
	 * @param $id - primary key to get record
	 *
	 */

	function lead()
	{
		$contactNumber    = $this->uri->segment('4');
		$data['leadData'] = $this->Video_model->check_existing_vopd_patient($contactNumber);
		$data['_view']    = 'team/video/lead';
		$data['fees']     = $this->Consultancy_fees_model->get_consultancy_fees();
		$this->load->view('layouts/team/body', $data);
	}

	function update($patient_id = -1)
	{
		$userGroupID = $this->session->userdata('group_id');
		$loginUserID = $this->session->userdata('id');

		if (isset($_POST) && count($_POST)) {


			$payment_id    = html_escape($this->input->post('payment_id'));
			$newPrice      = html_escape($this->input->post('price'));
			$videoId       = html_escape($this->input->post('video_id'));
			$paymentStatus = html_escape($this->input->post('payment_status'));

			$videoDetail = $this->Video_model->get_prebooking_video_detail($patient_id);

			$amtParams 				 = [];
			$fileaLL                 = [];

			if (!empty($_FILES['payment_reciept']['name'])) {
				$history = [
					'user_id'  => $loginUserID,
					'text'     => 'Added payment reciept',
					'video_id' => $videoId,
				];

				$this->Video_model->add_history($history);
				$_FILES['file']['name']      = time() . '-payment_reciept-' . $_FILES['payment_reciept']['name'];
				$_FILES['file']['type']      = $_FILES['payment_reciept']['type'];
				$_FILES['file']['tmp_name']  = $_FILES['payment_reciept']['tmp_name'];
				$_FILES['file']['error']     = $_FILES['payment_reciept']['error'];
				$_FILES['file']['size']      = $_FILES['payment_reciept']['size'];

				if (!in_array($_FILES['file']['type'], $this->validExtension)) {
					$this->session->set_flashdata('error', 'In Valid file type. Valid are PDF, JPEG, PNG');
					redirect('team/vopd/edit/' . $patient_id);
				}

				$config['upload_path']       = "./public/uploads/images/payment_reciept";
				$config['allowed_types']     = "jpg|jpeg|png|pdf";
				$config['max_size']          = 9979480;

				$this->load->library('upload', $config);

				if ($this->upload->do_upload('file')) {
					$upload_data   		      = $this->upload->data();
					$report_image			  = "uploads/images/payment_reciept/" . $upload_data['file_name'];
					$amtParams['receipt_url'] = $report_image;
				}
			}

			if (!empty($_FILES['patient_report']['name'])) {
				$history = [
					'user_id'  => $loginUserID,
					'text'     => 'Added patient reports',
					'video_id' => $videoId,
				];

				$this->Video_model->add_history($history);

				if (!empty($videoDetail['patient_report'])  && ($videoDetail['patient_report'] != 'null')) {
					$fileaLL = json_decode($videoDetail['patient_report']);
				}
				foreach ($_FILES['patient_report']['name'] as $key => $value) {
					$_FILES['file']['name']     = time() . '-payment_reciept-' . $value;
					$_FILES['file']['type']     = $_FILES['patient_report']['type'][$key];
					$_FILES['file']['tmp_name'] = $_FILES['patient_report']['tmp_name'][$key];
					$_FILES['file']['error']    = $_FILES['patient_report']['error'][$key];
					$_FILES['file']['size']     = $_FILES['patient_report']['size'][$key];
					$config['upload_path']      = "./public/uploads/images/payment_reciept";
					$config['allowed_types']    = "jpg|jpeg|png|pdf";
					$config['max_size']         = 20480000;



					$this->load->library('upload', $config);
					if ($this->upload->do_upload('file')) {
						$upload_data              = $this->upload->data();
						$report_image             = "uploads/images/payment_reciept/" . $upload_data['file_name'];
						array_push($fileaLL, $report_image);
					}
				}

				$this->Video_model->update_video_appointment($videoId, ['patient_report' => json_encode($fileaLL)]);
			}

			if(isset($_POST['update_created_date']) && !empty($this->input->post('update_created_date'))) {
				// echo "update created date"; die;
				$updateDate = $this->input->post('update_created_date');
				$this->Video_model->update_video_appointment($videoId, ['created_at' => $updateDate, 'updated_at' => $updateDate]);
			}


			if (!empty($paymentStatus)) {
				$amtParams['status'] = $paymentStatus;
				$history = [
					'user_id'  => $loginUserID,
					'text'     => 'Update Payment status',
					'video_id' => $videoId,
				];

				$this->Video_model->add_history($history);
			}

			if (!empty($amtParams)) {
				$updPytStatus = $this->Video_model->update_video_payment($payment_id, $amtParams);
			}

			$this->session->set_flashdata('success', "Success! Detail updated successfully");
			// redirect('team/vopd/edit/' . $patient_id);
			redirect('team/vopd/index');
		}
	}

	/**
	 * Details video
	 * @param $id - primary key to get record
	 *
	 */
	function detail($registration_id)
	{
		$data['patient'] = $this->Video_model->get_prebooking_video_detail($registration_id);
		$data['remark']     = $this->Video_model->get_prebooking_video_remarks($data['patient']['video_id']);
		$userGroupID     = $this->session->userdata('group_id');
		$view            = "team/video/detail";
		// echo "<PRE>"; print_r($data['patient']);die;
		if ($userGroupID == 10 && $data['patient'] && !$data['patient']['read_by_agent']) {
			$videoId = $data['patient']['video_id'];
			$this->Video_model->update_video_appointment($videoId, ['read_by_agent' => 1]);
		}

		if ($userGroupID == 11) {
			$view = "team/video/doctor_assign";
		};

		$data['_view']       = $view;
		$data['UserGroupID'] = $this->session->userdata('group_id');

		$this->load->view('layouts/team/body', $data);
	}



	/**
	 * Details video
	 * @param $id - primary key to get record
	 *
	 */
	function history($registration_id)
	{

		$data['registration'] = $this->Video_model->get_prebooking_video_detail($registration_id);
		$data['patient']      = $this->Video_model->get_prebooking_video_history($data['registration']['video_id']);
		$view                 = "team/video/history";
		$data['_view']        = $view;

		$this->load->view('layouts/team/body', $data);
	}

	function create_appointment($patient_id = -1)
	{

		if (isset($_POST) && count($_POST) > 0) {
				$baseUrl        = $this->config->item('base_url');
			$patientId    = html_escape($this->input->post('patient_id'));
			$branchId     = html_escape($this->input->post('branch_id'));
			$doctorId     = html_escape($this->input->post('doctor_id'));
			$videoId      = html_escape($this->input->post('video_id'));
			$date_app    = html_escape($this->input->post('date_app'));
			$time_slot   = html_escape($this->input->post('time_slot'));
			$call_status   = html_escape($this->input->post('call_status'));
			$getVideoDetail = $this->Video_model->get_prebooking_video_detail($this->input->post('patient_id'));
			$loginUserID = $this->session->userdata('id');
			// print('<pre>');
			// print_r($getVideoDetail);
			// print('</pre>');
			if(!empty($_POST['call_status'])) {
				// echo "call sts: ".$call_status; die;
				// $patientArray['call_status'] = $call_status;
				$callStatusParams = [
					'call_status' => $call_status
				];
				// echo $videoId."<br>";
				// print('<pre>');
				// print_r($callStatusParams);
				// print('</pre>'); die;
				$this->Video_model->update_video_appointment($videoId, $callStatusParams);
				$history = [
					'user_id'  => $loginUserID,
					'text'     => $call_status,
					'video_id' => $videoId,
				];
				$this->Video_model->add_history($history);
				$responseMessage = "Call Status Updated successfully";
			} else if (!empty($patientId) && !empty($videoId)) {

				$registrationArray = [];
				$patientArray      = [];
				$amtParams         = [];
				$loginUserID = $this->session->userdata('id');

				$history = [
					'user_id'  => $loginUserID,
					'text'     => 'Doctor Assigned',
					'video_id' => $videoId,
				];

				$this->Video_model->add_history($history);

				if ($branchId) {
					$patientArray['branch_id']      = $branchId;
					$registrationArray['branch_id'] = $branchId;
				}

				if ($branchId && $doctorId) {
					$patientArray['doctor_id']      = $doctorId;
					$registrationArray['doctor_id'] = $doctorId;
					$patientArray['video_status']   = 'assigned';
				}

				if ($date_app && $time_slot) {
					$patientArray['date_app']  = $date_app;
					$patientArray['time_slot']  = $time_slot;

				    $videoDetail = $this->Video_model->get_vdc_patient_prebooking_details($videoId);
				    // print('<pre>'); print_r($videoDetail); print('</pre>'); die;
				    if(empty($videoDetail['meeting_id'])){
				     $videoData   = ['room_id' => $patientId];
                     $meeting     = $this->videosdklib->create_meeting($videoData);
		             $meeting     = json_decode($meeting);
		             $meetingData = ['meeting_id' => $meeting->id, 'meeting_data' => json_encode($meeting)];
		             $videoUpdate = $this->Video_model->update_video_appointment($videoId, $meetingData);
		             $meeting_id = $meeting->id;
				  	 $meetingLink = $meeting_id ? $baseUrl . '/meeting/meet?meeting_id=' . $meeting_id : '';
			         $shortLink   = $this->shorturl->generateShortUrl($meetingLink);
			         $vopdLink   = $shortLink ? $shortLink : '';
				     // $patientArray['patient_url'] = $vopdLink;

						 $new_time = DateTime::createFromFormat('h:i A', $time_slot);
						 $time_24 = $new_time->format('H:i:s');
						 // echo $time_24;
						 $dateTime = $date_app." ".$time_24;
						 $date = date('Y-m-d H:i');
						 //echo $date;
						 $firstDate = new \DateTime($date);
						 $firstDate->format('h:i A');
						 $secondDate = new \DateTime($dateTime);
						 $secondDate->format('h:i A');
						 // echo $firstDate->format('h:i A'); //" second: ".$secondDate."<br>";

						 $diff = $firstDate->diff($secondDate);
						 $diffHours = $diff->h;

						 // diff in hours (don't worry about different years, it's taken into account)
						 $diffInHours = $diffHours + ($diff->days * 24);

		         	$configArr = $this->Configuration_model->get_configuration();
				    if($configArr['sms'] == 'on') {
							if($diffInHours >= 2) {

								$doctorName = $getVideoDetail['doctor_name'];
								$enqueryNo=7528975281;
								$message="Your booking for the VOPD with Dr $doctorName is confirmed at $time_slot You'll get your booking link 1 hours before the appointment time. For any query call us $enqueryNo. Thanks Team Hiims";
								$mobile = $getVideoDetail['contact_number'];
								$tempId=1007022424244502509;
								$sender = 'HIIMSH';
								$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);

								$smsParams = [
									'title' => 'VOPD Schedule',
									'user_id' => $loginUserID,
									'text' => $message,
									'video_id' => $videoId,
									'pre_registration_id' => $patientId,
								];

								$this->Video_model->add_sms_history($smsParams);
							} else {
								$patientName=$getVideoDetail['patient'];
								$message = 'Hi '.$patientName.', You can start your online video consultation by clicking this link ' . $shortLink . ' at ' . $time_slot . '  . Team Shuddhi';
								$mobile  = $getVideoDetail['contact_number'];
								$tempId  = 1007454622353904192;
								$sender  = 'SHUDHI';
								$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);

								$smsParams = [
									'title' => 'VOPD Schedule',
									'user_id' => $loginUserID,
									'text' => $message,
									'video_id' => $videoId,
									'pre_registration_id' => $patientId,
								];

								$this->Video_model->add_sms_history($smsParams);
							}
				       // $patientName=$videoDetail['patient'];
						   // $message = 'Hi '.$patientName.', You can start your online video consultation by clicking this link ' . $vopdLink . ' at ' . $time_slot . ' . Team Shuddhi';
						   // $mobile = $videoDetail['contact_number'];
						   // $tempId = 1007454622353904192;
				       // $sender = 'SHUDHI';
					   // $this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
				     }
				   }

				}

				if (!empty($_FILES['diet_chart']['name'])) {
					$_FILES['file']['name']     = time() . '-diet_chart-' . $_FILES['diet_chart']['name'];
					$_FILES['file']['type']     = $_FILES['diet_chart']['type'];
					$_FILES['file']['tmp_name'] = $_FILES['diet_chart']['tmp_name'];
					$_FILES['file']['error']    = $_FILES['diet_chart']['error'];
					$_FILES['file']['size']     = $_FILES['diet_chart']['size'];
					$config['upload_path']      = "./public/uploads/images";
					$config['allowed_types']    = "jpg|jpeg|png|pdf";
					$config['max_size']         = 20480000;

					if (!in_array($_FILES['file']['type'], $this->validExtension)) {
						$this->session->set_flashdata('error', 'In Valid file type. Valid are PDF, JPEG, PNG');
						redirect('team/vopd/edit/' . $patient_id);
					}

					$this->load->library('upload', $config);
					if ($this->upload->do_upload('file')) {
						$upload_data                 = $this->upload->data();
						$report_image                = "uploads/images/" . $upload_data['file_name'];
						$patientArray['diet_chart']  = $report_image;
					}
				}

				if (!empty($_FILES['patient_report']['name'])) {
					$_FILES['file']['name']     = time() . '-patient_report-' . $_FILES['patient_report']['name'];
					$_FILES['file']['type']     = $_FILES['patient_report']['type'];
					$_FILES['file']['tmp_name'] = $_FILES['patient_report']['tmp_name'];
					$_FILES['file']['error']    = $_FILES['patient_report']['error'];
					$_FILES['file']['size']     = $_FILES['patient_report']['size'];
					$config['upload_path']      = "./public/uploads/images";
					$config['allowed_types']    = "jpg|jpeg|png|pdf";
					$config['max_size']         = 20480000;

					if (!in_array($_FILES['file']['type'], $this->validExtension)) {
						$this->session->set_flashdata('error', 'In Valid file type. Valid are PDF, JPEG, PNG');
						redirect('team/vopd/edit/' . $patient_id);
					}

					$this->load->library('upload', $config);
					if ($this->upload->do_upload('file')) {
						$upload_data                  = $this->upload->data();
						$report_image                 = "uploads/images/" . $upload_data['file_name'];
						$patientArray['patient_report']  = $report_image;
					}
				}

				$this->Video_model->update_register_appointment($patientId, $registrationArray);
				$this->Video_model->update_video_appointment($videoId, $patientArray);
			}
			$this->session->set_flashdata('success', "Doctor Assigned successfully");
			redirect('team/vopd/index');
			// redirect('team/vopd/edit/' . $patient_id);
			// redirect('team/vopd/approve_payment/' . $patient_id);
		} else {
			redirect('team/vopd/edit/' . $patient_id);
		}
	}

	function approve_payment($patient_id = -1)
	{
		if (isset($_POST) && count($_POST) > 0) {
			$uhid          = html_escape($this->input->post('uhid'));
			$videoId       = html_escape($this->input->post('video_id'));
			$payment_id    = html_escape($this->input->post('payment_id'));
			$paymentStatus = html_escape($this->input->post('payment_status'));
			$transactionId = html_escape($this->input->post('transaction_id'));
			$paymentUrl    = html_escape($this->input->post('payment_url'));
			$remark 	   = html_escape($this->input->post('remark'));
			$newPrice 	   = html_escape($this->input->post('price'));
			$paymentMethod = html_escape($this->input->post('payment_method'));
			$contactNumber = html_escape($this->input->post('contact_number'));
			$patientUrl = html_escape($this->input->post('patient_url'));
			$loginUserID = $this->session->userdata('id');
			$getPatientID = html_escape($this->input->post('patient_id'));

			$history = [
				'user_id'  => $loginUserID,
				'text'     => 'Payment Approved',
				'video_id' => $videoId,
			];
			$this->Video_model->add_history($history);

			$remarkHistory = [
				'user_id'  => $loginUserID,
				'text'     => html_escape($this->input->post('remark')),
				'video_id' => $videoId,
			];
			$this->Video_model->add_remarks_history($remarkHistory);

			if (!empty($paymentStatus)) {
				$amtParams = [
					'status' 		 => $paymentStatus,
					'remark'		 => $remark,
					'payment_url'    => $paymentUrl,
					'transaction_id' => $transactionId,
					'payment_method' => $paymentMethod,
				];

				if (!empty($newPrice)) {
					$amtParams['Price'] = $newPrice;
				}

				if (!empty($_FILES['payment_reciept']['name'])) {
					$_FILES['file']['name']     = time() . '-payment_reciept-' . $_FILES['payment_reciept']['name'];
					$_FILES['file']['type']     = $_FILES['payment_reciept']['type'];
					$_FILES['file']['tmp_name'] = $_FILES['payment_reciept']['tmp_name'];
					$_FILES['file']['error']    = $_FILES['payment_reciept']['error'];
					$_FILES['file']['size']     = $_FILES['payment_reciept']['size'];

					$config['upload_path']      = "./public/uploads/images/payment_reciept";
					$config['allowed_types']    = "jpg|jpeg|png|pdf";
					$config['max_size']         = 2048;

					if (!in_array($_FILES['file']['type'], $this->validExtension)) {
						$this->session->set_flashdata('error', 'In Valid file type. Valid are PDF, JPEG, PNG');
						redirect('team/vopd/edit/' . $patient_id);
					}

					$this->load->library('upload', $config);
					if ($this->upload->do_upload('file')) {
						$upload_data              = $this->upload->data();
						$report_image             = "uploads/images/payment_reciept/" . $upload_data['file_name'];
						$amtParams['receipt_url'] = $report_image;
					}
				}

				$this->Video_model->update_video_appointment($videoId, ['video_status' => 'inprogress']);
				$updateVideoPayment = $this->Video_model->update_video_payment($payment_id, $amtParams);
				if($updateVideoPayment) {
					$configArr = $this->Configuration_model->get_configuration();
					if ($configArr['sms'] == 'on') {
						$message="Thanks for the Payment for VOPD, Now you can upload your existing reports and schedule VOPD with HiiMS Expert through the link $patientUrl .";
						$mobile =$contactNumber;
						$tempId=1007586310196186833;
						$sender = 'HIIMSH';
						$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);

						$smsParams = [
							'title' => 'Payment Confirmation',
							'user_id' => $loginUserID,
							'text' => $message,
							'video_id' => $videoId,
							'pre_registration_id' => $getPatientID,
						];

						$this->Video_model->add_sms_history($smsParams);
					}
				}
			}
			$this->session->set_flashdata('success', "Success! Patient Payment updated  successfully");
			redirect('team/vopd/detail/' . $patient_id);
		} else {
			redirect('team/vopd/edit/' . $patient_id);
		}
	}

	function send_payment_link($payment_id = -1)
	{
		$paymentDetail = $this->Video_model->get_video_payment_byid($payment_id);

		if ($paymentDetail) {
			$DateNow       = date("Y-m-d H:i:s");
			$patientDetail = $this->Video_model->get_vdc_patient_prebooking_details($paymentDetail['video_id']);
			// print('<pre>');
			// print_r($patientDetail);
			// print('</pre>');
			// die;
			$loginUserID = $this->session->userdata('id');
			$history = [
				'user_id'  => $loginUserID,
				'text'     => 'Again Payment Link Send',
				'video_id' => $paymentDetail['video_id'],
			];
			$this->Video_model->add_history($history);
			if ($DateNow < $paymentDetail['expire_date']) {

				$configArr = $this->Configuration_model->get_configuration();
				$shortLink = $paymentDetail['payment_url'];
				$udih      = $paymentDetail['uhid'];
				$url = $patientDetail['patient_url'];
				if ($configArr['sms'] == 'on' && $patientDetail) {
					// $currency = 'INR';
					// $totalAmount = $paymentDetail['price'];
					// $message = 'Hi, Jeena Sikho has requested payment of ' . $currency . ' ' . $totalAmount . ' for Order #' . $paymentDetail['video_id'] . ' Please complete your payment using ' . $shortLink;
					// $mobile = $patientDetail['contact_number'];
					// $tempId = 1007505728327069837;
					// $sender = 'SPATHY';
					// $this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);

					$setDate = date("Y-m-d"); //echo $setDate; die;
					$message="Your Video Consultation is booked with us at $setDate. Please confirm your address to click on the link $url. Thanks Team Hiims";
					$mobile = $patientDetail['contact_number'];
					$tempId=1007608928999689381;
					$sender = 'HIIMSH';
					$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);

					$smsParams = [
						'title' => 'Send Payment Link',
						'user_id' => $loginUserID,
						'text' => $message,
						'video_id' => $paymentDetail['video_id'],
						'pre_registration_id' => $patient_id,
					];

					$this->Video_model->add_sms_history($smsParams);

					$this->session->set_flashdata('success', "Success! Payment link sent to $mobile successfully");
				}
			} else {
				$this->session->set_flashdata('error', 'Error! Please check Payment Expire Date');
			}
			redirect('team/vopd/detail/' . $patientDetail['patient_id']);
		}
	}

	function create_meeting($appointmentId = null)
	{
		$request        = $_GET;
		if (!$appointmentId) {
			$appointmentId  = $request['video_id'];
		}
		$videoDetail = $this->Video_model->get_prebooking_video_detail($appointmentId);
		$videoId     = $videoDetail['video_id'];
		$videoData   = ['room_id' => $videoDetail['uhid']];
		$loginUserID = $this->session->userdata('id');

		$history = [
			'user_id'  => $loginUserID,
			'text'     => 'Meeting Link Created',
			'video_id' => $videoId,
		];
		$this->Video_model->add_history($history);
		$meeting     = $this->videosdklib->create_meeting($videoData);
		$meeting     = json_decode($meeting);
		$meetingData = ['meeting_id' => $meeting->id, 'meeting_data' => json_encode($meeting)];
		$videoDetail = $this->Video_model->update_video_appointment($videoId, $meetingData);
		// redirect('team/vopd/detail/' . $appointmentId);
		return true;
	}

	function delete_video_link()
	{
		$request        = $_GET;
		$appointmentId  = $request['video_id'];
		$videoDetail    = $this->Video_model->get_prebooking_video_detail($appointmentId);
		$loginUserID = $this->session->userdata('id');
		$history = [
			'user_id'  => $loginUserID,
			'text'     => 'Meeting Link Deleted',
			'video_id' => $appointmentId,
		];
		$this->Video_model->add_history($history);
		$videoId        = $videoDetail['video_id'];
		$videoData      = ['room_id' => $videoDetail['uhid']];

		$meeting     = $this->videosdklib->deactivate_meeting($videoData);
		$meeting     = json_decode($meeting);
		$meetingData = ['meeting_id' => '', 'meeting_data' => json_encode($meeting)];
		$videoDetail = $this->Video_model->update_video_appointment($videoId, $meetingData);
		redirect('team/vopd/detail/' . $appointmentId);
	}

	function send_video_link_to_customer()
	{
		$request        = $_GET;
		$appointmentId  = $request['video_id'];
		$videoDetail    = $this->Video_model->get_prebooking_video_detail($appointmentId);
		$baseUrl        = $this->config->item('base_url');

		if ($videoDetail) {
			$loginUserID = $this->session->userdata('id');
			$history = [
				'user_id'  => $loginUserID,
				'text'     => 'Send Video Link To Customer',
				'video_id' => $appointmentId,
			];
			$this->Video_model->add_history($history);
			$DateNow       = date("Y-m-d H:i:s");
			$configArr = $this->Configuration_model->get_configuration();
			$meetingLink = $videoDetail['meeting_id'] ? $baseUrl . '/meeting/meet?meeting_id=' . $videoDetail['meeting_id'] : '';

			$shortLink   = $this->shorturl->generateShortUrl($meetingLink);
			$shortLink   = $shortLink ? $shortLink : '';
			$udih        = $videoDetail['uhid'];

			if ($configArr['sms'] == 'on') {
				// $message = 'Hi ' . $consultation->name . ', You can start your online video consultation by clicking this link ' . $shorturl . ' at ' . $preferTime[0] . '  . Team Shuddhi';
				$message = 'Hi ' . $videoDetail['patient'] . ', You can start your online video consultation by clicking this link ' . $shortLink . ' at ' . $videoDetail['time_slot'] . '  . Team Shuddhi';
				$mobile  = $videoDetail['contact_number'];
				$tempId  = 1007454622353904192;
				$sender  = 'SHUDHI';
				$test = $this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
				$this->session->set_flashdata('success', "Success! Video link sent to $mobile successfully");
			}
			redirect('team/vopd/detail/' . $appointmentId);
		}
	}
	/**
	 * video Page for this controller.
	 *@param $start - Starting of Prebooking video table's index to get query
	 *
	 */
	function video()
	{
		$request = $_GET;
		$data['prebooking'] = $this->Video_model->get_agent_prebooking_video($request);
		$data['_view'] = 'team/video/index';
		$this->load->view('layouts/team/body', $data);
	}

	/**
	 * Details video
	 * @param $id - primary key to get record
	 *
	 */
	function video_detail($id)
	{
		$data['patient'] = $this->Video_model->get_prebooking_video_detail($id);
		$data['_view'] = 'team/video/detail';
		$data['UserGroupID'] = $this->session->userdata('group_id');
		$this->load->view('layouts/team/body', $data);
	}

	function video_edit($patient_id = -1)
	{
		$userGroupID = $this->session->userdata('group_id');

		if (isset($_POST) && count($_POST) > 0) {

			$uhid 			= html_escape($this->input->post('uhid'));
			$contact_number = html_escape($this->input->post('contact_number'));
			$payment_id 	= html_escape($this->input->post('payment_id'));
			$payment_url    = html_escape($this->input->post('payment_url'));
			$package_id 	= html_escape($this->input->post('package_id'));
			$newPrice       = html_escape($this->input->post('price'));

			$pkgParams = [
				'start_date' => html_escape($this->input->post('start_date')),
				'end_date'   => html_escape($this->input->post('end_date')),
			];

			$diff 		             = strtotime($pkgParams['end_date']) - strtotime($pkgParams['start_date']);
			$totalDays               = abs(round($diff / 86400) + 1);
			$pkgParams['total_days'] = $totalDays;
			$updStatus               = $this->Package_model->update_patient_package($package_id, $pkgParams);
			$paymentDetail           = $this->Video_model->get_video_payment_byid($payment_id);


			if (!empty($newPrice) && $paymentDetail['Price'] != $newPrice) {
				$amtParams = [
					'price'       => $newPrice,
					'expire_date' => date("Y-m-d H:i:s", strtotime('+24 hours')),
				];

				$paymentStatus = html_escape($this->input->post('payment_status'));

				if (!empty($paymentStatus)) {
					$amtParams['status'] = $paymentStatus;
				}

				if (!empty($_FILES['payment_reciept']['name'])) {
					$_FILES['file']['name']      = time() . '-payment_reciept-' . $_FILES['payment_reciept']['name'];
					$_FILES['file']['type']      = $_FILES['payment_reciept']['type'];
					$_FILES['file']['tmp_name']  = $_FILES['payment_reciept']['tmp_name'];
					$_FILES['file']['error']     = $_FILES['payment_reciept']['error'];
					$_FILES['file']['size']      = $_FILES['payment_reciept']['size'];

					$config['upload_path']       = "./public/uploads/images/payment_reciept";
					$config['allowed_types']     = "jpg|jpeg|png|pdf";
					$config['max_size']          = 2048;

					$this->load->library('upload', $config);
					if ($this->upload->do_upload('file')) {
						$upload_data   		      = $this->upload->data();
						$report_image			  = "uploads/images/payment_reciept/" . $upload_data['file_name'];
						$amtParams['receipt_url'] = $report_image;
					}
				}

				$updPytStatus = $this->Video_model->update_video_payment($payment_id, $amtParams);

				if ($updPytStatus) {
					$configArr = $this->Configuration_model->get_configuration();
					$shortLink = $paymentDetail['payment_url'];
					$udih      = $paymentDetail['uhid'];

					if ($configArr['sms'] == 'on') {
						$currency    = 'INR';
						$totalAmount = html_escape($this->input->post('price'));
						$message     = 'Hi, Jeena Sikho has requested payment of ' . $currency . ' ' . $totalAmount . ' for Order #' . $updPytStatus['video_id'] . ' Please complete your payment using ' . $shortLink;
						$mobile      = $contact_number;
						$tempId      = 1007505728327069837;
						$sender      = 'SPATHY';
						$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
						$this->session->set_flashdata('success', "Success! Payment link sent to $mobile successfully");
					}
				}
				$this->session->set_flashdata('success', "Success! Detail updated successfully");

				redirect('team/vopd/edit/' . $patient_id);
			}
		} else {
			$data['patient'] = $this->Video_model->get_prebooking_video_detail($patient_id);

			$view = "team/video/edit";

			if ($userGroupID == 19) {
				$view = "team/video/payment_approve";
			};
			if ($userGroupID == 11) {
				$view = "team/video/doctor_assign";
			};
			$data['_view'] = $view;
			$this->load->view('layouts/team/body', $data);
		}
	}

	function video_payment_approve($patient_id = -1)
	{
		if (isset($_POST) && count($_POST) > 0) {
			$uhid          = html_escape($this->input->post('uhid'));
			$payment_id    = html_escape($this->input->post('payment_id'));
			$paymentStatus = html_escape($this->input->post('payment_status'));
			$transactionId = html_escape($this->input->post('transaction_id'));
			$paymentUrl    = html_escape($this->input->post('payment_url'));
			$remark 	   = html_escape($this->input->post('remark'));
			$newPrice 	   = html_escape($this->input->post('price'));

			// if ($updStatus) {

			if (!empty($paymentStatus)) {
				$amtParams = [
					'status' 		 => $paymentStatus,
					'remark'		 => $remark,
					'price'		     => $newPrice,
					'payment_url'    => $paymentUrl,
					'transaction_id' => $transactionId,
				];
				if (!empty($newPrice)) {
					$amtParams['price'] = $newPrice;
				}

				if (!empty($_FILES['payment_reciept']['name'])) {
					$_FILES['file']['name']     = time() . '-payment_reciept-' . $_FILES['payment_reciept']['name'];
					$_FILES['file']['type']     = $_FILES['payment_reciept']['type'];
					$_FILES['file']['tmp_name'] = $_FILES['payment_reciept']['tmp_name'];
					$_FILES['file']['error']     = $_FILES['payment_reciept']['error'];
					$_FILES['file']['size']     = $_FILES['payment_reciept']['size'];

					$config['upload_path']          = "./public/uploads/images/payment_reciept";
					$config['allowed_types']        = "jpg|jpeg|png|pdf";
					$config['max_size']             = 2048;

					$this->load->library('upload', $config);
					if ($this->upload->do_upload('file')) {
						$upload_data = $this->upload->data();
						$report_image = "uploads/images/payment_reciept/" . $upload_data['file_name'];
						$amtParams['receipt_url'] = $report_image;
					}
				}

				$this->Video_model->update_video_payment($payment_id, $amtParams);
			}
			$this->session->set_flashdata('success', "Success! Patient Payment updated  successfully");
			redirect('team/vopd/approve_payment/' . $patient_id);
			// }
		} else {
			redirect('team/vopd/edit/' . $patient_id);
		}
	}

	function video_appointment_create($patient_id = -1)
	{

		if (isset($_POST) && count($_POST) > 0) {
			$uhid         = html_escape($this->input->post('uhid'));
			$patientId    = html_escape($this->input->post('patient_id'));
			$branchId     = html_escape($this->input->post('branch_id'));
			$doctorId     = html_escape($this->input->post('doctor_id'));
			$videoId      = html_escape($this->input->post('video_id'));
			// $paymentUrl    = html_escape($this->input->post('payment_url'));
			$remark 	   = html_escape($this->input->post('remark'));
			$date_app     =  html_escape($this->input->post('date_app'));
			$time_slot     =  html_escape($this->input->post('time_slot'));

			// $newPrice 	   = html_escape($this->input->post('price'));

			// if ($updStatus) {

			if (!empty($branchId) && !empty($doctorId)) {
				$loginUserID = $this->session->userdata('id');
				$history = [
					'user_id' => $loginUserID,
					'text' => 'Video Appoinment Created',
					'video_id' => $videoId,
				];
				$this->Video_model->add_history($history);
				$patientArray = [
					'doctor_id'     => $doctorId,
					'branch_id'     => $branchId,
					'remark'        => $remark,
					'date_app'        => $date_app,
					'time_slot'        => $time_slot,
				];
				$registrationArray = [
					'doctor_id'     => $doctorId,
					'branch_id'     => $branchId,
					'remark'        => $remark,
				];


				if (!empty($_FILES['payment_reciept']['name'])) {
					$_FILES['file']['name']     = time() . '-payment_reciept-' . $_FILES['payment_reciept']['name'];
					$_FILES['file']['type']     = $_FILES['payment_reciept']['type'];
					$_FILES['file']['tmp_name'] = $_FILES['payment_reciept']['tmp_name'];
					$_FILES['file']['error']     = $_FILES['payment_reciept']['error'];
					$_FILES['file']['size']     = $_FILES['payment_reciept']['size'];

					$config['upload_path']          = "./public/uploads/images/payment_reciept";
					$config['allowed_types']        = "jpg|jpeg|png|pdf";
					$config['max_size']             = 2048;

					$this->load->library('upload', $config);
					if ($this->upload->do_upload('file')) {
						$upload_data = $this->upload->data();
						$report_image = "uploads/images/payment_reciept/" . $upload_data['file_name'];
						$amtParams['receipt_url'] = $report_image;
					}
				}
				// echo "<pre>"; print_r([$videoId, $patient_id,$patientArray]);die;

				$this->Video_model->update_register_appointment($patientId, $registrationArray);
				$this->Video_model->update_video_appointment($videoId, $patientArray);
			}
			$this->session->set_flashdata('success', "Success! Patient Detail updated  successfully");
			redirect('team/vopd/approve_payment/' . $patient_id);
			// }
		} else {
			redirect('team/vopd/edit/' . $patient_id);
		}
	}


	function edit_patient_detail($id) {
		$data['prebooking'] = $this->Video_model->get_single_pre_register_patient_data($id);
		$data['_view']      = 'team/video/edit_patient_details';
		$this->load->view('layouts/team/body', $data);
	}

	function update_patient_detail() {
		// print_r($_POST);
		if (isset($_POST) && count($_POST) > 0) {
			$getPatientId = html_escape($this->input->post('patient_id'));
			$branchId=$this->session->userdata('login_branch');
			$whatsAppNu = html_escape($this->input->post('whatsapp_no'));
			if ($this->input->post('same_as_contact')) {
				$whatsAppNu = html_escape($this->input->post('contact_number'));
			}
			$params = array(
				'branch_id' => $branchId,
				'prefix' => html_escape($this->input->post('prefix')),
				'patient' => html_escape($this->input->post('patient')),
				'doctor_id' => html_escape($this->input->post('doctor_id')) ?? 0,
				// 'parent_name' => html_escape($this->input->post('parent_name')),
				'gender' => html_escape($this->input->post('gender')),
				'age' => html_escape($this->input->post('patient_age')),
				'contact_number' => html_escape($this->input->post('contact_number')),
				'whatsapp_no'       => $whatsAppNu,
				'alternate_number' => html_escape($this->input->post('alternate_number')),
				'email_address' => html_escape($this->input->post('email_address')),
				'pin_code' => html_escape($this->input->post('pin_code')),
				'address' => html_escape($this->input->post('address')),
				'area_id' => html_escape($this->input->post('area')),
				'tehsil' => html_escape($this->input->post('tehsil')),
				'city' => html_escape($this->input->post('city')),
				'state' => html_escape($this->input->post('state')),
				'country' => html_escape($this->input->post('country')),
				'marital_status' => html_escape($this->input->post('marital_status')),
				'addiction' => serialize($this->input->post('addiction')),
				// 'patient_type' => html_escape($this->input->post('patient_type')),
				// 'patient_sub_type' => html_escape($this->input->post('patient_sub_type')),
				// 'benificiary_id' => html_escape($this->input->post('benificiary_id')),
				// 'insurance_company' => html_escape($this->input->post('insurance_company')),
				// 'ayush_covered' => html_escape($this->input->post('ayush_covered')),
				'added_by'	=> $loginUserID,
				'blood_group' => html_escape($this->input->post('blood_group')),
				'allergies' => html_escape($this->input->post('allergies')),
				'surgeries' => html_escape($this->input->post('surgeries')),
				'diet_type' => html_escape($this->input->post('diet_type')),
				'height' => html_escape($this->input->post('height')),
				'weight' => html_escape($this->input->post('weight')),
				'symptoms' => html_escape($this->input->post('symptoms')),
				'problems' => html_escape($this->input->post('problems')),
				'landmark' => html_escape($this->input->post('landmark')),
				'referral' => html_escape($this->input->post('referral')),
				'diagnosis' => html_escape($this->input->post('patient_diagnosis')),
				// 'appointment_date' => $getAppointmentDate,
				// 'appointment_time' => $getAppointmentTime,
				'remark' => html_escape($this->input->post('remark')),
				// 'reffer_to_opd_type' => html_escape($this->input->post('reffer_to_opd_type')),
			);
			$success = '';
			// $params['lead_type'] = html_escape($this->input->post('lead_type'));
			if ($this->input->post('referral') == 'yes') {

				$params['doctor_id'] = html_escape($this->input->post('referral_doctor_id'));
				$params['referral_name'] = html_escape($this->input->post('referral_name'));
				$params['referral_mobile'] = html_escape($this->input->post('referral_mobile'));
				$params['source'] = html_escape($this->input->post('source'));

				$source_selected1 = html_escape($this->input->post('source_selected1'));
				$source_selected2 = html_escape($this->input->post('source_selected2'));
				$source_selected3 = html_escape($this->input->post('source_selected3'));
				if (!empty($source_selected1)) {
					$params['source_selected'] = $source_selected1;
				} elseif (!empty($source_selected2)) {
					$params['source_selected'] = $source_selected2;
				} elseif (!empty($source_selected3)) {
					$params['source_selected'] = $source_selected3;
				}
			}
			$areaName = $this->Registration_model->get_area_name_by_id($params['area_id']);
			if ($areaName) {
				$params['area'] = $areaName;
			}

			$registration_id = $this->Video_model->update_pre_registration($getPatientId ,$params);
			if($registration_id) {
				$this->session->set_flashdata('success', "Success! Patient Detail updated successfully");
				redirect('team/vopd/edit_patient_detail/' . $getPatientId);
			}

		}
	}


	public function reschedule($patient_id = -1)
	{
		$data['patient'] = $this->Video_model->get_prebooking_video_detail($patient_id);
		// print_r($data); die;
		$view            = "team/video/reschedule";
		$data['_view']   = $view;
		$this->load->view('layouts/team/body', $data);
	}


	function reschedule_appointment($patient_id = -1)
	{
		$loginUserID = $this->session->userdata('id');
		$UserGroupID = $this->session->userdata('group_id');
		$videoId     = $this->input->post('patient');
		$date_app    = html_escape($this->input->post('date_app'));
		$time_slot   = html_escape($this->input->post('time_slot'));
		$remark      = html_escape($this->input->post('remark'));
		$contactNumber      = html_escape($this->input->post('contact_number'));
		$patientUrl      = html_escape($this->input->post('patient_url'));
		$videoDetail = $this->Video_model->get_prebooking_video_detail($this->input->post('patient_id'));
		// print('<pre>');
		// print_r($videoDetail);
		// print('</pre>'); die;
		$video_status =  $this->input->post('video_status');
		$vopdParams = [];
		$fileaLL    = [];
		$filedITEaLL    = [];

		if ($date_app && $time_slot) {
			$vopdParams['date_app']  = $date_app;
			$vopdParams['time_slot']  = $time_slot;

			if ($videoDetail['doctor_reschdule']  <= 3 && ($videoDetail['time_slot']  != $time_slot ||  $videoDetail['date_app']  != $date_app)) {

				$vopdParams['doctor_reschdule']  = $videoDetail['doctor_reschdule'] + 1;
				// $metting_id = $this->create_meeting($patient_id);
				$metting_id = $videoDetail['meeting_id'];
				if ($metting_id) {

					$history = [
						'user_id'  => 0,
						'text'     => 'Reschedule Video by Team Manager',
						'video_id' => $videoId,
					];
					$this->Video_model->add_history($history);
					$configArr = $this->Configuration_model->get_configuration();
					$meetingLink = $metting_id ? 'https://admin.hiims.in/meeting/meet?meeting_id=' . $metting_id : '';
					//
					$shortLink   = $this->shorturl->generateShortUrl($meetingLink);
					// $shortLink   = $videoDetail['patient_url'];
					$shortLink   = $shortLink ? $shortLink : '';
					// $udih        = $videoDetail['uhid'];
					if ($configArr['sms'] == 'on') {
						// if($videoDetail['doctor_reschdule'] >= 1 || $videoDetail['doctor_reschdule'] >= 2 || $videoDetail['doctor_reschdule'] == 3) {
							$message="We regret to inform you that your VOPD appointment has been rescheduled due to unforeseen circumstances. so please start your online VOPD by clicking this link $shortLink with updated time $date_app at $time_slot.  Thanks Team Hiims";
							$mobile = $contactNumber;
							$tempId=1007018477652734781;
							$sender = 'HIIMSH';
							$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
							$this->session->set_flashdata('success', "Success! SMS Sent on ".$contactNumber." successfully");
						// }
						// $doctorName = $videoDetail['doctor_name'];
						// $enqueryNo=7528975281;
						// $message="Your booking for the VOPD with Dr $doctorName is confirmed at $time_slot You'll get your booking link 1 hours before the appointment time. For any query call us $enqueryNo. Thanks Team Hiims";
						// $mobile = $videoDetail['contact_number'];
						// $tempId=1007022424244502509;
						// $sender = 'HIIMSH';
						// $this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
					}
				}

				if ($date_app && $time_slot) {
					$history = [
						'user_id'  => $loginUserID,
						'text'     => 'Rescheduled apointment date and time assinged to vopd',
						'video_id' => $this->input->post('patient'),
					];

					$this->Video_model->add_history($history);
					// if($videoDetail['doctor_reschdule'] >= 1 || $videoDetail['doctor_reschdule'] >= 2 || $videoDetail['doctor_reschdule'] == 3) {
					// 	$message="We regret to inform you that your VOPD appointment has been rescheduled due to unforeseen circumstances. so please start your online VOPD by clicking this link $patientUrl with updated time $date_app at $time_slot.  Thanks Team Hiims";
					// 	$mobile = $contactNumber;
					// 	$tempId=1007018477652734781;
					// 	$sender = 'HIIMSH';
					// 	$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
					// }
					// $datetime  = $date_app . ' ' . $time_slot;
					//
					// $message = "Hi " . $videoDetail['patient'] . "! Your booking for the video consultation with " . $videoDetail['doctor_name'] . " is confirmed at " . $datetime . ". You'll get your booking link 2-4 hours before the appointment time. For any query call us 7528975281. Team Shuddhi";
					// $tempId = 1007383349963080708;
					// $sender = 'SHUDHI';
					// $this->sendsmslib->sendSmsHiims($videoDetail['contact_no'], $message, $tempId, $sender);
				}
			}
		}
		if ($video_status) {
			$vopdParams['video_status']  = $video_status;
		}



		if ($remark) {
			$vopdParams['doctor_remark']  = $remark;
		}

		// echo "<PRE>"; print_r($videoDetail);die;
		if (count($vopdParams)) {
			$this->Video_model->update_video_appointment($videoId, $vopdParams);
		}


		if (!empty($remark)) {
			$remarkHistory = [
				'user_id'  => $loginUserID,
				'text'     => $remark,
				'video_id' => $this->input->post('patient'),
			];
			$this->Video_model->add_remarks_history($remarkHistory);
		}

		// $this->session->set_flashdata('success', "Success! VOPD reschedule successfully");
		// redirect('doctor/vopd/edit/' . $patient_id);
		redirect('team/vopd/index');
	}


	function add_member($id) {
		$data['id'] = $id;
		$data['_view'] = 'team/video/add_member';
		$this->load->view('layouts/team/body',$data);
	}


	/**
	 * save add member the booking detail for vopd for this controller.
	 *
	 */
	function save_add_member()
	{
		$loginUserID = $this->session->userdata('id');
		$UserGroupID = $this->session->userdata('group_id');
		// echo html_escape($this->input->post('followup_checked')); die;
		if (isset($_POST) && count($_POST) > 0) {
			if(!empty($this->input->post('date_app'))) {
				$getAppointmentDate = html_escape($this->input->post('date_app'));
			} else {
				$getAppointmentDate = null;
			}

			if(!empty($this->input->post('time_slot'))) {
				$getAppointmentTime = $this->input->post('time_slot');
			}

			if ($_POST['lead_type'] == 'vopd') {
				// $alreadyVopd = $this->Video_model->check_vopd_already_status($_POST['contact_number'], 'closed');
				//
				// if ($alreadyVopd) {
				// 	$this->session->set_flashdata('warning', 'Patient Video Pre Booking already added');
				// 	redirect('team/vopd/create');
				// }

				$whatsAppNu = html_escape($this->input->post('whatsapp_no'));
				if ($this->input->post('same_as_contact')) {
					$whatsAppNu = html_escape($this->input->post('contact_number'));
				}
				$amount = !empty($this->input->post('advance_payment')) ? $this->input->post('advance_payment') : $this->input->post('advance_payment_himms');

				$params = array(
					'branch_id' => html_escape($this->input->post('branch_id')),
					'prefix' => html_escape($this->input->post('prefix')),
					'patient' => html_escape($this->input->post('patient')),
					'doctor_id' => html_escape($this->input->post('doctor_id')) ?? 0,
					'parent_name' => html_escape($this->input->post('parent_name')),
					'gender' => html_escape($this->input->post('gender')),
					'age' => html_escape($this->input->post('patient_age')),
					'contact_number' => html_escape($this->input->post('contact_number')),
					'whatsapp_no'       => $whatsAppNu,
					'alternate_number' => html_escape($this->input->post('alternate_number')),
					'email_address' => html_escape($this->input->post('email_address')),
					'pin_code' => html_escape($this->input->post('pin_code')),
					'address' => html_escape($this->input->post('address')),
					'area_id' => html_escape($this->input->post('area')),
					'tehsil' => html_escape($this->input->post('tehsil')),
					'city' => html_escape($this->input->post('city')),
					'state' => html_escape($this->input->post('state')),
					'country' => html_escape($this->input->post('country')),
					'marital_status' => html_escape($this->input->post('marital_status')),
					'addiction' => serialize($this->input->post('addiction')),
					'patient_type' => html_escape($this->input->post('patient_type')),
					'patient_sub_type' => html_escape($this->input->post('patient_sub_type')),
					'benificiary_id' => html_escape($this->input->post('benificiary_id')),
					'insurance_company' => html_escape($this->input->post('insurance_company')),
					'ayush_covered' => html_escape($this->input->post('ayush_covered')),
					'added_by'	=> $loginUserID,
					'blood_group' => html_escape($this->input->post('blood_group')),
					'allergies' => html_escape($this->input->post('allergies')),
					'surgeries' => html_escape($this->input->post('surgeries')),
					'diet_type' => html_escape($this->input->post('diet_type')),
					'height' => html_escape($this->input->post('height')),
					'weight' => html_escape($this->input->post('weight')),
					'symptoms' => html_escape($this->input->post('symptoms')),
					'problems' => html_escape($this->input->post('problems')),
					'landmark' => html_escape($this->input->post('landmark')),
					'referral' => html_escape($this->input->post('referral')),
					'diagnosis' => html_escape($this->input->post('patient_diagnosis')),
					'appointment_date' => $getAppointmentDate,
					'appointment_time' => $getAppointmentTime,
					'remark' => html_escape($this->input->post('remark')),
					'reffer_to_opd_type' => html_escape($this->input->post('reffer_to_opd_type')),
				);
				$success = '';
				$params['lead_type'] = html_escape($this->input->post('lead_type'));
				if ($this->input->post('referral') == 'yes') {

					$params['doctor_id'] = html_escape($this->input->post('referral_doctor_id'));
					$params['referral_name'] = html_escape($this->input->post('referral_name'));
					$params['referral_mobile'] = html_escape($this->input->post('referral_mobile'));
					$params['source'] = html_escape($this->input->post('source'));

					$source_selected1 = html_escape($this->input->post('source_selected1'));
					$source_selected2 = html_escape($this->input->post('source_selected2'));
					$source_selected3 = html_escape($this->input->post('source_selected3'));
					if (!empty($source_selected1)) {
						$params['source_selected'] = $source_selected1;
					} elseif (!empty($source_selected2)) {
						$params['source_selected'] = $source_selected2;
					} elseif (!empty($source_selected3)) {
						$params['source_selected'] = $source_selected3;
					}
				}
				$areaName = $this->Registration_model->get_area_name_by_id($params['area_id']);
				if ($areaName) {
					$params['area'] = $areaName;
				}

				if($_POST['followup_checked'] == 'followup') {
	          $params['himms_booking_followup_checked'] = $this->input->post('followup_checked');
	          $params['himms_booking_followup_date'] = $this->input->post('followup_date');
	          $params['himms_booking_followup_time'] = $this->input->post('followup_time');
	      }

				$registration_id = $this->Video_model->add_pre_registration($params);
				if ($registration_id) {
					//Admin logs start
					$type        = 'vdc';
					$todayDate   = date('Y-m-d h:i:s');
					$patientId   = $udih;

					$patientName = $params['patient'];
					$branchId    = $params['branch_id'];
					$notes       = "Admin<b> {{ADMIN_USER_NAME}} </b>has been Pre Booking the vopd with Patient UHID ID:-{$params['id']} and patient name:- {$patientName} on Date:- {$todayDate}";
					$logData     = array('branch_id' => $branchId, 'log_title' => 'Patient Video Pre Booking', 'notes' => $notes);

					$this->Logs_model->write_logs($logData);
					//admin logs end
					// $lastUhid=$this->Video_model->get_video_last_uhid($params['branch_id']);
					//   $uhidYear=substr($lastUhid, -4);
					//  if($uhidYear==date('Y')){
					//   $branchCode=substr($lastUhid,0,4);
					// 	$vopdCode = 'VOPD';
					//   $uhidNo=substr($lastUhid,4, -4)+1;
					//           $UHIDNo = sprintf("%02d", $uhidNo);
					//   $udih=$vopdCode.date('Y').$UHIDNo;
					//  }else{
					//   // $branchCode=$this->Branch_model->get_branch_code($params['branch_id']);
					// 	$vopdCode = 'VOPD';
					//   $udih=$vopdCode.date('Y')."01";
					//    }

					$patient = [
						'branch_id'     => $branchId,
						'patient_id'    => $registration_id,
						'doctor_id'     => 0,
						'remark'        => html_escape($this->input->post('remark')),
						'type'          => $type,
						'added_by'   	=> $loginUserID,
						'group_id'      => $UserGroupID,
						'uhid'          => 'test',
						'status'	    => 'inactive',
						'pre_booking'	=> 'yes',
						'video_status'	=> 'open',
					];


					$patientDiagnosis = html_escape($this->input->post('patient_diagnosis'));

					if ($patientDiagnosis == 'OTHERS') {
						$patient['diagnosis'] = html_escape($this->input->post('diagnosis_other'));
					} else {
						$patient['diagnosis'] = $patientDiagnosis;
					}

					if (empty($patient['remark'])) {
						$patient['remark'] = "Pre Booking";
					}

					if($_POST['lead_type'] == 'vopd' && $_POST['followup_checked'] != 'followup') {
					$patient['patient_url'] = $this->shorturl->generateShortUrl(base_url() . 'patient/detail/' . $registration_id);
					$patient_id             = $this->Video_model->add_video($patient);

					if ($patient_id) {
						// if ($pkgid) {
						$encodePid   = base64_encode($registration_id);
						$paymentLink = VOPD_WEB_URL . '/patient/prebooking/' . str_replace('=', '', $encodePid);
						$shortLink   = $this->shorturl->generateShortUrl($paymentLink);
						$shortLink   = $shortLink ? $shortLink : '';
						$price       = html_escape($this->input->post('expert'));
						$url         = $patient['patient_url'];

						$history = [
							'user_id'  => $loginUserID,
							'text'     => 'Add New Member',
							'video_id' => $patient_id,
						];

						$this->Video_model->add_history($history);

						$remarkHistory = [
							'user_id'  => $loginUserID,
							'text'     => html_escape($this->input->post('remark')),
							'video_id' => $patient_id,
						];
						$this->Video_model->add_remarks_history($remarkHistory);

						if (html_escape($this->input->post('amountselection')) == 'custom') {
							$price = html_escape($this->input->post('amount'));
						} else if(html_escape($this->input->post('amountselection')) == 'standard') {
							$price = 500;
						}

						$amtParams   = [
							'uhid'           => 'test',
							'video_id'       => $patient_id,
							'Price'          => $price,
							'status'	     => 'unpaid',
							'patient_type'   => 'vdc',
							'pre_booking'	 => 'yes',
							'payment_url'    => $shortLink,
							'added_by'	     => $loginUserID,
							'group_id'       => $UserGroupID,
							'expire_date'    => date("Y-m-d H:i:s", strtotime('+30 Days')),
						];

						$payment = $this->Video_model->add_video_payment($amtParams);

						if ($payment) {
							$configArr = $this->Configuration_model->get_configuration();
							if ($configArr['sms'] == 'on') {
								$setDate = date("Y-m-d"); //echo $setDate; die;
								$message="Your Video Consultation is booked with us at $setDate. Please confirm your address to click on the link $url. Thanks Team Hiims";
								$mobile = $params['contact_number'];
								$tempId=1007608928999689381;
								$sender = 'HIIMSH';
								$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
							}
						}
						// }
					}
				}

				if($_POST['lead_type'] == 'vopd' || $_POST['followup_checked'] == 'followup') {
	        $getAgentData = $this->Video_model->get_agent_data($loginUserID);
	        // print('<pre>');
	        // print_r($getAgentData);
	        // print('</pre>'); die;
	        if($getAgentData) {
	          $hAgentID = $getAgentData['email'];
	        } else {
	          $hAgentID = "";
	        }
	        $getGender = html_escape($this->input->post('gender'));
	        if($getGender == "Male") {
	            $gender = "Male";
	        } else {
	            $gender = "Female";
	        }

	        $pushOrder = array(
	          "incoming_No" => html_escape($this->input->post('contact_number')),
	          "contact_No" => html_escape($this->input->post('contact_number')),
	          "alternate_No" => html_escape($this->input->post('alternate_number')),
	          "customer_FName" => html_escape($this->input->post('patient')),
	          "customer_LName" => "",
	          "email" => html_escape($this->input->post('email_address')),
	          "address" => html_escape($this->input->post('address')),
	          "landmark" => html_escape($this->input->post('landmark')),
	          "areA_ID" => html_escape($this->input->post('area')),
	          "gender" => $gender,
	          "disposition_ID" => html_escape($this->input->post('branch_clinic_disposition_2')),
	          "remarks" => html_escape($this->input->post('remark')),
	          "h_AGENT_ID" => $hAgentID,
	          "dob" => "",
	          "salE_ID" => 0,
	          "height" => html_escape($this->input->post('height')),
	          "weight" => html_escape($this->input->post('weight')),
	          "age" => html_escape($this->input->post('patient_age')),
	          "problems" => html_escape($this->input->post('problems')),
	          "symptoms" => html_escape($this->input->post('symptoms'))
	        );
	        // print('<pre>');
	        // print_r($pushOrder);
	        // print('</pre>'); die;
	        $himmsBooking = $this->Kansoft_api_model->push_hiims_booking($pushOrder);
	        // echo json_encode($himmsBooking); die;
	        $data = json_encode($himmsBooking);
	        $data = json_decode($data);
	        $kensoftApiMessage = $data->message;
	        if($kensoftApiMessage == "Clinic Visit Already exists") {
	          $getApiError = "<p style='color:red;'>Clinic Visit Want Already exists</p>";
	        } else {
	          $getApiError = "";
	        }
	      }

					$this->session->set_flashdata('success', 'Patient Video Consultation with Enquiry No: '.$registration_id.' Added Successfully<br>'.$getApiError);
					redirect('team/vopd');
				}
			} elseif ($_POST['lead_type'] == 'order') {

				// echo "check validation"; die;
			// $alreadyOrderExists = $this->Video_model->check_order_status_delivered($_POST['contact_number'], 'delivered');
			// if ($alreadyOrderExists) {
			// 	$this->session->set_flashdata('warning', 'Order already Created');
			// 	redirect('team/vopd/create');
			// }

			$branchId = $this->input->post('branch_id');
			$branchDeatil = $this->Branch_model->get_branch($branchId);
			$selectedMedicineID = html_escape($this->input->post('selected_medicine_id'));
			$selectedQty = html_escape($this->input->post('selected_qty'));
			$whatsAppNu = html_escape($this->input->post('whatsapp_no'));


			if ($this->input->post('same_as_contact')) {
				$whatsAppNu = html_escape($this->input->post('contact_number'));
			}
			$orderArr1 = array();
			foreach ($selectedMedicineID as $key => $medicineID) {
				$orderArr2 = array('medicine_id' => $medicineID, 'quantity' => $selectedQty[$key]);
				$orderArray[] = array_merge($orderArr1, $orderArr2);
			}

			if(!empty($this->input->post('order_date'))) {
				$createdAt = $this->input->post('order_date') . ' ' . $this->input->post('order_time');
			} else {
				$createdAt = date("Y-m-d H:i:s", strtotime(date("Y-m-d H:i:s")));
			}

			$order = array();
			$order['branch_id'] = $this->input->post('branch_id');
			$order['patient_admit_type'] = $this->input->post('patient_admit_type');
			$order['doctor_name'] = $this->input->post('doctor_name');
			$order['contact_no'] = $this->input->post('contact_number');
			$order['alternate_no'] = $this->input->post('alternate_number');
			$order['customer_fname'] = html_escape($this->input->post('prefix')) . ' ' . html_escape($this->input->post('patient'));
			$order['email_address'] = $this->input->post('email_address');
			$order['address'] = $this->input->post('address');
			$order['state'] = $this->input->post('state');
			$order['district'] = $this->input->post('district');
			$order['tehsil'] = $this->input->post('tehsil');
			$order['area'] = $this->input->post('area');
			$order['area_id'] = $this->input->post('area');
			$order['pin_code'] = $this->input->post('pin_code');
			$order['gender'] = $this->input->post('gender');
			$order['dob'] = $this->input->post('dob');
			$order['age'] = $this->input->post('patient_age');
			$order['landmark'] = $this->input->post('landmark');
			$order['remark'] = $this->input->post('remark');
			$order['disposition_remark'] = $this->input->post('disposition_remark');
			$order['symptoms'] = $this->input->post('symptoms');
			$order['problem'] = $this->input->post('problems');
			$order['discount'] = $this->input->post('discount') ? $this->input->post('discount') : 0;
			$order['order_price'] = $this->input->post('order_total');
			$order['discount_approved_by'] = $this->input->post('discount_approved_by');
			$order['delivery_charges'] = $this->input->post('delivery_charge') ? $this->input->post('delivery_charge') : 0;
			$order['transactionid'] = $this->input->post('transaction_id');
			$order['payment_mode'] = $this->input->post('payment_mode');
			$order['payment_method'] = $this->input->post('payment_method');
			$order['payment_date'] = $this->input->post('transation_date');
			$order['warehouse_id'] = $branchDeatil['branch_id'];
			$order['order_detail'] = serialize($orderArray);
			$order['order_type'] = $this->input->post('order_type') ?? 'cod';
			$order['created_at'] = $createdAt;

			if($this->input->post('order_type') == "advance_amount") {
				$order['advance_amount'] = $this->input->post('order_advance_payment');
			}

			$areaName = $this->Order_model->get_area_name_by_areaid($order['area']);
			if ($areaName) {
				$order['area'] = $areaName;
			}

				$cartorderId = $this->Order_model->add_order_to_cart($order);
				if ($cartorderId > 0) {
					$orderId = "hiims" . date('d') . "_" . $cartorderId;
					$this->session->set_flashdata('success', 'Product Added successfully| Please Review and Confirm the order');
					redirect('team/vopd/confirm_order/' . $orderId);
				}
			} else {
				// $checkGreaterthan60Days = $this->Video_model->get_exist_lead_patient_registration_or_greater_than_60_days($_POST['contact_number']);
				// // print('<pre>');
				// // print_r($checkGreaterthan60Days);
				// // print('</pre>'); //die;
				// $patient_registration_date = $checkGreaterthan60Days['created_at'];
				// $appointment_date = $checkGreaterthan60Days['appointment_date'];
				// if(!empty($patient_registration_date)) {
				// 	$getpatientDate = date('Y-m-d', strtotime($patient_registration_date));
				// } else {
				// 	// $getpatientDate = $appointment_date;
				// 	$getpatientDate = date('Y-m-d', strtotime($patient_registration_date));
				// }
				// // echo "<br>patient: ".$getpatientDate."<br>";
				// $to_date = time(); // Input your date here e.g. strtotime("2014-01-02")
				// // $to_date = strtotime(date('y-m-d'));
				// $from_date = strtotime($getpatientDate); //strtotime("2023-05-25");
				// $day_diff = $to_date - $from_date;
				// $countDays = floor($day_diff/(60*60*24));
				// // echo "<br>".$countDays; die;
				// if($countDays<=60) {
				// 	$patientType = array('ipd','day_care','Hiims OPD','Government OPD','Clinic OPD');
				// 	$followup = html_escape($this->input->post('followup_checked'));
				// 	// $patientType[] = $this->input->post('reffer_to_opd_type');
				// 	// $patientType[] = $this->input->post('type');
				//
				// 	$alreadyExists = $this->Video_model->check_patient_already_exist_status($_POST['contact_number'], $patientType, $followup);
				// 	// echo $alreadyExists; die;
				// 	// $alreadyExists = $this->Video_model->check_patient_already_status($_POST['contact_number'], $patientType);
				// 	// die;
				// 	// if ($alreadyExists) {
				// 		$this->session->set_flashdata('warning', 'Patient Pre Booking already added');
				// 		redirect('team/vopd/create');
				// 	// }
				// 	// $this->session->set_flashdata('warning', 'Patient Pre Booking already added or lass than 60 days');
				// 	// redirect('team/vopd/create');
				// }


				$whatsAppNu = html_escape($this->input->post('whatsapp_no'));
				if ($this->input->post('same_as_contact')) {
					$whatsAppNu = html_escape($this->input->post('contact_number'));
				}
				$amount = !empty($this->input->post('advance_payment')) ? $this->input->post('advance_payment') : $this->input->post('advance_payment_himms');
				if(($this->input->post('lead_type') == "himms" && $this->input->post('followup_checked') != "followup") || ($this->input->post('lead_type') == "clinic" && $this->input->post('reffer_to_opd_type') != "clinic_address_given" && $this->input->post('followup_checked') != "followup")) {
	        $paymentMethod = null;
	        $paymentStatus = 'unpaid';
	        $paymentMode = null;
	      } else if($this->input->post('lead_type') == "himms" && $this->input->post('followup_checked') == "followup") {
	        $paymentMethod = null;
	        $paymentStatus = null;
	        $paymentMode = null;
	      } else if($this->input->post('lead_type') == "clinic" && $this->input->post('followup_checked') == "followup") {
	        $paymentMethod = null;
	        $paymentStatus = null;
	        $paymentMode = null;
	      } else if($this->input->post('lead_type') == "clinic" && $this->input->post('reffer_to_opd_type') == "clinic_address_given") {
	        $paymentMethod = null;
	        $paymentStatus = null;
	        $paymentMode = null;
	      } else {
	        $paymentMethod = null;
	        $paymentStatus = null;
	        $paymentMode = null;
	      }

				if(!empty($_POST['reffer_to_opd_type'])) {
	        $refferToOpdType = html_escape($this->input->post('reffer_to_opd_type'));
	      } else {
	        $refferToOpdType = null;
	      }

				if(!empty($this->input->post('date_app'))) {
					$getAppointmentDate = html_escape($this->input->post('date_app'));
				} else {
					$getAppointmentDate = null;
				}
				$getAppointmentTime = html_escape($this->input->post('time_slot'));

				$params = array(
					'branch_id' => html_escape($this->input->post('branch_id')),
					'clinic_branch_id' => html_escape($this->input->post('clinic_branch')),
					'prefix' => html_escape($this->input->post('prefix')),
					'patient' => html_escape($this->input->post('patient')),
					'doctor_id' => html_escape($this->input->post('doctor_id')) ?? 0,
					'parent_name' => html_escape($this->input->post('parent_name')),
					'gender' => html_escape($this->input->post('gender')),
					'age' => html_escape($this->input->post('patient_age')),
					'contact_number' => html_escape($this->input->post('contact_number')),
					'whatsapp_no'       => $whatsAppNu,
					'alternate_number'       => html_escape($this->input->post('alternate_number')),
					'email_address' => html_escape($this->input->post('email_address')),
					'pin_code' => html_escape($this->input->post('pin_code')),
					'address' => html_escape($this->input->post('address')),
					'area_id' => html_escape($this->input->post('area')),
					'tehsil' => html_escape($this->input->post('tehsil')),
					'city' => html_escape($this->input->post('city')),
					'state' => html_escape($this->input->post('state')),
					'country' => html_escape($this->input->post('country')),
					'marital_status' => html_escape($this->input->post('marital_status')),
					'addiction' => serialize($this->input->post('addiction')),
					'patient_type' => html_escape($this->input->post('patient_type')),
					'patient_sub_type' => html_escape($this->input->post('patient_sub_type')),
					'benificiary_id' => html_escape($this->input->post('benificiary_id')),
					'insurance_company' => html_escape($this->input->post('insurance_company')),
					'ayush_covered' => html_escape($this->input->post('ayush_covered')),
					'added_by'	=> $loginUserID,
					'blood_group' => html_escape($this->input->post('blood_group')),
					'allergies' => html_escape($this->input->post('allergies')),
					'surgeries' => html_escape($this->input->post('surgeries')),
					'diet_type' => html_escape($this->input->post('diet_type')),
					'height' => html_escape($this->input->post('height')),
					'weight' => html_escape($this->input->post('weight')),
					'symptoms' => html_escape($this->input->post('symptoms')),
					'problems' => html_escape($this->input->post('problems')),
					'landmark' => html_escape($this->input->post('landmark')),
					'referral' => html_escape($this->input->post('referral')),
					'diagnosis' => html_escape($this->input->post('patient_diagnosis')),
					'appointment_date' => $getAppointmentDate,
					'appointment_time' => $getAppointmentTime,
					'remark' => html_escape($this->input->post('remark')),
					'price' => $amount,
					'reffer_to_opd_type' => $refferToOpdType,
					'mode'	=> $paymentMode,
					'payment_method' => $paymentMethod,
					'payment_status'	=> $paymentStatus,
				);
				$success = '';
				$params['lead_type'] = html_escape($this->input->post('lead_type'));
				if ($_POST['lead_type'] == 'himms') {
					$params['booking_type'] =  html_escape($this->input->post('type'));
					$getFollowupChecked = html_escape($this->input->post('followup_checked'));
					if($getFollowupChecked == "followup") {
						$params['himms_booking_followup_checked'] = html_escape($this->input->post('followup_checked'));
						$params['himms_booking_followup_date'] = html_escape($this->input->post('followup_date'));
						$params['himms_booking_followup_time'] = html_escape($this->input->post('followup_time'));
					}

					// $success = 'Refer to himms Added Successfully';
				} elseif ($_POST['lead_type'] == 'clinic') {

					$params['booking_type'] =  html_escape($this->input->post('reffer_to_opd_type'));
					$getFollowupChecked = html_escape($this->input->post('followup_checked'));
	        if($getFollowupChecked == "followup") {
	          $params['himms_booking_followup_checked'] = html_escape($this->input->post('followup_checked'));
	          $params['himms_booking_followup_date'] = html_escape($this->input->post('followup_date'));
	          $params['himms_booking_followup_time'] = html_escape($this->input->post('followup_time'));
	        }
						// $success = 'Refer to Opd Added Successfully';
				} elseif ($_POST['lead_type'] == 'clinic' && $_POST['reffer_to_opd_type'] == "clinic_address_given") {
						// $success = 'Address Successfully sent.';
				} elseif ($_POST['lead_type'] == 'himmsHome') {
					// $success = 'Refer to himms@home Added Successfully';
					$params['booking_type'] =  'Himms@home';
				} elseif ($_POST['lead_type'] == 'Enquiry' || $_POST['lead_type'] == 'Followup') {
					//$success = '' . $_POST['lead_type'] . ' Added Successfully';

					$enqtype = $_POST['lead_type'] == 'Enquiry' ? html_escape($this->input->post('enquiry_type')) : html_escape($this->input->post('followup_type'));
					$followupType = $this->input->post('followup_type');
					if ($_POST['lead_type'] == 'Enquiry') {
						$followTypeDecideLater = 0;
					} else {
						$followTypeDecideLater = 0;
						$followTypeCallBack = 0;
					}

					$params['enquiry_type'] = $enqtype;
					$params['follow_type_decide_later'] = $followTypeDecideLater;
					$followupType = $this->input->post('followup_type');
					if ($followupType == "Decide Later") {
						$followTypeDecideLater = 1; // 1==decided later
						if(!empty($this->input->post('decide_later_date'))) { $decideLaterDate = $this->input->post('decide_later_date'); }
						if(!empty($this->input->post('decide_later_time'))) { $decideLaterTime = $this->input->post('decide_later_time'); }
					} else if ($followupType == "Call Back") {
						$followTypeDecideLater = 2; // 2==call back
						if(!empty($this->input->post('call_back_date'))) { $callBackDate = $this->input->post('call_back_date'); }
						if(!empty($this->input->post('call_back_time'))) { $callBackTime = $this->input->post('call_back_time'); }
					} else {
						$followTypeDecideLater = 0;
						$followTypeCallBack = 0;
					}
					$params['decide_later_date'] = $decideLaterDate;
					$params['decide_later_time'] = $decideLaterTime;
					$params['call_back_date'] = $callBackDate;
					$params['call_back_time'] = $callBackTime;
				}

				if ($this->input->post('referral') == 'yes') {

					$params['doctor_id'] = html_escape($this->input->post('referral_doctor_id'));
					$params['referral_name'] = html_escape($this->input->post('referral_name'));
					$params['referral_mobile'] = html_escape($this->input->post('referral_mobile'));
					$params['source'] = html_escape($this->input->post('source'));

					$source_selected1 = html_escape($this->input->post('source_selected1'));
					$source_selected2 = html_escape($this->input->post('source_selected2'));
					$source_selected3 = html_escape($this->input->post('source_selected3'));
					if (!empty($source_selected1)) {
						$params['source_selected'] = $source_selected1;
					} elseif (!empty($source_selected2)) {
						$params['source_selected'] = $source_selected2;
					} elseif (!empty($source_selected3)) {
						$params['source_selected'] = $source_selected3;
					}
				}
				$areaName = $this->Registration_model->get_area_name_by_id($params['area_id']);
				if ($areaName) {
					$params['area'] = $areaName;
				}
				if (isset($_POST['package_id']) && !empty($_POST['package_id'])) {
					$params['package_id'] = $_POST['package_id'];
					$params['package_start_date'] = $_POST['start_date'];
					$params['package_end_date'] = $_POST['end_date'];
				}
				$registration_id = $this->Video_model->add_pre_registration($params);

				if($registration_id) {
	        if ($_POST['lead_type'] == 'himms') {
	          $success = 'Refer to himms with Enquiry No: '.$registration_id.' Added Successfully';
	        } elseif ($_POST['lead_type'] == 'clinic') {
	          $success = 'Refer to Opd with Enquiry No: '.$registration_id.' Added Successfully';
	        } elseif ($_POST['lead_type'] == 'himmsHome') {
	          $success = 'Refer to himms@home with Enquiry No: '.$registration_id.' Added Successfully';
	        } elseif ($_POST['lead_type'] == 'clinic' && $_POST['reffer_to_opd_type'] == "clinic_address_given") {
	            $success = 'Address Successfully sent.';
	        } elseif ($_POST['lead_type'] == 'Enquiry' || $_POST['lead_type'] == 'Followup') {
	          $success = '' . $_POST['lead_type'] . ' with Enquiry No: '.$registration_id.' Added Successfully';
	        }
	      }

				$history = [
					'user_id'  => $loginUserID,
					'text'     => 'Add New Member',
					'pre_registration_id' => $registration_id,
				];

				$this->Video_model->add_history($history);

				$remarkHistory = [
					'user_id'  => $loginUserID,
					'text'     => html_escape($this->input->post('remark')),
					'pre_registration_id' => $registration_id,
				];
				$this->Video_model->add_remarks_history($remarkHistory);

				if($registration_id && $_POST['lead_type'] == 'himms' || $_POST['followup_checked'] == 'followup') {
						$getAgentData = $this->Video_model->get_agent_data($loginUserID);
						if($getAgentData) {
							$hAgentID = $getAgentData['email'];
						} else {
							$hAgentID = "";
						}

							$getGender = html_escape($this->input->post('gender'));
							if($getGender == "Male") {
								$gender = "Male";
							} else {
								$gender = "Female";
							}

							$pushOrder = array(
		            "incoming_No" => html_escape($this->input->post('contact_number')),
		            "contact_No" => html_escape($this->input->post('contact_number')),
		            "alternate_No" => html_escape($this->input->post('alternate_number')),
		            "customer_FName" => html_escape($this->input->post('patient')),
		            "customer_LName" => "",
		            "email" => html_escape($this->input->post('email_address')),
		            "address" => html_escape($this->input->post('address')),
		            "landmark" => html_escape($this->input->post('landmark')),
		            "areA_ID" => html_escape($this->input->post('area')),
		            "gender" => $gender,
		            "disposition_ID" => html_escape($this->input->post('branch_clinic_disposition_2')),
		            "remarks" => html_escape($this->input->post('remark')),
		            "h_AGENT_ID" => $hAgentID,
		            "dob" => "",
		            "salE_ID" => 0,
		            "height" => html_escape($this->input->post('height')),
		            "weight" => html_escape($this->input->post('weight')),
		            "age" => html_escape($this->input->post('patient_age')),
		            "problems" => html_escape($this->input->post('problems')),
		            "symptoms" => html_escape($this->input->post('symptoms'))
		          );
							$himmsBooking = $this->Kansoft_api_model->push_hiims_booking($pushOrder);
		          // echo json_encode($himmsBooking); die;
		          $data = json_encode($himmsBooking);
		          $data = json_decode($data);
		          $kensoftApiMessage = $data->message;
		          if($kensoftApiMessage == "Clinic Visit Already exists") {
		            $getApiError = "<p style='color:red;'>Clinic Visit Want Already exists</p>";
		          } else {
		            $getApiError = "";
		          }
						// echo json_encode($himmsBooking); die;
					} else if($registration_id && ($_POST['lead_type']=="clinic" || $_POST['followup_checked'] == 'followup') && $_POST['reffer_to_opd_type'] != "clinic_address_given") {
						// echo "clinic: ".$_POST['lead_type']; die;
						$getAgentData = $this->Video_model->get_agent_data($loginUserID);
						if($getAgentData) {
						  $hAgentID = $getAgentData['email'];
						} else {
						  $hAgentID = "";
						}

								$getGender = html_escape($this->input->post('gender'));
								if($getGender == "Male") {
								$gender = "Male";
								} else {
								$gender = "Female";
								}

								$pushOrder = array(
				          "incoming_No" => html_escape($this->input->post('contact_number')),
				          "contact_No" => html_escape($this->input->post('contact_number')),
				          "alternate_No" => html_escape($this->input->post('alternate_number')),
				          "customer_FName" => html_escape($this->input->post('patient')),
				          "customer_LName" => "",
				          "email" => html_escape($this->input->post('email_address')),
				          "address" => html_escape($this->input->post('address')),
				          "landmark" => html_escape($this->input->post('landmark')),
				          "areA_ID" => html_escape($this->input->post('area')),
				          "gender" => $gender,
				          "disposition_ID" => html_escape($this->input->post('branch_clinic_disposition_2')),
				          "remarks" => html_escape($this->input->post('remark')),
				          "h_AGENT_ID" => $hAgentID,
				          "dob" => "",
				          "salE_ID" => 0,
				          "height" => html_escape($this->input->post('height')),
				          "weight" => html_escape($this->input->post('weight')),
				          "age" => html_escape($this->input->post('patient_age')),
				          "problems" => html_escape($this->input->post('problems')),
				          "symptoms" => html_escape($this->input->post('symptoms'))
				        );

								$himmsBooking = $this->Kansoft_api_model->push_hiims_booking($pushOrder);
				        // echo json_encode($himmsBooking); die;
				        $data = json_encode($himmsBooking);
				        $data = json_decode($data);
				        $kensoftApiMessage = $data->message;
				        if($kensoftApiMessage == "Clinic Visit Already exists") {
				          $getApiError = "<p style='color:red;'>Clinic Visit Want Already exists</p>";
				        } else {
				          $getApiError = "";
				        }
						}

				if ($registration_id && empty($this->input->post('advance_payment')) && $this->input->post('lead_type') == "himms" && $this->input->post('type') != "cure@72_hrs") {
	        // echo "advance payment: ".$this->input->post('advance_payment')."<br>";
	        // echo "without advanced payment"; die;
	          $configArr = $this->Configuration_model->get_configuration();
	          if ($configArr['sms'] == 'on') {
	            $setDate = date("Y-m-d"); //echo $setDate; die;
	            $bookingDate = $getAppointmentDate." ".$getAppointmentTime;
	            $message="Thank you for booking your HiiMS appointment with us. with appointmet ID $registration_id on $getAppointmentDate at $getAppointmentTime. So please show your appointment ID at the reception desk on reaching the hospital.";
	            $mobile = $params['contact_number'];
	            $tempId=1007493303418083944;
	            $sender = 'HIIMSH';
	            $this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);

							$smsParams = [
	              'title' => 'HiiMS Booking (without Advance payment)',
	              'user_id' => $loginUserID,
	              'text' => $message,
	              'pre_registration_id' => $registration_id,
	            ];

	            $this->Video_model->add_sms_history($smsParams);
	          }
	      } else if ($registration_id && (!empty($this->input->post('advance_payment')) || !empty($this->input->post('advance_payment_himms')))) {

					$encodePid = base64_encode($registration_id);
	        $frontWebUrl = 'https://web.hiims.in';
	        // $frontWebUrl = 'http://localhost/webhiims';
	        $paymentLink=$frontWebUrl.'/patient/pre_registration/'.str_replace('=', '', $encodePid);
	        // $paymentLink = FRONT_WEB_URL . '/patient/prehimmsbooking/' . str_replace('=', '', $encodePid);
	        $shortLink = $this->shorturl->generateShortUrl($paymentLink);
	        $shortLink = $shortLink ? $shortLink : '';

					$amtParams = array(
	         'uhid' => 'PRE',
	         'pre_booking_id' => $registration_id,
	         'title' => "Pre Booking Amount",
	         'price' => $amount,
	         'status'	=> 'unpaid',
	         'mode'	=> null,
	         'payment_method' => null,
	         'remark' => 'Pre Booking',
	         'patient_type' => html_escape($this->input->post('type')),
	         'pre_booking' => 'yes',
	         'payment_url' => $shortLink,
	         'added_by'	=> $loginUserID,
	         'group_id' => $UserGroupID,
	         'expire_date' => date("Y-m-d H:i:s", strtotime('+24 hours')),
	        );

					$payment = $this->Payment_model->add_patient_payment($amtParams);

					$amtParams = array(
						'payment_url' => $shortLink,
					);

					$payment = $this->Video_model->update_pre_registration($registration_id, $amtParams);
					if ($payment) {
						$configArr = $this->Configuration_model->get_configuration();
						if ($configArr['sms'] == 'on') {
							$setDate = date("Y-m-d"); //echo $setDate; die;
							$bookingDate = $getAppointmentDate." ".$getAppointmentTime;
							$amountAndShortLink = $amount." ".$shortLink;
	            $message="Thank you for booking your Hiims appointment with us. Your appointment is confirmed with appointment ID $registration_id on $bookingDate. So please process the advance payment Rs $amountAndShortLink for confirm the booking. Thanks team Hiims";
	            $mobile = $params['contact_number'];
	            $tempId=1007986847639013938;
	            $sender = 'HIIMSH';
							$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);

							$smsParams = [
								'title' => 'HiiMS Booking (with Advance payment)',
								'user_id' => $loginUserID,
								'text' => $message,
								'pre_registration_id' => $registration_id,
							];

							$this->Video_model->add_sms_history($smsParams);
						}
					}
				} else if($registration_id && $this->input->post('lead_type') == "clinic" && $this->input->post('reffer_to_opd_type') != "clinic_address_given" && $this->input->post('followup_checked') != "followup") {
	        // echo $this->input->post('lead_type'); die;
					if(!empty($this->input->post('clinic_branch'))) {
	          $branchID = $this->input->post('clinic_branch');
	        } else {
	          $branchID = $this->input->post('branch_id');
	        }

					$setBranchName = $this->Video_model->get_branch_byid($branchID);
	        $getBranchName = $setBranchName['name'];
	        $getBranchAddress =	$this->Video_model->get_branch_address_from_sms_tabel($branchID);

	        $configArr = $this->Configuration_model->get_configuration();
	        if ($configArr['sms'] == 'on') {
	          $setDate = date("Y-m-d"); //echo $setDate; die;
	          $message="You have been referred to OPD by our experts. We will get in touch with you to schedule an OPD appointment soon. Thanks Team Hiims";
	          $mobile = $params['contact_number'];
	          $tempId=1007070788230648838;
	          $sender = 'HIIMSH';
	          $this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);

						$smsParams = [
	            'title' => 'Refer to OPD',
	            'user_id' => $loginUserID,
	            'text' => $message,
	            'pre_registration_id' => $registration_id,
	          ];

	          $this->Video_model->add_sms_history($smsParams);

						if(!empty($getBranchAddress['content'])) {
	            // print('<pre>');
	            // print_r($getBranchAddress);
	            // print('</pre>'); die;
	            $getSmsMessage = $getBranchAddress['content'];
	            $getSmsTemplateId = $getBranchAddress['template_id'];
	            $configArr = $this->Configuration_model->get_configuration();

	              $message=$getSmsMessage;
	              $mobile = $params['contact_number'];
	              $tempId=$getSmsTemplateId;
	              $sender = 'SHUDHI';
	              $this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);


	          }
	        }
	      } else if($registration_id && $this->input->post('lead_type') == "himms" && $this->input->post('type') == "cure@72_hrs" && $this->input->post('followup_checked') != "followup") {
	        // echo $this->input->post('type'); die;
	        // $configArr = $this->Configuration_model->get_configuration();
	        // if ($configArr['sms'] == 'on') {
	        // 	$setDate = date("Y-m-d"); //echo $setDate; die;
	        // 	$message="You have been referred to OPD by our experts. We will get in touch with you to schedule an OPD appointment soon. Thanks Team Hiims";
	        // 	$mobile = 7888604798; //$params['contact_number'];
	        // 	$tempId=1007070788230648838;
	        // 	$sender = 'HIIMSH';
	        // 	$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
	        //
	        // 	$smsParams = [
	        // 		'title' => 'Refer to OPD',
	        // 		'user_id' => $loginUserID,
	        // 		'text' => $message,
	        // 		'pre_registration_id' => $registration_id,
	        // 	];
	        //
	        // 	$this->Video_model->add_sms_history($smsParams);
	        // }
	      } else if($registration_id && $this->input->post('lead_type') == "clinic" && $this->input->post('reffer_to_opd_type') == "clinic_address_given") {
	        $branchID = $this->input->post('clinic_branch');
	        $setBranchName = $this->Video_model->get_branch_byid($branchID);
	        $getBranchName = $setBranchName['name'];
	        $getBranchAddress =	$this->Video_model->get_branch_address_from_sms_tabel($branchID);
	        if(!empty($getBranchAddress['content'])) {
	          // print('<pre>');
	          // print_r($getBranchAddress);
	          // print('</pre>'); die;
	          $getSmsMessage = $getBranchAddress['content'];
	          $getSmsTemplateId = $getBranchAddress['template_id'];
	          $configArr = $this->Configuration_model->get_configuration();
	          if ($configArr['sms'] == 'on') {
	            $message=$getSmsMessage;
	            $mobile = $params['contact_number'];
	            $tempId=$getSmsTemplateId;
	            $sender = 'SHUDHI';
	            $this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);

							$smsParams = [
	              'title' => 'Clinic address Given',
	              'user_id' => $loginUserID,
	              'text' => $message,
	              'pre_registration_id' => $registration_id,
	            ];

	            $this->Video_model->add_sms_history($smsParams);

	            // $message="We are glad to see you have booked an OPD appointment with us. Our clinic's address is $getBranchName. Please reach on time. Thanks Team Hiims.";
	            // $mobile = $params['contact_number'];
	            // $tempId=1007246611912635590;
	            // $sender = 'HIIMSH';
	            // $this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
	          }
	        }
	      } else if($registration_id && $this->input->post('lead_type') == "Enquiry") {
	          // echo "enquiry type"; die;
	          $configArr = $this->Configuration_model->get_configuration();
	          if ($configArr['sms'] == 'on') {
	            $setDate = date("Y-m-d"); //echo $setDate; die;
	            $message="Thank you for contacting us. Our team has received your enquiry and will get back to you soon. Watch: jsl1.in/Al0EC Thanks Team Hiims.";
	            $mobile = $params['contact_number'];
	            $tempId=1007609047125914607;
	            $sender = 'HIIMSH';
	            $this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);

							$smsParams = [
	              'title' => 'Enquiry Creation',
	              'user_id' => $loginUserID,
	              'text' => $message,
	              'pre_registration_id' => $registration_id,
	            ];

	            $this->Video_model->add_sms_history($smsParams);
	          }
	      } else if($registration_id && $this->input->post('lead_type') == "Followup") {
	        $configArr = $this->Configuration_model->get_configuration();
	        if ($configArr['sms'] == 'on') {
	          $setDate = date("Y-m-d"); //echo $setDate; die;
	          $message="We hope you are doing well. On your request our team has created a follow-up appointment for you. Watch: jsl1.in/Al0EC\r\n";
	          $mobile = $params['contact_number'];
	          $tempId=1007341353533486459;
	          $sender = 'HIIMSH';
	          $this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);

						$smsParams = [
	            'title' => 'Follwup creation',
	            'user_id' => $loginUserID,
	            'text' => $message,
	            'pre_registration_id' => $registration_id,
	          ];

	          $this->Video_model->add_sms_history($smsParams);
	        }
	      } else if($registration_id && $_POST['lead_type'] == 'clinic' ||  $_POST['followup_checked'] == 'followup') {
	        // echo "working: ".$_POST['lead_type']; die;
	        $getAgentData = $this->Video_model->get_agent_data($loginUserID);
	        // print('<pre>');
	        // print_r($getAgentData);
	        // print('</pre>'); die;
	        if($getAgentData) {
	          $hAgentID = $getAgentData['email'];
	        } else {
	          $hAgentID = "";
	        }

	        $getGender = html_escape($this->input->post('gender'));
	        if($getGender == "Male") {
	            $gender = "Male";
	        } else {
	            $gender = "Female";
	        }

	        $pushOrder = array(
	          "incoming_No" => html_escape($this->input->post('contact_number')),
	          "contact_No" => html_escape($this->input->post('contact_number')),
	          "alternate_No" => html_escape($this->input->post('alternate_number')),
	          "customer_FName" => html_escape($this->input->post('patient')),
	          "customer_LName" => "",
	          "email" => html_escape($this->input->post('email_address')),
	          "address" => html_escape($this->input->post('address')),
	          "landmark" => html_escape($this->input->post('landmark')),
	          "areA_ID" => html_escape($this->input->post('area')),
	          "gender" => $gender,
	          "disposition_ID" => html_escape($this->input->post('branch_clinic_disposition_2')),
	          "remarks" => html_escape($this->input->post('remark')),
	          "h_AGENT_ID" => $hAgentID,
	          "dob" => "",
	          "salE_ID" => 0,
	          "height" => html_escape($this->input->post('height')),
	          "weight" => html_escape($this->input->post('weight')),
	          "age" => html_escape($this->input->post('patient_age')),
	          "problems" => html_escape($this->input->post('problems')),
	          "symptoms" => html_escape($this->input->post('symptoms'))
	        );

	        $himmsBooking = $this->Kansoft_api_model->push_hiims_booking($pushOrder);
	        // echo json_encode($himmsBooking); die;
	        $data = json_encode($himmsBooking);
	        $data = json_decode($data);
	        $kensoftApiMessage = $data->message;
	        if($kensoftApiMessage == "Clinic Visit Already exists") {
	          $getApiError = "<p style='color:red;'>Clinic Visit Want Already exists</p>";
	        } else {
	          $getApiError = "";
	        }
	      }
				$this->session->set_flashdata('success', $success."<br>".$getApiError);
				redirect('team/vopd/create');
			}
		}
		redirect('team/vopd');
	}


	function revisit($id) {
		$data['id'] = $id;
		$data['_view'] = 'team/video/revisit';
		$this->load->view('layouts/team/body',$data);
	}


	function update_patient_revisit() {
		$patientId = html_escape($this->input->post('patient_id'));
		$videoId = html_escape($this->input->post('video_id'));
		$video_payment_id = html_escape($this->input->post('video_payment_id'));
		// echo $patientId; die;
		$loginUserID = $this->session->userdata('id');
		$UserGroupID = $this->session->userdata('group_id');
		// echo html_escape($this->input->post('followup_checked')); die;
		if (isset($_POST) && count($_POST) > 0) {
			if(!empty($this->input->post('date_app'))) {
				$getAppointmentDate = html_escape($this->input->post('date_app'));
			} else {
				$getAppointmentDate = null;
			}

			if(!empty($this->input->post('time_slot'))) {
				$getAppointmentTime = $this->input->post('time_slot');
			}

			if ($_POST['lead_type'] == 'vopd') {
				// echo "patient: ".$patientId." video: ".$videoId." video_payment_id: ".$video_payment_id; die;
				// $alreadyVopd = $this->Video_model->check_vopd_already_status($_POST['contact_number'], 'closed');
				//
				// if ($alreadyVopd) {
				// 	$this->session->set_flashdata('warning', 'Patient Video Pre Booking already added');
				// 	redirect('team/vopd/create');
				// }

				$whatsAppNu = html_escape($this->input->post('whatsapp_no'));
				if ($this->input->post('same_as_contact')) {
					$whatsAppNu = html_escape($this->input->post('contact_number'));
				}
				$amount = !empty($this->input->post('advance_payment')) ? $this->input->post('advance_payment') : $this->input->post('advance_payment_himms');

				$params = array(
					'branch_id' => html_escape($this->input->post('branch_id')),
					'prefix' => html_escape($this->input->post('prefix')),
					'patient' => html_escape($this->input->post('patient')),
					'doctor_id' => html_escape($this->input->post('doctor_id')) ?? 0,
					'parent_name' => html_escape($this->input->post('parent_name')),
					'gender' => html_escape($this->input->post('gender')),
					'age' => html_escape($this->input->post('patient_age')),
					// 'contact_number' => html_escape($this->input->post('contact_number')),
					'whatsapp_no'       => $whatsAppNu,
					'alternate_number' => html_escape($this->input->post('alternate_number')),
					'email_address' => html_escape($this->input->post('email_address')),
					'pin_code' => html_escape($this->input->post('pin_code')),
					'address' => html_escape($this->input->post('address')),
					'area_id' => html_escape($this->input->post('area')),
					'tehsil' => html_escape($this->input->post('tehsil')),
					'city' => html_escape($this->input->post('city')),
					'state' => html_escape($this->input->post('state')),
					'country' => html_escape($this->input->post('country')),
					'marital_status' => html_escape($this->input->post('marital_status')),
					'addiction' => serialize($this->input->post('addiction')),
					'patient_type' => html_escape($this->input->post('patient_type')),
					'patient_sub_type' => html_escape($this->input->post('patient_sub_type')),
					'benificiary_id' => html_escape($this->input->post('benificiary_id')),
					'insurance_company' => html_escape($this->input->post('insurance_company')),
					'ayush_covered' => html_escape($this->input->post('ayush_covered')),
					'added_by'	=> $loginUserID,
					'blood_group' => html_escape($this->input->post('blood_group')),
					'allergies' => html_escape($this->input->post('allergies')),
					'surgeries' => html_escape($this->input->post('surgeries')),
					'diet_type' => html_escape($this->input->post('diet_type')),
					'height' => html_escape($this->input->post('height')),
					'weight' => html_escape($this->input->post('weight')),
					'symptoms' => html_escape($this->input->post('symptoms')),
					'problems' => html_escape($this->input->post('problems')),
					'landmark' => html_escape($this->input->post('landmark')),
					'referral' => html_escape($this->input->post('referral')),
					'diagnosis' => html_escape($this->input->post('patient_diagnosis')),
					'appointment_date' => $getAppointmentDate,
					'appointment_time' => $getAppointmentTime,
					'remark' => html_escape($this->input->post('remark')),
					'reffer_to_opd_type' => html_escape($this->input->post('reffer_to_opd_type')),
				);
				$success = '';
				$params['lead_type'] = html_escape($this->input->post('lead_type'));
				if ($this->input->post('referral') == 'yes') {

					$params['doctor_id'] = html_escape($this->input->post('referral_doctor_id'));
					$params['referral_name'] = html_escape($this->input->post('referral_name'));
					$params['referral_mobile'] = html_escape($this->input->post('referral_mobile'));
					$params['source'] = html_escape($this->input->post('source'));

					$source_selected1 = html_escape($this->input->post('source_selected1'));
					$source_selected2 = html_escape($this->input->post('source_selected2'));
					$source_selected3 = html_escape($this->input->post('source_selected3'));
					if (!empty($source_selected1)) {
						$params['source_selected'] = $source_selected1;
					} elseif (!empty($source_selected2)) {
						$params['source_selected'] = $source_selected2;
					} elseif (!empty($source_selected3)) {
						$params['source_selected'] = $source_selected3;
					}
				}
				$areaName = $this->Registration_model->get_area_name_by_id($params['area_id']);
				if ($areaName) {
					$params['area'] = $areaName;
				}

				if($_POST['followup_checked'] == 'followup') {
	          $params['himms_booking_followup_checked'] = $this->input->post('followup_checked');
	          $params['himms_booking_followup_date'] = $this->input->post('followup_date');
	          $params['himms_booking_followup_time'] = $this->input->post('followup_time');
	      }

				$registration_id = $this->Video_model->update_pre_registration($patientId, $params);
				if ($registration_id) {
					//Admin logs start
					$type        = 'vdc';
					$todayDate   = date('Y-m-d h:i:s');
					// $patientId   = $udih;

					$patientName = $params['patient'];
					$branchId    = $params['branch_id'];
					$notes       = "Admin<b> {{ADMIN_USER_NAME}} </b>has been Pre Booking the vopd with Patient UHID ID:-{$params['id']} and patient name:- {$patientName} on Date:- {$todayDate}";
					$logData     = array('branch_id' => $branchId, 'log_title' => 'Patient Video Pre Booking', 'notes' => $notes);

					$this->Logs_model->write_logs($logData);
					//admin logs end
					// $lastUhid=$this->Video_model->get_video_last_uhid($params['branch_id']);
					//   $uhidYear=substr($lastUhid, -4);
					//  if($uhidYear==date('Y')){
					//   $branchCode=substr($lastUhid,0,4);
					// 	$vopdCode = 'VOPD';
					//   $uhidNo=substr($lastUhid,4, -4)+1;
					//           $UHIDNo = sprintf("%02d", $uhidNo);
					//   $udih=$vopdCode.date('Y').$UHIDNo;
					//  }else{
					//   // $branchCode=$this->Branch_model->get_branch_code($params['branch_id']);
					// 	$vopdCode = 'VOPD';
					//   $udih=$vopdCode.date('Y')."01";
					//    }

					$patient = [
						'branch_id'     => $branchId,
						'patient_id'    => $patientId,
						'doctor_id'     => 0,
						'remark'        => html_escape($this->input->post('remark')),
						'type'          => $type,
						'added_by'   	=> $loginUserID,
						'group_id'      => $UserGroupID,
						'uhid'          => 'test',
						'status'	    => 'inactive',
						'pre_booking'	=> 'yes',
						'video_status'	=> 'open',
					];


					$patientDiagnosis = html_escape($this->input->post('patient_diagnosis'));

					if ($patientDiagnosis == 'OTHERS') {
						$patient['diagnosis'] = html_escape($this->input->post('diagnosis_other'));
					} else {
						$patient['diagnosis'] = $patientDiagnosis;
					}

					if (empty($patient['remark'])) {
						$patient['remark'] = "Pre Booking";
					}

					// $patient['patient_url'] = $this->shorturl->generateShortUrl(base_url() . 'patient/detail/' . $registration_id);
					if($_POST['lead_type'] == 'vopd' && $_POST['followup_checked'] != 'followup') {
					$patient_id             = $this->Video_model->update_video($videoId, $patient);

					$getVideoById = $this->Video_model->get_video($videoId, $patient);

					if ($videoId) {
						// if ($pkgid) {
						$encodePid   = base64_encode($videoId);
						// $paymentLink = FRONT_WEB_URL . '/patient/prebooking/' . str_replace('=', '', $encodePid);
						// $shortLink   = $this->shorturl->generateShortUrl($paymentLink);
						// $shortLink   = $shortLink ? $shortLink : '';
						$price       = html_escape($this->input->post('expert'));
						$url         = $getVideoById['patient_url'];

						$history = [
							'user_id'  => $loginUserID,
							'text'     => 'Revisited',
							'video_id' => $videoId,
						];

						$this->Video_model->add_history($history);

						$remarkHistory = [
							'user_id'  => $loginUserID,
							'text'     => html_escape($this->input->post('remark')),
							'video_id' => $patientId,
						];
						$this->Video_model->add_remarks_history($remarkHistory);

						if (html_escape($this->input->post('amountselection')) == 'custom') {
							$price = html_escape($this->input->post('amount'));
						} else if(html_escape($this->input->post('amountselection')) == 'standard') {
							$price = 500;
						}

						$amtParams   = [
							'uhid'           => 'test',
							'video_id'       => $videoId,
							'Price'          => $price,
							'status'	     => 'unpaid',
							'patient_type'   => 'vdc',
							'pre_booking'	 => 'yes',
							// 'payment_url'    => $shortLink,
							'added_by'	     => $loginUserID,
							'group_id'       => $UserGroupID,
							'expire_date'    => date("Y-m-d H:i:s", strtotime('+30 Days')),
						];

						$payment = $this->Video_model->update_video_payment($video_payment_id, $amtParams);

						if ($payment) {
							$configArr = $this->Configuration_model->get_configuration();
							if ($configArr['sms'] == 'on') {
								$setDate = date("Y-m-d"); //echo $setDate; die;
								$message="Your Video Consultation is booked with us at $setDate. Please confirm your address to click on the link $url. Thanks Team Hiims";
								$mobile = $params['contact_number'];
								$tempId=1007608928999689381;
								$sender = 'HIIMSH';
								$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);

								$smsParams = [
									'title' => 'Revisit VOPD Creation by Agent',
									'user_id' => $loginUserID,
									'text' => $message,
									'pre_registration_id' => $patientId,
								];

								$this->Video_model->add_sms_history($smsParams);
							}
						}
						// }
					}
				}

				if($_POST['lead_type'] == 'vopd' || $_POST['followup_checked'] == 'followup') {
	        $getAgentData = $this->Video_model->get_agent_data($loginUserID);
	        // print('<pre>');
	        // print_r($getAgentData);
	        // print('</pre>'); die;
	        if($getAgentData) {
	          $hAgentID = $getAgentData['email'];
	        } else {
	          $hAgentID = "";
	        }
	        $getGender = html_escape($this->input->post('gender'));
	        if($getGender == "Male") {
	            $gender = "Male";
	        } else {
	            $gender = "Female";
	        }

	        $pushOrder = array(
	          "incoming_No" => html_escape($this->input->post('contact_number')),
	          "contact_No" => html_escape($this->input->post('contact_number')),
	          "alternate_No" => html_escape($this->input->post('alternate_number')),
	          "customer_FName" => html_escape($this->input->post('patient')),
	          "customer_LName" => "",
	          "email" => html_escape($this->input->post('email_address')),
	          "address" => html_escape($this->input->post('address')),
	          "landmark" => html_escape($this->input->post('landmark')),
	          "areA_ID" => html_escape($this->input->post('area')),
	          "gender" => $gender,
	          "disposition_ID" => html_escape($this->input->post('branch_clinic_disposition_2')),
	          "remarks" => html_escape($this->input->post('remark')),
	          "h_AGENT_ID" => $hAgentID,
	          "dob" => "",
	          "salE_ID" => 0,
	          "height" => html_escape($this->input->post('height')),
	          "weight" => html_escape($this->input->post('weight')),
	          "age" => html_escape($this->input->post('patient_age')),
	          "problems" => html_escape($this->input->post('problems')),
	          "symptoms" => html_escape($this->input->post('symptoms'))
	        );
	        // print('<pre>');
	        // print_r($pushOrder);
	        // print('</pre>'); die;
	        $himmsBooking = $this->Kansoft_api_model->push_hiims_booking($pushOrder);
	        // echo json_encode($himmsBooking); die;
	        $data = json_encode($himmsBooking);
	        $data = json_decode($data);
	        $kensoftApiMessage = $data->message;
	        if($kensoftApiMessage == "Clinic Visit Already exists") {
	          $getApiError = "<p style='color:red;'>Clinic Visit Want Already exists</p>";
	        } else {
	          $getApiError = "";
	        }
	      }

					$this->session->set_flashdata('success', 'Patient Video Consultation with Enquiry No: '.$patientId.' Added Successfully<br>'.$getApiError);
					redirect('team/vopd');
				}
			} elseif ($_POST['lead_type'] == 'order') {

				// echo "check validation"; die;
							// $alreadyOrderExists = $this->Video_model->check_order_status_delivered($_POST['contact_number'], 'delivered');
							// if ($alreadyOrderExists) {
				      //   $this->session->set_flashdata('warning', 'Order already Created');
				      //   redirect('team/vopd/create');
				      // }

							$branchId = $this->input->post('branch_id');
							$branchDeatil = $this->Branch_model->get_branch($branchId);
							$selectedMedicineID = html_escape($this->input->post('selected_medicine_id'));
							$selectedQty = html_escape($this->input->post('selected_qty'));
							$whatsAppNu = html_escape($this->input->post('whatsapp_no'));


							if ($this->input->post('same_as_contact')) {
								$whatsAppNu = html_escape($this->input->post('contact_number'));
							}
							$orderArr1 = array();
							foreach ($selectedMedicineID as $key => $medicineID) {
								$orderArr2 = array('medicine_id' => $medicineID, 'quantity' => $selectedQty[$key]);
								$orderArray[] = array_merge($orderArr1, $orderArr2);
							}

							if(!empty($this->input->post('order_date'))) {
								$createdAt = $this->input->post('order_date') . ' ' . $this->input->post('order_time');
							} else {
								$createdAt = date("Y-m-d H:i:s", strtotime(date("Y-m-d H:i:s")));
							}

							$order = array();
							$order['branch_id'] = $this->input->post('branch_id');
							$order['patient_admit_type'] = $this->input->post('patient_admit_type');
							$order['doctor_name'] = $this->input->post('doctor_name');
							$order['contact_no'] = $this->input->post('contact_number');
							$order['alternate_no'] = $this->input->post('alternate_number');
							$order['customer_fname'] = html_escape($this->input->post('prefix')) . ' ' . html_escape($this->input->post('patient'));
							$order['email_address'] = $this->input->post('email_address');
							$order['address'] = $this->input->post('address');
							$order['state'] = $this->input->post('state');
							$order['district'] = $this->input->post('district');
							$order['tehsil'] = $this->input->post('tehsil');
							$order['area'] = $this->input->post('area');
							$order['area_id'] = $this->input->post('area');
							$order['pin_code'] = $this->input->post('pin_code');
							$order['gender'] = $this->input->post('gender');
							$order['dob'] = $this->input->post('dob');
							$order['age'] = $this->input->post('patient_age');
							$order['landmark'] = $this->input->post('landmark');
							$order['remark'] = $this->input->post('remark');
							$order['disposition_remark'] = $this->input->post('disposition_remark');
							$order['symptoms'] = $this->input->post('symptoms');
							$order['problem'] = $this->input->post('problems');
							$order['discount'] = $this->input->post('discount') ? $this->input->post('discount') : 0;
							$order['order_price'] = $this->input->post('order_total');
							$order['discount_approved_by'] = $this->input->post('discount_approved_by');
							$order['delivery_charges'] = $this->input->post('delivery_charge') ? $this->input->post('delivery_charge') : 0;
							$order['transactionid'] = $this->input->post('transaction_id');
							$order['payment_mode'] = $this->input->post('payment_mode');
							$order['payment_method'] = $this->input->post('payment_method');
							$order['payment_date'] = $this->input->post('transation_date');
							$order['warehouse_id'] = $branchDeatil['branch_id'];
							$order['order_detail'] = serialize($orderArray);
							$order['order_type'] = $this->input->post('order_type') ?? 'cod';
							$order['created_at'] = $createdAt;

							if($this->input->post('order_type') == "advance_amount") {
								$order['advance_amount'] = $this->input->post('order_advance_payment');
							}

							$areaName = $this->Order_model->get_area_name_by_areaid($order['area']);
							if ($areaName) {
								$order['area'] = $areaName;
							}

							$cartorderId = $this->Order_model->add_order_to_cart($order);
							if ($cartorderId > 0) {
								$orderId = "hiims" . date('d') . "_" . $cartorderId;
								$this->session->set_flashdata('success', 'Product Added successfully| Please Review and Confirm the order');
								redirect('team/vopd/confirm_order/' . $orderId);
							}
			} else {
				$whatsAppNu = html_escape($this->input->post('whatsapp_no'));
				if ($this->input->post('same_as_contact')) {
					$whatsAppNu = html_escape($this->input->post('contact_number'));
				}
				$amount = !empty($this->input->post('advance_payment')) ? $this->input->post('advance_payment') : $this->input->post('advance_payment_himms');
				if(($this->input->post('lead_type') == "himms" && $this->input->post('followup_checked') != "followup") || ($this->input->post('lead_type') == "clinic" && $this->input->post('reffer_to_opd_type') != "clinic_address_given" && $this->input->post('followup_checked') != "followup")) {
	        $paymentMethod = null;
	        $paymentStatus = 'unpaid';
	        $paymentMode = null;
	      } else if($this->input->post('lead_type') == "himms" && $this->input->post('followup_checked') == "followup") {
	        $paymentMethod = null;
	        $paymentStatus = null;
	        $paymentMode = null;
	      } else if($this->input->post('lead_type') == "clinic" && $this->input->post('followup_checked') == "followup") {
	        $paymentMethod = null;
	        $paymentStatus = null;
	        $paymentMode = null;
	      } else if($this->input->post('lead_type') == "clinic" && $this->input->post('reffer_to_opd_type') == "clinic_address_given") {
	        $paymentMethod = null;
	        $paymentStatus = null;
	        $paymentMode = null;
	      } else {
	        $paymentMethod = null;
	        $paymentStatus = null;
	        $paymentMode = null;
	      }

				if(!empty($_POST['reffer_to_opd_type'])) {
	        $refferToOpdType = html_escape($this->input->post('reffer_to_opd_type'));
	      } else {
	        $refferToOpdType = null;
	      }

				if(!empty($this->input->post('date_app'))) {
					$getAppointmentDate = html_escape($this->input->post('date_app'));
				} else {
					$getAppointmentDate = null;
				}
	      $getAppointmentTime = html_escape($this->input->post('time_slot'));

				$params = array(
					'branch_id' => html_escape($this->input->post('branch_id')),
					'clinic_branch_id' => html_escape($this->input->post('clinic_branch')),
					'prefix' => html_escape($this->input->post('prefix')),
					'patient' => html_escape($this->input->post('patient')),
					'doctor_id' => html_escape($this->input->post('doctor_id')) ?? 0,
					'parent_name' => html_escape($this->input->post('parent_name')),
					'gender' => html_escape($this->input->post('gender')),
					'age' => html_escape($this->input->post('patient_age')),
					// 'contact_number' => html_escape($this->input->post('contact_number')),
					'whatsapp_no'       => $whatsAppNu,
					'alternate_number'       => html_escape($this->input->post('alternate_number')),
					'email_address' => html_escape($this->input->post('email_address')),
					'pin_code' => html_escape($this->input->post('pin_code')),
					'address' => html_escape($this->input->post('address')),
					'area_id' => html_escape($this->input->post('area')),
					'tehsil' => html_escape($this->input->post('tehsil')),
					'city' => html_escape($this->input->post('city')),
					'state' => html_escape($this->input->post('state')),
					'country' => html_escape($this->input->post('country')),
					'marital_status' => html_escape($this->input->post('marital_status')),
					'addiction' => serialize($this->input->post('addiction')),
					'patient_type' => html_escape($this->input->post('patient_type')),
					'patient_sub_type' => html_escape($this->input->post('patient_sub_type')),
					'benificiary_id' => html_escape($this->input->post('benificiary_id')),
					'insurance_company' => html_escape($this->input->post('insurance_company')),
					'ayush_covered' => html_escape($this->input->post('ayush_covered')),
					'added_by'	=> $loginUserID,
					'blood_group' => html_escape($this->input->post('blood_group')),
					'allergies' => html_escape($this->input->post('allergies')),
					'surgeries' => html_escape($this->input->post('surgeries')),
					'diet_type' => html_escape($this->input->post('diet_type')),
					'height' => html_escape($this->input->post('height')),
					'weight' => html_escape($this->input->post('weight')),
					'symptoms' => html_escape($this->input->post('symptoms')),
					'problems' => html_escape($this->input->post('problems')),
					'landmark' => html_escape($this->input->post('landmark')),
					'referral' => html_escape($this->input->post('referral')),
					'diagnosis' => html_escape($this->input->post('patient_diagnosis')),
					'appointment_date' => $getAppointmentDate,
					'appointment_time' => $getAppointmentTime,
					'remark' => html_escape($this->input->post('remark')),
					'price' => $amount,
					'reffer_to_opd_type' => $refferToOpdType,
					'mode'	=> $paymentMode,
					'payment_method' => $paymentMethod,
					'payment_status'	=> $paymentStatus,
				);
				$success = '';
				$params['lead_type'] = html_escape($this->input->post('lead_type'));
				if ($_POST['lead_type'] == 'himms') {
					$params['booking_type'] =  html_escape($this->input->post('type'));
					$getFollowupChecked = html_escape($this->input->post('followup_checked'));
					if($getFollowupChecked == "followup") {
						$params['himms_booking_followup_checked'] = html_escape($this->input->post('followup_checked'));
						$params['himms_booking_followup_date'] = html_escape($this->input->post('followup_date'));
						$params['himms_booking_followup_time'] = html_escape($this->input->post('followup_time'));
					}

					// $success = 'Patient Refer to himms Revisited Successfully';
				} elseif ($_POST['lead_type'] == 'clinic') {
					$params['booking_type'] =  html_escape($this->input->post('reffer_to_opd_type'));
	        $getFollowupChecked = html_escape($this->input->post('followup_checked'));
	        if($getFollowupChecked == "followup") {
	          $params['himms_booking_followup_checked'] = html_escape($this->input->post('followup_checked'));
	          $params['himms_booking_followup_date'] = html_escape($this->input->post('followup_date'));
	          $params['himms_booking_followup_time'] = html_escape($this->input->post('followup_time'));
	        }
	        // $success = 'Refer to Opd Added Successfully';
				} elseif ($_POST['lead_type'] == 'clinic' && $_POST['reffer_to_opd_type'] == "clinic_address_given") {
						// $success = 'Address Successfully sent.';
				} elseif ($_POST['lead_type'] == 'himmsHome') {
					// $success = 'Refer to himms@home Added Successfully';
					$params['booking_type'] =  'Himms@home';
				} elseif ($_POST['lead_type'] == 'Enquiry' || $_POST['lead_type'] == 'Followup') {
					$success = '' . $_POST['lead_type'] . ' Revisited Successfully';

					$enqtype = $_POST['lead_type'] == 'Enquiry' ? html_escape($this->input->post('enquiry_type')) : html_escape($this->input->post('followup_type'));
					$followupType = $this->input->post('followup_type');
					if ($_POST['lead_type'] == 'Enquiry') {
						$followTypeDecideLater = 0;
					} else {
						$followTypeDecideLater = 0;
						$followTypeCallBack = 0;
					}

					$params['enquiry_type'] = $enqtype;
					$params['follow_type_decide_later'] = $followTypeDecideLater;
					$followupType = $this->input->post('followup_type');
					if ($followupType == "Decide Later") {
						$followTypeDecideLater = 1; // 1==decided later
						if(!empty($this->input->post('decide_later_date'))) { $decideLaterDate = $this->input->post('decide_later_date'); }
						if(!empty($this->input->post('decide_later_time'))) { $decideLaterTime = $this->input->post('decide_later_time'); }
					} else if ($followupType == "Call Back") {
						$followTypeDecideLater = 2; // 2==call back
						if(!empty($this->input->post('call_back_date'))) { $callBackDate = $this->input->post('call_back_date'); }
						if(!empty($this->input->post('call_back_time'))) { $callBackTime = $this->input->post('call_back_time'); }
					} else {
						$followTypeDecideLater = 0;
						$followTypeCallBack = 0;
					}
					$params['decide_later_date'] = $decideLaterDate;
					$params['decide_later_time'] = $decideLaterTime;
					$params['call_back_date'] = $callBackDate;
					$params['call_back_time'] = $callBackTime;
				}

				if ($this->input->post('referral') == 'yes') {

					$params['doctor_id'] = html_escape($this->input->post('referral_doctor_id'));
					$params['referral_name'] = html_escape($this->input->post('referral_name'));
					$params['referral_mobile'] = html_escape($this->input->post('referral_mobile'));
					$params['source'] = html_escape($this->input->post('source'));

					$source_selected1 = html_escape($this->input->post('source_selected1'));
					$source_selected2 = html_escape($this->input->post('source_selected2'));
					$source_selected3 = html_escape($this->input->post('source_selected3'));
					if (!empty($source_selected1)) {
						$params['source_selected'] = $source_selected1;
					} elseif (!empty($source_selected2)) {
						$params['source_selected'] = $source_selected2;
					} elseif (!empty($source_selected3)) {
						$params['source_selected'] = $source_selected3;
					}
				}
				$areaName = $this->Registration_model->get_area_name_by_id($params['area_id']);
				if ($areaName) {
					$params['area'] = $areaName;
				}
				if (isset($_POST['package_id']) && !empty($_POST['package_id'])) {
					$params['package_id'] = $_POST['package_id'];
					$params['package_start_date'] = $_POST['start_date'];
					$params['package_end_date'] = $_POST['end_date'];
				}
				$registration_id = $this->Video_model->update_pre_registration($patientId, $params);

				if($registration_id) {
	        if ($_POST['lead_type'] == 'himms') {
	          $success = 'Refer to himms with Enquiry No: '.$patientId.' Updated Successfully';
	        } elseif ($_POST['lead_type'] == 'clinic') {
	          $success = 'Refer to Opd with Enquiry No: '.$patientId.' Updated Successfully';
	        } elseif ($_POST['lead_type'] == 'himmsHome') {
	          $success = 'Refer to himms@home with Enquiry No: '.$patientId.' Updated Successfully';
	        } elseif ($_POST['lead_type'] == 'clinic' && $_POST['reffer_to_opd_type'] == "clinic_address_given") {
	            $success = 'Address Successfully sent.';
	        } elseif ($_POST['lead_type'] == 'Enquiry' || $_POST['lead_type'] == 'Followup') {
	          $success = '' . $_POST['lead_type'] . ' with Enquiry No: '.$patientId.' Updated Successfully';
	        }
	      }

				$history = [
					'user_id'  => $loginUserID,
					'text'     => 'Revisited',
					'pre_registration_id' => $patientId,
				];
				$this->Video_model->add_history($history);

				$remarkHistory = [
					'user_id'  => $loginUserID,
					'text'     => html_escape($this->input->post('remark')),
					'pre_registration_id' => $patientId,
				];
				$this->Video_model->add_remarks_history($remarkHistory);

				if($registration_id && $_POST['lead_type'] == 'himms' ||  $_POST['followup_checked'] == 'followup') {
	          $getAgentData = $this->Video_model->get_agent_data($loginUserID);
	          if($getAgentData) {
	            $hAgentID = $getAgentData['email'];
	          } else {
	            $hAgentID = "";
	          }
	          $getGender = html_escape($this->input->post('gender'));
	          if($getGender == "Male") {
	              $gender = "Male";
	          } else {
	              $gender = "Female";
	          }

	          $pushOrder = array(
	            "incoming_No" => html_escape($this->input->post('contact_number')),
	            "contact_No" => html_escape($this->input->post('contact_number')),
	            "alternate_No" => html_escape($this->input->post('alternate_number')),
	            "customer_FName" => html_escape($this->input->post('patient')),
	            "customer_LName" => "",
	            "email" => html_escape($this->input->post('email_address')),
	            "address" => html_escape($this->input->post('address')),
	            "landmark" => html_escape($this->input->post('landmark')),
	            "areA_ID" => html_escape($this->input->post('area')),
	            "gender" => $gender,
	            "disposition_ID" => html_escape($this->input->post('branch_clinic_disposition_2')),
	            "remarks" => html_escape($this->input->post('remark')),
	            "h_AGENT_ID" => $hAgentID,
	            "dob" => "",
	            "salE_ID" => 0,
	            "height" => html_escape($this->input->post('height')),
	            "weight" => html_escape($this->input->post('weight')),
	            "age" => html_escape($this->input->post('patient_age')),
	            "problems" => html_escape($this->input->post('problems')),
	            "symptoms" => html_escape($this->input->post('symptoms'))
	          );
	          $himmsBooking = $this->Kansoft_api_model->push_hiims_booking($pushOrder);
	          // echo json_encode($himmsBooking); die;
	          $data = json_encode($himmsBooking);
	          $data = json_decode($data);
	          $kensoftApiMessage = $data->message;
	          if($kensoftApiMessage == "Clinic Visit Already exists") {
	            $getApiError = "<p style='color:red;'>Clinic Visit Want Already exists</p>";
	          } else {
	            $getApiError = "";
	          }
	          // echo json_encode($himmsBooking); die;
	      } else if($registration_id && ($_POST['lead_type']=="clinic" || $_POST['followup_checked'] == 'followup') && $_POST['reffer_to_opd_type'] != "clinic_address_given") {
	        // echo "clinic: ".$_POST['lead_type']; die;
	        $getAgentData = $this->Video_model->get_agent_data($loginUserID);
	        if($getAgentData) {
	          $hAgentID = $getAgentData['email'];
	        } else {
	          $hAgentID = "";
	        }
	        $getGender = html_escape($this->input->post('gender'));
	        if($getGender == "Male") {
	            $gender = "Male";
	        } else {
	            $gender = "Female";
	        }

	        $pushOrder = array(
	          "incoming_No" => html_escape($this->input->post('contact_number')),
	          "contact_No" => html_escape($this->input->post('contact_number')),
	          "alternate_No" => html_escape($this->input->post('alternate_number')),
	          "customer_FName" => html_escape($this->input->post('patient')),
	          "customer_LName" => "",
	          "email" => html_escape($this->input->post('email_address')),
	          "address" => html_escape($this->input->post('address')),
	          "landmark" => html_escape($this->input->post('landmark')),
	          "areA_ID" => html_escape($this->input->post('area')),
	          "gender" => $gender,
	          "disposition_ID" => html_escape($this->input->post('branch_clinic_disposition_2')),
	          "remarks" => html_escape($this->input->post('remark')),
	          "h_AGENT_ID" => $hAgentID,
	          "dob" => "",
	          "salE_ID" => 0,
	          "height" => html_escape($this->input->post('height')),
	          "weight" => html_escape($this->input->post('weight')),
	          "age" => html_escape($this->input->post('patient_age')),
	          "problems" => html_escape($this->input->post('problems')),
	          "symptoms" => html_escape($this->input->post('symptoms'))
	        );
	        $himmsBooking = $this->Kansoft_api_model->push_hiims_booking($pushOrder);
	        // echo json_encode($himmsBooking); die;
	        $data = json_encode($himmsBooking);
	        $data = json_decode($data);
	        $kensoftApiMessage = $data->message;
	        if($kensoftApiMessage == "Clinic Visit Already exists") {
	          $getApiError = "<p style='color:red;'>Clinic Visit Want Already exists</p>";
	        } else {
	          $getApiError = "";
	        }
	      }

				if ($registration_id && empty($this->input->post('advance_payment')) && $this->input->post('lead_type') == "himms" && $this->input->post('type') != "cure@72_hrs") {
	        // echo "advance payment: ".$this->input->post('advance_payment')."<br>";
	        // echo "without advanced payment"; die;
	          $configArr = $this->Configuration_model->get_configuration();
	          if ($configArr['sms'] == 'on') {
	            $setDate = date("Y-m-d"); //echo $setDate; die;
	            $bookingDate = $getAppointmentDate." ".$getAppointmentTime;
	            $message="Thank you for booking your HiiMS appointment with us. with appointmet ID $registration_id on $getAppointmentDate at $getAppointmentTime. So please show your appointment ID at the reception desk on reaching the hospital.";
	            $mobile = $params['contact_number'];
	            $tempId=1007493303418083944;
	            $sender = 'HIIMSH';
	            $this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);

							$smsParams = [
	              'title' => 'HiiMS Booking (without Advance payment)',
	              'user_id' => $loginUserID,
	              'text' => $message,
	              'pre_registration_id' => $patientId,
	            ];

	            $this->Video_model->add_sms_history($smsParams);
	          }
	      } else if ($registration_id && (!empty($this->input->post('advance_payment')) || !empty($this->input->post('advance_payment_himms')))) {

					$encodePid = base64_encode($patientId);
	        $frontWebUrl = 'https://web.hiims.in';
	        // $frontWebUrl = 'http://localhost/webhiims';
	        $paymentLink=$frontWebUrl.'/patient/pre_registration/'.str_replace('=', '', $encodePid);
	        // $paymentLink = FRONT_WEB_URL . '/patient/prehimmsbooking/' . str_replace('=', '', $encodePid);
	        $shortLink = $this->shorturl->generateShortUrl($paymentLink);
	        $shortLink = $shortLink ? $shortLink : '';

					$amtParams = array(
	         'uhid' => 'PRE',
	         'pre_booking_id' => $patientId,
	         'title' => "Pre Booking Amount",
	         'price' => $amount,
	         'status'	=> 'unpaid',
	         'mode'	=> null,
	         'payment_method' => null,
	         'remark' => 'Pre Booking',
	         'patient_type' => html_escape($this->input->post('type')),
	         'pre_booking' => 'yes',
	         'payment_url' => $shortLink,
	         'added_by'	=> $loginUserID,
	         'group_id' => $UserGroupID,
	         'expire_date' => date("Y-m-d H:i:s", strtotime('+24 hours')),
	        );
					$getPatientPayment = $this->Payment_model->get_patient_pre_booking_payment($patientId);
					// print('<pre>');
					// print_r($getPatientPayment);
					// print('</pre>'); die;
					if($getPatientPayment) {
						$patientPaymentID = $getPatientPayment['id'];
						$payment = $this->Payment_model->update_patient_payment($patientPaymentID,$amtParams);
					} else {
						$payment = $this->Payment_model->add_patient_payment($amtParams);
					}


					$amtParams = array(
						'payment_url' => $shortLink,
					);

					$payment = $this->Video_model->update_pre_registration($patientId, $amtParams);
					if ($payment) {
						$configArr = $this->Configuration_model->get_configuration();
						if ($configArr['sms'] == 'on') {
							$setDate = date("Y-m-d"); //echo $setDate; die;
							$bookingDate = $getAppointmentDate." ".$getAppointmentTime;
							$amountAndShortLink = $amount." ".$shortLink;
	            $message="Thank you for booking your Hiims appointment with us. Your appointment is confirmed with appointment ID $registration_id on $bookingDate. So please process the advance payment Rs $amountAndShortLink for confirm the booking. Thanks team Hiims";
	            $mobile = $params['contact_number'];
	            $tempId=1007986847639013938;
	            $sender = 'HIIMSH';
							$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);

							$smsParams = [
	              'title' => 'HiiMS Booking (with Advance payment)',
	              'user_id' => $loginUserID,
	              'text' => $message,
	              'pre_registration_id' => $patientId,
	            ];

	            $this->Video_model->add_sms_history($smsParams);
						}
					}
				} else if($registration_id && $this->input->post('lead_type') == "clinic" && $this->input->post('reffer_to_opd_type') != "clinic_address_given" && $this->input->post('followup_checked') != "followup") {
	        // echo $this->input->post('lead_type'); die;
					if(!empty($this->input->post('clinic_branch'))) {
	          $branchID = $this->input->post('clinic_branch');
	        } else {
	          $branchID = $this->input->post('branch_id');
	        }

	        $setBranchName = $this->Video_model->get_branch_byid($branchID);
	        $getBranchName = $setBranchName['name'];
	        $getBranchAddress =	$this->Video_model->get_branch_address_from_sms_tabel($branchID);

	        $configArr = $this->Configuration_model->get_configuration();
	        if ($configArr['sms'] == 'on') {
	          $setDate = date("Y-m-d"); //echo $setDate; die;
	          $message="You have been referred to OPD by our experts. We will get in touch with you to schedule an OPD appointment soon. Thanks Team Hiims";
	          $mobile = $params['contact_number'];
	          $tempId=1007070788230648838;
	          $sender = 'HIIMSH';
	          $this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);

						$smsParams = [
	            'title' => 'Refer to OPD',
	            'user_id' => $loginUserID,
	            'text' => $message,
	            'pre_registration_id' => $patientId,
	          ];

	          $this->Video_model->add_sms_history($smsParams);

						if(!empty($getBranchAddress['content'])) {
	            // print('<pre>');
	            // print_r($getBranchAddress);
	            // print('</pre>'); die;
	            $getSmsMessage = $getBranchAddress['content'];
	            $getSmsTemplateId = $getBranchAddress['template_id'];
	            $configArr = $this->Configuration_model->get_configuration();

	              $message=$getSmsMessage;
	              $mobile = $params['contact_number'];
	              $tempId=$getSmsTemplateId;
	              $sender = 'SHUDHI';
	              $this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);


	          }
	        }
	      } else if($registration_id && $this->input->post('lead_type') == "himms" && $this->input->post('type') == "cure@72_hrs" && $this->input->post('followup_checked') != "followup") {
	        // echo $this->input->post('type'); die;
	        // $configArr = $this->Configuration_model->get_configuration();
	        // if ($configArr['sms'] == 'on') {
	        // 	$setDate = date("Y-m-d"); //echo $setDate; die;
	        // 	$message="You have been referred to OPD by our experts. We will get in touch with you to schedule an OPD appointment soon. Thanks Team Hiims";
	        // 	$mobile = 7888604798; //$params['contact_number'];
	        // 	$tempId=1007070788230648838;
	        // 	$sender = 'HIIMSH';
	        // 	$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
	        //
	        // 	$smsParams = [
	        // 		'title' => 'Refer to OPD',
	        // 		'user_id' => $loginUserID,
	        // 		'text' => $message,
	        // 		'pre_registration_id' => $registration_id,
	        // 	];
	        //
	        // 	$this->Video_model->add_sms_history($smsParams);
	        // }
	      } else if($registration_id && $this->input->post('lead_type') == "clinic" && $this->input->post('reffer_to_opd_type') != "clinic_address_given") {
	        // echo $this->input->post('lead_type'); die;
	        $configArr = $this->Configuration_model->get_configuration();
	        if ($configArr['sms'] == 'on') {
	          $setDate = date("Y-m-d"); //echo $setDate; die;
	          $message="You have been referred to OPD by our experts. We will get in touch with you to schedule an OPD appointment soon. Thanks Team Hiims";
	          $mobile = $params['contact_number'];
	          $tempId=1007070788230648838;
	          $sender = 'HIIMSH';
	          $this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
	        }
	      } else if($registration_id && $this->input->post('lead_type') == "clinic" && $this->input->post('reffer_to_opd_type') == "clinic_address_given") {
	        $branchID = $this->input->post('clinic_branch');
	        $setBranchName = $this->Video_model->get_branch_byid($branchID);
	        $getBranchName = $setBranchName['name'];
	        $getBranchAddress =	$this->Video_model->get_branch_address_from_sms_tabel($branchID);
	        if(!empty($getBranchAddress['content'])) {
	          // print('<pre>');
	          // print_r($getBranchAddress);
	          // print('</pre>'); die;
	          $getSmsMessage = $getBranchAddress['content'];
	          $getSmsTemplateId = $getBranchAddress['template_id'];
	          $configArr = $this->Configuration_model->get_configuration();
	          if ($configArr['sms'] == 'on') {
	            $message=$getSmsMessage;
	            $mobile = $params['contact_number'];
	            $tempId=$getSmsTemplateId;
	            $sender = 'SHUDHI';
	            $this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);

							$smsParams = [
	              'title' => 'Clinic address Given',
	              'user_id' => $loginUserID,
	              'text' => $message,
	              'pre_registration_id' => $patientId,
	            ];

	            $this->Video_model->add_sms_history($smsParams);
	            // $message="We are glad to see you have booked an OPD appointment with us. Our clinic's address is $getBranchName. Please reach on time. Thanks Team Hiims.";
	            // $mobile = $params['contact_number'];
	            // $tempId=1007246611912635590;
	            // $sender = 'HIIMSH';
	            // $this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
	          }
	        }
	      } else if($registration_id && $this->input->post('lead_type') == "Enquiry") {
	          // echo "enquiry type"; die;
	          $configArr = $this->Configuration_model->get_configuration();
	          if ($configArr['sms'] == 'on') {
	            $setDate = date("Y-m-d"); //echo $setDate; die;
	            $message="Thank you for contacting us. Our team has received your enquiry and will get back to you soon. Watch: jsl1.in/Al0EC Thanks Team Hiims.";
	            $mobile = $params['contact_number'];
	            $tempId=1007609047125914607;
	            $sender = 'HIIMSH';
	            $this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);

							$smsParams = [
	              'title' => 'Enquiry Creation',
	              'user_id' => $loginUserID,
	              'text' => $message,
	              'pre_registration_id' => $patientId,
	            ];

	            $this->Video_model->add_sms_history($smsParams);
	          }
	      } else if($registration_id && $this->input->post('lead_type') == "Followup") {
	        $configArr = $this->Configuration_model->get_configuration();
	        if ($configArr['sms'] == 'on') {
	          $setDate = date("Y-m-d"); //echo $setDate; die;
	          $message="We hope you are doing well. On your request our team has created a follow-up appointment for you. Watch: jsl1.in/Al0EC\r\n";
	          $mobile = $params['contact_number'];
	          $tempId=1007341353533486459;
	          $sender = 'HIIMSH';
	          $this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);

						$smsParams = [
	            'title' => 'Follwup creation',
	            'user_id' => $loginUserID,
	            'text' => $message,
	            'pre_registration_id' => $patientId,
	          ];

	          $this->Video_model->add_sms_history($smsParams);
	        }
	      }  else if($registration_id && $_POST['lead_type'] == 'clinic' ||  $_POST['followup_checked'] == 'followup') {
	        // echo "working: ".$_POST['lead_type']; die;
	        $getAgentData = $this->Video_model->get_agent_data($loginUserID);
	        // print('<pre>');
	        // print_r($getAgentData);
	        // print('</pre>'); die;
	        if($getAgentData) {
	          $hAgentID = $getAgentData['email'];
	        } else {
	          $hAgentID = "";
	        }

	        $getGender = html_escape($this->input->post('gender'));
	        if($getGender == "Male") {
	            $gender = "Male";
	        } else {
	            $gender = "Female";
	        }

	        $pushOrder = array(
	          "incoming_No" => html_escape($this->input->post('contact_number')),
	          "contact_No" => html_escape($this->input->post('contact_number')),
	          "alternate_No" => html_escape($this->input->post('alternate_number')),
	          "customer_FName" => html_escape($this->input->post('patient')),
	          "customer_LName" => "",
	          "email" => html_escape($this->input->post('email_address')),
	          "address" => html_escape($this->input->post('address')),
	          "landmark" => html_escape($this->input->post('landmark')),
	          "areA_ID" => html_escape($this->input->post('area')),
	          "gender" => $gender,
	          "disposition_ID" => html_escape($this->input->post('branch_clinic_disposition_2')),
	          "remarks" => html_escape($this->input->post('remark')),
	          "h_AGENT_ID" => $hAgentID,
	          "dob" => "",
	          "salE_ID" => 0,
	          "height" => html_escape($this->input->post('height')),
	          "weight" => html_escape($this->input->post('weight')),
	          "age" => html_escape($this->input->post('patient_age')),
	          "problems" => html_escape($this->input->post('problems')),
	          "symptoms" => html_escape($this->input->post('symptoms'))
	        );

	        $himmsBooking = $this->Kansoft_api_model->push_hiims_booking($pushOrder);
	        // echo json_encode($himmsBooking); die;
	        $data = json_encode($himmsBooking);
	        $data = json_decode($data);
	        $kensoftApiMessage = $data->message;
	        if($kensoftApiMessage == "Clinic Visit Already exists") {
	          $getApiError = "<p style='color:red;'>Clinic Visit Want Already exists</p>";
	        } else {
	          $getApiError = "";
	        }
	      }
				$this->session->set_flashdata('success', $success."<br>".$getApiError);
				redirect('team/vopd/create');
			}
		}
		// $data['_view'] = 'team/video/revisit';
		// $this->load->view('layouts/team/body',$data);
	}


	/**
	 * Confirmed Patient Details
	 * @param $id - primary key to get record
	 *
	 */
	function confirmed($registration_id)
	{
		// echo $registration_id; die;
		$data['patient'] = $this->Video_model->get_prebooking_confirmed_patient_detail($registration_id);
		// $data['remark']     = $this->Video_model->get_prebooking_video_remarks($data['patient']['video_id']);
		$userGroupID     = $this->session->userdata('group_id');
		$view            = "team/video/confirmed_patient_details";
		// echo "<PRE>"; print_r($data['patient']);die;

		// if ($userGroupID == 11) {
		// 	$view = "team/video/doctor_assign";
		// };

		$data['_view']       = $view;
		$data['UserGroupID'] = $this->session->userdata('group_id');

		$this->load->view('layouts/team/body', $data);
	}


	/**
	 * vopd Confirmed Patient Details
	 * @param $id - primary key to get record
	 *
	 */
	function vopd_confirmed($registration_id)
	{
		// echo $registration_id; die;
		$data['patient'] = $this->Video_model->get_prebooking_vopd_confirmed_patient_detail($registration_id);
		// $data['remark']     = $this->Video_model->get_prebooking_video_remarks($data['patient']['video_id']);
		$userGroupID     = $this->session->userdata('group_id');
		$view            = "team/video/confirmed_patient_details";
		// echo "<PRE>"; print_r($data['patient']);die;

		// if ($userGroupID == 11) {
		// 	$view = "team/video/doctor_assign";
		// };

		$data['_view']       = $view;
		$data['UserGroupID'] = $this->session->userdata('group_id');

		$this->load->view('layouts/team/body', $data);
	}


	function followup() {
		$loginUserID = $this->session->userdata('id');
		$userGroupID = $this->session->userdata('group_id');
		$data['patient'] = $this->Video_model->get_followup($loginUserID,$userGroupID);
		// $data['remark']     = $this->Video_model->get_prebooking_video_remarks($data['patient']['video_id']);
		// print('<pre>');
		// print_r($data);
		// print('</pre>'); die;

		$data['_view'] = "team/video/followup";
		$this->load->view('layouts/team/body', $data);
		// if ($userGroupID == 11) {
		// 	$view = "team/video/doctor_assign";
		// };
	}


	function followup_detail($pre_reg_id)
	{
		// echo $pre_reg_id; die;
		$data['patient'] = $this->Video_model->get_followup_by_id($pre_reg_id);
		// $data['remark']     = $this->Video_model->get_prebooking_video_remarks($data['patient']['video_id']);
		$userGroupID     = $this->session->userdata('group_id');
		$view            = "team/video/followup_detail";
		// echo "<PRE>"; print_r($data['patient']);die;
		// if ($userGroupID == 10 && $data['patient'] && !$data['patient']['read_by_agent']) {
		// 	$videoId = $data['patient']['video_id'];
		// 	$this->Video_model->update_video_appointment($videoId, ['read_by_agent' => 1]);
		// }
		//
		// if ($userGroupID == 11) {
		// 	$view = "team/video/doctor_assign";
		// };

		$data['_view']       = $view;
		// $data['UserGroupID'] = $this->session->userdata('group_id');

		$this->load->view('layouts/team/body', $data);
	}


	function add_followup($pre_reg_id) {
		$data['patient'] = $this->Video_model->get_followup_by_id($pre_reg_id);
		$view            = "team/video/add_followup";
		$data['_view']       = $view;
		$this->load->view('layouts/team/body', $data);
	}


	function save_add_followup() {
		$getPatientId = html_escape($this->input->post('patient_id'));
		// echo $getPatientId; die;
		$getLeadType = html_escape($this->input->post('lead_type'));
		$video_id = html_escape($this->input->post('video_id'));
		$video_payment_id = html_escape($this->input->post('video_payment_id'));
		$loginUserID = $this->session->userdata('id');
  	$UserGroupID = $this->session->userdata('group_id');
		if(!empty($this->input->post('date_app'))) {
			$getAppointmentDate = html_escape($this->input->post('date_app'));
		} else {
			$getAppointmentDate = null;
		}

    if(!empty($this->input->post('time_slot'))) {
      $getAppointmentTime = $this->input->post('time_slot');
    }

		if($getLeadType == "vopd") {
			if($_POST['followup_checked'] != 'followup') {
				$alreadyVopd = $this->Video_model->check_vopd_already_status($_POST['contact_number'], 'closed');

	      if ($alreadyVopd) {
	        $this->session->set_flashdata('warning', 'Patient Video Pre Booking already added');
	        redirect('team/vopd/add_followup/'.$getPatientId);
	      }
		  }

      $whatsAppNu = html_escape($this->input->post('whatsapp_no'));
      if ($this->input->post('same_as_contact')) {
        $whatsAppNu = html_escape($this->input->post('contact_number'));
      }
      $amount = !empty($this->input->post('advance_payment')) ? $this->input->post('advance_payment') : $this->input->post('advance_payment_himms');

      $params = array(
        'branch_id' => html_escape($this->input->post('branch_id')),
        'prefix' => html_escape($this->input->post('prefix')),
        'patient' => html_escape($this->input->post('patient')),
        'doctor_id' => html_escape($this->input->post('doctor_id')) ?? 0,
        'parent_name' => html_escape($this->input->post('parent_name')),
        'gender' => html_escape($this->input->post('gender')),
        'age' => html_escape($this->input->post('patient_age')),
        'contact_number' => html_escape($this->input->post('contact_number')),
        'whatsapp_no'       => $whatsAppNu,
        'alternate_number' => html_escape($this->input->post('alternate_number')),
        'email_address' => html_escape($this->input->post('email_address')),
        'pin_code' => html_escape($this->input->post('pin_code')),
        'address' => html_escape($this->input->post('address')),
        'area_id' => html_escape($this->input->post('area')),
        'tehsil' => html_escape($this->input->post('tehsil')),
        'city' => html_escape($this->input->post('city')),
        'state' => html_escape($this->input->post('state')),
        'country' => html_escape($this->input->post('country')),
        'marital_status' => html_escape($this->input->post('marital_status')),
        'addiction' => serialize($this->input->post('addiction')),
        'patient_type' => html_escape($this->input->post('patient_type')),
        'patient_sub_type' => html_escape($this->input->post('patient_sub_type')),
        'benificiary_id' => html_escape($this->input->post('benificiary_id')),
        'insurance_company' => html_escape($this->input->post('insurance_company')),
        'ayush_covered' => html_escape($this->input->post('ayush_covered')),
        'added_by'	=> $loginUserID,
        'blood_group' => html_escape($this->input->post('blood_group')),
        'allergies' => html_escape($this->input->post('allergies')),
        'surgeries' => html_escape($this->input->post('surgeries')),
        'diet_type' => html_escape($this->input->post('diet_type')),
        'height' => html_escape($this->input->post('height')),
        'weight' => html_escape($this->input->post('weight')),
        'symptoms' => html_escape($this->input->post('symptoms')),
        'problems' => html_escape($this->input->post('problems')),
        'landmark' => html_escape($this->input->post('landmark')),
        'referral' => html_escape($this->input->post('referral')),
        'diagnosis' => html_escape($this->input->post('patient_diagnosis')),
        'appointment_date' => $getAppointmentDate,
        'appointment_time' => $getAppointmentTime,
        'remark' => html_escape($this->input->post('remark')),
				'booking_type' =>  html_escape($this->input->post('type')),
        'reffer_to_opd_type' => html_escape($this->input->post('reffer_to_opd_type')),
				'mode'	=> null,
        'payment_method' => null,
        'payment_status'	=> 'unpaid',
      );
      $success = '';
      $params['lead_type'] = html_escape($this->input->post('lead_type'));
      if ($this->input->post('referral') == 'yes') {

        $params['doctor_id'] = html_escape($this->input->post('referral_doctor_id'));
        $params['referral_name'] = html_escape($this->input->post('referral_name'));
        $params['referral_mobile'] = html_escape($this->input->post('referral_mobile'));
        $params['source'] = html_escape($this->input->post('source'));

        $source_selected1 = html_escape($this->input->post('source_selected1'));
        $source_selected2 = html_escape($this->input->post('source_selected2'));
        $source_selected3 = html_escape($this->input->post('source_selected3'));
        if (!empty($source_selected1)) {
          $params['source_selected'] = $source_selected1;
        } elseif (!empty($source_selected2)) {
          $params['source_selected'] = $source_selected2;
        } elseif (!empty($source_selected3)) {
          $params['source_selected'] = $source_selected3;
        }
      }
      $areaName = $this->Registration_model->get_area_name_by_id($params['area_id']);
      if ($areaName) {
        $params['area'] = $areaName;
      }

			if($_POST['followup_checked'] == 'followup') {
          $params['himms_booking_followup_checked'] = $this->input->post('followup_checked');
          $params['himms_booking_followup_date'] = $this->input->post('followup_date');
          $params['himms_booking_followup_time'] = $this->input->post('followup_time');
      }

			if($getPatientId) {
				// if($getFollowupChecked == "followup") {
          $params['himms_booking_followup_checked'] = null;
          $params['himms_booking_followup_date'] = null;
          $params['himms_booking_followup_time'] = null;
        // }
				$registration_id = $this->Video_model->update_pre_registration($getPatientId,$params);
				// echo $registration_id; die;
			} else {
				$registration_id = $this->Video_model->add_pre_registration($params);
			}

      if ($getPatientId) {
        //Admin logs start
        $type        = 'vdc';
        $todayDate   = date('Y-m-d h:i:s');
        $patientId   = $udih;

        $patientName = $params['patient'];
        $branchId    = $params['branch_id'];
        $notes       = "Admin<b> {{ADMIN_USER_NAME}} </b>has been Pre Booking the vopd with Patient UHID ID:-{$params['id']} and patient name:- {$patientName} on Date:- {$todayDate}";
        $logData     = array('branch_id' => $branchId, 'log_title' => 'Patient Video Pre Booking', 'notes' => $notes);

        $this->Logs_model->write_logs($logData);
        //admin logs end
        // $lastUhid=$this->Video_model->get_video_last_uhid($params['branch_id']);
        //   $uhidYear=substr($lastUhid, -4);
        //  if($uhidYear==date('Y')){
        //   $branchCode=substr($lastUhid,0,4);
        // 	$vopdCode = 'VOPD';
        //   $uhidNo=substr($lastUhid,4, -4)+1;
        //           $UHIDNo = sprintf("%02d", $uhidNo);
        //   $udih=$vopdCode.date('Y').$UHIDNo;
        //  }else{
        //   // $branchCode=$this->Branch_model->get_branch_code($params['branch_id']);
        // 	$vopdCode = 'VOPD';
        //   $udih=$vopdCode.date('Y')."01";
        //    }

        $patient = [
          'branch_id'     => $branchId,
          'patient_id'    => $getPatientId,
          'doctor_id'     => 0,
          'remark'        => html_escape($this->input->post('remark')),
          'type'          => $type,
          'added_by'   	=> $loginUserID,
          'group_id'      => $UserGroupID,
          'uhid'          => 'test',
          'status'	    => 'inactive',
          'pre_booking'	=> 'yes',
          'video_status'	=> 'open',
        ];


        $patientDiagnosis = html_escape($this->input->post('patient_diagnosis'));

        if ($patientDiagnosis == 'OTHERS') {
          $patient['diagnosis'] = html_escape($this->input->post('diagnosis_other'));
        } else {
          $patient['diagnosis'] = $patientDiagnosis;
        }

        if (empty($patient['remark'])) {
          $patient['remark'] = "Pre Booking";
        }

				if($_POST['lead_type'] == 'vopd' && $_POST['followup_checked'] != 'followup') {
				if($video_id) {
					$patient['patient_url'] = $this->shorturl->generateShortUrl(base_url() . 'patient/detail/' . $getPatientId);
					$updateVideo = $this->Video_model->update_video($video_id, $patient);
				} else {
					$patient['patient_url'] = $this->shorturl->generateShortUrl(base_url() . 'patient/detail/' . $getPatientId);
					$patient_id = $this->Video_model->add_video($patient);
				}

				if($updateVideo) {
					$getVideoById = $this->Video_model->get_video($video_id);
					if(!empty($getVideoById['patient_url'])) {
						$getPatientUrl = $getVideoById['patient_url'];
					} else {
						$getPatientUrl = $this->shorturl->generateShortUrl(base_url() . 'patient/detail/' . $getPatientId);
					}
					$patient['patient_url'] = $getPatientUrl;
					$encodePid   = base64_encode($video_id);
          $paymentLink = FRONT_WEB_URL . '/patient/prebooking/' . str_replace('=', '', $encodePid);
          $shortLink   = $this->shorturl->generateShortUrl($paymentLink);
          $shortLink   = $shortLink ? $shortLink : '';
          $price       = html_escape($this->input->post('expert'));
          $url         = $getPatientUrl;

          $history = [
            'user_id'  => $loginUserID,
            'text'     => 'Move Followup to vopd',
            'video_id' => $video_id,
          ];

          $this->Video_model->add_history($history);

          $remarkHistory = [
            'user_id'  => $loginUserID,
            'text'     => html_escape($this->input->post('remark')),
            'video_id' => $video_id,
          ];
          $this->Video_model->add_remarks_history($remarkHistory);

          if (html_escape($this->input->post('amountselection')) == 'custom') {
            $price = html_escape($this->input->post('amount'));
          } else if(html_escape($this->input->post('amountselection')) == 'standard') {
            $price = 500;
          }

          $amtParams   = [
            'uhid'           => 'test',
            'video_id'       => $video_id,
            'Price'          => $price,
            'status'	     => 'unpaid',
            'patient_type'   => 'vdc',
            'pre_booking'	 => 'yes',
            'payment_url'    => $shortLink,
            'added_by'	     => $loginUserID,
            'group_id'       => $UserGroupID,
            'expire_date'    => date("Y-m-d H:i:s", strtotime('+30 Days')),
          ];

          $payment = $this->Video_model->update_video_payment($video_payment_id,$amtParams);

          if ($payment) {
            $configArr = $this->Configuration_model->get_configuration();
            if ($configArr['sms'] == 'on') {
              $setDate = date("Y-m-d"); //echo $setDate; die;
              $message="Your Video Consultation is booked with us at $setDate. Please confirm your address to click on the link $url. Thanks Team Hiims";
              $mobile = $params['contact_number'];
              $tempId=1007608928999689381;
              $sender = 'HIIMSH';
              $this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);

							$smsParams = [
										'title' => 'VOPD Booking',
										'user_id' => $loginUserID,
										'text' => $message,
										'video_id' => $video_id,
										'pre_registration_id' => $getPatientId,
									];

									$this->Video_model->add_sms_history($smsParams);
            }
          }
				} else if ($patient_id) {
          // if ($pkgid) {
					$patient['patient_url'] = $this->shorturl->generateShortUrl(base_url() . 'patient/detail/' . $registration_id);
					$encodePid   = base64_encode($getPatientId);
          $paymentLink = VOPD_WEB_URL . '/patient/prebooking/' . str_replace('=', '', $encodePid);
          $shortLink   = $this->shorturl->generateShortUrl($paymentLink);
          $shortLink   = $shortLink ? $shortLink : '';
          $price       = html_escape($this->input->post('expert'));
          $url         = $patient['patient_url'];

          $history = [
            'user_id'  => $loginUserID,
            'text'     => 'Move Followup to vopd',
            'video_id' => $patient_id,
          ];

          $this->Video_model->add_history($history);

          $remarkHistory = [
            'user_id'  => $loginUserID,
            'text'     => html_escape($this->input->post('remark')),
            'video_id' => $patient_id,
          ];
          $this->Video_model->add_remarks_history($remarkHistory);

          if (html_escape($this->input->post('amountselection')) == 'custom') {
            $price = html_escape($this->input->post('amount'));
          } else if(html_escape($this->input->post('amountselection')) == 'standard') {
            $price = 500;
          }

          $amtParams   = [
            'uhid'           => 'test',
            'video_id'       => $patient_id,
            'Price'          => $price,
            'status'	     => 'unpaid',
            'patient_type'   => 'vdc',
            'pre_booking'	 => 'yes',
            'payment_url'    => $shortLink,
            'added_by'	     => $loginUserID,
            'group_id'       => $UserGroupID,
            'expire_date'    => date("Y-m-d H:i:s", strtotime('+30 Days')),
          ];

          $payment = $this->Video_model->add_video_payment($amtParams);

          if ($payment) {
            $configArr = $this->Configuration_model->get_configuration();
            if ($configArr['sms'] == 'on') {
              $setDate = date("Y-m-d"); //echo $setDate; die;
              $message="Your Video Consultation is booked with us at $setDate. Please confirm your address to click on the link $url. Thanks Team Hiims";
              $mobile = $params['contact_number'];
              $tempId=1007608928999689381;
              $sender = 'HIIMSH';
              $this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);

							$smsParams = [
										'title' => 'VOPD Booking',
										'user_id' => $loginUserID,
										'text' => $message,
										'video_id' => $patient_id,
										'pre_registration_id' => $getPatientId,
									];

									$this->Video_model->add_sms_history($smsParams);
            }
          }
          // }
        }
			}

			if($_POST['lead_type'] == 'vopd' || $_POST['followup_checked'] == 'followup') {
        $getAgentData = $this->Video_model->get_agent_data($loginUserID);
        // print('<pre>');
        // print_r($getAgentData);
        // print('</pre>'); die;
        if($getAgentData) {
          $hAgentID = $getAgentData['email'];
        } else {
          $hAgentID = "";
        }
        $getGender = html_escape($this->input->post('gender'));
        if($getGender == "Male") {
            $gender = "Male";
        } else {
            $gender = "Female";
        }

        $pushOrder = array(
          "incoming_No" => html_escape($this->input->post('contact_number')),
          "contact_No" => html_escape($this->input->post('contact_number')),
          "alternate_No" => html_escape($this->input->post('alternate_number')),
          "customer_FName" => html_escape($this->input->post('patient')),
          "customer_LName" => "",
          "email" => html_escape($this->input->post('email_address')),
          "address" => html_escape($this->input->post('address')),
          "landmark" => html_escape($this->input->post('landmark')),
          "areA_ID" => html_escape($this->input->post('area')),
          "gender" => $gender,
          "disposition_ID" => html_escape($this->input->post('branch_clinic_disposition_2')),
          "remarks" => html_escape($this->input->post('remark')),
          "h_AGENT_ID" => $hAgentID,
          "dob" => "",
          "salE_ID" => 0,
          "height" => html_escape($this->input->post('height')),
          "weight" => html_escape($this->input->post('weight')),
          "age" => html_escape($this->input->post('patient_age')),
          "problems" => html_escape($this->input->post('problems')),
          "symptoms" => html_escape($this->input->post('symptoms'))
        );
        // print('<pre>');
        // print_r($pushOrder);
        // print('</pre>'); die;
        $himmsBooking = $this->Kansoft_api_model->push_hiims_booking($pushOrder);
        // echo json_encode($himmsBooking); die;
        $data = json_encode($himmsBooking);
        $data = json_decode($data);
        $kensoftApiMessage = $data->message;
        if($kensoftApiMessage == "Clinic Visit Already exists") {
          $getApiError = "<p style='color:red;'>Clinic Visit Want Already exists</p>";
        } else {
          $getApiError = "";
        }
      }

        $this->session->set_flashdata('success', 'Patient Video Consultation with Enquiry No: '.$getPatientId.' Added Successfully<br>'.$getApiError);
        redirect('team/vopd');
      }
		}	else if($getLeadType == "Enquiry" || $getLeadType == "Followup") {
			// echo $getLeadType; die;

			$whatsAppNu = html_escape($this->input->post('whatsapp_no'));
      if ($this->input->post('same_as_contact')) {
        $whatsAppNu = html_escape($this->input->post('contact_number'));
      }
      $amount = !empty($this->input->post('advance_payment')) ? $this->input->post('advance_payment') : $this->input->post('advance_payment_himms');
			$paymentMethod = null;
			$paymentStatus = null;
			$paymentMode = null;
			if(!empty(html_escape($this->input->post('date_app')))) {
				$appointmentDate = html_escape($this->input->post('date_app'));
			} else {
				$appointmentDate = null;
			}

			if(!empty(html_escape($this->input->post('time_slot')))) {
				$appointmentTime = html_escape($this->input->post('time_slot'));
			} else {
				$appointmentTime = null;
			}

			$params = array(
        'branch_id' => html_escape($this->input->post('branch_id')),
        'clinic_branch_id' => html_escape($this->input->post('clinic_branch')),
        'prefix' => html_escape($this->input->post('prefix')),
        'patient' => html_escape($this->input->post('patient')),
        'doctor_id' => html_escape($this->input->post('doctor_id')) ?? 0,
        'parent_name' => html_escape($this->input->post('parent_name')),
        'gender' => html_escape($this->input->post('gender')),
        'age' => html_escape($this->input->post('patient_age')),
        // 'contact_number' => html_escape($this->input->post('contact_number')),
        'whatsapp_no'       => $whatsAppNu,
				'alternate_number' => html_escape($this->input->post('alternate_number')),
        'email_address' => html_escape($this->input->post('email_address')),
        'pin_code' => html_escape($this->input->post('pin_code')),
        'address' => html_escape($this->input->post('address')),
        'area_id' => html_escape($this->input->post('area')),
        'tehsil' => html_escape($this->input->post('tehsil')),
        'city' => html_escape($this->input->post('city')),
        'state' => html_escape($this->input->post('state')),
        'country' => html_escape($this->input->post('country')),
        'marital_status' => html_escape($this->input->post('marital_status')),
        'addiction' => serialize($this->input->post('addiction')),
        'patient_type' => html_escape($this->input->post('patient_type')),
        'patient_sub_type' => html_escape($this->input->post('patient_sub_type')),
        'benificiary_id' => html_escape($this->input->post('benificiary_id')),
        'insurance_company' => html_escape($this->input->post('insurance_company')),
        'ayush_covered' => html_escape($this->input->post('ayush_covered')),
        'added_by'	=> $loginUserID,
        'blood_group' => html_escape($this->input->post('blood_group')),
        'allergies' => html_escape($this->input->post('allergies')),
        'surgeries' => html_escape($this->input->post('surgeries')),
        'diet_type' => html_escape($this->input->post('diet_type')),
        'height' => html_escape($this->input->post('height')),
        'weight' => html_escape($this->input->post('weight')),
        'symptoms' => html_escape($this->input->post('symptoms')),
        'problems' => html_escape($this->input->post('problems')),
        'landmark' => html_escape($this->input->post('landmark')),
        'referral' => html_escape($this->input->post('referral')),
        'diagnosis' => html_escape($this->input->post('patient_diagnosis')),
        'appointment_date' => $appointmentDate,
        'appointment_time' => $appointmentTime,
        'remark' => html_escape($this->input->post('remark')),
        'price' => $amount,
        'reffer_to_opd_type' => html_escape($this->input->post('reffer_to_opd_type')),
        'mode'	=> $paymentMode,
        'payment_method' => $paymentMethod,
        'payment_status'	=> $paymentStatus,
      );

			$enqtype = $_POST['lead_type'] == 'Enquiry' ? html_escape($this->input->post('enquiry_type')) : html_escape($this->input->post('followup_type'));
			$followupType = $this->input->post('followup_type');
			if ($followupType == "Decide Later") {
			  $followTypeDecideLater = 1; // 1==decided later
			  if(!empty($this->input->post('decide_later_date'))) { $decideLaterDate = $this->input->post('decide_later_date'); }
			  if(!empty($this->input->post('decide_later_time'))) { $decideLaterTime = $this->input->post('decide_later_time'); }
			} else if ($followupType == "Call Back") {
			  $followTypeDecideLater = 2; // 2==call back
			  if(!empty($this->input->post('call_back_date'))) { $callBackDate = $this->input->post('call_back_date'); }
			  if(!empty($this->input->post('call_back_time'))) { $callBackTime = $this->input->post('call_back_time'); }
			}

			$params['enquiry_type'] = $enqtype;
			$params['follow_type_decide_later'] = $followTypeDecideLater;
			$params['decide_later_date'] = $decideLaterDate;
			$params['decide_later_time'] = $decideLaterTime;
			$params['call_back_date'] = $callBackDate;
			$params['call_back_time'] = $callBackTime;

			$registration_id = $this->Video_model->update_pre_registration($getPatientId, $params);

			if($registration_id && $this->input->post('lead_type') == "Enquiry") {
          // echo "enquiry type"; die;
          $configArr = $this->Configuration_model->get_configuration();
          if ($configArr['sms'] == 'on') {
            $setDate = date("Y-m-d"); //echo $setDate; die;
            $message="Thank you for contacting us. Our team has received your enquiry and will get back to you soon. Watch: jsl1.in/Al0EC Thanks Team Hiims.";
            $mobile = $params['contact_number'];
            $tempId=1007609047125914607;
            $sender = 'HIIMSH';
            $this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);

						$smsParams = [
									'title' => 'Enquiry Creation',
									'user_id' => $loginUserID,
									'text' => $message,
									'pre_registration_id' => $getPatientId,
								];

						$this->Video_model->add_sms_history($smsParams);
          }
      } else if($registration_id && $this->input->post('lead_type') == "Followup") {
        $configArr = $this->Configuration_model->get_configuration();
        if ($configArr['sms'] == 'on') {
          $setDate = date("Y-m-d"); //echo $setDate; die;
          $message="We hope you are doing well. On your request our team has created a follow-up appointment for you. Watch: jsl1.in/Al0EC\r\n";
          $mobile = $params['contact_number'];
          $tempId=1007341353533486459;
          $sender = 'HIIMSH';
          $this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);

					$smsParams = [
								'title' => 'Followup Creation',
								'user_id' => $loginUserID,
								'text' => $message,
								'pre_registration_id' => $getPatientId,
							];

					$this->Video_model->add_sms_history($smsParams);
        }
      }
			$success = '' . $_POST['lead_type'] . ' Added Successfully';
			$this->session->set_flashdata('success', $success);
      redirect('team/vopd/followup_detail/'.$getPatientId);

		}	else if($getLeadType == "himms" || $getLeadType == "clinic") {
			$getFollowupChecked = html_escape($this->input->post('followup_checked'));
			$getRefferToOpdType = html_escape($this->input->post('reffer_to_opd_type'));
			$checkGreaterthan60Days = $this->Video_model->get_exist_lead_patient_registration_or_greater_than_60_days($_POST['contact_number']);
      // print('<pre>');
      // print_r($checkGreaterthan60Days);
      // print('</pre>'); //die;
      if($checkGreaterthan60Days['himms_booking_followup_checked'] != 'followup' || $checkGreaterthan60Days['reffer_to_opd_type'] != 'clinic_address_given') {
        // print('<pre>');
        // print_r($checkGreaterthan60Days);
        // print('</pre>'); die;
        $patient_registration_date = $checkGreaterthan60Days['created_at'];
        $appointment_date = $checkGreaterthan60Days['appointment_date'];
        if(!empty($patient_registration_date)) {
          $getpatientDate = date('Y-m-d', strtotime($patient_registration_date));
        } else {
          // $getpatientDate = $appointment_date;
          $getpatientDate = date('Y-m-d', strtotime($patient_registration_date));
        }
        // echo "<br>patient: ".$patient_registration_date."<br>"; die;
        $to_date = time(); // Input your date here e.g. strtotime("2014-01-02")
        // $to_date = strtotime(date('y-m-d'));
        if($checkGreaterthan60Days['lead_type'] == "himms" || $checkGreaterthan60Days['lead_type'] == "clinic") {
          $from_date = strtotime($getpatientDate);
        } else {
          $from_date = date('Y-m-d', strtotime('-60 days'));
        }
      } else {
        // echo "nott"; die;
      }
      // $from_date = strtotime($getpatientDate); //strtotime("2023-05-25");
      $day_diff = $to_date - $from_date;
      $countDays = floor($day_diff/(60*60*24));
      $followup = html_escape($this->input->post('followup_checked'));
      $getEnquiry = html_escape($this->input->post('lead_type'));
      // echo "<br>".$countDays; die;
      if($followup || $getEnquiry=="Enquiry" || $getEnquiry=="Followup" || ($this->input->post('lead_type') == "clinic" && $this->input->post('reffer_to_opd_type') == "clinic_address_given") || ($this->input->post('lead_type') == "himms" && $this->input->post('himms_booking_followup_checked') == "followup") || ($this->input->post('lead_type') == "himms" && $this->input->post('type') == "cure@72_hrs") || $this->input->post('lead_type') == "himmsHome") {

      } else {
        if($countDays<=60) {
          $patientType = array('ipd','day_care','Hiims OPD','Government OPD','Clinic OPD');

          // $patientType[] = $this->input->post('reffer_to_opd_type');
          // $patientType[] = $this->input->post('type');

          $alreadyExists = $this->Video_model->check_patient_already_exist_status($_POST['contact_number'], $patientType, $followup);
          // echo $alreadyExists; die;
          // $alreadyExists = $this->Video_model->check_patient_already_status($_POST['contact_number'], $patientType);
          // die;
          if ($alreadyExists) {
            $this->session->set_flashdata('warning', 'Patient Pre Booking already added');
            redirect('team/vopd/create');
          }
          // $this->session->set_flashdata('warning', 'Patient Pre Booking already added or lass than 60 days');
          // redirect('team/vopd/create');
        }
      }


			// if($getLeadType == "himms" && $getFollowupChecked == "followup") {
			//
			// }
			//
			// if($getLeadType == "clinic" && $getRefferToOpdType == "clinic_address_given") {
			//
			// }

			$whatsAppNu = html_escape($this->input->post('whatsapp_no'));
      if ($this->input->post('same_as_contact')) {
        $whatsAppNu = html_escape($this->input->post('contact_number'));
      }
      $amount = !empty($this->input->post('advance_payment')) ? $this->input->post('advance_payment') : $this->input->post('advance_payment_himms');
			if(($this->input->post('lead_type') == "himms" && $this->input->post('followup_checked') != "followup") || ($this->input->post('lead_type') == "clinic" && $this->input->post('reffer_to_opd_type') != "clinic_address_given" && $this->input->post('followup_checked') != "followup")) {
        $paymentMethod = null;
        $paymentStatus = 'unpaid';
        $paymentMode = null;
      } else if($this->input->post('lead_type') == "himms" && $this->input->post('followup_checked') == "followup") {
        $paymentMethod = null;
        $paymentStatus = null;
        $paymentMode = null;
      } else if($this->input->post('lead_type') == "clinic" && $this->input->post('followup_checked') == "followup") {
        $paymentMethod = null;
        $paymentStatus = null;
        $paymentMode = null;
      } else if($this->input->post('lead_type') == "clinic" && $this->input->post('reffer_to_opd_type') == "clinic_address_given") {
        $paymentMethod = null;
        $paymentStatus = null;
        $paymentMode = null;
      } else {
        $paymentMethod = null;
        $paymentStatus = null;
        $paymentMode = null;
      }

			if(!empty($_POST['reffer_to_opd_type'])) {
        $refferToOpdType = html_escape($this->input->post('reffer_to_opd_type'));
      } else {
        $refferToOpdType = null;
      }

			if(!empty($this->input->post('date_app'))) {
				$getAppointmentDate = html_escape($this->input->post('date_app'));
			} else {
				$getAppointmentDate = null;
			}
      $getAppointmentTime = html_escape($this->input->post('time_slot'));

      $params = array(
        'branch_id' => html_escape($this->input->post('branch_id')),
        'clinic_branch_id' => html_escape($this->input->post('clinic_branch')),
        'prefix' => html_escape($this->input->post('prefix')),
        'patient' => html_escape($this->input->post('patient')),
        'doctor_id' => html_escape($this->input->post('doctor_id')) ?? 0,
        'parent_name' => html_escape($this->input->post('parent_name')),
        'gender' => html_escape($this->input->post('gender')),
        'age' => html_escape($this->input->post('patient_age')),
        'contact_number' => html_escape($this->input->post('contact_number')),
        'whatsapp_no'       => $whatsAppNu,
				'alternate_number' => html_escape($this->input->post('alternate_number')),
        'email_address' => html_escape($this->input->post('email_address')),
        'pin_code' => html_escape($this->input->post('pin_code')),
        'address' => html_escape($this->input->post('address')),
        'area_id' => html_escape($this->input->post('area')),
        'tehsil' => html_escape($this->input->post('tehsil')),
        'city' => html_escape($this->input->post('city')),
        'state' => html_escape($this->input->post('state')),
        'country' => html_escape($this->input->post('country')),
        'marital_status' => html_escape($this->input->post('marital_status')),
        'addiction' => serialize($this->input->post('addiction')),
        'patient_type' => html_escape($this->input->post('patient_type')),
        'patient_sub_type' => html_escape($this->input->post('patient_sub_type')),
        'benificiary_id' => html_escape($this->input->post('benificiary_id')),
        'insurance_company' => html_escape($this->input->post('insurance_company')),
        'ayush_covered' => html_escape($this->input->post('ayush_covered')),
        'added_by'	=> $loginUserID,
        'blood_group' => html_escape($this->input->post('blood_group')),
        'allergies' => html_escape($this->input->post('allergies')),
        'surgeries' => html_escape($this->input->post('surgeries')),
        'diet_type' => html_escape($this->input->post('diet_type')),
        'height' => html_escape($this->input->post('height')),
        'weight' => html_escape($this->input->post('weight')),
        'symptoms' => html_escape($this->input->post('symptoms')),
        'problems' => html_escape($this->input->post('problems')),
        'landmark' => html_escape($this->input->post('landmark')),
        'referral' => html_escape($this->input->post('referral')),
        'diagnosis' => html_escape($this->input->post('patient_diagnosis')),
        'appointment_date' => html_escape($this->input->post('date_app')),
        'appointment_time' => html_escape($this->input->post('time_slot')),
        'remark' => html_escape($this->input->post('remark')),
        'price' => $amount,
        'reffer_to_opd_type' => $refferToOpdType,
        'mode'	=> $paymentMode,
        'payment_method' => $paymentMethod,
        'payment_status'	=> $paymentStatus,
      );
      $success = '';
      $params['lead_type'] = html_escape($this->input->post('lead_type'));
      if ($_POST['lead_type'] == 'himms') {
        $params['booking_type'] =  html_escape($this->input->post('type'));
        $getFollowupChecked = html_escape($this->input->post('followup_checked'));
        if($getFollowupChecked == "followup") {
          $params['himms_booking_followup_checked'] = html_escape($this->input->post('followup_checked'));
          $params['himms_booking_followup_date'] = html_escape($this->input->post('followup_date'));
          $params['himms_booking_followup_time'] = html_escape($this->input->post('followup_time'));
        }

        // $success = 'Patient Refer to himms Revisited Successfully';
      } else if ($_POST['lead_type'] == 'clinic') {
				$params['booking_type'] =  html_escape($this->input->post('reffer_to_opd_type'));
				$getFollowupChecked = html_escape($this->input->post('followup_checked'));
				if($getFollowupChecked == "followup") {
					$params['himms_booking_followup_checked'] = html_escape($this->input->post('followup_checked'));
					$params['himms_booking_followup_date'] = html_escape($this->input->post('followup_date'));
					$params['himms_booking_followup_time'] = html_escape($this->input->post('followup_time'));
				}
				// $success = 'Refer to Opd Added Successfully';
      } elseif ($_POST['lead_type'] == 'clinic' && $_POST['reffer_to_opd_type'] == "clinic_address_given") {
					// $success = 'Address Successfully sent.';
			} elseif ($_POST['lead_type'] == 'himmsHome') {
        // $success = 'Refer to himms@home Added Successfully';
        $params['booking_type'] =  'Himms@home';
      } elseif ($_POST['lead_type'] == 'Enquiry' || $_POST['lead_type'] == 'Followup') {
        $success = '' . $_POST['lead_type'] . ' Revisited Successfully';

        $enqtype = $_POST['lead_type'] == 'Enquiry' ? html_escape($this->input->post('enquiry_type')) : html_escape($this->input->post('followup_type'));
        $followupType = $this->input->post('followup_type');
        if ($_POST['lead_type'] == 'Enquiry') {
          $followTypeDecideLater = 0;
        } else {
          $followTypeDecideLater = 0;
          $followTypeCallBack = 0;
        }

        $params['enquiry_type'] = $enqtype;
        $params['follow_type_decide_later'] = $followTypeDecideLater;
        $followupType = $this->input->post('followup_type');
        if ($followupType == "Decide Later") {
          $followTypeDecideLater = 1; // 1==decided later
          if(!empty($this->input->post('decide_later_date'))) { $decideLaterDate = $this->input->post('decide_later_date'); }
          if(!empty($this->input->post('decide_later_time'))) { $decideLaterTime = $this->input->post('decide_later_time'); }
        } else if ($followupType == "Call Back") {
          $followTypeDecideLater = 2; // 2==call back
          if(!empty($this->input->post('call_back_date'))) { $callBackDate = $this->input->post('call_back_date'); }
          if(!empty($this->input->post('call_back_time'))) { $callBackTime = $this->input->post('call_back_time'); }
        } else {
          $followTypeDecideLater = 0;
          $followTypeCallBack = 0;
        }
        $params['decide_later_date'] = $decideLaterDate;
        $params['decide_later_time'] = $decideLaterTime;
        $params['call_back_date'] = $callBackDate;
        $params['call_back_time'] = $callBackTime;
      }

      if ($this->input->post('referral') == 'yes') {

        $params['doctor_id'] = html_escape($this->input->post('referral_doctor_id'));
        $params['referral_name'] = html_escape($this->input->post('referral_name'));
        $params['referral_mobile'] = html_escape($this->input->post('referral_mobile'));
        $params['source'] = html_escape($this->input->post('source'));

        $source_selected1 = html_escape($this->input->post('source_selected1'));
        $source_selected2 = html_escape($this->input->post('source_selected2'));
        $source_selected3 = html_escape($this->input->post('source_selected3'));
        if (!empty($source_selected1)) {
          $params['source_selected'] = $source_selected1;
        } elseif (!empty($source_selected2)) {
          $params['source_selected'] = $source_selected2;
        } elseif (!empty($source_selected3)) {
          $params['source_selected'] = $source_selected3;
        }
      }
      $areaName = $this->Registration_model->get_area_name_by_id($params['area_id']);
      if ($areaName) {
        $params['area'] = $areaName;
      }
      if (isset($_POST['package_id']) && !empty($_POST['package_id'])) {
        $params['package_id'] = $_POST['package_id'];
        $params['package_start_date'] = $_POST['start_date'];
        $params['package_end_date'] = $_POST['end_date'];
      }
      $registration_id = $this->Video_model->update_pre_registration($getPatientId, $params);

			if($registration_id) {
        if ($_POST['lead_type'] == 'himms') {
          $success = 'Refer to himms with Enquiry No: '.$getPatientId.' Added Successfully';
        } elseif ($_POST['lead_type'] == 'clinic') {
          $success = 'Refer to Opd with Enquiry No: '.$getPatientId.' Added Successfully';
        } elseif ($_POST['lead_type'] == 'himmsHome') {
          $success = 'Refer to himms@home with Enquiry No: '.$getPatientId.' Added Successfully';
        } elseif ($_POST['lead_type'] == 'clinic' && $_POST['reffer_to_opd_type'] == "clinic_address_given") {
            $success = 'Address Successfully sent.';
        } elseif ($_POST['lead_type'] == 'Enquiry' || $_POST['lead_type'] == 'Followup') {
          $success = '' . $_POST['lead_type'] . ' with Enquiry No: '.$getPatientId.' Added Successfully';
        }
      }

			if($registration_id && $_POST['lead_type'] == 'himms' ||  $_POST['followup_checked'] == 'followup') {
          $getAgentData = $this->Video_model->get_agent_data($loginUserID);
          if($getAgentData) {
            $hAgentID = $getAgentData['email'];
          } else {
            $hAgentID = "";
          }
          $getGender = html_escape($this->input->post('gender'));
          if($getGender == "Male") {
              $gender = "Male";
          } else {
              $gender = "Female";
          }

          $pushOrder = array(
            "incoming_No" => html_escape($this->input->post('contact_number')),
            "contact_No" => html_escape($this->input->post('contact_number')),
            "alternate_No" => html_escape($this->input->post('alternate_number')),
            "customer_FName" => html_escape($this->input->post('patient')),
            "customer_LName" => "",
            "email" => html_escape($this->input->post('email_address')),
            "address" => html_escape($this->input->post('address')),
            "landmark" => html_escape($this->input->post('landmark')),
            "areA_ID" => html_escape($this->input->post('area')),
            "gender" => $gender,
            "disposition_ID" => html_escape($this->input->post('branch_clinic_disposition_2')),
            "remarks" => html_escape($this->input->post('remark')),
            "h_AGENT_ID" => $hAgentID,
            "dob" => "",
            "salE_ID" => 0,
            "height" => html_escape($this->input->post('height')),
            "weight" => html_escape($this->input->post('weight')),
            "age" => html_escape($this->input->post('patient_age')),
            "problems" => html_escape($this->input->post('problems')),
            "symptoms" => html_escape($this->input->post('symptoms'))
          );
          $himmsBooking = $this->Kansoft_api_model->push_hiims_booking($pushOrder);
          // echo json_encode($himmsBooking); die;
          $data = json_encode($himmsBooking);
          $data = json_decode($data);
          $kensoftApiMessage = $data->message;
          if($kensoftApiMessage == "Clinic Visit Already exists") {
            $getApiError = "<p style='color:red;'>Clinic Visit Want Already exists</p>";
          } else {
            $getApiError = "";
          }
          // echo json_encode($himmsBooking); die;
      } else if($registration_id && ($_POST['lead_type']=="clinic" || $_POST['followup_checked'] == 'followup') && $_POST['reffer_to_opd_type'] != "clinic_address_given") {
        // echo "clinic: ".$_POST['lead_type']; die;
        $getAgentData = $this->Video_model->get_agent_data($loginUserID);
        if($getAgentData) {
          $hAgentID = $getAgentData['email'];
        } else {
          $hAgentID = "";
        }
        $getGender = html_escape($this->input->post('gender'));
        if($getGender == "Male") {
            $gender = "Male";
        } else {
            $gender = "Female";
        }

        $pushOrder = array(
          "incoming_No" => html_escape($this->input->post('contact_number')),
          "contact_No" => html_escape($this->input->post('contact_number')),
          "alternate_No" => html_escape($this->input->post('alternate_number')),
          "customer_FName" => html_escape($this->input->post('patient')),
          "customer_LName" => "",
          "email" => html_escape($this->input->post('email_address')),
          "address" => html_escape($this->input->post('address')),
          "landmark" => html_escape($this->input->post('landmark')),
          "areA_ID" => html_escape($this->input->post('area')),
          "gender" => $gender,
          "disposition_ID" => html_escape($this->input->post('branch_clinic_disposition_2')),
          "remarks" => html_escape($this->input->post('remark')),
          "h_AGENT_ID" => $hAgentID,
          "dob" => "",
          "salE_ID" => 0,
          "height" => html_escape($this->input->post('height')),
          "weight" => html_escape($this->input->post('weight')),
          "age" => html_escape($this->input->post('patient_age')),
          "problems" => html_escape($this->input->post('problems')),
          "symptoms" => html_escape($this->input->post('symptoms'))
        );
        $himmsBooking = $this->Kansoft_api_model->push_hiims_booking($pushOrder);
        // echo json_encode($himmsBooking); die;
        $data = json_encode($himmsBooking);
        $data = json_decode($data);
        $kensoftApiMessage = $data->message;
        if($kensoftApiMessage == "Clinic Visit Already exists") {
          $getApiError = "<p style='color:red;'>Clinic Visit Want Already exists</p>";
        } else {
          $getApiError = "";
        }
      }

			if ($registration_id && empty($this->input->post('advance_payment')) && $this->input->post('lead_type') == "himms" && $this->input->post('type') != "cure@72_hrs") {
        // echo "advance payment: ".$this->input->post('advance_payment')."<br>";
        // echo "without advanced payment"; die;
          $configArr = $this->Configuration_model->get_configuration();
          if ($configArr['sms'] == 'on') {
            $setDate = date("Y-m-d"); //echo $setDate; die;
            $bookingDate = $getAppointmentDate." ".$getAppointmentTime;
            $message="Thank you for booking your HiiMS appointment with us. with appointmet ID $getPatientId on $getAppointmentDate at $getAppointmentTime. So please show your appointment ID at the reception desk on reaching the hospital.";
            $mobile = $params['contact_number'];
            $tempId=1007493303418083944;
            $sender = 'HIIMSH';
            $this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);

            $smsParams = [
              'title' => 'HiiMS Booking (without Advance payment)',
              'user_id' => $loginUserID,
              'text' => $message,
              'pre_registration_id' => $getPatientId,
            ];

            $this->Video_model->add_sms_history($smsParams);
          }
      } else if ($registration_id && (!empty($this->input->post('advance_payment')) || !empty($this->input->post('advance_payment_himms')))) {
				// echo "with advanced payment : ".$this->input->post('advance_payment'); die;
        $encodePid = base64_encode($getPatientId);
        $frontWebUrl = 'https://web.hiims.in';
        // $frontWebUrl = 'http://localhost/webhiims';
        $paymentLink=$frontWebUrl.'/patient/pre_registration/'.str_replace('=', '', $encodePid);
        // $paymentLink = FRONT_WEB_URL . '/patient/prehimmsbooking/' . str_replace('=', '', $encodePid);
        $shortLink = $this->shorturl->generateShortUrl($paymentLink);
        $shortLink = $shortLink ? $shortLink : '';

        $amtParams = array(
         'uhid' => 'PRE',
         'pre_booking_id' => $getPatientId,
         'title' => "Pre Booking Amount",
         'price' => $amount,
         'status'	=> 'unpaid',
         'mode'	=> null,
         'payment_method' => null,
         'remark' => 'Pre Booking',
         'patient_type' => html_escape($this->input->post('type')),
         'pre_booking' => 'yes',
         'payment_url' => $shortLink,
         'added_by'	=> $loginUserID,
         'group_id' => $UserGroupID,
         'expire_date' => date("Y-m-d H:i:s", strtotime('+24 hours')),
        );

        $payment = $this->Payment_model->add_patient_payment($amtParams);
        $amtParams = array(
          'payment_url' => $shortLink,
        );
        $payment = $this->Video_model->update_pre_registration($getPatientId, $amtParams);
        if ($payment) {
          $configArr = $this->Configuration_model->get_configuration();
          if ($configArr['sms'] == 'on') {
            $setDate = date("Y-m-d"); //echo $setDate; die;
            $bookingDate = $getAppointmentDate." ".$getAppointmentTime;
            $amountAndShortLink = $amount." ".$shortLink;
            $message="Thank you for booking your Hiims appointment with us. Your appointment is confirmed with appointment ID $getPatientId on $bookingDate. So please process the advance payment Rs $amountAndShortLink for confirm the booking. Thanks team Hiims";
            $mobile = $params['contact_number'];
            $tempId=1007986847639013938;
            $sender = 'HIIMSH';
            $this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);

            $smsParams = [
              'title' => 'HiiMS Booking (with Advance payment)',
              'user_id' => $loginUserID,
              'text' => $message,
              'pre_registration_id' => $getPatientId,
            ];

            $this->Video_model->add_sms_history($smsParams);
          }
        }
      } else if($registration_id && $this->input->post('lead_type') == "clinic" && $this->input->post('reffer_to_opd_type') != "clinic_address_given" && $this->input->post('followup_checked') != "followup") {
        // echo $this->input->post('lead_type'); die;
        if(!empty($this->input->post('clinic_branch'))) {
          $branchID = $this->input->post('clinic_branch');
        } else {
          $branchID = $this->input->post('branch_id');
        }

        $setBranchName = $this->Video_model->get_branch_byid($branchID);
        $getBranchName = $setBranchName['name'];
        $getBranchAddress =	$this->Video_model->get_branch_address_from_sms_tabel($branchID);

        $configArr = $this->Configuration_model->get_configuration();
        if ($configArr['sms'] == 'on') {
          $setDate = date("Y-m-d"); //echo $setDate; die;
          $message="You have been referred to OPD by our experts. We will get in touch with you to schedule an OPD appointment soon. Thanks Team Hiims";
          $mobile = $params['contact_number'];
          $tempId=1007070788230648838;
          $sender = 'HIIMSH';
          $this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);

          $smsParams = [
            'title' => 'Refer to OPD',
            'user_id' => $loginUserID,
            'text' => $message,
            'pre_registration_id' => $getPatientId,
          ];

          $this->Video_model->add_sms_history($smsParams);

          if(!empty($getBranchAddress['content'])) {
            // print('<pre>');
            // print_r($getBranchAddress);
            // print('</pre>'); die;
            $getSmsMessage = $getBranchAddress['content'];
            $getSmsTemplateId = $getBranchAddress['template_id'];
            $configArr = $this->Configuration_model->get_configuration();

              $message=$getSmsMessage;
              $mobile = $params['contact_number'];
              $tempId=$getSmsTemplateId;
              $sender = 'SHUDHI';
              $this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);


          }
        }
      } else if($registration_id && $this->input->post('lead_type') == "himms" && $this->input->post('type') == "cure@72_hrs" && $this->input->post('followup_checked') != "followup") {
        // echo $this->input->post('type'); die;
        // $configArr = $this->Configuration_model->get_configuration();
        // if ($configArr['sms'] == 'on') {
        // 	$setDate = date("Y-m-d"); //echo $setDate; die;
        // 	$message="You have been referred to OPD by our experts. We will get in touch with you to schedule an OPD appointment soon. Thanks Team Hiims";
        // 	$mobile = 7888604798; //$params['contact_number'];
        // 	$tempId=1007070788230648838;
        // 	$sender = 'HIIMSH';
        // 	$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
        //
        // 	$smsParams = [
        // 		'title' => 'Refer to OPD',
        // 		'user_id' => $loginUserID,
        // 		'text' => $message,
        // 		'pre_registration_id' => $registration_id,
        // 	];
        //
        // 	$this->Video_model->add_sms_history($smsParams);
        // }
      } else if($registration_id && $this->input->post('lead_type') == "clinic" && $this->input->post('reffer_to_opd_type') == "clinic_address_given") {
        $branchID = $this->input->post('clinic_branch');
        $setBranchName = $this->Video_model->get_branch_byid($branchID);
        $getBranchName = $setBranchName['name'];
        $getBranchAddress =	$this->Video_model->get_branch_address_from_sms_tabel($branchID);
        if(!empty($getBranchAddress['content'])) {
          // print('<pre>');
          // print_r($getBranchAddress);
          // print('</pre>'); die;
          $getSmsMessage = $getBranchAddress['content'];
          $getSmsTemplateId = $getBranchAddress['template_id'];
          $configArr = $this->Configuration_model->get_configuration();
          if ($configArr['sms'] == 'on') {
            $message=$getSmsMessage;
            $mobile = $params['contact_number'];
            $tempId=$getSmsTemplateId;
            $sender = 'SHUDHI';
            $this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);

            $smsParams = [
              'title' => 'Clinic address Given',
              'user_id' => $loginUserID,
              'text' => $message,
              'pre_registration_id' => $getPatientId,
            ];

            $this->Video_model->add_sms_history($smsParams);

            // $message="We are glad to see you have booked an OPD appointment with us. Our clinic's address is $getBranchName. Please reach on time. Thanks Team Hiims.";
            // $mobile = $params['contact_number'];
            // $tempId=1007246611912635590;
            // $sender = 'HIIMSH';
            // $this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
          }
        }
      } else if($registration_id && $_POST['lead_type'] == 'clinic' ||  $_POST['followup_checked'] == 'followup') {
        // echo "working: ".$_POST['lead_type']; die;
        $getAgentData = $this->Video_model->get_agent_data($loginUserID);
        // print('<pre>');
        // print_r($getAgentData);
        // print('</pre>'); die;
        if($getAgentData) {
          $hAgentID = $getAgentData['email'];
        } else {
          $hAgentID = "";
        }

        $getGender = html_escape($this->input->post('gender'));
        if($getGender == "Male") {
            $gender = "Male";
        } else {
            $gender = "Female";
        }

        $pushOrder = array(
          "incoming_No" => html_escape($this->input->post('contact_number')),
          "contact_No" => html_escape($this->input->post('contact_number')),
          "alternate_No" => html_escape($this->input->post('alternate_number')),
          "customer_FName" => html_escape($this->input->post('patient')),
          "customer_LName" => "",
          "email" => html_escape($this->input->post('email_address')),
          "address" => html_escape($this->input->post('address')),
          "landmark" => html_escape($this->input->post('landmark')),
          "areA_ID" => html_escape($this->input->post('area')),
          "gender" => $gender,
          "disposition_ID" => html_escape($this->input->post('branch_clinic_disposition_2')),
          "remarks" => html_escape($this->input->post('remark')),
          "h_AGENT_ID" => $hAgentID,
          "dob" => "",
          "salE_ID" => 0,
          "height" => html_escape($this->input->post('height')),
          "weight" => html_escape($this->input->post('weight')),
          "age" => html_escape($this->input->post('patient_age')),
          "problems" => html_escape($this->input->post('problems')),
          "symptoms" => html_escape($this->input->post('symptoms'))
        );

        $himmsBooking = $this->Kansoft_api_model->push_hiims_booking($pushOrder);
        // echo json_encode($himmsBooking); die;
        $data = json_encode($himmsBooking);
        $data = json_decode($data);
        $kensoftApiMessage = $data->message;
        if($kensoftApiMessage == "Clinic Visit Already exists") {
          $getApiError = "<p style='color:red;'>Clinic Visit Want Already exists</p>";
        } else {
          $getApiError = "";
        }
      }
      $this->session->set_flashdata('success', $success."<br>".$getApiError);
      redirect('team/vopd/create');

		} else if($getLeadType == "order") {
			$alreadyOrderExists = $this->Video_model->check_order_status_delivered($_POST['contact_number'], 'delivered');
			if ($alreadyOrderExists) {
				$this->session->set_flashdata('warning', 'Order already Created');
				redirect('team/vopd/create');
			}

			$branchId = $this->input->post('branch_id');
			$branchDeatil = $this->Branch_model->get_branch($branchId);
			$selectedMedicineID = html_escape($this->input->post('selected_medicine_id'));
			$selectedQty = html_escape($this->input->post('selected_qty'));
			$whatsAppNu = html_escape($this->input->post('whatsapp_no'));


			if ($this->input->post('same_as_contact')) {
				$whatsAppNu = html_escape($this->input->post('contact_number'));
			}
			$orderArr1 = array();
			foreach ($selectedMedicineID as $key => $medicineID) {
				$orderArr2 = array('medicine_id' => $medicineID, 'quantity' => $selectedQty[$key]);
				$orderArray[] = array_merge($orderArr1, $orderArr2);
			}

			if(!empty($this->input->post('order_date'))) {
				$createdAt = $this->input->post('order_date') . ' ' . $this->input->post('order_time');
			} else {
				$createdAt = date("Y-m-d H:i:s", strtotime(date("Y-m-d H:i:s")));
			}

			$order = array();
			$order['branch_id'] = $this->input->post('branch_id');
			$order['patient_admit_type'] = $this->input->post('patient_admit_type');
			$order['doctor_name'] = $this->input->post('doctor_name');
			$order['contact_no'] = $this->input->post('contact_number');
			$order['alternate_no'] = $whatsAppNu;
			$order['customer_fname'] = html_escape($this->input->post('prefix')) . ' ' . html_escape($this->input->post('patient'));
			$order['email_address'] = $this->input->post('email_address');
			$order['address'] = $this->input->post('address');
			$order['state'] = $this->input->post('state');
			$order['district'] = $this->input->post('district');
			$order['tehsil'] = $this->input->post('tehsil');
			$order['area'] = $this->input->post('area');
			$order['area_id'] = $this->input->post('area');
			$order['pin_code'] = $this->input->post('pin_code');
			$order['gender'] = $this->input->post('gender');
			$order['dob'] = $this->input->post('dob');
			$order['age'] = $this->input->post('patient_age');
			$order['landmark'] = $this->input->post('landmark');
			$order['remark'] = $this->input->post('remark');
			$order['disposition_remark'] = $this->input->post('disposition_remark');
			$order['symptoms'] = $this->input->post('symptoms');
			$order['problem'] = $this->input->post('problems');
			$order['discount'] = $this->input->post('discount') ? $this->input->post('discount') : 0;
			$order['order_price'] = $this->input->post('order_total');
			$order['discount_approved_by'] = $this->input->post('discount_approved_by');
			$order['delivery_charges'] = $this->input->post('delivery_charge') ? $this->input->post('delivery_charge') : 0;
			$order['transactionid'] = $this->input->post('transaction_id');
			$order['payment_mode'] = $this->input->post('payment_mode');
			$order['payment_method'] = $this->input->post('payment_method');
			$order['payment_date'] = $this->input->post('transation_date');
			$order['warehouse_id'] = $branchDeatil['branch_id'];
			$order['order_detail'] = serialize($orderArray);
			$order['order_type'] = $this->input->post('order_type') ?? 'cod';
			$order['created_at'] = $createdAt;

			if($this->input->post('order_type') == "advance_amount") {
				$order['advance_amount'] = $this->input->post('order_advance_payment');
			}

			$areaName = $this->Order_model->get_area_name_by_areaid($order['area']);
			if ($areaName) {
				$order['area'] = $areaName;
			}

			$cartorderId = $this->Order_model->add_order_to_cart($order);
			if ($cartorderId > 0) {
				$orderId = "hiims" . date('d') . "_" . $cartorderId;
				$this->session->set_flashdata('success', 'Product Added successfully| Please Review and Confirm the order');
				redirect('team/vopd/confirm_order/' . $orderId);
			}
		}
		// else if($getLeadType == "clinic") {
		// 	$getRefferToOpdType = html_escape($this->input->post('reffer_to_opd_type'));
		// 	$getFollowupChecked = html_escape($this->input->post('followup_checked'));
		// 	$checkGreaterthan60Days = $this->Video_model->get_exist_lead_patient_registration_or_greater_than_60_days($_POST['contact_number']);
    //   // print('<pre>');
    //   // print_r($checkGreaterthan60Days);
    //   // print('</pre>'); //die;
    //   $patient_registration_date = $checkGreaterthan60Days['created_at'];
    //   $appointment_date = $checkGreaterthan60Days['appointment_date'];
    //   if(!empty($patient_registration_date)) {
    //     $getpatientDate = date('Y-m-d', strtotime($patient_registration_date));
    //   } else {
    //     // $getpatientDate = $appointment_date;
    //     $getpatientDate = date('Y-m-d', strtotime($patient_registration_date));
    //   }
    //   // echo "<br>patient: ".$getpatientDate."<br>";
    //   $to_date = time(); // Input your date here e.g. strtotime("2014-01-02")
    //   // $to_date = strtotime(date('y-m-d'));
    //   $from_date = strtotime($getpatientDate); //strtotime("2023-05-25");
    //   $day_diff = $to_date - $from_date;
    //   $countDays = floor($day_diff/(60*60*24));
    //   if($countDays<=60) {
    //     $patientType = array('ipd','day_care','Hiims OPD','Government OPD','Clinic OPD');
    //     $alreadyExists = $this->Video_model->check_patient_already_exist_status($_POST['contact_number'], $patientType, $followup);
    //     $this->session->set_flashdata('warning', 'Patient Pre Booking already added');
    //     redirect('team/vopd/create');
    //   }
		// 	if($getRefferToOpdType == "clinic_address_given") {
		//
		// 	}
		// }
		// $data['patient'] = $this->Video_model->get_followup_by_id($pre_reg_id);
		// $view            = "team/video/add_followup";
		// $data['_view']       = $view;
		// $this->load->view('layouts/team/body', $data);
	}


	/**
 * Sms History
 * @param $id - primary key to get record
 *
 */
function sms_history($registration_id)
{

	// $data['registration'] = $this->Video_model->get_prebooking_video_detail($registration_id);
	$data['patient']      = $this->Video_model->get_prebooking_sms_history($registration_id);
	$view                 = "team/video/sms_history";
	$data['_view']        = $view;

	$this->load->view('layouts/team/body', $data);
}


	function testSms() {
		$shortLink='https://j1i.in/sed';
  //$message="Dear $patient_name $therapy_name therapy have been completed. Please provide your valuable feedback on this Link $shortLink. Hiims";
	$setDate = date("Y-m-d"); //echo $setDate; die;
	$message="Your Video Consultation is booked with us at '.$setDate.'. Please confirm your address to click on the link $shortLink. Thanks Team Hiims";
  $mobile = 7888604798;
  $tempId=1007608928999689381;
  $sender = 'HIIMSH';
  $this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
		die('sms');
	}


	public function dialer_call_api() {
		$loginUserID = html_escape($this->session->userdata('id'));
		$userGroupID = html_escape($this->session->userdata('group_id'));
		$getAgentId = html_escape($this->input->post('agent_id'));
		$get_redirect_url = html_escape($this->input->post('redirect_url'));
		$getPatientContactNumber =html_escape($this->input->post('patient_contact_number')); //7888604798;
		//echo "login id: ".$loginUserID." group id: ".$userGroupID." agent id: ".$getAgentId." mobile: ".$getPatientContactNumber."<br>";
		$getDialerAgentAccess = $this->AgentDialerAccess_model->get_agent_access($getAgentId);
		// print('<pre>');
		// print_r($getDialerAgentAccess);
		// print('</pre>'); die;
		if(!empty($getDialerAgentAccess['id'])) {
			$getServerIpAddress = $getDialerAgentAccess['server_ip_address'];
			$getServerUsername = $getDialerAgentAccess['server_username'];
			// $dialerApiUrl = 'https://172.16.2.114:8475/CrmDial?exeUserName=agent@jeenasikho&phoneNumber=';
			// $getServerIpAddress = '112.196.108.78:8475';
			// $getServerUsername = 'agent@jeenasikho';
			// $proxyport = '8475';
			$dialerApiUrl = 'https://'.$getServerIpAddress.'/CrmDial?exeUserName='.$getServerUsername.'&phoneNumber='.$getPatientContactNumber;
			// redirect($dialerApiUrl); die;
			$ch = curl_init();

			curl_setopt($ch, CURLOPT_URL, trim($dialerApiUrl));
			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
			curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
			curl_setopt($ch, CURLOPT_HTTPHEADER, array(
							'Content-Type:application/json'
					));
			curl_setopt($ch, CURLOPT_HTTPGET, 1);
			$output = curl_exec($ch);
			$data = json_decode($output, true);
			// print_r($data);
			// echo curl_getinfo($ch) . '<br/>';
			// echo curl_errno($ch) . '<br/>';
			// echo curl_error($ch) . '<br/>';
			// die;
			if ($data !== null) {
					// Access the 'response' and 'message' elements
					$response = $data['response'];
					$message = $data['message'];
					// echo "Response: " . $response;
					// echo "Message: " . $message;
					if($response == "Success") {
							$returnUrl = site_url($get_redirect_url);
							redirect($returnUrl);
							// echo "<script>window.close();</script>";
							// redirect('https://172.16.2.114:8475/HomePage');
					} else if($response == "Faliure") {
						echo "Response: " . $response."<br>";
						echo $message;
					}
					// echo "Message: " . $message . "\n";
			} else {
					// Failed to decode JSON
					$this->session->set_flashdata('error', 'Failed to decode JSON');
					$returnUrl = site_url($get_redirect_url);
					redirect($returnUrl);
					// redirect('team/vopd/index');
			}
			// echo curl_getinfo($ch) . '<br/>';
			// echo curl_errno($ch) . '<br/>';
			// echo curl_error($ch) . '<br/>';
			curl_close($ch);

		} else {
			// echo "Sorry! Invalid Data";
			$this->session->set_flashdata('error', 'Sorry! Invalid Data');
			$returnUrl = site_url($get_redirect_url);
			redirect($returnUrl);
		}
		//
	}

}
//End of history controller
