<?php

/**
 * Author: Amirul Momenin
 * Desc:Company Controller
 *
 */
class Discount_approval extends CI_Controller
{
	protected $layout;
	protected $msg;
	public function __construct()
	{
		parent::__construct();
		$this->load->helper('url');
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->helper(array('cookie', 'url', 'comman_helper', 'datatable_helper'));
		$this->load->database();
		$this->load->model(['Discount_approval_model']);
		if (!$this->session->userdata('validated') && !in_array($this->router->fetch_method(), ['discountApprovalRequest', 'discountApproveAdminModal'])) {
			redirect('admin/login/index');
		}

		if ($this->session->userdata('login_type') == 'doctor') {
			$this->layout = 'doctor';
			$this->msg = '';
		} else {
			$this->layout = 'admin';
			$this->msg = '_flash';
		}
	}

	public function discountApproveByApprover()
	{
		$user_id = _allSession('id');
		$this->db->set(['is_read' => 1])->where(['user_id' => $user_id, 'is_read' => 0])->update('discount_notifications');

		$data['_view'] = 'discount_approval/discountApproveByAdmin';
		$this->load->view("layouts/{$this->layout}/body", $data);
	}

	public function discountApproveByAdminList()
	{
		$branchId = getBranch();
		$startTime = microtime(true);
		$login_id = _allSession('id');
		$group_id = _allSession('group_id');
		$head_office = false;
		if ($group_id == 35 || $login_id == 509 || $login_id == 2455) {
			$head_office = true;
		}
		$start  = (int) ($_GET['start'] ?? 0);
		$length = (int) ($_GET['length'] ?? 10);
		$search_text = trim($_GET['search_text']);
		$date = trim($_GET['date']);
		$list = $this->Discount_approval_model->getDiscountRequest($login_id, $head_office, $start, $length, $search_text, $date);
		$endTime = microtime(true);

		$data = [];
		if ($list) {
			foreach ($list as $key => $value) {

				if ($value['discount_percentage']) {
					$dis = $value['discount_percentage'] . '%';
				} else {
					$dis = '₹' . $value['discount_fixed'];
				}

				$action_icon = "eye";
				$status = ucfirst($value['status']);
				if ($status == 'Pending') {
					$class = "warning";
					$icon = "shine";
					$action_icon = "edit";
				} else if ($status == 'Approved') {
					$class = "success";
					$icon = "check";
				} else {
					$class = "danger";
					$icon = "close";
				}

				$action = "<a href='javascript:;' class='action-icon customPopup' data-id='{$value['id']}' data-url='Discount_approval/discountDraftBill' title='edit'><i class='zmdi zmdi-{$action_icon}'></i></a>";

				$status = "<button type='button' class='btn btn-outline-{$class} mr-0'><i class='ti-{$icon}'></i>  {$status}</button>";

				$d = [
					($_GET['start'] + 1 + $key),
					$value['patient_name'],
					$value['uhid'],
					$value['pharma_name'],
					$value['total_amount'],
					$dis,
					$value['discount_type'],
					$status,
					date("d-m-Y h:i A", strtotime($value['created_at'])),
					$action
				];

				if ($branchId <= 0) {
					$newValue = $value['branch_name'] ?: 'Admin';
					array_splice($d, 1, 0, $newValue);
				}

				$data[] = $d;
			}
		}

		$totalRecord = $this->Discount_approval_model->getDiscountRequestCount($login_id, $head_office, $search_text, $date);

		$json_data = [
			"draw"            => intval($_GET['draw']),
			"recordsTotal"    => $totalRecord,
			"recordsFiltered" => $totalRecord,
			"data"            => $data,
			"timeTaken"       => $endTime - $startTime
		];
		echo json_encode($json_data);
	}

	private function discountCurrentStage(array $a, $isFranchise = false)
	{
		// Assignment columns, not numeric level, determine the required sequence.
		if ((int)($a['first_approver'] ?? 0) > 0) {
			if ((int)$a['first_status'] === 2) return null;
			if ((int)$a['first_status'] === 0) return 'manager';
		}
		if ((int)($a['second_approver'] ?? 0) > 0) {
			if ((int)$a['second_status'] === 2) return null;
			if ((int)$a['second_status'] === 0) return 'doctor';
		}
		if ($this->discountHeadOfficeMembers($a) && empty($a['third_approved_on'])) return 'head_office';
		return null;
	}

