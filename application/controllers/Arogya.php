<?php
defined('BASEPATH') or exit('No direct script access allowed');

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

class Arogya extends CI_Controller
{
    public $senderName;
    public $domainName;
    function __construct()
    {
        parent::__construct();
        $this->load->helper(['url', 'form', 'cookie', 'datatable_helper']);
        $this->load->library(['session', 'sendsmslib', 'whatsappmessages', 'Shorturl', 'email', 'form_validation', 'Wp_CampaginMessage']);
        $this->load->model(['My_Model', 'Branch_model', 'Arogya_model', 'Order_model', 'Kansoft_api_model']);
        $this->load->database();
        $apiUrl = ["/arogya/referral_patient",   "/arogya/assignDigitalCardInApp", "/arogya/expireMannualPoints", "/arogya/expirePatientPoints", "/arogya/expireWarningToPatientPoints", "/arogya/getCoins", "/arogya/getData", "/arogya/api_submit"];
        if (!$this->session->userdata('validated') && !in_array(strtok($_SERVER['REQUEST_URI'], '?'), $apiUrl)) {
            redirect('admin/login/index');
        }
        $this->clinicGroup = [14, 16];
        $this->teamGroup = [10, 11, VOPDGROUPID];
        $this->senderName = "SHUDHI";
        $this->domainName = 'https://stagging.hiims.in/web.hiims.in/';
        if ($_SERVER['HTTP_HOST'] == 'admin.hiims.in') {
            $this->domainName = 'https://web.hiims.in/';
        }
    }

    function index()
    {
        $data['allBranch']        = $this->Branch_model->get_all_branch();
        $pointsCategories         = $this->Arogya_model->pointsCategories();
        $data['pointsCategories'] = [];
        if ($pointsCategories) {
            foreach ($pointsCategories as $row) {
                if (strContains($row['categories'], '_to')) {
                    $data['pointsCategories']['Loyalty'][$row['categories']] = [
                        'loyalty_points'      => $row['loyalty_points'],
                        'loyalty_point_type'  => $row['loyalty_point_type']
                    ];
                    $data['pointsCategories']['Referre'][$row['categories']] = [
                        'referre_points'      => $row['referre_points'],
                        'referre_points_type' => $row['referre_points_type']
                    ];
                }
                if (strContains($row['categories'], '_by')) {
                    $data['pointsCategories']['Referral'][$row['categories']] = [
                        'referral_points'      => $row['referral_points'],
                        'referral_points_type' => $row['referral_points_type']
                    ];
                }
            }
        }
        $data['_view'] = 'arogya/index';
        $this->load->view("layouts/admin/body", $data);
    }

    function branchRuleList()
    {
        $session = _allSession();
        $details = $this->Arogya_model->branchRuleListing($session, $_GET);

        $data = [];
        if ($details) {
            foreach ($details as $key => $value) {
                $action = "<a href='javascript:;' title='Update' data-id='{$value->id}' data-url='arogya/saveBranchCoinRule' class='action-icon customPopup' title='Patient form'><i class='fa fa-edit' aria-hidden='true'></i></a>";
                $data[] = [
                    $value->branchName,
                    ($value->status) ? "<span class='badge badge-pill badge-success'>Active</span>" : "<span class='badge badge-pill badge-danger'>Inactive</span>",
                    $action
                ];
            }
        }

        $totalRecord = $this->Arogya_model->branchRuleRecord($session, $_GET);

        $json_data = [
            "draw"            => intval($_GET['draw']),
            "recordsTotal"    => $totalRecord,
            "recordsFiltered" => $totalRecord,
            "data"            => $data
        ];
        echo json_encode($json_data);
    }

    function saveBranchCoinRule()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $POST = _htmlSpecial($_POST);
            $id   = $POST['id'];
            unset($POST['customCsrfToken'], $POST['id']);
            $POST['added_by'] = _allSession('id');
            if ($id > 0) {
                unset($POST['branch_id']);
                $POST['status'] = $POST['status'] == 'on' ? 1 : 0;
                $this->db->where('id', $id)->update('arogya_branch_rule', $POST);
                $message = " Updated";
            } else {
                $exist = $this->db->where('branch_id', $POST['branch_id'])->count_all_results('arogya_branch_rule');
                if (!$exist) {
                    $this->db->insert('arogya_branch_rule', $POST);
                } else {
                    _setAlert('error_flash', 'You have already added this branch. You can update this branch.', 1);
                }
                $message = " Added";
            }
            
