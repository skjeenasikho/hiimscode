<?php

/**
 * Author: Hiims
 * Desc:Company Controller
 *
 */
class Discount_approval extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		$this->load->helper('url');
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library(['pagination', 'form_validation', 'Shorturl']);
		$this->load->library('Customlib');
		$this->load->library('Wp_CampaginMessage');
		$this->load->helper(array('cookie', 'url', 'comman_helper', 'datatable_helper'));
		$this->load->database();
		$this->load->model(['Discount_approval_model', 'Patient_model', 'Appointment_model', 'Logs_model', 'branch_model']);
		$this->load->model('Configuration_model');
		if (!$this->session->userdata('validated')) {
			redirect('admin/login/index');
		}
	}
	/**
	 * Index Page for this controller.
	 *@param $start - Starting of Discount approval table's index to get query
	 *
	 */
	function index()
	{   die;
		$userName = $this->session->userdata('email');
		$configuration = $this->Configuration_model->check_configuration_approval_exist($userName);
		if (empty($configuration) || $configuration['status'] == 'inactive') {
			$this->session->set_flashdata('error', 'You have no permission to access this page');
			$data['discount'] = '';
			$data['_view'] = 'admin/access_denied';
			$this->load->view('layouts/admin/body', $data);
			$this->session->set_flashdata('error', '');
		} else {
			$data['discount_data'] = $this->Discount_approval_model->get_limit_discount_approval();
			$data['_view'] = 'admin/discount_approval/index';
			$this->load->view('layouts/admin/body', $data);
		}
	}




	/**
	 * update discount aapoval
	 *@param $id - primary key to update
	 *
	 */
	function save_approval()
	{
		$userId = $this->session->userdata('id');
		$groupID = $this->session->userdata('group_id');
		$discount_id = html_escape($this->input->post('app_discount_id'));
		$params = array(
			'discount_percentage' => html_escape($this->input->post('app_discount_percentage')),
			'discount_fixed' => html_escape($this->input->post('app_discount_fixed')),
			'status' => html_escape($this->input->post('discount_status')),
			'approved_by' => $userId,
			'approved_group_id' => $groupID,
			'remark' => $this->input->post('remark')
		);

		if (isset($discount_id) && $discount_id > 0) {
			if (isset($_POST) && count($_POST) > 0) {
				$this->Discount_approval_model->update_discount_approval($discount_id, $params);
				redirect('admin/discount_approval');
			} else {
				$data = '';
				$data['_view'] = 'admin/discount_approval';
				$this->load->view('layouts/admin/body', $data);
			}
		} else {
			$data = '';
			$data['_view'] = 'admin/discount_approval';
			$this->load->view('layouts/admin/body', $data);
		}
	}

	function order()
	{
		$userName = $this->session->userdata('email');
		$configuration = $this->Configuration_model->check_configuration_approval_exist($userName);
		if (empty($configuration) || $configuration['status'] == 'inactive') {
			$this->session->set_flashdata('error', 'You have no permission to access this page');
			$data['discount'] = '';
			$this->load->view('layouts/admin/body', $data);
			$this->session->set_flashdata('error', '');
		} else {
			$data['discount_data'] = $this->Discount_approval_model->get_discount_approval_order();
			$data['_view'] = 'admin/discount_approval/order';
			$this->load->view('layouts/admin/body', $data);
		}
	}

	/**
	 * update discount aapoval
	 *@param $id - primary key to update
	 *
	 */
	function save_order_approval()
	{
		$userId = $this->session->userdata('id');
		$approved_by = $this->session->userdata('name');
		$groupID = $this->session->userdata('group_id');
		$order_id = html_escape($this->input->post('app_discount_id'));
		$params = array(
			'discount' => html_escape($this->input->post('app_discount_fixed')),
			'discount_approved_by' => $approved_by . '-' . $userId . '-' . $groupID
		);

		if (isset($order_id) && $order_id > 0) {
			if (isset($_POST) && count($_POST) > 0) {
				$status = $this->Discount_approval_model->update_order_discount_approval($order_id, $params);
				if (!empty($status)) {
					$this->session->set_flashdata('success', "$groupID Order discount approved successfully");
					redirect('admin/discount_approval/order');
				}
			} else {
				$data = '';
				$data['_view'] = 'admin/discount_approval/order';
				$this->load->view('layouts/admin/body', $data);
			}
		} else {
			$data = '';
			$data['_view'] = 'admin/discount_approval/order';
			$this->load->view('layouts/admin/body', $data);
		}
	}


	/* discount aproval New Feature */

	function discount_popup()
	{
		if (isset($_GET['id']['id']) && $_GET['id']['id']) {
			$data['patientDiscount'] = $_GET['id'];
		} else {
			$data['patientDetails'] = $_GET['id'];
		}
		$data['tier'] = $this->Discount_approval_model->get_tier(['level' => 0], true);
		$this->load->view('blocks/DiscountOnMedicine', $data);
	}

	function checkDiscountAmtOrPer($value)
	{
		$discountFixed = $this->input->post('discount_fixed');
		if (!$value && !$discountFixed) {
			$this->form_validation->set_message('checkDiscountAmtOrPer', 'Please add the discount in either the percentage or amount field.');
			return false;
		}
		return true;
	}

	public function add_patient_discount()
	{
		$this->form_validation->set_error_delimiters('<span class="text-light">', '</span>');
		$POST = htmlEscape($_POST);

		$this->form_validation->set_rules([
			['field' => 'discount_percentage', 'label' => 'Discount', 'rules' => 'callback_checkDiscountAmtOrPer'],
			// ['field' => 'discount_remark', 'label' => 'Discount Remark', 'rules' => 'required']
		]);
		if (!$this->form_validation->run()) {
			_setAlert('error_flash', validation_errors(), 1);
			return;
		}

		if (!empty($POST['discount_id'])) {
			return $this->update_patient_discount($POST);
		}

		$discountPercentage = (float) ($POST['discount_percentage'] ?? 0);
		$discountFixed = (float) ($POST['discount_fixed'] ?? 0);
		$totalAmount = (float) ($POST['total_amount'] ?? 0);
		if ($totalAmount <= 0 || ($discountPercentage <= 0 && $discountFixed <= 0)) {
			_setAlert('error_flash', 'Valid bill amount and discount are required.', 1);
			return;
		}

		$params = [
			'patient_id' => $POST['patient_discount_id'],
			'discount_type' => $POST['patient_discount_type'],
			'total_amount' => $POST['total_amount'],
			'discount_percentage' => $discountPercentage > 0 ? $discountPercentage : '',
			'discount_fixed' => $discountFixed > 0 ? $discountFixed : '',
			'patient_type' => $POST['patient_type'],
			'discount_via' => $POST['discount_via'],
			'discount_remark' => $POST['discount_remark'],
			// expired_permisson intentionally removed
		];

		if (!empty($this->Patient_model->get_patient_discount($params))) {
			_setAlert('error_flash', 'Discount already added to patient', 1);
			return;
		}

		$params['branch_id'] = getBranch();
		$params['added_by'] = _allSession('id');
		$params['group_id'] = _allSession('group_id');

		// Existing helper convention: FALSE means franchise, TRUE means non-franchise.
		$isFranchise = is_franchise_or_clinic($params['branch_id']);

		$checkDiscountAmount = $discountFixed > 0
			? $discountFixed : $totalAmount * $discountPercentage / 100;
		$checkDiscountPercentage = $discountFixed > 0
			? $discountFixed * 100 / $totalAmount : $discountPercentage;
		// Compare unrounded percentage so 10.004% is not treated as <= 10%.
		if ($checkDiscountAmount > $totalAmount || $checkDiscountPercentage > 100) {
			_setAlert('error_flash', 'Discount cannot exceed the bill amount.', 1);
			return;
		}

		$tiers = $this->Discount_approval_model->get_tier([], false);
		if (empty($tiers)) {
			_setAlert('error_flash', 'Discount approval configuration not found.', 1);
			return;
		}

		$requiredLevel = null;
		if ($isFranchise) {
			$requiredLevel = $checkDiscountPercentage <= 10 ? 2 : 3;
		} else {
			foreach ($tiers as $tier) {
				$tierLevel = (int) $tier['level'];
				$tierAmount = (float) $tier['amount'];
				$tierPercentage = (float) $tier['percentage'];
				if ($params['discount_type'] === 'product' && $tierLevel === 0) {
					$tierAmount = 500;
				}

				if ($checkDiscountAmount <= $tierAmount && $checkDiscountPercentage <= $tierPercentage) {
					$requiredLevel = $tierLevel;
					break;
				}
			}

			if ($requiredLevel === null) {
				$requiredLevel = 3;
			}
		}

		$needsManager = !$isFranchise && in_array($requiredLevel, [1, 2, 3], true);
		$needsDoctor = ($isFranchise && $requiredLevel === 2)
			|| (!$isFranchise && in_array($requiredLevel, [2, 3], true));
		$needsHeadOffice = $requiredLevel === 3;

		$manager = null;
		$doctor = null;
		$team = [];

		if ($needsManager) {
			$managers = $this->Discount_approval_model->getMoreDiscountPermission();
			if (empty($managers)) {
				_setAlert('error_flash', 'Branch Manager not configured for discount approval.', 1);
				return;
			}

			// Match branch configuration, rather than blindly taking the first row.
			foreach ($managers as $candidate) {
				if ((int) $candidate->branch_id === (int) $params['branch_id']) {
					$manager = $candidate;
					break;
				}
			}

			if (empty($manager) || empty($manager->permission_to)) {
				_setAlert('error_flash', 'Invalid Branch Manager configuration.', 1);
				return;
			}
		}

		$doctorViewOnly = !$isFranchise && $requiredLevel === 1;

		if ($needsDoctor || $doctorViewOnly) {
			$table = $params['patient_type'] === 'opd' ? 'appointment' : 'patient';
			$doctor = $this->db->select('d.id AS final_permission_to, d.email AS final_email_to, d.group_id AS final_group_to')
				->join('doctor d', "d.id = {$table}.doctor_id")
				->where("{$table}.id", $params['patient_id'])->get($table)->row();
			if (empty($doctor)) {
				_setAlert('error_flash', 'Doctor not assigned to this patient.', 1);
				return;
			}
		}

		if ($needsHeadOffice) {
			$team = $this->Discount_approval_model->get_discount_team_ids();
			$team = is_array($team) ? $team : [];
			$team = array_values(array_filter($team, function ($member) {
				return !empty($member->id) && !empty($member->email);
			}));
			if (!$team) {
				_setAlert('error_flash', 'Head Office Discount Team is not configured.', 1);
				return;
			}
		}

		$patientDetail = $params['patient_type'] === 'opd'
			? $this->Appointment_model->get_appointment($params['patient_id'])
			: $this->Patient_model->get_patient($params['patient_id']);
		if (empty($patientDetail) || empty($patientDetail['uhid'])) {
			_setAlert('error_flash', 'Patient details not found.', 1);
			return;
		}

		$message = 'Discount added to patient successfully! Please wait for Approval';
		if ($requiredLevel === 0) {
			$params['status'] = 'approved';
			$params['approved_by'] = $params['added_by'];
			$params['approved_group_id'] = $params['group_id'];
			$message = 'Discount added to patient successfully.';
		}

		// Persist the request before generating links, but rollback on DB failure.
		$this->db->trans_begin();
		$patientDiscountID = $this->Patient_model->add_patient_discount($params);
		if (!$patientDiscountID) {
			$this->db->trans_rollback();
			_setAlert('error_flash', 'Unable to save discount request.', 1);
			return;
		}

		$approvalData = [
			'patient_discount_id' => $patientDiscountID,
			'required_level' => $requiredLevel,
			'first_approver' => 0,
			'first_status' => 0,
			'first_approved_on' => null,
			'first_link' => null,
			'second_approver' => 0,
			'second_status' => 0,
			'second_approved_on' => null,
			'second_link' => null,
			'third_approved_by' => 0,
			'third_approved_on' => null,
			'third_link' => null
		];

		$patientDetailSelected = [
			'id' => $patientDetail['id'],
			'uhid' => $patientDetail['uhid'],
			'branch_id' => $patientDetail['branch_id'],
			'patient_id' => $patientDetail['patient_id'] ?? null,
			'created_at' => $patientDetail['created_at'] ?? null,
			'patient_panel' => $patientDetail['patient_panel'] ?? null,
			'patient' => ucfirst($patientDetail['patient'] ?? '')
		];

		$token = base64_encode(json_encode([
			'patientDetails' => $patientDetailSelected,
			'request_by' => _allSession(),
			'discount_details' => $params + ['discountId' => $patientDiscountID]
		]));

		$showTo = [];
		$firstActive = null;
		$thirdLinks = [];

		/*
		|--------------------------------------------------------------------------
		| Level 1: Doctor view-only access
		|--------------------------------------------------------------------------
		| Manager approves.
		| Doctor can see the request but cannot approve.
		*/

		if ($doctorViewOnly && !empty($doctor->final_permission_to)) {
			$showTo[] = (int) $doctor->final_permission_to;
		}

		if ($needsManager) {
			$requestData = [
				'id' => $manager->id,
				'branch_id' => $manager->branch_id,
				'pharma_id' => $manager->pharma_id,
				'added_by' => $manager->added_by,
				'permission_to' => $manager->permission_to,
				'group_to' => $manager->group_to,
				'email_to' => $manager->email_to
			];

			$requestTo = rawurlencode(base64_encode(json_encode($requestData)));
			$link = $this->Discount_approval_model->discountBuildSignedLink($patientDiscountID, 'manager', (int) $manager->permission_to, (int) $manager->group_to, $requestData, $token);

			$approvalData['first_approver'] = (int) $manager->permission_to;
			$approvalData['first_link'] = $link;
			$showTo[] = (int) $manager->permission_to;
			$firstActive = [
				'id' => (int) $manager->permission_to,
				'email' => $manager->email_to,
				'name' => 'Branch Manager',
				'level' => 'Branch Manager Approval',
				'link' => $link
			];
		}

		$doctorRecipient = null;
		if ($needsDoctor) {
			$doctorRecipient = [
				'id' => (int) $doctor->final_permission_to,
				'email' => $doctor->final_email_to,
				'name' => 'Doctor',
				'level' => 'Doctor Approval',
				'link' => $link
			];

			$requestData = [
				'patient_discount_id' => $patientDiscountID,
				'branch_id' => $params['branch_id'],
				'added_by' => $params['added_by'],
				'permission_to' => (int) $doctor->final_permission_to,
				'group_to' => (int) $doctor->final_group_to,
				'email_to' => $doctor->final_email_to
			];

			$requestTo = rawurlencode(base64_encode(json_encode($requestData)));
			$link = $this->Discount_approval_model->discountBuildSignedLink($patientDiscountID, 'doctor', (int) $doctor->final_permission_to, (int) $doctor->final_group_to, $requestData, $token);

			$approvalData['second_approver'] = (int) $doctor->final_permission_to;
			$approvalData['second_link'] = $link;
			$showTo[] = (int) $doctor->final_permission_to;
			if (!$needsManager) {
				$firstActive = [
					'id' => (int) $doctor->final_permission_to,
					'email' => $doctor->final_email_to,
					'name' => 'Doctor',
					'level' => 'Doctor Approval',
					'link' => $link
				];
			}
		}

		if ($needsHeadOffice) {
			foreach ($team as $member) {
				$requestData = [
					'patient_discount_id' => $patientDiscountID,
					'branch_id' => $params['branch_id'],
					'added_by' => $params['added_by'],
					'permission_to' => (int) $member->id,
					'group_to' => (int) $member->group_id,
					'email_to' => $member->email,
					'level' => 3
				];

				$requestTo = rawurlencode(base64_encode(json_encode($requestData)));
				$link = $this->Discount_approval_model->discountBuildSignedLink($patientDiscountID, 'head_office', (int) $member->id, (int) $member->group_id, $requestData, $token);

				$thirdLinks[] = ['user_id' => (int) $member->id, 'email' => $member->email, 'link' => $link];
				$showTo[] = (int) $member->id;
			}

			$approvalData['third_link'] = json_encode($thirdLinks, JSON_UNESCAPED_SLASHES);
			if (!$needsManager && !$needsDoctor) {
				$firstActive = 'head_office';
			}
		}

		if ($requiredLevel > 0) {
			$this->db->insert('patient_discount_approval', $approvalData);
			$this->db->where('id', $patientDiscountID)->update('patient_discount', [
				'show_to' => implode(',', array_unique(array_filter($showTo)))
			]);
		} else {
			/*
			|--------------------------------------------------------------------------
			| Level 0 - Self-approved visibility
			|--------------------------------------------------------------------------
			| Show in Manager and Doctor listings.
			| Do not add the Pharma/requester ID.
			| Do not create an approval record.
			*/

			// Branch Manager configured for this branch.
			$managers = $this->Discount_approval_model->getMoreDiscountPermission();

			foreach ((array) $managers as $candidate) {

				if (
					(int) ($candidate->branch_id ?? 0) ===
					(int) $params['branch_id']
				) {
					$managerId = (int) ($candidate->permission_to ?? 0);

					if ($managerId > 0) {
						$showTo[] = $managerId;
					}

					break;
				}
			}

			// Patient's assigned Doctor.
			$patientTable = $params['patient_type'] === 'opd'
				? 'appointment'
				: 'patient';

			$patientDoctor = $this->db
				->select('doctor_id')
				->get_where($patientTable, [
					'id' => $params['patient_id']
				])
				->row_array();

			$doctorId = (int) ($patientDoctor['doctor_id'] ?? 0);

			if ($doctorId > 0) {
				$showTo[] = $doctorId;
			}

			$this->db->where('id', $patientDiscountID)->update('patient_discount', [
				'show_to' => implode(',', array_unique(array_filter($showTo)))
			]);
		}

		if ($this->db->trans_status() === false) {
			$this->db->trans_rollback();
			_setAlert('error_flash', 'Could not save approval tracking.', 1);
			return;
		}

		$this->db->trans_commit();

		// Sequential delivery: notify ONLY the active first stage.
		$recipients = [];
		if ($firstActive === 'head_office') {
			foreach ($team as $member) {
				foreach ($thirdLinks as $entry) {
					if ((int) $entry['user_id'] === (int) $member->id) {
						$recipients[] = [
							'id' => (int) $member->id,
							'email' => $member->email,
							'name' => $member->name ?? 'Head Office Discount Team',
							'level' => 'Head Office Discount Team Approval',
							'link' => $entry['link']
						];
						break;
					}
				}
			}
		} elseif (is_array($firstActive)) {
			$recipients[] = $firstActive;
		}

		// Non-franchise Level 2:
		// Manager and Doctor can approve independently.
		if (
			!$isFranchise &&
			$requiredLevel === 2 &&
			!empty($doctorRecipient)
		) {
			$recipients[] = $doctorRecipient;
		}

		foreach ($recipients as $recipient) {
			if (!empty($recipient['email'])) {
				$mailData = [
					'approver_name' => $recipient['name'],
					'approval_level' => $recipient['level'],
					'patient_name' => ucfirst($patientDetail['patient']),
					'uhid' => $patientDetail['uhid'],
					'discount_type' => $params['discount_type'],
					'discount_percentage' => $params['discount_percentage'] ?: 0,
					'discount_fixed' => $params['discount_fixed'] ?: 0,
					'total_amount' => $params['total_amount'],
					'approval_link' => $recipient['link'],
					'support_phone' => '1800-123-4567',
					'support_email' => 'support@jeenasikho.com'
				];

				sendMail([
					'fromMail' => 'custcare@jeenasikho.co.in',
					'fromName' => 'Jeena Sikho',
					'toMail' => trim($recipient['email']),
					'toName' => $recipient['name'],
					'subject' => 'Discount Approval Required - UHID ' . $patientDetail['uhid'],
					'body' => 'email_templates/discount_approval.php',
					'data' => ['details' => $mailData]
				]);
			}

			createNotification(
				$recipient['id'],
				'discount_approval',
				'Discount Approval Required',
				'Discount approval required for UHID ' . $patientDetail['uhid'],
				$patientDiscountID,
				'patient_discount'
			);
		}

		$todayDate = date('Y-m-d H:i:s');
		$uhid = $patientDetail['uhid'];
		$patientId = $params['patient_id'];
		$discount = $discountPercentage > 0 ? $discountPercentage . '%' : 'RS.' . $discountFixed;
		$notes = "Admin <b>{{ADMIN_USER_NAME}}</b> has been Added discount for patient id:-{$patientId} and UHID:-<b>{$uhid}</b> and Discount on:-<b>{$params['discount_type']}</b> and discount:-<b>{$discount}</b> created on Date:- {$todayDate}";
		$this->Logs_model->write_logs([
			'branch_id' => $patientDetail['branch_id'],
			'uhid' => $uhid,
			'log_title' => 'Patient Discount Added',
			'notes' => $notes
		]);
		_setAlert('success_flash', $message, 1);
	}

	function update_patient_discount($params)
	{
		$set['discount_percentage'] = $checkDiscount = $params['discount_percentage'];

		if ($params['discount_fixed']) {
			$checkDiscount = (($params['discount_fixed'] * 100) / $params['total_amount']);
			$set['discount_fixed'] = $params['discount_fixed'];
		}

		$message = 'Discount added to patient successfully.';
		if (CHECKDISCOUNT < $checkDiscount) {
			$set['status'] = 'pending';
			$set['approved_by'] = '';
			$set['approved_group_id'] = '';
			$message = 'Discount added to patient successfully! Please wait for Approval';
		}

		$this->db->where('id', $params['discount_id'])->update('patient_discount', $set);
		_setAlert('success_flash', $message, 1);
	}

	function discountApprovalRequest()
	{
		$this->db->where('pd.expired_permisson <', date('Y-m-d H:i:s'));
		$this->db->where([
			'pd.invoice_id'        => null,
			'pd.approved_by'       => null,
			'pd.approved_group_id' => null
		]);
		$this->db->where('pd.expired_permisson IS NOT NULL', null, false);
		$result =  $this->db->count_all_results('patient_discount as pd');
		echo json_encode(['request' => $result]);
	}

	function discountApproveByManager()
	{
		$data['allBranch'] = $this->branch_model->get_all_branch();
		$data['_view'] = 'admin/discount_approval/approval_list';
		$this->load->view('layouts/admin/body', $data);
	}

	function discountApprovalList()
	{
		$startTime = microtime(true);
		$data = [];
		$list = $this->Discount_approval_model->dAListing(_allSession(), $_GET);
		$endTime = microtime(true);
		if ($list) {
			foreach ($list as $key => $value) {
				$action = "<a href='javascript:;' class='customPopup action-icon editDiscountPermission' data-branch='{$value->branch_id}' data-url='admin/Discount_approval/addPermission' data-id='{$value->id}'><i class='zmdi zmdi-edit'></i></a>";
				$permissions = '<ol class="mb-0 ps-3">';
				$permissions .= '<li>' . html_escape(trim($value->permission_to)) . '</li>';
				// $permissions .= '<li>' . html_escape(trim($value->final_permission_to)) . '</li>';
				$permissions .= '</ol>';

				$emails = '<ol class="mb-0 ps-3">';
				$emails .= '<li>' . html_escape(trim($value->email_to)) . '</li>';
				// $emails .= '<li>' . html_escape(trim($value->final_email_to)) . '</li>';
				$emails .= '</ol>';

				$data[] = [
					$key + 1 + $_GET['start'],
					$value->branchName,
					$value->pharmacist,
					$permissions,
					$emails,
					date('Y-m-d',  strtotime($value->created_at)),
					$action
				];
			}
		}

		$totalRecord = $this->Discount_approval_model->discountApprovalCountRecord(_allSession(), $_GET);

		$json_data = [
			"draw"            => intval($_GET['draw']),
			"recordsTotal"    => $totalRecord,
			"recordsFiltered" => $totalRecord,
			"data"            => $data,
			"timeTaken"       => $endTime - $startTime
		];
		echo json_encode($json_data);
	}

	function checkPermissionMobile($data)
	{
		$mobileNo = $this->input->post('mobile_no');
		$value = $this->input->post('permission_to');
		if (!$value) {
			$this->form_validation->set_message('checkPermissionMobile', 'Please Permission To and Mobile Number are required');
			return false;
		} else {
			$permission = array_filter($value);
			$mob = array_filter($mobileNo);
			if (count($value) != count($permission) || count($permission) != count($mob)) {
				$this->form_validation->set_message('checkPermissionMobile', 'Please Permission To and Mobile Number are required');
				return false;
			}
		}
		return true;
	}


	function addPermission()
	{

		if ($_SERVER['REQUEST_METHOD'] == 'POST') {
			$POST = htmlEscape($_POST);
			$rules = [
				['field' => 'branch_id', 'label' => 'Branch', 'rules' => 'required'],
				['field' => 'pharma_id', 'label' => 'Pharmacist', 'rules' => 'required'],
				['field' => 'permission_to', 'label' => 'Permission', 'rules' => 'required'],
				['field' => 'email_to', 'label' => 'Email Address', 'rules' => 'required'],
				// [ 'field' => 'final_permission_to' , 'label' => 'Second Permission', 'rules' => 'required' ],
				// [ 'field' => 'final_email_to' , 'label' => 'Second Email Address', 'rules' => 'required' ],
			];

			$this->form_validation->set_rules($rules);
			if (!$this->form_validation->run()) {
				_setAlert('error_flash', validation_errors(), 1);
			}

			$insert = [
				'branch_id' 		  => $POST['branch_id'],
				'pharma_id' 		  => $POST['pharma_id'],
				'permission_to' 	  => $POST['permission_to'],
				'email_to' 		  	  => $POST['email_to'],
				// 'final_permission_to' => $POST['final_permission_to'],
				// 'final_email_to' 	  => $POST['final_email_to'],
				'tableName' 		  => $POST['tableName'] ?? 'users',
				'finalTableName' 	  => $POST['finalTableName'] ?? 'doctor',
				'added_by' 			  => _allSession('id'),
			];

			if (!$this->Discount_approval_model->checkPharmaAdded($insert, $POST['id'] ?? '')) {
				_setAlert('error_flash', 'Pharmacist already exist. Please update', 1);
			}

			if (isset($POST['id'])) {
				$this->db->where('id', $POST['id'])->update('discount_approval', $insert);
				$message = "Permission updated successfully";
			} else {
				$this->db->insert('discount_approval', $insert);
				$message = "Permission added successfully";
			}

			_setAlert('success_flash', $message, 1);
		}

		if ($_GET['id']) {
			$data['edit'] = $this->db->where('id', $_GET['id'])->get('discount_approval')->row();
			$data['getPharmacistByBranch'] = $this->getPharmacistByBranch($data['edit']->branch_id);
		}

		$data['branch'] = $this->branch_model->get_all_branch();
		$this->load->view('admin/discount_approval/addPermission', $data);
	}

	function getPharmacistByBranch($id = 0)
	{
		$branchId = $_GET['id'];
		if ($id) {
			$branchId = $id;
		}
		if ($branchId) {

			$pharmacist = $this->db->select('id, name, emp_id as type')
				->where(['branch_id' => $branchId, 'status' => 'active'])
				->where_in('group_id', [5, 7, 8, 13, 16])->get('users')->result(); // 5, 16, 7, 17

			$permissionTo = $this->db->select('id, name, emp_id AS type, phone, email')
				->where('branch_id', $branchId)
				->where('status', 'active')
				->where_in('group_id', [2]) // not in 2, 8, 5, 16
				->get('users')->result();

			$permissionTo2 = $this->db->select("id, name, CONCAT('Dr. ', emp_id) AS type, phone, email", false)
				->where('branch_id', $branchId)
				->where('status', 'active')
				->get('doctor')
				->result();

			if ($id) {
				return ['pharmacist' => $pharmacist, 'permissionTo' => $permissionTo, 'permissionTo2' => $permissionTo2];
			}
			echo json_encode(['pharmacist' => $pharmacist, 'permissionTo' => $permissionTo, 'permissionTo2' => $permissionTo2]);
			exit();
		}

		echo json_encode(['pharmacist' => [], 'permissionTo' => [], 'permissionTo2' => []]);
		exit();
	}
}
//End of discount controller