	private function discountEmailAuthorized(
		$id,
		$stage,
		$approver,
		$group,
		$expires,
		$signature
	) {
		$id = (int) $id;
		$approver = (int) $approver;
		$group = (int) $group;
		$expires = (int) $expires;
		$stage = (string) $stage;
		$signature = (string) $signature;

		/*
		|--------------------------------------------------------------------------
		| Basic validation
		|--------------------------------------------------------------------------
		*/

		if (
			$id <= 0 ||
			$approver <= 0 ||
			$expires <= time() ||
			$expires > time() + 86400 ||
			!in_array(
				$stage,
				['manager', 'doctor', 'head_office'],
				true
			)
		) {
			return false;
		}

		if (!preg_match('/^[a-f0-9]{64}$/', $signature)) {
			return false;
		}

		/*
		|--------------------------------------------------------------------------
		| Verify signed link
		|--------------------------------------------------------------------------
		*/

		$expected = $this->Discount_approval_model->discountSignature(
			$id,
			$stage,
			$approver,
			$group,
			$expires
		);

		if (!hash_equals($expected, $signature)) {
			return false;
		}

		/*
		|--------------------------------------------------------------------------
		| Fetch discount and approval
		|--------------------------------------------------------------------------
		*/

		$discount = $this->db
			->select('branch_id, status, created_at')
			->get_where('patient_discount', [
				'id' => $id
			])
			->row_array();

		$approval = $this->db
			->get_where('patient_discount_approval', [
				'patient_discount_id' => $id
			])
			->row_array();

		if (
			!$discount ||
			!$approval ||
			$discount['status'] !== 'pending'
		) {
			return false;
		}

		/*
		|--------------------------------------------------------------------------
		| Validate active stage
		|--------------------------------------------------------------------------
		*/

		$isFranchise = is_franchise_or_clinic(
			(int) $discount['branch_id']
		);

		$availableStages = $this->Discount_approval_model->discountAvailableStages(
			$approval,
			$isFranchise,
			$discount['created_at']
		);

		if (!in_array($stage, $availableStages, true)) {
			return false;
		}

		/*
		|--------------------------------------------------------------------------
		| Validate assigned recipient
		|--------------------------------------------------------------------------
		*/

		if (!$this->Discount_approval_model->discountAssigned(
			$approval,
			$stage,
			$approver
		)) {
			return false;
		}

		return true;
	}

	private function discountActorAllowed(array $approval, $stage, $actor, $group, $signed, $expires, $signature)
	{
		$actor = (int) $actor;
		$group = (int) $group;

		if ($actor <= 0 || !$stage || !$this->Discount_approval_model->discountAssigned($approval, $stage, $actor)) {
			return false;
		}

		if ($signed) {
			return $this->discountEmailAuthorized((int) $approval['patient_discount_id'], $stage, $actor, $group, $expires, $signature);
		}

		$doctorSession = $this->session->userdata('login_type') === 'doctor';

		if ($stage === 'doctor') {
			return $doctorSession;
		}

		return !$doctorSession;
	}

