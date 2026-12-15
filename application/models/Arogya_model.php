<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Arogya_model extends CI_Model
{
	protected $slave;
	function __construct()
	{
		parent::__construct();
		$this->slave = $this->load->database('slave', TRUE);
	}

	function branchRuleGet($session, $request)
	{
		$this->selectBranchRule();
		if ($session['login_branch']  >  0) {
			$this->db->where('arogya_branch_rule.branch_id', $session['login_branch']);
		}

		if (!empty($request['columns'][0]['search']['value'])) {
			$this->db->where('arogya_branch_rule.branch_id', $request['columns'][0]['search']['value']);
		}
	}

	function selectBranchRule()
	{
		$this->db = $this->load->database('slave', TRUE);
		$this->db->select('arogya_branch_rule.*, branch.name as branchName, users.name as addedBy')
			->from('arogya_branch_rule')
			->join('branch', 'branch.id=arogya_branch_rule.branch_id', 'LEFT')
			->join('users', 'users.id = arogya_branch_rule.added_by', 'LEFT');
	}

	function getIdByBranchRule($id)
	{
		$this->selectBranchRule();
		$result = $this->db->where('arogya_branch_rule.id', $id)->get()->row();
		return $result;
	}

	function branchRuleRecord($session, $request)
	{
		$this->branchRuleGet($session, $request);
		return $this->db->count_all_results();
	}

	function branchRuleListing($session, $request)
	{
		$this->branchRuleGet($session, $request);
		$this->db->order_by('arogya_branch_rule.created_at', 'desc');
		if ($request['length'] > 0) {
			$this->db->limit($request['length'], $request['start']);
		}
		$return = 	$this->db->get()->result();
		return $return;
	}

	function isOrderDeleteOrCancel($where)
	{
		$result = $this->db->where(['order_id' => $where['order_id'], 'coins >' => 0])->get('arogya_point_transaction')->result_array();
		if ($result) {
			$creditPoints = array_values(array_filter($result, function ($item) {
				return $item['entry'] == 'credit';
			}));
			$debitPoints = array_values(array_filter($result, function ($item) {
				return $item['entry'] == 'debit';
			}));
			$revertGainPoint = [];
			$branchId = getBranch();
			if ($creditPoints) {
				foreach ($creditPoints as $key => $value) {
					$this->db->set('coins', 'coins - ' . (int)$value['coins'], FALSE)
						->where('id', $value['arogya_id'])
						->update('arogya_patient_points');
					unset($value['id'], $value['created_at']);
					$value['branch_id'] 	= ($branchId > 0) ? $branchId : $value['branch_id'] ?? 0;
					$value['entry'] 		= 'debit';
					$value['order_status'] = 1;
					$revertGainPoint[] = $value;
				}
				$this->db->insert_batch('arogya_point_transaction', $revertGainPoint);
			}

			if ($debitPoints) {
				$debitPoints = reset($debitPoints);
				$this->db->set('coins', 'coins + ' . (float)$debitPoints['coins'], FALSE)
					->where('id', $debitPoints['arogya_id'])
					->update('arogya_patient_points');
				unset($debitPoints['id'], $debitPoints['credit_at']);
				$debitPoints['branch_id'] = ($branchId > 0) ? $branchId : $value['branch_id'] ?? 0;
				$debitPoints['entry'] 		  = 'credit';
				$this->db->insert('arogya_point_transaction', $debitPoints);
			}
		}
	}

	function pointListByUhid($POST)
	{
		extract($POST);
		if (!isset($phone) || !$phone) {
			$regDetails = selectQuery(['table' => 'registration', 'where' => ['uhid' => $uhid]]);
			$phone = $regDetails->contact_number;
		}
		$this->db->select('arogya_patient_points.*, arogya_card_assign.card as jshealth_card_no, arogya_card_assign.status')
			->join('arogya_patient_points', 'arogya_card_assign.phone = arogya_patient_points.contact_number')
			->where(['arogya_card_assign.uhid' => $uhid, 'arogya_card_assign.phone' => $phone]);
		if (isset($row) && $row) {
			$this->db->where(['arogya_card_assign.status' => 1]);
		}
		$return = $this->db->get('arogya_card_assign');
		if (isset($row) && $row) {
			$return = $return->row();
		} else {
			$return = $return->result();
		}
		return $return;
	}

	function swdeshiHealthCard($POST){
		$return = $this->db->select('arogya_card_assign.card, arogya_card_assign.assign_date, arogya_card_assign.status, registration.patient,  arogya_patient_points.coins')
			->join('registration', 'registration.uhid = arogya_card_assign.uhid')
			->join('arogya_patient_points', 'arogya_card_assign.uhid = arogya_patient_points.uhid', 'left')
			->where('arogya_card_assign.uhid', $POST['uhid'])
			->group_by('arogya_card_assign.card')
			->get('arogya_card_assign')
			->result();
		return $return;
	}

	function pointTransactionByUhid($uhid)
	{
		$return = $this->db->select('apt.*, registration.patient_type')
			->join('registration', 'registration.uhid = apt.uhid', 'LEFT')
			->where('apt.uhid', $uhid)
			->order_by('apt.created_at', 'desc')
			->get('arogya_point_transaction as apt')->result();
		return $return;
	}

	function refundToArogyaDetails($details, $POST)
	{
		$exist = $this->db->select('arogya_point_transaction.*, arogya_patient_points.coins as aCoins')
			->from('arogya_point_transaction')
			->join('arogya_patient_points', 'arogya_patient_points.id = arogya_point_transaction.arogya_id')
			->where(['order_id' => $POST['order_id'], 'order_status' => 0, 'arogya_point_transaction.coins >' => 0])
			->get()->result_array();
		if ($exist) {
			$details['order_price'] = $details['order_price'] + $details['arogya_points'];
			$used_cash = $details['order_price'] - $details['arogya_points'];
			$ratio_arogya = $details['arogya_points'] / $details['order_price'];
			$ratio_cash   = $used_cash / $details['order_price'];
			$refundDetails = [
				'total_order'        => $details['order_price'],
				'refund_order'       => $POST['refund_price'],
				'used_arogya_points' => $details['arogya_points'],
				'used_cash'          => $used_cash,
				'ratio_arogya'       => $ratio_arogya,
				'ratio_cash'         => $ratio_cash,
				'refund_wallet'      => 0
			];

			$wallet = $this->db->where(['order_id' => $POST['order_id']])->get('patient_wallet_invoices')->row_array();
			if ($wallet) {
				$refundDetails['used_wallet']  = $wallet['after_discount_amount'];
				$refundDetails['ratio_wallet'] = $wallet['after_discount_amount'] / $details['order_price'];
				$refundDetails['used_cash']   = $refundDetails['used_cash'] - $refundDetails['used_wallet'];
				$refundDetails['ratio_cash']  = $refundDetails['used_cash'] / $details['order_price'];
				$refundDetails['refund_wallet']   = round($POST['refund_price'] * $refundDetails['ratio_wallet'], 2);
				$walletHistory = $wallet;
				unset(
					$walletHistory['id'],
					$walletHistory['user_id'],
					$walletHistory['created_at'],
					$walletHistory['outstandingAmount'],
					$walletHistory['arogya_coins']
				);

				$walletHistory['user_id'] 				  = _allSession('id');
				$walletHistory['before_discount_ammount'] = $refundDetails['refund_wallet'];
				$walletHistory['after_discount_amount'] = $refundDetails['refund_wallet'];
				$walletHistory['transaction'] = 1;
				$walletHistory['outstandingAmount'] = 0;
				$refundDetails['wallet_deduction']  = $walletHistory;
			}
			$refundDetails['refund_arogya']   = round($POST['refund_price'] * $refundDetails['ratio_arogya'], 2);
			$refundDetails['refund_cash']     = round($POST['refund_price'] * $refundDetails['ratio_cash'], 2);
			$refundDetails['ration_deduction_refferal_points'] = $POST['refund_price'] / $details['order_price'];

			foreach ($exist as $key => $value) {
				$refundDetails['deduction_credit_points'][] = [
					'arogya_id' => $value['arogya_id'],
					'branch_id' => getBranch(),
					'uhid'      => $value['uhid'],
					'coins'     => (int)($refundDetails['ration_deduction_refferal_points'] * $value['coins']),
					'slug_type' => $value['slug_type'],
					'entry'     => ($value['entry'] == 'credit') ? 'debit' : 'credit',
					'order_id'  => $value['order_id'],
					'order_status' => 1
				];
			}
			return $refundDetails;
		}
		return false;
	}

	function refundToArogya($array)
	{
		if ($array['wallet_deduction']) {
			$this->db->insert('patient_wallet_invoices', $array['wallet_deduction']);
			$this->db->set("remaning_amount", "remaning_amount + " . $array['wallet_deduction']['after_discount_amount'])
				->where('id', $array['wallet_deduction']['patient_wallet_id'])
				->update('patient_wallet');
		}
		if ($array['deduction_credit_points']) {
			$coinUpdation = [];
			foreach ($array['deduction_credit_points'] as $key => $value) {
				$this->db->insert('arogya_point_transaction', $value);
				$entry = ($value['entry'] == 'debit') ? '-' : '+';
				$this->db->set('coins', "coins {$entry} {$value['coins']}", FALSE);
				$this->db->where('id', $value['arogya_id']);
				$this->db->update('arogya_patient_points');
			}
		}
	}

	function checkHealthcardNumber($GET)
	{
		$data =  $this->db->select('branch.name as branchName, arogya_card_assign.uhid, arogya_card_assign.phone, arogya_health_card_number.type')
			->join('arogya_card_assign', 'arogya_card_assign.card = arogya_health_card_number.card_number', 'left')
			->join('branch', 'branch.id = arogya_card_assign.branch_id', 'left')
			->where('arogya_health_card_number.card_number', $GET['healthcard'])
			->get('arogya_health_card_number')
			->row_array();
		if ($data) {
			$type = str_replace('_', ' ', $data['type']);
			$changeMsgType = 'Swadeshi Health Card';
			if (empty($data['uhid']) && empty($data['phone'])) {
				$response = ['status' => 200, 'success' => true, 'message' => "{$changeMsgType} has been assigned successfully.", 'type' => $data['type']];
			} else {
				$response = ['status' => 401, 'success' => false, 'message' => "{$changeMsgType} already assigned in {$data['branchName']}.", 'type' => false];
			}
		} else {
			$response = ['status' => 401, 'success' => false, 'message' => "The card number does not exist.", 'type' => false];
		}
		return $response;
	}

	function validateDiscountCard($GET)
	{
		$GET['phone'] = (isset($GET['token']) && $GET['token']) ? base64_decode($GET['token']) : '';
		$data =  $this->db->select('branch.name as branchName, arogya_card_assign.uhid, arogya_card_assign.phone, arogya_health_card_number.type')
			->join('arogya_card_assign', 'arogya_card_assign.card = arogya_health_card_number.card_number', 'left')
			->join('branch', 'branch.id = arogya_card_assign.branch_id', 'left')
			->where(['arogya_health_card_number.card_number' => $GET['healthcard'], 'arogya_health_card_number.type !=' => 'JS_Health_Card'])
			//->where(['arogya_card_assign.phone !=' => $GET['phone']])
			->get('arogya_health_card_number')
			->row_array();
		if ($data) {
			$type = str_replace('_', ' ', $data['type']);
			$changeMsgType = 'Swadeshi Health Card';
			if (empty($data['uhid']) && empty($data['phone'])) {
				$response = ['status' => 200, 'success' => true, 'message' => "{$changeMsgType} has been assigned successfully.", 'type' => $data['type']];
			} else {
				$response = ['status' => 401, 'success' => false, 'message' => "{$changeMsgType} already assigned in {$data['branchName']}.", 'type' => false];
			}
		} else {
			$response = ['status' => 401, 'success' => false, 'message' => "The card cannot be changed.", 'type' => false];
		}
		return $response;
	}

	function jsHealthCardIssue($POST, $count = 0)
	{
		$startDate = date('Y-m-d 00:00:00', strtotime($POST['start_date']));
		$endDate   = date('Y-m-d 23:59:59', strtotime($POST['end_date']));
		if ((isset($POST['report_date']) && $POST['report_date'] == 'today') || (isset($POST['date_range']) && $POST['date_range'] == 'today')) {
			$startDate = date('Y-m-d 00:00:00');
			$endDate   = date('Y-m-d 23:59:59');
		} elseif ((isset($POST['report_date']) && $POST['report_date'] == 'yesterday') || (isset($POST['date_range']) && $POST['date_range'] == 'yesterday')) {
			$startDate = date('Y-m-d 00:00:00', strtotime('-1 days'));
			$endDate   = date('Y-m-d 23:59:59', strtotime('-1 days'));
		}

		$this->slave->select('arogya_card_assign.*, registration.patient as patientName, branch.name as branchName, branch.branch_name as new_branch_name, branch.branch_code_new as branch_code, branch.state as branch_state, arogya_patient_points.coins');
		if (!$count) {
			$this->slave->select('redeem, earned, referral.uhid as refer_to, referre.referral_uhid as refer_by');
			$this->slave->join('registration', 'registration.uhid = arogya_card_assign.uhid')
				->join('arogya_patient_points', 'arogya_patient_points.uhid = arogya_card_assign.uhid', 'left')
				->join("(SELECT SUM(CASE WHEN entry = 'credit' THEN coins ELSE 0 END ) as redeem, 
								SUM(CASE WHEN entry = 'debit' THEN coins ELSE 0 END) as earned,
								uhid 
								FROM arogya_point_transaction GROUP BY uhid) as arogya_point_transaction", 'arogya_point_transaction.uhid = arogya_card_assign.uhid', 'left')
				->join('patient_referral as referral', "referral.referral_uhid = arogya_card_assign.uhid AND (referral.source = 'patient_referral' OR referral.source = 'other'  )", 'left')
				->join('patient_referral as referre', "referre.uhid = arogya_card_assign.uhid AND (referre.source = 'patient_referral' OR referre.source = 'other' )", 'left')
				->join('branch', 'branch.id = arogya_card_assign.branch_id', 'left');
		}

		$this->slave->group_start()
			->where('arogya_card_assign.assign_date >=', $startDate)
			->where('arogya_card_assign.assign_date <=', $endDate)
			->group_end();

		if ($POST['branch_id'] > 0) {
			$this->slave->where('arogya_card_assign.branch_id', $POST['branch_id']);
		}
		if (!$count) {
			$result = $this->slave->group_by('arogya_card_assign.card')->get('arogya_card_assign');
			customLogFile($this->slave->last_query());
			return $result->result();
		} else {
			$return = $this->slave->count_all_results('arogya_card_assign');
		}
		dbError();
		return $return;
	}

	function checkCardExist($CARD)
	{
		$CARD = array_values($CARD);
		$return = $this->slave->select('card_number')
			->where_in('card_number', $CARD)
			->get('arogya_health_card_number')
			->result_array();
		dbError();
		return $return;
	}

	function assignCard()
	{
		if (getBranch() > 0) {
			$this->db->where('branch_id', getBranch());
		}
		$totalAssign = $this->db->count_all_results('arogya_card_assign');

		if (getBranch() > 0) {
			$this->db->where('branch_id', getBranch());
		}
		$todayAssign = $this->db->where('assign_date >=', date('Y-m-d 00:00:00'))
			->where('assign_date <=', date('Y-m-d 23:59:59'))
			->count_all_results('arogya_card_assign');
		dbError();
		return [
			'totalAssign' => $totalAssign,
			'todayAssign' => $todayAssign
		];
	}

	function countAssignByBranch()
	{
		$return = $this->db
			->select('branch.name, COUNT(arogya_card_assign.uhid) AS totalAssign, branch.id')
			->from('branch')
			->join('arogya_card_assign', 'arogya_card_assign.branch_id = branch.id', 'LEFT')
			->where('arogya_card_assign.status', 1)
			->group_by('branch.id')
			->order_by('totalAssign', 'DESC')
			->get()
			->result();
		dbError();
		return $return;
	}

	function cardDetails($GET)
	{
		$return = $this->db->select('arogya_patient_points.*, transDetails, registration.patient as patientName, branch.name as branchName, users.name as assignBy, transDetails')
			->join('registration', 'registration.uhid = arogya_card_assign.uhid')
			->join('branch', 'branch.id = arogya_card_assign.branch_id')
			->join('users', 'users.id = arogya_card_assign.assign_by')
			->join('arogya_patient_points', 'arogya_patient_points.uhid = arogya_card_assign.uhid')
			->join('(SELECT uhid, JSON_ARRAYAGG( 
									JSON_OBJECT(
										"coins", coins,
										"slug_type", slug_type,
										"entry", entry,
										"order_id", order_id,
										"created_at", created_at
									) 
								) as transDetails 
							FROM arogya_point_transaction 
						) as arogya_point_transaction', 'arogya_point_transaction.uhid = arogya_card_assign.uhid', 'LEFT')
			->where('arogya_card_assign.card', $GET['id'])
			->group_by('arogya_card_assign.uhid')
			->get('arogya_card_assign')
			->row();
		dbError();
		return $return;
	}

	function allCardType()
	{
		$return = $this->db->where('status', 'active')
			->get('arogya_card_benefit')
			->result();
		dbError();
		$html = '';
		if ($return) {
			foreach ($return as $value) {
				$name = str_replace('_', ' ', $value->type);
				$html .= "<option value='{$value->type}'>{$name}</option>";
			}
		}
		return $html;
	}

	function checkAndInactiveJSCard($POST)
	{
		$sql = "UPDATE arogya_card_assign aca
					JOIN arogya_health_card_number ahcn 
						ON ahcn.card_number = aca.card
					LEFT JOIN arogya_point_transaction apt 
						ON apt.uhid = aca.uhid
					LEFT JOIN arogya_patient_points app 
						ON app.uhid = aca.uhid AND app.contact_number = aca.phone
					SET 
						aca.status = 0,
						apt.is_expired = 1,
						app.coins = 0
					WHERE 
						aca.uhid = ?
						AND aca.phone = ?
						AND aca.status = 1
					";
		$this->db->query($sql, [$POST['uhid'], $POST['phone']]);
		dbError();
		return true;
	}

	function healthPointTxn($POST, $count = 0)
	{
		if ($POST['report_value'] == 'segregation') {
			goto runJsHealthCardSegregation;
		}
		$this->slave->select("apt.branch_id as txnBranch, apt.coins, apt.slug_type, apt.entry, apt.order_status, apt.order_id, apt.created_at as orderDate");
		if (!$count) {
			$this->slave->select("arogya_card_assign.card, arogya_card_assign.uhid, arogya_card_assign.assign_date, branch.name as branchName, branch.branch_name as new_branch_name, branch.branch_code_new as branch_code, branch.state as branch_state,
							registration.patient as patientName, registration.contact_number, registration.patient_type, aptBefore.previews_points, apt.order_status as refund,
							CASE 
								WHEN patientReferral.uhid IS NOT NULL THEN 'YES'
								ELSE 'NO' END AS byReferral, creditPoints")
				->join('arogya_card_assign', 'arogya_card_assign.uhid = apt.uhid')
				->join('branch', 'branch.id = arogya_card_assign.branch_id')
				->join('registration', 'registration.uhid = arogya_card_assign.uhid')
				->join(
					"(SELECT uhid, created_at,
										SUM(
											CASE
												WHEN aptBefore.entry = 'credit' THEN (coins)
												WHEN aptBefore.entry = 'debit' THEN -(coins)
												ELSE 0 END
										) as previews_points, 
										 SUM(
											CASE
												WHEN aptBefore.entry = 'credit' THEN (coins)
												ELSE 0 END
										) as creditPoints
								FROM arogya_point_transaction as aptBefore 
								where created_at < '{$POST['start_date']}' AND created_at > '2026-01-01 00:00:00' GROUP By uhid) as aptBefore",
					'aptBefore.uhid = apt.uhid',
					'left'
				)
				->join(
					"(SELECT uhid FROM patient_referral where registration_id != 0 AND source = 'other' AND referral_mobile IS NOT NULL AND created_at > '2026-01-01 00:00:00') as patientReferral",
					"patientReferral.uhid = arogya_card_assign.uhid",
					"LEFT"
				);
		}

		$this->slave->where(['apt.created_at >=' => $POST['start_date'], 'apt.created_at <=' => $POST['end_date']]);
		//$this->slave->where_in('apt.uhid', ['JSSJ10862025', 'JSEL1692026']);
		//$this->slave->where_in('apt.uhid', ['JSKL3922026']);
		if (!$count) {
			$return = $this->slave->order_by('apt.created_at', 'asc')
				->get('arogya_point_transaction as apt')
				->result();
		} else {
			$return = $this->slave->count_all_results('arogya_point_transaction as apt');
		}
		return $return;

		runJsHealthCardSegregation:
		return $this->jsHealthCardSegregation($POST, $count);
	}

	function jsHealthCardSegregation($POST, $count = 0)
	{

		$startDate = date('Y-m-d 00:00:00', strtotime($POST['start_date']));
		$endDate   = date('Y-m-t 23:59:59', strtotime($POST['end_date']));
		$this->slave->select('opt.*');
		if (!$count) {
			$this->slave->select("branch.name as branchName, arogya_card_assign.card, 
						CASE 
							WHEN referee.uhid IS NULL 
								THEN 'NEW' 
								ELSE 'REFEREE' 
						END AS Original_Patient_Role, 
						CASE 
							WHEN referral.uhid IS NOT NULL 
								THEN 'REFERRAL' 
							WHEN referee.uhid IS NOT NULL 
								THEN 'REFEREE' 
								ELSE 'NEW' 
						END AS Transaction_Role,
						referral.uhid as refferTo, 
						referral.created_at as refferToCreated, 
						referee.referral_uhid as refferBy, 
						referee.created_at as refferByCreated, 
						orders.patient_uhid as orderUHID, orders.delivery_status, refundOrder.id as refundId, previewsBalance.balance_points, registration.patient, registration.contact_number");
			$this->slave->join("(SELECT aptBalance.uhid, aptBalance.created_at,
									COALESCE(
										SUM(
											CASE 
												WHEN aptBalance.entry = 'credit' THEN aptBalance.coins
												WHEN aptBalance.entry = 'debit'  THEN -(aptBalance.coins)
												ELSE 0 
											END 
										)
									, 0) as balance_points
								FROM arogya_point_transaction as aptBalance
								where aptBalance.created_at < '{$startDate}' AND EXISTS(SELECT 1 FROM arogya_point_transaction as aptUnique where aptUnique.uhid = aptBalance.uhid AND aptUnique.created_at BETWEEN '{$startDate}' AND '{$endDate}') GROUP BY aptBalance.uhid  ) as previewsBalance", "previewsBalance.uhid = opt.uhid", 'left');
			$this->slave->join('branch', 'branch.id = opt.branch_id', 'LEFT')
				->join('arogya_card_assign', 'arogya_card_assign.uhid = opt.uhid')
				->join('registration', 'registration.uhid = opt.uhid')
				
				->join("(SELECT patient_referral.* FROM patient_referral WHERE patient_referral.source = 'patient_referral' AND patient_referral.referral_uhid != '' AND EXISTS(SELECT 1 FROM arogya_point_transaction where arogya_point_transaction.uhid = patient_referral.uhid AND arogya_point_transaction.created_at BETWEEN '{$startDate}' AND '{$endDate}') group by patient_referral.referral_uhid) as referral", "referral.referral_uhid = opt.uhid  ", 'left')

				->join("(SELECT patient_referral.* FROM patient_referral WHERE patient_referral.source = 'patient_referral' AND patient_referral.referral_uhid != '' AND EXISTS(SELECT 1 FROM arogya_point_transaction where arogya_point_transaction.uhid = patient_referral.uhid AND arogya_point_transaction.created_at BETWEEN '{$startDate}' AND '{$endDate}') group by patient_referral.uhid) as referee", "referee.uhid = opt.uhid ", 'left')

				->join('orders', 'orders.id = opt.order_id', 'left')
				->join("(SELECT order_id, id FROM refund_order GROUP BY order_id) as refundOrder", 'refundOrder.order_id = opt.order_id', 'left');

		}
		//$this->slave->where_in('opt.uhid', ['LCKW80562026', 'LCKW44702026', 'MEEJ103572026']);
		//$this->slave->where_in('opt.uhid', ['LCKW84852026']);


		if(isset($POST['user_id']) && $POST['user_id'] == 509){
			// $this->slave->group_start()
			// 	->where('opt.uhid', 'JSKA4172026')
			// 	//->or_where('referee.referral_uhid', 'JSEL1642026')
			// ->group_end();
		}


		$this->slave->where('opt.created_at >=', $startDate)
			->where('opt.created_at <=', $endDate)
			->order_by('opt.created_at', 'ASC');
		if (!$count) {
			$return = $this->slave->get('arogya_point_transaction as opt')->result_array();

			//explain_query($this->slave, $this->slave->last_query());

			$zero = $this->slave->select("aca.uhid, aca.assign_date as created_at, 0 as coins, branch.name as branchName, aca.card, 
											CASE 
			 									WHEN referee.uhid IS NULL 
			 									THEN 'NEW' 
			 									ELSE 'REFEREE' 
			 								END AS Original_Patient_Role, 
											CASE 
												WHEN referral.uhid IS NOT NULL 
													THEN 'REFERRAL' 
												WHEN referee.uhid IS NOT NULL 
													THEN 'REFEREE' 
													ELSE 'NEW' 
											END AS Transaction_Role,
										referral.uhid as refferTo, 
										referral.created_at as refferToCreated, 
										referee.referral_uhid as refferBy, 
										referee.created_at as refferByCreated,
										'' as orderUHID, 0 as balance_points, registration.patient, registration.contact_number, 0 as notValid"
						)
							->from('arogya_card_assign as aca')
							->join('branch', "branch.id = aca.branch_id")

							->join("(SELECT patient_referral.* FROM patient_referral WHERE patient_referral.source = 'patient_referral' AND patient_referral.referral_uhid != '' AND EXISTS(SELECT 1 FROM arogya_card_assign where arogya_card_assign.uhid = patient_referral.uhid AND arogya_card_assign.assign_date BETWEEN '{$startDate}' AND '{$endDate}') group by patient_referral.referral_uhid) as referral", "referral.referral_uhid = aca.uhid", 'left')
							
							->join("(SELECT patient_referral.* FROM patient_referral WHERE patient_referral.source = 'patient_referral' AND patient_referral.referral_uhid != '' AND  EXISTS(SELECT 1 FROM arogya_card_assign where arogya_card_assign.uhid = patient_referral.uhid AND arogya_card_assign.assign_date BETWEEN '{$startDate}' AND '{$endDate}') group by patient_referral.uhid) as referee", "referee.uhid = aca.uhid ", 'left')
							->join('registration', 'registration.uhid = aca.uhid')

							->where('aca.assign_date >=', $startDate)
							->where('aca.assign_date <=', $endDate)
							->where("NOT EXISTS (
									SELECT 1
									FROM arogya_point_transaction apt
									WHERE apt.uhid = aca.uhid
								)", null, false)
							->get()
							->result_array();

							//explain_query($this->slave, $this->slave->last_query());
			
			if($zero){
				$return = array_merge($return, $zero);
			}
			if(isset($POST['user_id']) && $POST['user_id'] == 509){
				//die;
			}
		} else {
			$return  = $this->slave->count_all_results('arogya_point_transaction as opt');
		}
		return $return;
	}

	function pateintActivatedCard($POST)
	{
		$return = $this->db->select('arogya_card_assign.card, arogya_health_card_number.type')
			->join('arogya_health_card_number', 'arogya_health_card_number.card_number = arogya_card_assign.card')
			->where(['uhid' => $POST['uhid'], 'phone' => $POST['phone'], 'status' => 1])
			->get('arogya_card_assign')
			->row();
		dbError();
		return $return;
	}

	function pateintActivatedCardSF($POST){
		$sql = "SELECT arogya_card_assign.card, arogya_health_card_number.type, 'hiims' as platform FROM arogya_card_assign
					INNER JOIN arogya_health_card_number ON arogya_health_card_number.card_number = arogya_card_assign.card
					WHERE arogya_card_assign.uhid = '{$POST['uhid']}'
					AND arogya_card_assign.phone = '{$POST['contact_number']}'
					AND arogya_card_assign.status = 1 ";
		
		if(empty($POST['uhid']) && !empty($POST['s_uhid']) ){
			$sql .= " UNION ALL 
						SELECT arogya_card_assign_by_sf.card, 'JS_Health_Card' as type, 'sf' as platform FROM arogya_card_assign_by_sf WHERE sfuhid = '{$POST['s_uhid']}' 
						AND NOT EXISTS (SELECT 1 FROM arogya_card_assign
										INNER JOIN arogya_health_card_number ON arogya_health_card_number.card_number = arogya_card_assign.card WHERE arogya_card_assign.uhid = '{$POST['uhid']}'
										AND arogya_card_assign.phone = '{$POST['contact_number']}'
										AND arogya_card_assign.status = 1)";
		}

		$return = $this->db->query($sql)->row();
		dbError();
		return $return;
	}

	function accessPatientDetails($POST)
	{
		extract($POST);
		$this->db->select('registration.patient, registration.uhid, registration.patient_type, registration.contact_number');
		$this->db->select("( SELECT JSON_ARRAYAGG(
									JSON_OBJECT(
										'uhid', patient_uhid,
										'order_id', id,
										'contact_no', contact_no,
										'order_price', order_price,
										'delivery_status', delivery_status,
										'created_at', created_at
									)
								)
								FROM orders FORCE INDEX(contact_no)
								WHERE orders.contact_no = registration.contact_number
							) AS orderHistory", FALSE);
		$return = $this->db->where(['registration.contact_number' => $phone, 'registration.uhid' => $uhid])
					->get('registration')
					->row();
		// $return = $this->db->select('registration.patient, registration.uhid, registration.patient_type, registration.contact_number, orderHistory')
		// 	->join("(SELECT patient_uhid, contact_no, JSON_ARRAYAGG(
		// 									JSON_OBJECT(
		// 										'uhid', patient_uhid,
		// 										'order_id', id,
		// 										'contact_no', contact_no,
		// 										'order_price', order_price,
		// 										'delivery_status', delivery_status,
		// 										'created_at', created_at
		// 									)
		// 								) as orderHistory FROM orders GROUP BY contact_no) as orders", "orders.contact_no = registration.contact_number", "left")
		// 	->where(['contact_number' => $phone, 'uhid' => $uhid])
		// 	->get('registration')
		// 	->row();
		dbError();
		return $return;
	}

	function patientWithCardDetails($POST)
	{
		$value = array_values($POST);
		$value = end($value);
		if ($value) {
			$value =  str_replace(' ', '', base64_decode($value));
			$this->db->select('*');
			if (isset($POST['uhid'])) {
				$this->db->where(['aca.uhid' => $value]);
			} elseif (isset($POST['phone'])) {
				$this->db->where(['aca.phone' => $value]);
			} elseif (isset($POST['card'])) {
				$this->db->where(['aca.card' => $value]);
			}
			$return = $this->db->order_by('assign_date', 'DESC')->get('arogya_card_assign as aca')->result();
			dbError();
			return $return;
		}
	}

	

	function expireMannualPoints()
	{
		$customDate = date('Y-m-d H:i:s', strtotime('2026-05-16 23:59:59'));
		$expireDate = date('Y-m-d 00:00:00', strtotime("{$customDate} -45days"));
		die($expireDate);die;
		$query = "SELECT apt.branch_id, apt.uhid, registration.patient, registration.contact_number, COALESCE(SUM(CASE WHEN entry = 'credit' THEN (apt.coins) WHEN entry = 'debit' THEN -(apt.coins) ELSE 0 END ), 0) as remaining, totalDebit , app.id as arogya_id, appoints.coins as pointRemaining
					FROM arogya_point_transaction as apt
					LEFT JOIN registration ON  registration.uhid = apt.uhid
					LEFT JOIN arogya_patient_points as app ON  app.uhid = apt.uhid
					LEFT JOIN arogya_patient_points as appoints ON  appoints.uhid = apt.uhid
					LEFT JOIN (SELECT uhid, COALESCE(SUM( CASE WHEN entry = 'debit' THEN (coins) ELSE 0 END ), 0) as totalDebit FROM arogya_point_transaction WHERE created_at > '{$expireDate}' AND arogya_point_transaction.is_expired = 0 GROUP BY arogya_point_transaction.uhid ) as aptDebit ON aptDebit.uhid = apt.uhid
					WHERE apt.is_expired = 0 
					AND apt.created_at <= '{$expireDate}' AND apt.uhid = 'MEEJ40582026' GROUP BY apt.uhid ORDER BY apt.created_at ASC";
		$result = $this->slave->query($query)->result_array();
		return $result;
	}

	function expirePatientPoints($date)
	{
		if($date < 10){
			$date = "0{$date}";
		}
		$date = date("Y-{$date}-t");
		$expireDate = date('Y-m-d H:i:s', strtotime("{$date} -45days"));
		$query = "SELECT apt.branch_id, apt.uhid, registration.patient, registration.contact_number, COALESCE(SUM(CASE WHEN entry = 'credit' THEN (apt.coins) WHEN entry = 'debit' THEN -(apt.coins) ELSE 0 END ), 0) as remaining, totalDebit , app.id as arogya_id, appoints.coins as pointRemaining, branch.name as branchName,
					DATEDIFF(NOW(), DATE(MAX(apt.created_at))) AS days_old
					FROM arogya_point_transaction as apt
					LEFT JOIN registration ON  registration.uhid = apt.uhid
					LEFT JOIN arogya_patient_points as app ON  app.uhid = apt.uhid
					LEFT JOIN arogya_patient_points as appoints ON  appoints.uhid = apt.uhid
					LEFT JOIN branch ON  branch.id = apt.branch_id
					LEFT JOIN (SELECT uhid, COALESCE(SUM( CASE WHEN entry = 'debit' THEN (coins) ELSE 0 END ), 0) as totalDebit FROM arogya_point_transaction WHERE created_at > '{$expireDate}' AND arogya_point_transaction.is_expired = 0 GROUP BY arogya_point_transaction.uhid ) as aptDebit ON aptDebit.uhid = apt.uhid
					WHERE apt.is_expired = 0 
					AND apt.created_at <= '{$expireDate}' AND appoints.coins > 0 AND registration.uhid IS NOT NULL GROUP BY apt.uhid  ORDER BY apt.created_at ASC";
		$result = $this->slave->query($query)->result_array();
		return $result;
	}

	function expireWarningToPatientPoints($date)
	{
		$customDate = $date;
		$expireDate = date('Y-m-d H:i:s', strtotime("{$customDate} -46days"));
		$query = "SELECT apt.branch_id, apt.uhid, registration.patient, registration.contact_number, COALESCE(SUM(CASE WHEN entry = 'credit' THEN (apt.coins) WHEN entry = 'debit' THEN -(apt.coins) ELSE 0 END ), 0) as remaining, totalDebit , app.id as arogya_id, appoints.coins as pointRemaining,
					DATEDIFF(NOW(), DATE(MAX(apt.created_at))) AS days_old
					FROM arogya_point_transaction as apt
					LEFT JOIN registration ON  registration.uhid = apt.uhid
					LEFT JOIN arogya_patient_points as app ON  app.uhid = apt.uhid
					LEFT JOIN arogya_patient_points as appoints ON  appoints.uhid = apt.uhid
					LEFT JOIN (SELECT uhid, COALESCE(SUM( CASE WHEN entry = 'debit' THEN (coins) ELSE 0 END ), 0) as totalDebit FROM arogya_point_transaction WHERE created_at > '{$expireDate}' AND arogya_point_transaction.is_expired = 0 GROUP BY arogya_point_transaction.uhid ) as aptDebit ON aptDebit.uhid = apt.uhid
					WHERE apt.is_expired = 0 
					AND apt.created_at <= '{$expireDate}' GROUP BY apt.uhid HAVING  days_old IN (46)  ORDER BY apt.created_at ASC";
		$result = $this->slave->query($query)->result_array();
		return $result;
	}

	function expirePointsBeforeTimeLine($date)
	{
		$customDate = $date;
		$expireDate = date('Y-m-d 23:59:59', strtotime("{$customDate} -46days"));
		$query = "SELECT apt.branch_id, apt.uhid, registration.patient, registration.contact_number, COALESCE(SUM(CASE WHEN entry = 'credit' THEN (apt.coins) WHEN entry = 'debit' THEN -(apt.coins) ELSE 0 END ), 0) as remaining, totalDebit , appoints.arogya_id , appoints.coins as pointRemaining,
		DATEDIFF(NOW(), DATE(MAX(apt.created_at))) AS days_old
					FROM arogya_point_transaction as apt
					LEFT JOIN registration ON  registration.uhid = apt.uhid
					LEFT JOIN ( SELECT uhid, COALESCE(SUM(CASE WHEN entry = 'credit' THEN (arogya_point_transaction.coins) WHEN entry = 'debit' THEN -(arogya_point_transaction.coins) ELSE 0 END ), 0) as coins, arogya_id FROM arogya_point_transaction GROUP BY arogya_point_transaction.uhid ) as appoints ON  appoints.uhid = apt.uhid
					LEFT JOIN (SELECT uhid, COALESCE(SUM( CASE WHEN entry = 'debit' THEN (coins) ELSE 0 END ), 0) as totalDebit FROM arogya_point_transaction WHERE created_at > '{$expireDate}' AND arogya_point_transaction.is_expired = 0 GROUP BY arogya_point_transaction.uhid ) as aptDebit ON aptDebit.uhid = apt.uhid
					WHERE apt.is_expired = 0 
					AND apt.created_at < '{$expireDate}'  GROUP BY apt.uhid ORDER BY apt.created_at ASC";
		$result = $this->db->query($query)->result_array();
		return $result;
	}

	function pointsCategories()
	{
		$return = $this->db->get('arogya_points_categories')->result_array();
		dbError();
		return $return;
	}

	public function getallcoins($number)
	{
		$result = $this->db->select('at.*, ap.*, at.coins as atCoins, od.recieved_amount as order_price, ac.card as healthCard, registration.patient_type')
			->from('arogya_patient_points as ap')
			->join('arogya_point_transaction as at', 'at.arogya_id = ap.id', 'left')
			->join('arogya_card_assign  as ac', 'ap.contact_number  = ac.phone', 'left')
			->join('orders as od', 'od.id = at.order_id', 'left')
			->join('registration', 'registration.uhid = ap.uhid', 'left')
			->where('ap.contact_number', $number)
			->order_by('at.id', 'DESC')
			->get()
			->result_array();
		return $result;
	}

	public function getwithnumber($number)
	{
		$result =  $this->db->get_where($this->table, ['contact_number' => $number])->result_array();
		if ($result) {
			return $result;
		} else {
			return false;
		}
	}

	function get_all_india_states(){
		//$this->db->where('country_id',6);
        $this->db->order_by('id', 'asc');
        $result = $this->db->get('states')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

	function expirePointsBeforeReprt($date)
	{
		if($date < 10){
			$date = "0{$date}";
		}
		$date = date("Y-{$date}-t");
		

		$customDate = $date;
		$expireDate = date('Y-m-d 23:59:59', strtotime("{$customDate} -46days"));
		$query = "SELECT apt.branch_id, apt.uhid, registration.patient, registration.contact_number, COALESCE(SUM(CASE WHEN entry = 'credit' THEN (apt.coins) WHEN entry = 'debit' THEN -(apt.coins) ELSE 0 END ), 0) as remaining, totalDebit , appoints.arogya_id , appoints.coins as pointRemaining,
		DATEDIFF(NOW(), DATE(MAX(apt.created_at))) AS days_old
					FROM arogya_point_transaction as apt
					LEFT JOIN registration ON  registration.uhid = apt.uhid
					LEFT JOIN ( SELECT uhid, COALESCE(SUM(CASE WHEN entry = 'credit' THEN (arogya_point_transaction.coins) WHEN entry = 'debit' THEN -(arogya_point_transaction.coins) ELSE 0 END ), 0) as coins, arogya_id FROM arogya_point_transaction GROUP BY arogya_point_transaction.uhid ) as appoints ON  appoints.uhid = apt.uhid
					LEFT JOIN (SELECT uhid, COALESCE(SUM( CASE WHEN entry = 'debit' THEN (coins) ELSE 0 END ), 0) as totalDebit FROM arogya_point_transaction WHERE created_at > '{$expireDate}' AND arogya_point_transaction.is_expired = 0 GROUP BY arogya_point_transaction.uhid ) as aptDebit ON aptDebit.uhid = apt.uhid
					WHERE apt.is_expired = 0 
					AND apt.created_at < '{$expireDate}'  GROUP BY apt.uhid ORDER BY apt.created_at ASC";
		$result = $this->db->query($query)->result_array();
		return $result;
	}

	public function getBranchForArogya()
	{
		$this->db->select('branch.id, branch.name');
		$this->db->join('arogya_branch_rule', 'arogya_branch_rule.branch_id = branch.id', 'left');
		$this->db->where('arogya_branch_rule.branch_id IS NULL', null, false);
		$this->db->where('branch.branch_status','active');

		return $this->db->get('branch')->result_array();
	}

}