            jsonCache(APPPATH . "logs/arogya_branch_rule.json", function () { 
                return My_Model::fetchAll( 'arogya_branch_rule');
            }, false, true);    
            _setAlert('success_flash', "Arogya Branch Rule Successfully {$message}.", 1);
        }

        $data['GET'] = _htmlSpecial($_GET);
        $data['details'] = [];
        if (isset($data['GET']['id']) && $data['GET']['id']) {
            $data['details'] = $this->Arogya_model->getIdByBranchRule($data['GET']['id']);
        }
        $data['allBranch'] = $this->Branch_model->get_all_branch();
        $this->load->view('arogya/saveBranchCoinRule', $data);

    }
    
    function verifyCoins()
    {

        $data['GET'] = $_GET['id'];
        $data['patient'] = $this->db->select('contact_number, uhid, state, email_address, patient')->where('uhid', $data['GET'])->get('registration')->row();
        $params = encrypt("{$data['patient']->contact_number}_{$data['patient']->uhid}");
        $data['totalRedeemPoints'] = deductionArogyaPoint($params);
        $data['arogya'] = coins($data['patient']);
        
        $otp = random_int(100000, 999999);
        //$message = "Hi Your OTP to redeem Loyality Points from your Jeena Sikho Health Card is {$otp}. This OTP is valid for 5 minutes. Do not share it with anyone. Thanks Jeena Sikho HiiMS";
        $message="Your OTP to redeem Swadeshi Health Card Loyalty Points is $otp. It is valid for 5 minutes Jeena Sikho HiiMS";
        $mobile = $data['patient']->contact_number;
        if (_allSession('id') !== 509) {
            $response = @$this->sendsmslib->sendSmsHiims($mobile, $message, 1777178653360500891, 'SHUDHI');
            $wpResponse = Wp_CampaginMessage::sendMessage([
                'campaignName' => 'otp_2602_new',
                'destination' => $mobile,
                'templateParams' =>  ["{$otp}"],
                'buttons' => true
            ]);

            if (is_string($response)) {
                $decoded = json_decode($response, true);
                if (is_array($decoded)) {
                    $response = array_merge($decoded, ['contact_number' => $mobile]);
                }
            }
            customLogFile($response, 'logs/sms-otp-');
        }
        if ($data['patient']->state == 'OOI' && $data['patient']->email_address && filter_var($data['patient']->email_address, FILTER_VALIDATE_EMAIL)) {
            $array = [
                'member_name'   => $data['patient']->patient,
                'otp' => $otp,
                'support_phone' => '1800-123-4567',
                'support_email' => 'support@jeenasikho.com'
            ];
            sendMail([
                'fromMail' => 'custcare@jeenasikho.co.in',
                'fromName' => "Jeena Sikho",
                'toMail' => $data['patient']->email_address,
                'toName' => "{$data['patient']->patient}",
                'subject' => 'OTP for Redeeming Your Health Card Points',
                'body' => 'arogya/emailOtp.php',
                'data' => ['details' => $array]
            ]);
        }
        $this->db->insert('meta', ['post_id' => $data['patient']->contact_number, 'meta_key' => 'arogya_coin_verify', 'meta_value' => $otp]);
        $this->load->view('arogya/verifyCoins', $data);
    }

    function verifyOtp()
    {
        $json = file_get_contents('php://input');
        $POST = json_decode($json);
        $count = $this->db->where(['meta_value' => $POST->otp, 'post_id' => $POST->contact_number, 'meta_key' => 'arogya_coin_verify'])->count_all_results('meta');
        if ($count) {
            echo json_encode(['status' => true]);
            exit;
        }
        echo json_encode(['status' => false]);
        exit;
    }

    function applyCoins()
    {
        $POST = _htmlSpecial($_POST);
        $this->db->where(['post_id' => $POST['contact_number'], 'meta_key' => 'arogya_coin_verify'])->delete('meta');
        $HTTP_REFERER = parse_url($_SERVER['HTTP_REFERER']);
        $token = encrypt("{$POST['contact_number']}_{$POST['uhid']}");
        $points = encrypt($POST['applyArogyaPoints']);
        $redirect = $HTTP_REFERER['path'] . "?arogya_token={$token}&__arogya_apply=1&__arogya={$points}";
        _setAlert('success_flash', 'Arogya Points successfully applied.');
        redirect($redirect);
    }

    function refundOrder()
    {
        $POST = _htmlSpecial($_POST);
        $POST['isConfirmPopup'] = true;
        $orderData = $this->Order_model->get_order($POST['order_id']);
        $details = $this->Arogya_model->refundToArogyaDetails($orderData, $POST);
        if ($details) {
            echo json_encode($details);
            exit();
        }
        echo 0;
        exit();
    }

    function validateJsHealthCard($isAjax = true)
    {
        $response = $this->Arogya_model->checkHealthcardNumber($_GET);
        if ($isAjax) {
            echo json_encode($response);
        } else {
            return $response;
        }
    }

    function validateDiscountCard($isAjax = true)
    {
        $response = $this->Arogya_model->validateDiscountCard($_GET);
        if ($isAjax) {
            echo json_encode($response);
        } else {
            return $response;
        }
    }

    function checkIsPatientLoyal()
    {
        $GET = $_GET;
        $details = $this->db
            ->select('contact_number, jshealth_card_no, patient, uhid')
            ->where(['contact_number' => $GET['number']])
            ->get('registration')->result();
        if ($details) {
            echo json_encode(['success' => true, 'patient' => $details, 'message' => '']);
            exit();
        }
        echo json_encode(['success' => false, 'patient' => false, 'message' => 'This patient not registered in our JS Health program.']);
        exit();
    }

    function referral_patient()
    {
        $json = file_get_contents('php://input');
        $_POST = $data = json_decode($json, true);
        $this->form_validation->set_data($data);
        $config = [
            [
                'field' => 'name',
                'label' => 'Name',
                'rules' => 'required'
            ],
            [
                'field' => 'phone',
                'label' => 'Phone Number',
                'rules' => 'required|regex_match[/^[0-9]{8,20}$/]',
            ]
        ];
        $this->form_validation->set_rules($config);
        if ($this->form_validation->run() == FALSE) {
            http_response_code(422);
            $response = [
                'status'  => false,
                'message' => validation_errors()
            ];
            echo json_encode($response);
            return;
        }

        $date = date_default_timezone_set('Asia/Kolkata');
        $currentDate = date('Y-m-d H:i:s');
        $nextTwoDaysDate = date($currentDate, strtotime('+2 days'));
        $randomBytes = bin2hex(random_bytes(32));
        $token = $randomBytes . time();
        $data = [
            'name'      => $data['name'],
            'number'    => $data['phone'],
            'by_name'   => $data['by_name'],
            'by_phone'  => $data['by_phone'],
            'token'     => $token,
            "experie"   => $nextTwoDaysDate
        ];

        

        $this->db->insert('arogya_referral_patient', $data);
        $insertId = $this->db->insert_id();
        if ($insertId) {
            $shortUrl  = $this->domainName . "referral?token=" . $data['token'];
            $shortLink = $this->shorturl->generateShortUrl($shortUrl, $this->senderName);
            $wpResponse = Wp_CampaginMessage::sendMessage([
                'campaignName' => 'therapy_new',
                'destination' => trim($data['number']),
                'templateParams' =>  ["Kirti", $data['name'], $shortLink]
            ]);
            http_response_code(200);
            $response = [
                'status'  => true,
                'data' => $insertId,
                'message' => 'Referr Patient successfully',
                'wpSenderResponse' => $wpResponse
            ];
        } else {
            http_response_code(500);
            $response = [
                'status'  => false,
                'data' => $resultdata,
                'message' => 'Something wrong. Please try again'
            ];
        }
        echo json_encode($response);
        exit();
    }

    function addCard()
    {
        $data['_view'] = 'arogya/addCard';
        $data['tiles'] = $this->Arogya_model->assignCard();
        $data['countAssignByBranch'] = $this->Arogya_model->countAssignByBranch();
        $this->load->view("layouts/admin/body", $data);
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST['start_number'] = str_replace(' ', '', $_POST['start_number']);
            $_POST['end_number'] = str_replace(' ', '', $_POST['end_number']);
            $config = [
                [
                    'field' => 'start_number',
                    'label' => 'Start number',
                    'rules' => 'required|min_length[12]|max_length[12]'
                ],
                [
                    'field' => 'end_number',
                    'label' => 'End number',
                    'rules' => 'min_length[12]|max_length[12]'
                ]
            ];
            $this->form_validation->set_rules($config);

            if ($this->form_validation->run() == FALSE) {
                _setAlert('error_flash', validation_errors(), 1);
            }

            if ($_POST['end_number'] && $_POST['start_number'] > $_POST['end_number']) {
                _setAlert('error_flash', 'Start Number must be smaller than End Number.', 1);
            }

            $_POST['end_number'] = (!$_POST['end_number']) ? $_POST['start_number'] : $_POST['end_number'];
            $cardNumber = range($_POST['start_number'], $_POST['end_number']);
            $existCard = $this->Arogya_model->checkCardExist($cardNumber);
            $existCard = array_column($existCard, 'card_number');

            $newCards = array_diff($cardNumber, $existCard);
            $insertData = array_map(function ($num) {
                return ['card_number' => $num];
            }, $newCards);
            if (empty($insertData)) {
                _setAlert('error_flash', 'This card number already exists. Please choose a different range.', 1);
            }
            $this->db->insert_batch('arogya_health_card_number', $insertData);
            _setAlert('success_flash', 'This card number range added successfully.', 1);
        }
    }

    function cardDetails()
    {
        $data['GET'] = $_GET;
        $this->load->view('arogya/cardDetails', $data);
    }

    function importCard()
    {

        $this->load->library('excel');
        $file = $_FILES['import']['tmp_name'];
        $POST = $_POST;
        if ($file && $POST['type']) {
            ini_set('memory_limit', '4096M');
            $objPHPExcel = PHPExcel_IOFactory::load($file);
            $sheet = $objPHPExcel->getActiveSheet();
            $highestRow = $sheet->getHighestDataRow();
            $cardNumber = [];
            for ($row = 1; $row <= $highestRow; $row++) {
                $value = $sheet->getCell('A' . $row)->getValue();
                if (!empty($value)) {
                    $cardNumber[] = trim(str_replace(' ', '', $value));
                }
            }
            $existCard = $this->Arogya_model->checkCardExist($cardNumber);
            $existCard = array_column($existCard, 'card_number');
            $newCards  = array_unique(array_diff($cardNumber, $existCard));
            $insertData = array_map(function ($num) use ($POST) {
                return (strlen($num) == 12) ? ['card_number' => $num, 'type' => $POST['type'] ?? 'JS_Health_Card'] : [];
            }, $newCards);
            $insertData = array_values(array_filter($insertData));
            if (empty($insertData)) {
                _setAlert('error_flash', 'This card number already exists. Please choose a different range.', 1);
            }
            $this->db->insert_batch('arogya_health_card_number', $insertData);
            _setAlert('success_flash', 'This card number range added successfully.', 1);
        }
        _setAlert('error_flash', 'Please upload EXCEL file and select card type.', 1);
    }


    function check_number_exist($number)
    {
        $count = $this->db
            ->where('contact_number', $number)
            ->count_all_results('registration');

        if ($count > 0) {
            $this->form_validation->set_message(
                'check_number_exist',
                'This contact number already assigned.'
            );
            return FALSE;
        }
        return TRUE;
    }

    function phoneNumberChangeProcess()
    {   

        if (!isset($_SERVER['HTTP_REFERER'])) {
            show_404();
        }
        if (!in_array(_allSession('id'), phoneChangeAccess())) {
            show_error('403 Forbidden – You are not authorized to access this resource.', 403);
        }
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $config = [
                [
                    'field' => 'reason',
                    'label' => 'Reason',
                    'rules' => 'required'
                ],
                [
                    'field' => 'new',
                    'label' => 'New Contact No.',
                    'rules' => 'required|numeric|min_length[10]|max_length[10]|callback_check_number_exist'
                ]
            ];
            $this->form_validation->set_rules($config);
            if (!$this->form_validation->run()) {
                $this->session->set_flashdata('set_error', validation_errors());
                _goBack();
            }
            $POST = $_POST;

            $salesFroce = $this->salesForceUpdateNumber(['uhid' => $POST['uhid'], 'new' => $POST['new'], 'reason' => $POST['reason']]);
            if (isset($salesFroce['errorCode']) && $salesFroce['errorCode']) {
                customLogFile($salesFroce, 'logs/ErrorChangeNoRequest-');
                $this->session->set_flashdata('set_error', $salesFroce['message']);
                _goBack();
            }

            $this->db->trans_begin();
            $this->db->where('contact_number', $POST['old'])->update('registration', ['contact_number' => $POST['new']]);
            $this->db->where('contact_no', $POST['old'])->update('orders', ['contact_no' => $POST['new']]);
            $this->db->where('phone', $POST['old'])->update('arogya_card_assign', ['phone' => $POST['new']]);
            $this->db->where(['uhid' => $POST['uhid'], 'contact_number' => $POST['old']])->update('arogya_patient_points', ['contact_number' => $POST['new']]);

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $this->session->set_flashdata('set_error', 'Something went wrong. Please try again.');
            } else {
                $notes = $POST;
                if ($salesFroce) {
                    $notes = array_merge($POST, $salesFroce);
                }
                $this->db->insert('adminlogs', [
                    'branch_id' => 0,
                    'uhid'      => $POST['uhid'],
                    'log_title' => 'changePhoneNumber',
                    'notes'     => json_encode($notes),
                    'admin_id'  => _allSession('id')
                ]);
                $this->db->trans_commit();
                $this->session->set_flashdata('set_success', 'Contact number updated successfully.');
            }
            _goBack();
        }
        $phone = decrypt($_GET['token']);
        $uhid  = decrypt($_GET['ud']);
        if ($phone && $uhid) {
            $data['details'] = $this->Arogya_model->accessPatientDetails(['phone' => $phone, 'uhid' => $uhid]);
        }
        $this->load->view('arogya/phoneChange', $data);
    }

    function salesForceUpdateNumber($POST)
    {
        $this->load->model('Salesforce_to_hiims');
        $tokenResult = $this->Salesforce_to_hiims->get_latest_token();
        $encode = ['Patient_Number__c' => $POST['new'], 'Integration_Remarks__c' => $POST['reason']];
        $url = "{$tokenResult['instance_url']}/services/data/v60.0/sobjects/Account/UH_Id__c/{$POST['uhid']}?updateOnly=true";
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'PATCH',
            CURLOPT_POSTFIELDS => json_encode($encode),
            CURLOPT_HTTPHEADER => array(
                "Authorization: Bearer {$tokenResult['access_token']}",
                'Content-Type: application/json',
                'Cookie: BrowserId=0Nt0qNAcEfCp3FEyK6iF1Q; CookieConsentPolicy=0:1; LSKey-c$CookieConsentPolicy=0:1; BrowserId=kDSdEfFFEfCbvcserm3uhQ; CookieConsentPolicy=0:1; LSKey-c$CookieConsentPolicy=0:1'
            ),
        ));
        $response = curl_exec($curl);
        curl_close($curl);
        $response = json_decode($response, true);
        makePostmanCurl($url, $POST, $response);
        return $response;
    }

    function assignCardToPatient()
    {
        $details = json_decode($_POST['details'], true);
        if ($details) {
            unset($_POST['details']);
            unset($details['jshealth_card_no']);
            $POST = array_merge($_POST, $details);
            $POST['patient_type'] = (isset($POST['patient_type'])) ? $POST['patient_type'] : $POST['patient_panel'];
            healthCardRequired($POST);
            My_model::add('arogya_card_assign', [
                'card' => $_POST['jshealth_card_no'],
                'uhid' => $POST['uhid'],
                'branch_id' => getBranch(),
                'phone'     => $POST['contact_number'],
                'patient_id' => $POST['patient_id'] ?? ($POST['id'] ?? 0),
                'assign_date' => date('Y-m-d H:i:s'),
                'assign_by'   => _allSession('id')
            ]);
            _setAlert('success', 'JS Health card assign successfully', 1);
        }
    }

    function autoAddPoints()
    {
        $data['list'] =   autoAddPoints();
        $this->load->view('arogya/pointsNotAddedList', $data);
    }


    function assignDigitalCardInApp()
    {
        $json = file_get_contents('php://input');
        $_POST = $data = json_decode($json, true);
        print_r($_POST['number']);
        die;
    }

    function expireMannualPoints(){
        customLogFile('expireMannualPoints Running by cron.');
        exit;
        // if(!empty($_GET['token']) && $_GET['token'] == 'yes'){
        //     customLogFile('expireMannualPoints Pass token yes.');
        //     $str = date('Y-m-d');
        //     $date = date('Y-m-d', strtotime($str));
        //     $count = $this->db->where('DATE(created_at)', $date)->where('cron_title', 'Expire Mannual Points Token Yes')->count_all_results('cronlogs');
        //     if(!$count){
        //         $this->Kansoft_api_model->cron_logs("Expire Mannual Points Token Yes");
        //         $isExpire = $this->Arogya_model->expirePointsBeforeTimeLine($expireDate = date('Y-m-d', strtotime($str) ));
        //         usort($isExpire, function($a, $b){
        //             return $a['days_old'] - $b['days_old'];
        //         });
        //         $negitive = $insertDebitRow = $groupArray = [];
        //         if ($isExpire) {
        //             $sum = 0;
        //             foreach ($isExpire as $key => $value) {
        //                 $expire = $value['remaining'] - $value['totalDebit'] ?? 0;
        //                 $finalCoins = max(0, $expire);
        //                 if (!$finalCoins) {
        //                     continue;
        //                 }
        //                 $sum += $finalCoins;
        //                 $groupArray[$key] = $value;
        //                 $groupArray[$key]['expireCoins'] = $expire;

        //                 $updateInBatch[] = [
        //                     'id' => $value['arogya_id'],
        //                     'coins' => ($value['pointRemaining'] - $expire)
        //                 ];

        //                 $insertDebitRow[] = [
        //                     'arogya_id' => $value['arogya_id'],
        //                     'branch_id' => $value['branch_id'],
        //                     'uhid' => $value['uhid'],
        //                     'phone' => $value['contact_number'],
        //                     'coins' => $expire,
        //                     'slug_type' => 'expired_to',
        //                     'entry' => 'debit',
        //                     'remark' => 'Expired Points By date overdue',
        //                     'created_at' => date('Y-m-d 06:10:00', strtotime($str))
        //                 ];
        //             }

        //             customLogFile($insertDebitRow, 'logs/expired_points_');
        //             $this->db->trans_start();
        //             $this->db->update_batch('arogya_patient_points', $updateInBatch, 'id', 200);
        //             if(!empty($insertDebitRow)){
        //             $this->db->insert_batch('arogya_point_transaction', $insertDebitRow, 200);
        //             }
        //             $this->db->trans_complete();
        //             if ($this->db->trans_status() === false) {
        //                 customLogFile('Expire Points Transaction Failed: ' . json_encode($updateInBatch), 'logs/expired_points_');
        //                 exit;
        //             }else{
        //                 customLogFile('Expire Points Transaction Success');
        //             }
        //             exit;
        //         }
        //     }
        // } else {
        //     customLogFile('expireMannualPoints Pass token no.');
        //     echo "Enter a token";
        // }
    }

    function expirePatientPoints()
    {   
        if(empty($_GET['month'])){
            die('Enter a month number like JUNE = 6');
        }
        $isExpire = $this->Arogya_model->expirePatientPoints($_GET['month']);
        $insertDebitRow = $groupArray = [];

        if ($isExpire) {
            $sum = 0;
            usort($isExpire, function ($a, $b) {
                return $a['days_old'] - $b['days_old'];
            });

            $headers = [  'Branch', 'UHID', 'Patient Name', 'Contact Number', 'Remaining', 'Redeem', 'Expire Points', 'Earn Day', 'Expire Date'];
            $filename = "swadeshi_expire_point_".time().".csv";
            header('Content-Type: text/csv');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            header('Pragma: no-cache');
            header('Expires: 0');

            $output = fopen('php://output', 'w');
            fputcsv($output, $headers);

            if($_GET['month'] < 10){
                $_GET['month'] = "0{$_GET['month']}";
            }
            $expireDate = date("Y-{$_GET['month']}-t");
            foreach ($isExpire as $key => $value) {
                $expire = ($value['remaining'] - $value['totalDebit']) ?? 0;
                $finalCoins = max(0, $expire);
                if (!$finalCoins) {
                    continue;
                }
                fputcsv($output, [
                    $value['branchName'],
                    $value['uhid'],
                    $value['patient'],
                    $value['contact_number'],
                    (!$value['pointRemaining'])?0: $value['pointRemaining'],
                    $value['totalDebit'],
                    $expire,
                    $value['days_old'],
                    date('d M Y', strtotime($expireDate))
                ]);
            }
            fclose($output);
            exit;
        }
    }

    function expireWarningToPatientPoints()
    {
        $result = $this->Arogya_model->expireWarningToPatientPoints();

        usort($result, function ($a, $b) {
            return $a['days_old'] - $b['days_old'];
        });
        pre($result);
    }


    function getCoins(){
        $number = $this->input->get('p_number');
        if (!$number) {
            $response = [
                'status'  => false,
                'code'    => 400,
                'message' => 'Number is required'
            ];
            return $this->output
                ->set_status_header(400)
                ->set_output(json_encode($response));
        }
        $list = $this->Arogya_model->getallcoins($number);
        $resultdata = [
            "uhid"            => $list[0]['uhid'],
            "contact_number"  => $list[0]['contact_number'],
            "remaining_coins" => $list[0]['coins'],
            'healthCard'      => $list[0]['healthCard'],
        ];
        foreach ($list as $row) {
            if ($row['entry']) {

                $date = date('Y-m-d H:i', strtotime($row['created_at']));
                $lockUntil = strtotime('+48 hours', strtotime($row['created_at']));
                $remaining = $lockUntil - time();

                $hours = floor($remaining / 3600);
                $minutes = floor(($remaining % 3600) / 60);

                $availability = (in_array($row['slug_type'], ['product_by', 'service_by']) && strtotime($date . ' +48 hours') > time())
                            ? "Locked for {$hours}h {$minutes}m"
                            : (($row['patient_type'] != 'NORMAL')?"Not Available":  "Available");

                $resultdata['credit'][] = ($row['entry'] == 'credit') ? $row['atCoins'] : 0;
                $resultdata['debit'][] = ($row['entry'] == 'debit') ? $row['atCoins'] : 0;
                $row['lock'] = $availability;
                $resultdata['transactions'][] = $row;
            }
        }
        $resultdata['credit'] = array_sum($resultdata['credit']);
        $resultdata['debit'] = array_sum($resultdata['debit']);


        if ($resultdata) {
            $response = [
                'status'  => true,
                'code'    => 200,
                'message' => 'Data fetched successfully',
                'data'    => $resultdata
            ];
            $this->output->set_status_header(200);
        } else {
            $response = [
                'status'  => false,
                'code'    => 404,
                'message' => 'No data found'
            ];
            $this->output->set_status_header(404);
        }

        return $this->output->set_output(json_encode($response));
    }

    function getData()
    {
        $number = $this->input->get('p_number');
        if (!$number) {
            $response = [
                'status'  => false,
                'code'    => 400,
                'message' => 'Number is required'
            ];
            return $this->output
                ->set_status_header(400)
                ->set_output(json_encode($response));
        }
        $resultdata = $this->Arogya_model->getwithnumber($number);
        if ($resultdata) {
            $response = [
                'status'  => true,
                'code'    => 200,
                'message' => 'Data fetched successfully',
                'data'    => $resultdata
            ];
            $this->output->set_status_header(200);
        } else {
            $response = [
                'status'  => false,
                'code'    => 404,
                'message' => 'No data found'
            ];
            $this->output->set_status_header(404);
        }

        return $this->output->set_output(json_encode($response));
    }

    function api_submit()
    {
        // --- Basic CORS support for API clients (change '*' to your domain in production) ---
        if (isset($_SERVER['HTTP_ORIGIN'])) {
            header('Access-Control-Allow-Origin: *');
            header('Access-Control-Allow-Credentials: true');
            header('Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept, Authorization');
            header('Access-Control-Allow-Methods: POST, OPTIONS');
        }

        // Handle preflight
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            http_response_code(200);
            exit;
        }

        // Determine whether caller expects JSON (API) or web
        $contentType = isset($_SERVER['CONTENT_TYPE']) ? strtolower($_SERVER['CONTENT_TYPE']) : '';
        $acceptHeader = isset($_SERVER['HTTP_ACCEPT']) ? strtolower($_SERVER['HTTP_ACCEPT']) : '';
        $isApiRequest = (strpos($contentType, 'application/json') !== false)
            || (strpos($acceptHeader, 'application/json') !== false)
            || $this->input->is_ajax_request();

        // Read raw body (for JSON) and try decode
        $raw = file_get_contents('php://input');
        $json = @json_decode($raw, true);

        if (is_array($json)) {
            // Use JSON payload
            $input = $json;
        } else {
            // Fallback to form-data / x-www-form-urlencoded via CI Input (XSS cleaned)
            $input = array(
                'contact_number'  => $this->input->post('contact_number', TRUE),
                'email'           => $this->input->post('email', TRUE),
                'gender'          => $this->input->post('gender', TRUE),
                'patient'         => $this->input->post('patient', TRUE),
                'opd_date'        => $this->input->post('opd_date', TRUE),
                'state'           => $this->input->post('state', TRUE),
                'city'            => $this->input->post('city', TRUE),
                'referral_number' => $this->input->post('referral_number', TRUE),
                'dob'             => $this->input->post('dob', TRUE),
            );
        }
        if (method_exists($this->form_validation, 'set_data')) {
            $this->form_validation->set_data($input);
        }
        $this->form_validation->set_rules(
            'contact_number',
            'Contact Number',
            'required|trim|regex_match[/^[1-9][0-9]{9}$/]',
            array(
                'required' => 'Please enter a contact number.',
                'regex_match' => 'Enter a valid 10-digit contact number (should not start with 0).'
            )
        );

        $this->form_validation->set_rules(
            'email',
            'Email',
            'required|trim|valid_email',
            array(
                'required' => 'Email is required.',
                'valid_email' => 'Please enter a valid email address.'
            )
        );

        $this->form_validation->set_rules(
            'gender',
            'Gender',
            'required|in_list[Male,Female,Other]',
            array(
                'required' => 'Please select gender.',
                'in_list' => 'Gender must be Male, Female, or Other.'
            )
        );

        $this->form_validation->set_rules(
            'patient',
            'Patient Name',
            'required|trim|min_length[2]|max_length[100]',
            array(
                'required' => 'Please enter patient name.',
                'min_length' => 'Patient name must be at least 2 characters long.',
                'max_length' => 'Patient name cannot exceed 100 characters.'
            )
        );

        $this->form_validation->set_rules(
            'opd_date',
            'OPD Date',
            'required|callback_validate_future_date',
            array('required' => 'Please select OPD date.')
        );

        $this->form_validation->set_rules(
            'state',
            'State',
            'required|trim',
            array('required' => 'Please select a state.')
        );

        $this->form_validation->set_rules(
            'city',
            'City',
            'required|trim',
            array('required' => 'Please select a city.')
        );

        $this->form_validation->set_rules(
            'dob',
            'Date of Birth',
            'required|callback_validate_past_date',
            array('required' => 'Please select date of birth.')
        );

        // Run validation
        if ($this->form_validation->run() === FALSE) {
            $errors = $this->form_validation->error_array();

            if ($isApiRequest) {
                // API: return JSON with errors
                $this->output
                    ->set_status_header(422)
                    ->set_content_type('application/json', 'utf-8')
                    ->set_output(json_encode([
                        'status' => 'error',
                        'message' => 'Validation failed',
                        'errors' => $errors
                    ], JSON_UNESCAPED_UNICODE));
                return;
            } else {
                // Web: show form view with old values
                $data = ['old' => $input];
                $data['stateArr'] = $this->Referral_model->get_all_india_states();
                $this->load->view('referral_form', $data);
                return;
            }
        }

        // Helper to pick sanitized values
        $safe_val = function ($k) use ($input) {
            return (isset($input[$k]) && $input[$k] !== '') ? $input[$k] : null;
        };

        // Normalize dates to Y-m-d if possible
        $normalize_date = function ($dateStr) {
            if (empty($dateStr)) return null;
            // Try common formats
            $dt = DateTime::createFromFormat('Y-m-d', $dateStr) ?: DateTime::createFromFormat('d-m-Y', $dateStr) ?: DateTime::createFromFormat('d/m/Y', $dateStr);
            if ($dt) return $dt->format('Y-m-d');
            // try strtotime fallback
            $ts = strtotime($dateStr);
            if ($ts) return date('Y-m-d', $ts);
            return null;
        };

        $data = array(
            'contact_number'  => $safe_val('contact_number'),
            'email'           => $safe_val('email'),
            'gender'          => $safe_val('gender'),
            'patient'         => $safe_val('patient'),
            'opd_date'        => $normalize_date($safe_val('opd_date')),
            'state'           => $safe_val('state'),
            'city'            => $safe_val('city'),
            'referral_number' => $safe_val('referral_number'),
            'dob'             => $normalize_date($safe_val('dob')),
        );

        $this->db->trans_start();
        $insert_id = $this->Arogya_model->insert($data);
        $this->db->trans_complete();

        if ($insert_id) {
            if ($isApiRequest) {
                $this->output
                    ->set_content_type('application/json', 'utf-8')
                    ->set_output(json_encode([
                        'status' => 'success',
                        'message' => 'Referral saved',
                        'id' => intval($insert_id)
                    ], JSON_UNESCAPED_UNICODE));
                return;
            } else {
                $this->session->set_flashdata('success', 'Your pre-booking has been successfully completed. You can now visit our nearest branch. 🙏');
                redirect('referral');
                return;
            }
        } else {
            if ($isApiRequest) {
                $this->output
                    ->set_status_header(500)
                    ->set_content_type('application/json', 'utf-8')
                    ->set_output(json_encode([
                        'status' => 'error',
                        'message' => 'Failed to save referral'
                    ], JSON_UNESCAPED_UNICODE));
                return;
            } else {
                $this->session->set_flashdata('error', 'Failed to save referral.');
                redirect('referral');
                return;
            }
        }
    }

    function expireDateUpdated(){
        die('Function not working');
        //$check = jsonCache(APPPATH . 'logs/Z-file.json', $callback = [], true);
        $check = $getData = [];

        $this->db->group_start();
        foreach($check as $key => $value){
            $this->db->or_group_start()
                ->where('arogya_id',  $value['arogya_id'])
                ->where('slug_type',  'expired_to')
                ->where('created_at',  $value['created_at'])
                ->where('uhid',  $value['uhid'])
                ->group_end();
        }
        $this->db->group_end();
        $result = $this->db->get('arogya_point_transaction')->result_array();
        foreach ($result as $value) {
            $created_at = date(
                'Y-m-d H:i:s',
                strtotime($value['created_at'] . ' +46 days')
            );

            $this->db
                ->where('id', $value['id'])
                ->update('arogya_point_transaction', [
                    'created_at' => $created_at
                ]);
        }
    }

    public function cardLogs(){   
        
        if(empty($_GET['phone']) && empty($_GET['uhid']) && empty($_GET['card']) ){
                die('Something went wrong');
        }

        $array = [];
        if(isset($_GET['phone']) && $_GET['phone']){
            $array = ['registration.contact_number' => base64_decode($_GET['phone']) ];
        }elseif(isset($_GET['uhid']) && $_GET['uhid']){
            $array = ['registration.uhid' => base64_decode($_GET['uhid'])];
        }elseif(isset($_GET['card']) && $_GET['card']){
            $array = ['arogya_card_assign.card' => base64_decode($_GET['card'])];
        }

        $this->db->select('registration.patient, registration.uhid, registration.contact_number as regContactNumber, arogya_card_assign.card, arogya_card_assign.assign_date, arogya_card_assign.phone as cardPhone, arogya_patient_points.coins, arogya_card_assign.status, patient_referral.referral_name, patient_referral.referral_mobile, patient_referral.referral_uhid, IF(arogya_card_assign_by_sf.card IS NOT NULL , "SalesForce", patient_referral.source) as source, registration.created_at, arogya_card_assign.assign_date, apt.coins, registration.id as reg_id, registration.branch_id as branch_id, arogya_patient_points.id as arogya_id ');
        $this->db->select("(SELECT 
            JSON_ARRAYAGG(
                JSON_OBJECT(
                    'patient_type', patient_panel,
                    'opdId', id,
                    'status', status,
                    'created_at', created_at,
                    'admit', 'OPD'
                )
            ) FROM appointment where appointment.uhid = registration.uhid) as opdHistory");
        $this->db->select("(SELECT 
            JSON_ARRAYAGG(
                JSON_OBJECT(
                    'patient_type', patient_panel,
                    'opdId', id,
                    'status', status,
                    'created_at', created_at,
                    'admit', 'IPD'
                )
            ) FROM patient where patient.uhid = registration.uhid) as ipdHistory");
        $this->db->join('arogya_card_assign', 'arogya_card_assign.uhid = registration.uhid', 'left');   
        $this->db->join('arogya_patient_points', 'arogya_patient_points.uhid = registration.uhid', 'left');
        $this->db->join('patient_referral', 'patient_referral.uhid = registration.uhid', 'left');
        $this->db->join('arogya_point_transaction as apt', 'apt.order_id = registration.id AND apt.uhid = registration.uhid AND apt.slug_type = "consultant_to"', 'left');
        $this->db->join('arogya_card_assign_by_sf', 'arogya_card_assign_by_sf.card = arogya_card_assign.card', 'left');
        $this->db->where($array);
        $data['result'] = $this->db->get('registration')->row();

        $sqlOrders = "SELECT * FROM (SELECT appointment.id as opdId, branch.name as branchName, appointment.patient_panel, 
                            appointment.status, appointment.created_at as opdDate, orders.id as orderId, orders.order_price as finalPrice,
                            orders.discount as orderDiscount, orders.arogya_points, 'OPD' as shift,
                            arogya_point_transaction.id as aptId, arogya_point_transaction.slug_type, arogya_point_transaction.entry, 
                            arogya_point_transaction.order_status, arogya_point_transaction.created_at as aptCreadted, 
                            arogya_point_transaction.coins, patient_referral.referral_uhid, patient_referral.referral_name, orders.sell_type
                            FROM appointment 
                            LEFT JOIN branch ON branch.id = appointment.branch_id
                            LEFT JOIN patient_invoices ON patient_invoices.patient_id = appointment.id
                            LEFT JOIN orders ON orders.id = patient_invoices.order_id 
                            LEFT JOIN arogya_point_transaction ON arogya_point_transaction.order_id = orders.id AND refference_table = 'orders'
                            LEFT JOIN patient_referral ON patient_referral.uhid = appointment.uhid AND source = 'patient_referral'
                        where appointment.uhid = '{$data['result']->uhid}' 
                            UNION ALL
                        SELECT patient.id as opdId, branch.name as branchName, patient.patient_panel, 
                            patient.status, patient.created_at as opdDate, orders.id as orderId, orders.order_price as finalPrice,
                            orders.discount as orderDiscount, orders.arogya_points, patient.type as shift,
                            arogya_point_transaction.id as aptId, arogya_point_transaction.slug_type, arogya_point_transaction.entry, 
                            arogya_point_transaction.order_status, arogya_point_transaction.created_at as aptCreadted, 
                            arogya_point_transaction.coins, patient_referral.referral_uhid, patient_referral.referral_name, orders.sell_type
                            FROM patient 
                            LEFT JOIN branch ON branch.id = patient.branch_id
                            LEFT JOIN patient_invoices ON patient_invoices.patient_id = patient.id
                            LEFT JOIN orders ON orders.id = patient_invoices.order_id 
                            LEFT JOIN arogya_point_transaction ON arogya_point_transaction.order_id = orders.id AND refference_table = 'orders'
                            LEFT JOIN patient_referral ON patient_referral.uhid = patient.uhid AND source = 'patient_referral'
                        where patient.uhid = '{$data['result']->uhid}' ) as patientDetails order by opdDate DESC";
                        

        $history = $this->db->query($sqlOrders)->result();
        $data['history'] = [];
        if($history){
            foreach($history as $key => $value){
                $data['history'][$value->opdId]['opdId'] = $value->opdId;
                $data['history'][$value->opdId]['branchName'] = $value->branchName;
                $data['history'][$value->opdId]['patient_panel'] = $value->patient_panel;
                $data['history'][$value->opdId]['status'] = $value->status;
                $data['history'][$value->opdId]['opdDate'] = $value->opdDate;
                $data['history'][$value->opdId]['shift'] = $value->shift;
                if($value->orderId){
                    $data['history'][$value->opdId]['order'][$value->orderId]['orderId'] = $value->orderId;
                    $data['history'][$value->opdId]['order'][$value->orderId]['finalPrice'] = $value->finalPrice;
                    $data['history'][$value->opdId]['order'][$value->orderId]['orderDiscount'] = $value->orderDiscount;
                    $data['history'][$value->opdId]['order'][$value->orderId]['arogya_points'] = $value->arogya_points;
                    $data['history'][$value->opdId]['order'][$value->orderId]['sell_type'] = $value->sell_type;
                }
                if($value->aptId){
                    $data['history'][$value->opdId]['order'][$value->orderId]['arogya'][$value->aptId]['aptId'] = $value->aptId;
                    $data['history'][$value->opdId]['order'][$value->orderId]['arogya'][$value->aptId]['coins'] = $value->coins;
                    $data['history'][$value->opdId]['order'][$value->orderId]['arogya'][$value->aptId]['slug_type'] = $value->slug_type;
                    $data['history'][$value->opdId]['order'][$value->orderId]['arogya'][$value->aptId]['entry'] = $value->entry;
                    $data['history'][$value->opdId]['order'][$value->orderId]['arogya'][$value->aptId]['order_status'] = $value->order_status;
                    $data['history'][$value->opdId]['order'][$value->orderId]['arogya'][$value->aptId]['aptCreadted'] = $value->aptCreadted;
                    if(strpos($value->slug_type, '_by') !== false) {
                        $data['history'][$value->opdId]['order'][$value->orderId]['arogya'][$value->aptId]['reff'] = 'Refferal';
                        $data['history'][$value->opdId]['order'][$value->orderId]['arogya'][$value->aptId]['uhid'] = $value->referral_uhid;
                        $data['history'][$value->opdId]['order'][$value->orderId]['arogya'][$value->aptId]['name'] = $value->referral_name;
                    }else{
                        $data['history'][$value->opdId]['order'][$value->orderId]['arogya'][$value->aptId]['reff'] = ($value->referral_uhid)? 'Reffer': 'New';
                        $data['history'][$value->opdId]['order'][$value->orderId]['arogya'][$value->aptId]['uhid'] = $data['result']->uhid;
                        $data['history'][$value->opdId]['order'][$value->orderId]['arogya'][$value->aptId]['name'] = $data['result']->patient;
                    }
                }
            }
        }
        
        if (ob_get_length()) {
            ob_clean();
        }

        $html = $this->load->view('arogya/cardHolderDetails', $data, TRUE);
        echo trim($html);
        exit;
    }

    function manualAssignPoints(){
        $POST = $_POST;

        $orders = $this->db->select('orders.*, atp.order_id as aptOrdersId, registration.contact_number as regContactNumber, registration.id as registration_id')
                    ->join('arogya_point_transaction as atp', 'atp.order_id = orders.id', 'left')
                    ->join('registration', 'registration.uhid = orders.patient_uhid', 'left')
                    ->where('orders.patient_uhid', $POST['uhid'])
                    ->where('orders.id', $POST['orderid'])
                    ->group_start()
                        ->where('atp.order_id IS NULL', null, false)
                        ->or_where('atp.entry !=', 'credit')
                    ->group_end()
                    ->get('orders')
                    ->row();
        if($orders->discount > 0 && $orders->arogya_points == 0 ){
            echo json_encode(['message' => "Discount added on this order. You can'nt added points.", "status" => false]);
            exit;
        }
        if($orders->order_price == 1000){
            $orders->sell_type = 'fibro';
        }
        $debitCreditArrays = [
            'order_price'     => $orders->order_price,
            'slug_type'       => $orders->sell_type,
            'order_id'        => $POST['orderid'],
            'registration_id' => $orders->registration_id,
            'patient'         => ['uhid' => $orders->patient_uhid, 'contact_number' => $orders->regContactNumber ],
            'created_at'      => date('Y-m-d H:i:s', strtotime($orders->created_at)),
        ];


        arogyaPointTransaction($debitCreditArrays);
        echo json_encode(['message' => "Points added successfully.", "status" => true]);
        exit;

    }

    public function manualAssignWelcomePoint(){
        $POST = htmlEscape($_POST);
        $this->db->trans_begin();
        $param = [
            'branch_id' => $POST['branch_id'],
            'uhid'      => $POST['uhid_id'],
            'coins'     => 500,
            'slug_type' => 'consultant_to',
            'entry'     => 'credit',
            'order_id'  => $POST['reg_id'],
            'remark'    => 'Assign by admin',
            'created_at' => date('Y-m-d H:i:s', strtotime($POST['created_at']))

        ];
        $patientPoints = $this->db
            ->where('uhid', $param['uhid'])
            ->get('arogya_patient_points')
            ->row_array();
        $patientPointsId = $patientPoints['id']??'';
        $currentPoints = (float) $patientPoints['points']??0;
        if (empty($patientPoints)) {
            $insertPatient = $this->db->insert('arogya_patient_points', [
                'uhid'           => $param['uhid'],
                'contact_number' => $POST['contact_number'],
                'coins'    => 0
            ]);
            if (!$insertPatient) {
                $this->db->trans_rollback();
                return $this->jsonResponse(false, 'Unable to create patient points record.');
            }
            $patientPointsId = $this->db->insert_id();   
        }
        $param['arogya_id'] = $patientPointsId;

        $exists = $this->db
            ->where('uhid', $param['uhid'])
            ->where('order_id', $param['order_id'])
            ->where('slug_type', $param['slug_type'])
            ->where('entry', 'credit')
            ->count_all_results('arogya_point_transaction');
        if ($exists > 0) {
            $this->db->trans_rollback();
            return $this->jsonResponse(false, 'Welcome points already assigned.');
        }
        $insertTransaction = $this->db->insert(
            'arogya_point_transaction',
            $param
        );

        if (!$insertTransaction) {
            $this->db->trans_rollback();
            return $this->jsonResponse(false, 'Unable to insert points transaction.');
        }

        $updatePoints = $this->db
            ->where('id', $patientPointsId)
            ->update('arogya_patient_points', [
                'coins' => $currentPoints + 500
            ]);

        if (!$updatePoints || $this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return $this->jsonResponse(false, 'Unable to update patient points.');
        }
        $this->db->trans_commit();
        return $this->jsonResponse(true, 'Welcome points assigned successfully.');
    }

    private function jsonResponse($status, $message)
    {
        echo json_encode([
            'status'  => $status,
            'message' => $message
        ]);
    }

    function patientRefferalWeb(){
        $POST = $_POST;
        if($POST){
            $result = $result = $this->db->select('by_phone, name')
                    ->where('arogy_referral.number', $POST['number'])
                    ->get('arogy_referral')
                    ->row_array();
            if($result){
                $result = array_merge($result, ['status' => true]);
                echo json_encode($result);
                exit;
            }
            echo json_encode(['status' => false]);
            exit; 
        }
    }

    function assignNhpCard(){
        if ($this->input->method(true) === 'POST') {
            $textareaValue = $this->input->post('nhp_card_data', true);
            if (!is_string($textareaValue)) {
                $textareaValue = '';
            }

            $numbers = array_map('trim', explode(',', $textareaValue));
            $isValid = trim($textareaValue) !== '';
            foreach ($numbers as $number) {
                if (preg_match('/^[0-9]{10}$/D', $number) !== 1) {
                    $isValid = false;
                    break;
                }
            }
            
            $validationClass = $isValid ? 'success' : 'danger';
            $validationMessage = $isValid
                ? 'All numbers are valid.'
                : 'Enter one or more valid 10-digit numbers separated by commas.';

            if ($isValid) {
                if (!$this->db->trans_begin()) {
                    $validationClass = 'danger';
                    $validationMessage = 'Unable to start the transaction.';
                } else {
                    $transactionFailed = false;
                    $arogyaCardAssignRows = $this->db
                        ->where_in('phone', $numbers)
                        ->get('arogya_card_assign')
                        ->result_array();

                    foreach ($arogyaCardAssignRows as $assignment) {

                        if(substr($assignment['card'], 0, 4) == '2000'  ){
                            continue;
                        }

                        $card = $this->db->select('card_number, card')
                                ->join('arogya_card_assign', 'arogya_card_assign.card = arogya_health_card_number.card_number', 'left')
                                ->where('card IS NULL', null, false)
                                ->where('card_number LIKE', '2000%')
                                ->order_by('card_number', 'asc')
                                ->get('arogya_health_card_number')
                                ->row();
                        $lastCardNumber = $card->card_number;
                        if (!$lastCardNumber) {
                            $lastCard = $this->db->select('card_number')
                                ->like('card_number', '2000', 'after')
                                ->order_by('card_number', 'desc')
                                ->limit(1)
                                ->get('arogya_health_card_number')
                                ->row_array();

                            if (empty($lastCard)) {
                                $transactionFailed = true;
                                break;
                            }

                            $lastCardNumber = ++$lastCard['card_number'];
                            $inserted = $this->db->insert('arogya_health_card_number', [
                                'card_number' => $lastCardNumber
                            ]);

                            if (!$inserted || $this->db->affected_rows() !== 1) {
                                $transactionFailed = true;
                                break;
                            }
                        }
                        if($lastCardNumber){
                            $updated = $this->db
                                ->where('phone', $assignment['phone'])
                                ->update('arogya_card_assign', [
                                    'card' => $lastCardNumber,
                                    'preview_card' => $assignment['card']
                                ]);

                            if (!$updated || $this->db->affected_rows() < 1) {
                                $transactionFailed = true;
                                break;
                            }
                        }

                    }

                    if ($transactionFailed || $this->db->trans_status() === false) {
                        $this->db->trans_rollback();
                        $validationClass = 'danger';
                        $validationMessage = 'Card insert or update failed. All changes were rolled back.';
                    } else {
                        $this->db->trans_commit();
                    }
                }
            }

            $this->session->set_flashdata('assign_nhp_card_result', [
                'message' => $validationMessage,
                'class' => $validationClass,
                'value' => $textareaValue
            ]);
            redirect('arogya/assignNhpCard');
            return;
        }

        $result = $this->session->flashdata('assign_nhp_card_result');
        $validationMessage = is_array($result) && isset($result['message']) ? $result['message'] : '';
        $validationClass = is_array($result) && isset($result['class']) ? $result['class'] : '';
        $textareaValue = is_array($result) && isset($result['value']) ? $result['value'] : '';

        echo '<div class="container"><h3>Assign NHP Card</h3>' .
            ($validationMessage !== ''
                ? '<div class="alert alert-' . $validationClass . '">' . $validationMessage . '</div>'
                : '') .
            form_open('arogya/assignNhpCard?_dev_=1') .
            '<div class="form-group" style="display: grid;">
                <label for="nhp_card_data">NHP Card Details</label>' .
                form_textarea('nhp_card_data', $textareaValue, 'id="nhp_card_data" class="form-control" rows="8"') .
            '</div>' .
            form_submit('submit', 'Submit', 'class="btn btn-primary"') .
            form_close() .
            '</div>';
    }

}