	private function discountViewContext(
		$id,
		$actor,
		$group,
		$isEmail = false,
		$signedStage = '',
		$expires = 0,
		$signature = ''
	) {
		$id = (int) $id;
		$actor = (int) $actor;
		$group = (int) $group;
		$isEmail = (bool) $isEmail;

		if ($id <= 0 || $actor <= 0) {
			return null;
		}

		/*
		|--------------------------------------------------------------------------
		| Discount details
		|--------------------------------------------------------------------------
		*/

		$data = $this->Discount_approval_model
			->getDiscountRequestById($id, $actor);

		if (!$data) {
			return null;
		}

		$approval = $this->db
			->get_where('patient_discount_approval', [
				'patient_discount_id' => $id
			])
			->row_array();

		$discount = $this->db
			->select('branch_id, status, created_at')
			->get_where('patient_discount', [
				'id' => $id
			])
			->row_array();

		if (!$discount || !$approval) {
			return null;
		}

		$level = (int) ($approval['required_level'] ?? 0);
		$overallStatus = (string) ($discount['status'] ?? '');

		/*
		|--------------------------------------------------------------------------
		| Verify email authorization before returning patient information
		|--------------------------------------------------------------------------
		*/

		if ($isEmail) {

			if (
				!in_array(
					$signedStage,
					['manager', 'doctor', 'head_office'],
					true
				) ||
				!$this->discountEmailAuthorized(
					$id,
					$signedStage,
					$actor,
					$group,
					(int) $expires,
					(string) $signature
				)
			) {
				return null;
			}
		}

		/*
		|--------------------------------------------------------------------------
		| Franchise
		|--------------------------------------------------------------------------
		| Existing project convention:
		| is_franchise_or_clinic() returns TRUE for franchise & clinic branches.
		|--------------------------------------------------------------------------
		*/

		$isFranchise = is_franchise_or_clinic(
			(int) $discount['branch_id']
		);

		/*
		|--------------------------------------------------------------------------
		| Ensure Head Office members are assigned
		|--------------------------------------------------------------------------
		| Assignment must not depend on CRON.
		| This is a fallback for older pending requests.
		|--------------------------------------------------------------------------
		*/

		$headMembers = json_decode(
			(string) ($approval['third_link'] ?? '[]'),
			true
		);

		if (
			$overallStatus === 'pending' &&
			in_array($level, [1, 2, 3], true) &&
			empty($headMembers)
		) {

			$this->Discount_approval_model
				->discountEnsureHeadOfficeMembers($id);

			$approval = $this->db
				->get_where('patient_discount_approval', [
					'patient_discount_id' => $id
				])
				->row_array();

			if (!$approval) {
				return null;
			}
		}

		/*
		|--------------------------------------------------------------------------
		| Available approval stages
		|--------------------------------------------------------------------------
		*/

		$availableStages = [];

		if ($overallStatus === 'pending') {

			$availableStages = $this->Discount_approval_model
				->discountAvailableStages(
					$approval,
					$isFranchise,
					$discount['created_at']
				);
		}

		/*
		|--------------------------------------------------------------------------
		| Additional Level 3 timing safeguard
		|--------------------------------------------------------------------------
		| Applies only to NON-FRANCHISE Level 3.
		|
		| Manager: immediately
		| Doctor: Manager approved OR Manager TAT expired
		| HO: Doctor approved OR Doctor TAT expired
		|
		| Previous stages remain eligible after TAT.
		|--------------------------------------------------------------------------
		*/

		if (
			!$isFranchise &&
			$level === 3 &&
			$overallStatus === 'pending'
		) {

			$firstStatus = (int) ($approval['first_status'] ?? 0);
			$secondStatus = (int) ($approval['second_status'] ?? 0);
			$thirdStatus = (int) ($approval['third_status'] ?? 0);

			$createdAt = strtotime(
				(string) ($discount['created_at'] ?? '')
			);

			$now = time();

			// Fail closed if timestamps or stage state are invalid.
			if (
				!$createdAt ||
				$firstStatus === 2 ||
				$secondStatus === 2 ||
				$thirdStatus !== 0
			) {

				$availableStages = [];

			} else {

				$managerDeadline = $createdAt + 600;

				$managerApprovedAt = !empty($approval['first_approved_on'])
					? strtotime($approval['first_approved_on'])
					: false;

				$doctorStart = (
					$firstStatus === 1 &&
					$managerApprovedAt !== false &&
					$managerApprovedAt > 0
				)
					? min($managerApprovedAt, $managerDeadline)
					: $managerDeadline;

				$doctorDeadline = $doctorStart + 600;

				$filteredStages = [];

				foreach ($availableStages as $stage) {

					if ($stage === 'manager') {

						if ($firstStatus === 0) {
							$filteredStages[] = 'manager';
						}

					} elseif ($stage === 'doctor') {

						if (
							$secondStatus === 0 &&
							$now >= $doctorStart
						) {
							$filteredStages[] = 'doctor';
						}

					} elseif ($stage === 'head_office') {

						if (
							$thirdStatus === 0 &&
							(
								$secondStatus === 1 ||
								$now >= $doctorDeadline
							)
						) {
							$filteredStages[] = 'head_office';
						}
					}
				}

				$availableStages = array_values(
					array_unique($filteredStages)
				);
			}
		}

		/*
		|--------------------------------------------------------------------------
		| Determine active stage for the current actor
		|--------------------------------------------------------------------------
		*/

		$activeStage = null;
		$allowed = false;

		if (
			$overallStatus === 'pending' &&
			!empty($availableStages)
		) {

			if ($isEmail) {

				// The signed stage must also be currently eligible.
				$candidateStages = [$signedStage];

			} else {

				$doctorSession = (
					$this->session->userdata('login_type') === 'doctor'
				);

				$candidateStages = $doctorSession
					? ['doctor']
					: ['manager', 'head_office'];
			}

			foreach ($candidateStages as $candidate) {

				if (!in_array(
					$candidate,
					$availableStages,
					true
				)) {
					continue;
				}

				if (!$this->discountActorAllowed(
					$approval,
					$candidate,
					$actor,
					$group,
					$isEmail,
					(int) $expires,
					(string) $signature
				)) {
					continue;
				}

				$activeStage = $candidate;
				$allowed = true;

				break;
			}
		}

		/*
		|--------------------------------------------------------------------------
		| Tier configuration
		|--------------------------------------------------------------------------
		*/

		$tier = [];

		if ($level <= 2) {

			$tier = $this->Discount_approval_model->get_tier(
				['level' => $level],
				true
			);
		}

		/*
		|--------------------------------------------------------------------------
		| Debugging
		|--------------------------------------------------------------------------
		*/

		// log_message('debug', 'DISCOUNT APPROVAL CONTEXT: ' . json_encode([
		//     'discount_id' => $id,
		//     'actor' => $actor,
		//     'group' => $group,
		//     'is_email' => $isEmail,
		//     'is_franchise' => $isFranchise,
		//     'required_level' => $level,
		//     'overall_status' => $overallStatus,
		//     'available_stages' => $availableStages,
		//     'active_stage' => $activeStage,
		//     'can_approve' => $allowed,
		//     'first_status' => $approval['first_status'] ?? null,
		//     'second_status' => $approval['second_status'] ?? null,
		//     'third_status' => $approval['third_status'] ?? null
		// ]));

		/*
		|--------------------------------------------------------------------------
		| Return view context
		|--------------------------------------------------------------------------
		*/

		return [
			'data' => $data,
			'approval' => $approval,

			'active_stage' => $activeStage,
			'available_stages' => $availableStages,

			'can_approve' => (bool) $allowed,

			'approver' => $actor,
			'approver_group' => $group,

			'approval_stage' => $isEmail
				? $signedStage
				: ($activeStage ?? ''),

			'approval_expires' => (int) $expires,
			'approval_auth' => (string) $signature,

			'is_franchise' => $isFranchise,

			'tier' => $tier ?: []
		];
	}

	public function discountApproveAdminModal()
	{
		if (strtoupper($this->input->method()) !== 'POST') {
			show_404();
			return;
		}

		$id = (int) $this->input->post('discount_id');
		$decision = (int) $this->input->post('status');

		if ($id <= 0 || !in_array($decision, [1, 2], true)) {
			show_error('Invalid discount approval request.', 400);
			return;
		}

		$sessionId = (int) (_allSession('id') ?: 0);
		$sessionGroup = (int) (_allSession('group_id') ?: 0);

		$signedStage = (string) $this->input->post('approval_stage');
		$expires = (int) $this->input->post('approval_expires');
		$signature = (string) $this->input->post('approval_auth');

		// The signed email identity takes precedence when a token is supplied.
		$emailFlow = $signature !== '' || $sessionId <= 0;

		if ($emailFlow) {
			$actor = (int) $this->input->post('approved_by');
			$group = (int) $this->input->post('approved_group_id');
		} else {
			$actor = $sessionId;
			$group = $sessionGroup;
		}

		if ($actor <= 0 || ($emailFlow && $signature === '')) {
			_setAlert('error' . $this->msg, 'Valid approval authorization is required.', 1);
			return;
		}

		$this->db->trans_begin();

		$discount = $this->db->query(
			'SELECT * FROM patient_discount WHERE id = ? FOR UPDATE',
			[$id]
		)->row_array();

		$approval = $this->db->query(
			'SELECT * FROM patient_discount_approval
         WHERE patient_discount_id = ? FOR UPDATE',
			[$id]
		)->row_array();

		if (!$discount || !$approval || $discount['status'] !== 'pending') {
			$this->db->trans_rollback();
			_setAlert('error' . $this->msg, 'Discount not found or already finalized.', 1);
			return;
		}

		$isFranchise = is_franchise_or_clinic((int) $discount['branch_id']);

		$availableStages = $this->Discount_approval_model->discountAvailableStages(
			$approval,
			$isFranchise,
			$discount['created_at']
		);

		$stage = null;

		if ($emailFlow) {

			$stage = $signedStage;
		} else {

			$doctorSession = $this->session->userdata('login_type') === 'doctor';

			$candidateStages = $doctorSession
				? ['doctor']
				: ['manager', 'head_office'];

			foreach ($candidateStages as $candidate) {

				if (
					in_array($candidate, $availableStages, true) &&
					$this->discountActorAllowed(
						$approval,
						$candidate,
						$actor,
						$group,
						false,
						0,
						''
					)
				) {
					$stage = $candidate;
					break;
				}
			}
		}

		if (
			!in_array($stage, $availableStages, true) ||
			!$this->discountActorAllowed(
				$approval,
				$stage,
				$actor,
				$group,
				$emailFlow,
				$expires,
				$signature
			)
		) {
			$this->db->trans_rollback();

			_setAlert(
				'error' . $this->msg,
				'You are not the assigned approver for an active stage.',
				1
			);
			return;
		}

		/*
		|--------------------------------------------------------------------------
		| Discount amount validation
		|--------------------------------------------------------------------------
		| Changes are allowed within the existing approval route.
		| Validate before saving the approval decision.
		*/

		$bill = (float) $discount['total_amount'];

		$oldAmount = (float) $discount['discount_fixed'] > 0
			? (float) $discount['discount_fixed']
			: $bill * (float) $discount['discount_percentage'] / 100;

		$newAmount = $oldAmount;
		$discountUpdate = [];

		$postedPercentage = $this->input->post('discount_percentage');
		$postedFixed = $this->input->post('discount_fixed');
		$discountLocked = (
			(int) $approval['first_status'] === 1 ||
			(int) $approval['second_status'] === 1 ||
			(int) ($approval['third_status'] ?? 0) === 1
		);

		if ($discountLocked && $postedPercentage !== null && $postedFixed !== null) {
			$this->db->trans_rollback();
			_setAlert('error' . $this->msg, 'Submit only one discount type.', 1);
			return;
		}

		if ($postedPercentage !== null) {

			if (!is_scalar($postedPercentage) || !is_numeric($postedPercentage)) {
				$this->db->trans_rollback();
				_setAlert('error' . $this->msg, 'Invalid discount percentage.', 1);
				return;
			}

			$percentage = (float) $postedPercentage;
			$newAmount = $bill * $percentage / 100;

			$discountUpdate['discount_percentage'] = $percentage;
			$discountUpdate['discount_fixed'] = 0;
		} elseif ($postedFixed !== null) {

			if (!is_scalar($postedFixed) || !is_numeric($postedFixed)) {
				$this->db->trans_rollback();
				_setAlert('error' . $this->msg, 'Invalid discount amount.', 1);
				return;
			}

			$newAmount = (float) $postedFixed;

			$discountUpdate['discount_fixed'] = $newAmount;
			$discountUpdate['discount_percentage'] = 0;
		}

		if ($decision === 1) {

			$level = (int) $approval['required_level'];

			if ($isFranchise) {

				// Doctor-only franchise requests must stay at or below 10%.
				// HO-only requests may approve up to the bill amount.
				$maxAllowedAmount = $level === 2
					? min($bill, $bill * 0.10)
					: $bill;
			} else {

				if ($level === 3) {

					$maxAllowedAmount = $bill;
				} else {

					$tier = $this->Discount_approval_model->get_tier(
						['level' => $level],
						true
					);

					if (empty($tier)) {
						$this->db->trans_rollback();
						_setAlert('error' . $this->msg, 'Discount tier not configured.', 1);
						return;
					}

					$maxPercentage = (float) $tier['percentage'];
					$maxTierAmount = (float) $tier['amount'];

					if (
						$level === 0 &&
						$discount['discount_type'] === 'product'
					) {
						$maxTierAmount = 500;
					}

					$maxAllowedAmount = min(
						$bill,
						$maxTierAmount,
						$bill * $maxPercentage / 100
					);
				}
			}

			if (
				!is_finite($newAmount) ||
				$newAmount <= 0 ||
				$newAmount > $maxAllowedAmount + 0.000001
			) {
				$this->db->trans_rollback();

				_setAlert(
					'error' . $this->msg,
					'Discount exceeds the allowed limit for this approval level.',
					1
				);
				return;
			}

			// Store the revised discount immediately, including intermediate stages.
			if (!empty($discountUpdate)) {
				$this->db
					->where('id', $id)
					->update('patient_discount', $discountUpdate);
			}
		}

		/*
		|--------------------------------------------------------------------------
		| Update the current approval stage
		|--------------------------------------------------------------------------
		*/

		$now = date('Y-m-d H:i:s');

		if ($stage === 'manager') {

			$changes = [
				'first_status' => $decision,
				'first_approved_on' => $now
			];
		} elseif ($stage === 'doctor') {

			$changes = [
				'second_status' => $decision,
				'second_approved_on' => $now
			];
		} elseif ($stage === 'head_office') {

			$changes = [
				'third_status'      => $decision,
				'third_approved_by' => $actor,
				'third_approved_on' => $now
			];
		} else {

			$this->db->trans_rollback();
			_setAlert('error' . $this->msg, 'Invalid approval stage.', 1);
			return;
		}

		$this->db
			->where('patient_discount_id', $id)
			->update('patient_discount_approval', $changes);

		$after = array_merge($approval, $changes);

		/*
		|--------------------------------------------------------------------------
		| Final status
		|--------------------------------------------------------------------------
		| Level 2: both Manager and Doctor must approve, any order.
		| Level 3: Manager -> Doctor -> HO.
		*/

		$remainingStages = $decision === 1
			? $this->Discount_approval_model->discountAvailableStages($after, $isFranchise, $discount['created_at'])
			: [];

		/*
		|--------------------------------------------------------------------------
		| Final status
		|--------------------------------------------------------------------------
		| Level 1: Manager OR Head Office
		| Level 2 Non-Franchise: Manager AND Doctor
		| Level 2 Franchise: Doctor OR Head Office (if HO escalation is enabled)
		| Level 3: Head Office mandatory
		|--------------------------------------------------------------------------
		*/

		$level = (int) $approval['required_level'];

		$firstStatus  = (int) ($after['first_status'] ?? 0);
		$secondStatus = (int) ($after['second_status'] ?? 0);
		$thirdStatus  = (int) ($after['third_status'] ?? 0);

		$final = null;

		if (
			$decision === 2 ||
			$firstStatus === 2 ||
			$secondStatus === 2 ||
			$thirdStatus === 2
		) {

			$final = 'cancel';

		} elseif ($level === 1) {

			if ($firstStatus === 1 || $thirdStatus === 1) {
				$final = 'approved';
			}

		} elseif ($level === 2) {

			if ($isFranchise) {

				// Franchise: Doctor or escalated HO can finalize.
				if ($secondStatus === 1 || $thirdStatus === 1) {
					$final = 'approved';
				}

			} else {

				// Non-franchise: BOTH Manager and Doctor are required.
				if (($firstStatus === 1 && $secondStatus === 1) || $thirdStatus === 1) {
					$final = 'approved';
				}
			}

		} elseif ($level === 3) {

			// HO is mandatory for Level 3.
			if ($thirdStatus === 1) {
				$final = 'approved';
			}
		}

		$remainingStages = [];

		if ($final === null && $decision === 1) {

			$remainingStages =
				$this->Discount_approval_model->discountAvailableStages(
					$after,
					$isFranchise,
					$discount['created_at']
				);
		}

		if ($final !== null) {

			$update = [
				'approved_by' => $actor,
				'approved_group_id' => $group,
				'remark' => html_escape(
					(string) $this->input->post('remark')
				),
				'status' => $final
			];

			if ($this->input->post('orignal_discount') !== null) {
				$update['orignal_discount'] =
					$this->input->post('orignal_discount');
			}

			$this->db
				->where('id', $id)
				->update('patient_discount', $update);
		}

		if ($this->db->trans_status() === false) {
			$this->db->trans_rollback();
			_setAlert('error' . $this->msg, 'Unable to save approval.', 1);
			return;
		}

		$this->db->trans_commit();

		/*
		|--------------------------------------------------------------------------
		| Notify next stage
		|--------------------------------------------------------------------------
		| Only Level 3 non-franchise is sequential.
		| Level 2 approvers are notified when the request is created.
		*/

		if ($decision === 1 && !$isFranchise && (int) $approval['required_level'] === 3 && !empty($remainingStages)) {
			$this->Discount_approval_model->discountNotifyNextStage($id, $remainingStages[0]);
		}

		if ($final === 'approved') {
			$message = 'Discount request approved.';
		} elseif ($final === 'cancel') {
			$message = 'Discount request rejected.';
		} else {
			$message = 'Your approval has been recorded.';
		}

		_setAlert('success' . $this->msg, $message, 1);
	}

	public function discountDraftBill()
	{
		$id = (int) $this->input->get('id');
		if ($id <= 0) {
			return $this->discountModalError('Bill Details Not Found.');
		}

		$loginId = (int) (_allSession('id') ?: 0);
		$groupId = (int) (_allSession('group_id') ?: 0);
		if ($loginId <= 0 || $groupId <= 0) {
			return $this->discountModalError('Access denied.');
		}

		// Must check the actual logged-in account type and view-only access.
		$ctx = $this->discountViewContext($id, $loginId, $groupId);
		if (!$ctx) {
			return $this->discountModalError('Bill Details Not Found.');
		}

		$discount = $this->Discount_approval_model->get_discount_approval($id);
		if (!$discount) {
			return $this->discountModalError('Bill Details Not Found.');
		}

		$ctx = $this->discountAttachBillDetails($ctx, $discount);
		if ($ctx === false) {
			return $this->discountModalError('Invalid bill details.');
		}

		$this->load->view('discount_approval/discountDraftBill', $ctx);
	}

	private function discountModalError($message)
	{
		echo '<div class="modal-dialog"><div class="modal-content"><div class="alert alert-danger h5 mb-0">'
			. html_escape($message) . '</div><div class="modal-footer justify-content-end">'
			. '<button type="button" class="btn btn-secondary text-light" data-dismiss="modal">Close</button>'
			. '</div></div></div>';
		return;
	}

	public function discountApprovalRequest()
	{
		/*
		|--------------------------------------------------------------------------
		| Reusable response view
		|--------------------------------------------------------------------------
		*/

		$showMessage = function (
			$title,
			$message,
			$type = 'warning'
		) {
			$this->load->view(
				'discount_approval/approval_link_message',
				[
					'title'   => $title,
					'message' => $message,
					'type'    => $type
				]
			);
		};

		if($this->session->flashdata('success' . $this->msg)) {
			$showMessage(
				"Success",
				$this->session->flashdata('success' . $this->msg),
				"success"
			);
			return;
		} elseif($this->session->flashdata('error' . $this->msg)) {
			$showMessage(
				"Error",
				$this->session->flashdata('error' . $this->msg)
			);
			return;
		}

		/*
		|--------------------------------------------------------------------------
		| Decode approval link
		|--------------------------------------------------------------------------
		*/
		
		$get = $this->input->get();

		$requestEncoded = (string) ($get['request_to'] ?? '');
		$tokenEncoded = (string) ($get['token'] ?? '');

		$requestJson = base64_decode($requestEncoded, true);
		$tokenJson = base64_decode($tokenEncoded, true);

		if ($requestJson === false || $tokenJson === false) {
			$showMessage(
				'Invalid Approval Link',
				'This approval link is invalid. Please request a new link from the concerned team.'
			);
			return;
		}

		$request = json_decode($requestJson, true);
		$token = json_decode($tokenJson, true);

		if (!is_array($request) || !is_array($token)) {
			$showMessage(
				'Invalid Approval Link',
				'The approval link could not be verified. Please request a new link.'
			);
			return;
		}

		/*
		|--------------------------------------------------------------------------
		| Extract approval information
		|--------------------------------------------------------------------------
		*/

		$actor = (int) ($request['permission_to'] ?? 0);
		$group = (int) ($request['group_to'] ?? 0);

		$id = (int) ($token['discount_details']['discountId'] ?? 0);

		$stage = (string) ($get['approval_stage'] ?? '');
		$expires = (int) ($get['approval_expires'] ?? 0);
		$signature = (string) ($get['approval_auth'] ?? '');

		/*
		|--------------------------------------------------------------------------
		| Validate link structure
		|--------------------------------------------------------------------------
		*/

		if (
			$id <= 0 || $actor <= 0 || $group <= 0 ||
			!in_array($stage, ['manager', 'doctor', 'head_office'], true) ||
			$expires <= time() || $signature === '' ||
			(!empty($request['patient_discount_id']) && (int) $request['patient_discount_id'] !== $id)
		) {
			$showMessage(
				'Invalid Approval Link',
				'This approval link is invalid or incomplete. Please contact the concerned team.'
			);
			return;
		}

		// CRITICAL: Verify signature before fetching/displaying any patient information.
		// discountEmailAuthorized() must verify the stage, actor, group and expiry
		// against a server-held signing secret and the saved approval assignment.
		if (!$this->discountEmailAuthorized($id, $stage, $actor, $group, $expires, $signature)) {
			$showMessage(
				'Approval Link Unavailable',
				'This approval link is no longer valid or the approval action is no longer available.',
				'warning'
			);
			return;
		}

		$ctx = $this->discountViewContext(
			$id, $actor, $group, true, $stage, $expires, $signature
		);
		if (!$ctx) {
			$showMessage(
				'Request Not Found',
				'The discount approval request could not be found.'
			);
			return;
		}

		$discount = $this->Discount_approval_model->get_discount_approval($id);
		if (!$discount) {
			$showMessage(
				'Request Not Found',
				'The discount approval request could not be found.'
			);
			return;
		}

		// Verify any optional patient metadata carried by the link.
		if (
			isset($token['discount_details']['patient_id']) &&
			(int) $token['discount_details']['patient_id'] !== (int) $discount['patient_id']
		) {
			$showMessage(
				'Link patient mismatch',
				'The bill details could not be loaded. Please try again later.'
			);
			return;
		}
		if (
			isset($token['discount_details']['patient_type']) &&
			(string) $token['discount_details']['patient_type'] !== (string) $discount['patient_type']
		) {
			$showMessage(
				'Link patient type mismatch',
				'The bill details could not be loaded. Please try again later.'
			);
			return;
		}

		$ctx = $this->discountAttachBillDetails($ctx, $discount);
		if ($ctx === false) {
			$showMessage(
				'Bill Details Unavailable',
				'The bill details could not be loaded. Please try again later.'
			);
			return;
		}

		$this->load->view('discount_approval/discountApproveFromEmail', $ctx);
	}

	private function discountAttachBillDetails(array $ctx, array $discount)
	{
		$patientId = (int) ($discount['patient_id'] ?? 0);
		$patientType = (string) ($discount['patient_type'] ?? '');
		$listType = (string) ($discount['discount_type'] ?? '');
		$invoiceId = $discount['invoice_id'] ?? null;

		if ($patientId <= 0 || !in_array($patientType, ['opd', 'ipd'], true)) {
			return false;
		}
		if (!in_array($listType, ['service', 'product'], true)) {
			// Your original code treats all non-service types as medicine.
			// Keep that behavior for existing discount types.
			if ($listType === '') return false;
		}

		$this->load->model('Medicine_model');
		$this->load->model('Therapy_model');

		$medicine = [];
		$services = [];

		if ($listType === 'service') {
			if (!empty($invoiceId)) {
				$services = $this->Therapy_model->get_patient_service_by_invoice_id($invoiceId);
			} elseif ($patientType === 'opd') {
				$services = $this->Therapy_model->get_opd_patient_service_list($patientId);
			} else {
				$services = $this->Therapy_model->get_patient_service_list($patientId);
			}
		} else {
			if (!empty($invoiceId)) {
				$medicine = $this->Medicine_model->getPatientSelectedMedicineByInvoice($invoiceId);
			} else {
				$medicine = $this->Medicine_model->getPatientSelectedMedicine($patientId);
			}
		}

		$medicine = is_array($medicine) ? $medicine : [];
		$services = is_array($services) ? $services : [];

		$doctorId = (int) ($medicine[0]['doctor_id'] ?? $services[0]['doctor_id'] ?? 0);
		$doctor = $doctorId > 0
			? $this->db->select('name')->get_where('doctor', ['id' => $doctorId])->row_array()
			: null;

		$ctx['medicine'] = $medicine;
		$ctx['services'] = $services;
		$ctx['doctorName'] = $doctor['name'] ?? 'N/A';
		$ctx['list_type'] = $listType;
		return $ctx;
	}

	public function discount_approvers()
	{
		$id = (int) $this->input->get('id');

		if ($id <= 0) {
			return $this->discountModalError(
				'Discount Details Not Found.'
			);
		}

		/*
		|--------------------------------------------------------------------------
		| Fetch discount and approval information
		|--------------------------------------------------------------------------
		*/

		$discount = $this->Discount_approval_model
			->getDiscountContacts($id);

		if (empty($discount)) {
			return $this->discountModalError(
				'Discount Details Not Found.'
			);
		}

		/*
		|--------------------------------------------------------------------------
		| Authorization
		|--------------------------------------------------------------------------
		| This endpoint must be restricted to users who are permitted
		| to view the discount request.
		|
		| Replace this with your existing patient/bill access check.
		| Do not rely only on the discount ID.
		|--------------------------------------------------------------------------
		*/

		// Example:
		// if (!$this->canViewDiscountRequest($id)) {
		//     show_error('Access denied.', 403);
		//     return;
		// }

		/*
		|--------------------------------------------------------------------------
		| Franchise
		|--------------------------------------------------------------------------
		| Existing helper convention:
		| TRUE means franchise or clinic.
		|--------------------------------------------------------------------------
		*/

		$isFranchise = is_franchise_or_clinic(
			(int) $discount['branch_id']
		);

		$level = (int) $discount['required_level'];

		/*
		|--------------------------------------------------------------------------
		| Ensure HO assignment for pending requests
		|--------------------------------------------------------------------------
		*/

		$headMembers = json_decode(
			(string) ($discount['third_link'] ?? '[]'),
			true
		);

		if (
			$discount['discount_status'] === 'pending' &&
			in_array($level, [1, 2, 3], true) &&
			empty($headMembers)
		) {
			$this->Discount_approval_model
				->discountEnsureHeadOfficeMembers($id);

			$discount = $this->Discount_approval_model
				->getDiscountContacts($id);

			if (empty($discount)) {
				return $this->discountModalError(
					'Discount Details Not Found.'
				);
			}

			$headMembers = json_decode(
				(string) ($discount['third_link'] ?? '[]'),
				true
			);
		}

		/*
		|--------------------------------------------------------------------------
		| Build Head Office contacts
		|--------------------------------------------------------------------------
		*/

		$team = [];

		if (is_array($headMembers)) {

			$userIds = [];

			foreach ($headMembers as $member) {

				if (
					is_array($member) &&
					!empty($member['user_id'])
				) {
					$userIds[] = (int) $member['user_id'];
				}
			}

			$userIds = array_values(array_unique(
				array_filter($userIds)
			));

			$usersById = [];

			if (!empty($userIds)) {

				$users = $this->db
					->select('id, name, phone')
					->where_in('id', $userIds)
					->get('users')
					->result_array();

				foreach ($users as $user) {
					$usersById[(int) $user['id']] = $user;
				}
			}

			foreach ($headMembers as $member) {

				if (!is_array($member)) {
					continue;
				}

				$userId = (int) ($member['user_id'] ?? 0);
				$user = $usersById[$userId] ?? [];

				$team[] = [
					'name' => $user['name']
						?? ($member['name'] ?? ''),

					'phone' => $user['phone']
						?? ($member['phone'] ?? ''),

					'email' => $member['email'] ?? ''
				];
			}
		}

		/*
		|--------------------------------------------------------------------------
		| Render popup
		|--------------------------------------------------------------------------
		*/

		$this->load->view(
			'discount_approval/discountApproveContact',
			[
				'data' => $discount,
				'team' => $team,
				'isFranchise' => $isFranchise
			]
		);
	}

	public function testmail()
	{
		$array = [
			'member_name'   => "Himanshu",
			'otp' => 123456,
			'support_phone' => '1800-123-4567',
			'support_email' => 'support@jeenasikho.com'
		];
		pre(sendMail([
			'fromMail' => 'custcare@jeenasikho.co.in',
			'fromName' => "Jeena Sikho",
			'toMail' => "himanshu@mailinator.com",
			'toName' => "Himanshu",
			'subject' => 'OTP for Redeeming Your Health Card Points',
			'body' => 'arogya/emailOtp.php',
			'data' => ['details' => $array]
		]));
	}

	public function test()
	{
		$discountTeamEmails = $this->Discount_approval_model->get_discount_team_ids();
		pre($discountTeamEmails);
		exit;
		$data = [
			'details' => [
				'approver_name'   => 'Himanshu',
				'member_name'   => 'Himanshu',
				'patient_name'  => 'Rahul Sharma',
				'uhid'          => 'UHID123456',
				'total_amount'      => '2000',
				'discount_percentage'      => '20',
				'discount_fixed' => '₹1,250',
				'discount_type' => 'Medicines',
				'branch_name'   => 'Jeena Sikho - Gurgaon',
				'requested_by'  => 'Dr. Amit Kumar',
				'approval_level' => 'Branch Manager Approval',
				'approval_link' => base_url('Discount_approval/discountApprovalRequest?request_to=test&token=test'),
				'support_phone' => '1800-123-4567',
				'support_email' => 'support@jeenasikho.com',
			]
		];

		// Load email template as HTML
		$this->load->view('email_templates/discount_approval', $data);
	}
}
//End of discount controller